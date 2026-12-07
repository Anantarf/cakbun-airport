<x-layouts.admin title="Kelola Berita">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-wrap items-center gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul atau slug..."
                    class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none"
                >
                <select name="status" class="rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Post::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Filter</button>
            </form>

            <a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah Berita
            </a>
        </div>

        @if ($posts->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">
                Belum ada berita ditemukan.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Berita</th>
                            <th class="py-3 px-4 font-semibold">Kategori</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 font-semibold">Tanggal Terbit</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($posts as $post)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <div class="flex items-center gap-3">
                                        @if ($post->featured_image_url)
                                            <img src="{{ $post->featured_image_url }}" alt="" class="w-12 h-9 rounded-lg object-cover border border-border-soft shrink-0">
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-bold text-text-main truncate max-w-md">{{ $post->title }}</div>
                                            <div class="text-xs text-text-muted truncate max-w-md">/berita/{{ $post->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-text-muted">{{ $post->category?->name ?? '-' }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $post->status === 'published' ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                        {{ \App\Models\Post::STATUSES[$post->status] ?? $post->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-text-muted">{{ $post->published_at?->format('d M Y H:i') ?? '-' }}</td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Hapus berita ini?')">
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

            <div>{{ $posts->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
