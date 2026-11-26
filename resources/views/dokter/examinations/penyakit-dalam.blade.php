@extends('dokter.examinations.layout')

@section('title', 'Pemeriksaan Penyakit Dalam')

@section('heading')
    🩺 Pemeriksaan Penyakit Dalam
@endsection

@section('description')
    Form pemeriksaan kondisi internal dan riwayat penyakit pasien dewasa.
@endsection

@section('specialization')
    SPESIALIS PENYAKIT DALAM
@endsection

@section('form')

<form
    method="POST"
    action="{{ route('dokter.examinations.store', $patient) }}"
>
    @csrf

    <div class="card">

        <h2>📋 Anamnesis</h2>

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
                <label>Riwayat Penyakit</label>

                <textarea name="medical_history">{{ old('medical_history') }}</textarea>
            </div>

            <div class="form-group">
                <label>Riwayat Penyakit Keluarga</label>

                <textarea name="family_history">{{ old('family_history') }}</textarea>
            </div>

            <div class="form-group">
                <label>Riwayat Pengobatan</label>

                <textarea name="medication_history">{{ old('medication_history') }}</textarea>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>📊 Pemeriksaan Fisik</h2>

        <div class="grid">

            <div class="form-group">
                <label>Tekanan Darah</label>

                <input type="text"
                       name="blood_pressure"
                       value="{{ old('blood_pressure') }}"
                       placeholder="120/80 mmHg">
            </div>

            <div class="form-group">
                <label>Denyut Nadi (bpm)</label>

                <input type="number"
                       name="pulse"
                       value="{{ old('pulse') }}">
            </div>

            <div class="form-group">
                <label>Suhu Tubuh (°C)</label>

                <input type="number"
                       step="0.1"
                       name="temperature"
                       value="{{ old('temperature') }}">
            </div>

            <div class="form-group">
                <label>Frekuensi Pernapasan</label>

                <input type="number"
                       name="respiratory_rate"
                       value="{{ old('respiratory_rate') }}">
            </div>

            <div class="form-group">
                <label>Saturasi Oksigen (%)</label>

                <input type="number"
                       step="0.1"
                       name="oxygen_saturation"
                       value="{{ old('oxygen_saturation') }}"
                       placeholder="Contoh: 98">
            </div>

            <div class="form-group">
                <label>Berat Badan (kg)</label>

                <input type="number"
                       step="0.1"
                       name="weight"
                       value="{{ old('weight') }}">
            </div>

            <div class="form-group full">
                <label>Pemeriksaan Fisik</label>

                <textarea name="physical_examination">{{ old('physical_examination') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Hasil Laboratorium</label>

                <textarea name="laboratory_results"
                          placeholder="Hasil pemeriksaan laboratorium...">{{ old('laboratory_results') }}</textarea>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>📝 Diagnosis dan Terapi</h2>

        <div class="grid">

            <div class="form-group full">
                <label>Diagnosis</label>

                <textarea name="diagnosis">{{ old('diagnosis') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Terapi / Tindakan</label>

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
            💾 Simpan Pemeriksaan
        </button>

    </div>

</form>

@endsection