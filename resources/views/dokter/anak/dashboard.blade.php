
@extends('layouts.dokter')

@section('title', 'Dashboard Dokter Anak')
@section('topbar-title', 'Dashboard Dokter Anak')

@section('page-heading')
    <h1>Dashboard Dokter Anak</h1>
    <p>Informasi pelayanan, pemeriksaan, dan tumbuh kembang pasien anak.</p>
@endsection

@section('content')

{{-- SELAMAT DATANG --}}
<div class="doctor-welcome">
    <div class="welcome-icon">
        <i class="fas fa-child"></i>
    </div>

    <div class="welcome-info">
        <span class="welcome-label">SELAMAT DATANG</span>
        <h2>Dr. {{ $doctor->name }}</h2>
        <p>
            Kelola pemeriksaan kesehatan anak, tumbuh kembang,
            dan pelayanan pediatri melalui sistem SIMRS.
        </p>
        <span class="specialty-badge">
            <i class="fas fa-stethoscope"></i>
            Dokter Spesialis Anak
        </span>
    </div>
</div>

{{-- STATISTIK --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon teal">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <span>Total Pasien Anak</span>
            <h2>{{ $totalPatients }}</h2>
            <small>Pasien yang ditangani</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-file-medical"></i>
        </div>
        <div class="stat-info">
            <span>Pemeriksaan Hari Ini</span>
            <h2>{{ $todayExaminations }}</h2>
            <small>Pemeriksaan tercatat</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <span>Pasien Menunggu</span>
            <h2>{{ $waitingPatients }}</h2>
            <small>Menunggu pemeriksaan dokter</small>
        </div>
    </div>

</div>

{{-- ANTREAN PASIEN --}}
<div class="content-card">

    <div class="section-header">
        <div>
            <h2>
                <i class="fas fa-bell" style="color:#087f83;"></i>
                Antrean Pemeriksaan Pasien
            </h2>
            <p>Pasien anak yang ditugaskan kepada Anda hari ini.</p>
        </div>

        <a href="{{ route('dokter.patients.index') }}" class="btn btn-light">
            <i class="fas fa-users"></i>
            Semua Pasien
        </a>
    </div>

    @if($visits->isEmpty())

        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-calendar-check"></i>
            </div>

            <h3>Belum Ada Pasien Menunggu</h3>

            <p>
                Pasien akan muncul di sini setelah petugas administrasi
                mendaftarkan pasien kepada Anda dan perawat menyelesaikan
                pemeriksaan awal.
            </p>
        </div>

    @else

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No. Antrean</th>
                        <th>Nama Pasien</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Keluhan Perawat</th>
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
                                    <strong>
                                        {{ $visit->patient->name ?? '-' }}
                                    </strong>
                                </div>
                            </td>

                            <td>
                                {{ $visit->visit_date
                                    ? \Carbon\Carbon::parse($visit->visit_date)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td class="complaint-cell">
                                {{ $visit->nursingAssessment->complaint
                                    ?? $visit->complaint
                                    ?? '-' }}
                            </td>

                            <td>
                                @if($visit->status === 'diperiksa dokter')
                                    <span class="status-badge status-process">
                                        <i class="fas fa-stethoscope"></i>
                                        Sedang Diperiksa
                                    </span>
                                @else
                                    <span class="status-badge status-waiting">
                                        <i class="fas fa-clock"></i>
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('dokter.patients.show', $visit->patient_id) }}"
                                   class="btn btn-primary">
                                    <i class="fas fa-eye"></i>
                                    Detail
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
    <div class="section-title">
        <h2>Menu Pelayanan Dokter Anak</h2>
        <p>Akses fitur untuk mendukung pelayanan pasien anak.</p>
    </div>

    <div class="menu-grid">

        <a href="{{ route('dokter.patients.index') }}" class="menu-card">
            <div class="menu-icon teal">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <h3>Data Pasien Anak</h3>
                <p>Melihat daftar pasien yang ditugaskan kepada Anda.</p>
            </div>
            <i class="fas fa-arrow-right menu-arrow"></i>
        </a>

        <a href="{{ route('dokter.patients.index') }}" class="menu-card">
            <div class="menu-icon blue">
                <i class="fas fa-stethoscope"></i>
            </div>
            <div>
                <h3>Pemeriksaan Anak</h3>
                <p>Melakukan pemeriksaan berdasarkan asesmen perawat.</p>
            </div>
            <i class="fas fa-arrow-right menu-arrow"></i>
        </a>

        <a href="{{ route('dokter.patients.results') }}" class="menu-card">
            <div class="menu-icon purple">
                <i class="fas fa-file-medical"></i>
            </div>
            <div>
                <h3>Hasil Pemeriksaan</h3>
                <p>Melihat hasil pemeriksaan pasien yang sudah disimpan.</p>
            </div>
            <i class="fas fa-arrow-right menu-arrow"></i>
        </a>

        <a href="{{ route('profile.edit') }}" class="menu-card">
            <div class="menu-icon orange">
                <i class="fas fa-user-md"></i>
            </div>
            <div>
                <h3>Profil Dokter</h3>
                <p>Melihat dan memperbarui informasi profil dokter.</p>
            </div>
            <i class="fas fa-arrow-right menu-arrow"></i>
        </a>

        <a href="{{ route('dokter.patients.index') }}" class="menu-card">
            <div class="menu-icon pink">
                <i class="fas fa-child"></i>
            </div>
            <div>
                <h3>Tumbuh Kembang</h3>
                <p>Mengelola informasi pertumbuhan dan perkembangan anak melalui pemeriksaan.</p>
            </div>
            <i class="fas fa-arrow-right menu-arrow"></i>
        </a>

        <a href="{{ route('dokter.patients.index') }}" class="menu-card">
            <div class="menu-icon green">
                <i class="fas fa-pills"></i>
            </div>
            <div>
                <h3>Resep Obat</h3>
                <p>Membuat resep obat melalui formulir pemeriksaan dokter.</p>
            </div>
            <i class="fas fa-arrow-right menu-arrow"></i>
        </a>

    </div>
</div>

@endsection

@push('styles')
<style>
    .doctor-welcome {
        display: flex;
        align-items: center;
        gap: 22px;
        background: linear-gradient(120deg, #e7f5f4, #f5fbfb);
        border: 1px solid #d8eeeb;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .welcome-icon {
        width: 75px;
        height: 75px;
        min-width: 75px;
        border-radius: 18px;
        background: white;
        color: var(--primary);
        display: grid;
        place-items: center;
        font-size: 30px;
        box-shadow: var(--shadow);
    }

    .welcome-label {
        font-size: 10px;
        letter-spacing: 1.2px;
        font-weight: 800;
        color: var(--primary);
    }

    .welcome-info h2 {
        font-size: 21px;
        margin: 6px 0;
    }

    .welcome-info p {
        color: #71838b;
        line-height: 1.6;
        font-size: 12px;
    }

    .specialty-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 12px;
        padding: 7px 12px;
        background: white;
        color: var(--primary);
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: var(--shadow);
    }

    .stat-icon, .menu-icon {
        display: grid;
        place-items: center;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        font-size: 19px;
    }

    .teal { background: #e7f5f4; color: #087f83; }
    .blue { background: #edf3ff; color: #3976c5; }
    .orange { background: #fff4e5; color: #d58b2c; }
    .purple { background: #f1edff; color: #8061c9; }
    .pink { background: #fff0f5; color: #d45c8a; }
    .green { background: #e8f8ef; color: #15966b; }

    .stat-info span {
        color: #84949d;
        font-size: 11px;
        font-weight: 600;
    }

    .stat-info h2 {
        font-size: 25px;
        margin: 5px 0;
        color: #233b46;
    }

    .stat-info small {
        font-size: 10px;
        color: #a0adb2;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .section-header h2 {
        margin-bottom: 6px;
    }

    .section-header p, .section-title p {
        color: var(--muted);
        font-size: 11px;
    }

    .queue-number {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        background: #e7f5f4;
        color: var(--primary);
        font-weight: 800;
    }

    .patient-name {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .patient-avatar {
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        background: #edf3f5;
        color: #71838b;
        border-radius: 50%;
    }

    .complaint-cell {
        max-width: 200px;
        white-space: normal;
        line-height: 1.5;
        color: #71838b;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-waiting {
        background: #fff5df;
        color: #b98220;
    }

    .status-process {
        background: #e7f5f4;
        color: #087f83;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        background: #f8fafb;
        border-radius: 12px;
    }

    .empty-icon {
        font-size: 35px;
        color: #b7c7cb;
        margin-bottom: 13px;
    }

    .empty-state h3 {
        font-size: 14px;
        margin-bottom: 8px;
    }

    .empty-state p {
        max-width: 430px;
        margin: auto;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .menu-section {
        margin-top: 30px;
    }

    .section-title {
        margin-bottom: 17px;
    }

    .section-title h2 {
        font-size: 17px;
        margin-bottom: 6px;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .menu-card {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 13px;
        background: white;
        padding: 19px;
        border: 1px solid var(--border);
        border-radius: 13px;
        text-decoration: none;
        color: var(--text);
        box-shadow: var(--shadow);
        transition: .2s;
    }

    .menu-card:hover {
        transform: translateY(-3px);
        border-color: #b9ddda;
    }

    .menu-icon {
        width: 42px;
        height: 42px;
        font-size: 17px;
    }

    .menu-card h3 {
        font-size: 12px;
        margin: 3px 0 7px;
    }

    .menu-card p {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .menu-arrow {
        margin-left: auto;
        color: #a8b7bb;
        font-size: 11px;
        padding-top: 5px;
    }

    @media(max-width: 1050px) {
        .menu-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 750px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .section-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media(max-width: 550px) {
        .doctor-welcome {
            align-items: flex-start;
            padding: 18px;
        }

        .welcome-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            font-size: 20px;
        }

        .welcome-info h2 {
            font-size: 17px;
        }

        .menu-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
