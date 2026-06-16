<?php

namespace App\Services;

use App\Models\Mitra;
use App\Models\Pesanan;
use App\Models\SaldoMitra;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PesananService
{
    /**
     * Harga layanan berdasarkan jenis (dari database settings).
     * Untuk isi-angin, harga dihitung per ban.
     */
    public function getBiayaLayanan(string $layanan, int $jumlahBan = 1): int
    {
        return match ($layanan) {
            'tambal-ban' => (int) Setting::getValue('harga_tambal_ban', 35000),
            'isi-angin'  => (int) Setting::getValue('harga_isi_angin', 5000) * $jumlahBan,
            'ganti-ban'  => (int) Setting::getValue('harga_ganti_ban', 80000),
            default      => (int) Setting::getValue('harga_tambal_ban', 35000),
        };
    }

    /**
     * Hitung biaya panggil berdasarkan jarak (dari database settings).
     */
    public function getBiayaPanggil(?float $jarakKm): int
    {
        $defaultBiaya = (int) Setting::getValue('biaya_default_panggil', 10000);

        if (!$jarakKm) {
            return $defaultBiaya;
        }

        $biayaPerKm  = (int) Setting::getValue('biaya_per_km', 5000);
        $biayaMinimum = (int) Setting::getValue('biaya_minimum_panggil', 5000);

        return max($biayaMinimum, (int) ceil($jarakKm) * $biayaPerKm);
    }

    /**
     * Buat pesanan baru.
     */
    public function buatPesanan(array $data): Pesanan
    {
        // Validasi koordinat
        $latitude = (float) $data['latitude'];
        $longitude = (float) $data['longitude'];

        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            Log::warning('Invalid coordinates for pesanan', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'user_id' => $data['user_id'],
            ]);
        }

        $jumlahBan = (int) ($data['jumlah_ban'] ?? 1);
        $biayaLayanan = $this->getBiayaLayanan($data['layanan'], $jumlahBan);

        $mitraTerdekat = $this->getMitrasTerdekat(
            $latitude,
            $longitude,
            5,
            $data['layanan']
        )->first();

        $jarakKm = $mitraTerdekat?->jarak_km;

        // Jika tidak ada mitra ditemukan, gunakan biaya panggil default
        $biayaPanggil = $this->getBiayaPanggil($jarakKm);

        if (!$mitraTerdekat) {
            Log::info('No mitra found nearby for pesanan', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'layanan' => $data['layanan'],
                'user_id' => $data['user_id'],
                'biaya_panggil_default' => $biayaPanggil,
            ]);
        }

        $totalBiaya = $biayaLayanan + $biayaPanggil;

        // Kalau e-wallet, status awal menunggu pembayaran
        $status = $data['pembayaran'] === 'ewallet' ? 'menunggu_bayar' : 'mencari_mitra';

        return Pesanan::create([
            'user_id' => $data['user_id'],
            'mitra_id' => null,
            'layanan' => $data['layanan'],
            'jumlah_ban' => $jumlahBan,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'catatan_lokasi' => $data['catatan_lokasi'] ?? null,
            'biaya_layanan' => $biayaLayanan,
            'biaya_panggil' => $biayaPanggil,
            'total_biaya' => $totalBiaya,
            'jarak_km' => $jarakKm,
            'pembayaran' => $data['pembayaran'],
            'status' => $status,
        ]);
    }

    /**
     * Selesaikan pesanan dan proses saldo.
     */
    public function selesaikanPesanan(Pesanan $pesanan, Mitra $mitra): void
    {
        $pesanan->update([
            'status' => 'selesai',
            'sudah_bayar' => true,
        ]);

        $mitra->increment('total_layanan');

        // Set is_ready back to true after completing order
        $mitra->update(['is_ready' => true]);

        if ($pesanan->pembayaran === 'ewallet') {
            SaldoMitra::create([
                'mitra_id' => $mitra->id,
                'pesanan_id' => $pesanan->id,
                'jenis' => 'masuk',
                'jumlah' => $pesanan->total_biaya,
                'keterangan' => "Pesanan #{$pesanan->id} - {$pesanan->nama_layanan}",
            ]);
            $mitra->increment('saldo', $pesanan->total_biaya);
        }
    }

    /**
     * Cari mitra terdekat menggunakan Haversine Formula.
     */
    public function getMitrasTerdekat(float $lat, float $lng, float $radiusKm = 5, ?string $layanan = null)
    {
        $haversine = "(6371 * acos(
            cos(radians(?)) *
            cos(radians(latitude)) *
            cos(radians(longitude) - radians(?)) +
            sin(radians(?)) *
            sin(radians(latitude))
        ))";

        $query = Mitra::select('mitras.*')
            ->selectRaw("{$haversine} AS jarak_km", [$lat, $lng, $lat])
            ->where('status', 'aktif')
            ->where('is_open', true)
            ->where('is_ready', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->having('jarak_km', '<=', $radiusKm)
            ->orderBy('jarak_km', 'asc');

        if ($layanan) {
            $query->whereRaw("JSON_CONTAINS(layanan, ?)", [json_encode($layanan)]);
        }

        return $query->with('user')->limit(5)->get();
    }

    /**
     * Hitung jarak antara dua koordinat (km).
     */
    public function hitungJarak(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        return round(6371 * acos(
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            cos(deg2rad($lng2) - deg2rad($lng1)) +
            sin(deg2rad($lat1)) *
            sin(deg2rad($lat2))
        ), 1);
    }
}
