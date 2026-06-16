<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Models\PembayaranMitra;
use App\Models\Pesanan;
use App\Models\SaldoMitra;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalUser = User::where('role', 'user')->count();
        $totalMitra = Mitra::count();
        $mitraAktif = Mitra::where('status', 'aktif')->count();
        $mitraPending = Mitra::where('status', 'pending')->count();
        $mitraNonaktif = Mitra::where('status', 'nonaktif')->count();
        $totalPesanan = Pesanan::count();
        $pesananHariIni = Pesanan::whereDate('created_at', today())->count();
        $pesananMingguIni = Pesanan::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $pesananSelesai = Pesanan::where('status', 'selesai')->count();
        $pesananBerjalan = Pesanan::whereIn('status', ['mencari_mitra', 'mitra_menuju', 'dikerjakan'])->count();

        $pendapatanBulan = PembayaranMitra::where('status', 'lunas')
            ->whereMonth('created_at', now()->month)
            ->sum('jumlah');

        $pendapatanBulanLalu = PembayaranMitra::where('status', 'lunas')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->sum('jumlah');

        $totalSaldoDoku = Pesanan::where('pembayaran', 'ewallet')
            ->where('status', 'selesai')
            ->where('sudah_bayar', true)
            ->sum('total_biaya');

        $totalDicairkan = SaldoMitra::where('jenis', 'pencairan')
            ->where('status', 'selesai')
            ->sum('jumlah');

        $pencairanPending = SaldoMitra::with('mitra.user')
            ->where('jenis', 'pencairan')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        $saldoBangban = $totalSaldoDoku - $totalDicairkan;

        // Chart data: pesanan per 7 hari terakhir
        $pesananChart = collect(range(6, 0))->map(fn ($i) => [
            'date' => now()->subDays($i)->format('d M'),
            'total' => Pesanan::whereDate('created_at', now()->subDays($i))->count(),
            'selesai' => Pesanan::whereDate('created_at', now()->subDays($i))->where('status', 'selesai')->count(),
        ])->values();

        // Chart data: pendapatan per 6 bulan terakhir
        $pendapatanChart = collect(range(5, 0))->map(fn ($i) => [
            'bulan' => now()->subMonths($i)->format('M Y'),
            'total' => PembayaranMitra::where('status', 'lunas')
                ->whereYear('created_at', now()->subMonths($i)->year)
                ->whereMonth('created_at', now()->subMonths($i)->month)
                ->sum('jumlah'),
        ])->values();

        // Pesanan terbaru
        $pesananTerbaru = Pesanan::with(['user', 'mitra.user'])
            ->latest()
            ->limit(5)
            ->get();

        // Top mitra by rating
        $topMitra = Mitra::with('user')
            ->where('status', 'aktif')
            ->orderByDesc('rating')
            ->orderByDesc('total_layanan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUser', 'totalMitra', 'mitraAktif', 'mitraPending', 'mitraNonaktif',
            'totalPesanan', 'pesananHariIni', 'pesananMingguIni', 'pesananSelesai', 'pesananBerjalan',
            'pendapatanBulan', 'pendapatanBulanLalu',
            'totalSaldoDoku', 'totalDicairkan', 'saldoBangban',
            'pencairanPending', 'pesananChart', 'pendapatanChart',
            'pesananTerbaru', 'topMitra'
        ));
    }

    public function mitraList(): View
    {
        $mitras = Mitra::with('user')
            ->whereIn('status', ['aktif', 'nonaktif'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.mitra.index', compact('mitras'));
    }

    public function mitraPending(): View
    {
        $mitras = Mitra::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.mitra.pending', compact('mitras'));
    }

    public function mitraVerifikasi(Mitra $mitra): RedirectResponse
    {
        $mitra->update([
            'status' => 'aktif',
            'subscription_sampai' => now()->addMonth(),
        ]);

        PembayaranMitra::create([
            'mitra_id' => $mitra->id,
            'jenis' => 'pendaftaran',
            'jumlah' => 250000,
            'status' => 'lunas',
            'periode_mulai' => now(),
            'periode_selesai' => now()->addMonth(),
        ]);

        return back()->with('success', "Mitra {$mitra->user->name} berhasil diverifikasi!");
    }

    public function mitraNonaktif(Mitra $mitra): RedirectResponse
    {
        $mitra->update(['status' => 'nonaktif']);
        return back()->with('success', 'Mitra dinonaktifkan.');
    }

    public function mitraAktifkan(Mitra $mitra): RedirectResponse
    {
        $mitra->update(['status' => 'aktif']);
        return back()->with('success', "Mitra {$mitra->user->name} berhasil diaktifkan kembali.");
    }

    public function pesananList(): View
    {
        $pesanans = Pesanan::with(['user', 'mitra.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function userList(): View
    {
        $users = User::where('role', 'user')
            ->withCount('pesanans as total_pesanan')
            ->with(['pesanans' => fn($q) => $q->where('status', 'selesai')])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.user.index', compact('users'));
    }

    public function userDetail(User $user): View
    {
        $pesanans = $user->pesanans()
            ->with('mitra.user', 'rating')
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total' => $pesanans->count(),
            'selesai' => $pesanans->where('status', 'selesai')->count(),
            'dibatalkan' => $pesanans->where('status', 'dibatalkan')->count(),
            'berjalan' => $pesanans->whereIn('status', ['mencari_mitra', 'mitra_menuju', 'dikerjakan'])->count(),
            'total_pengeluaran' => $pesanans->where('status', 'selesai')->sum('total_biaya'),
            'avg_rating_diberikan' => $pesanans->filter(fn($p) => $p->rating)->avg(fn($p) => $p->rating->bintang),
        ];

        $layananCount = $pesanans->groupBy('layanan')->map->count();

        return view('admin.user.detail', compact('user', 'pesanans', 'stats', 'layananCount'));
    }

    public function pembayaranList(): View
    {
        $pembayarans = PembayaranMitra::with('mitra.user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function petaMitra(): View
    {
        $mitras = Mitra::with('user')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $mitraMarkers = $mitras->map(fn (Mitra $m) => [
            'id' => $m->id,
            'name' => $m->user->name,
            'nama_usaha' => $m->nama_usaha,
            'alamat' => $m->alamat,
            'lat' => $m->latitude,
            'lng' => $m->longitude,
            'status' => $m->status,
            'rating' => $m->rating,
            'total_layanan' => $m->total_layanan,
            'phone' => $m->user->phone,
            'email' => $m->user->email,
            'foto_usaha' => $m->foto_usaha ? asset('storage/' . $m->foto_usaha) : null,
            'layanan' => $m->layanan ?? [],
            'jam_buka' => $m->jam_buka,
            'jam_tutup' => $m->jam_tutup,
            'subscription_sampai' => $m->subscription_sampai?->format('d M Y'),
        ]);

        return view('admin.peta', compact('mitras', 'mitraMarkers'));
    }

    public function pencairanList(): View
    {
        $pencairanPending = SaldoMitra::with('mitra.user')
            ->where('jenis', 'pencairan')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        $semuaPencairan = SaldoMitra::with('mitra.user')
            ->where('jenis', 'pencairan')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.pencairan.index', compact('pencairanPending', 'semuaPencairan'));
    }

    public function pencairanSelesai(SaldoMitra $pencairan): RedirectResponse
    {
        if ($pencairan->status === 'selesai') {
            return back()->with('info', 'Pencairan ini sudah ditandai selesai sebelumnya.');
        }
        $pencairan->update(['status' => 'selesai']);
        return back()->with('success', 'Pencairan ditandai sudah ditransfer.');
    }

    public function tarifIndex(): View
    {
        $settings = Setting::orderBy('group')->orderBy('id')->get()->groupBy('group');
        return view('admin.tarif.index', compact('settings'));
    }

    public function tarifUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['required', 'numeric', 'min:0', 'max:9999999'],
        ]);

        foreach ($request->settings as $key => $value) {
            Setting::setValue($key, (float) $value);
        }

        return back()->with('success', 'Pengaturan tarif berhasil disimpan!');
    }
}
