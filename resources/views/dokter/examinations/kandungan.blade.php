@extends('dokter.examinations.layout')

@section('title', 'Pemeriksaan Dokter Kandungan')

@section('heading')
    🤰 Pemeriksaan Dokter Kandungan
@endsection

@section('description')
    Form pemeriksaan kehamilan dan kondisi kesehatan reproduksi pasien.
@endsection

@section('specialization')
    SPESIALIS KANDUNGAN
@endsection

@section('form')

<form method="POST"
      action="{{ route('dokter.examinations.store', $patient) }}">

    @csrf

    <div class="card">

        <h2>🤰 Anamnesis Kehamilan</h2>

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
                          placeholder="Keluhan utama pasien...">{{ old('chief_complaint') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Riwayat Kehamilan</label>

                <textarea name="pregnancy_history"
                          placeholder="Riwayat kehamilan sebelumnya...">{{ old('pregnancy_history') }}</textarea>
            </div>

            <div class="form-group">
                <label>HPHT</label>

                <input type="date"
                       name="last_menstrual_period"
                       value="{{ old('last_menstrual_period') }}">
            </div>

            <div class="form-group">
                <label>Usia Kehamilan</label>

                <input type="text"
                       name="gestational_age"
                       value="{{ old('gestational_age') }}"
                       placeholder="Contoh: 20 minggu">
            </div>

        </div>

    </div>

    <div class="card">

        <h2>📊 Status Obstetri</h2>

        <div class="grid">

            <div class="form-group">
                <label>Gravida</label>

                <input type="number"
                       name="gravida"
                       value="{{ old('gravida') }}"
                       min="0">
            </div>

            <div class="form-group">
                <label>Para</label>

                <input type="number"
                       name="para"
                       value="{{ old('para') }}"
                       min="0">
            </div>

            <div class="form-group">
                <label>Abortus</label>

                <input type="number"
                       name="abortus"
                       value="{{ old('abortus') }}"
                       min="0">
            </div>

            <div class="form-group">
                <label>Tekanan Darah</label>

                <input type="text"
                       name="blood_pressure"
                       value="{{ old('blood_pressure') }}"
                       placeholder="120/80 mmHg">
            </div>

            <div class="form-group">
                <label>Berat Badan (kg)</label>

                <input type="number"
                       step="0.1"
                       name="weight"
                       value="{{ old('weight') }}">
            </div>

            <div class="form-group">
                <label>Tinggi Fundus Uteri (cm)</label>

                <input type="number"
                       step="0.1"
                       name="fundal_height"
                       value="{{ old('fundal_height') }}">
            </div>

            <div class="form-group">
                <label>Denyut Jantung Janin (bpm)</label>

                <input type="number"
                       name="fetal_heart_rate"
                       value="{{ old('fetal_heart_rate') }}">
            </div>

        </div>

    </div>

    <div class="card">

        <h2>🔎 Pemeriksaan Kehamilan</h2>

        <div class="grid">

            <div class="form-group full">
                <label>Keluhan Kehamilan</label>

                <textarea name="pregnancy_complaints"
                          placeholder="Keluhan selama kehamilan...">{{ old('pregnancy_complaints') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Hasil USG</label>

                <textarea name="ultrasound_result"
                          placeholder="Masukkan hasil pemeriksaan USG...">{{ old('ultrasound_result') }}</textarea>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>📝 Diagnosis dan Tindakan</h2>

        <div class="grid">

            <div class="form-group full">
                <label>Diagnosis</label>

                <textarea name="diagnosis">{{ old('diagnosis') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Tindakan / Terapi</label>

                <textarea name="treatment">{{ old('treatment') }}</textarea>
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
            💾 Simpan Pemeriksaan Kandungan
        </button>

    </div>

</form>

@endsection