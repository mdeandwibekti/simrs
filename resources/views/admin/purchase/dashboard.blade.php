@extends('admin.purchase.layout')

@section('title', 'Dashboard Purchase')
@section('page-title', 'Dashboard Purchase')
@section('content')

<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800">Purchase Overview</h1>
        <p class="text-sm text-slate-500 mt-1">
            Kelola pengadaan obat, supplier, dan penerimaan barang rumah sakit.
        </p>
    </div>

    <a href="{{ route('admin.purchase.orders.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-teal-700">
        <span class="text-lg">+</span> Buat Purchase Order
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-slate-500 font-medium">Supplier Aktif</p>
                <h3 class="text-3xl font-extrabold text-slate-800 mt-3">
                    {{ number_format($totalSuppliers) }}
                </h3>
                <p class="text-xs text-slate-400 mt-2">Mitra penyedia barang</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">♙</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-slate-500 font-medium">Total Purchase Order</p>
                <h3 class="text-3xl font-extrabold text-slate-800 mt-3">
                    {{ number_format($totalOrders) }}
                </h3>
                <p class="text-xs text-slate-400 mt-2">Seluruh pesanan pengadaan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-xl">▤</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-slate-500 font-medium">Pesanan Berjalan</p>
                <h3 class="text-3xl font-extrabold text-amber-600 mt-3">
                    {{ number_format($pendingOrders) }}
                </h3>
                <p class="text-xs text-slate-400 mt-2">Menunggu penerimaan selesai</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">◷</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-slate-500 font-medium">Total Penerimaan</p>
                <h3 class="text-3xl font-extrabold text-emerald-600 mt-3">
                    {{ number_format($totalReceipts) }}
                </h3>
                <p class="text-xs text-slate-400 mt-2">Transaksi barang masuk</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">⇩</div>
        </div>
    </div>

</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800">Purchase Order Terbaru</h3>
                <p class="text-xs text-slate-400 mt-1">Daftar pesanan pengadaan terakhir</p>
            </div>
            <a href="{{ route('admin.purchase.orders.index') }}"
               class="text-xs font-bold text-teal-600 hover:text-teal-800">Lihat Semua →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Nomor PO</th>
                        <th class="px-6 py-4 font-semibold">Supplier</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-700">{{ $order->po_number }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $order->supplier->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $order->order_date?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClass = match($order->status) {
                                        'draft' => 'bg-slate-100 text-slate-600',
                                        'ordered' => 'bg-blue-100 text-blue-700',
                                        'partially_received' => 'bg-amber-100 text-amber-700',
                                        'received' => 'bg-emerald-100 text-emerald-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };

                                    $statusLabel = match($order->status) {
                                        'draft' => 'Draft',
                                        'ordered' => 'Dipesan',
                                        'partially_received' => 'Diterima Sebagian',
                                        'received' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                        default => ucfirst($order->status),
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.purchase.orders.show', $order) }}"
                                   class="font-bold text-teal-600 hover:underline">Buka</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                Belum ada Purchase Order.
                                <div class="mt-2">
                                    <a href="{{ route('admin.purchase.orders.create') }}"
                                       class="text-teal-600 font-bold hover:underline">Buat pesanan pertama</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Penerimaan Terbaru</h3>
            <p class="text-xs text-slate-400 mt-1">Riwayat barang diterima</p>
        </div>

        <div class="p-5 space-y-5">
            @forelse($recentReceipts as $receipt)
                <div class="flex gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        ⇩
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-700 truncate">
                            {{ $receipt->receipt_number }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">
                            PO: {{ $receipt->purchaseOrder->po_number ?? '-' }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">
                            {{ $receipt->received_date?->format('d M Y') ?? '-' }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-sm text-slate-400">
                    Belum ada penerimaan barang.
                </div>
            @endforelse

            <a href="{{ route('admin.purchase.receipts.index') }}"
               class="block text-center text-sm font-bold text-teal-600 hover:text-teal-800 pt-3 border-t border-slate-100">
                Lihat Semua Penerimaan →
            </a>
        </div>
    </div>

</div>
@endsection
