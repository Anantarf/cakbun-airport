<x-layouts.admin title="Pustaka Media">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.media.index') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama file atau alt text..." class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Cari</button>
            </form>

            <a href="{{ route('admin.media.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Unggah Media
            </a>
        </div>

        @if ($mediaItems->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">Belum ada file media diunggah.</div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($mediaItems as $item)
                    <div class="rounded-xl border border-border-soft bg-white overflow-hidden flex flex-col">
                        <div class="h-32 bg-surface flex items-center justify-center overflow-hidden">
                            @if (str_starts_with((string) $item->mime_type, 'image/'))
                                <img src="{{ $item->url }}" alt="{{ $item->alt_text }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-xs font-bold text-text-muted uppercase">{{ pathinfo($item->filename, PATHINFO_EXTENSION) ?: 'FILE' }}</span>
                            @endif
                        </div>
                        <div class="p-3 space-y-1 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-xs font-bold text-text-main truncate" title="{{ $item->filename }}">{{ $item->filename }}</div>
                                <div class="text-[11px] text-text-muted">{{ number_format(($item->size ?? 0) / 1024, 1) }} KB</div>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-border-soft">
                                <a href="{{ route('admin.media.edit', $item) }}" class="text-[11px] font-bold text-navy hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Hapus media ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] font-bold text-danger hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div>{{ $mediaItems->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
