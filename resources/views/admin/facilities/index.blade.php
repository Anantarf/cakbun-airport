<x-layouts.admin title="Kelola Fasilitas Bandara">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama fasilitas..." class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                <select name="category" class="rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach (\App\Models\Facility::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Filter</button>
            </form>

            <a href="{{ route('admin.facilities.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah Fasilitas
            </a>
        </div>

        @if ($facilities->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">Belum ada fasilitas ditambahkan.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Fasilitas</th>
                            <th class="py-3 px-4 font-semibold">Kategori</th>
                            <th class="py-3 px-4 font-semibold">Urutan</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($facilities as $facility)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <div class="flex items-center gap-3">
                                        @if ($facility->image_url)
                                            <img src="{{ $facility->image_url }}" alt="" class="w-12 h-9 rounded-lg object-cover border border-border-soft shrink-0">
                                        @endif
                                        <span class="font-bold text-text-main">{{ $facility->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-text-muted">{{ $facility->category_label }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs">{{ $facility->order }}</td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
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
            <div>{{ $facilities->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
