
@extends('layouts.dokter')

@section('title', 'Dashboard Dokter')
@section('topbar-title', 'Dashboard Dokter')

@section('page-heading')
    <div class="dashboard-heading">
        <div>
            <h1>Dashboard Pelayanan Dokter</h1>
            <p>Kelola antrean, pemeriksaan, dan pelayanan pasien Anda.</p>
        </div>
        <span class="specialization-badge">
            <i class="fas fa-user-md"></i>
            {{ $specialization['label'] }}
        </span>
    </div>
@endsection

@section('content')

{{-- WELCOME --}}
<div class="doctor-hero">
    <div class="hero-content">
        <span class="hero-eyebrow">SISTEM INFORMASI MANAJEMEN RUMAH SAKIT</span>
        <h2>Selamat datang, Dr. {{ $doctor->name }}</h2>
        <p>{{ $specialization['description'] }}</p>
        <div class="hero-date">
            <i class="far fa-calendar-alt"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
    <div class="hero-icon">
        <i class="fas fa-user-doctor"></i>
    </div>
</div>

{{-- JADWAL PRAKTIK DOKTER --}}
<div class="content-card mb-6">
    <div class="section-header">
        <div>
            <h2>
                <i class="fas fa-calendar-alt"></i>
                Jadwal Praktik Saya
            </h2>
            <p>Jadwal praktik yang telah ditetapkan oleh Admin.</p>
        </div>
    </div>

    @if($doctorSchedules->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-calendar-times"></i>
            </div>
            <h3>Belum Ada Jadwal Praktik</h3>
            <p>Jadwal praktik Anda belum tersedia. Silakan hubungi Admin.</p>
        </div>
    @else
        <div class="table-wrapper">
            <table class="doctor-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($doctorSchedules as $schedule)
                        <tr>
                            <td>
                                {{ $schedule->schedule_date->translatedFormat('l, d F Y') }}
                            </td>
                            <td>{{ substr($schedule->start_time, 0, 5) }}</td>
                            <td>{{ substr($schedule->end_time, 0, 5) }}</td>
                            <td>{{ $schedule->notes ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- STATISTIK --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon icon-blue">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <p>Total Pasien</p>
            <h3>{{ number_format($totalPatients) }}</h3>
            <span>Pasien yang pernah ditugaskan</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-green">
            <i class="fas fa-stethoscope"></i>
        </div>
        <div>
            <p>Pemeriksaan Hari Ini</p>
            <h3>{{ number_format($todayExaminations) }}</h3>
            <span>Pemeriksaan yang tersimpan</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-orange">
            <i class="fas fa-clock"></i>
        </div>
        <div>
            <p>Pasien Menunggu</p>
            <h3>{{ number_format($waitingPatients) }}</h3>
            <span>Menunggu pemeriksaan dokter</span>
        </div>
    </div>
</div>

{{-- ANTREAN --}}
<div class="content-card queue-card">
    <div class="section-header">
        <div>
            <h2><i class="fas fa-clipboard-list"></i> Antrean Pasien Hari Ini</h2>
            <p>Pasien yang ditugaskan kepada Anda setelah pemeriksaan awal perawat.</p>
        </div>
        <a href="{{ route('dokter.patients.index') }}" class="btn btn-primary">
            <i class="fas fa-users"></i> Semua Pasien
        </a>
    </div>

    @if($visits->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>Belum Ada Antrean Pasien</h3>
            <p>
                Pasien akan muncul di sini setelah administrasi mendaftarkan
                pasien kepada Anda dan proses pemeriksaan awal perawat selesai.
            </p>
        </div>
    @else
        <div class="table-wrapper">
            <table class="doctor-table">
                <thead>
                    <tr>
                        <th>No. Antrean</th>
                        <th>Nama Pasien</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visits as $visit)
                        <tr>
                            <td>
                                <span class="queue-number">
                                    {{ $visit->queue_number ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="patient-name">
                                    <div class="patient-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <strong>{{ $visit->patient->name ?? '-' }}</strong>
                                </div>
                            </td>
                            <td>
                                {{ $visit->visit_date
                                    ? \Carbon\Carbon::parse($visit->visit_date)->format('d/m/Y')
                                    : '-' }}
                            </td>
                            <td class="complaint-cell">
                                {{ $visit->nursingAssessment->complaint
                                    ?? $visit->complaint
                                    ?? '-' }}
                            </td>
                            <td>
                                @if($visit->status === 'diperiksa dokter')
                                    <span class="status-badge status-process">Sedang Diperiksa</span>
                                @else
                                    <span class="status-badge status-waiting">Menunggu</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('dokter.patients.show', $visit->patient_id) }}"
                                   class="action-button">
                                    Detail <i class="fas fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- MENU PELAYANAN --}}
<div class="menu-section">
    <div class="section-heading">
        <h2>Menu Pelayanan</h2>
        <p>Akses fitur untuk mendukung proses pelayanan pasien.</p>
    </div>

    <div class="menu-grid">
        <a href="{{ route('dokter.patients.index') }}" class="menu-card">
            <div class="menu-icon menu-blue">
                <i class="fas fa-hospital-user"></i>
            </div>
            <div>
                <h3>Data Pasien</h3>
                <p>Melihat daftar pasien yang ditugaskan kepada Anda.</p>
            </div>
            <i class="fas fa-chevron-right menu-arrow"></i>
        </a>

        <a href="{{ route('dokter.patients.index') }}" class="menu-card">
            <div class="menu-icon menu-green">
                <i class="fas fa-notes-medical"></i>
            </div>
            <div>
                <h3>Pemeriksaan Pasien</h3>
                <p>Melakukan pemeriksaan berdasarkan asesmen perawat.</p>
            </div>
            <i class="fas fa-chevron-right menu-arrow"></i>
        </a>

        <a href="{{ route('dokter.patients.results') }}" class="menu-card">
            <div class="menu-icon menu-purple">
                <i class="fas fa-file-medical"></i>
            </div>
            <div>
                <h3>Hasil Pemeriksaan</h3>
                <p>Melihat riwayat hasil pemeriksaan pasien.</p>
            </div>
            <i class="fas fa-chevron-right menu-arrow"></i>
        </a>

        <a href="{{ route('profile.edit') }}" class="menu-card">
            <div class="menu-icon menu-orange">
                <i class="fas fa-user-cog"></i>
            </div>
            <div>
                <h3>Profil Dokter</h3>
                <p>Melihat dan memperbarui informasi akun Anda.</p>
            </div>
            <i class="fas fa-chevron-right menu-arrow"></i>
        </a>
    </div>
</div>

@endsection

@push('styles')
<style>
    .dashboard-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:16px;
        flex-wrap:wrap;
    }

    .dashboard-heading h1 {
        font-size:23px;
        font-weight:800;
        color:#183b45;
        margin-bottom:7px;
    }

    .dashboard-heading p {
        color:#82939b;
        font-size:13px;
    }

    .specialization-badge {
        background:#e5f5f3;
        color:#087f83;
        padding:10px 15px;
        border-radius:30px;
        font-size:11px;
        font-weight:800;
        letter-spacing:.4px;
    }

    .doctor-hero {
        background:linear-gradient(120deg,#087f83,#0b9a95);
        border-radius:17px;
        padding:30px 34px;
        color:white;
        display:flex;
        justify-content:space-between;
        align-items:center;
        overflow:hidden;
        position:relative;
        margin-bottom:24px;
        box-shadow:0 10px 25px rgba(8,127,131,.15);
    }

    .hero-content { position:relative; z-index:1; }

    .hero-eyebrow {
        font-size:10px;
        letter-spacing:1.3px;
        font-weight:700;
        opacity:.8;
    }

    .doctor-hero h2 {
        font-size:25px;
        margin:12px 0 8px;
        font-weight:800;
    }

    .doctor-hero p {
        font-size:13px;
        opacity:.9;
        max-width:550px;
        line-height:1.7;
    }

    .hero-date {
        margin-top:19px;
        font-size:12px;
        background:rgba(255,255,255,.15);
        display:inline-flex;
        gap:8px;
        align-items:center;
        padding:9px 13px;
        border-radius:8px;
    }

    .hero-icon {
        font-size:95px;
        color:rgba(255,255,255,.16);
        padding:0 25px;
    }

    .stats-grid {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:17px;
        margin-bottom:25px;
    }

    .stat-card {
        background:white;
        border:1px solid #edf1f2;
        border-radius:14px;
        padding:21px;
        display:flex;
        align-items:center;
        gap:15px;
        box-shadow:0 4px 15px rgba(31,72,82,.035);
    }

    .stat-icon {
        width:49px;
        height:49px;
        border-radius:13px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:19px;
        flex-shrink:0;
    }

    .icon-blue {background:#eaf2ff;color:#3979d7;}
    .icon-green {background:#e4f7ef;color:#15966b;}
    .icon-orange {background:#fff2df;color:#e59b31;}

    .stat-card p {
        font-size:12px;
        color:#819198;
        margin-bottom:5px;
    }

    .stat-card h3 {
        font-size:25px;
        font-weight:800;
        color:#203e48;
    }

    .stat-card span {
        display:block;
        color:#9aa8ad;
        font-size:10px;
        margin-top:4px;
    }

    .content-card {
        background:white;
        border:1px solid #edf1f2;
        border-radius:15px;
        padding:24px;
        margin-bottom:27px;
        box-shadow:0 4px 15px rgba(31,72,82,.035);
    }

    .section-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:15px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .section-header h2,.section-heading h2 {
        color:#203e48;
        font-size:17px;
        font-weight:800;
        margin-bottom:7px;
    }

    .section-header h2 i {
        color:#087f83;
        margin-right:7px;
    }

    .section-header p,.section-heading p {
        color:#91a0a6;
        font-size:12px;
        line-height:1.6;
    }

    .btn-primary {
        background:#087f83;
        color:white;
        text-decoration:none;
        padding:10px 15px;
        border-radius:8px;
        font-size:12px;
        font-weight:700;
        display:inline-flex;
        align-items:center;
        gap:8px;
    }

    .btn-primary:hover {background:#06666a;}

    .table-wrapper {width:100%;overflow-x:auto;}

    .doctor-table {
        width:100%;
        border-collapse:collapse;
        min-width:760px;
    }

    .doctor-table th {
        text-align:left;
        padding:13px 12px;
        background:#f6f9fa;
        color:#83939a;
        font-size:10px;
        text-transform:uppercase;
        letter-spacing:.5px;
        font-weight:800;
    }

    .doctor-table td {
        padding:15px 12px;
        border-bottom:1px solid #eff3f4;
        color:#53676f;
        font-size:12px;
        vertical-align:middle;
    }

    .doctor-table tbody tr:hover {background:#f9fcfc;}

    .queue-number {
        background:#e7f5f4;
        color:#087f83;
        padding:7px 11px;
        border-radius:7px;
        font-weight:800;
    }

    .patient-name {
        display:flex;
        align-items:center;
        gap:9px;
        color:#304b54;
    }

    .patient-avatar {
        width:32px;
        height:32px;
        border-radius:50%;
        background:#eaf4f5;
        color:#087f83;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .complaint-cell {max-width:190px;}

    .status-badge {
        padding:7px 10px;
        border-radius:20px;
        font-size:10px;
        font-weight:700;
        white-space:nowrap;
    }

    .status-waiting {background:#fff4df;color:#bd811e;}
    .status-process {background:#e5f1ff;color:#3578c8;}

    .action-button {
        color:#087f83;
        text-decoration:none;
        font-size:11px;
        font-weight:800;
        white-space:nowrap;
    }

    .action-button:hover {color:#055d60;}

    .empty-state {
        text-align:center;
        padding:45px 20px;
    }

    .empty-icon {
        width:65px;
        height:65px;
        border-radius:50%;
        background:#eaf5f4;
        color:#087f83;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:25px;
        margin:0 auto 15px;
    }

    .empty-state h3 {
        color:#304b54;
        font-size:15px;
        margin-bottom:8px;
    }

    .empty-state p {
        color:#91a0a6;
        font-size:12px;
        max-width:450px;
        margin:auto;
        line-height:1.8;
    }

    .menu-section {margin-bottom:25px;}
    .section-heading {margin-bottom:17px;}

    .menu-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:15px;
    }

    .menu-card {
        display:flex;
        align-items:center;
        gap:15px;
        padding:19px;
        background:white;
        border:1px solid #edf1f2;
        border-radius:13px;
        text-decoration:none;
        position:relative;
        transition:.2s;
    }

    .menu-card:hover {
        border-color:#b8ddda;
        transform:translateY(-2px);
        box-shadow:0 8px 20px rgba(31,72,82,.07);
    }

    .menu-icon {
        width:46px;
        height:46px;
        border-radius:12px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:18px;
        flex-shrink:0;
    }

    .menu-blue {background:#eaf2ff;color:#3979d7;}
    .menu-green {background:#e4f7ef;color:#15966b;}
    .menu-purple {background:#f1eaff;color:#8560c5;}
    .menu-orange {background:#fff2df;color:#d89532;}

    .menu-card h3 {
        font-size:13px;
        color:#304b54;
        margin-bottom:5px;
        font-weight:800;
    }

    .menu-card p {
        font-size:11px;
        line-height:1.6;
        color:#91a0a6;
    }

    .menu-arrow {
        margin-left:auto;
        color:#b6c4c8;
        font-size:12px;
    }

    @media(max-width:900px) {
        .stats-grid {grid-template-columns:repeat(2,minmax(0,1fr));}
    }

    @media(max-width:600px) {
        .stats-grid,.menu-grid {grid-template-columns:1fr;}
        .doctor-hero {padding:23px;}
        .doctor-hero h2 {font-size:20px;}
        .hero-icon {display:none;}
        .content-card {padding:17px;}
        .section-header {align-items:flex-start;}
    }
</style>
@endpush
