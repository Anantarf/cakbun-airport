<x-layouts.admin title="Kelola Halaman">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.pages.index') }}" class="flex flex-wrap items-center gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul atau slug..."
                    class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none"
                >
                <select name="status" class="rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Page::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Filter</button>
            </form>

            <a href="{{ route('admin.pages.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah Halaman
            </a>
        </div>

        @if ($pages->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">
                Belum ada halaman ditemukan.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Judul Halaman</th>
                            <th class="py-3 px-4 font-semibold">Slug</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($pages as $page)
                            <tr>
                                <td class="py-3.5 pr-4 font-bold text-text-main">{{ $page->title }}</td>
                                <td class="py-3.5 px-4 text-xs font-mono text-text-muted">/{{ $page->slug }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $page->status === 'published' ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                        {{ \App\Models\Page::STATUSES[$page->status] ?? $page->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('pages.show', $page->slug) }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-text-muted hover:text-navy">Lihat</a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline" onsubmit="return confirm('Hapus halaman ini?')">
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

            <div>{{ $pages->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
