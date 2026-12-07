<x-layouts.admin title="Kelola Dokumen PPID">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.ppid.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul dokumen..." class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                <select name="category" class="rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach (\App\Models\PpidDocument::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Filter</button>
            </form>

            <a href="{{ route('admin.ppid.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah Dokumen PPID
            </a>
        </div>

        @if ($documents->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">Belum ada dokumen PPID.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Judul Dokumen</th>
                            <th class="py-3 px-4 font-semibold">Kategori</th>
                            <th class="py-3 px-4 font-semibold">Sumber</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($documents as $doc)
                            <tr>
                                <td class="py-3.5 pr-4 font-bold text-text-main">{{ $doc->title }}</td>
                                <td class="py-3.5 px-4 text-xs text-text-muted">{{ $doc->category_label }}</td>
                                <td class="py-3.5 px-4 text-xs">
                                    @if ($doc->hasFile())
                                        <a href="{{ $doc->file_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-navy hover:underline">Buka Berkas</a>
                                    @else
                                        <span class="text-text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $doc->is_active ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                        {{ $doc->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.ppid.edit', $doc) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.ppid.destroy', $doc) }}" class="inline" onsubmit="return confirm('Hapus dokumen ini?')">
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
            <div>{{ $documents->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
