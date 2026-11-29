<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter Rawat Inap | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f8fa; }
        .teal-gradient { background: linear-gradient(135deg,#0f766e,#0d9488); }
    </style>
</head>
<body>

<div class="min-h-screen flex">

    <aside class="w-60 bg-white border-r border-gray-200 hidden md:flex flex-col">
        <div class="p-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-700 text-white flex items-center justify-center font-bold">
                    S
                </div>
                <div>
                    <h2 class="font-bold text-gray-800">SIMRS</h2>
                    <p class="text-xs text-gray-400">Sistem Informasi Rumah Sakit</p>
                </div>
            </div>
        </div>

        <div class="p-4 flex-1">
            <p class="text-xs text-gray-400 font-semibold mb-3">MENU UTAMA</p>

            <a href="{{ route('dokter_rawat_inap.dashboard') }}"
               class="block px-4 py-3 rounded-xl bg-teal-50 text-teal-700 font-semibold text-sm mb-2">
                ▦ Dashboard Rawat Inap
            </a>

            <a href="#daftar-pasien"
                class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-teal-50 hover:text-teal-700 text-sm">
                ▤ Daftar Pasien Rawat Inap
            </a>
        </div>

        <div class="p-4 border-t border-gray-100">
            <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-400">Dokter Rawat Inap</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button class="text-sm text-red-600 hover:text-red-700">
                    Keluar dari Sistem
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-gray-200 px-6 py-5 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-800">
                    Dashboard Dokter Rawat Inap
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Monitoring pasien dan pelayanan medis rawat inap
                </p>
            </div>

            <div class="text-right text-sm text-gray-600">
                {{ now()->translatedFormat('l, d F Y') }}
                <p class="text-xs text-gray-400">{{ now()->format('H:i') }} WIB</p>
            </div>
        </header>

        <div class="p-5 lg:p-8">

            <div class="teal-gradient rounded-2xl p-7 text-white mb-7">
                <p class="text-sm text-teal-100">Selamat bertugas,</p>
                <h2 class="text-2xl font-bold mt-1">
                    {{ auth()->user()->name }}
                </h2>
                <p class="text-sm text-teal-50 mt-2 max-w-2xl">
                    Pantau kondisi pasien, lakukan visite, evaluasi medis,
                    dan berikan instruksi perawatan selama pasien menjalani
                    rawat inap.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Pasien Sedang Dirawat</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalPatients }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Sudah Visite Hari Ini</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">
                        {{ $visitedToday }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Belum Visite Hari Ini</p>
                    <p class="text-3xl font-bold text-orange-600 mt-2">
                        {{ $pendingVisits }}
                    </p>
                </div>

            </div>

            <div id="daftar-pasien"
                class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-gray-800">
                            Daftar Pasien Rawat Inap
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Pasien yang menjadi tanggung jawab Anda
                        </p>
                    </div>

                    <span class="px-3 py-2 rounded-lg bg-teal-50 text-teal-700 text-xs font-semibold">
                        {{ $admissions->total() }} Pasien
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="text-left px-5 py-4">No.</th>
                                <th class="text-left px-5 py-4">Pasien</th>
                                <th class="text-left px-5 py-4">Nomor Rawat Inap</th>
                                <th class="text-left px-5 py-4">Kamar / Bed</th>
                                <th class="text-left px-5 py-4">Asesmen Perawat</th>
                                <th class="text-left px-5 py-4">Riwayat Visite</th>
                                <th class="text-center px-5 py-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($admissions as $index => $admission)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        {{ $admissions->firstItem() + $index }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-gray-800">
                                            {{ $admission->patient->name ?? '-' }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $admission->patient->nik ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-gray-700">
                                        {{ $admission->admission_number }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-medium">
                                            {{ $admission->room->room_name ?? $admission->room->room_number ?? '-' }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            Bed {{ $admission->bed->bed_number ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if($admission->nursingAssessment)
                                            <span class="text-green-700 bg-green-50 px-3 py-1 rounded-full text-xs font-semibold">
                                                Sudah
                                            </span>
                                        @else
                                            <span class="text-orange-700 bg-orange-50 px-3 py-1 rounded-full text-xs font-semibold">
                                                Belum
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $admission->doctor_visits_count }} kali
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <a href="{{ route('dokter_rawat_inap.patients.show', $admission->id) }}"
                                           class="inline-flex px-3 py-2 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700">
                                            Detail Pasien
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <p class="font-semibold text-gray-600">
                                            Belum ada pasien rawat inap
                                        </p>
                                        <p class="text-sm text-gray-400 mt-1">
                                            Pasien yang ditugaskan kepada Anda akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-gray-100">
                    {{ $admissions->links() }}
                </div>

            </div>

            <footer class="text-center text-xs text-gray-400 mt-8">
                SIMRS - Sistem Informasi Manajemen Rumah Sakit
            </footer>

        </div>
    </main>
</div>

</body>
</html>
