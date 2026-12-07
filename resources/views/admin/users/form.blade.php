@php
    $isEdit = $user->exists;
    $currentRole = old('role', $user->roles->first()?->name ?? 'admin');
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit User' : 'Tambah User'">
    <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="max-w-2xl space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="surface-card p-6 space-y-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-text-main mb-1.5">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="username" class="block text-sm font-semibold text-text-main mb-1.5">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm font-mono focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-text-main mb-1.5">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-sm font-semibold text-text-main mb-1.5">Role</label>
                    <select id="role" name="role" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}" @selected($currentRole === $role->name)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-text-main mb-1.5">
                        Kata Sandi {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '' }}
                    </label>
                    <input id="password" name="password" type="password" @required(! $isEdit) minlength="8" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold cursor-pointer pt-1">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="rounded border-border-soft text-navy">
                <span>Akun Aktif</span>
            </label>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan User' }}
            </button>
            <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-border-soft bg-white hover:bg-surface px-4 py-2.5 text-sm font-semibold text-text-main">Batal</a>
        </div>
    </form>
</x-layouts.admin>
