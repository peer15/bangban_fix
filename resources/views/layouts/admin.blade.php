<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin BANGBAN - @yield('title', 'Dashboard')</title>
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
                <p class="text-[11px] font-medium text-cyan-600 dark:text-cyan-400">Portal Admin</p>
            </div>
            <button type="button" data-sidebar-close class="md:hidden p-1.5 rounded-lg hover:bg-white/50 dark:hover:bg-white/10 shrink-0" aria-label="Tutup menu">
                <i class="ti ti-x text-slate-600 dark:text-slate-300 text-lg"></i>
            </button>
        </div>

        <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider px-5 mb-2">Navigasi</p>
        <nav class="px-2 space-y-0.5 flex-1 overflow-y-auto pb-4">
            @php
                $navItems = [
                    ['url' => '/admin', 'match' => 'admin', 'icon' => 'ti-chart-dots-3', 'label' => 'Dashboard', 'exact' => true],
                    ['url' => '/admin/mitra', 'match' => 'admin/mitra', 'icon' => 'ti-users', 'label' => 'Mitra Aktif', 'exact' => true],
                    ['url' => '/admin/mitra/pending', 'match' => 'admin/mitra/pending', 'icon' => 'ti-clock', 'label' => 'Mitra Pending', 'exact' => true],
                    ['url' => '/admin/pesanan', 'match' => 'admin/pesanan*', 'icon' => 'ti-clipboard-list', 'label' => 'Pesanan'],
                    ['url' => '/admin/user', 'match' => 'admin/user*', 'icon' => 'ti-user', 'label' => 'Pengguna'],
                    ['url' => '/admin/pembayaran', 'match' => 'admin/pembayaran*', 'icon' => 'ti-credit-card', 'label' => 'Pembayaran'],
                    ['url' => '/admin/pencairan', 'match' => 'admin/pencairan*', 'icon' => 'ti-cash', 'label' => 'Pencairan'],
                    ['url' => '/admin/peta', 'match' => 'admin/peta*', 'icon' => 'ti-map-pin', 'label' => 'Peta Mitra'],
                    ['url' => '/admin/tarif', 'match' => 'admin/tarif*', 'icon' => 'ti-tags', 'label' => 'Tarif Layanan'],
                ];
            @endphp
            @foreach($navItems as $item)
                @php $active = isset($item['exact']) && $item['exact'] ? request()->is($item['match']) : request()->is($item['match']); @endphp
                <a href="{{ $item['url'] }}" class="flex items-center gap-2.5 px-3 py-2.5 text-[13px] rounded-xl border-l-2 transition {{ $active ? 'nav-item-active' : 'nav-item' }}">
                    <i class="ti {{ $item['icon'] }} text-base"></i>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="px-5 py-4 border-t border-white/30 dark:border-white/10">
            <div class="flex items-center gap-2.5">
                @if(auth()->user()->foto_profil)
                    <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="w-8 h-8 rounded-full object-cover ring-2 ring-cyan-500/20">
                @else
                    <div class="w-8 h-8 rounded-full bg-slate-700 dark:bg-cyan-600 flex items-center justify-center text-[12px] font-medium text-white">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-medium text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-400">Administrator</p>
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
                <p class="text-sm text-slate-500 truncate">@yield('title', 'Dashboard')</p>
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
                <div class="flash-success mb-6">
                    <i class="ti ti-check text-base"></i>
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
