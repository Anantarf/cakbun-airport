<x-layouts.admin title="Dashboard">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="surface-card p-5">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wide">Berita</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-navy-dark">{{ $stats['posts_total'] }}</span>
                <span class="text-xs font-medium text-success">{{ $stats['posts_published'] }} terbit</span>
            </div>
        </div>
        <div class="surface-card p-5">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wide">Halaman Publik</div>
            <div class="mt-2 text-3xl font-extrabold text-navy-dark">{{ $stats['pages_total'] }}</div>
        </div>
        <div class="surface-card p-5">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wide">Jadwal Aktif</div>
            <div class="mt-2 text-3xl font-extrabold text-navy-dark">{{ $stats['flights_active'] }}</div>
        </div>
        <div class="surface-card p-5">
            <div class="text-xs font-semibold text-text-muted uppercase tracking-wide">Pesan Kontak</div>
            <div class="mt-2 text-3xl font-extrabold text-navy-dark">{{ $stats['messages_total'] }}</div>
        </div>
    </div>

    <div class="surface-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-base font-extrabold text-navy-dark">Aksi Cepat (Tahap 1)</h2>
                <p class="text-xs text-text-muted mt-0.5">Kelola berita, halaman informasi, dan jadwal penerbangan. Upload gambar otomatis dikonversi ke WebP.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">+ Tambah Berita</a>
                <a href="{{ route('admin.pages.create') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface text-navy-dark text-xs font-bold px-4 py-2.5 transition-colors">+ Tambah Halaman</a>
                <a href="{{ route('admin.flights.create') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface text-navy-dark text-xs font-bold px-4 py-2.5 transition-colors">+ Tambah Jadwal</a>
            </div>
        </div>

        <h3 class="text-sm font-bold text-navy-dark mb-3">Berita Terbaru</h3>
        @if ($latestPosts->isEmpty())
            <p class="text-sm text-text-muted py-6 text-center border border-dashed border-border-soft rounded-xl">Belum ada berita yang ditambahkan.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-2.5 pr-4 font-semibold">Judul</th>
                            <th class="py-2.5 px-4 font-semibold">Kategori</th>
                            <th class="py-2.5 px-4 font-semibold">Status</th>
                            <th class="py-2.5 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($latestPosts as $post)
                            <tr>
                                <td class="py-3 pr-4 font-semibold text-text-main">{{ $post->title }}</td>
                                <td class="py-3 px-4 text-text-muted">{{ $post->category?->name ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $post->status === 'published' ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                        {{ \App\Models\Post::STATUSES[$post->status] ?? $post->status }}
                                    </span>
                                </td>
                                <td class="py-3 pl-4 text-right">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.admin>
