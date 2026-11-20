<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class SupplierPaymentController extends Controller
{
    /**
     * Daftar Purchase Order yang memiliki barang sudah diterima.
     */
    public function index()
    {
        $orders = PurchaseOrder::with('supplier')
            ->whereIn('status', ['partially_received', 'received'])
            ->latest()
            ->get();

        $orderIds = $orders->pluck('id');

        $receivedTotals = DB::table('purchase_order_items as poi')
            ->join('purchase_receipt_items as pri', 'pri.purchase_order_item_id', '=', 'poi.id')
            ->whereIn('poi.purchase_order_id', $orderIds)
            ->select(
                'poi.purchase_order_id',
                DB::raw('SUM(pri.quantity_received * pri.unit_price) as received_total')
            )
            ->groupBy('poi.purchase_order_id')
            ->get()
            ->keyBy('purchase_order_id');

        $paidTotals = SupplierPayment::query()
            ->whereIn('purchase_order_id', $orderIds)
            ->select(
                'purchase_order_id',
                DB::raw('SUM(amount) as paid_total')
            )
            ->groupBy('purchase_order_id')
            ->get()
            ->keyBy('purchase_order_id');

        foreach ($orders as $order) {
            $received = (float) ($receivedTotals[$order->id]->received_total ?? 0);
            $paid = (float) ($paidTotals[$order->id]->paid_total ?? 0);

            $order->received_total = $received;
            $order->paid_total = $paid;
            $order->remaining_total = $received - $paid;
        }

        return view('admin.accounting.supplier-payments.index', compact('orders'));
    }

    /**
     * Form pembayaran supplier.
     */
    public function create(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('supplier');

        $receivedTotal = $this->getReceivedTotal($purchaseOrder->id);
        $paidTotal = (float) $purchaseOrder->supplierPayments()->sum('amount');
        $remainingTotal = $receivedTotal - $paidTotal;

        if ($receivedTotal <= 0 || $remainingTotal <= 0) {
            return redirect()
                ->route('admin.accounting.supplier-payments.index')
                ->with('error', 'Purchase Order ini tidak memiliki kewajiban pembayaran.');
        }

        return view('admin.accounting.supplier-payments.create', compact(
            'purchaseOrder',
            'receivedTotal',
            'paidTotal',
            'remainingTotal'
        ));
    }

    /**
     * Simpan pembayaran supplier.
     */
    public function store(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => [
                'required',
                'in:tunai,transfer,debit,kartu_kredit',
            ],
            'paid_at' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount.min' => 'Jumlah pembayaran harus lebih dari nol.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'paid_at.required' => 'Tanggal pembayaran wajib diisi.',
        ]);

        $payment = DB::transaction(function () use ($validated, $purchaseOrder) {
            // Kunci PO agar pembayaran bersamaan tidak menyebabkan kelebihan bayar.
            $lockedOrder = PurchaseOrder::whereKey($purchaseOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            $receivedTotal = $this->getReceivedTotal($lockedOrder->id);

            $paidTotal = (float) SupplierPayment::where(
                'purchase_order_id',
                $lockedOrder->id
            )->sum('amount');

            $remainingTotal = $receivedTotal - $paidTotal;
            $amount = (float) $validated['amount'];

            if ($receivedTotal <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Belum ada barang yang diterima untuk Purchase Order ini.',
                ]);
            }

            if ($remainingTotal <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Kewajiban pembayaran supplier sudah lunas.',
                ]);
            }

            if ($amount > $remainingTotal) {
                throw ValidationException::withMessages([
                    'amount' => 'Pembayaran melebihi sisa kewajiban sebesar Rp '
                        . number_format($remainingTotal, 0, ',', '.') . '.',
                ]);
            }

            return SupplierPayment::create([
                'payment_number' => 'PAY-SUP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'purchase_order_id' => $lockedOrder->id,
                'paid_by' => auth()->id(),
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'reference' => $validated['reference'] ?? null,
                'paid_at' => $validated['paid_at'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.accounting.supplier-payments.index')
            ->with('success', 'Pembayaran supplier berhasil dicatat. Nomor pembayaran: ' . $payment->payment_number);
    }

    /**
     * Menghitung nilai barang yang benar-benar diterima untuk satu PO.
     */
    private function getReceivedTotal(int $purchaseOrderId): float
    {
        return (float) DB::table('purchase_order_items as poi')
            ->join('purchase_receipt_items as pri', 'pri.purchase_order_item_id', '=', 'poi.id')
            ->where('poi.purchase_order_id', $purchaseOrderId)
            ->sum(DB::raw('pri.quantity_received * pri.unit_price'));
    }
}
