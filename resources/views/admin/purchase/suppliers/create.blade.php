@extends('admin.purchase.layout')

@section('title', 'Tambah Supplier')
@section('page-title', 'Tambah Supplier')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.purchase.suppliers.index') }}"
           class="text-sm font-semibold text-teal-600 hover:underline">← Kembali ke Data Supplier</a>
        <h1 class="text-2xl font-extrabold text-slate-800 mt-4">Tambah Supplier Baru</h1>
        <p class="text-sm text-slate-500 mt-1">Masukkan informasi perusahaan atau pemasok.</p>
    </div>

    <form action="{{ route('admin.purchase.suppliers.store') }}" method="POST"
          class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @csrf

        <div class="p-6 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Informasi Supplier</h3>
            <p class="text-xs text-slate-400 mt-1">Data identitas dan kontak supplier.</p>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Supplier <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: PT Kimia Farma Trading"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-100 outline-none">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Kontak</label>
                <input type="text" name="contact_person" value="{{ old('contact_person') }}"
                       placeholder="Nama perwakilan supplier"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       placeholder="08xxxxxxxxxx"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="supplier@email.com"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat</label>
                <textarea name="address" rows="3"
                          placeholder="Alamat lengkap supplier"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">{{ old('address') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan</label>
                <textarea name="notes" rows="3"
                          placeholder="Catatan tambahan mengenai supplier"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="p-6 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('admin.purchase.suppliers.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-600 hover:bg-slate-100">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-teal-600 text-sm font-bold text-white hover:bg-teal-700">
                Simpan Supplier
            </button>
        </div>
    </form>
</div>
@endsection
