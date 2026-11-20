<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - SIMRS</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e8f5f3, #f7fbfa);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 0;
        }

        .container {
            width: 950px;
            max-width: 95%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .left {
            width: 42%;
            background: linear-gradient(135deg, #087f6b, #0ba88d);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .logo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: white;
            color: #087f6b;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .left h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .left p {
            font-size: 15px;
            line-height: 1.7;
            opacity: 0.95;
        }

        .right {
            width: 58%;
            padding: 45px 55px;
        }

        .right h2 {
            color: #222;
            font-size: 29px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin-bottom: 7px;
        }

        input,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        input:focus,
        select:focus {
            border-color: #0ba88d;
            box-shadow: 0 0 0 3px rgba(11, 168, 141, 0.1);
        }

        select {
            cursor: pointer;
        }

        .error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }

        .role-info {
            background: #eefaf7;
            border-left: 4px solid #0ba88d;
            padding: 10px 12px;
            margin-top: -5px;
            margin-bottom: 18px;
            color: #555;
            font-size: 12px;
            line-height: 1.5;
        }

        /* INFO SPESIALISASI */
        .specialization-info {
            background: #f0f8ff;
            border-left: 4px solid #087f6b;
            padding: 10px 12px;
            margin-top: -5px;
            margin-bottom: 18px;
            color: #555;
            font-size: 12px;
            line-height: 1.5;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #087f6b;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #066b5a;
        }

        .login {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 14px;
        }

        .login a {
            color: #087f6b;
            font-weight: bold;
            text-decoration: none;
        }

        .login a:hover {
            text-decoration: underline;
        }

        /* SPESIALISASI DISEMBUNYIKAN */
        #specialization-wrapper {
            display: none;
        }

        @media (max-width: 700px) {

            .container {
                flex-direction: column;
            }

            .left,
            .right {
                width: 100%;
            }

            .left {
                padding: 35px;
            }

            .right {
                padding: 35px 25px;
            }
        }

    </style>
</head>

<body>

<div class="container">

    <!-- BAGIAN KIRI -->
    <div class="left">

        <div class="logo">
            +
        </div>

        <h1>SIMRS</h1>

        <p>
            Sistem Informasi Manajemen Rumah Sakit
            untuk membantu pengelolaan pelayanan
            kesehatan secara terintegrasi.
        </p>

    </div>


    <!-- BAGIAN REGISTER -->
    <div class="right">

        <h2>Buat Akun</h2>

        <p class="subtitle">
            Daftarkan akun untuk mengakses sistem SIMRS
        </p>


        <form method="POST" action="{{ route('register') }}">

            @csrf


            <!-- NAMA -->
            <div class="form-group">

                <label for="name">
                    Nama Lengkap
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                >

                @error('name')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- EMAIL -->
            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    placeholder="contoh@email.com"
                >

                @error('email')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- ROLE -->
            <div class="form-group">

                <label for="role">
                    Role / Jabatan
                </label>

                <select
                    id="role"
                    name="role"
                    required
                >

                    <option value="">
                        -- Pilih Role --
                    </option>

                    <option
                        value="admin"
                        {{ old('role') == 'admin' ? 'selected' : '' }}
                    >
                        Admin
                    </option>

                    <option
                        value="dokter"
                        {{ old('role') == 'dokter' ? 'selected' : '' }}
                    >
                        Dokter
                    </option>

                    <option
                        value="perawat"
                        {{ old('role') == 'perawat' ? 'selected' : '' }}
                    >
                        Perawat
                    </option>

                    <option
                        value="farmasi"
                        {{ old('role') == 'farmasi' ? 'selected' : '' }}
                    >
                        Farmasi
                    </option>

                    <option
                        value="administrasi"
                        {{ old('role') == 'administrasi' ? 'selected' : '' }}
                    >
                        administrasi
                    </option>

                </select>

                @error('role')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- SPESIALISASI DOKTER -->
            <div
                class="form-group"
                id="specialization-wrapper"
            >

                <label for="specialization">
                    Spesialisasi Dokter
                </label>

                <select
                    id="specialization"
                    name="specialization"
                >

                    <option value="">
                        -- Pilih Spesialisasi --
                    </option>

                    <option
                        value="umum"
                        {{ old('specialization') == 'umum' ? 'selected' : '' }}
                    >
                        Dokter Umum
                    </option>

                    <option
                        value="anak"
                        {{ old('specialization') == 'anak' ? 'selected' : '' }}
                    >
                        Dokter Anak
                    </option>

                    <option
                        value="penyakit-dalam"
                        {{ old('specialization') == 'penyakit-dalam' ? 'selected' : '' }}
                    >
                        Penyakit Dalam
                    </option>

                    <option
                        value="bedah"
                        {{ old('specialization') == 'bedah' ? 'selected' : '' }}
                    >
                        Bedah
                    </option>

                    <option
                        value="jantung"
                        {{ old('specialization') == 'jantung' ? 'selected' : '' }}
                    >
                        Jantung
                    </option>

                    <option
                        value="mata"
                        {{ old('specialization') == 'mata' ? 'selected' : '' }}
                    >
                        Mata
                    </option>

                    <option
                        value="gigi"
                        {{ old('specialization') == 'gigi' ? 'selected' : '' }}
                    >
                        Gigi
                    </option>

                    <option
                        value="kandungan"
                        {{ old('specialization') == 'kandungan' ? 'selected' : '' }}
                    >
                        Kandungan
                    </option>

                </select>

                @error('specialization')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- INFO ROLE -->
            <div class="role-info">
                Pilih role sesuai dengan akun yang akan digunakan.
                Setiap role memiliki halaman dan hak akses yang berbeda.
            </div>


            <!-- INFO SPESIALISASI -->
            <div
                class="specialization-info"
                id="specialization-info"
                style="display: none;"
            >
                <strong>Informasi:</strong>
                Spesialisasi dokter akan menentukan dashboard
                dan halaman pelayanan yang dapat digunakan.
            </div>


            <!-- PASSWORD -->
            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Masukkan password"
                >

                @error('password')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- KONFIRMASI PASSWORD -->
            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                >

            </div>


            <!-- REGISTER -->
            <button type="submit" class="btn">
                Daftar Akun
            </button>

        </form>


        <!-- LOGIN -->
        <div class="login">

            Sudah memiliki akun?

            <a href="{{ route('login') }}">
                Login sekarang
            </a>

        </div>

    </div>

</div>


<!-- JAVASCRIPT SPESIALISASI -->
<script>

    const roleSelect = document.getElementById('role');

    const specializationWrapper =
        document.getElementById('specialization-wrapper');

    const specializationSelect =
        document.getElementById('specialization');

    const specializationInfo =
        document.getElementById('specialization-info');


    function toggleSpecialization() {

        if (roleSelect.value === 'dokter') {

            // Tampilkan pilihan spesialisasi
            specializationWrapper.style.display = 'block';

            specializationInfo.style.display = 'block';

            // Wajib diisi untuk dokter
            specializationSelect.required = true;

        } else {

            // Sembunyikan pilihan spesialisasi
            specializationWrapper.style.display = 'none';

            specializationInfo.style.display = 'none';

            // Tidak wajib
            specializationSelect.required = false;

            // Kosongkan pilihan
            specializationSelect.value = '';

        }

    }


    // Ketika role berubah
    roleSelect.addEventListener(
        'change',
        toggleSpecialization
    );


    // Jalankan saat halaman pertama kali dibuka
    // agar old('role') tetap bekerja ketika validasi gagal
    toggleSpecialization();

</script>

</body>
</html>