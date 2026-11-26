@extends('dokter.examinations.layout')

@section('title', 'Pemeriksaan Dokter Bedah')

@section('heading')
    🔪 Pemeriksaan Dokter Bedah
@endsection

@section('description')
    Form pemeriksaan pasien bedah, kondisi luka, dan persiapan tindakan operasi.
@endsection

@section('specialization')
    SPESIALIS BEDAH
@endsection

@section('form')

<form method="POST"
      action="{{ route('dokter.examinations.store', $patient) }}">

    @csrf

    <div class="card">

        <h2>📋 Anamnesis Bedah</h2>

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
                          required>{{ old('chief_complaint') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Riwayat Penyakit</label>

                <textarea name="medical_history">{{ old('medical_history') }}</textarea>
            </div>

            <div class="form-group">
                <label>Riwayat Operasi</label>

                <textarea name="operation_history">{{ old('operation_history') }}</textarea>
            </div>

            <div class="form-group">
                <label>Riwayat Alergi</label>

                <textarea name="allergy_history">{{ old('allergy_history') }}</textarea>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>🔪 Pemeriksaan Bedah</h2>

        <div class="grid">

            <div class="form-group">
                <label>Lokasi Keluhan</label>

                <input type="text"
                       name="complaint_location"
                       value="{{ old('complaint_location') }}"
                       placeholder="Lokasi bagian tubuh">
            </div>

            <div class="form-group">
                <label>Indikasi Operasi</label>

                <input type="text"
                       name="operation_indication"
                       value="{{ old('operation_indication') }}">
            </div>

            <div class="form-group full">
                <label>Pemeriksaan Fisik</label>

                <textarea name="physical_examination">{{ old('physical_examination') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Kondisi Luka</label>

                <textarea name="wound_condition"
                          placeholder="Deskripsikan kondisi luka pasien...">{{ old('wound_condition') }}</textarea>
            </div>

            <div class="form-group">
                <label>Jenis Tindakan / Operasi</label>

                <input type="text"
                       name="operation_type"
                       value="{{ old('operation_type') }}">
            </div>

            <div class="form-group">
                <label>Status Praoperasi</label>

                <select name="preoperative_status">
                    <option value="">-- Pilih Status --</option>
                    <option value="Belum siap"
                        {{ old('preoperative_status') == 'Belum siap' ? 'selected' : '' }}>
                        Belum siap
                    </option>

                    <option value="Siap operasi"
                        {{ old('preoperative_status') == 'Siap operasi' ? 'selected' : '' }}>
                        Siap operasi
                    </option>

                    <option value="Perlu pemeriksaan tambahan"
                        {{ old('preoperative_status') == 'Perlu pemeriksaan tambahan' ? 'selected' : '' }}>
                        Perlu pemeriksaan tambahan
                    </option>
                </select>
            </div>

            <div class="form-group full">
                <label>Rencana Operasi</label>

                <textarea name="operation_plan"
                          placeholder="Rencana tindakan operasi...">{{ old('operation_plan') }}</textarea>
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
                <label>Tindakan</label>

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
            💾 Simpan Pemeriksaan Bedah
        </button>

    </div>

</form>

@endsection