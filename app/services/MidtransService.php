<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    /**
     * Membuat transaksi QRIS dinamis melalui Midtrans Core API.
     */
    public function createQris(array $data): array
    {
        $serverKey = config('services.midtrans.server_key');
        $baseUrl = rtrim(
            config('services.midtrans.base_url'),
            '/'
        );

        if (empty($serverKey)) {
            throw new RuntimeException(
                'MIDTRANS_SERVER_KEY belum dikonfigurasi.'
            );
        }

        $orderId = $data['order_id'];
        $amount = (int) $data['gross_amount'];

        if ($amount < 1) {
            throw new RuntimeException(
                'Nominal transaksi QRIS tidak valid.'
            );
        }

        $payload = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'qris' => [
                'acquirer' => 'gopay',
            ],
            'custom_expiry' => [
                'expiry_duration' => 15,
                'unit' => 'minute',
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(30)
            ->post($baseUrl . '/v2/charge', $payload);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Gagal membuat QRIS Midtrans: ' .
                $response->body()
            );
        }

        $result = $response->json();

        if (
            empty($result['transaction_id']) ||
            empty($result['order_id']) ||
            empty($result['actions'])
        ) {
            throw new RuntimeException(
                'Respons Midtrans tidak lengkap.'
            );
        }

        $qrAction = collect($result['actions'])->first(
            fn ($action) =>
                ($action['name'] ?? '') === 'generate-qr-code'
        );

        if (empty($qrAction['url'])) {
            throw new RuntimeException(
                'URL QRIS tidak ditemukan pada respons Midtrans.'
            );
        }

        return [
            'order_id' => $result['order_id'],
            'transaction_id' => $result['transaction_id'],
            'transaction_status' => $result['transaction_status'] ?? 'pending',
            'qr_url' => $qrAction['url'],
            'qr_string' => $result['qr_string'] ?? null,
        ];
    }

    /**
     * Membuat ID transaksi unik.
     */
    public function generateOrderId(int $invoiceId): string
    {
        return 'SIMRS-' . $invoiceId . '-' .
            now()->format('YmdHis') . '-' .
            Str::upper(Str::random(5));
    }
}
