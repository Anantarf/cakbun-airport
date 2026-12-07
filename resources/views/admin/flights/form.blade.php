@php
    $isEdit = $flight->exists;
    $selectedDays = old('days', $flight->days ?? []);
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Jadwal Penerbangan' : 'Tambah Jadwal Penerbangan'">
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.flights.update', $flight) : route('admin.flights.store') }}"
        class="max-w-3xl space-y-5"
        x-data="{ type: @js(old('type', $flight->type ?? 'keberangkatan')) }"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="type" class="block text-sm font-semibold text-text-main mb-1.5">Tipe Penerbangan</label>
                    <select id="type" name="type" x-model="type" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                        <option value="keberangkatan">Keberangkatan (Dari CBN)</option>
                        <option value="kedatangan">Kedatangan (Ke CBN)</option>
                    </select>
                </div>

                <div>
                    <label for="flight_number" class="block text-sm font-semibold text-text-main mb-1.5">Nomor Penerbangan / Callsign</label>
                    <input id="flight_number" name="flight_number" type="text" value="{{ old('flight_number', $flight->flight_number) }}" required placeholder="Contoh: PK-AAA" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <label for="airline" class="block text-sm font-semibold text-text-main mb-1.5">Maskapai / Operator / Sekolah Penerbang</label>
                <input id="airline" name="airline" type="text" value="{{ old('airline', $flight->airline) }}" required placeholder="Contoh: Angkasa Aviation Academy / Susi Air" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div x-show="type === 'kedatangan'" x-cloak>
                    <label for="route_from" class="block text-sm font-semibold text-text-main mb-1.5">Bandara Asal</label>
                    <input id="route_from" name="route_from" type="text" value="{{ old('route_from', $flight->route_from) }}" placeholder="Contoh: Halim Perdanakusuma (HLP)" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>

                <div x-show="type === 'keberangkatan'">
                    <label for="route_to" class="block text-sm font-semibold text-text-main mb-1.5">Bandara Tujuan</label>
                    <input id="route_to" name="route_to" type="text" value="{{ old('route_to', $flight->route_to) }}" placeholder="Contoh: Halim Perdanakusuma (HLP)" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>

                <div x-show="type === 'keberangkatan'">
                    <label for="departure_time" class="block text-sm font-semibold text-text-main mb-1.5">Jam Keberangkatan (WIB)</label>
                    <input id="departure_time" name="departure_time" type="time" value="{{ old('departure_time', $flight->departure_time?->format('H:i')) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>

                <div x-show="type === 'kedatangan'" x-cloak>
                    <label for="arrival_time" class="block text-sm font-semibold text-text-main mb-1.5">Jam Kedatangan (WIB)</label>
                    <input id="arrival_time" name="arrival_time" type="time" value="{{ old('arrival_time', $flight->arrival_time?->format('H:i')) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <span class="block text-sm font-semibold text-text-main mb-2">Hari Operasional</span>
                <div class="flex flex-wrap gap-2">
                    @foreach ($dayOptions as $day)
                        <label class="inline-flex items-center gap-1.5 rounded-xl border border-border-soft bg-surface px-3 py-1.5 text-xs font-semibold cursor-pointer">
                            <input type="checkbox" name="days[]" value="{{ $day }}" @checked(in_array($day, $selectedDays, true)) class="rounded border-border-soft text-navy">
                            <span>{{ $day }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-text-main mb-1.5">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $flight->sort_order ?? 0) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>

                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $flight->is_active)) class="rounded border-border-soft text-navy">
                        <span>Jadwal Aktif (Tampilkan di Publik)</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-semibold text-text-main mb-1.5">Catatan (Opsional)</label>
                <textarea id="notes" name="notes" rows="2" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">{{ old('notes', $flight->notes) }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
            </button>
            <a href="{{ route('admin.flights.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">
                Batal
            </a>
        </div>
    </form>
</x-layouts.admin>
