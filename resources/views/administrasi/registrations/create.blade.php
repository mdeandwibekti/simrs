<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Pendaftaran Pasien - SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100 min-h-screen">


    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <header class="bg-teal-700 text-white shadow">

        <div class="max-w-5xl mx-auto px-6 py-5">

            <div class="flex flex-col md:flex-row
                        md:items-center
                        md:justify-between
                        gap-4">

                {{-- JUDUL --}}

                <div>

                    <h1 class="text-2xl font-bold">
                        Pendaftaran Pasien Baru
                    </h1>

                    <p class="text-teal-100 mt-1">
                        Administrasi SIMRS
                    </p>

                </div>


                {{-- KEMBALI KE DASHBOARD --}}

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

                    ← Dashboard Administrasi

                </a>

            </div>

        </div>

    </header>



    {{-- ========================================================= --}}
    {{-- CONTENT --}}
    {{-- ========================================================= --}}

    <main class="max-w-5xl mx-auto px-6 py-8">


        {{-- ===================================================== --}}
        {{-- ERROR VALIDATION --}}
        {{-- ===================================================== --}}

        @if ($errors->any())

            <div
                class="bg-red-50
                       border border-red-200
                       text-red-700
                       rounded-xl
                       p-5
                       mb-6"
            >

                <h3 class="font-bold mb-2">
                    Terdapat kesalahan:
                </h3>


                <ul class="list-disc ml-5 text-sm">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif



        {{-- ===================================================== --}}
        {{-- FORM --}}
        {{-- ===================================================== --}}

        <form
            method="POST"
            action="{{ route('administrasi.registrations.store') }}"
        >

            @csrf



            {{-- ================================================= --}}
            {{-- 1. DATA PASIEN --}}
            {{-- ================================================= --}}

            <section
                class="bg-white
                       rounded-xl
                       shadow
                       p-8
                       mb-6"
            >

                <div class="border-b pb-4 mb-6">

                    <h2 class="text-xl font-bold text-gray-800">
                        1. Data Diri Pasien
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Masukkan identitas pasien yang akan melakukan pemeriksaan.
                    </p>

                </div>



                {{-- NIK --}}

                <div class="mb-5">

                    <label
                        for="nik"
                        class="block
                               text-sm
                               font-semibold
                               text-gray-700
                               mb-2"
                    >
                        NIK
                    </label>


                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik') }}"
                        maxlength="16"
                        class="w-full
                               border
                               border-gray-300
                               rounded-lg
                               px-4
                               py-3
                               focus:ring-2
                               focus:ring-teal-500
                               focus:border-teal-500"
                        placeholder="Masukkan NIK 16 digit"
                        required
                    >


                    <p class="text-xs text-gray-500 mt-1">
                        NIK digunakan sebagai identitas utama pasien.
                    </p>

                </div>



                {{-- NAMA --}}

                <div class="mb-5">

                    <label
                        for="name"
                        class="block
                               text-sm
                               font-semibold
                               text-gray-700
                               mb-2"
                    >
                        Nama Lengkap
                    </label>


                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full
                               border
                               border-gray-300
                               rounded-lg
                               px-4
                               py-3
                               focus:ring-2
                               focus:ring-teal-500
                               focus:border-teal-500"
                        placeholder="Masukkan nama lengkap pasien"
                        required
                    >

                </div>



                {{-- TANGGAL LAHIR + JENIS KELAMIN --}}

                <div
                    class="grid
                           grid-cols-1
                           md:grid-cols-2
                           gap-5
                           mb-5"
                >

                    <div>

                        <label
                            for="birth_date"
                            class="block
                                   text-sm
                                   font-semibold
                                   text-gray-700
                                   mb-2"
                        >
                            Tanggal Lahir
                        </label>


                        <input
                            type="date"
                            id="birth_date"
                            name="birth_date"
                            value="{{ old('birth_date') }}"
                            class="w-full
                                   border
                                   border-gray-300
                                   rounded-lg
                                   px-4
                                   py-3"
                            required
                        >

                    </div>



                    <div>

                        <label
                            for="gender"
                            class="block
                                   text-sm
                                   font-semibold
                                   text-gray-700
                                   mb-2"
                        >
                            Jenis Kelamin
                        </label>


                        <select
                            id="gender"
                            name="gender"
                            class="w-full
                                   border
                                   border-gray-300
                                   rounded-lg
                                   px-4
                                   py-3"
                            required
                        >

                            <option value="">
                                -- Pilih Jenis Kelamin --
                            </option>


                            <option
                                value="Laki-laki"
                                {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}
                            >
                                Laki-laki
                            </option>


                            <option
                                value="Perempuan"
                                {{ old('gender') == 'Perempuan' ? 'selected' : '' }}
                            >
                                Perempuan
                            </option>

                        </select>

                    </div>

                </div>



                {{-- TELEPON --}}

                <div class="mb-5">

                    <label
                        for="phone"
                        class="block
                               text-sm
                               font-semibold
                               text-gray-700
                               mb-2"
                    >
                        Nomor Telepon
                    </label>


                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        class="w-full
                               border
                               border-gray-300
                               rounded-lg
                               px-4
                               py-3"
                        placeholder="Contoh: 081234567890"
                    >

                </div>



                {{-- ALAMAT --}}

                <div class="mb-5">

                    <label
                        for="address"
                        class="block
                               text-sm
                               font-semibold
                               text-gray-700
                               mb-2"
                    >
                        Alamat Lengkap
                    </label>


                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        class="w-full
                               border
                               border-gray-300
                               rounded-lg
                               px-4
                               py-3"
                        placeholder="Masukkan alamat lengkap pasien"
                    >{{ old('address') }}</textarea>

                </div>



                {{-- GOLONGAN DARAH + ALERGI --}}

                <div
                    class="grid
                           grid-cols-1
                           md:grid-cols-2
                           gap-5"
                >

                    <div>

                        <label
                            for="blood_type"
                            class="block
                                   text-sm
                                   font-semibold
                                   text-gray-700
                                   mb-2"
                        >
                            Golongan Darah
                        </label>


                        <select
                            id="blood_type"
                            name="blood_type"
                            class="w-full
                                   border
                                   border-gray-300
                                   rounded-lg
                                   px-4
                                   py-3"
                        >

                            <option value="">
                                -- Pilih Golongan Darah --
                            </option>


                            <option
                                value="A"
                                {{ old('blood_type') == 'A' ? 'selected' : '' }}
                            >
                                A
                            </option>


                            <option
                                value="B"
                                {{ old('blood_type') == 'B' ? 'selected' : '' }}
                            >
                                B
                            </option>


                            <option
                                value="AB"
                                {{ old('blood_type') == 'AB' ? 'selected' : '' }}
                            >
                                AB
                            </option>


                            <option
                                value="O"
                                {{ old('blood_type') == 'O' ? 'selected' : '' }}
                            >
                                O
                            </option>

                        </select>

                    </div>



                    <div>

                        <label
                            for="allergies"
                            class="block
                                   text-sm
                                   font-semibold
                                   text-gray-700
                                   mb-2"
                        >
                            Riwayat Alergi
                        </label>


                        <input
                            type="text"
                            id="allergies"
                            name="allergies"
                            value="{{ old('allergies') }}"
                            class="w-full
                                   border
                                   border-gray-300
                                   rounded-lg
                                   px-4
                                   py-3"
                            placeholder="Contoh: Tidak ada / alergi obat tertentu"
                        >

                    </div>

                </div>

            </section>



            {{-- ================================================= --}}
            {{-- 2. DATA KUNJUNGAN --}}
            {{-- ================================================= --}}

            <section
                class="bg-white
                       rounded-xl
                       shadow
                       p-8
                       mb-6"
            >

                <div class="border-b pb-4 mb-6">

                    <h2 class="text-xl font-bold text-gray-800">
                        2. Data Kunjungan
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Tentukan tujuan pemeriksaan pasien.
                    </p>

                </div>



                {{-- TANGGAL KUNJUNGAN --}}

                <div class="mb-5">

                    <label
                        for="visit_date"
                        class="block
                               text-sm
                               font-semibold
                               text-gray-700
                               mb-2"
                    >
                        Tanggal Kunjungan
                    </label>


                    <input
                        type="date"
                        id="visit_date"
                        name="visit_date"
                        value="{{ old('visit_date', date('Y-m-d')) }}"
                        class="w-full
                               border
                               border-gray-300
                               rounded-lg
                               px-4
                               py-3"
                        required
                    >

                </div>



                {{-- DOKTER / POLI --}}

                <div class="mb-5">

                    <label
                        for="doctor_id"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Poli / Dokter Tujuan
                    </label>

                    <select
                        id="doctor_id"
                        name="doctor_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        required
                    >
                        <option value="">-- Pilih Poli / Dokter --</option>

                        @foreach ($doctorSchedules as $schedule)
                            <option
                                value="{{ $schedule->doctor_id }}"
                                {{ old('doctor_id') == $schedule->doctor_id ? 'selected' : '' }}
                            >
                                {{ $schedule->doctor->name }}
                                -
                                {{ ucfirst(str_replace('-', ' ', $schedule->doctor->specialization)) }}
                                ({{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }})
                            </option>
                        @endforeach
                    </select>

                    <p id="doctor-schedule-info" class="text-xs text-gray-500 mt-2">
                        Pilihan dokter mengikuti jadwal praktik pada tanggal kunjungan.
                    </p>

                </div>



                {{-- KELUHAN --}}

                <div class="mb-5">

                    <label
                        for="complaint"
                        class="block
                               text-sm
                               font-semibold
                               text-gray-700
                               mb-2"
                    >
                        Keluhan Utama
                    </label>


                    <textarea
                        id="complaint"
                        name="complaint"
                        rows="5"
                        class="w-full
                               border
                               border-gray-300
                               rounded-lg
                               px-4
                               py-3"
                        placeholder="Tuliskan keluhan utama pasien secara singkat dan jelas..."
                        required
                    >{{ old('complaint') }}</textarea>


                    <p class="text-xs text-gray-500 mt-1">

                        Keluhan ini akan diteruskan kepada
                        perawat dan dokter.

                    </p>

                </div>



                {{-- CATATAN ADMINISTRASI --}}

                <div>

                    <label
                        for="notes"
                        class="block
                               text-sm
                               font-semibold
                               text-gray-700
                               mb-2"
                    >
                        Catatan Administrasi
                    </label>


                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        class="w-full
                               border
                               border-gray-300
                               rounded-lg
                               px-4
                               py-3"
                        placeholder="Catatan tambahan jika diperlukan..."
                    >{{ old('notes') }}</textarea>

                </div>

            </section>



            {{-- ================================================= --}}
            {{-- INFORMASI PENDAFTARAN --}}
            {{-- ================================================= --}}

            <section
                class="bg-teal-50
                       border
                       border-teal-200
                       rounded-xl
                       p-6
                       mb-6"
            >

                <h3 class="font-bold text-teal-800 mb-2">

                    Informasi Pendaftaran

                </h3>


                <p class="text-sm text-teal-700">

                    Setelah tombol
                    <strong>Daftarkan Pasien</strong>
                    ditekan, sistem akan membuat data pasien
                    baru sekaligus membuat data kunjungan dan
                    nomor antrean pasien.

                </p>

            </section>



            {{-- ================================================= --}}
            {{-- BUTTON --}}
            {{-- ================================================= --}}

            <div
                class="flex
                       flex-col
                       md:flex-row
                       md:justify-between
                       gap-3"
            >

                {{-- KEMBALI KE DAFTAR KUNJUNGAN --}}

                <a
                    href="{{ route('administrasi.registrations.index') }}"
                    class="inline-flex
                           items-center
                           justify-center
                           px-5
                           py-3
                           rounded-lg
                           border
                           border-gray-300
                           bg-white
                           text-gray-700
                           hover:bg-gray-50
                           font-semibold
                           transition"
                >

                    ← Kembali

                </a>

                {{-- DAFTARKAN PASIEN --}}

                <button
                    type="submit"
                    class="inline-flex
                           items-center
                           justify-center
                           bg-teal-600
                           hover:bg-teal-700
                           text-white
                           px-8
                           py-3
                           rounded-lg
                           font-semibold
                           shadow
                           transition"
                >

                    ✓ Daftarkan Pasien

                </button>

            </div>


        </form>

    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateInput = document.getElementById('visit_date');
        const doctorSelect = document.getElementById('doctor_id');
        const info = document.getElementById('doctor-schedule-info');

        const availableDoctorsUrl = @json(route('administrasi.registrations.available-doctors'));
        const oldDoctorId = @json(old('doctor_id'));

        async function loadDoctors(selectedDoctorId = null) {
            const visitDate = dateInput.value;

            doctorSelect.innerHTML = '<option value="">Memuat dokter...</option>';
            doctorSelect.disabled = true;
            info.textContent = 'Sedang memeriksa jadwal dokter...';

            try {
                const url = new URL(availableDoctorsUrl, window.location.origin);
                url.searchParams.set('visit_date', visitDate);

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil jadwal dokter.');
                }

                const doctors = await response.json();

                doctorSelect.innerHTML = '<option value="">-- Pilih Poli / Dokter --</option>';

                doctors.forEach(function (doctor) {
                    const option = document.createElement('option');

                    option.value = doctor.doctor_id;

                    const specialization = doctor.specialization
                        .replaceAll('-', ' ')
                        .replace(/\b\w/g, char => char.toUpperCase());

                    option.textContent =
                        doctor.doctor_name +
                        ' - ' + specialization +
                        ' (' + doctor.start_time +
                        ' - ' + doctor.end_time + ')';

                    if (String(doctor.doctor_id) === String(selectedDoctorId)) {
                        option.selected = true;
                    }

                    doctorSelect.appendChild(option);
                });

                if (doctors.length === 0) {
                    info.textContent = 'Belum ada dokter yang memiliki jadwal praktik pada tanggal ini.';
                } else {
                    info.textContent = doctors.length + ' jadwal praktik tersedia pada tanggal ini.';
                }

            } catch (error) {
                doctorSelect.innerHTML = '<option value="">Gagal memuat dokter</option>';
                info.textContent = 'Tidak dapat mengambil jadwal dokter. Silakan coba lagi.';
            } finally {
                doctorSelect.disabled = false;
            }
        }

        dateInput.addEventListener('change', function () {
            loadDoctors();
        });

        loadDoctors(oldDoctorId);
    });
    </script>


</body>

</html>