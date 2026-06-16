@extends('layouts.admin')
@section('title', 'Pengguna')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-900 dark:text-white">Daftar Pengguna</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $users->total() }} pengguna terdaftar</p>
    </div>
</div>

<div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 dark:border-white/10 bg-slate-50 dark:bg-white/5">
                <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300 text-xs uppercase tracking-wider">Pengguna</th>
                <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300 text-xs uppercase tracking-wider">Kontak</th>
                <th class="text-center px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300 text-xs uppercase tracking-wider">Total Pesanan</th>
                <th class="text-center px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300 text-xs uppercase tracking-wider">Pesanan Selesai</th>
                <th class="text-right px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300 text-xs uppercase tracking-wider">Total Pengeluaran</th>
                <th class="text-left px-5 py-3.5 font-semibold text-slate-600 dark:text-slate-300 text-xs uppercase tracking-wider">Bergabung</th>
                <th class="w-8"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50 dark:divide-white/5">
            @forelse($users as $user)
            @php
                $selesai = $user->pesanans->where('status', 'selesai');
                $totalPengeluaran = $selesai->sum('total_biaya');
            @endphp
            <tr class="hover:bg-slate-50 dark:hover:bg-white/5 transition cursor-pointer" onclick="window.location='/admin/user/{{ $user->id }}'">
                {{-- Avatar + Nama --}}
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/' . $user->foto_profil) }}" class="w-9 h-9 rounded-full object-cover ring-2 ring-slate-100 dark:ring-white/10 shrink-0">
                        @else
                            <div class="w-9 h-9 rounded-full bg-cyan-500/15 dark:bg-cyan-500/20 flex items-center justify-center text-[12px] font-bold text-cyan-700 dark:text-cyan-300 shrink-0">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 dark:text-white text-sm truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">#{{ $user->id }}</p>
                        </div>
                    </div>
                </td>

                {{-- Kontak --}}
                <td class="px-5 py-4">
                    <p class="text-slate-700 dark:text-slate-300 text-sm">{{ $user->email }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1">
                        <i class="ti ti-phone text-xs"></i>
                        {{ $user->phone ?? '-' }}
                    </p>
                </td>

                {{-- Total Pesanan --}}
                <td class="px-5 py-4 text-center">
                    <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $user->total_pesanan }}</span>
                </td>

                {{-- Pesanan Selesai --}}
                <td class="px-5 py-4 text-center">
                    <span class="text-sm font-semibold text-emerald-600">{{ $selesai->count() }}</span>
                </td>

                {{-- Total Pengeluaran --}}
                <td class="px-5 py-4 text-right">
                    <span class="text-sm font-semibold text-slate-900 dark:text-white">
                        Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                    </span>
                </td>

                {{-- Bergabung --}}
                <td class="px-5 py-4">
                    <p class="text-sm text-slate-600 dark:text-slate-300">{{ $user->created_at->format('d M Y') }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $user->created_at->diffForHumans() }}</p>
                </td>
                <td class="px-3 py-4 text-slate-300 dark:text-slate-600">
                    <i class="ti ti-chevron-right text-sm"></i>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-slate-400 dark:text-slate-500">
                    <i class="ti ti-users text-3xl block mb-2"></i>
                    Belum ada pengguna terdaftar
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($users->hasPages())
<div class="mt-4">{{ $users->links() }}</div>
@endif

@endsection
