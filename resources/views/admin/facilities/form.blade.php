@php
    $isEdit = $facility->exists;
    $detailsText = old('details_text', is_array($facility->details) ? implode("\n", $facility->details) : '');
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas'">
    <form method="POST" action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold text-text-main mb-1.5">Kategori</label>
                    <select id="category" name="category" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                        @foreach (\App\Models\Facility::CATEGORIES as $key => $label)
                            <option value="{{ $key }}" @selected(old('category', $facility->category) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="order" class="block text-sm font-semibold text-text-main mb-1.5">Urutan Tampil</label>
                    <input id="order" name="order" type="number" min="0" value="{{ old('order', $facility->order ?? 0) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-text-main mb-1.5">Nama Fasilitas</label>
                <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div>
                <label for="details_text" class="block text-sm font-semibold text-text-main mb-1.5">Keterangan / Poin Detail (1 poin per baris)</label>
                <textarea id="details_text" name="details_text" rows="4" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">{{ $detailsText }}</textarea>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-text-main">Foto Fasilitas (Auto WebP)</label>
                @if ($facility->image_url)
                    <img src="{{ $facility->image_url }}" alt="Preview" class="w-48 h-32 object-cover rounded-xl border border-border-soft">
                    <label class="flex items-center gap-2 text-xs text-danger cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-border-soft">
                        <span>Hapus foto saat disimpan</span>
                    </label>
                @endif
                <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-2 file:text-xs file:font-bold file:text-navy hover:file:bg-blue-50">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
            </button>
            <a href="{{ route('admin.facilities.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
