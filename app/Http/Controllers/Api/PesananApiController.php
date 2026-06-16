<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Rating;
use App\Services\DokuService;
use App\Services\PesananService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PesananApiController extends Controller
{
    public function __construct(
        private readonly PesananService $pesananService,
    ) {}

    public function mitraTerdekat(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'latitude' => ['required', 'numeric', 'between:-90,90'],
                'longitude' => ['required', 'numeric', 'between:-180,180'],
                'layanan' => ['nullable', 'in:tambal-ban,isi-angin,ganti-ban'],
            ]);

            $mitras = $this->pesananService->getMitrasTerdekat(
                (float) $request->latitude,
                (float) $request->longitude,
                5,
                $request->layanan
            );

            return response()->json($mitras->map(fn ($m) => [
                'id' => $m->id,
                'nama_usaha' => $m->nama_usaha,
                'alamat' => $m->alamat,
                'latitude' => $m->latitude,
                'longitude' => $m->longitude,
                'layanan' => $m->layanan,
                'jam_buka' => $m->jam_buka,
                'jam_tutup' => $m->jam_tutup,
                'rating' => $m->rating,
                'total_layanan' => $m->total_layanan,
                'jarak_km' => round($m->jarak_km, 1),
                'foto_usaha' => $m->foto_usaha,
                'user' => [
                    'name' => $m->user->name,
                    'phone' => $m->user->phone,
                ],
            ]));
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('mitraTerdekat error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat data mitra terdekat.'], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'layanan' => ['required', 'in:tambal-ban,isi-angin,ganti-ban'],
                'latitude' => ['required', 'numeric', 'between:-90,90'],
                'longitude' => ['required', 'numeric', 'between:-180,180'],
                'catatan_lokasi' => ['nullable', 'string', 'max:500'],
                'pembayaran' => ['required', 'in:tunai,ewallet'],
                'jumlah_ban' => ['nullable', 'integer', 'min:1', 'max:2'],
            ]);

            // Cek pesanan aktif
            $pesananAktif = Pesanan::where('user_id', auth()->id())
                ->whereNotIn('status', ['selesai', 'dibatalkan', 'menunggu_bayar'])
                ->first();

            if ($pesananAktif) {
                return response()->json([
                    'message' => 'Kamu masih punya pesanan aktif.',
                    'pesanan' => $pesananAktif,
                ], 422);
            }

            $pesanan = $this->pesananService->buatPesanan([
                ...$request->only(['layanan', 'latitude', 'longitude', 'catatan_lokasi', 'pembayaran']),
                'jumlah_ban' => $request->input('jumlah_ban', 1),
                'user_id' => auth()->id(),
            ]);

            // Kalau e-wallet, buat payment DOKU
            if ($request->pembayaran === 'ewallet') {
                $doku = app(DokuService::class);
                $result = $doku->createPayment([
                    'amount' => $pesanan->total_biaya,
                    'customer_id' => auth()->id(),
                    'customer_name' => auth()->user()->name,
                    'customer_email' => auth()->user()->email,
                    'customer_phone' => auth()->user()->phone,
                ]);

                if ($result['success'] && $result['payment_url']) {
                    $pesanan->update(['invoice_number' => $result['invoice_number']]);

                    return response()->json([
                        'pesanan' => $pesanan->fresh()->load('mitra.user'),
                        'payment_url' => $result['payment_url'],
                        'requires_payment' => true,
                    ], 201);
                }

                // Gagal buat payment, batalkan pesanan
                $pesanan->update(['status' => 'dibatalkan']);
                Log::warning('DOKU payment creation failed for pesanan #' . $pesanan->id, [
                    'error' => $result['error'] ?? 'unknown',
                ]);

                return response()->json([
                    'message' => 'Gagal membuat pembayaran. Coba lagi.',
                ], 500);
            }

            $pesanan->load('mitra.user');

            return response()->json([
                'pesanan' => $pesanan,
                'requires_payment' => false,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('store pesanan error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Gagal membuat pesanan. Silakan coba lagi.'], 500);
        }
    }

    public function aktif(): JsonResponse
    {
        try {
            $pesanan = Pesanan::where('user_id', auth()->id())
                ->whereNotIn('status', ['selesai', 'dibatalkan', 'menunggu_bayar'])
                ->with('mitra.user')
                ->first();

            return response()->json($pesanan);
        } catch (\Throwable $e) {
            Log::error('aktif pesanan error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat pesanan aktif.'], 500);
        }
    }

    public function show(Pesanan $pesanan): JsonResponse
    {
        try {
            abort_if($pesanan->user_id !== auth()->id(), 403, 'Akses ditolak.');
            $pesanan->load('mitra.user', 'rating');

            return response()->json($pesanan);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('show pesanan error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat detail pesanan.'], 500);
        }
    }

    public function cancel(Pesanan $pesanan): JsonResponse
    {
        try {
            abort_if($pesanan->user_id !== auth()->id(), 403, 'Akses ditolak.');
            abort_if(in_array($pesanan->status, ['selesai', 'dibatalkan']), 422, 'Pesanan tidak bisa dibatalkan.');

            $pesanan->update(['status' => 'dibatalkan']);

            if ($pesanan->mitra_id) {
                $pesanan->mitra->update(['is_ready' => true]);
            }

            return response()->json(['message' => 'Pesanan dibatalkan.']);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('cancel pesanan error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal membatalkan pesanan.'], 500);
        }
    }

    /**
     * Cek status pembayaran e-wallet untuk pesanan.
     */
    public function cekPembayaran(Pesanan $pesanan): JsonResponse
    {
        try {
            abort_if($pesanan->user_id !== auth()->id(), 403, 'Akses ditolak.');

            if ($pesanan->status !== 'menunggu_bayar') {
                return response()->json(['status' => $pesanan->status, 'message' => 'Pesanan sudah diproses.']);
            }

            if (!$pesanan->invoice_number) {
                return response()->json(['status' => 'menunggu_bayar', 'message' => 'Belum ada invoice.']);
            }

            // Cek ke DOKU
            $doku = app(DokuService::class);
            $result = $doku->checkStatus($pesanan->invoice_number);

            if (!$result['success']) {
                Log::warning('DOKU checkStatus failed for invoice: ' . $pesanan->invoice_number, [
                    'error' => $result['error'] ?? 'unknown',
                ]);
                return response()->json(['status' => 'menunggu_bayar', 'message' => 'Tidak dapat mengecek status pembayaran. Coba lagi.']);
            }

            $transactionStatus = strtoupper($result['data']['transaction']['status'] ?? '');

            if ($transactionStatus === 'SUCCESS') {
                $pesanan->update(['status' => 'mencari_mitra', 'sudah_bayar' => true]);
                return response()->json(['status' => 'mencari_mitra', 'message' => 'Pembayaran berhasil! Mencari mitra...']);
            } elseif (in_array($transactionStatus, ['FAILED', 'EXPIRED', 'VOIDED'])) {
                $pesanan->update(['status' => 'dibatalkan']);
                return response()->json(['status' => 'dibatalkan', 'message' => 'Pembayaran gagal/expired.']);
            }

            return response()->json(['status' => 'menunggu_bayar', 'message' => 'Pembayaran masih diproses.']);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('cekPembayaran error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Gagal mengecek pembayaran.'], 500);
        }
    }

    public function riwayat(Request $request): JsonResponse
    {
        try {
            $pesanans = Pesanan::where('user_id', auth()->id())
                ->with('mitra.user', 'rating')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return response()->json($pesanans);
        } catch (\Throwable $e) {
            Log::error('riwayat error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat riwayat pesanan.'], 500);
        }
    }

    public function rating(Request $request, Pesanan $pesanan): JsonResponse
    {
        try {
            abort_if($pesanan->user_id !== auth()->id(), 403, 'Akses ditolak.');
            abort_if($pesanan->status !== 'selesai', 422, 'Pesanan belum selesai.');

            $request->validate([
                'bintang' => ['required', 'integer', 'min:1', 'max:5'],
                'ulasan' => ['nullable', 'string', 'max:500'],
            ]);

            // Cek apakah sudah pernah rating
            if ($pesanan->rating) {
                return response()->json(['message' => 'Kamu sudah memberikan rating untuk pesanan ini.'], 422);
            }

            Rating::create([
                'pesanan_id' => $pesanan->id,
                'user_id' => auth()->id(),
                'mitra_id' => $pesanan->mitra_id,
                'bintang' => $request->bintang,
                'ulasan' => $request->ulasan,
            ]);

            $mitra = $pesanan->mitra;
            if ($mitra) {
                $mitra->update(['rating' => $mitra->ratings()->avg('bintang')]);
            }

            return response()->json(['message' => 'Rating berhasil dikirim!']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('rating error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal mengirim rating.'], 500);
        }
    }

    public function hargaLayanan(): JsonResponse
    {
        return response()->json([
            'tambal-ban' => [
                'nama'  => 'Tambal Ban Motor',
                'harga' => (int) \App\Models\Setting::getValue('harga_tambal_ban', 35000),
            ],
            'isi-angin'  => [
                'nama'    => 'Isi Angin / Nitrogen',
                'harga'   => (int) \App\Models\Setting::getValue('harga_isi_angin', 5000),
                'per_ban' => true,
            ],
            'ganti-ban'  => [
                'nama'  => 'Ganti Ban Motor',
                'harga' => (int) \App\Models\Setting::getValue('harga_ganti_ban', 80000),
            ],
        ]);
    }

    public function userStats(): JsonResponse
    {
        try {
            $userId = auth()->id();

            return response()->json([
                'total_pesanan' => Pesanan::where('user_id', $userId)->where('status', '!=', 'dibatalkan')->count(),
                'pesanan_selesai' => Pesanan::where('user_id', $userId)->where('status', 'selesai')->count(),
                'total_pengeluaran' => Pesanan::where('user_id', $userId)->where('status', 'selesai')->sum('total_biaya'),
            ]);
        } catch (\Throwable $e) {
            Log::error('userStats error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat statistik.'], 500);
        }
    }
}
