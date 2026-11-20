<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Detail Pasien - SIMRS
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100 min-h-screen">


    {{-- HEADER --}}

    <header class="bg-teal-700 text-white shadow">

        <div class="max-w-7xl mx-auto px-6 py-5">

            <div
                class="flex
                       flex-col
                       md:flex-row
                       md:justify-between
                       md:items-center
                       gap-4"
            >

                <div>

                    <h1 class="text-2xl font-bold">
                        Pemeriksaan Pasien
                    </h1>

                    <p class="text-teal-100 mt-1">
                        SIMRS - Dokter
                    </p>

                </div>


                <div class="text-right">

                    <p class="font-semibold">
                        {{ $doctor->name }}
                    </p>

                    <p class="text-sm text-teal-100">
                        Dokter
                    </p>

                </div>

            </div>

        </div>

    </header>



    {{-- CONTENT --}}

    <main class="max-w-7xl mx-auto px-6 py-8">


        {{-- NAVIGASI --}}

        <div class="flex gap-3 mb-6">

            <a
                href="{{ url()->previous() }}"
                class="bg-gray-600
                       hover:bg-gray-700
                       text-white
                       px-5
                       py-2.5
                       rounded-lg
                       font-semibold"
            >
                ← Kembali
            </a>


            <a
                href="{{ route('dashboard') }}"
                class="bg-teal-600
                       hover:bg-teal-700
                       text-white
                       px-5
                       py-2.5
                       rounded-lg
                       font-semibold"
            >
                🏠 Dashboard
            </a>

        </div>



        {{-- DATA PASIEN --}}

        <div
            class="bg-white
                   rounded-xl
                   shadow
                   p-6
                   mb-6"
        >

            <h2
                class="text-xl
                       font-bold
                       text-gray-800
                       mb-5"
            >
                Data Pasien
            </h2>


            <div
                class="grid
                       grid-cols-1
                       md:grid-cols-2
                       lg:grid-cols-3
                       gap-5"
            >

                <div>

                    <p class="text-sm text-gray-500">
                        Nama Pasien
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $patient->name }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        NIK
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $patient->nik }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Tanggal Lahir
                    </p>

                    <p class="font-semibold text-gray-800">

                        {{ $patient->birth_date?->format('d/m/Y') }}

                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Jenis Kelamin
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $patient->gender }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Golongan Darah
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $patient->blood_type ?? '-' }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Nomor Telepon
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $patient->phone ?? '-' }}
                    </p>

                </div>

            </div>

        </div>



        {{-- DATA KUNJUNGAN --}}

        <div
            class="bg-white
                   rounded-xl
                   shadow
                   p-6
                   mb-6"
        >

            <h2
                class="text-xl
                       font-bold
                       text-gray-800
                       mb-5"
            >
                Data Kunjungan
            </h2>


            <div
                class="grid
                       grid-cols-1
                       md:grid-cols-3
                       gap-5"
            >

                <div>

                    <p class="text-sm text-gray-500">
                        Nomor Antrean
                    </p>

                    <p
                        class="text-2xl
                               font-bold
                               text-teal-700"
                    >
                        {{ $visit->queue_number }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Tanggal Kunjungan
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $visit->visit_date?->format('d/m/Y') }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Status
                    </p>

                    <span
                        class="inline-flex
                               mt-1
                               px-3
                               py-1
                               rounded-full
                               text-xs
                               font-semibold
                               bg-blue-100
                               text-blue-700"
                    >
                        {{ ucfirst($visit->status) }}
                    </span>

                </div>

            </div>


            <div class="mt-6">

                <p class="text-sm text-gray-500">
                    Keluhan Awal
                </p>

                <div
                    class="mt-2
                           bg-gray-50
                           border
                           rounded-lg
                           p-4
                           text-gray-700"
                >

                    {{ $visit->complaint ?? '-' }}

                </div>

            </div>

        </div>



        {{-- ===================================================== --}}
        {{-- HASIL PEMERIKSAAN PERAWAT --}}
        {{-- ===================================================== --}}

        <div
            class="bg-white
                   rounded-xl
                   shadow
                   p-6
                   mb-6"
        >

            <div
                class="flex
                       flex-col
                       md:flex-row
                       md:justify-between
                       md:items-center
                       gap-3
                       mb-6"
            >

                <div>

                    <h2
                        class="text-xl
                               font-bold
                               text-gray-800"
                    >
                        Hasil Pemeriksaan Perawat
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Data pemeriksaan awal sebelum pasien diperiksa dokter.
                    </p>

                </div>


                @if ($visit->nursingAssessment)

                    <span
                        class="inline-flex
                               px-3
                               py-1
                               rounded-full
                               bg-green-100
                               text-green-700
                               text-xs
                               font-semibold"
                    >
                        ✓ Sudah Diperiksa Perawat
                    </span>

                @else

                    <span
                        class="inline-flex
                               px-3
                               py-1
                               rounded-full
                               bg-yellow-100
                               text-yellow-700
                               text-xs
                               font-semibold"
                    >
                        Belum Ada Pemeriksaan Perawat
                    </span>

                @endif

            </div>



            @if ($visit->nursingAssessment)

                @php
                    $nursing = $visit->nursingAssessment;
                @endphp


                {{-- TANDA VITAL --}}

                <div class="mb-6">

                    <h3
                        class="font-bold
                               text-gray-700
                               mb-4"
                    >
                        Tanda Vital
                    </h3>


                    <div
                        class="grid
                               grid-cols-2
                               md:grid-cols-3
                               lg:grid-cols-5
                               gap-4"
                    >


                        {{-- TEKANAN DARAH --}}

                        <div
                            class="bg-red-50
                                   border
                                   border-red-100
                                   rounded-lg
                                   p-4"
                        >

                            <p class="text-xs text-gray-500">
                                Tekanan Darah
                            </p>

                            <p
                                class="text-xl
                                       font-bold
                                       text-gray-800
                                       mt-1"
                            >

                                {{ $nursing->blood_pressure ?? '-' }}

                            </p>

                            <p class="text-xs text-gray-500">
                                mmHg
                            </p>

                        </div>



                        {{-- SUHU --}}

                        <div
                            class="bg-orange-50
                                   border
                                   border-orange-100
                                   rounded-lg
                                   p-4"
                        >

                            <p class="text-xs text-gray-500">
                                Suhu
                            </p>

                            <p
                                class="text-xl
                                       font-bold
                                       text-gray-800
                                       mt-1"
                            >

                                {{ $nursing->temperature ?? '-' }}

                            </p>

                            <p class="text-xs text-gray-500">
                                °C
                            </p>

                        </div>



                        {{-- NADI --}}

                        <div
                            class="bg-pink-50
                                   border
                                   border-pink-100
                                   rounded-lg
                                   p-4"
                        >

                            <p class="text-xs text-gray-500">
                                Nadi
                            </p>

                            <p
                                class="text-xl
                                       font-bold
                                       text-gray-800
                                       mt-1"
                            >

                                {{ $nursing->pulse ?? '-' }}

                            </p>

                            <p class="text-xs text-gray-500">
                                bpm
                            </p>

                        </div>



                        {{-- FREKUENSI NAPAS --}}

                        <div
                            class="bg-blue-50
                                   border
                                   border-blue-100
                                   rounded-lg
                                   p-4"
                        >

                            <p class="text-xs text-gray-500">
                                Frekuensi Napas
                            </p>

                            <p
                                class="text-xl
                                       font-bold
                                       text-gray-800
                                       mt-1"
                            >

                                {{ $nursing->respiratory_rate ?? '-' }}

                            </p>

                            <p class="text-xs text-gray-500">
                                x/menit
                            </p>

                        </div>



                        {{-- SATURASI --}}

                        <div
                            class="bg-cyan-50
                                   border
                                   border-cyan-100
                                   rounded-lg
                                   p-4"
                        >

                            <p class="text-xs text-gray-500">
                                Saturasi Oksigen
                            </p>

                            <p
                                class="text-xl
                                       font-bold
                                       text-gray-800
                                       mt-1"
                            >

                                {{ $nursing->oxygen_saturation ?? '-' }}

                            </p>

                            <p class="text-xs text-gray-500">
                                %
                            </p>

                        </div>

                    </div>

                </div>



                {{-- ANTROPOMETRI + GULA DARAH --}}

                <div class="mb-6">

                    <h3
                        class="font-bold
                               text-gray-700
                               mb-4"
                    >
                        Pemeriksaan Fisik Awal
                    </h3>


                    <div
                        class="grid
                               grid-cols-1
                               md:grid-cols-3
                               gap-4"
                    >


                        <div
                            class="bg-gray-50
                                   border
                                   rounded-lg
                                   p-4"
                        >

                            <p class="text-xs text-gray-500">
                                Gula Darah
                            </p>

                            <p
                                class="text-lg
                                       font-bold
                                       text-gray-800"
                            >

                                {{ $nursing->blood_sugar ?? '-' }}

                            </p>

                            <p class="text-xs text-gray-500">
                                mg/dL
                            </p>

                        </div>


                        <div
                            class="bg-gray-50
                                   border
                                   rounded-lg
                                   p-4"
                        >

                            <p class="text-xs text-gray-500">
                                Berat Badan
                            </p>

                            <p
                                class="text-lg
                                       font-bold
                                       text-gray-800"
                            >

                                {{ $nursing->weight ?? '-' }}

                            </p>

                            <p class="text-xs text-gray-500">
                                kg
                            </p>

                        </div>


                        <div
                            class="bg-gray-50
                                   border
                                   rounded-lg
                                   p-4"
                        >

                            <p class="text-xs text-gray-500">
                                Tinggi Badan
                            </p>

                            <p
                                class="text-lg
                                       font-bold
                                       text-gray-800"
                            >

                                {{ $nursing->height ?? '-' }}

                            </p>

                            <p class="text-xs text-gray-500">
                                cm
                            </p>

                        </div>

                    </div>

                </div>



                {{-- KELUHAN TAMBAHAN --}}

                <div class="mb-6">

                    <h3
                        class="font-bold
                               text-gray-700
                               mb-3"
                    >
                        Keluhan Tambahan
                    </h3>


                    <div
                        class="bg-gray-50
                               border
                               rounded-lg
                               p-4
                               text-gray-700"
                    >

                        {{ $nursing->additional_complaint ?? '-' }}

                    </div>

                </div>



                {{-- CATATAN PERAWAT --}}

                <div>

                    <h3
                        class="font-bold
                               text-gray-700
                               mb-3"
                    >
                        Catatan Perawat
                    </h3>


                    <div
                        class="bg-gray-50
                               border
                               rounded-lg
                               p-4
                               text-gray-700"
                    >

                        {{ $nursing->nurse_notes ?? '-' }}

                    </div>

                </div>



                {{-- INFORMASI PERAWAT --}}

                <div
                    class="mt-6
                           pt-5
                           border-t
                           text-sm
                           text-gray-500"
                >

                    Diperiksa oleh:

                    <strong class="text-gray-700">

                        {{ $nursing->nurse->name ?? '-' }}

                    </strong>

                </div>


            @else


                <div
                    class="bg-yellow-50
                           border
                           border-yellow-200
                           rounded-lg
                           p-5
                           text-yellow-800"
                >

                    <strong>
                        Hasil pemeriksaan perawat belum tersedia.
                    </strong>

                    <p class="text-sm mt-1">

                        Pasien belum menyelesaikan pemeriksaan awal
                        oleh perawat.

                    </p>

                </div>


            @endif

        </div>



        {{-- ===================================================== --}}
        {{-- LANJUT KE PEMERIKSAAN DOKTER --}}
        {{-- ===================================================== --}}

        <div
            class="bg-white
                   rounded-xl
                   shadow
                   p-6"
        >

            <h2
                class="text-xl
                       font-bold
                       text-gray-800
                       mb-2"
            >
                Pemeriksaan Dokter
            </h2>


            <p class="text-gray-500 mb-5">

                Setelah melihat hasil pemeriksaan awal,
                dokter dapat melanjutkan pemeriksaan pasien.

            </p>


            <a href="{{ route(
                'dokter.examinations.create',
                ['patient' => $patient->id]
            ) }}"

                class="inline-flex
                       items-center
                       bg-teal-600
                       hover:bg-teal-700
                       text-white
                       px-6
                       py-3
                       rounded-lg
                       font-semibold
                       transition"
            >

                Lanjut Pemeriksaan Dokter →

            </a>

        </div>


    </main>


</body>

</html>