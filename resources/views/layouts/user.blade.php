<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BANGBAN - @yield('title', 'Tambal Ban Online')</title>
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    @stack('head')
</head>
<body class="bangban-app min-h-screen font-sans antialiased text-slate-800 dark:text-slate-100">
@include('partials.mesh-background')

<div class="layout-shell">
    <div id="sidebar-overlay" class="hidden md:hidden" aria-hidden="true"></div>

    <aside id="app-sidebar" class="app-sidebar md:m-3">
        <div class="flex items-center gap-2.5 px-5 pt-5 pb-4">
            <img src="/logo.jpg" alt="BANGBAN" class="w-9 h-9 rounded-[10px] object-cover ring-2 ring-cyan-500/20 shrink-0">
            <div class="flex-1 min-w-0">
                <p class="text-[15px] font-semibold text-slate-900 dark:text-white">BANGBAN</p>
                <p class="text-[11px] font-medium text-cyan-600 dark:text-cyan-400">Portal Pelanggan</p>
            </div>
            <button type="button" data-sidebar-close class="md:hidden p-1.5 rounded-lg hover:bg-white/50 dark:hover:bg-white/10 shrink-0" aria-label="Tutup menu">
                <i class="ti ti-x text-slate-600 dark:text-slate-300 text-lg"></i>
            </button>
        </div>

        <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider px-5 mb-2">Menu</p>
        <nav class="px-2 space-y-0.5 flex-1 overflow-y-auto">
            <a href="/" class="flex items-center gap-2.5 px-3 py-2.5 text-[13px] rounded-xl border-l-2 transition {{ request()->is('/') ? 'nav-item-active' : 'nav-item' }}">
                <i class="ti ti-home text-base"></i> Beranda
            </a>
            <a href="/pesan" class="flex items-center gap-2.5 px-3 py-2.5 text-[13px] rounded-xl border-l-2 transition {{ request()->is('pesan*') ? 'nav-item-active' : 'nav-item' }}">
                <i class="ti ti-shopping-cart text-base"></i> Pesan Layanan
            </a>
            <a href="/riwayat" class="flex items-center gap-2.5 px-3 py-2.5 text-[13px] rounded-xl border-l-2 transition {{ request()->is('riwayat*') ? 'nav-item-active' : 'nav-item' }}">
                <i class="ti ti-history text-base"></i> Riwayat
            </a>
            <a href="/chat" class="flex items-center gap-2.5 px-3 py-2.5 text-[13px] rounded-xl border-l-2 transition {{ request()->is('*chat*') ? 'nav-item-active' : 'nav-item' }}">
                <i class="ti ti-message-circle text-base"></i> Chat
                <span id="sidebar-chat-badge" class="hidden ml-auto min-w-[20px] h-5 px-1 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center"></span>
            </a>
            <a href="/sos" class="flex items-center gap-2.5 px-3 py-2.5 text-[13px] rounded-xl border-l-2 transition {{ request()->is('sos*') ? 'nav-item-active' : 'nav-item' }}">
                <i class="ti ti-alert-triangle text-base"></i> SOS Darurat
            </a>
        </nav>

        <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider px-5 mt-4 mb-2">Akun</p>
        <nav class="px-2 pb-2">
            <a href="/profil" class="flex items-center gap-2.5 px-3 py-2.5 text-[13px] rounded-xl border-l-2 transition {{ request()->is('profil*') ? 'nav-item-active' : 'nav-item' }}">
                <i class="ti ti-user-circle text-base"></i> Profil
            </a>
        </nav>

        <div class="px-5 py-4 border-t border-white/30 dark:border-white/10">
            <div class="flex items-center gap-2.5">
                @if(auth()->user()->foto_profil)
                    <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="w-8 h-8 rounded-full object-cover ring-2 ring-cyan-500/20">
                @else
                    <div class="w-8 h-8 rounded-full bg-cyan-500/15 flex items-center justify-center text-[12px] font-medium text-cyan-700 dark:text-cyan-300">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-medium text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-400">Pelanggan</p>
                </div>
            </div>
        </div>
    </aside>

    <div class="layout-main">
        <header class="layout-topbar">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAppSidebar()" class="md:hidden p-1.5 rounded-xl hover:bg-white/50 dark:hover:bg-white/10 shrink-0" aria-label="Buka menu">
                    <i class="ti ti-menu-2 text-slate-600 dark:text-slate-300 text-lg"></i>
                </button>
                <p class="text-sm text-slate-500 truncate">@yield('title', 'Beranda')</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <x-theme-toggle />
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="w-9 h-9 rounded-xl glass-panel flex items-center justify-center hover:scale-105 transition" title="Keluar">
                        <i class="ti ti-logout text-slate-500 dark:text-slate-300 text-base"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 px-4 md:px-2 pb-6 overflow-y-auto overflow-x-hidden">
            @if(session('success'))
                <div class="flash-success mb-5">
                    <i class="ti ti-check text-base"></i>
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script>
function checkChatUnread() {
    fetch('/chat/unread').then(r=>r.json()).then(d=>{
        const badge = document.getElementById('sidebar-chat-badge');
        if (!badge) return;
        if (d.count > 0) {
            badge.textContent = d.count > 9 ? '9+' : d.count;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    }).catch(()=>{});
}
checkChatUnread();
setInterval(checkChatUnread, 5000);
</script>
@stack('scripts')
</body>
</html>
