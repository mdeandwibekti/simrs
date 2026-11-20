<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();

            // Pasien yang berkunjung
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            // Dokter yang menangani
            $table->foreignId('doctor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Tanggal kunjungan
            $table->date('visit_date');

            // Nomor antrean
            $table->string('queue_number');

            // Status kunjungan
            $table->enum('status', [
                'menunggu',
                'dipanggil',
                'diperiksa',
                'selesai',
                'batal'
            ])->default('menunggu');

            // Catatan tambahan dari perawat
            $table->text('notes')->nullable();

            $table->timestamps();

            // Nomor antrean unik untuk dokter pada tanggal tertentu
            $table->unique([
                'doctor_id',
                'visit_date',
                'queue_number'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};