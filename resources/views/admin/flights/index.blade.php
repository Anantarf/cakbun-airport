<x-layouts.admin title="Kelola Jadwal Penerbangan">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.flights.index') }}" class="flex flex-wrap items-center gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari maskapai, nomor, rute..."
                    class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none"
                >
                <select name="type" class="rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                    <option value="">Semua Tipe</option>
                    <option value="keberangkatan" @selected($type === 'keberangkatan')>Keberangkatan</option>
                    <option value="kedatangan" @selected($type === 'kedatangan')>Kedatangan</option>
                </select>
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Filter</button>
            </form>

            <a href="{{ route('admin.flights.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah Jadwal
            </a>
        </div>

        @if ($schedules->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">
                Belum ada jadwal penerbangan.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Maskapai / Operator</th>
                            <th class="py-3 px-4 font-semibold">Tipe</th>
                            <th class="py-3 px-4 font-semibold">Rute</th>
                            <th class="py-3 px-4 font-semibold">Waktu (WIB)</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($schedules as $item)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <div class="font-bold text-text-main">{{ $item->airline }}</div>
                                    <div class="text-xs text-text-muted">{{ $item->flight_number }}</div>
                                </td>
                                <td class="py-3.5 px-4 capitalize text-text-muted">{{ $item->type }}</td>
                                <td class="py-3.5 px-4 text-xs text-text-main">{{ $item->route_from }} &rarr; {{ $item->route_to }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs">
                                    {{ $item->type === 'keberangkatan' ? ($item->departure_time?->format('H:i') ?? '-') : ($item->arrival_time?->format('H:i') ?? '-') }} WIB
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_active ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.flights.edit', $item) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.flights.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-danger hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>{{ $schedules->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
