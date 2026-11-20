@extends('admin.purchase.layout')

@section('title', 'Data Supplier')
@section('page-title', 'Data Supplier')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800">Data Supplier</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola mitra pemasok obat dan kebutuhan rumah sakit.</p>
    </div>

    <a href="{{ route('admin.purchase.suppliers.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white hover:bg-teal-700">
        <span class="text-lg">+</span> Tambah Supplier
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium">Total Supplier</p>
        <h3 class="text-2xl font-extrabold text-slate-800 mt-2">{{ $suppliers->total() }}</h3>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium">Supplier Aktif</p>
        <h3 class="text-2xl font-extrabold text-emerald-600 mt-2">
            {{ \App\Models\Supplier::where('is_active', true)->count() }}
        </h3>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium">Supplier Nonaktif</p>
        <h3 class="text-2xl font-extrabold text-slate-500 mt-2">
            {{ \App\Models\Supplier::where('is_active', false)->count() }}
        </h3>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="font-bold text-slate-800">Daftar Mitra Supplier</h3>
            <p class="text-xs text-slate-400 mt-1">Informasi pemasok yang terdaftar dalam sistem.</p>
        </div>
        <span class="text-xs text-slate-500">Menampilkan {{ $suppliers->count() }} dari {{ $suppliers->total() }} data</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-4">Supplier</th>
                    <th class="px-6 py-4">Kontak</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Jumlah PO</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($suppliers as $supplier)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-800">{{ $supplier->name }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $supplier->code }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-slate-700">{{ $supplier->contact_person ?: '-' }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $supplier->phone ?: '-' }}</p>
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ $supplier->email ?: '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-700">{{ $supplier->purchase_orders_count }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($supplier->is_active)
                                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">Aktif</span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-bold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.purchase.suppliers.edit', $supplier) }}"
                               class="inline-flex px-3 py-2 rounded-lg bg-teal-50 text-teal-700 text-xs font-bold hover:bg-teal-100">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="text-3xl mb-3">♙</div>
                            <p class="font-bold text-slate-700">Belum ada supplier</p>
                            <p class="text-sm text-slate-400 mt-1">Tambahkan supplier pertama untuk memulai pengadaan.</p>
                            <a href="{{ route('admin.purchase.suppliers.create') }}"
                               class="inline-block mt-4 text-sm font-bold text-teal-600 hover:underline">
                                + Tambah Supplier
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($suppliers->hasPages())
        <div class="p-5 border-t border-slate-100">
            {{ $suppliers->links() }}
        </div>
    @endif
</div>
@endsection
