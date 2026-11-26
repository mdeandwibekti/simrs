@extends('dokter.examinations.layout')

@section('title', 'Pemeriksaan Dokter Gigi')

@section('heading')
    🦷 Pemeriksaan Dokter Gigi
@endsection

@section('description')
    Form pemeriksaan gigi, gusi, rongga mulut, dan perawatan pasien.
@endsection

@section('specialization')
    SPESIALIS GIGI
@endsection

@section('form')

<form method="POST"
      action="{{ route('dokter.examinations.store', $patient) }}">

    @csrf

    <div class="card">

        <h2>🦷 Anamnesis Gigi</h2>

        <div class="grid">

            <div class="form-group">
                <label>Tanggal Pemeriksaan</label>

                <input type="date"
                       name="examination_date"
                       value="{{ old('examination_date', date('Y-m-d')) }}"
                       required>
            </div>

            <div></div>

            <div class="form-group full">
                <label>Keluhan Utama <span class="required">*</span></label>

                <textarea name="chief_complaint"
                          required
                          placeholder="Keluhan gigi atau mulut pasien...">{{ old('chief_complaint') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Riwayat Keluhan Gigi</label>

                <textarea name="dental_history">{{ old('dental_history') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Gigi yang Bermasalah</label>

                <input type="text"
                       name="problem_teeth"
                       value="{{ old('problem_teeth') }}"
                       placeholder="Contoh: Gigi 16, 26">
            </div>

        </div>

    </div>

    <div class="card">

        <h2>🔎 Pemeriksaan Gigi dan Mulut</h2>

        <div class="grid">

            <div class="form-group full">
                <label>Pemeriksaan Gigi</label>

                <textarea name="dental_examination"
                          placeholder="Kondisi gigi, karies, restorasi, dan sebagainya...">{{ old('dental_examination') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Pemeriksaan Gusi</label>

                <textarea name="gum_examination"
                          placeholder="Kondisi gusi pasien...">{{ old('gum_examination') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Kondisi Rongga Mulut</label>

                <textarea name="oral_condition">{{ old('oral_condition') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Odontogram</label>

                <textarea name="odontogram"
                          placeholder="Catatan kondisi gigi berdasarkan odontogram...">{{ old('odontogram') }}</textarea>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>📝 Diagnosis dan Perawatan</h2>

        <div class="grid">

            <div class="form-group full">
                <label>Diagnosis</label>

                <textarea name="diagnosis">{{ old('diagnosis') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Tindakan Perawatan</label>

                <textarea name="treatment"
                          placeholder="Tindakan perawatan gigi yang dilakukan...">{{ old('treatment') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Catatan Dokter</label>

                <textarea name="doctor_notes">{{ old('doctor_notes') }}</textarea>
            </div>

        </div>

    </div>

    @include('dokter.examinations._inpatient-recommendation')

    <div class="actions">

        <a href="{{ route('dokter.patients.show', $patient) }}"
           class="btn btn-back">
            ← Kembali
        </a>

        <button type="submit" class="btn btn-save">
            💾 Simpan Pemeriksaan Gigi
        </button>

    </div>

</form>

@endsection