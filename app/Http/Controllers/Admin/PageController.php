<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        $pages = Page::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            }))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pages.index', compact('pages', 'search', 'status'));
    }

    public function create(): View
    {
        $page = new Page(['status' => 'published', 'published_at' => now()]);

        return view('admin.pages.form', compact('page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePage($request);

        if ($request->hasFile('featured_image_file')) {
            $data['featured_image'] = AdminImageUploader::storeAsWebp($request->file('featured_image_file'), 'pages');
        }

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validatePage($request, $page);

        if ($request->boolean('remove_featured_image')) {
            AdminImageUploader::delete($page->featured_image);
            $data['featured_image'] = null;
        }

        if ($request->hasFile('featured_image_file')) {
            AdminImageUploader::delete($page->featured_image);
            $data['featured_image'] = AdminImageUploader::storeAsWebp($request->file('featured_image_file'), 'pages');
        }

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dihapus.');
    }

    protected function validatePage(Request $request, ?Page $page = null): array
    {
        $slugInput = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => Str::slug($slugInput !== '' ? $slugInput : (string) $request->input('title', '')),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'status' => ['required', Rule::in(array_keys(Page::STATUSES))],
            'template' => ['nullable', 'string', 'max:100'],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'featured_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        unset($validated['featured_image_file']);

        return $validated;
    }
}
