@extends('layouts.user')
@section('title', 'Beranda')

@section('content')
<div class="mb-5">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-[11px] font-semibold text-cyan-600 dark:text-cyan-400 tracking-widest uppercase">BANGBAN</p>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white mt-0.5">Tambal Ban Panggilan</h1>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-full bg-cyan-600 flex items-center justify-center">
                <i class="ti ti-tool text-white text-base"></i>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-2 mt-2">
        <i class="ti ti-map-pin text-emerald-600 text-base"></i>
        <p id="location-text" class="text-sm text-slate-500 dark:text-slate-400">Mendeteksi lokasi...</p>
    </div>
</div>

@if($pesananAktif)
<a href="/pesanan/{{ $pesananAktif->id }}/tracking" class="block bg-white dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 shadow-sm p-4 mb-5 hover:shadow-md transition">
    <div class="flex items-center gap-3">
        <x-icon-box icon="bolt" color="emerald" size="sm" rounded="lg" />
        <div class="flex-1">
            <p class="text-sm font-semibold text-gray-900 dark:text-white">Pesanan Aktif</p>
            <p class="text-xs text-gray-500">{{ $pesananAktif->nama_layanan }} • {{ ucfirst(str_replace('_', ' ', $pesananAktif->status)) }}</p>
        </div>
        <div class="flex items-center gap-1 text-emerald-600">
            <span class="text-xs font-medium">Lacak</span>
            <i class="ti ti-chevron-right text-sm"></i>
        </div>
    </div>
    <div class="mt-3 h-1 bg-gray-100 dark:bg-white/10 rounded-full overflow-hidden">
        @php $progress = match($pesananAktif->status) { 'mencari_mitra' => 25, 'mitra_menuju' => 50, 'dikerjakan' => 75, default => 10 }; @endphp
        <div class="h-full bg-emerald-500 rounded-full transition-all" style="width: {{ $progress }}%"></div>
    </div>
</a>
@endif

<div class="bg-white dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 shadow-sm p-5 mb-5">
    <div class="grid grid-cols-3 gap-4">
        <a href="/pesan?layanan=tambal-ban" class="flex flex-col items-center gap-2 group">
            <x-icon-box icon="tool" color="orange" size="md" class="group-hover:scale-110 transition-transform" />
            <div class="text-center">
                <p class="text-xs font-semibold text-gray-900 dark:text-white">Tambal Ban</p>
                <p class="text-[10px] text-gray-400">Rp 35K</p>
            </div>
        </a>
        <a href="/pesan?layanan=isi-angin" class="flex flex-col items-center gap-2 group">
            <x-icon-box icon="wind" color="blue" size="md" class="group-hover:scale-110 transition-transform" />
            <div class="text-center">
                <p class="text-xs font-semibold text-gray-900 dark:text-white">Isi Angin</p>
                <p class="text-[10px] text-gray-400">Rp 5K</p>
            </div>
        </a>
        <a href="/pesan?layanan=ganti-ban" class="flex flex-col items-center gap-2 group">
            <x-icon-box icon="circle-dot" color="emerald" size="md" class="group-hover:scale-110 transition-transform" />
            <div class="text-center">
                <p class="text-xs font-semibold text-gray-900 dark:text-white">Ganti Ban</p>
                <p class="text-[10px] text-gray-400">Rp 80K</p>
            </div>
        </a>
    </div>
</div>

<div class="bg-gradient-to-r from-cyan-600 to-cyan-700 rounded-2xl p-5 mb-5 text-white relative overflow-hidden">
    <div class="absolute right-4 top-4 opacity-20">
        <i class="ti ti-clock-24 text-6xl"></i>
    </div>
    <p class="text-xs font-medium text-cyan-100 uppercase tracking-wider relative">Layanan 24 Jam</p>
    <p class="text-lg font-bold mt-1 relative">Mitra siap kapan pun kamu butuh</p>
    <p class="text-xs text-cyan-100 mt-1 relative">Teknisi terdekat langsung ke lokasi kamu</p>
</div>

<div class="grid grid-cols-3 gap-3 mb-5">
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 p-4 text-center">
        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $totalPesanan }}</p>
        <p class="text-[10px] text-gray-500 mt-0.5">Pesanan</p>
    </div>
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 p-4 text-center">
        <p class="text-xl font-bold text-emerald-600">{{ $pesananSelesai }}</p>
        <p class="text-[10px] text-gray-500 mt-0.5">Selesai</p>
    </div>
    <div class="bg-white dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 p-4 text-center">
        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ number_format($totalPengeluaran / 1000, 0) }}K</p>
        <p class="text-[10px] text-gray-500 mt-0.5">Pengeluaran</p>
    </div>
</div>

<div class="bg-white dark:bg-white/5 rounded-2xl border border-gray-100 dark:border-white/10 shadow-sm p-5 mb-5">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-gray-900 dark:text-white">Aktivitas Terakhir</h3>
        <a href="/riwayat" class="text-xs text-cyan-600 font-medium">Lihat Semua</a>
    </div>
    @php
        $recentPesanan = \App\Models\Pesanan::where('user_id', auth()->id())->latest()->limit(3)->get();
        $statusIcons = [
            'selesai' => ['icon' => 'circle-check', 'color' => 'emerald'],
            'dibatalkan' => ['icon' => 'circle-x', 'color' => 'red'],
            'default' => ['icon' => 'tool', 'color' => 'orange'],
        ];
    @endphp
    @forelse($recentPesanan as $p)
        @php $si = $statusIcons[$p->status] ?? $statusIcons['default']; @endphp
        <div class="flex items-center gap-3 py-3 {{ !$loop->last ? 'border-b border-gray-50 dark:border-white/5' : '' }}">
            <x-icon-box :icon="$si['icon']" :color="$si['color']" size="sm" rounded="lg" />
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $p->nama_layanan }}</p>
                <p class="text-xs text-gray-400">{{ $p->created_at->diffForHumans() }}</p>
            </div>
            <span class="text-xs font-medium text-gray-600 dark:text-slate-300">Rp {{ number_format($p->total_biaya, 0, ',', '.') }}</span>
        </div>
    @empty
        <p class="text-sm text-gray-400 text-center py-4">Belum ada aktivitas</p>
    @endforelse
</div>

<div class="grid grid-cols-2 gap-3 mb-5">
    <a href="/sos" class="bg-red-50 dark:bg-red-500/10 border border-red-100 dark:border-red-500/20 rounded-2xl p-4 flex items-center gap-3 hover:shadow-sm transition">
        <x-icon-box icon="alert-triangle" color="red" size="sm" rounded="lg" />
        <div>
            <p class="text-sm font-semibold text-red-700 dark:text-red-300">SOS</p>
            <p class="text-[10px] text-red-500">Darurat 24 jam</p>
        </div>
    </a>
    <a href="/daftar-mitra" class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 rounded-2xl p-4 flex items-center gap-3 hover:shadow-sm transition">
        <x-icon-box icon="users" color="emerald" size="sm" rounded="lg" />
        <div>
            <p class="text-sm font-semibold text-emerald-700 dark:text-emerald-300">Jadi Mitra</p>
            <p class="text-[10px] text-emerald-500">Gabung sekarang</p>
        </div>
    </a>
</div>

<script>
function detectLocation() {
    const text = document.getElementById('location-text');
    if (!navigator.geolocation) { text.textContent = 'GPS tidak tersedia'; return; }
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            localStorage.setItem('userLat', pos.coords.latitude);
            localStorage.setItem('userLng', pos.coords.longitude);
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pos.coords.latitude}&lon=${pos.coords.longitude}`)
                .then(r=>r.json())
                .then(d=>{ text.textContent = d.address?.village || d.address?.suburb || d.address?.city || 'Lokasi terdeteksi'; })
                .catch(()=>{ text.textContent = 'Lokasi terdeteksi'; });
        },
        () => { text.textContent = 'Aktifkan GPS untuk lokasi akurat'; localStorage.setItem('userLat', '-6.5935'); localStorage.setItem('userLng', '110.6741'); },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 300000 }
    );
}
detectLocation();
</script>
@endsection
