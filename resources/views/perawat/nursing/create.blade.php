<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Pemeriksaan Awal Perawat - SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100 min-h-screen">


    {{-- HEADER --}}

    <header class="bg-teal-700 text-white shadow">

        <div class="max-w-6xl mx-auto px-6 py-5">

            <div class="flex justify-between items-center">

                <div>

                    <h1 class="text-2xl font-bold">
                        SIMRS
                    </h1>

                    <p class="text-teal-100 text-sm mt-1">
                        Pemeriksaan Awal Perawat
                    </p>

                </div>


                <div class="text-right">

                    <p class="font-semibold">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-sm text-teal-100">
                        Perawat
                    </p>

                </div>

            </div>

        </div>

    </header>



    <main class="max-w-6xl mx-auto px-6 py-8">


        {{-- BACK --}}

        <div class="mb-6">

            <a
                href="{{ route('perawat.dashboard') }}"
                class="text-teal-700 hover:text-teal-900 font-medium"
            >
                ← Kembali ke Dashboard
            </a>

        </div>



        {{-- ERROR --}}

        @if ($errors->any())

            <div class="bg-red-50 border border-red-200
                        text-red-700 rounded-xl p-5 mb-6">

                <h3 class="font-bold mb-2">
                    Terdapat kesalahan:
                </h3>

                <ul class="list-disc ml-5 text-sm">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif



        {{-- IDENTITAS PASIEN --}}

        <div class="bg-white rounded-xl shadow p-8 mb-6">

            <div class="border-b pb-5 mb-6">

                <h2 class="text-xl font-bold text-gray-800">
                    Identitas Pasien
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Data pasien berasal dari pendaftaran administrasi.
                </p>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                <div>

                    <p class="text-sm text-gray-500">
                        Nomor Antrean
                    </p>

                    <p class="text-xl font-bold text-teal-700 mt-1">
                        {{ $visit->queue_number }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Nama Pasien
                    </p>

                    <p class="font-semibold text-gray-800 mt-1">
                        {{ $visit->patient->name }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        NIK
                    </p>

                    <p class="font-medium text-gray-800 mt-1">
                        {{ $visit->patient->nik }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Jenis Kelamin
                    </p>

                    <p class="font-medium text-gray-800 mt-1">
                        {{ $visit->patient->gender }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Tanggal Lahir
                    </p>

                    <p class="font-medium text-gray-800 mt-1">
                        {{ $visit->patient->birth_date->format('d-m-Y') }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-gray-500">
                        Dokter / Poli
                    </p>

                    <p class="font-medium text-gray-800 mt-1">

                        {{ $visit->doctor->name }}

                        -

                        {{ ucfirst(
                            str_replace(
                                '-',
                                ' ',
                                $visit->doctor->specialization
                            )
                        ) }}

                    </p>

                </div>

            </div>

        </div>



        {{-- KELUHAN DARI ADMINISTRASI --}}

        <div class="bg-blue-50 border border-blue-200
                    rounded-xl p-6 mb-6">

            <h3 class="font-bold text-blue-800 mb-3">
                Keluhan Awal dari Administrasi
            </h3>

            <p class="text-gray-700">

                {{ $visit->complaint }}

            </p>

        </div>



        {{-- FORM PEMERIKSAAN --}}

        <form
            method="POST"
            action="{{ route(
                'perawat.nursing.store',
                $visit
            ) }}"
        >

            @csrf


            {{-- TANDA VITAL --}}

            <div class="bg-white rounded-xl shadow p-8 mb-6">


                <div class="border-b pb-5 mb-6">

                    <h2 class="text-xl font-bold text-gray-800">
                        Pemeriksaan Tanda Vital
                    </h2>

                    <p class="text-gray-500 text-sm mt-1">
                        Masukkan hasil pengukuran kondisi fisik pasien.
                    </p>

                </div>



                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                    {{-- TEKANAN DARAH --}}

                    <div>

                        <label
                            for="blood_pressure"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Tekanan Darah
                        </label>

                        <div class="relative">

                            <input
                                type="text"
                                id="blood_pressure"
                                name="blood_pressure"
                                value="{{ old('blood_pressure') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-16"
                                placeholder="120/80"
                                required
                            >

                            <span class="absolute right-4 top-3.5
                                         text-gray-500 text-sm">
                                mmHg
                            </span>

                        </div>

                    </div>



                    {{-- GULA DARAH --}}

                    <div>

                        <label
                            for="blood_sugar"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Gula Darah
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                step="0.01"
                                id="blood_sugar"
                                name="blood_sugar"
                                value="{{ old('blood_sugar') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-16"
                                placeholder="100"
                            >

                            <span class="absolute right-4 top-3.5
                                         text-gray-500 text-sm">
                                mg/dL
                            </span>

                        </div>

                    </div>



                    {{-- SUHU --}}

                    <div>

                        <label
                            for="temperature"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Suhu Tubuh
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                step="0.1"
                                id="temperature"
                                name="temperature"
                                value="{{ old('temperature') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-14"
                                placeholder="36.5"
                                required
                            >

                            <span class="absolute right-4 top-3.5
                                         text-gray-500 text-sm">
                                °C
                            </span>

                        </div>

                    </div>



                    {{-- BERAT BADAN --}}

                    <div>

                        <label
                            for="weight"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Berat Badan
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                step="0.01"
                                id="weight"
                                name="weight"
                                value="{{ old('weight') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12"
                                placeholder="60"
                                required
                            >

                            <span class="absolute right-4 top-3.5
                                         text-gray-500 text-sm">
                                kg
                            </span>

                        </div>

                    </div>



                    {{-- TINGGI BADAN --}}

                    <div>

                        <label
                            for="height"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Tinggi Badan
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                step="0.01"
                                id="height"
                                name="height"
                                value="{{ old('height') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-14"
                                placeholder="170"
                                required
                            >

                            <span class="absolute right-4 top-3.5
                                         text-gray-500 text-sm">
                                cm
                            </span>

                        </div>

                    </div>



                    {{-- NADI --}}

                    <div>

                        <label
                            for="pulse"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Nadi
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                id="pulse"
                                name="pulse"
                                value="{{ old('pulse') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-20"
                                placeholder="80"
                                required
                            >

                            <span class="absolute right-4 top-3.5
                                         text-gray-500 text-sm">
                                x/menit
                            </span>

                        </div>

                    </div>



                    {{-- FREKUENSI NAPAS --}}

                    <div>

                        <label
                            for="respiratory_rate"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Frekuensi Napas
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                id="respiratory_rate"
                                name="respiratory_rate"
                                value="{{ old('respiratory_rate') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-20"
                                placeholder="20"
                                required
                            >

                            <span class="absolute right-4 top-3.5
                                         text-gray-500 text-sm">
                                x/menit
                            </span>

                        </div>

                    </div>



                    {{-- SATURASI --}}

                    <div>

                        <label
                            for="oxygen_saturation"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Saturasi Oksigen
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                step="0.01"
                                id="oxygen_saturation"
                                name="oxygen_saturation"
                                value="{{ old('oxygen_saturation') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10"
                                placeholder="98"
                                required
                            >

                            <span class="absolute right-4 top-3.5
                                         text-gray-500 text-sm">
                                %
                            </span>

                        </div>

                    </div>

                </div>

            </div>



            {{-- CATATAN PERAWAT --}}

            <div class="bg-white rounded-xl shadow p-8 mb-6">


                <div class="border-b pb-5 mb-6">

                    <h2 class="text-xl font-bold text-gray-800">
                        Catatan Pemeriksaan
                    </h2>

                    <p class="text-gray-500 text-sm mt-1">
                        Tambahkan informasi lain berdasarkan hasil observasi.
                    </p>

                </div>


                {{-- KELUHAN TAMBAHAN --}}

                <div class="mb-6">

                    <label
                        for="additional_complaint"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Keluhan Tambahan
                    </label>

                    <textarea
                        id="additional_complaint"
                        name="additional_complaint"
                        rows="4"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        placeholder="Tuliskan keluhan tambahan yang disampaikan pasien..."
                    >{{ old('additional_complaint') }}</textarea>

                </div>



                {{-- CATATAN --}}

                <div>

                    <label
                        for="nurse_notes"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Catatan Perawat
                    </label>

                    <textarea
                        id="nurse_notes"
                        name="nurse_notes"
                        rows="5"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        placeholder="Tuliskan hasil observasi atau catatan pemeriksaan..."
                    >{{ old('nurse_notes') }}</textarea>

                </div>

            </div>



            {{-- INFO --}}

            <div class="bg-yellow-50 border border-yellow-200
                        rounded-xl p-5 mb-6">

                <p class="text-sm text-yellow-800">

                    <strong>Perhatian:</strong>

                    Setelah pemeriksaan disimpan, data akan diteruskan
                    kepada dokter yang menangani pasien untuk pemeriksaan
                    dan diagnosis lebih lanjut.

                </p>

            </div>



            {{-- BUTTON --}}

            <div class="flex justify-between items-center">

                <a
                    href="{{ route('perawat.dashboard') }}"
                    class="px-6 py-3 bg-white border border-gray-300
                           text-gray-700 rounded-lg hover:bg-gray-50"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="px-8 py-3 bg-teal-600 hover:bg-teal-700
                           text-white rounded-lg font-semibold shadow"
                >
                    Simpan & Teruskan ke Dokter
                </button>

            </div>

        </form>

    </main>

</body>

</html>