<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perawat Rawat Inap | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f8fa;
        }
        .teal-gradient {
            background: linear-gradient(135deg, #0f766e, #0d9488);
        }
    </style>
</head>
<body class="min-h-screen">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-64 bg-white border-r border-gray-200 flex-col">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl teal-gradient flex items-center justify-center text-white font-bold text-xl">
                    S
                </div>
                <div>
                    <h1 class="font-extrabold text-gray-800 text-lg">SIMRS</h1>
                    <p class="text-xs text-gray-400">Sistem Informasi Rumah Sakit</p>
                </div>
            </div>
        </div>

        <nav class="p-4 flex-1">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider px-3 mb-3">
                Menu Utama
            </p>

            <a href="{{ route('perawat_rawat_inap.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-teal-50 text-teal-700 font-semibold">
                <span>▦</span>
                Dashboard
            </a>

            <div class="mt-2 flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500">
                <span>▤</span>
                Daftar Pasien Rawat Inap
            </div>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-sm font-semibold text-gray-700">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Perawat Rawat Inap</p>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                    Keluar dari Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white border-b border-gray-200 px-5 lg:px-8 py-5">
            <div class="flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Dashboard Perawat Rawat Inap
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Monitoring pasien dan pelayanan keperawatan rawat inap
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-sm font-semibold text-gray-700">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ now()->format('H:i') }} WIB
                    </p>
                </div>
            </div>
        </header>

        <div class="p-5 lg:p-8">

            <!-- WELCOME -->
            <div class="teal-gradient rounded-2xl p-6 lg:p-8 text-white mb-7">
                <p class="text-teal-100 text-sm">Selamat bertugas,</p>
                <h1 class="text-2xl lg:text-3xl font-bold mt-1">
                    {{ auth()->user()->name }}
                </h1>
                <p class="text-teal-100 text-sm mt-3 max-w-2xl">
                    Pantau kondisi pasien, lakukan asesmen keperawatan,
                    dan dokumentasikan perkembangan pasien selama menjalani
                    perawatan di rumah sakit.
                </p>
            </div>

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">

                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Pasien Sedang Dirawat</p>
                            <h3 class="text-3xl font-extrabold text-gray-800 mt-2">
                                {{ $totalPatients }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center text-2xl">
                            ♙
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Belum Asesmen Awal</p>
                            <h3 class="text-3xl font-extrabold text-orange-600 mt-2">
                                {{ $patientsWithoutAssessment }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-2xl">
                            !
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Sudah Asesmen Awal</p>
                            <h3 class="text-3xl font-extrabold text-green-600 mt-2">
                                {{ $patientsWithAssessment }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-2xl">
                            ✓
                        </div>
                    </div>
                </div>

            </div>

            <!-- PATIENT TABLE -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="p-5 lg:p-6 border-b border-gray-100">
                    <div class="flex flex-wrap justify-between items-center gap-3">
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">
                                Daftar Pasien Rawat Inap
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Pasien yang saat ini sedang menjalani perawatan
                            </p>
                        </div>

                        <span class="px-3 py-2 rounded-lg bg-teal-50 text-teal-700 text-xs font-semibold">
                            {{ $admissions->total() }} Pasien
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">No.</th>
                                <th class="px-5 py-4 font-semibold">Pasien</th>
                                <th class="px-5 py-4 font-semibold">Nomor Rawat Inap</th>
                                <th class="px-5 py-4 font-semibold">Kamar / Bed</th>
                                <th class="px-5 py-4 font-semibold">Dokter</th>
                                <th class="px-5 py-4 font-semibold">Asesmen</th>
                                <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($admissions as $index => $admission)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-5 py-4 text-gray-500">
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

                                    <td class="px-5 py-4">
                                        <span class="font-semibold text-gray-700">
                                            {{ $admission->admission_number }}
                                        </span>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $admission->admitted_at?->format('d/m/Y H:i') ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-gray-700">
                                            {{ $admission->room->room_name ?? $admission->room->room_number ?? '-' }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            Bed {{ $admission->bed->bed_number ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $admission->attendingDoctor->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @if($admission->nursingAssessment)
                                            <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                                Sudah diasesmen
                                            </span>
                                        @else
                                            <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-700">
                                                Belum diasesmen
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <a href="{{ route('perawat_rawat_inap.patients.show', $admission->id) }}"
                                        class="inline-flex items-center px-3 py-2 rounded-lg bg-teal-50 text-teal-700 font-semibold text-xs hover:bg-teal-100">
                                            Detail Pasien →
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <div class="text-4xl mb-3">▤</div>
                                        <p class="font-semibold text-gray-700">
                                            Belum ada pasien rawat inap
                                        </p>
                                        <p class="text-sm text-gray-400 mt-1">
                                            Pasien yang sudah diterima dan sedang dirawat akan muncul di sini.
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
