@extends('admin.purchase.layout')

@section('title', 'Detail Purchase Order')
@section('page-title', 'Detail Purchase Order')

@section('content')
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

    $canReceive = in_array($order->status, ['ordered', 'partially_received']);
    $canCancel = in_array($order->status, ['draft', 'ordered'])
        && $order->items->every(fn($item) => $item->received_quantity == 0);
@endphp

<div class="mb-6">
    <a href="{{ route('admin.purchase.orders.index') }}"
       class="text-sm font-semibold text-teal-600 hover:underline">← Kembali ke Daftar PO</a>
</div>

<div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-5 mb-7">
    <div>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-extrabold text-slate-800">{{ $order->po_number }}</h1>
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </div>
        <p class="text-sm text-slate-500 mt-2">Detail transaksi pengadaan barang rumah sakit.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        @if($order->status === 'draft')
            <form action="{{ route('admin.purchase.orders.send', $order) }}" method="POST"
                  onsubmit="return confirm('Tandai pesanan ini sebagai sudah dikirim ke supplier?')">
                @csrf
                <button type="submit"
                        class="px-4 py-3 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700">
                    Kirim Pesanan
                </button>
            </form>
        @endif

        @if($canReceive)
            <a href="{{ route('admin.purchase.receipts.create', $order) }}"
               class="px-4 py-3 rounded-xl bg-teal-600 text-white text-sm font-bold hover:bg-teal-700">
                + Terima Barang
            </a>
        @endif

        @if($canCancel)
            <form action="{{ route('admin.purchase.orders.cancel', $order) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin membatalkan Purchase Order ini?')">
                @csrf
                <button type="submit"
                        class="px-4 py-3 rounded-xl border border-red-200 bg-red-50 text-red-600 text-sm font-bold hover:bg-red-100">
                    Batalkan PO
                </button>
            </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <p class="text-xs text-slate-500">Total Pesanan</p>
        <h3 class="text-2xl font-extrabold text-slate-800 mt-2">
            Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}
        </h3>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <p class="text-xs text-slate-500">Jumlah Jenis Obat</p>
        <h3 class="text-2xl font-extrabold text-slate-800 mt-2">{{ $order->items->count() }}</h3>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <p class="text-xs text-slate-500">Total Penerimaan</p>
        <h3 class="text-2xl font-extrabold text-emerald-600 mt-2">{{ $order->receipts->count() }}</h3>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Informasi Purchase Order</h3>
    </div>

    <div class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div>
            <p class="text-xs text-slate-400 mb-2">Supplier</p>
            <p class="font-bold text-slate-800">{{ $order->supplier->name ?? '-' }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $order->supplier->phone ?? '-' }}</p>
        </div>

        <div>
            <p class="text-xs text-slate-400 mb-2">Tanggal Pesanan</p>
            <p class="font-semibold text-slate-800">{{ $order->order_date?->format('d F Y') ?? '-' }}</p>
        </div>

        <div>
            <p class="text-xs text-slate-400 mb-2">Estimasi Kedatangan</p>
            <p class="font-semibold text-slate-800">{{ $order->expected_date?->format('d F Y') ?? '-' }}</p>
        </div>

        <div>
            <p class="text-xs text-slate-400 mb-2">Dibuat Oleh</p>
            <p class="font-semibold text-slate-800">{{ $order->creator->name ?? '-' }}</p>
        </div>

        @if($order->notes)
            <div class="md:col-span-2 xl:col-span-4">
                <p class="text-xs text-slate-400 mb-2">Catatan</p>
                <p class="text-sm text-slate-700">{{ $order->notes }}</p>
            </div>
        @endif
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
    <div class="p-6 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Rincian Obat</h3>
        <p class="text-xs text-slate-400 mt-1">Daftar barang yang dipesan dari supplier.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-4">Nama Obat</th>
                    <th class="px-6 py-4">Jumlah Pesanan</th>
                    <th class="px-6 py-4">Sudah Diterima</th>
                    <th class="px-6 py-4">Sisa</th>
                    <th class="px-6 py-4">Harga Satuan</th>
                    <th class="px-6 py-4 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-800">{{ $item->medicine->name ?? '-' }}</p>
                            <p class="text-xs text-slate-400">{{ $item->medicine->code ?? '' }}</p>
                        </td>
                        <td class="px-6 py-4 font-semibold">
                            {{ number_format($item->quantity) }} {{ $item->medicine->unit ?? '' }}
                        </td>
                        <td class="px-6 py-4 text-emerald-600 font-semibold">
                            {{ number_format($item->received_quantity) }}
                        </td>
                        <td class="px-6 py-4 text-amber-600 font-semibold">
                            {{ number_format(max(0, $item->quantity - $item->received_quantity)) }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-slate-800">
                            Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50">
                <tr>
                    <td colspan="5" class="px-6 py-4 text-right font-bold text-slate-700">Total Pesanan</td>
                    <td class="px-6 py-4 text-right font-extrabold text-teal-700">
                        Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Riwayat Penerimaan Barang</h3>
        <p class="text-xs text-slate-400 mt-1">Catatan barang yang sudah diterima dari supplier.</p>
    </div>

    <div class="p-6 space-y-5">
        @forelse($order->receipts as $receipt)
            <div class="border border-slate-200 rounded-xl p-5">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4">
                    <div>
                        <p class="font-bold text-slate-800">{{ $receipt->receipt_number }}</p>
                        <p class="text-xs text-slate-400 mt-1">
                            {{ $receipt->received_date?->format('d F Y') ?? '-' }}
                            · Diterima oleh {{ $receipt->receiver->name ?? '-' }}
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                        Penerimaan tercatat
                    </span>
                </div>

                <div class="space-y-2">
                    @foreach($receipt->items as $receiptItem)
                        <div class="flex justify-between gap-4 text-sm">
                            <span class="text-slate-600">
                                {{ $receiptItem->purchaseOrderItem->medicine->name ?? '-' }}
                            </span>
                            <span class="font-bold text-slate-800">
                                {{ number_format($receiptItem->quantity_received) }}
                                {{ $receiptItem->purchaseOrderItem->medicine->unit ?? '' }}
                            </span>
                        </div>
                    @endforeach
                </div>

                @if($receipt->notes)
                    <p class="text-xs text-slate-500 border-t border-slate-100 mt-4 pt-3">
                        Catatan: {{ $receipt->notes }}
                    </p>
                @endif
            </div>
        @empty
            <div class="py-8 text-center">
                <p class="font-semibold text-slate-700">Belum ada penerimaan barang</p>
                <p class="text-sm text-slate-400 mt-1">Riwayat penerimaan akan muncul setelah barang diterima.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
