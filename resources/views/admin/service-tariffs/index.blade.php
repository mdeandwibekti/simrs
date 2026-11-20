<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Tarif Layanan - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

<div class="max-w-7xl mx-auto px-5 py-8">

    <div class="flex flex-col md:flex-row justify-between gap-4 mb-7">

        <div>
            <a href="{{ route('admin.dashboard') }}"
               class="text-sm text-teal-700">
                ← Kembali ke Dashboard
            </a>

            <h1 class="text-3xl font-bold text-slate-800 mt-3">
                Master Tarif Layanan
            </h1>

            <p class="text-slate-500 mt-1">
                Kelola tarif konsultasi, tindakan, dan administrasi.
            </p>
        </div>

        <a href="{{ route('admin.service-tariffs.create') }}"
           class="inline-block bg-teal-700 hover:bg-teal-800 text-white px-5 py-3 rounded-xl font-semibold h-fit">
            + Tambah Tarif
        </a>

    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Tarif</p>
            <p class="text-3xl font-bold mt-2 text-slate-800">
                {{ $totalTariffs }}
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Tarif Aktif</p>
            <p class="text-3xl font-bold mt-2 text-teal-700">
                {{ $activeCount }}
            </p>
        </div>

    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm mb-6">

        <form method="GET"
              action="{{ route('admin.service-tariffs.index') }}"
              class="flex flex-col md:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau nama layanan..."
                class="flex-1 border border-slate-300 rounded-xl px-4 py-3"
            >

            <select name="category"
                    class="border border-slate-300 rounded-xl px-4 py-3">
                <option value="">Semua Kategori</option>
                @foreach(['konsultasi', 'tindakan', 'administrasi', 'lainnya'] as $category)
                    <option value="{{ $category }}"
                        @selected(request('category') === $category)>
                        {{ ucfirst($category) }}
                    </option>
                @endforeach
            </select>

            <button class="bg-slate-800 text-white rounded-xl px-6 py-3">
                Cari
            </button>

            <a href="{{ route('admin.service-tariffs.index') }}"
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
                        <th class="p-4">Nama Layanan</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($tariffs as $tariff)

                        <tr class="hover:bg-slate-50">

                            <td class="p-4 font-semibold">
                                {{ $tariff->code }}
                            </td>

                            <td class="p-4">
                                <div class="font-semibold text-slate-800">
                                    {{ $tariff->name }}
                                </div>

                                <div class="text-xs text-slate-500">
                                    {{ $tariff->description ?? '-' }}
                                </div>
                            </td>

                            <td class="p-4">
                                {{ ucfirst($tariff->category) }}
                            </td>

                            <td class="p-4 font-semibold">
                                Rp {{ number_format($tariff->price, 0, ',', '.') }}
                            </td>

                            <td class="p-4">
                                @if($tariff->is_active)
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

                                    <a href="{{ route('admin.service-tariffs.edit', $tariff) }}"
                                       class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg">
                                        Edit
                                    </a>

                                    @if($tariff->is_active)
                                        <form action="{{ route('admin.service-tariffs.destroy', $tariff) }}"
                                              method="POST"
                                              onsubmit="return confirm('Nonaktifkan tarif ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="bg-red-100 text-red-700 px-3 py-2 rounded-lg">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">
                                Belum ada data tarif layanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5">
            {{ $tariffs->links() }}
        </div>

    </div>

</div>

</body>
</html>