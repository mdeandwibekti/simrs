<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Supplier - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

@php
    $rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
@endphp

<div class="min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-5 py-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.accounting.dashboard') }}"
                   class="text-sm text-teal-700 hover:underline">
                    ← Kembali ke Accounting
                </a>
                <h1 class="text-2xl font-bold mt-2">Pembayaran Supplier</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola pembayaran tagihan pembelian obat dan perlengkapan rumah sakit.
                </p>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-5 md:p-8">

        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-4 text-rose-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h2 class="font-semibold">Daftar Tagihan Purchase Order</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Hanya barang yang sudah diterima yang dihitung sebagai kewajiban supplier.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="text-left px-5 py-4">Nomor PO</th>
                            <th class="text-left px-5 py-4">Supplier</th>
                            <th class="text-right px-5 py-4">Barang Diterima</th>
                            <th class="text-right px-5 py-4">Sudah Dibayar</th>
                            <th class="text-right px-5 py-4">Sisa Tagihan</th>
                            <th class="text-center px-5 py-4">Status</th>
                            <th class="text-center px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold whitespace-nowrap">
                                    {{ $order->po_number }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $order->supplier->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    {{ $rupiah($order->received_total) }}
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap text-emerald-700">
                                    {{ $rupiah($order->paid_total) }}
                                </td>

                                <td class="px-5 py-4 text-right font-semibold whitespace-nowrap">
                                    {{ $rupiah($order->remaining_total) }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @if($order->remaining_total > 0)
                                        <span class="px-3 py-1 rounded-full text-xs bg-orange-50 text-orange-700">
                                            Belum Lunas
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs bg-emerald-50 text-emerald-700">
                                            Lunas
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @if($order->remaining_total > 0)
                                        <a href="{{ route('admin.accounting.supplier-payments.create', $order) }}"
                                           class="inline-block px-4 py-2 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold">
                                            Bayar
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <div class="text-slate-400 text-3xl mb-3">▤</div>
                                    <p class="font-medium text-slate-600">Belum ada tagihan supplier</p>
                                    <p class="text-sm text-slate-400 mt-1">
                                        Tagihan akan muncul setelah barang dari Purchase Order diterima.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
