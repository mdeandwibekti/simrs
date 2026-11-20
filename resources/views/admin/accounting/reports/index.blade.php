<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

@php
    $rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');

    $methods = [
        'tunai' => 'Tunai',
        'transfer' => 'Transfer Bank',
        'debit' => 'Kartu Debit',
        'kartu_kredit' => 'Kartu Kredit',
        'qris' => 'QRIS',
    ];

    $categories = [
        'listrik_air' => 'Listrik dan Air',
        'internet_telepon' => 'Internet dan Telepon',
        'pemeliharaan' => 'Pemeliharaan',
        'peralatan' => 'Peralatan',
        'kebersihan_keamanan' => 'Kebersihan dan Keamanan',
        'transportasi' => 'Transportasi',
        'administrasi' => 'Administrasi',
        'lainnya' => 'Lainnya',
    ];
@endphp

<div class="min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-5 py-5">
            <a href="{{ route('admin.accounting.dashboard') }}"
               class="text-sm text-teal-700 hover:underline">
                ← Kembali ke Accounting
            </a>

            <div class="mt-3 flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h1 class="text-2xl font-bold">Laporan Keuangan</h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan pendapatan, pengeluaran, dan arus kas rumah sakit.
                    </p>
                </div>

                <button onclick="window.print()"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-sm font-semibold">
                    Cetak Laporan
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-5 md:p-8 space-y-6">

        <form method="GET"
              action="{{ route('admin.accounting.reports.index') }}"
              class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Mulai</label>
                <input type="date"
                       name="start_date"
                       value="{{ $startDate->format('Y-m-d') }}"
                       required
                       class="border border-slate-300 rounded-xl px-4 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Akhir</label>
                <input type="date"
                       name="end_date"
                       value="{{ $endDate->format('Y-m-d') }}"
                       min="{{ $startDate->format('Y-m-d') }}"
                       required
                       class="border border-slate-300 rounded-xl px-4 py-2.5">
            </div>

            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold">
                Tampilkan Laporan
            </button>

            <a href="{{ route('admin.accounting.reports.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm hover:bg-slate-50">
                Bulan Ini
            </a>
        </form>

        <div class="text-sm text-slate-500">
            Periode laporan:
            <strong>{{ $startDate->format('d/m/Y') }}</strong>
            sampai
            <strong>{{ $endDate->format('d/m/Y') }}</strong>
        </div>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Pendapatan Pasien</p>
                <h2 class="text-xl font-bold text-emerald-600 mt-3">
                    {{ $rupiah($totalRevenue) }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">
                    {{ $revenueCount }} transaksi lunas
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Pembayaran Supplier</p>
                <h2 class="text-xl font-bold text-orange-600 mt-3">
                    {{ $rupiah($totalSupplierPayments) }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">
                    {{ $supplierPaymentCount }} transaksi pembayaran
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Biaya Operasional</p>
                <h2 class="text-xl font-bold text-rose-600 mt-3">
                    {{ $rupiah($totalOperationalExpenses) }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">
                    {{ $expenseCount }} transaksi pengeluaran
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Arus Kas Bersih</p>
                <h2 class="text-xl font-bold mt-3 {{ $netCashflow >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                    {{ $rupiah($netCashflow) }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">
                    Pendapatan dikurangi pengeluaran
                </p>
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <h2 class="font-semibold">Ringkasan Arus Kas</h2>

                <div class="mt-5 space-y-4">
                    <div class="flex justify-between gap-3 text-sm">
                        <span class="text-slate-500">Total pemasukan</span>
                        <strong class="text-emerald-600">{{ $rupiah($totalRevenue) }}</strong>
                    </div>

                    <div class="flex justify-between gap-3 text-sm">
                        <span class="text-slate-500">Pembayaran supplier</span>
                        <strong>{{ $rupiah($totalSupplierPayments) }}</strong>
                    </div>

                    <div class="flex justify-between gap-3 text-sm">
                        <span class="text-slate-500">Biaya operasional</span>
                        <strong>{{ $rupiah($totalOperationalExpenses) }}</strong>
                    </div>

                    <div class="border-t border-slate-100 pt-4 flex justify-between gap-3">
                        <span class="font-semibold">Arus kas bersih</span>
                        <strong class="{{ $netCashflow >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $rupiah($netCashflow) }}
                        </strong>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <h2 class="font-semibold">Informasi Pembelian Barang</h2>

                <p class="text-sm text-slate-500 mt-2">
                    Nilai barang yang diterima selama periode laporan. Angka ini bukan pembayaran tunai kepada supplier.
                </p>

                <h3 class="text-2xl font-bold text-blue-600 mt-5">
                    {{ $rupiah($receivedGoodsValue) }}
                </h3>

                <p class="text-xs text-slate-400 mt-2">
                    Dihitung dari jumlah barang diterima dikalikan harga satuan.
                </p>

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <p class="text-sm text-slate-500">Total arus kas keluar</p>
                    <p class="text-lg font-bold mt-1">{{ $rupiah($totalCashOut) }}</p>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="font-semibold">Pendapatan Berdasarkan Metode</h2>
                </div>

                <div class="p-5 space-y-4">
                    @forelse($revenueByMethod as $method)
                        <div class="flex justify-between gap-3 text-sm">
                            <div>
                                <p class="font-medium">
                                    {{ $methods[$method->payment_method] ?? ucfirst(str_replace('_', ' ', $method->payment_method ?? 'Tidak diketahui')) }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $method->transaction_count }} transaksi
                                </p>
                            </div>
                            <strong>{{ $rupiah($method->total_amount) }}</strong>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Belum ada pendapatan pada periode ini.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="font-semibold">Biaya Berdasarkan Kategori</h2>
                </div>

                <div class="p-5 space-y-4">
                    @forelse($expensesByCategory as $category)
                        <div class="flex justify-between gap-3 text-sm">
                            <div>
                                <p class="font-medium">
                                    {{ $categories[$category->category] ?? $category->category }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $category->transaction_count }} transaksi
                                </p>
                            </div>
                            <strong>{{ $rupiah($category->total_amount) }}</strong>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Belum ada biaya operasional pada periode ini.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h2 class="font-semibold">Rincian Pendapatan Pasien</h2>
                <p class="text-xs text-slate-500 mt-1">Invoice lunas pada periode yang dipilih.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="text-left px-5 py-3">Tanggal</th>
                            <th class="text-left px-5 py-3">Nomor Invoice</th>
                            <th class="text-left px-5 py-3">Pasien</th>
                            <th class="text-left px-5 py-3">Metode</th>
                            <th class="text-right px-5 py-3">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($revenues as $invoice)
                            <tr>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    {{ $invoice->paid_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="px-5 py-3">{{ $invoice->invoice_number }}</td>
                                <td class="px-5 py-3">{{ $invoice->patient->name ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    {{ $methods[$invoice->payment_method] ?? $invoice->payment_method ?? '-' }}
                                </td>
                                <td class="px-5 py-3 text-right font-semibold text-emerald-600 whitespace-nowrap">
                                    {{ $rupiah($invoice->total) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-400">
                                    Tidak ada pendapatan pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h2 class="font-semibold">Rincian Pembayaran Supplier</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="text-left px-5 py-3">Tanggal</th>
                            <th class="text-left px-5 py-3">Nomor Pembayaran</th>
                            <th class="text-left px-5 py-3">Supplier</th>
                            <th class="text-left px-5 py-3">Metode</th>
                            <th class="text-right px-5 py-3">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($supplierPayments as $payment)
                            <tr>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    {{ $payment->paid_at?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="px-5 py-3">{{ $payment->payment_number }}</td>
                                <td class="px-5 py-3">
                                    {{ $payment->purchaseOrder->supplier->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3">
                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                </td>
                                <td class="px-5 py-3 text-right font-semibold text-orange-600 whitespace-nowrap">
                                    {{ $rupiah($payment->amount) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-400">
                                    Tidak ada pembayaran supplier pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h2 class="font-semibold">Rincian Biaya Operasional</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="text-left px-5 py-3">Tanggal</th>
                            <th class="text-left px-5 py-3">Nomor Transaksi</th>
                            <th class="text-left px-5 py-3">Kategori</th>
                            <th class="text-left px-5 py-3">Keterangan</th>
                            <th class="text-right px-5 py-3">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($expenses as $expense)
                            <tr>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    {{ $expense->expense_date?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="px-5 py-3">{{ $expense->expense_number }}</td>
                                <td class="px-5 py-3">
                                    {{ $categories[$expense->category] ?? $expense->category }}
                                </td>
                                <td class="px-5 py-3">{{ $expense->description }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-rose-600 whitespace-nowrap">
                                    {{ $rupiah($expense->amount) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-400">
                                    Tidak ada biaya operasional pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <p class="text-xs text-slate-400 text-center">
            Laporan dibuat berdasarkan transaksi yang tercatat di SIMRS.
            Arus kas bersih merupakan pendapatan invoice lunas dikurangi pembayaran supplier dan biaya operasional.
        </p>
    </main>
</div>

<style>
@media print {
    body { background: white !important; }
    header button, form, header a { display: none !important; }
    main { max-width: none !important; padding: 0 !important; }
    section, .bg-white { break-inside: avoid; box-shadow: none !important; }
}
</style>

</body>
</html>
