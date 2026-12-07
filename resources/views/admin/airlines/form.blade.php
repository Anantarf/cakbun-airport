@php
    $isEdit = $airline->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Maskapai / Mitra' : 'Tambah Maskapai / Mitra'">
    <form method="POST" action="{{ $isEdit ? route('admin.airlines.update', $airline) : route('admin.airlines.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5"
        x-data="{
            name: @js(old('name', $airline->name ?? '')),
            slug: @js(old('slug', $airline->slug ?? '')),
            slugEdited: @js($isEdit),
            makeSlug(val) { return val.toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-'); }
        }">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-text-main mb-1.5">Nama Maskapai / Operator</label>
                    <input id="name" name="name" type="text" x-model="name" @input="if (!slugEdited) slug = makeSlug(name)" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="slug" class="block text-sm font-semibold text-text-main mb-1.5">Slug</label>
                    <input id="slug" name="slug" type="text" x-model="slug" @input="slugEdited = true" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm font-mono focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <label for="routes" class="block text-sm font-semibold text-text-main mb-1.5">Rute / Keterangan Layanan</label>
                <input id="routes" name="routes" type="text" value="{{ old('routes', $airline->routes) }}" placeholder="Contoh: Sekolah Penerbang / Charter" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-text-main mb-1.5">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $airline->sort_order ?? 0) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $airline->is_active)) class="rounded border-border-soft text-navy">
                        <span>Aktif</span>
                    </label>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-text-main">Logo (Auto WebP untuk JPG/PNG, SVG tetap)</label>
                @if ($airline->logo_url)
                    <img src="{{ $airline->logo_url }}" alt="Preview" class="h-14 w-auto object-contain rounded-lg border border-border-soft bg-white p-2">
                    <label class="flex items-center gap-2 text-xs text-danger cursor-pointer">
                        <input type="checkbox" name="remove_logo" value="1" class="rounded border-border-soft">
                        <span>Hapus logo saat disimpan</span>
                    </label>
                @endif
                <input type="file" name="logo_file" accept="image/jpeg,image/png,image/webp,image/svg+xml" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-2 file:text-xs file:font-bold file:text-navy hover:file:bg-blue-50">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Maskapai' }}
            </button>
            <a href="{{ route('admin.airlines.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
