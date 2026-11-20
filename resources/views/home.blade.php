<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMRS - Sistem Informasi Manajemen Rumah Sakit</title>

    <!-- Menggunakan font Google modern (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            /* Background gradasi biru lembut khas medis */
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            color: #334155;
        }

        .container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            width: 100%;
            max-width: 420px; /* Diubah menjadi max-width agar responsif di HP */
            box-shadow: 0 10px 25px rgba(2, 132, 199, 0.1);
            border: 1px solid #f1f5f9;
        }

        /* Tambahan Icon Medis Sederhana */
        .icon-box {
            background: #e0f2fe;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #30a28b;
        }

        .icon-box svg {
            width: 35px;
            height: 35px;
        }

        h1 {
            color: #0f172a;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        h2 {
            color: #1b976e; /* Warna biru tema utama */
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        p {
            color: #1f875a;
            font-size: 0.95rem;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 14px 25px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-login {
            background: #1f875a;
            color: white;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.2);
        }

        .btn-login:hover {
            background: #1b976e;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(2, 132, 199, 0.3);
        }

        .btn-register {
            background: #ffffff;
            color: #0ea5e9;
            border: 2px solid #e0f2fe;
        }

        .btn-register:hover {
            background: #f8fafc;
            border-color: #1f875a;
            color: #1b976e;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">
        
        <!-- Icon Rumah Sakit/Plus -->
        <div class="icon-box">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
        </div>

        <h1>SIMRS</h1>
        <h2>Sistem Informasi Manajemen Rumah Sakit</h2>

        <p>Silakan login untuk mengakses sistem atau daftar jika belum memiliki akun.</p>

        <div class="button-group">
            <a href="{{ route('login') }}" class="btn btn-login">
                Login ke Sistem
            </a>

            <a href="{{ route('register') }}" class="btn btn-register">
                Register Akun Baru
            </a>
        </div>

    </div>

</div>

</body>
</html>