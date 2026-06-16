<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DokuService
{
    private string $clientId;
    private string $secretKey;
    private string $baseUrl;

    private const HTTP_TIMEOUT = 30; // seconds

    public function __construct()
    {
        $this->clientId = config('doku.client_id');
        $this->secretKey = config('doku.secret_key');
        $this->baseUrl = config('doku.base_url');
    }

    /**
     * Generate DOKU Checkout payment
     */
    public function createPayment(array $data): array
    {
        $invoiceNumber = 'BANGBAN-' . strtoupper(Str::random(8)) . '-' . time();
        $requestId = Str::uuid()->toString();

        // DOKU tidak menerima karakter spesial di nama — sanitize dulu
        $customerName = preg_replace('/[^a-zA-Z0-9 ]/', '', $data['customer_name']);
        $customerName = trim($customerName) ?: 'Customer';

        $body = [
            'order' => [
                'amount' => $data['amount'],
                'invoice_number' => $invoiceNumber,
                'currency' => 'IDR',
                'callback_url' => $data['callback_url'] ?? config('app.url') . '/pembayaran/callback',
                'auto_redirect' => true,
            ],
            'payment' => [
                'payment_due_date' => 60, // menit
            ],
            'customer' => [
                'id' => (string) $data['customer_id'],
                'name' => $customerName,
                'email' => $data['customer_email'],
                'phone' => $data['customer_phone'] ?? '',
            ],
        ];

        $jsonBody = json_encode($body);
        $requestDate = gmdate('Y-m-d\TH:i:s\Z');
        $targetPath = '/checkout/v1/payment';
        $digest = base64_encode(hash('sha256', $jsonBody, true));
        $signature = $this->generateSignature('POST', $targetPath, $requestId, $requestDate, $digest);

        try {
            $response = Http::timeout(self::HTTP_TIMEOUT)
                ->withHeaders([
                    'Client-Id' => $this->clientId,
                    'Request-Id' => $requestId,
                    'Request-Timestamp' => $requestDate,
                    'Signature' => 'HMACSHA256=' . $signature,
                    'Content-Type' => 'application/json',
                ])->post($this->baseUrl . $targetPath, $body);

            if ($response->successful()) {
                $result = $response->json();
                Log::info('DOKU createPayment success', [
                    'invoice_number' => $invoiceNumber,
                    'amount' => $data['amount'],
                ]);

                return [
                    'success' => true,
                    'invoice_number' => $invoiceNumber,
                    'payment_url' => $result['response']['payment']['url'] ?? null,
                    'response' => $result,
                ];
            }

            Log::error('DOKU createPayment failed', [
                'invoice_number' => $invoiceNumber,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'error' => 'Pembayaran gagal diproses. Status: ' . $response->status(),
            ];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('DOKU createPayment timeout/connection error', [
                'invoice_number' => $invoiceNumber,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'Koneksi ke payment gateway timeout. Silakan coba lagi.',
            ];
        } catch (\Throwable $e) {
            Log::error('DOKU createPayment unexpected error', [
                'invoice_number' => $invoiceNumber,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'Terjadi kesalahan saat memproses pembayaran.',
            ];
        }
    }

    /**
     * Verify notification signature from DOKU
     */
    public function verifyNotification(string $requestId, string $requestTimestamp, string $signature, string $body): bool
    {
        $targetPath = '/pembayaran/notify';
        $digest = base64_encode(hash('sha256', $body, true));

        $componentSignature = "Client-Id:" . $this->clientId . "\n"
            . "Request-Id:" . $requestId . "\n"
            . "Request-Timestamp:" . $requestTimestamp . "\n"
            . "Request-Target:" . $targetPath . "\n"
            . "Digest:" . $digest;

        $expectedSignature = base64_encode(hash_hmac('sha256', $componentSignature, $this->secretKey, true));

        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Check payment status from DOKU
     */
    public function checkStatus(string $invoiceNumber): array
    {
        $requestId = Str::uuid()->toString();
        $requestDate = gmdate('Y-m-d\TH:i:s\Z');
        $targetPath = '/orders/v1/status/' . $invoiceNumber;

        // GET request signature - tanpa Digest
        $componentSignature = "Client-Id:" . $this->clientId . "\n"
            . "Request-Id:" . $requestId . "\n"
            . "Request-Timestamp:" . $requestDate . "\n"
            . "Request-Target:" . $targetPath;

        $signature = base64_encode(hash_hmac('sha256', $componentSignature, $this->secretKey, true));

        try {
            $response = Http::timeout(self::HTTP_TIMEOUT)
                ->withHeaders([
                    'Client-Id' => $this->clientId,
                    'Request-Id' => $requestId,
                    'Request-Timestamp' => $requestDate,
                    'Signature' => 'HMACSHA256=' . $signature,
                ])->get($this->baseUrl . $targetPath);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning('DOKU checkStatus failed', [
                'invoice_number' => $invoiceNumber,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'error' => 'Gagal mengecek status pembayaran. Status: ' . $response->status(),
            ];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('DOKU checkStatus timeout/connection error', [
                'invoice_number' => $invoiceNumber,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'Koneksi ke payment gateway timeout.',
            ];
        } catch (\Throwable $e) {
            Log::error('DOKU checkStatus unexpected error', [
                'invoice_number' => $invoiceNumber,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'Terjadi kesalahan saat mengecek status pembayaran.',
            ];
        }
    }

    private function generateSignature(string $method, string $path, string $requestId, string $requestDate, string $digest): string
    {
        $componentSignature = "Client-Id:" . $this->clientId . "\n"
            . "Request-Id:" . $requestId . "\n"
            . "Request-Timestamp:" . $requestDate . "\n"
            . "Request-Target:" . $path . "\n"
            . "Digest:" . $digest;

        return base64_encode(hash_hmac('sha256', $componentSignature, $this->secretKey, true));
    }
}
