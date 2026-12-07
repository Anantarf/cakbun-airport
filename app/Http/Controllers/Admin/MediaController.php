<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\AdminImageUploader;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $mediaItems = Media::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('filename', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            }))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.media.index', compact('mediaItems', 'search'));
    }

    public function create(): View
    {
        return view('admin.media.form', ['media' => new Media]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,pdf', 'max:10240'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
        ]);

        $file = $request->file('file');
        $diskName = MediaStorage::diskName();
        $isRaster = in_array(strtolower($file->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp'], true);

        if ($isRaster) {
            $path = AdminImageUploader::storeAsWebp($file, 'media');
            $mime = 'image/webp';
            $disk = MediaStorage::disk();
            $size = $disk->size($path);
            $fullPath = $disk->path($path);
            $dims = is_file($fullPath) ? @getimagesize($fullPath) : false;
            $width = $dims ? $dims[0] : null;
            $height = $dims ? $dims[1] : null;
        } else {
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
            $path = $file->storeAs('media', Str::ulid().'.'.$ext, $diskName);
            $mime = $file->getMimeType() ?: 'application/octet-stream';
            $size = $file->getSize() ?: 0;
            $width = null;
            $height = null;
        }

        Media::create([
            'disk' => $diskName,
            'path' => $path,
            'filename' => $file->getClientOriginalName(),
            'mime_type' => $mime,
            'size' => $size,
            'width' => $width,
            'height' => $height,
            'alt_text' => $validated['alt_text'] ?? null,
            'caption' => $validated['caption'] ?? null,
        ]);

        return redirect()->route('admin.media.index')->with('success', 'Media berhasil diunggah.');
    }

    public function edit(Media $medium): View
    {
        return view('admin.media.form', ['media' => $medium]);
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
        ]);

        $medium->update($validated);

        return redirect()->route('admin.media.index')->with('success', 'Metadata media berhasil diperbarui.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        $medium->delete();

        return redirect()->route('admin.media.index')->with('success', 'Media berhasil dihapus.');
    }
}
