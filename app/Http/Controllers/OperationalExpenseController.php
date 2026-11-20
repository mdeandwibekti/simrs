<?php

namespace App\Http\Controllers;

use App\Models\OperationalExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OperationalExpenseController extends Controller
{
    public function index()
    {
        $expenses = OperationalExpense::with('recorder')
            ->latest('expense_date')
            ->latest()
            ->paginate(15);

        $totalThisMonth = OperationalExpense::whereBetween('expense_date', [
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString(),
        ])->sum('amount');

        $totalAllTime = OperationalExpense::sum('amount');

        return view('admin.accounting.operational-expenses.index', compact(
            'expenses',
            'totalThisMonth',
            'totalAllTime'
        ));
    }

    public function create()
    {
        return view('admin.accounting.operational-expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => [
                'required',
                'in:listrik_air,internet_telepon,pemeliharaan,peralatan,kebersihan_keamanan,transportasi,administrasi,lainnya',
            ],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => [
                'required',
                'in:tunai,transfer,debit,kartu_kredit',
            ],
            'expense_date' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $expense = OperationalExpense::create([
            'expense_number' => 'EXP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
            'category' => $validated['category'],
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'reference' => $validated['reference'] ?? null,
            'expense_date' => $validated['expense_date'],
            'recorded_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.accounting.operational-expenses.index')
            ->with('success', 'Biaya operasional berhasil dicatat. Nomor transaksi: ' . $expense->expense_number);
    }

    public function edit(OperationalExpense $operationalExpense)
    {
        return view('admin.accounting.operational-expenses.edit', compact(
            'operationalExpense'
        ));
    }

    public function update(Request $request, OperationalExpense $operationalExpense)
    {
        $validated = $request->validate([
            'category' => [
                'required',
                'in:listrik_air,internet_telepon,pemeliharaan,peralatan,kebersihan_keamanan,transportasi,administrasi,lainnya',
            ],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => [
                'required',
                'in:tunai,transfer,debit,kartu_kredit',
            ],
            'expense_date' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $operationalExpense->update($validated);

        return redirect()
            ->route('admin.accounting.operational-expenses.index')
            ->with('success', 'Biaya operasional berhasil diperbarui.');
    }

    public function destroy(OperationalExpense $operationalExpense)
    {
        $operationalExpense->delete();

        return redirect()
            ->route('admin.accounting.operational-expenses.index')
            ->with('success', 'Catatan biaya operasional berhasil dihapus.');
    }
}
