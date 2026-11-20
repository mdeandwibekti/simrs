<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Rekam Medis {{ $patient->name }} - SIMRS
    </title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

    {{-- =========================
        NAVBAR
    ========================== --}}
    <nav class="bg-white border-b border-gray-200">

        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex items-center justify-between">

                {{-- Logo --}}
                <div class="flex items-center gap-3">

                    <div class="w-11 h-11
                                bg-teal-600
                                rounded-xl
                                flex items-center justify-center
                                text-white
                                text-xl">

                        🏥

                    </div>

                    <div>

                        <h1 class="text-xl font-bold text-gray-900">
                            SIMRS
                        </h1>

                        <p class="text-xs text-gray-500">
                            Sistem Informasi Manajemen Rumah Sakit
                        </p>

                    </div>

                </div>


                {{-- Logout --}}
                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="bg-red-50
                                   hover:bg-red-100
                                   text-red-600
                                   font-semibold
                                   px-5
                                   py-2.5
                                   rounded-xl
                                   transition">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </nav>


    {{-- =========================
        CONTENT
    ========================== --}}
    <main class="max-w-6xl mx-auto px-6 py-10">


        {{-- =========================
            HEADER PASIEN
        ========================== --}}
        <div class="flex flex-col md:flex-row
                    md:items-center
                    md:justify-between
                    gap-5
                    mb-8">

            <div>

                <p class="text-sm
                          font-semibold
                          text-teal-600
                          uppercase
                          tracking-wide">

                    Rekam Medis

                </p>

                <h2 class="text-3xl
                           font-bold
                           text-gray-900
                           mt-1">

                    {{ $patient->name }}

                </h2>

                <p class="text-gray-500 mt-2">

                    NIK:
                    <span class="font-medium text-gray-700">
                        {{ $patient->nik }}
                    </span>

                </p>

            </div>


            {{-- Tombol kembali --}}
            <div class="flex gap-3">

                <a href="{{ route('admin.monitoring.patients') }}"
                   class="inline-flex
                          items-center
                          gap-2
                          bg-white
                          hover:bg-gray-50
                          border
                          border-gray-200
                          text-gray-700
                          font-semibold
                          px-5
                          py-3
                          rounded-xl
                          shadow-sm
                          transition">

                    ← Daftar Pasien

                </a>

            </div>

        </div>



        {{-- =========================
            IDENTITAS PASIEN
        ========================== --}}
        <div class="bg-white
                    rounded-2xl
                    shadow-sm
                    border border-gray-100
                    p-6
                    mb-8">

            <div class="flex items-center gap-3 mb-5">

                <div class="w-10 h-10
                            bg-teal-50
                            rounded-xl
                            flex items-center justify-center
                            text-xl">

                    👤

                </div>

                <div>

                    <h3 class="font-bold text-lg text-gray-900">
                        Identitas Pasien
                    </h3>

                    <p class="text-sm text-gray-500">
                        Informasi dasar pasien
                    </p>

                </div>

            </div>


            <div class="grid grid-cols-1
                        md:grid-cols-2
                        lg:grid-cols-4
                        gap-4">


                {{-- Nama --}}
                <div class="bg-gray-50 rounded-xl p-4">

                    <p class="text-xs text-gray-500">
                        Nama Pasien
                    </p>

                    <p class="font-semibold text-gray-900 mt-1">
                        {{ $patient->name }}
                    </p>

                </div>


                {{-- NIK --}}
                <div class="bg-gray-50 rounded-xl p-4">

                    <p class="text-xs text-gray-500">
                        NIK
                    </p>

                    <p class="font-semibold text-gray-900 mt-1">
                        {{ $patient->nik }}
                    </p>

                </div>


                {{-- Jenis Kelamin --}}
                <div class="bg-gray-50 rounded-xl p-4">

                    <p class="text-xs text-gray-500">
                        Jenis Kelamin
                    </p>

                    <p class="font-semibold text-gray-900 mt-1">
                        {{ $patient->gender ?? '-' }}
                    </p>

                </div>


                {{-- Telepon --}}
                <div class="bg-gray-50 rounded-xl p-4">

                    <p class="text-xs text-gray-500">
                        No. Telepon
                    </p>

                    <p class="font-semibold text-gray-900 mt-1">
                        {{ $patient->phone ?? '-' }}
                    </p>

                </div>

            </div>

        </div>



        {{-- =========================
            RINGKASAN KUNJUNGAN
        ========================== --}}
        <div class="grid grid-cols-1
                    md:grid-cols-3
                    gap-5
                    mb-8">


            <div class="bg-white
                        rounded-2xl
                        p-6
                        shadow-sm
                        border border-gray-100">

                <p class="text-sm text-gray-500">
                    Total Kunjungan
                </p>

                <p class="text-3xl
                          font-bold
                          text-teal-600
                          mt-2">

                    {{ $patient->visits->count() }}

                </p>

            </div>


            <div class="bg-white
                        rounded-2xl
                        p-6
                        shadow-sm
                        border border-gray-100">

                <p class="text-sm text-gray-500">
                    Pemeriksaan Perawat
                </p>

                <p class="text-3xl
                          font-bold
                          text-blue-600
                          mt-2">

                    {{ $patient->visits->filter(fn($visit) => $visit->nursingAssessment)->count() }}

                </p>

            </div>


            <div class="bg-white
                        rounded-2xl
                        p-6
                        shadow-sm
                        border border-gray-100">

                <p class="text-sm text-gray-500">
                    Pemeriksaan Dokter
                </p>

                <p class="text-3xl
                          font-bold
                          text-purple-600
                          mt-2">

                    {{ $patient->visits->filter(fn($visit) => $visit->examination)->count() }}

                </p>

            </div>

        </div>



        {{-- =========================
            RIWAYAT KUNJUNGAN
        ========================== --}}
        <div class="space-y-8">


            @forelse($patient->visits as $visit)

                <div class="bg-white
                            rounded-2xl
                            shadow-sm
                            border border-gray-100
                            overflow-hidden">


                    {{-- =====================
                        HEADER KUNJUNGAN
                    ====================== --}}
                    <div class="px-6 py-5
                                border-b border-gray-100
                                bg-gray-50">

                        <div class="flex flex-col
                                    md:flex-row
                                    md:items-center
                                    md:justify-between
                                    gap-4">

                            <div>

                                <p class="text-sm
                                          font-semibold
                                          text-teal-600">

                                    Kunjungan

                                </p>

                                <h3 class="text-xl
                                           font-bold
                                           text-gray-900">

                                    {{ $visit->visit_date
                                        ? \Carbon\Carbon::parse($visit->visit_date)->format('d/m/Y')
                                        : '-' }}

                                </h3>

                            </div>


                            {{-- Status --}}
                            @php

                                $statusClass = match ($visit->status) {

                                    'menunggu'
                                        => 'bg-yellow-100 text-yellow-700',

                                    'diperiksa perawat'
                                        => 'bg-blue-100 text-blue-700',

                                    'menunggu dokter'
                                        => 'bg-purple-100 text-purple-700',

                                    'diperiksa dokter'
                                        => 'bg-indigo-100 text-indigo-700',

                                    'menunggu farmasi'
                                        => 'bg-orange-100 text-orange-700',

                                    'obat diproses'
                                        => 'bg-amber-100 text-amber-700',

                                    'selesai'
                                        => 'bg-green-100 text-green-700',

                                    'batal'
                                        => 'bg-red-100 text-red-700',

                                    default
                                        => 'bg-gray-100 text-gray-700',

                                };

                            @endphp


                            <span class="inline-flex
                                         items-center
                                         px-4
                                         py-2
                                         rounded-full
                                         text-sm
                                         font-semibold
                                         {{ $statusClass }}">

                                {{ ucfirst($visit->status ?? '-') }}

                            </span>

                        </div>

                    </div>



                    <div class="p-6 space-y-8">


                        {{-- =====================
                            DOKTER
                        ====================== --}}
                        <section>

                            <div class="flex items-center gap-3 mb-4">

                                <div class="w-10 h-10
                                            bg-teal-50
                                            rounded-xl
                                            flex items-center justify-center">

                                    👨‍⚕️

                                </div>

                                <div>

                                    <h4 class="font-bold
                                               text-gray-900">

                                        Informasi Dokter

                                    </h4>

                                    <p class="text-sm text-gray-500">

                                        Dokter yang menangani pasien

                                    </p>

                                </div>

                            </div>


                            <div class="grid grid-cols-1
                                        md:grid-cols-2
                                        gap-4">

                                <div class="bg-gray-50
                                            rounded-xl
                                            p-4">

                                    <p class="text-xs text-gray-500">
                                        Dokter
                                    </p>

                                    <p class="font-semibold
                                              text-gray-900
                                              mt-1">

                                        {{ $visit->doctor->name ?? '-' }}

                                    </p>

                                </div>


                                <div class="bg-gray-50
                                            rounded-xl
                                            p-4">

                                    <p class="text-xs text-gray-500">
                                        Spesialisasi
                                    </p>

                                    <p class="font-semibold
                                              text-gray-900
                                              mt-1">

                                        {{ $visit->doctor->specialization ?? '-' }}

                                    </p>

                                </div>

                            </div>

                        </section>



                        {{-- =====================
                            PERAWAT
                        ====================== --}}
                        <section>

                            <div class="flex items-center gap-3 mb-4">

                                <div class="w-10 h-10
                                            bg-blue-50
                                            rounded-xl
                                            flex items-center justify-center">

                                    🩺

                                </div>

                                <div>

                                    <h4 class="font-bold
                                               text-gray-900">

                                        Pemeriksaan Awal Perawat

                                    </h4>

                                    <p class="text-sm text-gray-500">

                                        Data pemeriksaan awal pasien

                                    </p>

                                </div>

                            </div>


                            @if($visit->nursingAssessment)

                                @php
                                    $nursing = $visit->nursingAssessment;
                                @endphp


                                <div class="grid grid-cols-2
                                            md:grid-cols-4
                                            gap-4">


                                    <div class="bg-blue-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Tekanan Darah
                                        </p>

                                        <p class="font-bold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $nursing->blood_pressure ?? '-' }}

                                        </p>

                                    </div>


                                    <div class="bg-blue-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Gula Darah
                                        </p>

                                        <p class="font-bold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $nursing->blood_sugar ?? '-' }}

                                        </p>

                                    </div>


                                    <div class="bg-blue-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Berat Badan
                                        </p>

                                        <p class="font-bold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $nursing->weight ?? '-' }}
                                            kg

                                        </p>

                                    </div>


                                    <div class="bg-blue-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Tinggi Badan
                                        </p>

                                        <p class="font-bold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $nursing->height ?? '-' }}
                                            cm

                                        </p>

                                    </div>


                                    <div class="bg-blue-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Suhu
                                        </p>

                                        <p class="font-bold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $nursing->temperature ?? '-' }}
                                            °C

                                        </p>

                                    </div>


                                    <div class="bg-blue-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Nadi
                                        </p>

                                        <p class="font-bold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $nursing->pulse ?? '-' }}

                                        </p>

                                    </div>


                                    <div class="bg-blue-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Pernapasan
                                        </p>

                                        <p class="font-bold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $nursing->respiratory_rate ?? '-' }}

                                        </p>

                                    </div>


                                    <div class="bg-blue-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Saturasi Oksigen
                                        </p>

                                        <p class="font-bold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $nursing->oxygen_saturation ?? '-' }}
                                            %

                                        </p>

                                    </div>

                                </div>


                                {{-- Keluhan --}}
                                <div class="mt-4
                                            bg-gray-50
                                            rounded-xl
                                            p-4">

                                    <p class="text-xs text-gray-500">
                                        Keluhan
                                    </p>

                                    <p class="text-gray-900 mt-1">

                                        {{ $nursing->complaint ?? '-' }}

                                    </p>

                                </div>


                                {{-- Catatan --}}
                                <div class="mt-4
                                            bg-gray-50
                                            rounded-xl
                                            p-4">

                                    <p class="text-xs text-gray-500">
                                        Catatan Perawat
                                    </p>

                                    <p class="text-gray-900 mt-1">

                                        {{ $nursing->notes ?? '-' }}

                                    </p>

                                </div>


                            @else

                                <div class="bg-gray-50
                                            rounded-xl
                                            p-5
                                            text-gray-500">

                                    Pemeriksaan perawat belum tersedia.

                                </div>

                            @endif

                        </section>



                        {{-- =====================
                            DOKTER
                        ====================== --}}
                        <section>

                            <div class="flex items-center gap-3 mb-4">

                                <div class="w-10 h-10
                                            bg-purple-50
                                            rounded-xl
                                            flex items-center justify-center">

                                    👨‍⚕️

                                </div>

                                <div>

                                    <h4 class="font-bold
                                               text-gray-900">

                                        Pemeriksaan Dokter

                                    </h4>

                                    <p class="text-sm text-gray-500">

                                        Diagnosis dan tindakan dokter

                                    </p>

                                </div>

                            </div>


                            @if($visit->examination)

                                @php
                                    $exam = $visit->examination;
                                @endphp


                                <div class="space-y-4">


                                    <div class="grid grid-cols-1
                                                md:grid-cols-2
                                                gap-4">


                                        <div class="bg-purple-50
                                                    rounded-xl
                                                    p-4">

                                            <p class="text-xs text-gray-500">
                                                Diagnosis
                                            </p>

                                            <p class="font-semibold
                                                      text-gray-900
                                                      mt-1">

                                                {{ $exam->diagnosis ?? '-' }}

                                            </p>

                                        </div>


                                        <div class="bg-purple-50
                                                    rounded-xl
                                                    p-4">

                                            <p class="text-xs text-gray-500">
                                                Tindakan / Terapi
                                            </p>

                                            <p class="font-semibold
                                                      text-gray-900
                                                      mt-1">

                                                {{ $exam->treatment ?? '-' }}

                                            </p>

                                        </div>

                                    </div>


                                    <div class="bg-gray-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Catatan Dokter
                                        </p>

                                        <p class="text-gray-900 mt-1">

                                            {{ $exam->doctor_notes ?? '-' }}

                                        </p>

                                    </div>


                                    <div class="bg-orange-50
                                                rounded-xl
                                                p-5">

                                        <p class="text-sm
                                                  font-semibold
                                                  text-orange-700">

                                            💊 Resep Obat

                                        </p>

                                        <p class="text-gray-900 mt-2">

                                            {{ $exam->prescription ?? 'Tidak ada resep.' }}

                                        </p>

                                    </div>

                                </div>


                            @else

                                <div class="bg-gray-50
                                            rounded-xl
                                            p-5
                                            text-gray-500">

                                    Pemeriksaan dokter belum tersedia.

                                </div>

                            @endif

                        </section>



                        {{-- =====================
                            FARMASI
                        ====================== --}}
                        <section>

                            <div class="flex items-center gap-3 mb-4">

                                <div class="w-10 h-10
                                            bg-orange-50
                                            rounded-xl
                                            flex items-center justify-center">

                                    💊

                                </div>

                                <div>

                                    <h4 class="font-bold
                                               text-gray-900">

                                        Farmasi

                                    </h4>

                                    <p class="text-sm text-gray-500">

                                        Informasi proses resep obat

                                    </p>

                                </div>

                            </div>


                            @if($visit->examination &&
                                $visit->examination->prescription)

                                <div class="grid grid-cols-1
                                            md:grid-cols-2
                                            gap-4">


                                    <div class="bg-orange-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Resep
                                        </p>

                                        <p class="font-semibold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $visit->examination->prescription }}

                                        </p>

                                    </div>


                                    <div class="bg-orange-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Petugas Farmasi
                                        </p>

                                        <p class="font-semibold
                                                  text-gray-900
                                                  mt-1">

                                            {{ $visit->pharmacyOfficer->name ?? 'Belum diproses' }}

                                        </p>

                                    </div>

                                </div>


                                <div class="mt-4">

                                    <span class="inline-flex
                                                 px-4
                                                 py-2
                                                 rounded-full
                                                 text-sm
                                                 font-semibold

                                        @if($visit->status === 'selesai')
                                            bg-green-100 text-green-700
                                        @elseif($visit->status === 'obat diproses')
                                            bg-yellow-100 text-yellow-700
                                        @else
                                            bg-orange-100 text-orange-700
                                        @endif
                                    ">

                                        Status:
                                        {{ ucfirst($visit->status) }}

                                    </span>

                                </div>


                                @if($visit->pharmacy_notes)

                                    <div class="mt-4
                                                bg-gray-50
                                                rounded-xl
                                                p-4">

                                        <p class="text-xs text-gray-500">
                                            Catatan Farmasi
                                        </p>

                                        <p class="text-gray-900 mt-1">

                                            {{ $visit->pharmacy_notes }}

                                        </p>

                                    </div>

                                @endif


                            @else

                                <div class="bg-gray-50
                                            rounded-xl
                                            p-5
                                            text-gray-500">

                                    Belum ada data resep/farmasi.

                                </div>

                            @endif

                        </section>



                    </div>

                </div>

            @empty

                <div class="bg-white
                            rounded-2xl
                            p-10
                            text-center
                            shadow-sm">

                    <div class="text-5xl mb-4">
                        📋
                    </div>

                    <h3 class="text-lg
                               font-bold
                               text-gray-900">

                        Belum Ada Riwayat

                    </h3>

                    <p class="text-gray-500 mt-2">

                        Pasien ini belum memiliki riwayat kunjungan.

                    </p>

                </div>

            @endforelse

        </div>

    </main>

</body>

</html>