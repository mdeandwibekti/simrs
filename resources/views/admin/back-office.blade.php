
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Back Office - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #f5f7fa;
        }

        .module-card {
            transition: all .25s ease;
        }

        .module-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,.08);
        }
    </style>
</head>

<body class="min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-800">SIMRS</h1>
                <p class="text-xs text-gray-500">Back Office Management</p>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600 hidden sm:block">
                    {{ auth()->user()->name }}
                </span>

                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">

        {{-- HEADER --}}
        <div class="mb-10">
            <p class="text-sm font-semibold text-teal-600 mb-2">
                ADMINISTRATOR
            </p>

            <h2 class="text-3xl font-bold text-gray-900">
                Back Office
            </h2>

            <p class="text-gray-500 mt-2">
                Pusat pengelolaan pembelian, persediaan, dan keuangan rumah sakit.
            </p>
        </div>

        {{-- MODUL --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

            {{-- PURCHASE --}}
            <a href="{{ route('admin.purchase.dashboard') }}"
               class="module-card bg-white border border-gray-100 rounded-2xl p-7 block">

                <div class="w-16 h-16 rounded-2xl bg-teal-600 flex items-center justify-center mb-5">
                    <svg class="w-9 h-9 text-white" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M3 3h2l2.2 11.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-gray-800">Purchase</h3>

                <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                    Kelola supplier, pengadaan obat, purchase order,
                    penerimaan barang, dan pembelian rumah sakit.
                </p>

                <div class="mt-5 flex items-center justify-between">
                    <span class="inline-flex px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                        Sudah tersedia
                    </span>

                    <span class="text-teal-700 text-sm font-semibold">
                        Buka Modul →
                    </span>
                </div>
            </a>

            {{-- INVENTORY --}}
            <a href="{{ route('admin.medicines.stock') }}"
               class="module-card bg-white border border-gray-100 rounded-2xl p-7 block">

                <div class="w-16 h-16 rounded-2xl bg-teal-600 flex items-center justify-center mb-5">
                    <svg class="w-9 h-9 text-white" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-gray-800">Inventory</h3>

                <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                    Kelola master obat, stok masuk, stok keluar,
                    penyesuaian persediaan, dan riwayat stok.
                </p>

                <div class="mt-5 flex items-center justify-between">
                    <span class="inline-flex px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                        Sudah tersedia
                    </span>

                    <span class="text-teal-700 text-sm font-semibold">
                        Buka Modul →
                    </span>
                </div>
            </a>

            {{-- ACCOUNTING --}}
            <a href="{{ route('admin.accounting.dashboard') }}"
                class="module-card bg-white border border-gray-100 rounded-2xl p-7 block">

                    <div class="w-16 h-16 rounded-2xl bg-rose-600 flex items-center justify-center mb-5">
                        <svg class="w-9 h-9 text-white" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M3 3v18h18M7 14l4-4 4 4 6-7M16 7h5v5"/>
                        </svg>
                    </div>

                    <h3 class="text-xl font-bold text-gray-800">Accounting</h3>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Kelola pendapatan pasien, pengeluaran,
                        pembayaran supplier, buku kas, dan laporan keuangan.
                    </p>

                    <div class="mt-5 flex items-center justify-between">
                        <span class="inline-flex px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                            Sudah tersedia
                        </span>

                        <span class="text-teal-700 text-sm font-semibold">
                            Buka Modul →
                        </span>
                    </div>
                </a>


            {{-- RAWAT INAP --}}
            <a href="{{ route('admin.inpatient-rooms.index') }}"
               class="module-card bg-white border border-gray-100 rounded-2xl p-7 block">

                <div class="w-16 h-16 rounded-2xl bg-cyan-600 flex items-center justify-center mb-5">
                    <svg class="w-9 h-9 text-white" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M3 12h18M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5M3 19v-7m18 7v-7M7 12V9h10v3M7 19v-3m10 3v-3"/>
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-gray-800">Rawat Inap</h3>

                <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                    Kelola kamar, kelas perawatan, tarif kamar,
                    dan ketersediaan tempat tidur pasien rawat inap.
                </p>

                <div class="mt-5 flex items-center justify-between">
                    <span class="inline-flex px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                        Modul baru
                    </span>

                    <span class="text-teal-700 text-sm font-semibold">
                        Buka Modul →
                    </span>
                </div>
            </a>

        </div>

        {{-- AKSES MASTER OBAT --}}
        <div class="mt-10 bg-white border border-gray-100 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="font-bold text-gray-800">Master Data Obat</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Buka pengelolaan data obat dan informasi harga.
                </p>
            </div>

            <a href="{{ route('admin.medicines.index') }}"
               class="inline-flex justify-center px-5 py-3 rounded-xl bg-gray-800 hover:bg-gray-900 text-white text-sm font-semibold">
                Buka Master Obat →
            </a>
        </div>

        <footer class="text-center text-sm text-gray-400 mt-14">
            SIMRS Back Office · Sistem Informasi Manajemen Rumah Sakit
        </footer>

    </main>

</body>
</html>
