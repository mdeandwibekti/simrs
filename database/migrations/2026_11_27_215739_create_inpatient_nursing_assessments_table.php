<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inpatient_nursing_assessments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inpatient_admission_id')
                ->unique()
                ->constrained('inpatient_admissions')
                ->cascadeOnDelete();

            $table->foreignId('nurse_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Tanda-tanda vital
            $table->string('blood_pressure', 20)->nullable();
            $table->decimal('blood_sugar', 6, 2)->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->unsignedSmallInteger('pulse')->nullable();
            $table->unsignedSmallInteger('respiratory_rate')->nullable();
            $table->decimal('oxygen_saturation', 5, 2)->nullable();

            // Asesmen awal
            $table->text('complaint')->nullable();
            $table->text('nursing_assessment')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpatient_nursing_assessments');
    }
};
