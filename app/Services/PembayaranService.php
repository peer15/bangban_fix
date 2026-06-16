<?php

namespace App\Services;

use App\Models\Mitra;
use App\Models\PembayaranMitra;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class PembayaranService
{
    public function __construct(
        private readonly DokuService $doku,
    ) {}

    /**
     * Buat pembayaran dan redirect ke DOKU.
     *
     * @return array{success: bool, payment_url: string|null, pembayaran: PembayaranMitra}
     */
    public function buatPembayaran(User $user, Mitra $mitra, string $jenis, int $jumlah, ?string $callbackUrl = null): array
    {
        // Cek duplikat pembayaran pending untuk jenis yang sama
        // Batalkan pending lama agar bisa buat payment URL baru
        $cancelledCount = PembayaranMitra::where('mitra_id', $mitra->id)
            ->where('jenis', $jenis)
            ->where('status', 'pending')
            ->update(['status' => 'gagal']);

        if ($cancelledCount > 0) {
            Log::info('Cancelled old pending payments', [
                'mitra_id' => $mitra->id,
                'jenis' => $jenis,
                'count' => $cancelledCount,
            ]);
        }

        $pembayaran = PembayaranMitra::create([
            'mitra_id' => $mitra->id,
            'jenis' => $jenis,
            'jumlah' => $jumlah,
            'status' => 'pending',
        ]);

        Log::info('Payment created', [
            'pembayaran_id' => $pembayaran->id,
            'mitra_id' => $mitra->id,
            'jenis' => $jenis,
            'jumlah' => $jumlah,
        ]);

        $paymentData = [
            'amount' => $jumlah,
            'customer_id' => $user->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
        ];

        if ($callbackUrl) {
            $paymentData['callback_url'] = $callbackUrl;
        }

        $result = $this->doku->createPayment($paymentData);

        if ($result['success'] && $result['payment_url']) {
            $pembayaran->update(['invoice_number' => $result['invoice_number']]);

            Log::info('Payment DOKU success', [
                'pembayaran_id' => $pembayaran->id,
                'invoice_number' => $result['invoice_number'],
            ]);

            return [
                'success' => true,
                'payment_url' => $result['payment_url'],
                'pembayaran' => $pembayaran,
            ];
        }

        $pembayaran->update(['status' => 'gagal']);

        Log::warning('Payment DOKU failed', [
            'pembayaran_id' => $pembayaran->id,
            'error' => $result['error'] ?? 'unknown',
        ]);

        return [
            'success' => false,
            'payment_url' => null,
            'pembayaran' => $pembayaran,
        ];
    }

    /**
     * Proses callback dari DOKU — cek status pembayaran.
     */
    public function prosesCallback(PembayaranMitra $pembayaran): void
    {
        if (!$pembayaran->invoice_number) {
            Log::warning('prosesCallback called without invoice_number', [
                'pembayaran_id' => $pembayaran->id,
            ]);
            return;
        }

        $result = $this->doku->checkStatus($pembayaran->invoice_number);

        if (!$result['success']) {
            Log::warning('prosesCallback DOKU checkStatus failed', [
                'pembayaran_id' => $pembayaran->id,
                'invoice_number' => $pembayaran->invoice_number,
                'error' => $result['error'] ?? 'unknown',
            ]);
            return;
        }

        $data = $result['data'];
        $transactionStatus = strtoupper($data['transaction']['status'] ?? '');
        $paymentMethod = $data['acquirer']['name']
            ?? $data['acquirer']['id']
            ?? $data['channel']['id']
            ?? null;

        if ($transactionStatus === 'SUCCESS') {
            $pembayaran->update([
                'status' => 'lunas',
                'metode_pembayaran' => $paymentMethod,
                'periode_mulai' => now(),
                'periode_selesai' => now()->addMonth(),
            ]);

            Log::info('Payment completed successfully', [
                'pembayaran_id' => $pembayaran->id,
                'invoice_number' => $pembayaran->invoice_number,
                'method' => $paymentMethod,
            ]);

            $this->perpanjangSubscription($pembayaran);
        } elseif (in_array($transactionStatus, ['FAILED', 'EXPIRED', 'VOIDED'])) {
            $pembayaran->update([
                'status' => 'gagal',
                'metode_pembayaran' => $paymentMethod,
            ]);

            Log::info('Payment failed/expired', [
                'pembayaran_id' => $pembayaran->id,
                'invoice_number' => $pembayaran->invoice_number,
                'transaction_status' => $transactionStatus,
            ]);
        }
    }

    /**
     * Perpanjang subscription mitra jika pembayaran langganan.
     */
    private function perpanjangSubscription(PembayaranMitra $pembayaran): void
    {
        if ($pembayaran->jenis !== 'langganan') {
            return;
        }

        $mitra = $pembayaran->mitra;

        if (!$mitra) {
            Log::error('perpanjangSubscription: mitra not found', [
                'pembayaran_id' => $pembayaran->id,
            ]);
            return;
        }

        $currentEnd = ($mitra->subscription_sampai && $mitra->subscription_sampai >= now())
            ? $mitra->subscription_sampai
            : now();

        $mitra->update(['subscription_sampai' => $currentEnd->copy()->addMonth()]);

        Log::info('Subscription extended', [
            'mitra_id' => $mitra->id,
            'new_end' => $currentEnd->copy()->addMonth()->toDateTimeString(),
        ]);
    }
}
