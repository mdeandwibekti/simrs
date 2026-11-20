<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Administrasi - SIMRS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f9;
            color: #1f2937;
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            background: linear-gradient(135deg, #0f766e, #0d9488);
            color: white;
            padding: 24px 40px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .header-content {
            max-width: 1200px;
            margin: auto;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;

            background: rgba(255, 255, 255, 0.18);

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 24px;
        }

        .brand-text h1 {
            font-size: 25px;
            margin-bottom: 3px;
        }

        .brand-text p {
            font-size: 13px;
            opacity: 0.9;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;

            border-radius: 50%;

            background: white;
            color: #0f766e;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
        }

        .user-info {
            text-align: right;
        }

        .user-info strong {
            display: block;
            font-size: 14px;
        }

        .user-info span {
            font-size: 12px;
            opacity: 0.85;
        }


        /* =========================
           CONTAINER
        ========================= */

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px 20px 40px;
        }


        /* =========================
           WELCOME
        ========================= */

        .welcome {
            background: white;

            padding: 26px 28px;

            border-radius: 14px;

            margin-bottom: 25px;

            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);

            border-left: 5px solid #0f766e;
        }

        .welcome h2 {
            color: #0f766e;
            font-size: 22px;
            margin-bottom: 7px;
        }

        .welcome p {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }


        /* =========================
           SECTION HEADER
        ========================= */

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 15px;
        }

        .section-header h2 {
            font-size: 19px;
            color: #1f2937;
        }

        .section-header p {
            color: #6b7280;
            font-size: 13px;
            margin-top: 4px;
        }


        /* =========================
           STATISTICS
        ========================= */

        .stats {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 32px;
        }

        .stat-card {
            background: white;

            padding: 21px;

            border-radius: 14px;

            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);

            position: relative;

            overflow: hidden;

            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);

            box-shadow: 0 7px 18px rgba(0, 0, 0, 0.09);
        }

        .stat-card::after {
            content: "";

            position: absolute;

            width: 65px;
            height: 65px;

            border-radius: 50%;

            background: rgba(15, 118, 110, 0.07);

            right: -20px;
            bottom: -20px;
        }

        .stat-top {
            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 15px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;

            border-radius: 10px;

            background: #e6f5f3;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 20px;
        }

        .stat-label {
            color: #6b7280;

            font-size: 13px;

            font-weight: 600;
        }

        .stat-number {
            font-size: 30px;

            font-weight: bold;

            color: #0f766e;

            margin-top: 5px;
        }


        /* =========================
           MENU
        ========================= */

        .menu-section {
            margin-top: 5px;
        }

        .menu {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 18px;
        }

        .menu-card {
            background: white;

            padding: 22px;

            border-radius: 14px;

            text-decoration: none;

            color: #333;

            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);

            transition: all 0.2s ease;

            border: 1px solid #eef2f2;

            position: relative;

            min-height: 175px;

            display: flex;

            flex-direction: column;
        }

        .menu-card:hover {
            transform: translateY(-4px);

            border-color: #b8ded9;

            box-shadow: 0 9px 22px rgba(0, 0, 0, 0.09);
        }

        .menu-icon {
            width: 46px;
            height: 46px;

            background: #e6f5f3;

            border-radius: 11px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;

            margin-bottom: 16px;
        }

        .menu-card h3 {
            color: #0f766e;

            font-size: 16px;

            margin-bottom: 8px;
        }

        .menu-card p {
            color: #6b7280;

            font-size: 13px;

            line-height: 1.6;

            flex: 1;
        }

        .menu-arrow {
            color: #0f766e;

            font-size: 18px;

            align-self: flex-end;

            margin-top: 10px;
        }


        /* =========================
           INFO
        ========================= */

        .info-box {
            margin-top: 25px;

            background: #ecfdf5;

            border: 1px solid #c7eee4;

            border-radius: 12px;

            padding: 18px 20px;

            display: flex;

            align-items: flex-start;

            gap: 12px;
        }

        .info-icon {
            font-size: 20px;
        }

        .info-box h4 {
            color: #0f766e;

            margin-bottom: 4px;

            font-size: 14px;
        }

        .info-box p {
            color: #4b5563;

            font-size: 13px;

            line-height: 1.5;
        }


        /* =========================
           LOGOUT
        ========================= */

        .logout {
            margin-top: 30px;

            display: flex;

            justify-content: flex-end;
        }

        .logout button {
            background: white;

            color: #dc2626;

            border: 1px solid #fecaca;

            padding: 10px 18px;

            border-radius: 8px;

            cursor: pointer;

            font-size: 13px;

            font-weight: 600;

            transition: 0.2s;
        }

        .logout button:hover {
            background: #fef2f2;

            border-color: #fca5a5;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1000px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .menu {
                grid-template-columns: repeat(2, 1fr);
            }

            .header-content {
                align-items: flex-start;
            }
        }


        @media (max-width: 650px) {

            .header {
                padding: 20px;
            }

            .header-content {
                flex-direction: column;

                gap: 15px;
            }

            .header-user {
                width: 100%;
            }

            .user-info {
                text-align: left;
            }

            .container {
                padding: 20px 15px 30px;
            }

            .stats,
            .menu {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 19px;
            }
        }
    </style>
</head>


<body>


    <!-- =========================
         HEADER
    ========================= -->

    <div class="header">

        <div class="header-content">


            <div class="brand">

                <div class="brand-icon">
                    🏥
                </div>

                <div class="brand-text">

                    <h1>
                        SIMRS
                    </h1>

                    <p>
                        Sistem Informasi Manajemen Rumah Sakit
                    </p>

                </div>

            </div>


            <div class="header-user">

                <div class="user-info">

                    <strong>
                        {{ auth()->user()->name }}
                    </strong>

                    <span>
                        Petugas Administrasi
                    </span>

                </div>

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>


        </div>

    </div>



    <!-- =========================
         CONTENT
    ========================= -->

    <div class="container">


        <!-- WELCOME -->

        <div class="welcome">

            <h2>
                Selamat Datang, {{ auth()->user()->name }} 👋
            </h2>

            <p>
                Kelola pendaftaran pasien dan kunjungan dengan mudah
                melalui sistem administrasi SIMRS.
            </p>

        </div>



        <!-- =========================
             STATISTICS
        ========================= -->

        <div class="section-header">

            <div>

                <h2>
                    Ringkasan Pelayanan
                </h2>

                <p>
                    Informasi aktivitas pelayanan pasien.
                </p>

            </div>

        </div>


        <div class="stats">


            <!-- TOTAL PASIEN -->

            <div class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Total Pasien
                    </span>

                    <div class="stat-icon">
                        👥
                    </div>

                </div>

                <div class="stat-number">
                    {{ $totalPatients ?? 0 }}
                </div>

            </div>


            <!-- KUNJUNGAN -->

            <div class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Kunjungan Hari Ini
                    </span>

                    <div class="stat-icon">
                        📅
                    </div>

                </div>

                <div class="stat-number">
                    {{ $todayVisitsCount ?? 0 }}
                </div>

            </div>


            <!-- PERAWAT -->

            <div class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Menunggu Perawat
                    </span>

                    <div class="stat-icon">
                        🩺
                    </div>

                </div>

                <div class="stat-number">
                    {{ $waitingNurseCount ?? 0 }}
                </div>

            </div>


            <!-- SELESAI -->

            <div class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Kunjungan Selesai
                    </span>

                    <div class="stat-icon">
                        ✅
                    </div>

                </div>

                <div class="stat-number">
                    {{ $completedVisitsCount ?? 0 }}
                </div>

            </div>


        </div>



        <!-- =========================
             MENU ADMINISTRASI
        ========================= -->

        <div class="menu-section">

            <div class="section-header">

                <div>

                    <h2>
                        Menu Administrasi
                    </h2>

                    <p>
                        Akses fitur utama pengelolaan pasien dan kunjungan.
                    </p>

                </div>

            </div>


            <div class="menu">


                <!-- DATA PASIEN -->

                <a
                    href="{{ route('administrasi.patients.index') }}"
                    class="menu-card"
                >

                    <div class="menu-icon">
                        👥
                    </div>

                    <h3>
                        Data Pasien
                    </h3>

                    <p>
                        Melihat dan mengelola data identitas pasien
                        yang terdaftar dalam sistem.
                    </p>

                    <div class="menu-arrow">
                        →
                    </div>

                </a>



                <!-- PENDAFTARAN -->

                <a
                    href="{{ route('administrasi.registrations.create') }}"
                    class="menu-card"
                >

                    <div class="menu-icon">
                        📝
                    </div>

                    <h3>
                        Pendaftaran Pasien
                    </h3>

                    <p>
                        Mendaftarkan pasien baru atau pasien lama
                        untuk mendapatkan pelayanan dokter.
                    </p>

                    <div class="menu-arrow">
                        →
                    </div>

                </a>



                <!-- KUNJUNGAN -->

                <a
                    href="{{ route('administrasi.registrations.index') }}"
                    class="menu-card"
                >

                    <div class="menu-icon">
                        📋
                    </div>

                    <h3>
                        Daftar Kunjungan
                    </h3>

                    <p>
                        Melihat status perjalanan kunjungan pasien
                        dari administrasi hingga pelayanan farmasi.
                    </p>

                    <div class="menu-arrow">
                        →
                    </div>

                </a>



                <!-- ANTREAN -->

                <a
                    href="#"
                    class="menu-card"
                >

                    <div class="menu-icon">
                        🎫
                    </div>

                    <h3>
                        Antrean Pasien
                    </h3>

                    <p>
                        Melihat antrean pasien berdasarkan
                        dokter atau poli yang dituju.
                    </p>

                    <div class="menu-arrow">
                        →
                    </div>

                </a>


            </div>

        </div>



        <!-- =========================
             INFORMATION
        ========================= -->

        <div class="info-box">

            <div class="info-icon">
                ℹ️
            </div>

            <div>

                <h4>
                    Informasi Administrasi
                </h4>

                <p>
                    Pastikan data pasien dan dokter tujuan telah sesuai
                    sebelum pendaftaran kunjungan disimpan.
                    Setelah pendaftaran selesai, pasien akan diteruskan
                    ke tahap pemeriksaan awal oleh perawat.
                </p>

            </div>

        </div>



        <!-- =========================
             LOGOUT
        ========================= -->

        <div class="logout">

            <form
                method="POST"
                action="{{ route('logout') }}"
            >

                @csrf

                <button type="submit">
                    Keluar dari Sistem
                </button>

            </form>

        </div>


    </div>

</body>

</html>