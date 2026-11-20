<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - SIMRS Administrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-teal-700 text-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">SIMRS</h1>
                <p class="text-teal-100 text-sm mt-1">Data Pasien - Petugas Administrasi</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-teal-100">Administrasi</p>
                </div>
                <a href="{{ route('administrasi.dashboard') }}" class="bg-teal-600 hover:bg-teal-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">

        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
            <div class="flex gap-3">
                <a href="{{ route('administrasi.dashboard') }}" class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    ← Kembali ke Dashboard
                </a>
            </div>
            <a href="{{ route('administrasi.registrations.create') }}" class="inline-flex items-center bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition shadow">
                + Pendaftaran Pasien Baru
            </a>
        </div>

        {{-- KARTU DATA PASIEN --}}
        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Direktori Pasien Terdaftar</h2>
                    <p class="text-sm text-gray-500 mt-1">Daftar seluruh pasien yang terdata pada SIMRS</p>
                </div>

                {{-- FORM PENCARIAN --}}
                <form method="GET" action="{{ route('administrasi.patients.index') }}" class="flex gap-2 w-full md:w-80">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIK, atau no HP..." class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:border-teal-500">
                    <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('administrasi.patients.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-lg text-sm transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 uppercase text-xs text-gray-500 border-b">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">NIK</th>
                            <th class="px-4 py-3">Nama Pasien</th>
                            <th class="px-4 py-3">L/P</th>
                            <th class="px-4 py-3">Tgl Lahir / Usia</th>
                            <th class="px-4 py-3">No. HP</th>
                            <th class="px-4 py-3 text-center">Total Kunjungan</th>
                            <th class="px-4 py-3 text-center">Status Terakhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($patients as $patient)
                            @php
                                $lastVisit = $patient->visits->first();
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-500">{{ $loop->iteration + ($patients->currentPage() - 1) * $patients->perPage() }}</td>
                                <td class="px-4 py-3 font-mono font-semibold text-teal-700">{{ $patient->nik }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-bold text-gray-800">{{ $patient->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $patient->blood_type ? 'Gol. Darah: ' . $patient->blood_type : '' }}</p>
                                </td>
                                <td class="px-4 py-3">{{ $patient->gender === 'Laki-laki' ? 'L' : 'P' }}</td>
                                <td class="px-4 py-3">
                                    {{ $patient->birth_date?->format('d/m/Y') ?? '-' }}
                                    @if($patient->birth_date)
                                        <span class="text-xs text-gray-400 block">({{ $patient->birth_date->age }} thn)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $patient->phone ?? '-' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="bg-gray-100 text-gray-700 font-bold px-2.5 py-1 rounded-full text-xs">
                                        {{ $patient->visits->count() }}x
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($lastVisit)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                            {{ $lastVisit->status === 'selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ ucfirst($lastVisit->status) }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-10 text-gray-400">
                                    Tidak ada data pasien yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $patients->links() }}
            </div>
        </div>

    </main>

</body>
</html>