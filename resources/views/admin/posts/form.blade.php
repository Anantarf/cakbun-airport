@php
    $isEdit = $post->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Berita' : 'Tambah Berita'">
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6"
        x-data="{
            title: @js(old('title', $post->title ?? '')),
            slug: @js(old('slug', $post->slug ?? '')),
            slugEdited: @js($isEdit),
            makeSlug(val) {
                return val.toLowerCase().trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }
        }"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 space-y-5">
            <div class="surface-card p-6 space-y-4">
                <div>
                    <label for="title" class="block text-sm font-semibold text-text-main mb-1.5">Judul Berita</label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        x-model="title"
                        @input="if (!slugEdited) slug = makeSlug(title)"
                        required
                        class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none"
                    >
                </div>

                <div>
                    <label for="slug" class="block text-sm font-semibold text-text-main mb-1.5">Slug URL</label>
                    <input
                        id="slug"
                        name="slug"
                        type="text"
                        x-model="slug"
                        @input="slugEdited = true"
                        required
                        class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm font-mono focus:border-navy focus:outline-none"
                    >
                </div>

                <div>
                    <label for="excerpt" class="block text-sm font-semibold text-text-main mb-1.5">Ringkasan (Excerpt)</label>
                    <textarea id="excerpt" name="excerpt" rows="3" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <x-admin.rich-editor name="content" label="Isi Berita" :value="old('content', $post->content)" />
            </div>

            <div class="surface-card p-6 space-y-4">
                <h2 class="text-sm font-extrabold text-navy-dark">SEO Opsional</h2>
                <div>
                    <label for="seo_title" class="block text-xs font-semibold text-text-muted mb-1">SEO Title</label>
                    <input id="seo_title" name="seo_title" type="text" value="{{ old('seo_title', $post->seo_title) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="seo_description" class="block text-xs font-semibold text-text-muted mb-1">SEO Description</label>
                    <textarea id="seo_description" name="seo_description" rows="2" class="w-full rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">{{ old('seo_description', $post->seo_description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="surface-card p-6 space-y-4">
                <h2 class="text-sm font-extrabold text-navy-dark">Publikasi</h2>

                <div>
                    <label for="status" class="block text-xs font-semibold text-text-muted mb-1">Status</label>
                    <select id="status" name="status" class="w-full rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                        @foreach (\App\Models\Post::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $post->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-semibold text-text-muted mb-1">Kategori</label>
                    <select id="category_id" name="category_id" class="w-full rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                        <option value="">-- Tanpa Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((string) old('category_id', $post->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="published_at" class="block text-xs font-semibold text-text-muted mb-1">Tanggal Terbit</label>
                    <input
                        id="published_at"
                        name="published_at"
                        type="datetime-local"
                        value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none"
                    >
                </div>

                <div class="space-y-2 pt-1">
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured)) class="rounded border-border-soft text-navy">
                        <span>Tampilkan sebagai Unggulan</span>
                    </label>
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $post->is_pinned)) class="rounded border-border-soft text-navy">
                        <span>Sematkan (Pinned)</span>
                    </label>
                </div>
            </div>

            <div class="surface-card p-6 space-y-3">
                <h2 class="text-sm font-extrabold text-navy-dark">Gambar Utama (Auto WebP)</h2>
                @if ($post->featured_image_url)
                    <img src="{{ $post->featured_image_url }}" alt="Preview" class="w-full h-40 object-cover rounded-xl border border-border-soft">
                    <label class="flex items-center gap-2 text-xs text-danger cursor-pointer">
                        <input type="checkbox" name="remove_featured_image" value="1" class="rounded border-border-soft">
                        <span>Hapus gambar saat disimpan</span>
                    </label>
                @endif
                <input type="file" name="featured_image_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-2 file:text-xs file:font-bold file:text-navy hover:file:bg-blue-50">
                <p class="text-[11px] text-text-muted">JPG/PNG/WebP maks 5MB. Otomatis dikonversi ke WebP saat disimpan.</p>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold py-2.5 transition-colors cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}
                </button>
                <a href="{{ route('admin.posts.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">
                    Batal
                </a>
            </div>
        </div>
    </form>
</x-layouts.admin>
