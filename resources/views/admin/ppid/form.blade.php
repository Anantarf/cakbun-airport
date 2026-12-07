@php
    $isEdit = $document->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Dokumen PPID' : 'Tambah Dokumen PPID'">
    <form method="POST" action="{{ $isEdit ? route('admin.ppid.update', $document) : route('admin.ppid.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div>
                <label for="title" class="block text-sm font-semibold text-text-main mb-1.5">Judul Dokumen</label>
                <input id="title" name="title" type="text" value="{{ old('title', $document->title) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold text-text-main mb-1.5">Kategori PPID</label>
                    <select id="category" name="category" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                        @foreach (\App\Models\PpidDocument::CATEGORIES as $key => $label)
                            <option value="{{ $key }}" @selected(old('category', $document->category) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-text-main mb-1.5">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $document->sort_order ?? 0) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-text-main mb-1.5">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">{{ old('description', $document->description) }}</textarea>
            </div>

            <div>
                <label for="external_url" class="block text-sm font-semibold text-text-main mb-1.5">URL Eksternal / Google Drive (Opsional jika upload file)</label>
                <input id="external_url" name="external_url" type="url" value="{{ old('external_url', $document->external_url) }}" placeholder="https://..." class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-text-main">Upload File Dokumen (PDF/Office/Gambar, maks 15MB)</label>
                @if ($document->file_path)
                    <div class="text-xs text-text-muted">File saat ini: <a href="{{ \App\Support\MediaStorage::disk()->url($document->file_path) }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-navy underline">{{ basename($document->file_path) }}</a></div>
                    <label class="flex items-center gap-2 text-xs text-danger cursor-pointer">
                        <input type="checkbox" name="remove_file" value="1" class="rounded border-border-soft">
                        <span>Hapus file saat disimpan</span>
                    </label>
                @endif
                <input type="file" name="file" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-2 file:text-xs file:font-bold file:text-navy hover:file:bg-blue-50">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="published_at" class="block text-sm font-semibold text-text-main mb-1.5">Tanggal Terbit</label>
                    <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $document->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $document->is_active)) class="rounded border-border-soft text-navy">
                        <span>Aktif / Tampilkan</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Dokumen' }}
            </button>
            <a href="{{ route('admin.ppid.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
