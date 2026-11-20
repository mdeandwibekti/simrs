<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounting Dashboard - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

@php
    $rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
@endphp

<div class="min-h-screen flex">
    <aside class="hidden md:flex w-64 bg-slate-900 text-white flex-col">
        <div class="px-6 py-7 border-b border-slate-700">
            <h1 class="text-xl font-bold">SIMRS</h1>
            <p class="text-xs text-slate-400 mt-1">Back Office Management</p>
        </div>

        <nav class="p-4 space-y-2 flex-1">
            <a href="{{ route('admin.back-office') }}"
               class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                ← Back Office
            </a>

            <a href="{{ route('admin.accounting.dashboard') }}"
                class="block px-4 py-3 rounded-xl bg-teal-600 text-white font-medium">
                <span class="mr-2">▦</span> Dashboard Accounting
            </a>

            <div class="pt-5 pb-2 px-4 text-xs uppercase tracking-wider text-slate-500">
                Keuangan
            </div>

            <a href="{{ route('admin.accounting.supplier-payments.index') }}"
                class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                Pembayaran Supplier
            </a>

            <a href="{{ route('admin.accounting.operational-expenses.index') }}"
                class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                Biaya Operasional
            </a>

            <a href="{{ route('admin.accounting.reports.index') }}"
                class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-800">
                Laporan Keuangan
            </a>
        </nav>

        <div class="p-5 border-t border-slate-700 text-sm text-slate-400">
            Sistem Informasi Manajemen Rumah Sakit
        </div>
    </aside>

    <main class="flex-1 min-w-0">
        <header class="bg-white border-b border-slate-200 px-5 md:px-8 py-5">
            <div class="flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">Accounting Dashboard</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan keuangan rumah sakit bulan
                        {{ $startDate->translatedFormat('F Y') }}
                    </p>
                </div>

                <div class="text-sm text-slate-500">
                    {{ now()->translatedFormat('d F Y') }}
                </div>
            </div>
        </header>

        <div class="p-5 md:p-8 space-y-7">

            <section>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-slate-700">Ringkasan Keuangan Bulan Ini</h3>
                    <span class="text-xs text-slate-500">
                        {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Pendapatan Pasien</p>
                        <h3 class="text-xl font-bold text-emerald-600 mt-3">
                            {{ $rupiah($revenueThisMonth) }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">
                            {{ $paidInvoicesThisMonth }} invoice lunas
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Barang Diterima</p>
                        <h3 class="text-xl font-bold text-blue-600 mt-3">
                            {{ $rupiah($receivedValueThisMonth) }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">
                            Nilai barang dari penerimaan pembelian
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Pembayaran Supplier</p>
                        <h3 class="text-xl font-bold text-orange-600 mt-3">
                            {{ $rupiah($supplierPaymentsThisMonth) }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">
                            Pembayaran yang sudah dicatat
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Biaya Operasional</p>
                        <h3 class="text-xl font-bold text-rose-600 mt-3">
                            {{ $rupiah($operationalExpensesThisMonth) }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">
                            Pengeluaran operasional bulan ini
                        </p>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <p class="text-sm text-slate-500">Arus Kas Bersih Bulan Ini</p>
                    <h3 class="text-2xl font-bold mt-3 {{ $netCashflow >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $rupiah($netCashflow) }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">
                        Pendapatan dikurangi pembayaran supplier dan biaya operasional
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <p class="text-sm text-slate-500">Sisa Kewajiban Supplier</p>
                    <h3 class="text-2xl font-bold mt-3 {{ $supplierPayable > 0 ? 'text-orange-600' : 'text-emerald-600' }}">
                        {{ $rupiah($supplierPayable) }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">
                        Nilai barang diterima dikurangi pembayaran supplier
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <p class="text-sm text-slate-500">Total Pendapatan Sepanjang Waktu</p>
                    <h3 class="text-2xl font-bold text-teal-600 mt-3">
                        {{ $rupiah($totalRevenue) }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">
                        Seluruh invoice dengan status lunas
                    </p>
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="font-semibold text-slate-800 mb-5">Ringkasan Akumulasi</h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <p class="text-sm text-slate-500">Total Barang Diterima</p>
                        <p class="text-lg font-bold mt-2">{{ $rupiah($totalReceivedValue) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Total Pembayaran Supplier</p>
                        <p class="text-lg font-bold mt-2">{{ $rupiah($totalSupplierPayments) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Total Biaya Operasional</p>
                        <p class="text-lg font-bold mt-2">{{ $rupiah($totalOperationalExpenses) }}</p>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 xl:grid-cols-2 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                    <div class="p-5 border-b border-slate-100">
                        <h3 class="font-semibold">Pendapatan Pasien Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-1">Invoice yang sudah lunas</p>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse($recentRevenues as $invoice)
                            <div class="p-4 flex justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-medium text-sm truncate">
                                        {{ $invoice->patient->name ?? 'Pasien' }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $invoice->invoice_number }}
                                        · {{ $invoice->paid_at?->format('d/m/Y H:i') ?? '-' }}
                                    </p>
                                </div>
                                <p class="font-semibold text-sm text-emerald-600 whitespace-nowrap">
                                    {{ $rupiah($invoice->total) }}
                                </p>
                            </div>
                        @empty
                            <p class="p-5 text-sm text-slate-400">Belum ada pendapatan tercatat.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                    <div class="p-5 border-b border-slate-100">
                        <h3 class="font-semibold">Pembayaran Supplier Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-1">Pembayaran yang sudah dicatat</p>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse($recentSupplierPayments as $payment)
                            <div class="p-4 flex justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-medium text-sm truncate">
                                        {{ $payment->purchaseOrder->supplier->name ?? 'Supplier' }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $payment->payment_number }}
                                        · {{ $payment->paid_at?->format('d/m/Y') ?? '-' }}
                                    </p>
                                </div>
                                <p class="font-semibold text-sm text-orange-600 whitespace-nowrap">
                                    {{ $rupiah($payment->amount) }}
                                </p>
                            </div>
                        @empty
                            <p class="p-5 text-sm text-slate-400">Belum ada pembayaran supplier.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h3 class="font-semibold">Biaya Operasional Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-1">Pengeluaran yang sudah dicatat</p>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentExpenses as $expense)
                        <div class="p-4 flex justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-medium text-sm">{{ $expense->description }}</p>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $expense->category }}
                                    · {{ $expense->expense_number }}
                                    · {{ $expense->expense_date?->format('d/m/Y') ?? '-' }}
                                </p>
                            </div>
                            <p class="font-semibold text-sm text-rose-600 whitespace-nowrap">
                                {{ $rupiah($expense->amount) }}
                            </p>
                        </div>
                    @empty
                        <p class="p-5 text-sm text-slate-400">Belum ada biaya operasional.</p>
                    @endforelse
                </div>
            </section>

        </div>
    </main>
</div>

</body>
</html>
