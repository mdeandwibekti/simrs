<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inpatient_admissions', function (Blueprint $table) {
            $table->id();

            // Identitas penerimaan rawat inap
            $table->string('admission_number', 40)->unique();
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            // Sumber pasien: IGD, rawat jalan, atau rujukan luar
            $table->string('source_type', 30);
            $table->unsignedBigInteger('source_id')->nullable();

            // Informasi rujukan luar rumah sakit
            $table->string('referral_facility')->nullable();
            $table->string('referral_number')->nullable();
            $table->date('referral_date')->nullable();
            $table->text('referral_notes')->nullable();

            // Verifikasi dokter untuk rujukan luar
            $table->foreignId('referral_verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('referral_verified_at')->nullable();

            // Dokter dan petugas penerima
            $table->foreignId('attending_doctor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('admitted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Penempatan kamar dan tempat tidur
            $table->foreignId('room_id')
                ->nullable()
                ->constrained('inpatient_rooms')
                ->restrictOnDelete();

            $table->foreignId('bed_id')
                ->nullable()
                ->constrained('inpatient_beds')
                ->restrictOnDelete();

            // Informasi medis dan waktu perawatan
            $table->text('diagnosis')->nullable();
            $table->text('admission_notes')->nullable();
            $table->dateTime('admitted_at')->nullable();
            $table->dateTime('discharged_at')->nullable();
            $table->text('discharge_summary')->nullable();

            // menunggu_verifikasi, menunggu_kamar, dirawat,
            // selesai, dibatalkan
            $table->string('status', 30)->default('menunggu_kamar');

            $table->timestamps();

            $table->index(['source_type', 'source_id']);
            $table->index(['patient_id', 'status']);
            $table->index(['status', 'admitted_at']);
            $table->index(['bed_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpatient_admissions');
    }
};
