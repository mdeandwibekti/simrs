<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter Umum - SIMRS</title>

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
            background: #0f766e;
            color: white;
            padding: 25px 40px;
        }

        .header h1 {
            margin-bottom: 8px;
        }

        .header p {
            opacity: .9;
        }

        .container {
            max-width: 1250px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .badge {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            background: #ccfbf1;
            color: #115e59;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat {
            background: white;
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .stat h3 {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .stat strong {
            font-size: 30px;
            color: #0f766e;
        }

        .section-title {
            margin-bottom: 15px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-decoration: none;
            color: #1f2937;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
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

        @media(max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .menu {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .stats,
            .menu {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Dashboard Dokter Umum</h1>
    <p>Sistem Informasi Manajemen Rumah Sakit</p>
</div>

<div class="container">

    <div class="welcome">
        <h2>Selamat Datang, Dr. {{ auth()->user()->name }}</h2>
        <p>Kelola pemeriksaan, tindakan, dan pelayanan bedah pasien.</p>

        <span class="badge">🔪 DOKTER SPESIALIS BEDAH</span>
    </div>

    <div class="stats">
        <div class="stat">
            <h3>Total Pasien</h3>
            <strong>0</strong>
        </div>

        <div class="stat">
            <h3>Pemeriksaan Hari Ini</h3>
            <strong>0</strong>
        </div>

        <div class="stat">
            <h3>Tindakan Bedah</h3>
            <strong>0</strong>
        </div>

        <div class="stat">
            <h3>Pasien Operasi</h3>
            <strong>0</strong>
        </div>
    </div>

    <h2 class="section-title">Menu Dokter Bedah</h2>

    <div class="menu">

        <a href="{{ route('dokter.patients.index') }}" class="card">
            <div class="icon">👥</div>
            <h3>Data Pasien</h3>
            <p>Melihat pasien yang ditugaskan kepada dokter bedah.</p>
        </a>

        <a href="{{ route('dokter.patients.index') }}" class="card">
            <div class="icon">🩺</div>
            <h3>Pemeriksaan Bedah</h3>
            <p>Melakukan pemeriksaan pasien dengan indikasi bedah.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">🔪</div>
            <h3>Tindakan Bedah</h3>
            <p>Mencatat tindakan bedah dan prosedur pasien.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">🏥</div>
            <h3>Pra Operasi</h3>
            <p>Melakukan pemeriksaan dan persiapan pasien sebelum operasi.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">🩹</div>
            <h3>Pasca Operasi</h3>
            <p>Monitoring kondisi pasien setelah tindakan operasi.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">📋</div>
            <h3>Rekam Medis</h3>
            <p>Melihat riwayat pemeriksaan dan tindakan bedah.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">💊</div>
            <h3>Resep Obat</h3>
            <p>Membuat resep dan terapi pasca tindakan.</p>
        </a>

        <a href="{{ route('profile.edit') }}" class="card">
            <div class="icon">👨‍⚕️</div>
            <h3>Profil Dokter</h3>
            <p>Melihat dan memperbarui profil dokter.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">📊</div>
            <h3>Laporan Bedah</h3>
            <p>Melihat laporan tindakan dan pemeriksaan bedah.</p>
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