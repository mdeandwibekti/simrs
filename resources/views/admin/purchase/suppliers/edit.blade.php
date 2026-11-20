@extends('admin.purchase.layout')

@section('title', 'Edit Supplier')
@section('page-title', 'Edit Supplier')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.purchase.suppliers.index') }}"
           class="text-sm font-semibold text-teal-600 hover:underline">← Kembali ke Data Supplier</a>
        <h1 class="text-2xl font-extrabold text-slate-800 mt-4">Edit Supplier</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui informasi supplier yang terdaftar.</p>
    </div>

    <form action="{{ route('admin.purchase.suppliers.update', $supplier) }}" method="POST"
          class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @csrf
        @method('PUT')

        <div class="p-6 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Informasi Supplier</h3>
            <p class="text-xs text-slate-400 mt-1">Kode supplier: {{ $supplier->code }}</p>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Supplier <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Kontak</label>
                <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat</label>
                <textarea name="address" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">{{ old('address', $supplier->address) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan</label>
                <textarea name="notes" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">{{ old('notes', $supplier->notes) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Status Supplier</label>
                <select name="is_active" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
                    <option value="1" {{ (string) old('is_active', (int) $supplier->is_active) === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ (string) old('is_active', (int) $supplier->is_active) === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <p class="text-xs text-slate-400 mt-2">Supplier nonaktif tidak dapat dipilih saat membuat Purchase Order.</p>
            </div>
        </div>

        <div class="p-6 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('admin.purchase.suppliers.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-600 hover:bg-slate-100">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-teal-600 text-sm font-bold text-white hover:bg-teal-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
