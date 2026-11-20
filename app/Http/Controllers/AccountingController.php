<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\OperationalExpense;
use App\Models\SupplierPayment;
use Illuminate\Support\Facades\DB;

class AccountingController extends Controller
{
    public function dashboard()
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        // Pendapatan dari invoice yang sudah lunas
        $revenueThisMonth = Invoice::where('status', 'lunas')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->sum('total');

        $totalRevenue = Invoice::where('status', 'lunas')
            ->sum('total');

        $paidInvoicesThisMonth = Invoice::where('status', 'lunas')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->count();

        // Nilai barang yang benar-benar sudah diterima
        $receivedValueThisMonth = DB::table('purchase_receipt_items as items')
            ->join('purchase_receipts as receipts', 'receipts.id', '=', 'items.purchase_receipt_id')
            ->whereBetween('receipts.received_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->sum(DB::raw('items.quantity_received * items.unit_price'));

        $totalReceivedValue = DB::table('purchase_receipt_items as items')
            ->join('purchase_receipts as receipts', 'receipts.id', '=', 'items.purchase_receipt_id')
            ->sum(DB::raw('items.quantity_received * items.unit_price'));

        // Pembayaran supplier
        $supplierPaymentsThisMonth = SupplierPayment::whereBetween(
            'paid_at',
            [$startDate->toDateString(), $endDate->toDateString()]
        )->sum('amount');

        $totalSupplierPayments = SupplierPayment::sum('amount');

        // Biaya operasional
        $operationalExpensesThisMonth = OperationalExpense::whereBetween(
            'expense_date',
            [$startDate->toDateString(), $endDate->toDateString()]
        )->sum('amount');

        $totalOperationalExpenses = OperationalExpense::sum('amount');

        // Sisa kewajiban pembayaran supplier
        $supplierPayable = $totalReceivedValue - $totalSupplierPayments;

        // Arus kas bulan berjalan
        $netCashflow = $revenueThisMonth
            - $supplierPaymentsThisMonth
            - $operationalExpensesThisMonth;

        // Transaksi terbaru
        $recentRevenues = Invoice::with(['patient', 'cashier'])
            ->where('status', 'lunas')
            ->latest('paid_at')
            ->limit(5)
            ->get();

        $recentSupplierPayments = SupplierPayment::with([
            'purchaseOrder.supplier',
            'payer',
        ])
            ->latest('paid_at')
            ->limit(5)
            ->get();

        $recentExpenses = OperationalExpense::with('recorder')
            ->latest('expense_date')
            ->limit(5)
            ->get();

        return view('admin.accounting.dashboard', compact(
            'startDate',
            'endDate',
            'revenueThisMonth',
            'totalRevenue',
            'paidInvoicesThisMonth',
            'receivedValueThisMonth',
            'totalReceivedValue',
            'supplierPaymentsThisMonth',
            'totalSupplierPayments',
            'operationalExpensesThisMonth',
            'totalOperationalExpenses',
            'supplierPayable',
            'netCashflow',
            'recentRevenues',
            'recentSupplierPayments',
            'recentExpenses'
        ));
    }
}
