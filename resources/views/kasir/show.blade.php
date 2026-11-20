<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir SIMRS | Detail Pembayaran</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            background: #f1f5f9;
        }

        .payment-option input:checked + div {
            border-color: #0f766e;
            background: #f0fdfa;
            box-shadow: 0 0 0 2px rgba(13, 148, 136, .12);
        }

        .payment-option div {
            transition: all .2s ease;
        }

        .payment-option:hover div {
            border-color: #5eead4;
        }

        .main-card {
            box-shadow: 0 8px 30px rgba(15, 23, 42, .04);
        }
    </style>
</head>

<body class="min-h-screen text-slate-800">

    {{-- HEADER STANDALONE --}}
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-20 flex items-center justify-between">

                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-teal-700 flex items-center justify-center text-white text-2xl">
                        ✚
                    </div>

                    <div>
                        <h1 class="text-xl font-extrabold tracking-tight text-slate-800">
                            SIMRS
                        </h1>
                        <p class="text-xs font-semibold tracking-widest text-teal-700">
                            SISTEM INFORMASI RUMAH SAKIT
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-bold text-slate-700">
                            UNIT KASIR
                        </p>
                        <p class="text-xs text-slate-500">
                            Pelayanan Pembayaran
                        </p>
                    </div>

                    <div class="w-10 h-10 rounded-full bg-teal-50 text-teal-700 flex items-center justify-center">
                        <span class="text-lg">👤</span>
                    </div>
                </div>

            </div>
        </div>
    </header>


    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- JUDUL HALAMAN --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

            <div>
                <p class="text-sm font-semibold text-teal-700 mb-1">
                    UNIT PELAYANAN KEUANGAN
                </p>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">
                    Detail Tagihan Pasien
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Periksa rincian tagihan dan proses pembayaran pasien.
                </p>
            </div>

            <a href="{{ route('kasir.dashboard') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl
                border border-slate-300 bg-white text-slate-700 font-semibold
                hover:bg-slate-50 transition">
                ← Kembali ke Dashboard
            </a>

        </div>


        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl border border-green-200 bg-green-50 text-green-800">
                <div class="font-bold">Berhasil</div>
                <div class="text-sm mt-1">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl border border-red-200 bg-red-50 text-red-800">
                <div class="font-bold">Pembayaran belum berhasil</div>
                <div class="text-sm mt-1">{{ session('error') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl border border-red-200 bg-red-50 text-red-800">
                <p class="font-bold mb-2">Periksa kembali data pembayaran:</p>
                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- RINGKASAN INVOICE --}}
        <section class="bg-white rounded-2xl border border-slate-200 main-card overflow-hidden mb-6">

            <div class="p-5 sm:p-7">

                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">

                    <div>
                        <p class="text-xs font-bold tracking-widest text-slate-400 uppercase">
                            Nomor Invoice
                        </p>

                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-2">
                            {{ $invoice->invoice_number }}
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            Tanggal tagihan:
                            {{ $invoice->created_at->format('d F Y, H:i') }}
                        </p>
                    </div>

                    <div>
                        @if($invoice->status === 'lunas')
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-bold">
                                <span>✓</span> LUNAS
                            </span>
                        @elseif($invoice->status === 'belum_bayar')
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-100 text-amber-700 text-sm font-bold">
                                <span>●</span> BELUM BAYAR
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-100 text-red-700 text-sm font-bold">
                                INVOICE DIBATALKAN
                            </span>
                        @endif
                    </div>

                </div>


                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-7 pt-6 border-t border-slate-100">

                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">
                            Nama Pasien
                        </p>
                        <p class="font-bold text-slate-800 mt-2">
                            {{ $invoice->patient->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">
                            Dokter
                        </p>
                        <p class="font-bold text-slate-800 mt-2">
                            {{ $invoice->doctor->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">
                            Tanggal Tagihan
                        </p>
                        <p class="font-bold text-slate-800 mt-2">
                            {{ $invoice->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">
                            Tanggal Pembayaran
                        </p>
                        <p class="font-bold text-slate-800 mt-2">
                            {{ $invoice->paid_at ? $invoice->paid_at->format('d/m/Y H:i') : '-' }}
                        </p>
                    </div>

                </div>

            </div>

        </section>


        {{-- RINCIAN TAGIHAN --}}
        <section class="bg-white rounded-2xl border border-slate-200 main-card overflow-hidden mb-6">

            <div class="p-5 sm:p-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl">
                        ▤
                    </div>

                    <div>
                        <h3 class="font-extrabold text-lg text-slate-800">
                            Rincian Biaya
                        </h3>
                        <p class="text-xs text-slate-500">
                            Daftar layanan dan obat yang ditagihkan.
                        </p>
                    </div>
                </div>
            </div>


            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-bold">Nama Item</th>
                            <th class="px-5 py-4 font-bold">Kategori</th>
                            <th class="px-5 py-4 font-bold text-center">Jumlah</th>
                            <th class="px-5 py-4 font-bold text-right">Harga</th>
                            <th class="px-5 py-4 font-bold text-right">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($invoice->items as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-800">
                                    {{ $item->item_name }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold capitalize">
                                        {{ $item->item_type }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-center text-slate-600">
                                    {{ $item->quantity }}
                                </td>

                                <td class="px-5 py-4 text-right text-slate-600 whitespace-nowrap">
                                    Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 text-right font-bold text-slate-800 whitespace-nowrap">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                                    Belum ada rincian tagihan.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>


            <div class="bg-slate-50 p-5 sm:p-6">
                <div class="max-w-md ml-auto space-y-3">

                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Subtotal</span>
                        <span class="font-semibold">
                            Rp{{ number_format($invoice->subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm text-slate-600">
                        <span>Diskon</span>
                        <span class="font-semibold">
                            Rp{{ number_format($invoice->discount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="border-t border-slate-200 pt-4 flex justify-between items-center gap-3">
                        <span class="font-extrabold text-slate-800">
                            Total Tagihan
                        </span>

                        <span class="text-2xl font-extrabold text-teal-700 whitespace-nowrap">
                            Rp{{ number_format($invoice->total, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>

        </section>


        {{-- PEMBAYARAN --}}
        @if($invoice->status === 'belum_bayar')

            <section class="bg-white rounded-2xl border border-slate-200 main-card overflow-hidden mb-8">

                <div class="bg-gradient-to-r from-teal-800 to-teal-700 p-6 sm:p-8 text-white">

                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center text-2xl">
                            💳
                        </div>

                        <div>
                            <p class="text-xs font-bold tracking-widest text-teal-100">
                                UNIT KASIR SIMRS
                            </p>
                            <h3 class="text-2xl font-extrabold mt-1">
                                Proses Pembayaran
                            </h3>
                        </div>
                    </div>

                    <p class="text-sm text-teal-100 mt-3">
                        Pilih metode pembayaran sesuai transaksi pasien.
                    </p>

                </div>


                <div class="p-5 sm:p-8">

                    {{-- TOTAL --}}
                    <div class="rounded-2xl bg-teal-50 border border-teal-100 p-5 sm:p-6 mb-7">

                        <p class="text-sm font-semibold text-teal-800">
                            Total yang harus dibayar
                        </p>

                        <h2 class="text-3xl sm:text-4xl font-extrabold text-teal-800 mt-2">
                            Rp{{ number_format((float) $invoice->total, 0, ',', '.') }}
                        </h2>

                        <p class="text-xs text-teal-700 mt-2">
                            Invoice: {{ $invoice->invoice_number }}
                        </p>

                    </div>


                    <form method="POST"
                        action="{{ route('kasir.invoices.payment', $invoice) }}"
                        id="paymentForm">

                        @csrf

                        <h4 class="font-extrabold text-slate-800 mb-4">
                            Pilih Metode Pembayaran
                        </h4>


                        {{-- PILIHAN METODE --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-7">

                            <label class="payment-option cursor-pointer">
                                <input type="radio" name="payment_method"
                                    value="tunai" class="peer sr-only"
                                    {{ $invoice->gateway_status !== 'pending' ? 'checked' : '' }}>

                                <div class="border-2 border-slate-200 rounded-xl p-4 h-full">
                                    <div class="text-3xl mb-3">💵</div>
                                    <p class="font-extrabold text-slate-800">Tunai</p>
                                    <p class="text-xs text-slate-500 mt-1">Pembayaran uang cash</p>
                                </div>
                            </label>


                            <label class="payment-option cursor-pointer">
                                <input type="radio" name="payment_method"
                                    value="debit" class="peer sr-only">

                                <div class="border-2 border-slate-200 rounded-xl p-4 h-full">
                                    <div class="text-3xl mb-3">💳</div>
                                    <p class="font-extrabold text-slate-800">Kartu Debit</p>
                                    <p class="text-xs text-slate-500 mt-1">Pembayaran melalui EDC</p>
                                </div>
                            </label>


                            <label class="payment-option cursor-pointer">
                                <input type="radio" name="payment_method"
                                    value="kartu_kredit" class="peer sr-only">

                                <div class="border-2 border-slate-200 rounded-xl p-4 h-full">
                                    <div class="text-3xl mb-3">💳</div>
                                    <p class="font-extrabold text-slate-800">Kartu Kredit</p>
                                    <p class="text-xs text-slate-500 mt-1">Pembayaran melalui EDC</p>
                                </div>
                            </label>


                            <label class="payment-option cursor-pointer">
                                <input type="radio" name="payment_method"
                                    value="qris" class="peer sr-only"
                                    {{ $invoice->gateway_status === 'pending' ? 'checked' : '' }}>

                                <div class="border-2 border-slate-200 rounded-xl p-4 h-full">
                                    <div class="text-3xl mb-3">▦</div>
                                    <p class="font-extrabold text-slate-800">QRIS</p>
                                    <p class="text-xs text-slate-500 mt-1">Scan aplikasi pembayaran</p>
                                </div>
                            </label>

                        </div>


                        {{-- TUNAI --}}
                        <div id="cashSection"
                            class="border border-slate-200 rounded-2xl p-5 sm:p-6 mb-5">

                            <h4 class="font-extrabold text-slate-800 mb-5">
                                Pembayaran Tunai
                            </h4>

                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Uang yang Diterima
                            </label>

                            <div class="relative">
                                <span class="absolute left-4 top-3.5 text-slate-500 font-bold">
                                    Rp
                                </span>

                                <input type="number"
                                    id="cashAmount"
                                    name="amount_paid"
                                    min="{{ $invoice->total }}"
                                    step="1"
                                    value="{{ old('amount_paid', $invoice->total) }}"
                                    class="w-full border-slate-300 rounded-xl pl-12 py-3.5
                                    focus:ring-teal-500 focus:border-teal-500"
                                    required>
                            </div>


                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">

                                <div class="bg-slate-50 rounded-xl p-4">
                                    <p class="text-xs text-slate-500">Total Tagihan</p>
                                    <p class="font-extrabold text-slate-800 mt-1">
                                        Rp{{ number_format((float) $invoice->total, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="bg-green-50 rounded-xl p-4">
                                    <p class="text-xs text-green-700">Kembalian</p>
                                    <p id="changeDisplay" class="font-extrabold text-green-700 mt-1">
                                        Rp0
                                    </p>
                                </div>

                            </div>


                            <p id="cashWarning" class="hidden text-sm text-red-600 mt-3">
                                Uang yang diterima kurang dari total tagihan.
                            </p>


                            <div class="flex flex-wrap gap-2 mt-5">

                                <button type="button"
                                    data-cash="{{ (int) $invoice->total }}"
                                    class="cashQuick border border-slate-300 rounded-lg px-4 py-2 text-xs font-semibold hover:bg-teal-50">
                                    Uang pas
                                </button>

                                @foreach([50000, 100000, 200000, 500000] as $nominal)
                                    <button type="button"
                                        data-cash="{{ (int) $invoice->total + $nominal }}"
                                        class="cashQuick border border-slate-300 rounded-lg px-4 py-2 text-xs font-semibold hover:bg-teal-50">
                                        +Rp{{ number_format($nominal, 0, ',', '.') }}
                                    </button>
                                @endforeach

                            </div>

                        </div>


                        {{-- KARTU --}}
                        <div id="cardSection"
                            class="hidden border border-slate-200 rounded-2xl p-5 sm:p-6 mb-5">

                            <h4 class="font-extrabold text-slate-800 mb-4">
                                Pembayaran Kartu
                            </h4>

                            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-5">
                                <p class="text-sm text-blue-800 font-bold">
                                    Instruksi pembayaran EDC
                                </p>

                                <ol class="list-decimal pl-5 mt-2 text-sm text-blue-900 space-y-1">
                                    <li>Pastikan mesin EDC siap digunakan.</li>
                                    <li>Masukkan nominal sesuai total tagihan.</li>
                                    <li>Pasien melakukan pembayaran dengan kartu.</li>
                                    <li>Pastikan transaksi EDC menunjukkan berhasil.</li>
                                    <li>Konfirmasi pembayaran di SIMRS setelah transaksi berhasil.</li>
                                </ol>
                            </div>


                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Nominal Pembayaran Kartu
                            </label>

                            <input type="number"
                                id="cardAmount"
                                name="amount_paid"
                                value="{{ (float) $invoice->total }}"
                                readonly
                                class="w-full border-slate-300 bg-slate-100 rounded-xl py-3.5">


                            <label class="flex gap-3 items-start mt-5 text-sm text-slate-700">
                                <input type="checkbox" id="edcConfirmed"
                                    class="mt-1 rounded text-teal-600">

                                <span>
                                    Saya sudah memastikan transaksi pada mesin EDC berhasil.
                                </span>
                            </label>

                            <p class="text-xs text-slate-500 mt-3">
                                Catatan: konfirmasi ini merupakan pencatatan manual kasir, bukan integrasi langsung dengan mesin EDC.
                            </p>

                        </div>


                        {{-- QRIS --}}
                        <div id="qrisSection"
                            class="hidden border border-slate-200 rounded-2xl p-5 sm:p-6 mb-5">

                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center text-2xl">
                                    ▦
                                </div>

                                <div>
                                    <h4 class="font-extrabold text-slate-800">
                                        Pembayaran QRIS
                                    </h4>

                                    <p class="text-xs text-slate-500">
                                        QRIS dinamis melalui Midtrans Sandbox
                                    </p>
                                </div>
                            </div>


                            @if($invoice->gateway_status === 'pending' && $invoice->qris_url)

                                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-5 text-center">
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-extrabold">
                                        MENUNGGU PEMBAYARAN
                                    </span>

                                    <p class="text-sm text-amber-800 mt-2">
                                        Silakan scan QRIS menggunakan aplikasi pembayaran pasien.
                                    </p>
                                </div>


                                <div class="text-center">

                                    <div class="inline-block bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
                                        <img
                                            src="{{ $invoice->qris_url }}"
                                            alt="QRIS Invoice {{ $invoice->invoice_number }}"
                                            class="w-64 h-64 object-contain mx-auto">
                                    </div>

                                    <p class="text-sm text-slate-500 mt-5">
                                        Nominal pembayaran
                                    </p>

                                    <p class="text-3xl font-extrabold text-teal-700 mt-1">
                                        Rp{{ number_format((float) $invoice->total, 0, ',', '.') }}
                                    </p>

                                    <p class="text-xs text-slate-500 mt-3">
                                        Nomor transaksi: {{ $invoice->gateway_order_id }}
                                    </p>


                                    @if($invoice->qris_string)
                                        <button type="button"
                                            onclick="navigator.clipboard.writeText(@js($invoice->qris_string)).then(() => alert('Kode QRIS berhasil disalin.'))"
                                            class="mt-4 px-4 py-2.5 border border-teal-600 text-teal-700 rounded-xl text-sm font-bold hover:bg-teal-50">
                                            Salin Kode QRIS
                                        </button>
                                    @endif

                                    <p class="text-xs text-slate-500 mt-5">
                                        Setelah pasien membayar, status invoice akan diperbarui melalui notifikasi Midtrans.
                                        Muat ulang halaman untuk melihat status terbaru.
                                    </p>

                                </div>

                            @else

                                <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
                                    <p class="font-bold text-blue-800">
                                        QRIS siap dibuat
                                    </p>

                                    <p class="text-sm text-blue-700 mt-2">
                                        Tekan tombol Buat QRIS untuk menghasilkan kode QR unik sesuai total invoice ini.
                                    </p>
                                </div>

                            @endif

                        </div>


                        {{-- TOMBOL --}}
                        <div class="flex flex-col-reverse sm:flex-row gap-3 pt-3">

                            <a href="{{ route('kasir.dashboard') }}"
                                class="sm:w-1/3 px-5 py-3.5 border border-slate-300 rounded-xl
                                text-center text-slate-700 font-bold hover:bg-slate-50 transition">
                                Kembali
                            </a>

                            <button type="submit" id="paymentButton"
                                class="sm:flex-1 px-5 py-3.5 rounded-xl bg-teal-700
                                hover:bg-teal-800 text-white font-extrabold transition
                                disabled:opacity-50 disabled:cursor-not-allowed">
                                Konfirmasi Pembayaran Tunai
                            </button>

                        </div>

                    </form>

                </div>

            </section>


        @elseif($invoice->status === 'lunas')

            <section class="bg-white rounded-2xl border border-green-200 main-card p-6 sm:p-8 mb-8">

                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-green-100 text-green-700 flex items-center justify-center text-3xl">
                        ✓
                    </div>

                    <div>
                        <h3 class="text-xl font-extrabold text-green-800">
                            Pembayaran Berhasil
                        </h3>

                        <p class="text-sm text-green-700 mt-1">
                            Invoice ini telah tercatat lunas.
                        </p>
                    </div>
                </div>


                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-7 pt-6 border-t border-green-100">

                    <div>
                        <p class="text-xs text-slate-500">Metode Pembayaran</p>
                        <p class="font-extrabold text-slate-800 mt-1">
                            {{ strtoupper(str_replace('_', ' ', $invoice->payment_method ?? '-')) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Uang Diterima</p>
                        <p class="font-extrabold text-slate-800 mt-1">
                            Rp{{ number_format((float) $invoice->amount_paid, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Kembalian</p>
                        <p class="font-extrabold text-slate-800 mt-1">
                            Rp{{ number_format((float) $invoice->change_amount, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Tanggal Pembayaran</p>
                        <p class="font-extrabold text-slate-800 mt-1">
                            {{ $invoice->paid_at?->format('d/m/Y H:i') ?? '-' }}
                        </p>
                    </div>

                </div>

            </section>


        @else

            <section class="bg-white rounded-2xl border border-red-200 main-card p-6 sm:p-8 mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center text-3xl">
                        !
                    </div>

                    <div>
                        <h3 class="text-xl font-extrabold text-red-800">
                            Invoice Dibatalkan
                        </h3>

                        <p class="text-sm text-red-700 mt-1">
                            Invoice ini tidak dapat diproses untuk pembayaran.
                        </p>
                    </div>
                </div>
            </section>

        @endif


        {{-- FOOTER --}}
        <footer class="text-center text-xs text-slate-400 py-5">
            <p class="font-bold tracking-widest">SIMRS · UNIT KASIR</p>
            <p class="mt-1">Sistem Informasi Manajemen Rumah Sakit</p>
        </footer>

    </main>


    {{-- JAVASCRIPT PEMBAYARAN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('paymentForm');

            // Halaman invoice lunas/dibatalkan tidak memiliki form pembayaran.
            if (!form) {
                return;
            }

            const radios = document.querySelectorAll('input[name="payment_method"]');

            const cashSection = document.getElementById('cashSection');
            const cardSection = document.getElementById('cardSection');
            const qrisSection = document.getElementById('qrisSection');

            const cashAmount = document.getElementById('cashAmount');
            const cardAmount = document.getElementById('cardAmount');

            const changeDisplay = document.getElementById('changeDisplay');
            const cashWarning = document.getElementById('cashWarning');

            const edcConfirmed = document.getElementById('edcConfirmed');
            const paymentButton = document.getElementById('paymentButton');

            const total = {{ (float) $invoice->total }};

            const qrisPending = {{ $invoice->gateway_status === 'pending' && !empty($invoice->qris_url) ? 'true' : 'false' }};


            function selectedMethod() {
                const selected = document.querySelector('input[name="payment_method"]:checked');
                return selected ? selected.value : 'tunai';
            }


            function updateChange() {
                const amount = Number(cashAmount.value || 0);
                const change = Math.max(0, amount - total);
                const isEnough = amount >= total;

                changeDisplay.textContent = 'Rp' +
                    new Intl.NumberFormat('id-ID').format(change);

                cashWarning.classList.toggle('hidden', isEnough);

                if (selectedMethod() === 'tunai') {
                    paymentButton.disabled = !isEnough;
                }
            }


            function updatePayment() {
                const method = selectedMethod();

                const isCash = method === 'tunai';
                const isCard = ['debit', 'kartu_kredit'].includes(method);
                const isQris = method === 'qris';

                cashSection.classList.toggle('hidden', !isCash);
                cardSection.classList.toggle('hidden', !isCard);
                qrisSection.classList.toggle('hidden', !isQris);

                cashAmount.disabled = !isCash;
                cashAmount.required = isCash;

                cardAmount.disabled = !isCard;
                cardAmount.required = isCard;

                if (isQris) {
                    form.action = @js(route('kasir.invoices.qris', $invoice));
                } else {
                    form.action = @js(route('kasir.invoices.payment', $invoice));
                }

                if (isQris && qrisPending) {
                    paymentButton.disabled = true;
                    paymentButton.textContent = 'Menunggu Pembayaran QRIS';
                } else if (isQris) {
                    paymentButton.disabled = false;
                    paymentButton.textContent = 'Buat QRIS Dinamis';
                } else if (isCash) {
                    paymentButton.textContent = 'Konfirmasi Pembayaran Tunai';
                } else {
                    paymentButton.textContent = 'Konfirmasi Pembayaran Kartu';
                }

                updateChange();

                if (isCard) {
                    paymentButton.disabled = !edcConfirmed.checked;
                }
            }


            radios.forEach(function (radio) {
                radio.addEventListener('change', updatePayment);
            });


            cashAmount.addEventListener('input', updateChange);


            document.querySelectorAll('.cashQuick').forEach(function (button) {
                button.addEventListener('click', function () {
                    cashAmount.value = this.dataset.cash;
                    updateChange();
                });
            });


            edcConfirmed.addEventListener('change', function () {
                if (['debit', 'kartu_kredit'].includes(selectedMethod())) {
                    paymentButton.disabled = !this.checked;
                }
            });


            form.addEventListener('submit', function (event) {
                const method = selectedMethod();

                if (method === 'qris') {
                    if (qrisPending) {
                        event.preventDefault();
                    }
                    return;
                }

                if (method === 'debit' || method === 'kartu_kredit') {
                    if (!edcConfirmed.checked) {
                        event.preventDefault();
                        alert('Pastikan transaksi EDC berhasil terlebih dahulu.');
                        return;
                    }
                }

                if (!confirm('Apakah transaksi pembayaran sudah berhasil dan data sudah benar?')) {
                    event.preventDefault();
                }
            });


            updatePayment();

        });
    </script>

</body>
</html>