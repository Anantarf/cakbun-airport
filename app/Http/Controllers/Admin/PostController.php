<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Services\AdminImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        $posts = Post::query()
            ->with(['category', 'author'])
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            }))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'search', 'status'));
    }

    public function create(): View
    {
        $post = new Post(['status' => 'draft', 'published_at' => now()]);
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.posts.form', compact('post', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);
        $data['author_id'] = $request->user()->id;

        if ($request->hasFile('featured_image_file')) {
            $data['featured_image'] = AdminImageUploader::storeAsWebp($request->file('featured_image_file'), 'posts');
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.posts.form', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validatePost($request, $post);

        if ($request->boolean('remove_featured_image')) {
            AdminImageUploader::delete($post->featured_image);
            $data['featured_image'] = null;
        }

        if ($request->hasFile('featured_image_file')) {
            AdminImageUploader::delete($post->featured_image);
            $data['featured_image'] = AdminImageUploader::storeAsWebp($request->file('featured_image_file'), 'posts');
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil dihapus.');
    }

    protected function validatePost(Request $request, ?Post $post = null): array
    {
        $slugInput = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => Str::slug($slugInput !== '' ? $slugInput : (string) $request->input('title', '')),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'status' => ['required', Rule::in(array_keys(Post::STATUSES))],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'featured_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_pinned'] = $request->boolean('is_pinned');

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        unset($validated['featured_image_file']);

        return $validated;
    }
}
