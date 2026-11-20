<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Obat - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

<div class="max-w-7xl mx-auto px-5 py-8">

    <div class="flex flex-col md:flex-row justify-between gap-4 mb-7">
        <div>
            <a href="{{ route('admin.back-office') }}"
               class="text-sm text-teal-700 hover:underline">
                ← Kembali ke Dashboard
            </a>

            <h1 class="text-3xl font-bold text-slate-800 mt-3">
                Master Obat
            </h1>

            <p class="text-slate-500 mt-1">
                Kelola data obat, harga, dan persediaan farmasi.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.medicines.stock') }}"
            class="inline-block bg-slate-800 hover:bg-slate-900 text-white px-5 py-3 rounded-xl font-semibold">
                Kelola Inventory
            </a>

            <a href="{{ route('admin.medicines.create') }}"
            class="inline-block bg-teal-700 hover:bg-teal-800 text-white px-5 py-3 rounded-xl font-semibold">
                + Tambah Obat
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-200 text-red-800 p-4 rounded-xl mb-5">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Jenis Obat</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">
                {{ $totalMedicines }}
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Obat Aktif</p>
            <p class="text-3xl font-bold text-teal-700 mt-2">
                {{ $activeCount }}
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Stok Menipis</p>
            <p class="text-3xl font-bold text-red-600 mt-2">
                {{ $lowStockCount }}
            </p>
        </div>

    </div>

    <div class="bg-white rounded-2xl shadow-sm p-5 mb-6">

        <form method="GET" action="{{ route('admin.medicines.index') }}"
              class="flex flex-col md:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau nama obat..."
                class="flex-1 border border-slate-300 rounded-xl px-4 py-3"
            >

            <select name="status"
                    class="border border-slate-300 rounded-xl px-4 py-3">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>
                    Aktif
                </option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>
                    Nonaktif
                </option>
            </select>

            <button class="bg-slate-800 text-white rounded-xl px-6 py-3">
                Cari
            </button>

            <a href="{{ route('admin.medicines.index') }}"
               class="border border-slate-300 rounded-xl px-5 py-3 text-center">
                Reset
            </a>

        </form>

    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Obat</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Stok</th>
                        <th class="p-4">Harga Jual</th>
                        <th class="p-4">Kedaluwarsa</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($medicines as $medicine)

                        <tr class="hover:bg-slate-50">

                            <td class="p-4 font-semibold">
                                {{ $medicine->code }}
                            </td>

                            <td class="p-4">
                                <div class="font-semibold text-slate-800">
                                    {{ $medicine->name }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    Satuan: {{ $medicine->unit }}
                                </div>
                            </td>

                            <td class="p-4">
                                {{ $medicine->category ?? '-' }}
                            </td>

                            <td class="p-4">
                                <span class="font-semibold
                                    {{ $medicine->stock <= $medicine->minimum_stock ? 'text-red-600' : 'text-slate-800' }}">
                                    {{ $medicine->stock }}
                                </span>
                                <span class="text-slate-500">
                                    {{ $medicine->unit }}
                                </span>
                            </td>

                            <td class="p-4">
                                Rp {{ number_format($medicine->selling_price, 0, ',', '.') }}
                            </td>

                            <td class="p-4">
                                {{ $medicine->expiry_date?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="p-4">
                                @if($medicine->is_active)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                        Aktif
                                    </span>
                                @else
                                    <span class="bg-slate-200 text-slate-600 px-3 py-1 rounded-full text-xs">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex gap-2">

                                    <a href="{{ route('admin.medicines.edit', $medicine) }}"
                                       class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.medicines.destroy', $medicine) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus atau menonaktifkan obat ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-100 text-red-700 px-3 py-2 rounded-lg">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-500">
                                Belum ada data obat.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5">
            {{ $medicines->links() }}
        </div>

    </div>

</div>

</body>
</html>