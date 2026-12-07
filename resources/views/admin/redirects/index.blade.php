<x-layouts.admin title="Kelola Redirect URL">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.redirects.index') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari path lama atau tujuan..." class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Cari</button>
            </form>

            <a href="{{ route('admin.redirects.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah Redirect
            </a>
        </div>

        @if ($redirects->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">Belum ada aturan redirect.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Path Lama</th>
                            <th class="py-3 px-4 font-semibold">Tujuan Baru</th>
                            <th class="py-3 px-4 font-semibold">Kode</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($redirects as $item)
                            <tr>
                                <td class="py-3.5 pr-4 font-mono text-xs text-text-main">{{ $item->old_path }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs text-navy">{{ $item->new_path }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs">{{ $item->status_code }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_active ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.redirects.edit', $item) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.redirects.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus redirect ini?')">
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
            <div>{{ $redirects->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
