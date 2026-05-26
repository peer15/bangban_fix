<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - BANGBAN</title>
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body class="bangban-app min-h-screen font-sans antialiased text-slate-800 dark:text-slate-100">
@include('partials.mesh-background')

<div class="fixed top-4 right-4 z-50">
    <x-theme-toggle />
</div>

<div class="min-h-screen flex relative z-0">
    <div class="hidden lg:flex lg:w-1/2 items-center justify-center p-12">
        <div class="glass-panel rounded-3xl p-10 max-w-md w-full">
            <div class="text-center mb-8">
                <img src="/logo.jpg" alt="BANGBAN" class="h-20 w-20 object-cover mx-auto mb-4 rounded-2xl ring-2 ring-cyan-500/20">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">BANGBAN</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2">Tambal Ban Online Jepara</p>
            </div>
            <ul class="space-y-3">
                <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300">
                    <span class="w-9 h-9 rounded-xl bg-cyan-500/10 flex items-center justify-center"><i class="ti ti-tool text-cyan-600 dark:text-cyan-400"></i></span>
                    Teknisi datang ke lokasi kamu
                </li>
                <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300">
                    <span class="w-9 h-9 rounded-xl bg-cyan-500/10 flex items-center justify-center"><i class="ti ti-map-pin text-cyan-600 dark:text-cyan-400"></i></span>
                    GPS tracking real-time
                </li>
                <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300">
                    <span class="w-9 h-9 rounded-xl bg-cyan-500/10 flex items-center justify-center"><i class="ti ti-credit-card text-cyan-600 dark:text-cyan-400"></i></span>
                    Harga transparan, bayar mudah
                </li>
            </ul>
        </div>
    </div>

    <div class="flex-1 flex items-center justify-center p-6 md:p-12">
        <div class="w-full max-w-md">
            <div class="lg:hidden text-center mb-8">
                <img src="/logo.jpg" alt="BANGBAN" class="h-14 w-14 object-cover mx-auto mb-3 rounded-xl ring-2 ring-cyan-500/20">
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">BANGBAN</h1>
            </div>

            <div class="glass-card p-6 md:p-8">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Masuk ke akun</h2>
                <p class="text-slate-500 text-sm mt-1">Selamat datang kembali.</p>

                @if($errors->any())
                    <div class="flash-error mt-4">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="/login" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full border border-white/60 dark:border-white/10 rounded-xl px-4 py-3 text-sm bg-white/50 dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-cyan-400/40"
                            placeholder="nama@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
                        <input type="password" name="password" required
                            class="w-full border border-white/60 dark:border-white/10 rounded-xl px-4 py-3 text-sm bg-white/50 dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-cyan-400/40"
                            placeholder="••••••••">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                        <input type="checkbox" name="remember" class="rounded text-cyan-600 focus:ring-cyan-400">
                        Ingat saya
                    </label>
                    <button type="submit" class="w-full btn-primary py-3.5 rounded-xl">Masuk</button>
                </form>

                <div class="mt-6 text-center space-y-2 text-sm text-slate-500">
                    <p>Belum punya akun? <a href="/register" class="text-cyan-600 dark:text-cyan-400 font-semibold hover:underline">Daftar</a></p>
                    <p>Ingin jadi mitra? <a href="/daftar-mitra" class="text-cyan-600 dark:text-cyan-400 font-semibold hover:underline">Daftar Mitra</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
