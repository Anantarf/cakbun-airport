@php
    $isEdit = $media->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Metadata Media' : 'Unggah Media'">
    <form method="POST" action="{{ $isEdit ? route('admin.media.update', $media) : route('admin.media.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            @if (! $isEdit)
                <div>
                    <label class="block text-sm font-semibold text-text-main mb-1.5">Pilih File (Gambar otomatis dikonversi ke WebP, atau SVG/PDF)</label>
                    <input type="file" name="file" required accept="image/jpeg,image/png,image/webp,image/svg+xml,application/pdf" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-2 file:text-xs file:font-bold file:text-navy hover:file:bg-blue-50">
                </div>
            @else
                <div class="space-y-2">
                    <div class="text-xs font-semibold text-text-muted">URL File</div>
                    <input type="text" readonly value="{{ $media->url }}" onclick="this.select()" class="w-full rounded-xl border border-border-soft bg-surface px-3.5 py-2 text-xs font-mono text-text-main">
                </div>
            @endif

            <div>
                <label for="alt_text" class="block text-sm font-semibold text-text-main mb-1.5">Alt Text (Aksesibilitas)</label>
                <input id="alt_text" name="alt_text" type="text" value="{{ old('alt_text', $media->alt_text) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div>
                <label for="caption" class="block text-sm font-semibold text-text-main mb-1.5">Caption (Opsional)</label>
                <textarea id="caption" name="caption" rows="2" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">{{ old('caption', $media->caption) }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Unggah Media' }}
            </button>
            <a href="{{ route('admin.media.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
