<x-layouts.admin title="Kelola Pengumuman">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau isi..." class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Cari</button>
            </form>

            <a href="{{ route('admin.announcements.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah Pengumuman
            </a>
        </div>

        @if ($announcements->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">Belum ada pengumuman.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Judul</th>
                            <th class="py-3 px-4 font-semibold">Tipe</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($announcements as $item)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <div class="font-bold text-text-main">{{ $item->title }}</div>
                                    <div class="text-xs text-text-muted truncate max-w-md">{{ $item->message }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-text-muted">{{ \App\Models\Announcement::TYPES[$item->type] ?? $item->type }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_active ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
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
            <div>{{ $announcements->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
