@php
    $isEdit = $redirect->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Redirect URL' : 'Tambah Redirect URL'">
    <form method="POST" action="{{ $isEdit ? route('admin.redirects.update', $redirect) : route('admin.redirects.store') }}" class="max-w-2xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div>
                <label for="old_path" class="block text-sm font-semibold text-text-main mb-1.5">Path Lama</label>
                <input id="old_path" name="old_path" type="text" value="{{ old('old_path', $redirect->old_path) }}" required placeholder="/halaman-lama" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm font-mono focus:border-navy focus:outline-none">
            </div>

            <div>
                <label for="new_path" class="block text-sm font-semibold text-text-main mb-1.5">Path / URL Tujuan Baru</label>
                <input id="new_path" name="new_path" type="text" value="{{ old('new_path', $redirect->new_path) }}" required placeholder="/halaman-baru" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm font-mono focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="status_code" class="block text-sm font-semibold text-text-main mb-1.5">Kode HTTP</label>
                    <select id="status_code" name="status_code" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                        <option value="301" @selected((int) old('status_code', $redirect->status_code) === 301)>301 — Permanen</option>
                        <option value="302" @selected((int) old('status_code', $redirect->status_code) === 302)>302 — Sementara</option>
                    </select>
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $redirect->is_active)) class="rounded border-border-soft text-navy">
                        <span>Aktif</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Redirect' }}
            </button>
            <a href="{{ route('admin.redirects.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
