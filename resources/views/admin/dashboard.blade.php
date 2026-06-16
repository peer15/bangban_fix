@extends('layouts.admin')
@section('title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Dashboard</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 bg-white dark:bg-white/5 border border-slate-100 dark:border-white/10 rounded-xl px-3 py-2">
        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
        Live
    </div>
</div>

{{-- KPI Row 1 --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
    @php
        $kpis = [
            ['label' => 'Total Pengguna', 'value' => number_format($totalUser), 'icon' => 'ti-users', 'color' => 'blue', 'sub' => 'Terdaftar'],
            ['label' => 'Mitra Aktif', 'value' => $mitraAktif, 'icon' => 'ti-user-check', 'color' => 'emerald', 'sub' => "dari $totalMitra total"],
            ['label' => 'Pesanan Hari Ini', 'value' => $pesananHariIni, 'icon' => 'ti-clipboard-list', 'color' => 'orange', 'sub' => "$pesananMingguIni minggu ini"],
            ['label' => 'Pendapatan Bulan Ini', 'value' => 'Rp ' . number_format($pendapatanBulan / 1000, 0) . 'K', 'icon' => 'ti-coin', 'color' => 'violet',
             'sub' => $pendapatanBulanLalu > 0 ? ($pendapatanBulan >= $pendapatanBulanLalu ? '↑ ' : '↓ ') . number_format(abs($pendapatanBulan - $pendapatanBulanLalu) / 1000, 0) . 'K vs bln lalu' : 'vs bulan lalu'],
        ];
        $colorMap = [
            'blue' => 'bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400',
            'emerald' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
            'orange' => 'bg-orange-50 dark:bg-orange-500/10 text-orange-600 dark:text-orange-400',
            'violet' => 'bg-violet-50 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400',
        ];
    @endphp
    @foreach($kpis as $kpi)
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5 hover:shadow-md transition">
        <div class="flex items-start justify-between mb-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center {{ $colorMap[$kpi['color']] }}">
                <i class="ti {{ $kpi['icon'] }} text-base"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $kpi['value'] }}</p>
        <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-0.5">{{ $kpi['label'] }}</p>
        <p class="text-[11px] text-slate-400 mt-0.5">{{ $kpi['sub'] }}</p>
    </div>
    @endforeach
</div>

{{-- KPI Row 2 --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 p-4 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-500/10 text-amber-600 flex items-center justify-center">
            <i class="ti ti-clock text-sm"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-amber-600">{{ $mitraPending }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400">Mitra Pending</p>
        </div>
        @if($mitraPending > 0)
        <a href="/admin/mitra/pending" class="ml-auto text-xs text-amber-600 font-medium hover:underline">Cek →</a>
        @endif
    </div>
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 p-4 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-500/10 text-cyan-600 flex items-center justify-center">
            <i class="ti ti-loader text-sm"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-cyan-600">{{ $pesananBerjalan }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400">Pesanan Berjalan</p>
        </div>
    </div>
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 p-4 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
            <i class="ti ti-circle-check text-sm"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-emerald-600">{{ $pesananSelesai }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400">Pesanan Selesai</p>
        </div>
    </div>
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 p-4 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-orange-50 dark:bg-orange-500/10 text-orange-600 flex items-center justify-center">
            <i class="ti ti-cash text-sm"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-orange-600">{{ $pencairanPending->count() }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400">Pencairan Pending</p>
        </div>
        @if($pencairanPending->count() > 0)
        <a href="/admin/pencairan" class="ml-auto text-xs text-orange-600 font-medium hover:underline">Proses →</a>
        @endif
    </div>
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    {{-- Pesanan Chart (2/3) --}}
    <div class="lg:col-span-2 bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-semibold text-slate-900 dark:text-white text-sm">Pesanan 7 Hari Terakhir</h3>
                <p class="text-xs text-slate-400 mt-0.5">Total vs Selesai</p>
            </div>
            <span class="text-xs bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300 px-2 py-1 rounded-lg font-medium">7 Hari</span>
        </div>
        <div class="h-52">
            <canvas id="pesananChart"></canvas>
        </div>
    </div>

    {{-- Mitra Distribution (1/3) --}}
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5">
        <div class="mb-4">
            <h3 class="font-semibold text-slate-900 dark:text-white text-sm">Distribusi Mitra</h3>
            <p class="text-xs text-slate-400 mt-0.5">Status keseluruhan</p>
        </div>
        <div class="h-44 flex items-center justify-center">
            <canvas id="mitraChart"></canvas>
        </div>
        <div class="mt-3 space-y-1.5">
            <div class="flex items-center justify-between text-xs">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Aktif</span>
                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $mitraAktif }}</span>
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Pending</span>
                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $mitraPending }}</span>
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-400"></span> Nonaktif</span>
                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $mitraNonaktif }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Pendapatan Chart --}}
<div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5 mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="font-semibold text-slate-900 dark:text-white text-sm">Pendapatan Platform</h3>
            <p class="text-xs text-slate-400 mt-0.5">6 Bulan Terakhir (dari pembayaran mitra)</p>
        </div>
        <span class="text-sm font-bold text-emerald-600">Rp {{ number_format($pendapatanBulan / 1000, 0) }}K <span class="text-xs font-normal text-slate-400">bulan ini</span></span>
    </div>
    <div class="h-48">
        <canvas id="pendapatanChart"></canvas>
    </div>
</div>

{{-- Bottom Row: Pencairan + Pesanan Terbaru + Top Mitra --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

    {{-- Pencairan Pending --}}
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                @if($pencairanPending->isNotEmpty())
                <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
                @endif
                Pencairan Pending
                @if($pencairanPending->count() > 0)
                <span class="bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-300 text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $pencairanPending->count() }}</span>
                @endif
            </h3>
            <a href="/admin/pencairan" class="text-[11px] text-slate-400 hover:text-slate-600 dark:hover:text-white">Semua →</a>
        </div>
        @forelse($pencairanPending->take(4) as $p)
        <div class="flex items-center justify-between py-2.5 {{ !$loop->last ? 'border-b border-slate-50 dark:border-white/5' : '' }}">
            <div class="min-w-0">
                <p class="text-xs font-semibold text-slate-800 dark:text-white truncate">{{ $p->mitra->user->name }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">{{ $p->mitra->jenis_rekening ?? '-' }} • {{ Str::limit($p->mitra->nomor_rekening ?? '-', 8) }}</p>
            </div>
            <div class="flex items-center gap-2 shrink-0 ml-2">
                <span class="text-xs font-bold text-orange-600">Rp {{ number_format($p->jumlah / 1000, 0) }}K</span>
                <form method="POST" action="/admin/pencairan/{{ $p->id }}/selesai" onsubmit="return confirm('Tandai sudah transfer?')">
                    @csrf
                    <button class="text-[10px] bg-emerald-500 hover:bg-emerald-600 text-white px-2 py-1 rounded-lg font-medium transition">✓</button>
                </form>
            </div>
        </div>
        @empty
        <div class="py-6 text-center">
            <i class="ti ti-circle-check text-2xl text-emerald-500 block mb-1"></i>
            <p class="text-xs text-slate-400">Semua bersih!</p>
        </div>
        @endforelse
    </div>

    {{-- Pesanan Terbaru --}}
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900 dark:text-white text-sm">Pesanan Terbaru</h3>
            <a href="/admin/pesanan" class="text-[11px] text-slate-400 hover:text-slate-600 dark:hover:text-white">Semua →</a>
        </div>
        @php
            $statusColors = [
                'mencari_mitra' => 'bg-amber-100 text-amber-700',
                'mitra_menuju' => 'bg-blue-100 text-blue-700',
                'dikerjakan' => 'bg-violet-100 text-violet-700',
                'selesai' => 'bg-emerald-100 text-emerald-700',
                'dibatalkan' => 'bg-red-100 text-red-600',
            ];
            $statusLabels = [
                'mencari_mitra' => 'Mencari',
                'mitra_menuju' => 'Menuju',
                'dikerjakan' => 'Dikerjakan',
                'selesai' => 'Selesai',
                'dibatalkan' => 'Batal',
            ];
        @endphp
        @foreach($pesananTerbaru as $p)
        <div class="flex items-center gap-2.5 py-2.5 {{ !$loop->last ? 'border-b border-slate-50 dark:border-white/5' : '' }}">
            <div class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-white/10 flex items-center justify-center text-[11px] font-bold text-slate-500 shrink-0">{{ $loop->iteration }}</div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-slate-800 dark:text-white truncate">{{ $p->user->name }}</p>
                <p class="text-[10px] text-slate-400">{{ $p->nama_layanan }} • {{ $p->created_at->diffForHumans() }}</p>
            </div>
            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $statusColors[$p->status] ?? 'bg-slate-100 text-slate-600' }}">
                {{ $statusLabels[$p->status] ?? $p->status }}
            </span>
        </div>
        @endforeach
    </div>

    {{-- Top Mitra --}}
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-slate-100 dark:border-white/10 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900 dark:text-white text-sm">Top Mitra</h3>
            <a href="/admin/mitra" class="text-[11px] text-slate-400 hover:text-slate-600 dark:hover:text-white">Semua →</a>
        </div>
        @foreach($topMitra as $m)
        <div class="flex items-center gap-2.5 py-2.5 {{ !$loop->last ? 'border-b border-slate-50 dark:border-white/5' : '' }}">
            <div class="w-7 h-7 rounded-full flex items-center justify-center text-[10px] font-bold shrink-0
                {{ $loop->iteration === 1 ? 'bg-amber-400 text-white' : ($loop->iteration === 2 ? 'bg-slate-300 text-slate-700' : ($loop->iteration === 3 ? 'bg-orange-400 text-white' : 'bg-slate-100 dark:bg-white/10 text-slate-500')) }}">
                {{ $loop->iteration }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-slate-800 dark:text-white truncate">{{ $m->user->name }}</p>
                <p class="text-[10px] text-slate-400">{{ $m->total_layanan }} layanan</p>
            </div>
            <div class="flex items-center gap-0.5 text-[11px] font-bold text-amber-500 shrink-0">
                <i class="ti ti-star-filled text-[10px]"></i>
                {{ number_format($m->rating, 1) }}
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Saldo DOKU --}}
<div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-6 text-white shadow-xl">
    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 85% 10%, rgba(6,182,212,0.2) 0%, transparent 50%), radial-gradient(circle at 10% 80%, rgba(139,92,246,0.15) 0%, transparent 50%);"></div>
    <div class="relative z-10">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-3">Neraca Platform</p>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <p class="text-[11px] text-slate-400 mb-1">Total Masuk (E-Wallet)</p>
                <p class="text-xl font-bold">Rp {{ number_format($totalSaldoDoku / 1000, 0) }}K</p>
            </div>
            <div>
                <p class="text-[11px] text-slate-400 mb-1">Total Dicairkan</p>
                <p class="text-xl font-bold text-red-400">Rp {{ number_format($totalDicairkan / 1000, 0) }}K</p>
            </div>
            <div>
                <p class="text-[11px] text-slate-400 mb-1">Saldo Tersedia</p>
                <p class="text-xl font-bold text-emerald-400">Rp {{ number_format($saldoBangban / 1000, 0) }}K</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const isDark = document.documentElement.classList.contains('dark');
const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
const textColor = isDark ? '#94a3b8' : '#64748b';

Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.font.size = 11;

// Pesanan Chart
const pesananData = @json($pesananChart);
new Chart(document.getElementById('pesananChart'), {
    type: 'bar',
    data: {
        labels: pesananData.map(d => d.date),
        datasets: [
            {
                label: 'Total Pesanan',
                data: pesananData.map(d => d.total),
                backgroundColor: 'rgba(99,102,241,0.15)',
                borderColor: 'rgba(99,102,241,0.8)',
                borderWidth: 2,
                borderRadius: 6,
            },
            {
                label: 'Selesai',
                data: pesananData.map(d => d.selesai),
                backgroundColor: 'rgba(16,185,129,0.15)',
                borderColor: 'rgba(16,185,129,0.8)',
                borderWidth: 2,
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { labels: { color: textColor, boxWidth: 12, padding: 16 } } },
        scales: {
            x: { grid: { color: gridColor }, ticks: { color: textColor } },
            y: { grid: { color: gridColor }, ticks: { color: textColor, stepSize: 1 }, beginAtZero: true }
        }
    }
});

// Mitra Doughnut Chart
new Chart(document.getElementById('mitraChart'), {
    type: 'doughnut',
    data: {
        labels: ['Aktif', 'Pending', 'Nonaktif'],
        datasets: [{
            data: [{{ $mitraAktif }}, {{ $mitraPending }}, {{ $mitraNonaktif }}],
            backgroundColor: ['rgba(16,185,129,0.8)', 'rgba(245,158,11,0.8)', 'rgba(248,113,113,0.8)'],
            borderColor: isDark ? '#1e293b' : '#ffffff',
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '72%',
        plugins: { legend: { display: false } }
    }
});

// Pendapatan Chart
const pendapatanData = @json($pendapatanChart);
new Chart(document.getElementById('pendapatanChart'), {
    type: 'line',
    data: {
        labels: pendapatanData.map(d => d.bulan),
        datasets: [{
            label: 'Pendapatan',
            data: pendapatanData.map(d => d.total),
            borderColor: 'rgba(6,182,212,0.9)',
            backgroundColor: 'rgba(6,182,212,0.08)',
            borderWidth: 2.5,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: 'rgba(6,182,212,1)',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: gridColor }, ticks: { color: textColor } },
            y: {
                grid: { color: gridColor },
                ticks: {
                    color: textColor,
                    callback: (v) => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(0) + 'M' : v >= 1000 ? (v/1000).toFixed(0) + 'K' : v)
                },
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush
@endsection
