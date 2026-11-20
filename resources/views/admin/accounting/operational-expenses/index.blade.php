<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biaya Operasional - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

@php
    $rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');

    $categories = [
        'listrik_air' => 'Listrik dan Air',
        'internet_telepon' => 'Internet dan Telepon',
        'pemeliharaan' => 'Pemeliharaan',
        'peralatan' => 'Peralatan',
        'kebersihan_keamanan' => 'Kebersihan dan Keamanan',
        'transportasi' => 'Transportasi',
        'administrasi' => 'Administrasi',
        'lainnya' => 'Lainnya',
    ];
@endphp

<div class="min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-5 py-5 flex flex-wrap justify-between items-center gap-4">
            <div>
                <a href="{{ route('admin.accounting.dashboard') }}"
                   class="text-sm text-teal-700 hover:underline">
                    ← Kembali ke Accounting
                </a>
                <h1 class="text-2xl font-bold mt-2">Biaya Operasional</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola seluruh pengeluaran operasional rumah sakit.
                </p>
            </div>

            <a href="{{ route('admin.accounting.operational-expenses.create') }}"
               class="px-5 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold">
                + Catat Pengeluaran
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-5 md:p-8">

        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Pengeluaran Bulan Ini</p>
                <h2 class="text-2xl font-bold text-rose-600 mt-2">
                    {{ $rupiah($totalThisMonth) }}
                </h2>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Total Pengeluaran Sepanjang Waktu</p>
                <h2 class="text-2xl font-bold text-slate-800 mt-2">
                    {{ $rupiah($totalAllTime) }}
                </h2>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-5 border-b border-slate-100">
                <h2 class="font-semibold">Riwayat Pengeluaran</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Daftar seluruh biaya operasional yang sudah dicatat.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="text-left px-5 py-4">Nomor Transaksi</th>
                            <th class="text-left px-5 py-4">Tanggal</th>
                            <th class="text-left px-5 py-4">Kategori</th>
                            <th class="text-left px-5 py-4">Keterangan</th>
                            <th class="text-left px-5 py-4">Metode</th>
                            <th class="text-right px-5 py-4">Jumlah</th>
                            <th class="text-center px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse($expenses as $expense)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold whitespace-nowrap">
                                    {{ $expense->expense_number }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    {{ $expense->expense_date?->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    {{ $categories[$expense->category] ?? $expense->category }}
                                </td>

                                <td class="px-5 py-4 min-w-48">
                                    <p class="font-medium">{{ $expense->description }}</p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        {{ $expense->recorder->name ?? 'Admin' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    {{ ucfirst(str_replace('_', ' ', $expense->payment_method)) }}
                                </td>

                                <td class="px-5 py-4 text-right font-semibold text-rose-600 whitespace-nowrap">
                                    {{ $rupiah($expense->amount) }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.accounting.operational-expenses.edit', $expense) }}"
                                           class="px-3 py-2 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 text-xs font-semibold">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.accounting.operational-expenses.destroy', $expense) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus catatan pengeluaran ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                    Belum ada biaya operasional yang dicatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-5 border-t border-slate-100">
                {{ $expenses->links() }}
            </div>
        </div>
    </main>
</div>
</body>
</html>
