<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Dokter') | SIMRS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #087f83;
            --primary-dark: #06666a;
            --primary-light: #e7f5f4;
            --sidebar: #ffffff;
            --background: #f4f8f9;
            --text: #233b46;
            --muted: #84949d;
            --border: #eaf0f2;
            --success: #15966b;
            --shadow: 0 5px 25px rgba(31, 72, 82, .055);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 14px;
        }

        button, input, select, textarea {
            font-family: inherit;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 255px;
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            padding: 25px 17px;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: .25s;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            border-bottom: 1px solid var(--border);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: var(--primary);
            color: white;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .brand h2 {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -.7px;
        }

        .brand p {
            font-size: 10px;
            color: var(--muted);
            margin-top: 4px;
        }

        .menu-label {
            color: #a2afb5;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            padding: 25px 12px 12px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            color: #71838b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border-radius: 10px;
            transition: .2s;
        }

        .nav-link i {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        .nav-link:hover {
            background: #f1f8f8;
            color: var(--primary);
        }

        .nav-link.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 17px;
        }

        .doctor-mini {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px;
            margin-bottom: 12px;
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #dff2ef;
            color: var(--primary);
            font-weight: 800;
            font-size: 15px;
        }

        .doctor-mini strong {
            display: block;
            font-size: 12px;
            max-width: 145px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .doctor-mini small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            border: none;
            background: transparent;
            padding: 12px 14px;
            border-radius: 10px;
            color: #d45b5b;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
        }

        .logout-btn:hover {
            background: #fff1f1;
        }

        .main-area {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar h3 {
            font-size: 15px;
            font-weight: 700;
        }

        .topbar small {
            color: var(--muted);
            font-size: 11px;
            display: block;
            margin-top: 4px;
        }

        .topbar-date {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #71838b;
            font-size: 12px;
            background: #f7f9fa;
            padding: 10px 14px;
            border-radius: 9px;
        }

        .mobile-toggle {
            display: none;
            border: none;
            background: var(--primary-light);
            color: var(--primary);
            width: 38px;
            height: 38px;
            border-radius: 9px;
            cursor: pointer;
        }

        .content {
            max-width: 1500px;
            padding: 32px 35px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
            color: #203e49;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
            line-height: 1.6;
            font-size: 13px;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            color: #13734f;
            background: #e8f8ef;
            border: 1px solid #c9edda;
        }

        .alert-error {
            color: #a43e3e;
            background: #fff0f0;
            border: 1px solid #f4d1d1;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 23px;
            box-shadow: var(--shadow);
            margin-bottom: 22px;
        }

        .content-card h2 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            text-align: left;
            color: #81939a;
            background: #f8fafb;
            padding: 14px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf1f3;
            font-size: 12px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-light {
            background: #eff5f6;
            color: #527078;
        }

        .footer {
            padding: 20px 35px;
            color: #a0adb2;
            font-size: 11px;
            text-align: center;
        }

        .overlay {
            display: none;
        }

        @media(max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-area {
                margin-left: 0;
            }

            .mobile-toggle {
                display: grid;
                place-items: center;
            }

            .overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 35, 40, .4);
                z-index: 90;
            }

            .content {
                padding: 25px 20px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media(max-width: 550px) {
            .topbar-date {
                display: none;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .content-card {
                padding: 17px;
            }
        }

        @stack('styles')
    </style>
</head>
<body>

@php
    $currentRoute = request()->route()->getName();
    $doctorName = auth()->user()->name ?? 'Dokter';
    $initial = strtoupper(substr($doctorName, 0, 1));
@endphp

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-hospital"></i>
        </div>
        <div>
            <h2>SIMRS</h2>
            <p>Hospital Management System</p>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    
    <nav class="nav-menu">
        @php
            $user = auth()->user();

            $dashboardRoute = $user->role === 'dokter_rawat_inap'
                ? 'dokter_rawat_inap.dashboard'
                : 'dokter.' . $user->specialization . '.dashboard';
        @endphp

        <a href="{{ route($dashboardRoute) }}"
        class="nav-link {{ str_ends_with($currentRoute, '.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i>
            Dashboard
        </a>

        @if ($user->role === 'dokter_rawat_inap')
            <a href="{{ route('dokter_rawat_inap.dashboard') }}"
            class="nav-link {{ str_starts_with($currentRoute, 'dokter_rawat_inap.') ? 'active' : '' }}">
                <i class="fas fa-bed"></i>
                Pasien Rawat Inap
            </a>
        @else
            <a href="{{ route('dokter.patients.index') }}"
            class="nav-link {{ $currentRoute === 'dokter.patients.index' || $currentRoute === 'dokter.patients.show' ? 'active' : '' }}">
                <i class="fas fa-user-injured"></i>
                Pasien Saya
            </a>

            <a href="{{ route('dokter.patients.results') }}"
            class="nav-link {{ $currentRoute === 'dokter.patients.results' ? 'active' : '' }}">
                <i class="fas fa-file-medical"></i>
                Hasil Pemeriksaan
            </a>
        @endif
    </nav>


    <div class="menu-label">AKUN</div>

    <nav class="nav-menu">
        <a href="{{ route('profile.edit') }}"
           class="nav-link {{ str_starts_with($currentRoute, 'profile.') ? 'active' : '' }}">
            <i class="fas fa-user-cog"></i>
            Profil Saya
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="doctor-mini">
            <div class="avatar">{{ $initial }}</div>
            <div>
                <strong>{{ $doctorName }}</strong>
                <small>Dokter SIMRS</small>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Keluar dari sistem
            </button>
        </form>
    </div>
</aside>

<div class="main-area">

    <header class="topbar">
        <div class="topbar-left">
            <button class="mobile-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h3>@yield('topbar-title', 'Panel Dokter')</h3>
                <small>Sistem Informasi Manajemen Rumah Sakit</small>
            </div>
        </div>

        <div class="topbar-date">
            <i class="far fa-calendar-alt"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </header>

    <main class="content">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="margin:8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="page-heading">
            @yield('page-heading')
        </div>

        @yield('content')

    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} SIMRS. Sistem Informasi Manajemen Rumah Sakit.
    </footer>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
</script>

@stack('scripts')

</body>
</html>
