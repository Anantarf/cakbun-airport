<?php

namespace App\Services;

use App\Support\MediaStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class AdminImageUploader
{
    /**
     * Store an uploaded image on the media disk, converting raster images to WebP.
     */
    public static function storeAsWebp(
        UploadedFile $file,
        string $directory = 'uploads',
        int $maxWidth = 1600,
        int $maxHeight = 1200,
        int $quality = 82
    ): string {
        $directory = trim($directory, '/');
        $disk = MediaStorage::disk();
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');

        if (! function_exists('imagewebp') || ! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $filename = Str::ulid().'.'.$ext;

            return $file->storeAs($directory, $filename, MediaStorage::diskName());
        }

        $sourcePath = $file->getRealPath();
        $imageInfo = $sourcePath ? @getimagesize($sourcePath) : false;

        if (! $imageInfo) {
            $filename = Str::ulid().'.'.$ext;

            return $file->storeAs($directory, $filename, MediaStorage::diskName());
        }

        [$width, $height] = $imageInfo;
        $mime = $imageInfo['mime'] ?? '';

        $srcImage = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($sourcePath),
            'image/png' => @imagecreatefrompng($sourcePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : null,
            default => null,
        };

        if (! $srcImage) {
            $filename = Str::ulid().'.'.$ext;

            return $file->storeAs($directory, $filename, MediaStorage::diskName());
        }

        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($sourcePath);
            if (! empty($exif['Orientation'])) {
                $srcImage = match ((int) $exif['Orientation']) {
                    3 => imagerotate($srcImage, 180, 0),
                    6 => imagerotate($srcImage, -90, 0),
                    8 => imagerotate($srcImage, 90, 0),
                    default => $srcImage,
                };
                $width = imagesx($srcImage);
                $height = imagesy($srcImage);
            }
        }

        $scale = min($maxWidth / max($width, 1), $maxHeight / max($height, 1), 1.0);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $dstImage = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($dstImage, false);
        imagesavealpha($dstImage, true);
        $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
        imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);
        imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $tmpWebp = tempnam(sys_get_temp_dir(), 'cakbun_webp_');
        $saved = $tmpWebp !== false && imagewebp($dstImage, $tmpWebp, $quality);

        imagedestroy($srcImage);
        imagedestroy($dstImage);

        if (! $saved || ! is_file($tmpWebp) || filesize($tmpWebp) === 0) {
            if ($tmpWebp && is_file($tmpWebp)) {
                @unlink($tmpWebp);
            }
            $filename = Str::ulid().'.'.$ext;

            return $file->storeAs($directory, $filename, MediaStorage::diskName());
        }

        $targetPath = $directory.'/'.Str::ulid().'.webp';
        $stream = fopen($tmpWebp, 'rb');
        $disk->put($targetPath, $stream);
        if (is_resource($stream)) {
            fclose($stream);
        }
        @unlink($tmpWebp);

        return $targetPath;
    }

    public static function delete(?string $path): void
    {
        if (filled($path) && MediaStorage::disk()->exists($path)) {
            MediaStorage::disk()->delete($path);
        }
    }
}
