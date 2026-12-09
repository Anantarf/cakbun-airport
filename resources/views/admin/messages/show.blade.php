<x-layouts.admin title="Detail Pesan Kontak">
    <div class="max-w-3xl space-y-5">
        <div class="surface-card p-6 space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-border-soft pb-4">
                <div>
                    @if ($message->ticket_code)
                        <span class="inline-block rounded-md bg-surface border border-border-soft px-2 py-0.5 text-xs font-mono font-bold text-navy mb-1.5">{{ $message->ticket_code }}</span>
                    @endif
                    <h2 class="text-lg font-extrabold text-navy-dark">{{ $message->subject }}</h2>
                    <p class="text-xs text-text-muted mt-1">
                        Dari <strong class="text-text-main">{{ $message->name }}</strong> ({{ $message->email }})
                        @if ($message->phone) &bull; {{ $message->phone }} @endif
                    </p>
                </div>
                <span class="text-xs text-text-muted">{{ ($message->submitted_at ?? $message->created_at)?->format('d M Y H:i') }}</span>
            </div>

            <div class="whitespace-pre-line text-sm leading-relaxed text-text-main bg-surface rounded-xl p-4 border border-border-soft">
                {{ $message->message }}
            </div>

            <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="flex flex-wrap items-center gap-3 pt-2">
                @csrf
                @method('PUT')
                <label for="status" class="text-xs font-semibold text-text-muted">Ubah Status:</label>
                <select id="status" name="status" class="rounded-xl border border-border-soft px-3 py-2 text-sm focus:border-navy focus:outline-none">
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" @selected($message->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors cursor-pointer">Simpan Status</button>
                <a href="{{ route('admin.messages.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2 text-xs font-semibold text-text-main">Kembali</a>
            </form>
        </div>
    </div>
</x-layouts.admin>
