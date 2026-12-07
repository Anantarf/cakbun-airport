<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin — Bandara Cakrabhuwana (CBN)</title>
    <link rel="icon" href="{{ asset('images/logo-blu.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-navy-dark flex items-center justify-center p-4 relative overflow-hidden">
    <div class="fixed inset-0 bg-cover bg-center opacity-25 scale-105 blur-xs" style="background-image: url('{{ asset('images/hero/hero1.jpg') }}');"></div>
    <div class="fixed inset-0 bg-gradient-to-br from-navy-dark/90 via-navy/75 to-navy-dark/95"></div>

    <main class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-2xl border border-border-soft p-7 sm:p-8">
        <div class="flex flex-col items-center text-center mb-6">
            <img src="{{ asset('images/logo-blu.png') }}" alt="Logo Bandara Cakrabhuwana" class="h-12 w-auto object-contain mb-3">
            <h1 class="text-xl font-extrabold text-navy-dark">Bandara Cakrabhuwana</h1>
            <p class="text-xs font-medium text-text-muted mt-1">Panel Administrasi Portal Resmi (CBN)</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="login" class="block text-sm font-semibold text-text-main mb-1.5">Username atau Email</label>
                <input
                    id="login"
                    name="login"
                    type="text"
                    value="{{ old('login') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="superadmin atau admin@bandara-cakrabhuwana.com"
                    class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm text-text-main focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/15"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-text-main mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm text-text-main focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/15"
                >
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-text-muted cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-border-soft text-navy focus:ring-navy/25">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-navy hover:bg-navy-dark text-white font-bold text-sm py-3 transition-colors cursor-pointer"
            >
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-border-soft text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-text-muted hover:text-navy transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Portal Publik
            </a>
            <p class="text-[11px] text-text-muted/80">&copy; {{ date('Y') }} Kantor UPBU Kelas III Cakrabhuwana Cirebon</p>
        </div>
    </main>
</body>
</html>
