<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inpatient_doctor_visits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inpatient_admission_id')
                ->constrained('inpatient_admissions')
                ->cascadeOnDelete();

            $table->foreignId('doctor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('visited_at');

            $table->text('subjective')->nullable();
            $table->text('objective')->nullable();

            $table->text('medical_assessment');
            $table->text('diagnosis')->nullable();

            $table->text('medical_instructions')->nullable();
            $table->text('treatment_plan')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'inpatient_admission_id',
                'visited_at'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpatient_doctor_visits');
    }
};