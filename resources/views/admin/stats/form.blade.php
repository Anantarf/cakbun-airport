@php
    $isEdit = $stat->exists;
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Statistik Bandara' : 'Tambah Statistik Bandara'">
    <form method="POST" action="{{ $isEdit ? route('admin.stats.update', $stat) : route('admin.stats.store') }}" class="max-w-2xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="period_name" class="block text-sm font-semibold text-text-main mb-1.5">Nama Periode</label>
                    <input id="period_name" name="period_name" type="text" value="{{ old('period_name', $stat->period_name) }}" required placeholder="Contoh: November 2026" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="period_date" class="block text-sm font-semibold text-text-main mb-1.5">Tanggal Periode</label>
                    <input id="period_date" name="period_date" type="date" value="{{ old('period_date', $stat->period_date?->format('Y-m-d')) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="passenger_count" class="block text-sm font-semibold text-text-main mb-1.5">Jumlah Penumpang</label>
                    <input id="passenger_count" name="passenger_count" type="number" min="0" value="{{ old('passenger_count', $stat->passenger_count ?? 0) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="flight_count" class="block text-sm font-semibold text-text-main mb-1.5">Pergerakan Pesawat</label>
                    <input id="flight_count" name="flight_count" type="number" min="0" value="{{ old('flight_count', $stat->flight_count ?? 0) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="cargo_count" class="block text-sm font-semibold text-text-main mb-1.5">Kargo (kg)</label>
                    <input id="cargo_count" name="cargo_count" type="number" min="0" value="{{ old('cargo_count', $stat->cargo_count ?? 0) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer pt-1">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $stat->is_active)) class="rounded border-border-soft text-navy">
                <span>Aktif (Tampilkan di Beranda)</span>
            </label>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Statistik' }}
            </button>
            <a href="{{ route('admin.stats.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
