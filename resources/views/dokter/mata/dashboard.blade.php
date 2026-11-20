<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter Mata - SIMRS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1f2937;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 25px 40px;
        }

        .container {
            max-width: 1250px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .welcome,
        .stat,
        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .welcome {
            padding: 25px;
            margin-bottom: 25px;
        }

        .badge {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat {
            padding: 22px;
        }

        .stat h3 {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat strong {
            color: #2563eb;
            font-size: 30px;
        }

        .section-title {
            margin-bottom: 15px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 20px;
        }

        .card {
            padding: 25px;
            text-decoration: none;
            color: #1f2937;
            transition: .2s;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .card h3 {
            margin-bottom: 8px;
        }

        .card p {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
        }

        .logout {
            margin-top: 30px;
        }

        .logout button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            cursor: pointer;
        }

        @media(max-width:900px) {
            .stats,
            .menu {
                grid-template-columns: repeat(2,1fr);
            }
        }

        @media(max-width:600px) {
            .stats,
            .menu {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Dashboard Dokter Mata</h1>
    <p>Sistem Informasi Manajemen Rumah Sakit</p>
</div>

<div class="container">

    <div class="welcome">
        <h2>Selamat Datang, Dr. {{ auth()->user()->name }}</h2>
        <p>Kelola pemeriksaan dan perawatan kesehatan mata pasien.</p>
        <span class="badge">👁️ SPESIALIS MATA</span>
    </div>

    <div class="stats">
        <div class="stat">
            <h3>Pasien Mata</h3>
            <strong>0</strong>
        </div>

        <div class="stat">
            <h3>Pemeriksaan Hari Ini</h3>
            <strong>0</strong>
        </div>

        <div class="stat">
            <h3>Kontrol Pasien</h3>
            <strong>0</strong>
        </div>

        <div class="stat">
            <h3>Tindakan</h3>
            <strong>0</strong>
        </div>
    </div>

    <h2 class="section-title">Menu Dokter Mata</h2>

    <div class="menu">

        <a href="{{ route('dokter.patients.index') }}" class="card">
            <div class="icon">👥</div>
            <h3>Data Pasien</h3>
            <p>Mengelola data pasien mata.</p>
        </a>

        <a href="{{ route('dokter.patients.index') }}" class="card">
            <div class="icon">👁️</div>
            <h3>Pemeriksaan Mata</h3>
            <p>Melakukan pemeriksaan mata pasien.</p>
        </a>

        <a href="{{ route('dokter.patients.index') }}" class="card">
            <div class="icon">📋</div>
            <h3>Rekam Medis</h3>
            <p>Melihat riwayat pemeriksaan pasien.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">🔎</div>
            <h3>Pemeriksaan Penglihatan</h3>
            <p>Mencatat pemeriksaan ketajaman penglihatan.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">📏</div>
            <h3>Tekanan Intraokular</h3>
            <p>Mencatat hasil pemeriksaan tekanan bola mata.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">💊</div>
            <h3>Resep Obat</h3>
            <p>Mengelola resep obat mata.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">📅</div>
            <h3>Jadwal Kontrol</h3>
            <p>Mengelola jadwal kontrol pasien.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">📊</div>
            <h3>Laporan Pemeriksaan</h3>
            <p>Melihat laporan pemeriksaan mata.</p>
        </a>

        <a href="{{ route('profile.edit') }}" class="card">
            <div class="icon">👨‍⚕️</div>
            <h3>Profil Dokter</h3>
            <p>Kelola profil dokter.</p>
        </a>

    </div>

    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

</div>

</body>
</html>