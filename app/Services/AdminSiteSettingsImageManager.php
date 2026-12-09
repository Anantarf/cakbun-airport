<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminSiteSettingsImageManager
{
    public const IMAGE_FIELDS = [
        'logo_header_file' => 'logo_header',
        'logo_blu_file' => 'logo_blu',
        'hero_image_file' => 'hero_image',
        'welcome_photo_file' => 'welcome_photo',
    ];

    /**
     * @param  array<string, string>  $current
     * @param  array<string, string>  $defaults
     * @param  array<string, UploadedFile|null>  $uploads
     * @param  array<string, bool>  $resets
     * @return array{
     *     payload: array<string, string>,
     *     old_paths: list<string>,
     *     new_paths: list<string>
     * }
     */
    public function prepare(array $current, array $defaults, array $uploads, array $resets): array
    {
        $payload = [];
        $oldPaths = [];
        $newPaths = [];

        try {
            foreach (self::IMAGE_FIELDS as $inputName => $settingKey) {
                $upload = $uploads[$inputName] ?? null;
                $shouldReset = $resets[$settingKey] ?? false;

                if ($shouldReset || $upload) {
                    $old = $current[$settingKey] ?? '';
                    if ($old !== '' && ! str_starts_with($old, 'images/')) {
                        $oldPaths[] = $old;
                    }
                }

                if ($shouldReset) {
                    $payload[$settingKey] = $defaults[$settingKey];
                }

                if ($upload) {
                    $newPath = AdminImageUploader::storeAsWebp($upload, 'settings');
                    $newPaths[] = $newPath;
                    $payload[$settingKey] = $newPath;
                }
            }
        } catch (Throwable $exception) {
            $this->deleteFiles($newPaths);
            throw $exception;
        }

        return [
            'payload' => $payload,
            'old_paths' => array_values(array_unique($oldPaths)),
            'new_paths' => $newPaths,
        ];
    }

    /**
     * @param  array<int, string>  $paths
     */
    public function deleteFiles(array $paths): void
    {
        foreach ($paths as $path) {
            try {
                AdminImageUploader::delete($path);
            } catch (Throwable $exception) {
                Log::warning('Unable to clean up a site settings image.', [
                    'path' => $path,
                    'exception' => $exception,
                ]);
            }
        }
    }
}
