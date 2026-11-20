@extends('admin.purchase.layout')

@section('title', 'Riwayat Penerimaan Barang')

@section('content')

<div class="space-y-6">

{{-- HEADER --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Penerimaan Barang</h1>
        <p class="text-sm text-gray-500 mt-1">
            Daftar seluruh transaksi penerimaan barang dari supplier.
        </p>
    </div>

    <a href="{{ route('admin.purchase.orders.index') }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-teal-600 text-white rounded-xl hover:bg-teal-700 transition font-medium text-sm">
        <span>←</span> Lihat Purchase Order
    </a>
</div>

{{-- SUMMARY --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <p class="text-sm text-gray-500">Total Penerimaan</p>
        <p class="text-3xl font-bold text-gray-800 mt-2">
            {{ $receipts->total() }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Seluruh transaksi penerimaan</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <p class="text-sm text-gray-500">Penerimaan di Halaman Ini</p>
        <p class="text-3xl font-bold text-teal-600 mt-2">
            {{ $receipts->count() }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Maksimal 15 transaksi per halaman</p>
    </div>
</div>

{{-- TABLE --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-100">
        <h2 class="font-semibold text-gray-800">Daftar Transaksi Penerimaan</h2>
        <p class="text-xs text-gray-500 mt-1">
            Riwayat barang yang telah diterima dan dimasukkan ke inventory.
        </p>
    </div>

    @if($receipts->isEmpty())
        <div class="text-center py-16 px-4">
            <div class="text-4xl mb-3">📦</div>
            <h3 class="font-semibold text-gray-700">Belum Ada Penerimaan Barang</h3>
            <p class="text-sm text-gray-500 mt-1">
                Transaksi penerimaan akan muncul di sini setelah barang diterima.
            </p>
            <a href="{{ route('admin.purchase.orders.index') }}"
               class="inline-block mt-4 text-sm font-semibold text-teal-600 hover:text-teal-700">
                Buka Purchase Order →
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="text-left px-5 py-4 font-semibold">No.</th>
                        <th class="text-left px-5 py-4 font-semibold">Nomor Penerimaan</th>
                        <th class="text-left px-5 py-4 font-semibold">Purchase Order</th>
                        <th class="text-left px-5 py-4 font-semibold">Supplier</th>
                        <th class="text-left px-5 py-4 font-semibold">Tanggal</th>
                        <th class="text-left px-5 py-4 font-semibold">Petugas</th>
                        <th class="text-center px-5 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach($receipts as $index => $receipt)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $receipts->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-teal-700">
                                    {{ $receipt->receipt_number }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-800">
                                    {{ $receipt->purchaseOrder->po_number ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-700">
                                    {{ $receipt->purchaseOrder->supplier->name ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                {{ $receipt->received_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $receipt->receiver->name ?? 'Tidak diketahui' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.purchase.orders.show', $receipt->purchase_order_id) }}"
                                   class="inline-flex items-center px-3 py-2 rounded-lg bg-teal-50 text-teal-700 hover:bg-teal-100 font-medium text-xs">
                                    Lihat PO
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-100">
            {{ $receipts->links() }}
        </div>
    @endif
</div>

</div>
@endsection