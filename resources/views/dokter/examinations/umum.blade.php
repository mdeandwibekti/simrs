@extends('dokter.examinations.layout')

@section('title', 'Pemeriksaan Dokter Umum')

@section('heading')
    🩺 Pemeriksaan Dokter Umum
@endsection

@section('description')
    Form pemeriksaan umum dan kondisi dasar pasien.
@endsection

@section('specialization')
    DOKTER UMUM
@endsection

@section('form')

<form method="POST"
      action="{{ route('dokter.examinations.store', $patient) }}">

    @csrf

    <div class="card">

        <h2>📋 Pemeriksaan Umum</h2>

        <div class="grid">

            <div class="form-group">
                <label>Tanggal Pemeriksaan</label>

                <input type="date"
                       name="examination_date"
                       value="{{ old('examination_date', date('Y-m-d')) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Tekanan Darah</label>

                <input type="text"
                       name="blood_pressure"
                       value="{{ old('blood_pressure') }}"
                       placeholder="Contoh: 120/80 mmHg">
            </div>

            <div class="form-group full">
                <label>
                    Keluhan Utama <span class="required">*</span>
                </label>

                <textarea name="chief_complaint"
                          required
                          placeholder="Tuliskan keluhan utama pasien...">{{ old('chief_complaint') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Riwayat Penyakit</label>

                <textarea name="medical_history"
                          placeholder="Riwayat penyakit pasien...">{{ old('medical_history') }}</textarea>
            </div>

            <div class="section-title">
                <h3>📊 Tanda-Tanda Vital</h3>
            </div>

            <div class="form-group">
                <label>Suhu Tubuh (°C)</label>

                <input type="number"
                       step="0.1"
                       name="temperature"
                       value="{{ old('temperature') }}"
                       placeholder="Contoh: 36.5">
            </div>

            <div class="form-group">
                <label>Denyut Nadi (bpm)</label>

                <input type="number"
                       name="pulse"
                       value="{{ old('pulse') }}">
            </div>

            <div class="form-group">
                <label>Frekuensi Pernapasan (x/menit)</label>

                <input type="number"
                       name="respiratory_rate"
                       value="{{ old('respiratory_rate') }}">
            </div>

            <div class="form-group">
                <label>Berat Badan (kg)</label>

                <input type="number"
                       step="0.1"
                       name="weight"
                       value="{{ old('weight') }}">
            </div>

            <div class="form-group">
                <label>Tinggi Badan (cm)</label>

                <input type="number"
                       step="0.1"
                       name="height"
                       value="{{ old('height') }}">
            </div>

            <div class="form-group full">
                <label>Pemeriksaan Fisik</label>

                <textarea name="physical_examination"
                          placeholder="Hasil pemeriksaan fisik pasien...">{{ old('physical_examination') }}</textarea>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>📝 Diagnosis dan Tindakan</h2>

        <div class="grid">

            <div class="form-group full">
                <label>Diagnosis</label>

                <textarea name="diagnosis"
                          placeholder="Diagnosis pasien...">{{ old('diagnosis') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Tindakan / Terapi</label>

                <textarea name="treatment"
                          placeholder="Tindakan atau terapi yang diberikan...">{{ old('treatment') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Catatan Dokter</label>

                <textarea name="doctor_notes"
                          placeholder="Catatan tambahan...">{{ old('doctor_notes') }}</textarea>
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
            💾 Simpan Pemeriksaan
        </button>

    </div>

</form>

@endsection