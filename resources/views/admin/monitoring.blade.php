<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Monitoring Rumah Sakit - SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-200">

        <div class="max-w-7xl mx-auto px-6 py-4
                    flex items-center justify-between">

            {{-- Logo / Nama --}}
            <div class="flex items-center gap-3">

                <div class="w-11 h-11
                            bg-teal-600
                            rounded-xl
                            flex items-center justify-center
                            text-white text-xl">
                    🏥
                </div>

                <div>
                    <h1 class="font-bold text-xl text-gray-900">
                        SIMRS
                    </h1>

                    <p class="text-xs text-gray-500">
                        Sistem Informasi Manajemen Rumah Sakit
                    </p>
                </div>

            </div>

            {{-- User --}}
            <div class="flex items-center gap-4">

                <div class="text-right">

                    <p class="font-semibold text-gray-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-teal-600">
                        Administrator
                    </p>

                </div>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="bg-red-50
                                   text-red-600
                                   px-4 py-2
                                   rounded-xl
                                   font-semibold
                                   hover:bg-red-100
                                   transition">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </nav>


    {{-- Content --}}
    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row
                    md:items-center
                    md:justify-between
                    gap-4 mb-8">

            <div>

                <h2 class="text-3xl font-bold text-gray-900">
                    Monitoring Rumah Sakit
                </h2>

                <p class="text-gray-500 mt-2">
                    Pantau seluruh data dan aktivitas pelayanan
                    rumah sakit.
                </p>

            </div>

            {{-- Kembali --}}
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center
                      justify-center
                      gap-2
                      bg-white
                      border border-gray-200
                      text-gray-700
                      px-5 py-3
                      rounded-xl
                      font-semibold
                      hover:bg-gray-50
                      transition">

                ← Kembali ke Dashboard

            </a>

        </div>


        {{-- Menu Monitoring --}}
        <div class="grid grid-cols-1
                    sm:grid-cols-2
                    lg:grid-cols-4
                    gap-6">


            {{-- Dokter --}}
            <div class="bg-white rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-6
                        hover:shadow-md
                        transition">

                <div class="w-12 h-12
                            bg-blue-50
                            rounded-xl
                            flex items-center justify-center
                            text-2xl mb-4">
                    👨‍⚕️
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Data Dokter
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Lihat data dokter dan spesialisasi.
                </p>

                <button
                    class="mt-5 w-full
                           bg-blue-50
                           text-blue-600
                           font-semibold
                           py-2.5
                           rounded-xl
                           cursor-not-allowed">

                    Segera Hadir

                </button>

            </div>


            {{-- Perawat --}}
            <div class="bg-white rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-6
                        hover:shadow-md
                        transition">

                <div class="w-12 h-12
                            bg-green-50
                            rounded-xl
                            flex items-center justify-center
                            text-2xl mb-4">
                    👩‍⚕️
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Data Perawat
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Lihat aktivitas dan pemeriksaan perawat.
                </p>

                <button
                    class="mt-5 w-full
                           bg-green-50
                           text-green-600
                           font-semibold
                           py-2.5
                           rounded-xl
                           cursor-not-allowed">

                    Segera Hadir

                </button>

            </div>


            {{-- Pasien --}}
            <div class="bg-white rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-6
                        hover:shadow-md
                        transition">

                <div class="w-12 h-12
                            bg-purple-50
                            rounded-xl
                            flex items-center justify-center
                            text-2xl mb-4">
                    👥
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Data Pasien
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Lihat seluruh pasien dan kunjungannya.
                </p>

                <a href="{{ route('admin.medical-records.show', $patient->id) }}"
                    class="mt-5 block w-full
                        text-center
                        bg-purple-600
                        hover:bg-purple-700
                        text-white
                        font-semibold
                        py-2.5
                        rounded-xl
                        transition">

                    Lihat Rekam Medis

                </a>

            </div>


            {{-- Farmasi --}}
            <div class="bg-white rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-6
                        hover:shadow-md
                        transition">

                <div class="w-12 h-12
                            bg-pink-50
                            rounded-xl
                            flex items-center justify-center
                            text-2xl mb-4">
                    💊
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Data Farmasi
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Lihat resep dan aktivitas farmasi.
                </p>

                <button
                    class="mt-5 w-full
                           bg-pink-50
                           text-pink-600
                           font-semibold
                           py-2.5
                           rounded-xl
                           cursor-not-allowed">

                    Segera Hadir

                </button>

            </div>


            {{-- Administrasi --}}
            <div class="bg-white rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-6
                        hover:shadow-md
                        transition">

                <div class="w-12 h-12
                            bg-orange-50
                            rounded-xl
                            flex items-center justify-center
                            text-2xl mb-4">
                    🧑‍💼
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Data Administrasi
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Lihat aktivitas petugas administrasi.
                </p>

                <button
                    class="mt-5 w-full
                           bg-orange-50
                           text-orange-600
                           font-semibold
                           py-2.5
                           rounded-xl
                           cursor-not-allowed">

                    Segera Hadir

                </button>

            </div>


            {{-- Kunjungan --}}
            <div class="bg-white rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-6
                        hover:shadow-md
                        transition">

                <div class="w-12 h-12
                            bg-teal-50
                            rounded-xl
                            flex items-center justify-center
                            text-2xl mb-4">
                    📋
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Data Kunjungan
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Pantau seluruh kunjungan pasien.
                </p>

                <button
                    class="mt-5 w-full
                           bg-teal-50
                           text-teal-600
                           font-semibold
                           py-2.5
                           rounded-xl
                           cursor-not-allowed">

                    Segera Hadir

                </button>

            </div>


            {{-- Pemeriksaan --}}
            <div class="bg-white rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-6
                        hover:shadow-md
                        transition">

                <div class="w-12 h-12
                            bg-indigo-50
                            rounded-xl
                            flex items-center justify-center
                            text-2xl mb-4">
                    🩺
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Pemeriksaan
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Lihat pemeriksaan perawat dan dokter.
                </p>

                <button
                    class="mt-5 w-full
                           bg-indigo-50
                           text-indigo-600
                           font-semibold
                           py-2.5
                           rounded-xl
                           cursor-not-allowed">

                    Segera Hadir

                </button>

            </div>


            {{-- Resep --}}
            <div class="bg-white rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-6
                        hover:shadow-md
                        transition">

                <div class="w-12 h-12
                            bg-yellow-50
                            rounded-xl
                            flex items-center justify-center
                            text-2xl mb-4">
                    💉
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Resep & Obat
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Pantau resep dan proses obat.
                </p>

                <button
                    class="mt-5 w-full
                           bg-yellow-50
                           text-yellow-600
                           font-semibold
                           py-2.5
                           rounded-xl
                           cursor-not-allowed">

                    Segera Hadir

                </button>

            </div>

        </div>


        {{-- Informasi --}}
        <div class="mt-8 bg-white
                    border border-gray-100
                    rounded-2xl
                    p-6
                    shadow-sm">

            <div class="flex gap-4">

                <div class="text-3xl">
                    ℹ️
                </div>

                <div>

                    <h3 class="font-bold text-gray-900">
                        Monitoring Rumah Sakit
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Halaman ini menjadi pusat pemantauan
                        administrator untuk melihat aktivitas
                        seluruh bagian rumah sakit.
                    </p>

                </div>

            </div>

        </div>

    </main>

</body>

</html>