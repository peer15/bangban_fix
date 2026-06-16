<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PembayaranMitra;
use App\Models\Pesanan;
use App\Services\PembayaranService;
use App\Services\PesananService;
use App\Services\SaldoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MitraApiController extends Controller
{
    public function __construct(
        private readonly PesananService $pesananService,
        private readonly SaldoService $saldoService,
    ) {}

    public function dashboard(): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            $pesananMasuk = Pesanan::where('mitra_id', $mitra->id)
                ->whereIn('status', ['mencari_mitra', 'mitra_menuju', 'dikerjakan'])
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($p) {
                    $p->user_latitude = $p->latitude;
                    $p->user_longitude = $p->longitude;
                    return $p;
                });

            $totalSelesai = Pesanan::where('mitra_id', $mitra->id)->where('status', 'selesai')->count();

            $pendapatanBulan = Pesanan::where('mitra_id', $mitra->id)
                ->where('status', 'selesai')
                ->where('sudah_bayar', true)
                ->whereMonth('created_at', now()->month)
                ->sum('total_biaya');

            return response()->json([
                'mitra' => $mitra,
                'pesanan_masuk' => $pesananMasuk,
                'total_selesai' => $totalSelesai,
                'pendapatan_bulan' => $pendapatanBulan,
            ]);
        } catch (\Throwable $e) {
            Log::error('mitra dashboard error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat dashboard.'], 500);
        }
    }

    public function toggleOpen(): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            $mitra->update(['is_open' => !$mitra->is_open]);

            return response()->json([
                'is_open' => $mitra->is_open,
                'message' => $mitra->is_open ? 'Toko dibuka!' : 'Toko ditutup.',
            ]);
        } catch (\Throwable $e) {
            Log::error('toggleOpen error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal mengubah status toko.'], 500);
        }
    }

    public function pesananMasuk(): JsonResponse
    {
        try {
            $pesanans = Pesanan::where('status', 'mencari_mitra')
                ->whereNull('mitra_id')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($pesanans);
        } catch (\Throwable $e) {
            Log::error('pesananMasuk error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat pesanan masuk.'], 500);
        }
    }

    public function checkIncoming(): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra || $mitra->status !== 'aktif' || !$mitra->is_open) {
                return response()->json(['has_order' => false]);
            }

            $pesanan = Pesanan::where('status', 'mencari_mitra')
                ->whereNull('mitra_id')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->first();

            if (!$pesanan) {
                return response()->json(['has_order' => false]);
            }

            $jarak = null;
            if ($mitra->latitude && $mitra->longitude && $pesanan->latitude && $pesanan->longitude) {
                $jarak = $this->pesananService->hitungJarak(
                    $mitra->latitude, $mitra->longitude,
                    $pesanan->latitude, $pesanan->longitude
                );
            }

            return response()->json([
                'has_order' => true,
                'pesanan' => [
                    'id' => $pesanan->id,
                    'nama_layanan' => $pesanan->nama_layanan,
                    'total_biaya' => $pesanan->total_biaya,
                    'pembayaran' => $pesanan->pembayaran,
                    'catatan_lokasi' => $pesanan->catatan_lokasi,
                    'jarak_km' => $jarak,
                    'user_name' => $pesanan->user->name,
                    'created_at' => $pesanan->created_at->diffForHumans(),
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('checkIncoming error: ' . $e->getMessage());
            return response()->json(['has_order' => false]);
        }
    }

    public function terimaPesanan(Pesanan $pesanan): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra || $mitra->status !== 'aktif') {
                return response()->json(['message' => 'Akun mitra tidak aktif.'], 403);
            }

            // Cek subscription masih berlaku
            if ($mitra->subscription_sampai && $mitra->subscription_sampai < now()) {
                return response()->json(['message' => 'Langganan mitra sudah expired. Perpanjang langganan untuk menerima pesanan.'], 403);
            }

            // Pastikan pesanan masih tersedia
            if ($pesanan->status !== 'mencari_mitra' || $pesanan->mitra_id !== null) {
                return response()->json(['message' => 'Pesanan sudah diambil mitra lain.'], 422);
            }

            $pesanan->update([
                'mitra_id' => $mitra->id,
                'status' => 'mitra_menuju',
            ]);

            // Mark mitra as not ready while handling this order
            $mitra->update(['is_ready' => false]);

            return response()->json(['message' => 'Pesanan diterima!', 'pesanan' => $pesanan->fresh()]);
        } catch (\Throwable $e) {
            Log::error('terimaPesanan error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal menerima pesanan.'], 500);
        }
    }

    public function updateStatus(Request $request, Pesanan $pesanan): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            abort_if($pesanan->mitra_id !== $mitra->id, 403, 'Akses ditolak.');

            $request->validate(['status' => 'required|in:mitra_menuju,dikerjakan,selesai']);

            if ($request->status === 'selesai') {
                $this->pesananService->selesaikanPesanan($pesanan, $mitra);
            } else {
                $pesanan->update(['status' => $request->status]);
            }

            return response()->json(['message' => 'Status diperbarui!', 'pesanan' => $pesanan->fresh()]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('updateStatus error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memperbarui status.'], 500);
        }
    }

    public function cancelPesanan(Pesanan $pesanan): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            abort_if($pesanan->mitra_id !== $mitra->id, 403, 'Akses ditolak.');
            abort_if(in_array($pesanan->status, ['selesai', 'dibatalkan']), 422, 'Pesanan tidak bisa dibatalkan.');

            $pesanan->update(['status' => 'dibatalkan', 'mitra_id' => null]);

            return response()->json(['message' => 'Pesanan dibatalkan.']);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('cancelPesanan error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal membatalkan pesanan.'], 500);
        }
    }

    public function saldo(): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            $riwayat = $mitra->saldoHistori()->orderBy('created_at', 'desc')->paginate(15);

            return response()->json([
                'saldo' => $mitra->saldo ?? 0,
                'riwayat' => $riwayat,
            ]);
        } catch (\Throwable $e) {
            Log::error('saldo error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat data saldo.'], 500);
        }
    }

    public function cairkanSaldo(): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            $result = $this->saldoService->cairkan($mitra);

            return response()->json([
                'message' => 'Pencairan diproses!',
                ...$result,
            ]);
        } catch (\Throwable $e) {
            Log::error('cairkanSaldo error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memproses pencairan saldo.'], 500);
        }
    }

    public function riwayat(): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            $pesanans = Pesanan::where('mitra_id', $mitra->id)
                ->where('status', 'selesai')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return response()->json($pesanans);
        } catch (\Throwable $e) {
            Log::error('mitra riwayat error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat riwayat.'], 500);
        }
    }

    public function updateProfil(Request $request): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            $request->validate([
                'nama_usaha' => ['sometimes', 'string', 'max:255'],
                'alamat' => ['sometimes', 'string'],
                'latitude' => ['sometimes', 'numeric', 'between:-90,90'],
                'longitude' => ['sometimes', 'numeric', 'between:-180,180'],
                'layanan' => ['sometimes', 'array'],
                'jam_buka' => ['sometimes', 'string'],
                'jam_tutup' => ['sometimes', 'string'],
                'jenis_rekening' => ['sometimes', 'string', 'max:50'],
                'nomor_rekening' => ['sometimes', 'string', 'max:50'],
                'nama_rekening' => ['sometimes', 'string', 'max:100'],
            ]);

            $data = $request->only([
                'nama_usaha', 'alamat', 'latitude', 'longitude', 'layanan',
                'jam_buka', 'jam_tutup', 'jenis_rekening', 'nomor_rekening', 'nama_rekening',
            ]);

            $mitra->update($data);

            return response()->json(['message' => 'Profil mitra diperbarui.', 'mitra' => $mitra->fresh()]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('updateProfil mitra error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memperbarui profil.'], 500);
        }
    }

    public function langganan(): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            $riwayat = PembayaranMitra::where('mitra_id', $mitra->id)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return response()->json([
                'mitra' => [
                    'status' => $mitra->status,
                    'subscription_sampai' => $mitra->subscription_sampai,
                ],
                'riwayat' => $riwayat,
            ]);
        } catch (\Throwable $e) {
            Log::error('langganan error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat data langganan.'], 500);
        }
    }

    public function bayarLangganan(Request $request): JsonResponse
    {
        try {
            $user = auth()->user();
            $mitra = $user->mitra;

            if (!$mitra) {
                return response()->json(['success' => false, 'message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            if ($mitra->status !== 'aktif') {
                return response()->json(['success' => false, 'message' => 'Akun mitra belum aktif.'], 422);
            }

            // Cek apakah ada pembayaran langganan pending
            $pendingPayment = PembayaranMitra::where('mitra_id', $mitra->id)
                ->where('jenis', 'langganan')
                ->where('status', 'pending')
                ->first();

            if ($pendingPayment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Masih ada pembayaran langganan yang belum selesai.',
                ], 422);
            }

            $pembayaranService = app(PembayaranService::class);
            $result = $pembayaranService->buatPembayaran($user, $mitra, 'langganan', 150000, $request->input('callback_url'));

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'payment_url' => $result['payment_url'],
                    'pembayaran_id' => $result['pembayaran']->id,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pembayaran. Coba lagi.',
            ], 500);
        } catch (\Throwable $e) {
            Log::error('bayarLangganan error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan. Coba lagi.'], 500);
        }
    }

    public function bayarPendaftaran(Request $request): JsonResponse
    {
        try {
            $user = auth()->user();
            $mitra = $user->mitra;

            if (!$mitra) {
                return response()->json(['success' => false, 'message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            if ($mitra->status !== 'pending') {
                return response()->json(['success' => false, 'message' => 'Mitra tidak dalam status pendaftaran.'], 422);
            }

            // Cek apakah ada pembayaran pendaftaran pending
            $pendingPayment = PembayaranMitra::where('mitra_id', $mitra->id)
                ->where('jenis', 'pendaftaran')
                ->where('status', 'pending')
                ->first();

            if ($pendingPayment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Masih ada pembayaran pendaftaran yang belum selesai.',
                ], 422);
            }

            $pembayaranService = app(PembayaranService::class);
            $result = $pembayaranService->buatPembayaran($user, $mitra, 'pendaftaran', 250000, $request->input('callback_url'));

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'payment_url' => $result['payment_url'],
                    'pembayaran_id' => $result['pembayaran']->id,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pembayaran. Coba lagi.',
            ], 500);
        } catch (\Throwable $e) {
            Log::error('bayarPendaftaran error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan. Coba lagi.'], 500);
        }
    }

    public function cekStatusPembayaran(Request $request): JsonResponse
    {
        try {
            $mitra = auth()->user()->mitra;

            if (!$mitra) {
                return response()->json(['message' => 'Akun mitra tidak ditemukan.'], 404);
            }

            $pembayaran = PembayaranMitra::where('mitra_id', $mitra->id)
                ->where('status', 'pending')
                ->latest()
                ->first();

            if (!$pembayaran) {
                return response()->json(['status' => 'no_pending']);
            }

            // Cek ke DOKU
            $pembayaranService = app(PembayaranService::class);
            $pembayaranService->prosesCallback($pembayaran);

            $pembayaran->refresh();

            return response()->json([
                'status' => $pembayaran->status,
                'jenis' => $pembayaran->jenis,
                'jumlah' => $pembayaran->jumlah,
            ]);
        } catch (\Throwable $e) {
            Log::error('cekStatusPembayaran error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Gagal mengecek status pembayaran.'], 500);
        }
    }
}
