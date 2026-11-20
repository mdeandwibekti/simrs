
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Rumah Sakit - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #f3f7fa; }
        .card-hover { transition: .2s ease; }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(15, 118, 110, .09);
        }
        .status {
            display: inline-flex;
            align-items: center;
            padding: 5px 11px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .status-belum { background: #fff7df; color: #a16207; }
        .status-lunas { background: #dcfce7; color: #15803d; }
        .status-batal { background: #fee2e2; color: #b91c1c; }
    </style>
</head>

<body class="min-h-screen text-gray-800">

    {{-- HEADER --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-[1500px] mx-auto px-5 lg:px-8">
            <div class="h-[76px] flex items-center justify-between">

                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-teal-700 rounded-xl flex items-center justify-center text-white text-2xl">
                        🏥
                    </div>
                    <div>
                        <h1 class="font-bold text-xl text-gray-900">SIMRS</h1>
                        <p class="text-[11px] text-gray-500">
                            Sistem Informasi Manajemen Rumah Sakit
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-bold">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-teal-700 font-semibold">
                            Petugas Kasir
                        </p>
                    </div>

                    <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-800 flex items-center justify-center font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="text-sm bg-red-50 hover:bg-red-100 text-red-600 font-semibold px-4 py-2.5 rounded-xl">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-[1500px] mx-auto px-5 lg:px-8 py-8">

        {{-- JUDUL --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">
            <div>
                <p class="text-xs font-bold tracking-widest text-teal-700 mb-2">
                    UNIT PELAYANAN KEUANGAN
                </p>
                <h2 class="text-3xl font-bold text-gray-900">
                    Dashboard Kasir
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Pengelolaan tagihan, transaksi, dan pembayaran pasien.
                </p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl px-4 py-3">
                <p class="text-xs text-gray-500">Tanggal operasional</p>
                <p class="font-bold text-gray-800">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-gray-500">Total Invoice</p>
                        <h3 class="text-3xl font-bold mt-3">
                            {{ number_format($totalInvoices) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl">
                        🧾
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-4">Seluruh tagihan terdaftar</p>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-gray-500">Belum Dibayar</p>
                        <h3 class="text-3xl font-bold text-amber-600 mt-3">
                            {{ number_format($unpaidInvoices) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-2xl">
                        ⏳
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-4">
                    Nilai tagihan: Rp {{ number_format((float) $unpaidAmount, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-gray-500">Sudah Lunas</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-3">
                            {{ number_format($paidInvoices) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">
                        ✅
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-4">Transaksi berhasil dibayar</p>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
                        <h3 class="text-2xl font-bold text-teal-700 mt-3">
                            Rp {{ number_format((float) $todayRevenue, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center text-2xl">
                        💰
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-4">Pembayaran lunas hari ini</p>
            </div>

        </div>

        {{-- RINGKASAN STATUS --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-gray-800">Ringkasan Transaksi</h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Status keseluruhan invoice rumah sakit
                    </p>
                </div>

                <div class="flex flex-wrap gap-4 text-sm">
                    <span class="text-amber-700">
                        ● Belum bayar: <b>{{ $unpaidInvoices }}</b>
                    </span>
                    <span class="text-green-700">
                        ● Lunas: <b>{{ $paidInvoices }}</b>
                    </span>
                    <span class="text-red-700">
                        ● Dibatalkan: <b>{{ $cancelledInvoices }}</b>
                    </span>
                </div>
            </div>
        </div>

        {{-- TABEL INVOICE --}}
        <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-5 lg:p-6 border-b border-gray-100">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Daftar Tagihan Pasien
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Periksa tagihan dan lanjutkan proses pembayaran pasien.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('kasir.dashboard') }}"
                        class="flex flex-col sm:flex-row gap-2">

                        <input type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari invoice / pasien / NIK..."
                            class="w-full sm:w-64 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">

                        <select name="status"
                            class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="belum_bayar" @selected($status === 'belum_bayar')>
                                Belum Dibayar
                            </option>
                            <option value="lunas" @selected($status === 'lunas')>
                                Lunas
                            </option>
                            <option value="dibatalkan" @selected($status === 'dibatalkan')>
                                Dibatalkan
                            </option>
                        </select>

                        <button type="submit"
                            class="bg-teal-700 hover:bg-teal-800 text-white font-semibold px-5 py-2.5 rounded-xl text-sm">
                            Cari
                        </button>

                        <a href="{{ route('kasir.dashboard') }}"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2.5 rounded-xl text-sm text-center">
                            Reset
                        </a>
                    </form>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm whitespace-nowrap">
                    <thead class="bg-gray-50">
                        <tr class="text-gray-500 text-xs uppercase tracking-wide">
                            <th class="text-left px-5 py-4">No.</th>
                            <th class="text-left px-5 py-4">Nomor Invoice</th>
                            <th class="text-left px-5 py-4">Pasien</th>
                            <th class="text-left px-5 py-4">Dokter</th>
                            <th class="text-left px-5 py-4">Tanggal</th>
                            <th class="text-right px-5 py-4">Total Tagihan</th>
                            <th class="text-center px-5 py-4">Status</th>
                            <th class="text-center px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($invoices as $index => $invoice)
                            <tr class="hover:bg-teal-50/40">

                                <td class="px-5 py-4 text-gray-500">
                                    {{ $invoices->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-bold text-teal-800">
                                        {{ $invoice->invoice_number }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $invoice->patient?->name ?? '-' }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        NIK: {{ $invoice->patient?->nik ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    {{ $invoice->doctor?->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $invoice->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-right font-bold text-gray-800">
                                    Rp {{ number_format((float) $invoice->total, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @if($invoice->status === 'belum_bayar')
                                        <span class="status status-belum">Belum Dibayar</span>
                                    @elseif($invoice->status === 'lunas')
                                        <span class="status status-lunas">Lunas</span>
                                    @elseif($invoice->status === 'dibatalkan')
                                        <span class="status status-batal">Dibatalkan</span>
                                    @else
                                        <span class="status status-belum">
                                            {{ $invoice->status }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <a href="{{ route('kasir.invoices.show', $invoice) }}"
                                        class="inline-flex items-center justify-center gap-1 px-4 py-2 rounded-lg text-xs font-bold
                                        {{ $invoice->status === 'belum_bayar'
                                            ? 'bg-teal-700 hover:bg-teal-800 text-white'
                                            : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                                        @if($invoice->status === 'belum_bayar')
                                            Proses Pembayaran
                                        @else
                                            Lihat Detail
                                        @endif
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-14 text-center">
                                    <div class="text-4xl mb-3">🧾</div>
                                    <p class="font-bold text-gray-700">
                                        Tidak ada tagihan ditemukan
                                    </p>
                                    <p class="text-sm text-gray-400 mt-1">
                                        Coba ubah kata pencarian atau filter status.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="p-5 border-t border-gray-100">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
                    <p class="text-xs text-gray-500">
                        Menampilkan {{ $invoices->firstItem() ?? 0 }}
                        sampai {{ $invoices->lastItem() ?? 0 }}
                        dari {{ $invoices->total() }} invoice
                    </p>
                    {{ $invoices->links() }}
                </div>
            </div>
        </section>

        <footer class="text-center text-xs text-gray-400 py-8">
            SIMRS • Modul Kasir • Sistem Informasi Manajemen Rumah Sakit
        </footer>

    </main>
</body>
</html>
