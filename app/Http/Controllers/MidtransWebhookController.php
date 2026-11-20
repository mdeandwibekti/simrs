<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $notification = $request->all();

        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {
            Log::error('Midtrans webhook: Server Key belum dikonfigurasi.');

            return response()->json([
                'message' => 'Configuration error',
            ], 500);
        }

        $required = [
            'order_id',
            'status_code',
            'gross_amount',
            'signature_key',
            'transaction_status',
            'transaction_id',
        ];

        foreach ($required as $field) {
            if (empty($notification[$field])) {
                return response()->json([
                    'message' => 'Invalid notification data',
                ], 400);
            }
        }

        // Verifikasi tanda tangan Midtrans.
        $signatureInput =
            $notification['order_id'] .
            $notification['status_code'] .
            $notification['gross_amount'] .
            $serverKey;

        $expectedSignature = hash('sha512', $signatureInput);

        if (!hash_equals(
            $expectedSignature,
            $notification['signature_key']
        )) {
            Log::warning('Midtrans webhook: Signature tidak valid.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Invalid signature',
            ], 403);
        }

        try {
            DB::transaction(function () use ($notification) {

                $invoice = Invoice::where(
                    'gateway_order_id',
                    $notification['order_id']
                )
                    ->lockForUpdate()
                    ->first();

                if (!$invoice) {
                    throw new \RuntimeException(
                        'Invoice tidak ditemukan.'
                    );
                }

                // Pastikan nominal cocok dengan invoice.
                if (
                    bccomp(
                        (string) $notification['gross_amount'],
                        number_format((float) $invoice->total, 2, '.', ''),
                        2
                    ) !== 0
                ) {
                    throw new \RuntimeException(
                        'Nominal transaksi tidak sesuai invoice.'
                    );
                }

                // Abaikan notifikasi jika invoice sudah lunas.
                if ($invoice->status === 'lunas') {
                    return;
                }

                // ID transaksi harus sesuai jika sebelumnya sudah disimpan.
                if (
                    $invoice->gateway_transaction_id &&
                    $invoice->gateway_transaction_id !==
                    $notification['transaction_id']
                ) {
                    throw new \RuntimeException(
                        'ID transaksi Midtrans tidak cocok.'
                    );
                }

                $transactionStatus =
                    $notification['transaction_status'];

                $statusCode = (string) $notification['status_code'];

                $fraudStatus = $notification['fraud_status'] ?? null;

                $gatewayStatus = $transactionStatus;

                $update = [
                    'gateway_status' => $gatewayStatus,
                    'gateway_transaction_id' =>
                        $notification['transaction_id'],
                ];

                // Hanya settlement yang sah yang dianggap lunas.
                if (
                    $transactionStatus === 'settlement' &&
                    $statusCode === '200' &&
                    (
                        $fraudStatus === null ||
                        $fraudStatus === 'accept'
                    )
                ) {
                    if ($invoice->status !== 'belum_bayar') {
                        throw new \RuntimeException(
                            'Status invoice tidak dapat dibayar.'
                        );
                    }

                    $update = array_merge($update, [
                        'status' => 'lunas',
                        'payment_method' => 'qris',
                        'amount_paid' => $invoice->total,
                        'change_amount' => 0,
                        'paid_at' => now(),
                    ]);
                }

                $invoice->update($update);
            });

            return response()->json([
                'message' => 'Notification processed',
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Midtrans webhook gagal diproses.', [
                'order_id' => $notification['order_id'],
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Notification processing failed',
            ], 500);
        }
    }
}
