<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SIMRS</title>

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
        }

        .container {
            width: 900px;
            max-width: 95%;
            min-height: 550px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        /* =========================
           BAGIAN KIRI
        ========================= */

        .left {
            width: 45%;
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

        /* =========================
           BAGIAN KANAN
        ========================= */

        .right {
            width: 55%;
            padding: 55px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
            color: #222;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #0ba88d;
            box-shadow: 0 0 0 3px rgba(11, 168, 141, 0.1);
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        /* =========================
           LUPA PASSWORD
        ========================= */

        .forgot {
            text-align: right;
            margin-top: -10px;
            margin-bottom: 22px;
        }

        .forgot a {
            color: #087f6b;
            font-size: 13px;
            text-decoration: none;
        }

        .forgot a:hover {
            text-decoration: underline;
        }

        /* =========================
           BUTTON LOGIN
        ========================= */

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
            transition: 0.3s;
        }

        .btn:hover {
            background: #066b5a;
        }

        /* =========================
           REGISTER
        ========================= */

        .register {
            text-align: center;
            margin-top: 25px;
            color: #777;
            font-size: 14px;
        }

        .register a {
            color: #087f6b;
            font-weight: bold;
            text-decoration: none;
        }

        .register a:hover {
            text-decoration: underline;
        }

        /* =========================
           SESSION STATUS
        ========================= */

        .session-status {
            background: #d1e7dd;
            color: #0f5132;
            padding: 10px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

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
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- =========================
         BAGIAN KIRI
    ========================== -->

    <div class="left">

        <div class="logo">
            +
        </div>

        <h1>SIMRS</h1>

        <p>
            Sistem Informasi Manajemen Rumah Sakit
            untuk mendukung pelayanan kesehatan
            yang cepat, terintegrasi, dan efisien.
        </p>

    </div>


    <!-- =========================
         BAGIAN KANAN / LOGIN
    ========================== -->

    <div class="right">

        <h2>Selamat Datang</h2>

        <p class="subtitle">
            Silakan masuk ke akun SIMRS Anda
        </p>


        <!-- PESAN STATUS -->

        @if (session('status'))

            <div class="session-status">
                {{ session('status') }}
            </div>

        @endif


        <!-- ERROR LOGIN -->

        @if ($errors->any())

            <div class="session-status"
                 style="background:#f8d7da; color:#842029;">

                Email atau password yang dimasukkan tidak sesuai.

            </div>

        @endif


        <!-- =========================
             FORM LOGIN
        ========================== -->

        <form method="POST" action="/login">

            @csrf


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
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan email Anda"
                >

                @error('email')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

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
                    autocomplete="current-password"
                    placeholder="Masukkan password Anda"
                >

                @error('password')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <!-- LUPA PASSWORD -->

            @if (Route::has('password.request'))

                <div class="forgot">

                    <a href="{{ route('password.request') }}">
                        Lupa password?
                    </a>

                </div>

            @endif


            <!-- TOMBOL LOGIN -->

            <button
                type="submit"
                class="btn"
            >
                Masuk
            </button>

        </form>


        <!-- =========================
             LINK REGISTER
        ========================== -->

        <div class="register">

            Belum memiliki akun?

            <a href="/register">
                Daftar sekarang
            </a>

        </div>

    </div>

</div>

</body>
</html>