<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function dashboard(Request $request)
    {
        $today = now()->toDateString();

        // Statistik seluruh tagihan
        $totalInvoices = Invoice::count();

        $unpaidInvoices = Invoice::where('status', 'belum_bayar')
            ->count();

        $paidInvoices = Invoice::where('status', 'lunas')
            ->count();

        $cancelledInvoices = Invoice::where('status', 'dibatalkan')
            ->count();

        // Nilai tagihan yang belum dibayar
        $unpaidAmount = Invoice::where('status', 'belum_bayar')
            ->sum('total');

        // Pendapatan yang diterima hari ini
        $todayRevenue = Invoice::where('status', 'lunas')
            ->whereDate('paid_at', $today)
            ->sum('total');

        // Pencarian invoice dan nama pasien
        $search = trim($request->query('search', ''));

        // Filter status
        $status = $request->query('status', '');

        $allowedStatuses = [
            'belum_bayar',
            'lunas',
            'dibatalkan',
        ];

        $query = Invoice::with([
            'patient',
            'doctor',
            'visit',
        ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($patientQuery) use ($search) {
                        $patientQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        $invoices = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kasir.dashboard', compact(
            'totalInvoices',
            'unpaidInvoices',
            'paidInvoices',
            'cancelledInvoices',
            'unpaidAmount',
            'todayRevenue',
            'invoices',
            'search',
            'status'
        ));
    }
}
