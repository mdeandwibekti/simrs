<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kunjungan Pasien - SIMRS Perawat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-teal-700 text-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">SIMRS</h1>
                <p class="text-teal-100 text-sm mt-1">Detail Kunjungan Pasien - Perawat</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-teal-100">Perawat</p>
                </div>
                <a href="{{ route('perawat.dashboard') }}" class="bg-teal-600 hover:bg-teal-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- NAVIGASI KEMBALI --}}
        <div class="mb-6 flex gap-3">
            <a href="{{ route('perawat.visits.index') }}" class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                ← Kembali ke Daftar Kunjungan
            </a>
            <a href="{{ route('perawat.dashboard') }}" class="inline-flex items-center bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                🏠 Dashboard Perawat
            </a>
        </div>

        {{-- STATUS BANNER / PROGRESS BAR --}}
        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Nomor Antrean</span>
                    <p class="text-3xl font-extrabold text-teal-700 mt-1">#{{ $visit->queue_number }}</p>
                </div>
                <div class="text-right">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Status Saat Ini</span>
                    <div class="mt-1">
                        @php
                            $badgeClass = match($visit->status) {
                                'menunggu' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                'diperiksa perawat' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'menunggu dokter' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                                'diperiksa dokter' => 'bg-purple-100 text-purple-800 border-purple-300',
                                'menunggu farmasi' => 'bg-orange-100 text-orange-800 border-orange-300',
                                'obat diproses' => 'bg-cyan-100 text-cyan-800 border-cyan-300',
                                'selesai' => 'bg-green-100 text-green-800 border-green-300',
                                'batal' => 'bg-red-100 text-red-800 border-red-300',
                                default => 'bg-gray-100 text-gray-800 border-gray-300',
                            };
                            $statusLabel = match($visit->status) {
                                'menunggu' => 'Menunggu Pemeriksaan Perawat',
                                'diperiksa perawat' => 'Sedang Diperiksa Perawat',
                                'menunggu dokter' => 'Menunggu Pemeriksaan Dokter',
                                'diperiksa dokter' => 'Sedang Diperiksa Dokter',
                                'menunggu farmasi' => 'Menunggu Penyiapan Obat (Farmasi)',
                                'obat diproses' => 'Obat Sedang Diproses/Diracik',
                                'selesai' => 'Selesai Dilayani',
                                'batal' => 'Dibatalkan',
                                default => ucfirst($visit->status),
                            };
                        @endphp
                        <span class="inline-flex px-4 py-1.5 rounded-full text-sm font-bold border {{ $badgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- TIMELINE ALUR --}}
            <div class="mt-8 pt-6 border-t">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Jalur Pelayanan Pasien</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-center text-xs">
                    <div class="p-3 rounded-lg bg-green-50 border border-green-200 text-green-800">
                        <div class="font-bold">1. Administrasi</div>
                        <div class="text-green-600 mt-0.5">✓ Terdaftar</div>
                    </div>
                    <div class="p-3 rounded-lg {{ in_array($visit->status, ['diperiksa perawat', 'menunggu dokter', 'diperiksa dokter', 'menunggu farmasi', 'obat diproses', 'selesai']) ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-yellow-50 border border-yellow-200 text-yellow-800 font-semibold' }}">
                        <div class="font-bold">2. Perawat</div>
                        <div>{{ $visit->nursingAssessment ? '✓ Asesmen Selesai' : 'Sedang / Belum' }}</div>
                    </div>
                    <div class="p-3 rounded-lg {{ in_array($visit->status, ['diperiksa dokter', 'menunggu farmasi', 'obat diproses', 'selesai']) ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-gray-50 border border-gray-200 text-gray-500' }}">
                        <div class="font-bold">3. Dokter</div>
                        <div>{{ $visit->examination ? '✓ Diperiksa & Diresepkan' : 'Menunggu' }}</div>
                    </div>
                    <div class="p-3 rounded-lg {{ $visit->status === 'selesai' ? 'bg-green-50 border border-green-200 text-green-800 font-bold' : (in_array($visit->status, ['menunggu farmasi', 'obat diproses']) ? 'bg-orange-50 border border-orange-200 text-orange-800 font-semibold' : 'bg-gray-50 border border-gray-200 text-gray-500') }}">
                        <div class="font-bold">4. Farmasi</div>
                        <div>{{ $visit->status === 'selesai' ? '✓ Obat Diserahkan' : (in_array($visit->status, ['menunggu farmasi', 'obat diproses']) ? 'Proses Obat' : 'Menunggu') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- KOLOM KIRI: DATA PASIEN & KUNJUNGAN --}}
            <div class="space-y-6">

                {{-- DATA PASIEN --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">👤 Data Pasien</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-gray-500 text-xs">Nama Pasien</p>
                            <p class="font-bold text-gray-800 text-base">{{ $visit->patient->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">NIK</p>
                            <p class="font-semibold text-gray-800">{{ $visit->patient->nik }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <p class="text-gray-500 text-xs">Tanggal Lahir</p>
                                <p class="font-semibold text-gray-800">{{ $visit->patient->birth_date?->format('d/m/Y') ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">Jenis Kelamin</p>
                                <p class="font-semibold text-gray-800">{{ $visit->patient->gender }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <p class="text-gray-500 text-xs">Golongan Darah</p>
                                <p class="font-semibold text-gray-800">{{ $visit->patient->blood_type ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">No. Telepon</p>
                                <p class="font-semibold text-gray-800">{{ $visit->patient->phone ?? '-' }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Alamat</p>
                            <p class="text-gray-700">{{ $visit->patient->address ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs font-bold text-red-600">Riwayat Alergi</p>
                            <p class="font-semibold text-red-700 bg-red-50 p-2 rounded border border-red-200 mt-1">
                                {{ $visit->patient->allergies ?? 'Tidak ada riwayat alergi yang dicatat' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- DOKTER TUJUAN --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">👨‍⚕️ Dokter Tujuan</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-gray-500 text-xs">Dokter Pemeriksa</p>
                            <p class="font-bold text-gray-800 text-base">{{ $visit->doctor->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Poli / Spesialisasi</p>
                            <span class="inline-block bg-teal-100 text-teal-800 font-semibold px-2.5 py-1 rounded text-xs mt-1">
                                Poli {{ ucfirst(str_replace('-', ' ', $visit->doctor->specialization)) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Tanggal Kunjungan</p>
                            <p class="font-semibold text-gray-800">{{ $visit->visit_date?->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Keluhan Awal Pasien</p>
                            <p class="bg-gray-50 border rounded p-3 text-gray-700 mt-1">{{ $visit->complaint ?? '-' }}</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- KOLOM KANAN: ASESMEN PERAWAT & TINDAKAN DOKTER/FARMASI --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- PEMERIKSAAN AWAL / TANDA VITAL PERAWAT --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex justify-between items-center mb-4 border-b pb-3">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800">🩺 Pemeriksaan Awal / Tanda-Tanda Vital</h2>
                            <p class="text-xs text-gray-500">Hasil pemeriksaan fisik awal oleh perawat</p>
                        </div>

                        @if(in_array($visit->status, ['menunggu', 'diperiksa perawat']))
                            <a href="{{ route('perawat.nursing.create', $visit) }}" class="bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs px-4 py-2 rounded-lg transition">
                                {{ $visit->nursingAssessment ? 'Edit Asesmen' : '+ Mulai Asesmen' }}
                            </a>
                        @endif
                    </div>

                    @if($visit->nursingAssessment)
                        @php $nursing = $visit->nursingAssessment; @endphp
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Tekanan Darah</p>
                                <p class="text-lg font-extrabold text-red-700">{{ $nursing->blood_pressure ?? '-' }}</p>
                                <p class="text-[10px] text-gray-400">mmHg</p>
                            </div>
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Suhu Tubuh</p>
                                <p class="text-lg font-extrabold text-orange-700">{{ $nursing->temperature ?? '-' }}</p>
                                <p class="text-[10px] text-gray-400">°C</p>
                            </div>
                            <div class="bg-pink-50 border border-pink-200 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Denyut Nadi</p>
                                <p class="text-lg font-extrabold text-pink-700">{{ $nursing->pulse ?? '-' }}</p>
                                <p class="text-[10px] text-gray-400">bpm</p>
                            </div>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Laju Respirasi</p>
                                <p class="text-lg font-extrabold text-blue-700">{{ $nursing->respiratory_rate ?? '-' }}</p>
                                <p class="text-[10px] text-gray-400">x/menit</p>
                            </div>
                            <div class="bg-cyan-50 border border-cyan-200 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Saturasi O2</p>
                                <p class="text-lg font-extrabold text-cyan-700">{{ $nursing->oxygen_saturation ?? '-' }}%</p>
                                <p class="text-[10px] text-gray-400">SpO2</p>
                            </div>
                            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Berat Badan</p>
                                <p class="text-lg font-extrabold text-emerald-700">{{ $nursing->weight ?? '-' }}</p>
                                <p class="text-[10px] text-gray-400">kg</p>
                            </div>
                            <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Tinggi Badan</p>
                                <p class="text-lg font-extrabold text-indigo-700">{{ $nursing->height ?? '-' }}</p>
                                <p class="text-[10px] text-gray-400">cm</p>
                            </div>
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Gula Darah</p>
                                <p class="text-lg font-extrabold text-purple-700">{{ $nursing->blood_sugar ?? '-' }}</p>
                                <p class="text-[10px] text-gray-400">mg/dL</p>
                            </div>
                        </div>

                        <div class="space-y-4 text-sm">
                            <div>
                                <p class="text-xs font-bold text-gray-600">Keluhan Tambahan:</p>
                                <p class="bg-gray-50 p-3 rounded border text-gray-800 mt-1">{{ $nursing->additional_complaint ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-600">Catatan Perawat:</p>
                                <p class="bg-gray-50 p-3 rounded border text-gray-800 mt-1">{{ $nursing->nurse_notes ?? '-' }}</p>
                            </div>
                            <p class="text-xs text-gray-400 pt-2 border-t">
                                Asesmen dicatat oleh: <span class="font-semibold text-gray-600">{{ $nursing->nurse->name ?? '-' }}</span> pada {{ $nursing->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                    @else
                        <div class="text-center py-8 bg-yellow-50 rounded-lg border border-yellow-200 p-6">
                            <p class="text-yellow-800 font-bold text-base mb-1">Belum Ada Pemeriksaan Awal Perawat</p>
                            <p class="text-yellow-700 text-xs mb-4">Silakan lakukan pengukuran tanda vital pasien agar dapat diteruskan ke dokter.</p>
                            <a href="{{ route('perawat.nursing.create', $visit) }}" class="inline-block bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm px-5 py-2.5 rounded-lg transition shadow">
                                + Lakukan Pemeriksaan Sekarang
                            </a>
                        </div>
                    @endif
                </div>

                {{-- PEMERIKSAAN MEDIS DOKTER --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">📋 Hasil Pemeriksaan Dokter</h2>
                    @if($visit->examination)
                        @php $exam = $visit->examination; @endphp
                        <div class="space-y-4 text-sm">
                            <div>
                                <p class="text-xs font-bold text-gray-600">Diagnosis Dokter:</p>
                                <p class="bg-teal-50 border border-teal-200 p-3 rounded text-teal-900 font-semibold mt-1">{{ $exam->diagnosis ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-600">Tindakan / Terapi:</p>
                                <p class="bg-gray-50 border p-3 rounded text-gray-800 mt-1">{{ $exam->treatment ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-blue-700">Resep Obat untuk Farmasi:</p>
                                <div class="bg-blue-50 border border-blue-200 p-3 rounded text-blue-900 whitespace-pre-line font-mono text-sm mt-1">
                                    {{ $exam->prescription ?? 'Tidak ada resep obat khusus yang dicatat' }}
                                </div>
                            </div>
                            @if($exam->doctor_notes)
                                <div>
                                    <p class="text-xs font-bold text-gray-600">Catatan Dokter:</p>
                                    <p class="bg-gray-50 border p-3 rounded text-gray-800 mt-1">{{ $exam->doctor_notes }}</p>
                                </div>
                            @endif
                            <p class="text-xs text-gray-400 pt-2 border-t">
                                Diperiksa oleh: <span class="font-semibold text-gray-600">{{ $exam->doctor->name ?? '-' }}</span> pada {{ $exam->examination_date?->format('d M Y') }}
                            </p>
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-400 text-sm">
                            <p>⏳ Menunggu pemeriksaan dokter.</p>
                        </div>
                    @endif
                </div>

                {{-- PENYERAHAN OBAT FARMASI --}}
                @if($visit->pharmacyOfficer || $visit->pharmacy_notes || in_array($visit->status, ['menunggu farmasi', 'obat diproses', 'selesai']))
                    <div class="bg-white rounded-xl shadow p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">💊 Status Pelayanan Farmasi</h2>
                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-xs text-gray-500">Status Penyiapan Obat:</p>
                                <span class="font-bold text-sm {{ $visit->status === 'selesai' ? 'text-green-700' : 'text-orange-700' }}">
                                    {{ $visit->status === 'selesai' ? '✓ Obat Sudah Diserahkan kepada Pasien' : ($visit->status === 'obat diproses' ? '⏳ Sedang Diracik / Disiapkan di Apotek' : '⏳ Menunggu Antrean Farmasi') }}
                                </span>
                            </div>
                            @if($visit->pharmacy_notes)
                                <div>
                                    <p class="text-xs font-bold text-gray-600">Catatan & Aturan Pakai Obat (Farmasi):</p>
                                    <p class="bg-emerald-50 border border-emerald-200 p-3 rounded text-emerald-900 mt-1 font-mono text-sm whitespace-pre-line">
                                        {{ $visit->pharmacy_notes }}
                                    </p>
                                </div>
                            @endif
                            @if($visit->pharmacyOfficer)
                                <p class="text-xs text-gray-400 pt-2 border-t">
                                    Petugas Farmasi: <span class="font-semibold text-gray-600">{{ $visit->pharmacyOfficer->name }}</span>
                                </p>
                            @endif
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </main>

</body>
</html>