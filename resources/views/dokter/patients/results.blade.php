
@extends('layouts.dokter')

@section('title', 'Hasil Pemeriksaan')
@section('topbar-title', 'Hasil Pemeriksaan')

@section('page-heading')
    <h1>Hasil Pemeriksaan</h1>
    <p>Daftar pasien yang pemeriksaan dokternya sudah selesai dan diteruskan ke proses farmasi.</p>
@endsection

@section('content')

<div class="content-card">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:20px;">
        <div>
            <h2 style="margin-bottom:5px;">Riwayat Pemeriksaan Pasien</h2>
            <p style="color:#84949d; font-size:12px;">
                Berikut adalah daftar hasil pemeriksaan pasien yang ditangani oleh Anda.
            </p>
        </div>

        <a href="{{ route('dokter.patients.index') }}" class="btn btn-light">
            <i class="fas fa-users"></i>
            Daftar Pasien
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pasien</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($visits as $visit)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong style="color:#233b46;">
                                {{ $visit->patient->name ?? '-' }}
                            </strong>
                        </td>

                        <td>
                            {{ $visit->visit_date
                                ? \Carbon\Carbon::parse($visit->visit_date)->format('d M Y')
                                : '-' }}
                        </td>

                        <td>
                            @if($visit->status === 'selesai')
                                <span class="result-status completed">
                                    <i class="fas fa-check-circle"></i>
                                    Selesai
                                </span>
                            @elseif($visit->status === 'obat diproses')
                                <span class="result-status processing">
                                    <i class="fas fa-pills"></i>
                                    Obat Diproses
                                </span>
                            @else
                                <span class="result-status waiting">
                                    <i class="fas fa-clock"></i>
                                    {{ ucfirst($visit->status) }}
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($visit->patient)
                                <a href="{{ route('dokter.patients.show', $visit->patient_id) }}"
                                   class="btn btn-primary">
                                    <i class="fas fa-eye"></i>
                                    Lihat Hasil
                                </a>
                            @else
                                <span style="color:#a0adb2;">Data tidak tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:45px 15px;">
                            <div style="color:#a0adb2; font-size:30px; margin-bottom:12px;">
                                <i class="fas fa-file-medical"></i>
                            </div>
                            <strong style="color:#52666e; display:block; margin-bottom:7px;">
                                Belum Ada Hasil Pemeriksaan
                            </strong>
                            <span style="color:#84949d; font-size:12px;">
                                Hasil pemeriksaan pasien akan muncul di halaman ini.
                            </span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection

@push('styles')
<style>
    .result-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .result-status.completed {
        background: #e8f8ef;
        color: #15966b;
    }

    .result-status.processing {
        background: #eaf3ff;
        color: #3976c5;
    }

    .result-status.waiting {
        background: #fff5df;
        color: #b98220;
    }
</style>
@endpush
