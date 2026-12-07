<x-layouts.admin title="Kelola User & Role">
    <div class="surface-card p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-text-muted">Pengelolaan akun admin dan hak akses (khusus Super Admin).</p>
            <a href="{{ route('admin.users.create') }}" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2.5 transition-colors">
                + Tambah User
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs text-text-muted border-b border-border-soft">
                    <tr>
                        <th class="py-3 pr-4 font-semibold">Nama</th>
                        <th class="py-3 px-4 font-semibold">Username / Email</th>
                        <th class="py-3 px-4 font-semibold">Role</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 pl-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-soft">
                    @foreach ($users as $item)
                        <tr>
                            <td class="py-3.5 pr-4 font-bold text-text-main">{{ $item->name }}</td>
                            <td class="py-3.5 px-4">
                                <div class="text-xs font-mono text-text-main">{{ $item->username }}</div>
                                <div class="text-xs text-text-muted">{{ $item->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-navy">{{ $item->roles->pluck('name')->join(', ') ?: '-' }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_active ? 'bg-success-soft text-success' : 'bg-surface text-text-muted' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.users.edit', $item) }}" class="text-xs font-bold text-navy hover:underline">Edit</a>
                                @if ($item->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-danger hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $users->links() }}</div>
    </div>
</x-layouts.admin>
