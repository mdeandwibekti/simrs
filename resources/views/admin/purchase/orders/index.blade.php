@extends('admin.purchase.layout')

@section('title', 'Purchase Order')
@section('page-title', 'Purchase Order')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800">Purchase Order</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola pemesanan obat dan kebutuhan rumah sakit.</p>
    </div>

    <a href="{{ route('admin.purchase.orders.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white hover:bg-teal-700">
        <span class="text-lg">+</span> Buat Purchase Order
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
        <div>
            <h3 class="font-bold text-slate-800">Daftar Pesanan Pengadaan</h3>
            <p class="text-xs text-slate-400 mt-1">Seluruh transaksi Purchase Order.</p>
        </div>
        <span class="text-xs text-slate-500">{{ $orders->total() }} total pesanan</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-4">Nomor PO</th>
                    <th class="px-6 py-4">Supplier</th>
                    <th class="px-6 py-4">Tanggal Pesanan</th>
                    <th class="px-6 py-4">Estimasi Datang</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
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

                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-800">{{ $order->po_number }}</p>
                            <p class="text-xs text-slate-400 mt-1">
                                {{ $order->creator->name ?? 'Administrator' }}
                            </p>
                        </td>
                        <td class="px-6 py-4 text-slate-700">
                            {{ $order->supplier->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $order->order_date?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $order->expected_date?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-800">
                            Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.purchase.orders.show', $order) }}"
                               class="inline-flex px-3 py-2 rounded-lg bg-teal-50 text-teal-700 text-xs font-bold hover:bg-teal-100">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="text-3xl mb-3">▤</div>
                            <p class="font-bold text-slate-700">Belum ada Purchase Order</p>
                            <p class="text-sm text-slate-400 mt-1">Buat pesanan pengadaan pertama Anda.</p>
                            <a href="{{ route('admin.purchase.orders.create') }}"
                               class="inline-block mt-4 text-sm font-bold text-teal-600 hover:underline">
                                + Buat Purchase Order
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="p-5 border-t border-slate-100">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
