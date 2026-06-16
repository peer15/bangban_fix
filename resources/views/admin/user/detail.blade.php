@extends('layouts.admin')
@section('title', 'Detail Pengguna')

@section('content')

{{-- Back + Header --}}
<div class="flex items-center gap-3 mb-6">
    <a href="/admin/user" class="w-9 h-9 rounded-xl bg-white dark:bg-white/5 border border-slate-100 dark:border-white/10 flex items-center justify-center hover:shadow-sm transition">
        <i class="ti ti-arrow-left text-slate-500 dark:text-slate-300"></i>
    </a>
    <div>
        <h1 class="text-xl font-bold text-slate-900 dark:text-white">Detail Pengguna</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Data lengkap & riwayat pesanan</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    {{-- Left: Profile Card --}}
    <div class="lg:col-span-1 space-y-4">

        {{-- Profile --}}
        <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-6 text-center">
            @if($user->foto_profil)
                <img src="{{ asset('storage/' . $user->foto_profil) }}" class="w-20 h-20 rounded-full object-cover mx-auto ring-4 ring-slate-100 dark:ring-white/10 mb-4">
            @else
                <div class="w-20 h-20 rounded-full bg-cyan-500/15 dark:bg-cyan-500/20 flex items-center justify-center text-2xl font-bold text-cyan-700 dark:text-cyan-300 mx-auto mb-4">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $user->name }}</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $user->email }}</p>
            <div class="mt-3 inline-flex items-center gap-1.5 bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 text-xs font-semibold px-3 py-1 rounded-full">
                <i class="ti ti-user text-xs"></i> Pengguna
            </div>
        </div>

        {{-- Info --}}
        <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5 space-y-3">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Informasi</h3>
            <div class="flex items-center gap-3 text-sm">
                <i class="ti ti-phone text-slate-400 w-4 shrink-0"></i>
                <span class="text-slate-700 dark:text-slate-300">{{ $user->phone ?? '-' }}</span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <i class="ti ti-calendar text-slate-400 w-4 shrink-0"></i>
                <span class="text-slate-700 dark:text-slate-300">{{ $user->created_at->format('d M Y') }}</span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <i class="ti ti-hash text-slate-400 w-4 shrink-0"></i>
                <span class="text-slate-700 dark:text-slate-300">ID: {{ $user->id }}</span>
            </div>
        </div>

        {{-- Stats --}}
        <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Statistik</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Total Pesanan</span>
                    <span class="font-bold text-slate-900 dark:text-white">{{ $stats['total'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Selesai</span>
                    <span class="font-bold text-emerald-600">{{ $stats['selesai'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Dibatalkan</span>
                    <span class="font-bold text-red-500">{{ $stats['dibatalkan'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Sedang Berjalan</span>
                    <span class="font-bold text-cyan-600">{{ $stats['berjalan'] }}</span>
                </div>
                <div class="border-t border-slate-100 dark:border-white/10 pt-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-600 dark:text-slate-400">Total Pengeluaran</span>
                        <span class="font-bold text-slate-900 dark:text-white">Rp {{ number_format($stats['total_pengeluaran'], 0, ',', '.') }}</span>
                    </div>
                </div>
                @if($stats['avg_rating_diberikan'])
                <div class="flex justify-between items-center">
                    <span class="text-sm text-slate-600 dark:text-slate-400">Avg Rating Diberikan</span>
                    <span class="font-bold text-amber-500 flex items-center gap-1">
                        <i class="ti ti-star-filled text-xs"></i>
                        {{ number_format($stats['avg_rating_diberikan'], 1) }}
                    </span>
                </div>
                @endif
            </div>
        </div>

        {{-- Layanan Favorit --}}
        @if($layananCount->isNotEmpty())
        <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Layanan Terpilih</h3>
            @php
                $layananEmoji = ['tambal-ban' => '🔧', 'isi-angin' => '💨', 'ganti-ban' => '🛞'];
                $layananName = ['tambal-ban' => 'Tambal Ban', 'isi-angin' => 'Isi Angin', 'ganti-ban' => 'Ganti Ban'];
            @endphp
            @foreach($layananCount->sortDesc() as $layanan => $count)
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-slate-700 dark:text-slate-300">{{ $layananEmoji[$layanan] ?? '🔧' }} {{ $layananName[$layanan] ?? $layanan }}</span>
                <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $count }}x</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Right: Riwayat Pesanan --}}
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 dark:border-white/10 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900 dark:text-white">Riwayat Pesanan</h3>
                <span class="text-xs text-slate-400">{{ $pesanans->count() }} total</span>
            </div>

            @php
                $statusColors = [
                    'mencari_mitra' => 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300',
                    'mitra_menuju' => 'bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-300',
                    'dikerjakan' => 'bg-violet-100 dark:bg-violet-500/20 text-violet-700 dark:text-violet-300',
                    'selesai' => 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300',
                    'dibatalkan' => 'bg-red-100 dark:bg-red-500/20 text-red-600 dark:text-red-400',
                    'menunggu_bayar' => 'bg-slate-100 dark:bg-slate-500/20 text-slate-600 dark:text-slate-300',
                ];
                $statusLabels = [
                    'mencari_mitra' => 'Mencari Mitra', 'mitra_menuju' => 'Mitra Menuju',
                    'dikerjakan' => 'Dikerjakan', 'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan', 'menunggu_bayar' => 'Menunggu Bayar',
                ];
            @endphp

            @forelse($pesanans as $p)
            <div class="px-5 py-4 border-b border-slate-50 dark:border-white/5 hover:bg-slate-50/50 dark:hover:bg-white/5 transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-slate-900 dark:text-white text-sm">{{ $p->nama_layanan }}</span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $statusColors[$p->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $statusLabels[$p->status] ?? $p->status }}
                            </span>
                            @if($p->pembayaran === 'ewallet')
                            <span class="text-[10px] bg-violet-100 dark:bg-violet-500/20 text-violet-700 dark:text-violet-300 px-1.5 py-0.5 rounded font-medium">💳 E-Wallet</span>
                            @else
                            <span class="text-[10px] bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-300 px-1.5 py-0.5 rounded font-medium">💵 Tunai</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-4 mt-1.5 flex-wrap">
                            <span class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                <i class="ti ti-user-cog text-[10px]"></i>
                                {{ $p->mitra?->user?->name ?? 'Belum ada mitra' }}
                            </span>
                            <span class="text-xs text-slate-400 flex items-center gap-1">
                                <i class="ti ti-clock text-[10px]"></i>
                                {{ $p->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>
                        @if($p->catatan_lokasi)
                        <p class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                            <i class="ti ti-map-pin text-[10px]"></i>
                            {{ $p->catatan_lokasi }}
                        </p>
                        @endif
                        @if($p->rating)
                        <div class="mt-1.5 flex items-center gap-1 text-amber-500">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="ti {{ $i <= $p->rating->bintang ? 'ti-star-filled' : 'ti-star' }} text-xs"></i>
                            @endfor
                            @if($p->rating->ulasan)
                            <span class="text-[11px] text-slate-400 ml-1">"{{ Str::limit($p->rating->ulasan, 40) }}"</span>
                            @endif
                        </div>
                        @endif
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-bold text-slate-900 dark:text-white text-sm">Rp {{ number_format($p->total_biaya, 0, ',', '.') }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $p->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="py-12 text-center text-slate-400">
                <i class="ti ti-clipboard-list text-3xl block mb-2"></i>
                Belum ada pesanan
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
