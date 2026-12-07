<x-layouts.admin title="Kelola Statistik Bandara">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-text-muted">Data statistik pergerakan penumpang, pesawat, dan kargo yang ditampilkan di beranda.</p>
            <a href="{{ route('admin.stats.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah Statistik
            </a>
        </div>

        @if ($stats->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">Belum ada data statistik bandara.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Periode</th>
                            <th class="py-3 px-4 font-semibold">Penumpang</th>
                            <th class="py-3 px-4 font-semibold">Pergerakan Pesawat</th>
                            <th class="py-3 px-4 font-semibold">Kargo (kg)</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($stats as $stat)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <div class="font-bold text-text-main">{{ $stat->period_name }}</div>
                                    <div class="text-xs text-text-muted">{{ $stat->period_date?->format('Y-m-d') }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs">{{ number_format($stat->passenger_count) }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs">{{ number_format($stat->flight_count) }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs">{{ number_format($stat->cargo_count) }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $stat->is_active ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                        {{ $stat->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.stats.edit', $stat) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.stats.destroy', $stat) }}" class="inline" onsubmit="return confirm('Hapus statistik ini?')">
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
            <div>{{ $stats->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
