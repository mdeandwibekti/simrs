<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\MidtransService;
use Throwable;

class CashierController extends Controller
{
    /**
     * Dashboard kasir.
     */
    public function index()
    {
        $invoices = Invoice::with([
            'patient',
            'doctor',
        ])
            ->whereIn('status', ['belum_bayar', 'lunas'])
            ->latest()
            ->paginate(10);

        $totalBelumBayar = Invoice::where('status', 'belum_bayar')
            ->count();

        $totalLunas = Invoice::where('status', 'lunas')
            ->count();

        $pendapatanHariIni = Invoice::where('status', 'lunas')
            ->whereDate('paid_at', today())
            ->sum('total');

        return view('kasir.dashboard', compact(
            'invoices',
            'totalBelumBayar',
            'totalLunas',
            'pendapatanHariIni'
        ));
    }

    /**
     * Detail tagihan pasien.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load([
            'patient',
            'doctor',
            'items.medicine',
            'items.serviceTariff',
        ]);

        return view('kasir.show', compact('invoice'));
    }

    /**
     * Proses pembayaran pasien.
     */
    
    public function payment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:tunai,debit,kartu_kredit',
            ],
            'amount_paid' => [
                'required',
                'numeric',
                'min:1',
            ],
        ]);

        try {
            DB::transaction(function () use ($invoice, $validated) {

                $lockedInvoice = Invoice::whereKey($invoice->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedInvoice->status !== 'belum_bayar') {
                    throw new \RuntimeException(
                        'Invoice sudah dibayar atau tidak dapat diproses.'
                    );
                }

                $total = (float) $lockedInvoice->total;
                $amountPaid = (float) $validated['amount_paid'];
                $method = $validated['payment_method'];

                if ($method === 'tunai' && $amountPaid < $total) {
                    throw new \RuntimeException(
                        'Uang tunai yang diterima belum mencukupi.'
                    );
                }

                if (in_array($method, ['debit', 'kartu_kredit'], true)
                    && round($amountPaid, 2) !== round($total, 2)) {
                    throw new \RuntimeException(
                        'Nominal pembayaran kartu harus sama dengan total tagihan.'
                    );
                }

                $lockedInvoice->update([
                    'cashier_id' => auth()->id(),
                    'payment_method' => $method,
                    'amount_paid' => $amountPaid,
                    'change_amount' => $method === 'tunai'
                        ? $amountPaid - $total
                        : 0,
                    'status' => 'lunas',
                    'paid_at' => now(),
                ]);
            });

            return redirect()
                ->route('kasir.invoices.show', $invoice)
                ->with('success', 'Pembayaran berhasil dicatat. Invoice sudah lunas.');

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


    /**
     * Membuat transaksi QRIS dinamis melalui Midtrans.
     */
    public function createQris(
        Request $request,
        Invoice $invoice,
        MidtransService $midtrans
    ) {
        $orderId = null;

        try {
            // Kunci invoice agar tidak dibuatkan transaksi ganda.
            $transaction = DB::transaction(function () use (
                $invoice,
                $midtrans
            ) {
                $lockedInvoice = Invoice::whereKey($invoice->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedInvoice->status !== 'belum_bayar') {
                    throw new \RuntimeException(
                        'Invoice sudah lunas atau tidak dapat dibayar.'
                    );
                }

                // Jika QRIS masih aktif, gunakan QRIS yang sudah ada.
                if (
                    $lockedInvoice->gateway_status === 'pending' &&
                    $lockedInvoice->qris_url
                ) {
                    return [
                        'existing' => true,
                        'order_id' => $lockedInvoice->gateway_order_id,
                    ];
                }

                // Cegah permintaan transaksi bersamaan.
                if ($lockedInvoice->gateway_status === 'creating') {
                    throw new \RuntimeException(
                        'Transaksi QRIS sedang dibuat. Silakan tunggu.'
                    );
                }

                $total = (float) $lockedInvoice->total;

                if ($total <= 0 || $total != round($total)) {
                    throw new \RuntimeException(
                        'Total invoice harus berupa nominal rupiah bulat dan lebih dari nol.'
                    );
                }

                $newOrderId = $midtrans->generateOrderId(
                    $lockedInvoice->id
                );

                $lockedInvoice->update([
                    'payment_method' => 'qris',
                    'gateway_order_id' => $newOrderId,
                    'gateway_transaction_id' => null,
                    'gateway_status' => 'creating',
                    'qris_string' => null,
                    'qris_url' => null,
                    'payment_expires_at' => null,
                    'amount_paid' => 0,
                    'change_amount' => 0,
                ]);

                return [
                    'existing' => false,
                    'order_id' => $newOrderId,
                    'amount' => (int) $total,
                ];
            });

            $orderId = $transaction['order_id'];

            // QRIS yang masih aktif tidak perlu dibuat ulang.
            if ($transaction['existing']) {
                return redirect()
                    ->route('kasir.invoices.show', $invoice)
                    ->with('success', 'QRIS yang masih aktif ditampilkan kembali.');
            }

            // Kirim permintaan ke Midtrans di luar transaksi database.
            $result = $midtrans->createQris([
                'order_id' => $orderId,
                'gross_amount' => $transaction['amount'],
            ]);

            if ($result['order_id'] !== $orderId) {
                throw new \RuntimeException(
                    'Order ID dari Midtrans tidak cocok.'
                );
            }

            if ($result['transaction_status'] !== 'pending') {
                throw new \RuntimeException(
                    'Transaksi QRIS tidak berhasil dibuat dalam status pending.'
                );
            }

            // Simpan respons Midtrans dengan mengunci invoice kembali.
            DB::transaction(function () use (
                $invoice,
                $orderId,
                $result
            ) {
                $lockedInvoice = Invoice::whereKey($invoice->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedInvoice->status !== 'belum_bayar' ||
                    $lockedInvoice->gateway_order_id !== $orderId ||
                    $lockedInvoice->gateway_status !== 'creating'
                ) {
                    throw new \RuntimeException(
                        'Data invoice berubah saat transaksi QRIS diproses.'
                    );
                }

                $lockedInvoice->update([
                    'gateway_transaction_id' => $result['transaction_id'],
                    'gateway_status' => 'pending',
                    'qris_string' => $result['qr_string'],
                    'qris_url' => $result['qr_url'],
                ]);
            });

            return redirect()
                ->route('kasir.invoices.show', $invoice)
                ->with('success', 'QRIS berhasil dibuat. Silakan lakukan pembayaran.');

        } catch (Throwable $e) {
            // Tandai pembuatan gagal tanpa mengubah invoice menjadi lunas.
            if ($orderId) {
                Invoice::whereKey($invoice->id)
                    ->where('gateway_order_id', $orderId)
                    ->where('gateway_status', 'creating')
                    ->update([
                        'gateway_status' => 'error',
                    ]);
            }

            report($e);

            return back()
                ->with('error', 'QRIS gagal dibuat. Silakan periksa konfigurasi atau coba kembali.');
        }
    }


}
