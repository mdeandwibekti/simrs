
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Rumah Sakit | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f4f7fb; color: #172b4d; }
        .sidebar {
            background: #102d35;
            min-height: 100vh;
        }
        .nav-link {
            display:flex; align-items:center; gap:12px;
            padding:12px 15px; border-radius:12px;
            color:#c2d4d8; font-size:13px; font-weight:600;
            transition:.2s;
        }
        .nav-link:hover, .nav-active {
            background:#1d4850; color:white;
        }
        .stat-card {
            background:white; border:1px solid #e8eef2;
            border-radius:17px; padding:21px;
            transition:.25s; position:relative; overflow:hidden;
        }
        .stat-card:hover {
            transform:translateY(-4px);
            box-shadow:0 14px 30px rgba(20,50,60,.09);
        }
        .stat-icon {
            width:45px;height:45px;border-radius:13px;
            display:flex;align-items:center;justify-content:center;
            font-size:21px;
        }
        .panel {
            background:white;border:1px solid #e8eef2;
            border-radius:18px;
        }
        .status-card {
            border:1px solid #edf1f4;
            border-radius:14px;padding:17px;background:#fff;
        }
        .table-row:hover { background:#f8fbfc; }
        .sidebar-brand { border-bottom:1px solid rgba(255,255,255,.1); }
        @media(max-width:1023px) {
            .sidebar { min-height:auto; }
        }
    </style>
</head>

<body>
<div class="min-h-screen lg:flex">

    <!-- SIDEBAR -->
    <aside class="sidebar w-full lg:w-[255px] lg:fixed lg:inset-y-0 flex flex-col z-20">
        <div class="sidebar-brand px-6 py-6">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-teal-500 flex items-center justify-center text-2xl">🏥</div>
                <div>
                    <h1 class="text-white font-extrabold text-xl tracking-wide">SIMRS</h1>
                    <p class="text-teal-200 text-[10px] tracking-wider">HOSPITAL MANAGEMENT</p>
                </div>
            </div>
        </div>

        <div class="px-5 pt-7 pb-2">
            <p class="text-[10px] uppercase tracking-[.18em] text-teal-300 font-bold">Menu Utama</p>
        </div>

        <nav class="px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <span>▦</span> Dashboard Admin
            </a>
            <a href="{{ route('admin.monitoring.dashboard') }}" class="nav-link nav-active">
                <span>◉</span> Monitoring Rumah Sakit
            </a>
            <a href="{{ route('admin.monitoring.doctors') }}" class="nav-link">
                <span>♙</span> Data Dokter
            </a>
            <a href="{{ route('admin.monitoring.nurses') }}" class="nav-link">
                <span>♧</span> Data Perawat
            </a>
            <a href="{{ route('admin.monitoring.administrations') }}" class="nav-link">
                <span>▤</span> Data Administrasi
            </a>
            <a href="{{ route('admin.monitoring.pharmacies') }}" class="nav-link">
                <span>✚</span> Data Farmasi
            </a>
            <a href="{{ route('admin.monitoring.patients') }}" class="nav-link">
                <span>♧</span> Data Pasien
            </a>
            <a href="{{ route('admin.monitoring.visits') }}" class="nav-link">
                <span>▣</span> Data Kunjungan
            </a>
            <a href="{{ route('admin.monitoring.doctor-schedules.index') }}" class="nav-link">
                <span>◷</span> Manajemen Jadwal Dokter
            </a>
        </nav>

        <div class="mt-auto p-5">
            <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                <p class="text-xs font-bold text-white">Sistem Informasi Rumah Sakit</p>
                <p class="text-[11px] text-teal-200 mt-2 leading-relaxed">
                    Pusat pemantauan aktivitas pelayanan seluruh unit SIMRS.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="nav-link w-full text-red-200 hover:bg-red-500/15">
                    <span>↪</span> Keluar dari Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0 lg:ml-[255px]">

        <!-- TOPBAR -->
        <header class="bg-white border-b border-gray-200 px-5 md:px-9 py-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-gray-400">SIMRS / Administrator / Monitoring</p>
                    <h2 class="text-lg font-bold text-slate-800 mt-1">Monitoring Rumah Sakit</h2>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-teal-600">Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-extrabold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <div class="p-5 md:p-9 max-w-[1600px] mx-auto">

            <!-- HERO -->
            <section class="rounded-2xl overflow-hidden mb-8 relative"
                style="background:linear-gradient(115deg,#123e47,#087e80,#12a69a)">
                <div class="absolute right-0 top-0 opacity-10 text-[190px] leading-none -mr-5 -mt-12">✚</div>
                <div class="relative p-7 md:p-9">
                    <div class="inline-flex items-center gap-2 bg-white/15 text-white rounded-full px-3 py-1.5 text-[10px] font-bold tracking-wider">
                        <span class="w-2 h-2 bg-green-300 rounded-full"></span>
                        SISTEM MONITORING AKTIF
                    </div>
                    <h1 class="text-white text-2xl md:text-3xl font-extrabold mt-5">
                        Selamat Datang, Administrator
                    </h1>
                    <p class="text-teal-50 text-sm mt-3 max-w-2xl leading-relaxed">
                        Pantau kondisi operasional rumah sakit, aktivitas tenaga medis,
                        kunjungan pasien, serta perkembangan pelayanan antarunit dalam satu dashboard.
                    </p>
                    <div class="flex flex-wrap gap-3 mt-6">
                        <a href="{{ route('admin.monitoring.visits') }}"
                           class="px-5 py-3 bg-white text-teal-800 rounded-xl text-xs font-bold hover:bg-teal-50 transition">
                            Lihat Kunjungan Pasien →
                        </a>
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-5 py-3 bg-white/10 border border-white/30 text-white rounded-xl text-xs font-bold hover:bg-white/20 transition">
                            Dashboard Admin
                        </a>
                    </div>
                </div>
            </section>

            <!-- SECTION HEADER -->
            <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
                <div>
                    <p class="text-[10px] tracking-[.18em] font-extrabold text-teal-700">RINGKASAN OPERASIONAL</p>
                    <h2 class="text-xl font-extrabold text-slate-800 mt-1">Statistik Rumah Sakit</h2>
                    <p class="text-xs text-slate-500 mt-1">Ringkasan data berdasarkan database SIMRS.</p>
                </div>
                <div class="text-xs text-slate-500 bg-white border rounded-xl px-4 py-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                    Data sistem
                </div>
            </div>

            <!-- USER STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">

                <a href="{{ route('admin.monitoring.doctors') }}" class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Total Dokter</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-3">{{ $totalDoctors }}</p>
                            <p class="text-[11px] text-blue-600 font-semibold mt-3">Lihat data dokter →</p>
                        </div>
                        <div class="stat-icon bg-blue-50 text-blue-600">👨‍⚕️</div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-blue-500"></div>
                </a>

                <a href="{{ route('admin.monitoring.nurses') }}" class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Total Perawat</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-3">{{ $totalNurses }}</p>
                            <p class="text-[11px] text-emerald-600 font-semibold mt-3">Lihat data perawat →</p>
                        </div>
                        <div class="stat-icon bg-emerald-50 text-emerald-600">👩‍⚕️</div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-emerald-500"></div>
                </a>

                <a href="{{ route('admin.monitoring.administrations') }}" class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Administrasi</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-3">{{ $totalAdministrations }}</p>
                            <p class="text-[11px] text-violet-600 font-semibold mt-3">Lihat petugas →</p>
                        </div>
                        <div class="stat-icon bg-violet-50 text-violet-600">🧑‍💼</div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-violet-500"></div>
                </a>

                <a href="{{ route('admin.monitoring.pharmacies') }}" class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Petugas Farmasi</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-3">{{ $totalPharmacies }}</p>
                            <p class="text-[11px] text-orange-600 font-semibold mt-3">Lihat petugas →</p>
                        </div>
                        <div class="stat-icon bg-orange-50 text-orange-600">💊</div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-orange-500"></div>
                </a>

            </div>

            <!-- PATIENT STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">

                <a href="{{ route('admin.monitoring.patients') }}" class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Total Pasien</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-3">{{ $totalPatients }}</p>
                            <p class="text-[11px] text-indigo-600 font-semibold mt-3">Lihat pasien →</p>
                        </div>
                        <div class="stat-icon bg-indigo-50 text-indigo-600">👤</div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-indigo-500"></div>
                </a>

                <a href="{{ route('admin.monitoring.visits') }}" class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Total Kunjungan</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-3">{{ $totalVisits }}</p>
                            <p class="text-[11px] text-green-600 font-semibold mt-3">Lihat kunjungan →</p>
                        </div>
                        <div class="stat-icon bg-green-50 text-green-600">🏥</div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-green-500"></div>
                </a>

                <div class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Pemeriksaan Perawat</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-3">{{ $totalNursingAssessments }}</p>
                            <p class="text-[11px] text-blue-600 mt-3">Total pemeriksaan awal</p>
                        </div>
                        <div class="stat-icon bg-sky-50 text-sky-600">🩺</div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-sky-500"></div>
                </div>

                <div class="stat-card">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Pemeriksaan Dokter</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-3">{{ $totalExaminations }}</p>
                            <p class="text-[11px] text-teal-600 mt-3">Total pemeriksaan dokter</p>
                        </div>
                        <div class="stat-icon bg-teal-50 text-teal-600">📋</div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-teal-500"></div>
                </div>

            </div>

            <!-- SERVICE STATUS -->
            <section class="panel p-5 md:p-7 mb-8">
                <div class="flex flex-wrap justify-between items-end gap-3 mb-6">
                    <div>
                        <p class="text-[10px] tracking-[.18em] font-extrabold text-teal-700">ALUR PELAYANAN</p>
                        <h2 class="text-xl font-extrabold text-slate-800 mt-1">Status Pelayanan Pasien</h2>
                        <p class="text-xs text-slate-500 mt-1">Distribusi kunjungan berdasarkan tahapan pelayanan.</p>
                    </div>
                    <a href="{{ route('admin.monitoring.visits') }}" class="text-xs text-teal-700 font-bold hover:underline">Pantau semua kunjungan →</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3">

                    <div class="status-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-blue-700">Menunggu / Perawat</span>
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                        </div>
                        <p class="text-3xl font-extrabold text-blue-700 mt-4">{{ $waitingNurse }}</p>
                        <p class="text-[10px] text-slate-400 mt-2">Tahap pemeriksaan awal</p>
                    </div>

                    <div class="status-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-violet-700">Menunggu / Dokter</span>
                            <span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span>
                        </div>
                        <p class="text-3xl font-extrabold text-violet-700 mt-4">{{ $waitingDoctor }}</p>
                        <p class="text-[10px] text-slate-400 mt-2">Tahap pemeriksaan dokter</p>
                    </div>

                    <div class="status-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-orange-700">Menunggu Farmasi</span>
                            <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                        </div>
                        <p class="text-3xl font-extrabold text-orange-700 mt-4">{{ $waitingPharmacy }}</p>
                        <p class="text-[10px] text-slate-400 mt-2">Menunggu penyiapan obat</p>
                    </div>

                    <div class="status-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-amber-700">Obat Diproses</span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        </div>
                        <p class="text-3xl font-extrabold text-amber-700 mt-4">{{ $processingMedicine }}</p>
                        <p class="text-[10px] text-slate-400 mt-2">Proses pelayanan farmasi</p>
                    </div>

                    <div class="status-card">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-green-700">Selesai</span>
                            <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                        </div>
                        <p class="text-3xl font-extrabold text-green-700 mt-4">{{ $completedVisits }}</p>
                        <p class="text-[10px] text-slate-400 mt-2">Pelayanan telah selesai</p>
                    </div>

                </div>
            </section>

            <!-- RECENT VISITS -->
            <section class="panel overflow-hidden mb-8">
                <div class="p-5 md:p-7 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <p class="text-[10px] tracking-[.18em] font-extrabold text-teal-700">AKTIVITAS TERKINI</p>
                        <h2 class="text-xl font-extrabold text-slate-800 mt-1">Kunjungan Terbaru</h2>
                        <p class="text-xs text-slate-500 mt-1">Sepuluh aktivitas kunjungan terakhir.</p>
                    </div>
                    <a href="{{ route('admin.monitoring.visits') }}" class="px-4 py-2.5 rounded-xl bg-teal-50 text-teal-700 text-xs font-bold hover:bg-teal-100 transition">
                        Lihat Semua →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[750px]">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Pasien</th>
                                <th class="px-6 py-4">Dokter</th>
                                <th class="px-6 py-4">Poli / Spesialisasi</th>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Status Pelayanan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($recentVisits as $visit)
                                @php
                                    $statusClass = match($visit->status) {
                                        'menunggu' => 'bg-slate-100 text-slate-700',
                                        'diperiksa perawat' => 'bg-blue-50 text-blue-700',
                                        'menunggu dokter' => 'bg-violet-50 text-violet-700',
                                        'diperiksa dokter' => 'bg-indigo-50 text-indigo-700',
                                        'menunggu farmasi' => 'bg-orange-50 text-orange-700',
                                        'obat diproses' => 'bg-amber-50 text-amber-700',
                                        'selesai' => 'bg-green-50 text-green-700',
                                        'batal' => 'bg-red-50 text-red-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <tr class="table-row transition">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800">{{ $visit->patient->name ?? '-' }}</div>
                                        <div class="text-[10px] text-slate-400 mt-1">ID Kunjungan #{{ $visit->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $visit->doctor->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $visit->doctor->specialization ?? '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                        {{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-bold {{ $statusClass }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                            {{ ucfirst($visit->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                        Belum ada data kunjungan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- QUICK ACCESS -->
            <div class="mb-4">
                <p class="text-[10px] tracking-[.18em] font-extrabold text-teal-700">AKSES CEPAT</p>
                <h2 class="text-xl font-extrabold text-slate-800 mt-1">Navigasi Monitoring</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <a href="{{ route('admin.monitoring.doctors') }}" class="panel p-5 hover:shadow-lg transition">
                    <div class="text-2xl mb-3">👨‍⚕️</div>
                    <h3 class="font-bold text-sm text-slate-800">Data Dokter</h3>
                    <p class="text-xs text-slate-500 mt-2">Lihat seluruh dokter dan spesialisasinya.</p>
                </a>
                <a href="{{ route('admin.monitoring.nurses') }}" class="panel p-5 hover:shadow-lg transition">
                    <div class="text-2xl mb-3">👩‍⚕️</div>
                    <h3 class="font-bold text-sm text-slate-800">Data Perawat</h3>
                    <p class="text-xs text-slate-500 mt-2">Lihat seluruh data perawat rumah sakit.</p>
                </a>
                <a href="{{ route('admin.monitoring.patients') }}" class="panel p-5 hover:shadow-lg transition">
                    <div class="text-2xl mb-3">👤</div>
                    <h3 class="font-bold text-sm text-slate-800">Data Pasien</h3>
                    <p class="text-xs text-slate-500 mt-2">Lihat data pasien terdaftar.</p>
                </a>
                <a href="{{ route('admin.monitoring.visits') }}" class="panel p-5 hover:shadow-lg transition">
                    <div class="text-2xl mb-3">🏥</div>
                    <h3 class="font-bold text-sm text-slate-800">Data Kunjungan</h3>
                    <p class="text-xs text-slate-500 mt-2">Pantau seluruh aktivitas kunjungan.</p>
                </a>
                <a href="{{ route('admin.monitoring.doctor-schedules.index') }}"
                    class="panel p-5 hover:shadow-lg transition">
                    <div class="text-2xl mb-3">🗓️</div>
                    <h3 class="font-bold text-sm text-slate-800">Jadwal Dokter</h3>
                    <p class="text-xs text-slate-500 mt-2">
                        Atur tanggal dan jam praktik setiap dokter.
                    </p>
                </a>
            </div>

            <footer class="text-center text-[11px] text-slate-400 py-8 mt-8 border-t border-slate-200">
                SIMRS · Sistem Informasi Manajemen Rumah Sakit
            </footer>

        </div>
    </main>
</div>
</body>
</html>
