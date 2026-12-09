<x-layouts.admin title="Pesan Kontak Masuk">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.messages.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari pengirim, email, subjek..." class="rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                <select name="status" class="rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl border border-border-soft bg-surface hover:bg-white px-3.5 py-2 text-xs font-bold text-navy-dark cursor-pointer">Filter</button>
            </form>
        </div>

        @if ($messages->isEmpty())
            <div class="rounded-xl border border-dashed border-border-soft py-12 text-center text-sm text-text-muted">Belum ada pesan kontak masuk.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted border-b border-border-soft">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">Tiket & Pengirim</th>
                            <th class="py-3 px-4 font-semibold">Subjek</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 font-semibold">Tanggal</th>
                            <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach ($messages as $msg)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    @if ($msg->ticket_code)
                                        <div class="text-[11px] font-mono font-bold text-navy">{{ $msg->ticket_code }}</div>
                                    @endif
                                    <div class="font-bold text-text-main">{{ $msg->name }}</div>
                                    <div class="text-xs text-text-muted">{{ $msg->email }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-text-main">{{ $msg->subject }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $msg->status === 'new' ? 'bg-danger-soft text-danger' : ($msg->status === 'replied' ? 'bg-success-soft text-success' : 'bg-surface text-text-muted') }}">
                                        {{ $statuses[$msg->status] ?? $msg->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-text-muted">{{ ($msg->submitted_at ?? $msg->created_at)?->format('d M Y H:i') }}</td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="text-xs font-bold text-navy hover:underline">Detail</a>
                                    <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" class="inline" onsubmit="return confirm('Hapus pesan ini?')">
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
            <div>{{ $messages->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
