@php
    $isEdit = $award->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Penghargaan' : 'Tambah Penghargaan'">
    <form method="POST" action="{{ $isEdit ? route('admin.awards.update', $award) : route('admin.awards.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div>
                <label for="title" class="block text-sm font-semibold text-text-main mb-1.5">Judul Penghargaan</label>
                <input id="title" name="title" type="text" value="{{ old('title', $award->title) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="issuer" class="block text-sm font-semibold text-text-main mb-1.5">Instansi Pemberi</label>
                    <input id="issuer" name="issuer" type="text" value="{{ old('issuer', $award->issuer) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="year" class="block text-sm font-semibold text-text-main mb-1.5">Tahun</label>
                    <input id="year" name="year" type="number" min="1990" max="2100" value="{{ old('year', $award->year) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-text-main mb-1.5">Keterangan</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">{{ old('description', $award->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-text-main mb-1.5">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $award->sort_order ?? 0) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $award->is_active)) class="rounded border-border-soft text-navy">
                        <span>Tampilkan di Halaman Profil</span>
                    </label>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-text-main">Foto / Piagam (Auto WebP)</label>
                @if ($award->image_url)
                    <img src="{{ $award->image_url }}" alt="Preview" class="w-48 h-32 object-cover rounded-xl border border-border-soft">
                    <label class="flex items-center gap-2 text-xs text-danger cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-border-soft">
                        <span>Hapus gambar saat disimpan</span>
                    </label>
                @endif
                <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-2 file:text-xs file:font-bold file:text-navy hover:file:bg-blue-50">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Penghargaan' }}
            </button>
            <a href="{{ route('admin.awards.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
