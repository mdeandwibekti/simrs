<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nursing_assessments', function (Blueprint $table) {

            $table->id();

            // Kunjungan pasien
            $table->foreignId('visit_id')
                ->constrained('visits')
                ->cascadeOnDelete();

            // Perawat yang melakukan pemeriksaan
            $table->foreignId('nurse_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Tanda vital
            $table->string('blood_pressure')->nullable();

            $table->decimal('blood_sugar', 6, 2)
                ->nullable();

            $table->decimal('temperature', 4, 1)
                ->nullable();

            $table->decimal('weight', 5, 2)
                ->nullable();

            $table->decimal('height', 5, 2)
                ->nullable();

            $table->unsignedSmallInteger('pulse')
                ->nullable();

            $table->unsignedSmallInteger('respiratory_rate')
                ->nullable();

            $table->decimal('oxygen_saturation', 5, 2)
                ->nullable();

            // Keluhan tambahan dari perawat
            $table->text('additional_complaint')
                ->nullable();

            // Catatan pemeriksaan perawat
            $table->text('nurse_notes')
                ->nullable();

            $table->timestamps();

            // Satu kunjungan hanya memiliki satu pemeriksaan awal perawat
            $table->unique('visit_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nursing_assessments');
    }
};