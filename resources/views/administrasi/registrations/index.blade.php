<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Daftar Kunjungan - SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100 min-h-screen">


    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <header class="bg-teal-700 text-white shadow">

        <div class="max-w-7xl mx-auto px-6 py-5">

            <div
                class="flex
                       flex-col
                       md:flex-row
                       md:items-center
                       md:justify-between
                       gap-4"
            >

                {{-- JUDUL --}}

                <div>

                    <h1 class="text-2xl font-bold">
                        Daftar Kunjungan Pasien
                    </h1>

                    <p class="text-teal-100 mt-1">
                        Administrasi SIMRS
                    </p>

                </div>


                {{-- DASHBOARD ADMINISTRASI --}}

                <a
                    href="{{ route('administrasi.dashboard') }}"
                    class="inline-flex
                           items-center
                           justify-center
                           bg-white
                           text-teal-700
                           hover:bg-teal-50
                           px-5
                           py-2.5
                           rounded-lg
                           font-semibold
                           text-sm
                           transition
                           shadow-sm"
                >

                    🏠 Dashboard Administrasi

                </a>

            </div>

        </div>

    </header>



    {{-- ========================================================= --}}
    {{-- CONTENT --}}
    {{-- ========================================================= --}}

    <main class="max-w-7xl mx-auto px-6 py-8">


        {{-- ===================================================== --}}
        {{-- SUCCESS MESSAGE --}}
        {{-- ===================================================== --}}

        @if (session('success'))

            <div
                class="mb-6
                       bg-green-100
                       border
                       border-green-300
                       text-green-800
                       px-5
                       py-4
                       rounded-lg"
            >

                {{ session('success') }}

            </div>

        @endif



        {{-- ===================================================== --}}
        {{-- ERROR MESSAGE --}}
        {{-- ===================================================== --}}

        @if (session('error'))

            <div
                class="mb-6
                       bg-red-100
                       border
                       border-red-300
                       text-red-800
                       px-5
                       py-4
                       rounded-lg"
            >

                {{ session('error') }}

            </div>

        @endif



        {{-- ===================================================== --}}
        {{-- JUDUL + BUTTON --}}
        {{-- ===================================================== --}}

        <div
            class="flex
                   flex-col
                   md:flex-row
                   md:justify-between
                   md:items-center
                   gap-4
                   mb-6"
        >

            <div>

                <h2 class="text-xl font-bold text-gray-800">
                    Kunjungan Pasien
                </h2>

                <p class="text-gray-500">
                    Daftar pasien yang telah melakukan pendaftaran.
                </p>

            </div>


            {{-- PENDAFTARAN BARU --}}

            <a
                href="{{ route('administrasi.registrations.create') }}"
                class="inline-flex
                       items-center
                       justify-center
                       bg-teal-600
                       hover:bg-teal-700
                       text-white
                       px-5
                       py-3
                       rounded-lg
                       font-semibold
                       transition
                       shadow-sm"
            >

                + Pendaftaran Baru

            </a>

        </div>



        {{-- ===================================================== --}}
        {{-- TABLE --}}
        {{-- ===================================================== --}}

        <div
            class="bg-white
                   rounded-xl
                   shadow
                   overflow-hidden"
        >

            <div class="overflow-x-auto">

                <table class="w-full text-sm">


                    {{-- ================================================= --}}
                    {{-- TABLE HEADER --}}
                    {{-- ================================================= --}}

                    <thead class="bg-teal-50 border-b">

                        <tr>

                            <th
                                class="px-6
                                       py-4
                                       text-left
                                       font-semibold
                                       text-gray-700"
                            >
                                Antrean
                            </th>


                            <th
                                class="px-6
                                       py-4
                                       text-left
                                       font-semibold
                                       text-gray-700"
                            >
                                Pasien
                            </th>


                            <th
                                class="px-6
                                       py-4
                                       text-left
                                       font-semibold
                                       text-gray-700"
                            >
                                Dokter
                            </th>


                            <th
                                class="px-6
                                       py-4
                                       text-left
                                       font-semibold
                                       text-gray-700"
                            >
                                Keluhan
                            </th>


                            <th
                                class="px-6
                                       py-4
                                       text-left
                                       font-semibold
                                       text-gray-700"
                            >
                                Tanggal
                            </th>


                            <th
                                class="px-6
                                       py-4
                                       text-left
                                       font-semibold
                                       text-gray-700"
                            >
                                Status
                            </th>

                        </tr>

                    </thead>



                    {{-- ================================================= --}}
                    {{-- TABLE BODY --}}
                    {{-- ================================================= --}}

                    <tbody class="divide-y">


                        @forelse ($visits as $visit)


                            <tr class="hover:bg-gray-50">


                                {{-- ===================================== --}}
                                {{-- ANTREAN --}}
                                {{-- ===================================== --}}

                                <td class="px-6 py-4">

                                    <span
                                        class="inline-flex
                                               items-center
                                               justify-center
                                               min-w-[45px]
                                               bg-teal-100
                                               text-teal-700
                                               px-3
                                               py-2
                                               rounded-lg
                                               font-bold"
                                    >

                                        {{ $visit->queue_number }}

                                    </span>

                                </td>



                                {{-- ===================================== --}}
                                {{-- PASIEN --}}
                                {{-- ===================================== --}}

                                <td class="px-6 py-4">

                                    <div
                                        class="font-semibold
                                               text-gray-800"
                                    >

                                        {{ $visit->patient->name }}

                                    </div>


                                    <div
                                        class="text-gray-500
                                               text-xs
                                               mt-1"
                                    >

                                        NIK:
                                        {{ $visit->patient->nik }}

                                    </div>

                                </td>



                                {{-- ===================================== --}}
                                {{-- DOKTER --}}
                                {{-- ===================================== --}}

                                <td class="px-6 py-4">

                                    @if ($visit->doctor)

                                        <div
                                            class="font-medium
                                                   text-gray-800"
                                        >

                                            {{ $visit->doctor->name }}

                                        </div>


                                        <div
                                            class="text-gray-500
                                                   text-xs
                                                   mt-1"
                                        >

                                            {{ ucfirst(
                                                str_replace(
                                                    '-',
                                                    ' ',
                                                    $visit->doctor->specialization
                                                )
                                            ) }}

                                        </div>

                                    @else

                                        <span class="text-gray-400">
                                            -
                                        </span>

                                    @endif

                                </td>



                                {{-- ===================================== --}}
                                {{-- KELUHAN --}}
                                {{-- ===================================== --}}

                                <td
                                    class="px-6
                                           py-4
                                           max-w-xs"
                                >

                                    <div
                                        class="text-gray-700
                                               break-words"
                                    >

                                        {{ $visit->complaint ?? '-' }}

                                    </div>

                                </td>



                                {{-- ===================================== --}}
                                {{-- TANGGAL --}}
                                {{-- ===================================== --}}

                                <td class="px-6 py-4">

                                    <span class="text-gray-700">

                                        {{ $visit->visit_date?->format('d/m/Y') }}

                                    </span>

                                </td>



                                {{-- ===================================== --}}
                                {{-- STATUS --}}
                                {{-- ===================================== --}}

                                <td class="px-6 py-4">

                                    @php

                                        $statusClass = match ($visit->status) {

                                            'menunggu'
                                                => 'bg-yellow-100 text-yellow-700',

                                            'dipanggil'
                                                => 'bg-blue-100 text-blue-700',

                                            'diperiksa'
                                                => 'bg-purple-100 text-purple-700',

                                            'diperiksa perawat'
                                                => 'bg-indigo-100 text-indigo-700',

                                            'menunggu dokter'
                                                => 'bg-blue-100 text-blue-700',

                                            'diperiksa dokter'
                                                => 'bg-purple-100 text-purple-700',

                                            'menunggu farmasi'
                                                => 'bg-orange-100 text-orange-700',

                                            'obat diproses'
                                                => 'bg-cyan-100 text-cyan-700',

                                            'selesai'
                                                => 'bg-green-100 text-green-700',

                                            'batal'
                                                => 'bg-red-100 text-red-700',

                                            default
                                                => 'bg-gray-100 text-gray-700',

                                        };

                                    @endphp


                                    <span
                                        class="inline-flex
                                               px-3
                                               py-1
                                               rounded-full
                                               text-xs
                                               font-semibold
                                               {{ $statusClass }}"
                                    >

                                        {{ ucfirst($visit->status) }}

                                    </span>

                                </td>


                            </tr>


                        @empty


                            {{-- ========================================= --}}
                            {{-- DATA KOSONG --}}
                            {{-- ========================================= --}}

                            <tr>

                                <td
                                    colspan="6"
                                    class="px-6
                                           py-16
                                           text-center"
                                >

                                    <div class="text-gray-400">


                                        <div
                                            class="text-5xl
                                                   mb-4"
                                        >
                                            📋
                                        </div>


                                        <p
                                            class="font-semibold
                                                   text-gray-600
                                                   text-lg"
                                        >

                                            Belum ada kunjungan pasien.

                                        </p>


                                        <p
                                            class="text-sm
                                                   mt-1"
                                        >

                                            Silakan lakukan pendaftaran
                                            pasien terlebih dahulu.

                                        </p>


                                        <a
                                            href="{{ route('administrasi.registrations.create') }}"
                                            class="inline-flex
                                                   mt-5
                                                   bg-teal-600
                                                   hover:bg-teal-700
                                                   text-white
                                                   px-5
                                                   py-2.5
                                                   rounded-lg
                                                   font-semibold
                                                   transition"
                                        >

                                            + Pendaftaran Pasien

                                        </a>

                                    </div>

                                </td>

                            </tr>


                        @endforelse


                    </tbody>

                </table>

            </div>

        </div>



        {{-- ===================================================== --}}
        {{-- NAVIGASI BAWAH --}}
        {{-- ===================================================== --}}

        <div
            class="mt-6
                   flex
                   flex-col
                   sm:flex-row
                   sm:justify-between
                   gap-3"
        >

        </div>


    </main>


</body>

</html>