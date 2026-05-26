<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - BANGBAN</title>
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body class="bangban-app min-h-screen font-sans antialiased text-slate-800 dark:text-slate-100">
@include('partials.mesh-background')

<div class="fixed top-4 right-4 z-50">
    <x-theme-toggle />
</div>

<div class="min-h-screen flex items-center justify-center p-6 relative z-0">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <img src="/logo.jpg" alt="BANGBAN" class="h-14 w-14 object-cover mx-auto mb-3 rounded-xl ring-2 ring-cyan-500/20">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Buat Akun Baru</h1>
            <p class="text-slate-500 text-sm mt-1">Daftar untuk mulai menggunakan BANGBAN</p>
        </div>

        @if($errors->any())
            <div class="flash-error mb-4">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/register" class="glass-card p-6 md:p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-white/60 dark:border-white/10 rounded-xl px-4 py-3 text-sm bg-white/50 dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-cyan-400/40">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-white/60 dark:border-white/10 rounded-xl px-4 py-3 text-sm bg-white/50 dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-cyan-400/40">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">No. HP</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" class="w-full border border-white/60 dark:border-white/10 rounded-xl px-4 py-3 text-sm bg-white/50 dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-cyan-400/40">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
                <input type="password" name="password" required class="w-full border border-white/60 dark:border-white/10 rounded-xl px-4 py-3 text-sm bg-white/50 dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-cyan-400/40">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required class="w-full border border-white/60 dark:border-white/10 rounded-xl px-4 py-3 text-sm bg-white/50 dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-cyan-400/40">
            </div>
            <button type="submit" class="w-full btn-primary py-3.5 rounded-xl">Daftar Sekarang</button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-4">Sudah punya akun? <a href="/login" class="text-cyan-600 dark:text-cyan-400 font-semibold hover:underline">Masuk</a></p>
    </div>
</div>
</body>
</html>
