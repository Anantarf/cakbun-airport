@php
    $isEdit = $report->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Laporan Survei' : 'Tambah Laporan Survei'">
    <form method="POST" action="{{ $isEdit ? route('admin.surveys.update', $report) : route('admin.surveys.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div>
                <label for="title" class="block text-sm font-semibold text-text-main mb-1.5">Judul Laporan</label>
                <input id="title" name="title" type="text" value="{{ old('title', $report->title) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="period_date" class="block text-sm font-semibold text-text-main mb-1.5">Tanggal Periode</label>
                    <input id="period_date" name="period_date" type="date" value="{{ old('period_date', $report->period_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-text-main mb-1.5">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $report->sort_order ?? 0) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-text-main mb-1.5">Keterangan</label>
                <textarea id="description" name="description" rows="2" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">{{ old('description', $report->description) }}</textarea>
            </div>

            <div>
                <label for="external_url" class="block text-sm font-semibold text-text-main mb-1.5">URL Eksternal / Google Drive (Opsional)</label>
                <input id="external_url" name="external_url" type="url" value="{{ old('external_url', $report->external_url) }}" placeholder="https://..." class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-text-main">File Laporan (PDF/Office)</label>
                    @if ($report->file_path)
                        <div class="text-xs text-text-muted">File: {{ basename($report->file_path) }}</div>
                        <label class="flex items-center gap-2 text-xs text-danger cursor-pointer">
                            <input type="checkbox" name="remove_file" value="1" class="rounded border-border-soft">
                            <span>Hapus file</span>
                        </label>
                    @endif
                    <input type="file" name="file" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-2 file:text-xs file:font-bold file:text-navy hover:file:bg-blue-50">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-text-main">Cover (Auto WebP)</label>
                    @if ($report->cover_image)
                        <img src="{{ \App\Support\MediaStorage::disk()->url($report->cover_image) }}" alt="" class="h-20 w-auto rounded-lg border border-border-soft object-cover">
                        <label class="flex items-center gap-2 text-xs text-danger cursor-pointer">
                            <input type="checkbox" name="remove_cover" value="1" class="rounded border-border-soft">
                            <span>Hapus cover</span>
                        </label>
                    @endif
                    <input type="file" name="cover_image_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-2 file:text-xs file:font-bold file:text-navy hover:file:bg-blue-50">
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer pt-1">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $report->is_active)) class="rounded border-border-soft text-navy">
                <span>Tampilkan di Halaman Survei</span>
            </label>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Laporan' }}
            </button>
            <a href="{{ route('admin.surveys.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
