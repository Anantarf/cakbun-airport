@php
    $isEdit = $announcement->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Pengumuman' : 'Tambah Pengumuman'">
    <form method="POST" action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="max-w-3xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div>
                <label for="title" class="block text-sm font-semibold text-text-main mb-1.5">Judul Pengumuman</label>
                <input id="title" name="title" type="text" value="{{ old('title', $announcement->title) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div>
                <label for="message" class="block text-sm font-semibold text-text-main mb-1.5">Pesan Singkat</label>
                <textarea id="message" name="message" rows="3" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">{{ old('message', $announcement->message) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="type" class="block text-sm font-semibold text-text-main mb-1.5">Tipe Banner</label>
                    <select id="type" name="type" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                        @foreach (\App\Models\Announcement::TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('type', $announcement->type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-text-main mb-1.5">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $announcement->sort_order ?? 0) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="action_label" class="block text-sm font-semibold text-text-main mb-1.5">Label Tombol (Opsional)</label>
                    <input id="action_label" name="action_label" type="text" value="{{ old('action_label', $announcement->action_label) }}" placeholder="Lihat Detail" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="action_url" class="block text-sm font-semibold text-text-main mb-1.5">URL Tombol (Opsional)</label>
                    <input id="action_url" name="action_url" type="url" value="{{ old('action_url', $announcement->action_url) }}" placeholder="https://..." class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="starts_at" class="block text-sm font-semibold text-text-main mb-1.5">Mulai Tayang (Opsional)</label>
                    <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $announcement->starts_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="ends_at" class="block text-sm font-semibold text-text-main mb-1.5">Selesai Tayang (Opsional)</label>
                    <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $announcement->ends_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="flex flex-wrap gap-6 pt-1">
                <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $announcement->is_active)) class="rounded border-border-soft text-navy">
                    <span>Aktif</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer">
                    <input type="checkbox" name="is_popup" value="1" @checked(old('is_popup', $announcement->is_popup)) class="rounded border-border-soft text-navy">
                    <span>Tampilkan sebagai Popup</span>
                </label>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}
            </button>
            <a href="{{ route('admin.announcements.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
