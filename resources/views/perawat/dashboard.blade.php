<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Dashboard Perawat - SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100 min-h-screen">


    {{-- HEADER --}}
    <header class="bg-teal-700 text-white shadow">

        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="flex justify-between items-center">

                {{-- LOGO / JUDUL --}}
                <div>

                    <h1 class="text-2xl font-bold">
                        SIMRS
                    </h1>

                    <p class="text-teal-100 text-sm mt-1">
                        Dashboard Perawat
                    </p>

                </div>


                {{-- USER + LOGOUT --}}
                <div class="flex items-center gap-4">

                    <div class="text-right">

                        <p class="font-semibold">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-sm text-teal-100">
                            Perawat
                        </p>

                    </div>


                    {{-- LOGOUT --}}
                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="bg-red-500 hover:bg-red-600
                                   text-white
                                   px-4 py-2
                                   rounded-lg
                                   text-sm
                                   font-semibold
                                   transition
                                   shadow-sm"
                        >
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </header>



    {{-- CONTENT --}}

    <main class="max-w-7xl mx-auto px-6 py-8">


        {{-- WELCOME --}}

        <div class="mb-8">

            <h2 class="text-2xl font-bold text-gray-800">

                Selamat Datang,
                {{ auth()->user()->name }}

            </h2>


            <p class="text-gray-500 mt-1">

                Kelola pemeriksaan awal dan tanda vital pasien
                sebelum diteruskan kepada dokter.

            </p>

        </div>



        {{-- STATISTIK --}}

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">


            {{-- MENUNGGU --}}

            <div class="bg-white rounded-xl shadow p-6">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            Menunggu Pemeriksaan
                        </p>

                        <p class="text-3xl font-bold text-teal-700 mt-2">

                            {{ $waitingPatients->count() }}

                        </p>

                    </div>


                    <div
                        class="bg-teal-100
                               text-teal-700
                               w-12 h-12
                               rounded-full
                               flex items-center justify-center
                               font-bold"
                    >
                        P
                    </div>

                </div>

            </div>



            {{-- DIPERIKSA --}}

            <div class="bg-white rounded-xl shadow p-6">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            Sedang Diperiksa
                        </p>

                        <p class="text-3xl font-bold text-blue-600 mt-2">

                            {{ $examiningPatients->count() }}

                        </p>

                    </div>


                    <div
                        class="bg-blue-100
                               text-blue-700
                               w-12 h-12
                               rounded-full
                               flex items-center justify-center
                               font-bold"
                    >
                        ✓
                    </div>

                </div>

            </div>



            {{-- SELESAI --}}

            <div class="bg-white rounded-xl shadow p-6">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            Pemeriksaan Selesai
                        </p>

                        <p class="text-3xl font-bold text-green-600 mt-2">

                            {{ $completedPatients }}

                        </p>

                    </div>


                    <div
                        class="bg-green-100
                               text-green-700
                               w-12 h-12
                               rounded-full
                               flex items-center justify-center
                               font-bold"
                    >
                        ✓
                    </div>

                </div>

            </div>

        </div>



        {{-- ANTRIAN PASIEN --}}

        <div class="bg-white rounded-xl shadow">


            {{-- HEADER TABEL --}}

            <div class="px-6 py-5 border-b">

                <div class="flex justify-between items-center">

                    <div>

                        <h3 class="text-xl font-bold text-gray-800">
                            Antrian Pasien
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">

                            Pasien yang telah didaftarkan administrasi
                            dan menunggu pemeriksaan perawat.

                        </p>

                    </div>


                    <div class="text-sm text-gray-500">

                        {{ now()->translatedFormat('d F Y') }}

                    </div>

                </div>

            </div>



            {{-- TABLE --}}

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th
                                class="px-6 py-4 text-left
                                       text-xs font-semibold
                                       text-gray-500 uppercase"
                            >
                                No. Antrean
                            </th>


                            <th
                                class="px-6 py-4 text-left
                                       text-xs font-semibold
                                       text-gray-500 uppercase"
                            >
                                Pasien
                            </th>


                            <th
                                class="px-6 py-4 text-left
                                       text-xs font-semibold
                                       text-gray-500 uppercase"
                            >
                                Dokter / Poli
                            </th>


                            <th
                                class="px-6 py-4 text-left
                                       text-xs font-semibold
                                       text-gray-500 uppercase"
                            >
                                Keluhan Awal
                            </th>


                            <th
                                class="px-6 py-4 text-left
                                       text-xs font-semibold
                                       text-gray-500 uppercase"
                            >
                                Status
                            </th>


                            <th
                                class="px-6 py-4 text-center
                                       text-xs font-semibold
                                       text-gray-500 uppercase"
                            >
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y">


                        @forelse ($waitingPatients as $visit)

                            <tr class="hover:bg-gray-50">


                                {{-- NOMOR ANTREAN --}}

                                <td class="px-6 py-4">

                                    <span
                                        class="inline-flex
                                               items-center
                                               justify-center
                                               bg-teal-100
                                               text-teal-700
                                               font-bold
                                               rounded-lg
                                               px-3 py-2"
                                    >

                                        {{ $visit->queue_number }}

                                    </span>

                                </td>



                                {{-- PASIEN --}}

                                <td class="px-6 py-4">

                                    <div>

                                        <p class="font-semibold text-gray-800">

                                            {{ $visit->patient->name }}

                                        </p>

                                        <p class="text-sm text-gray-500">

                                            NIK:
                                            {{ $visit->patient->nik }}

                                        </p>

                                    </div>

                                </td>



                                {{-- DOKTER --}}

                                <td class="px-6 py-4">

                                    <p class="font-medium text-gray-700">

                                        {{ $visit->doctor->name }}

                                    </p>

                                    <p class="text-sm text-gray-500">

                                        {{ ucfirst(
                                            str_replace(
                                                '-',
                                                ' ',
                                                $visit->doctor->specialization
                                            )
                                        ) }}

                                    </p>

                                </td>



                                {{-- KELUHAN --}}

                                <td class="px-6 py-4 max-w-xs">

                                    <p class="text-sm text-gray-700">

                                        {{ \Illuminate\Support\Str::limit(
                                            $visit->complaint,
                                            80
                                        ) }}

                                    </p>

                                </td>



                                {{-- STATUS --}}

                                <td class="px-6 py-4">

                                    <span
                                        class="px-3 py-1
                                               rounded-full
                                               text-xs
                                               font-semibold
                                               bg-yellow-100
                                               text-yellow-700"
                                    >

                                        Menunggu

                                    </span>

                                </td>



                                {{-- AKSI --}}

                                <td class="px-6 py-4 text-center">

                                    <a
                                        href="{{ route(
                                            'perawat.nursing.create',
                                            $visit
                                        ) }}"
                                        class="inline-block
                                               bg-teal-600
                                               hover:bg-teal-700
                                               text-white
                                               px-4 py-2
                                               rounded-lg
                                               text-sm
                                               font-semibold
                                               transition"
                                    >

                                        Periksa

                                    </a>

                                </td>


                            </tr>


                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="px-6 py-12 text-center"
                                >

                                    <div class="text-gray-400">

                                        <div class="text-4xl mb-3">
                                            ✓
                                        </div>

                                        <p
                                            class="font-semibold
                                                   text-gray-600"
                                        >
                                            Tidak ada pasien yang menunggu
                                        </p>

                                        <p class="text-sm mt-1">
                                            Semua pasien sudah diproses.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse


                    </tbody>

                </table>

            </div>

        </div>



        {{-- INFORMASI ALUR --}}

        <div
            class="mt-8
                   bg-teal-50
                   border border-teal-200
                   rounded-xl
                   p-6"
        >

            <h3 class="font-bold text-teal-800 mb-3">

                Alur Pemeriksaan Perawat

            </h3>


            <div
                class="grid
                       grid-cols-1
                       md:grid-cols-4
                       gap-4"
            >


                {{-- 01 --}}

                <div class="bg-white rounded-lg p-4">

                    <p class="text-sm font-bold text-teal-700">
                        01
                    </p>

                    <p class="font-semibold mt-1">
                        Cek Pasien
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Pastikan identitas pasien sesuai.
                    </p>

                </div>



                {{-- 02 --}}

                <div class="bg-white rounded-lg p-4">

                    <p class="text-sm font-bold text-teal-700">
                        02
                    </p>

                    <p class="font-semibold mt-1">
                        Tanda Vital
                    </p>

                    <p class="text-xs text-gray-500 mt-1">

                        Catat tekanan darah, suhu,
                        nadi dan parameter lainnya.

                    </p>

                </div>



                {{-- 03 --}}

                <div class="bg-white rounded-lg p-4">

                    <p class="text-sm font-bold text-teal-700">
                        03
                    </p>

                    <p class="font-semibold mt-1">
                        Keluhan
                    </p>

                    <p class="text-xs text-gray-500 mt-1">

                        Catat keluhan dan kondisi awal pasien.

                    </p>

                </div>



                {{-- 04 --}}

                <div class="bg-white rounded-lg p-4">

                    <p class="text-sm font-bold text-teal-700">
                        04
                    </p>

                    <p class="font-semibold mt-1">
                        Teruskan ke Dokter
                    </p>

                    <p class="text-xs text-gray-500 mt-1">

                        Hasil pemeriksaan diteruskan kepada dokter.

                    </p>

                </div>


            </div>

        </div>


    </main>


</body>

</html>