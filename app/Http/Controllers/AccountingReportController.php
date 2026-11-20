<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\OperationalExpense;
use App\Models\SupplierPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountingReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = Carbon::parse(
            $validated['start_date'] ?? now()->startOfMonth()->toDateString()
        )->startOfDay();

        $endDate = Carbon::parse(
            $validated['end_date'] ?? now()->endOfMonth()->toDateString()
        )->endOfDay();

        // Pendapatan pasien dari invoice lunas
        $revenueQuery = Invoice::where('status', 'lunas')
            ->whereBetween('paid_at', [$startDate, $endDate]);

        $totalRevenue = (clone $revenueQuery)->sum('total');
        $revenueCount = (clone $revenueQuery)->count();

        // Kelompok pendapatan berdasarkan metode pembayaran
        $revenueByMethod = (clone $revenueQuery)
            ->select('payment_method', DB::raw('COUNT(*) as transaction_count'), DB::raw('SUM(total) as total_amount'))
            ->groupBy('payment_method')
            ->orderByDesc('total_amount')
            ->get();

        // Pembayaran supplier yang benar-benar sudah dilakukan
        $supplierPaymentsQuery = SupplierPayment::whereBetween(
            'paid_at',
            [$startDate->toDateString(), $endDate->toDateString()]
        );

        $totalSupplierPayments = (clone $supplierPaymentsQuery)->sum('amount');
        $supplierPaymentCount = (clone $supplierPaymentsQuery)->count();

        // Biaya operasional yang sudah dicatat
        $expensesQuery = OperationalExpense::whereBetween(
            'expense_date',
            [$startDate->toDateString(), $endDate->toDateString()]
        );

        $totalOperationalExpenses = (clone $expensesQuery)->sum('amount');
        $expenseCount = (clone $expensesQuery)->count();

        // Barang yang diterima pada periode laporan.
        // Ini informasi nilai pembelian, bukan arus kas keluar.
        $receivedGoodsValue = DB::table('purchase_receipt_items as items')
            ->join('purchase_receipts as receipts', 'receipts.id', '=', 'items.purchase_receipt_id')
            ->whereBetween('receipts.received_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->sum(DB::raw('items.quantity_received * items.unit_price'));

        // Total arus kas keluar dan bersih
        $totalCashOut = $totalSupplierPayments + $totalOperationalExpenses;
        $netCashflow = $totalRevenue - $totalCashOut;

        // Pengelompokan biaya operasional berdasarkan kategori
        $expensesByCategory = (clone $expensesQuery)
            ->select(
                'category',
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        // Transaksi detail
        $revenues = (clone $revenueQuery)
            ->with(['patient', 'cashier'])
            ->latest('paid_at')
            ->get();

        $supplierPayments = (clone $supplierPaymentsQuery)
            ->with(['purchaseOrder.supplier', 'payer'])
            ->latest('paid_at')
            ->get();

        $expenses = (clone $expensesQuery)
            ->with('recorder')
            ->latest('expense_date')
            ->get();

        return view('admin.accounting.reports.index', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'revenueCount',
            'revenueByMethod',
            'totalSupplierPayments',
            'supplierPaymentCount',
            'totalOperationalExpenses',
            'expenseCount',
            'receivedGoodsValue',
            'totalCashOut',
            'netCashflow',
            'expensesByCategory',
            'revenues',
            'supplierPayments',
            'expenses'
        ));
    }
}
