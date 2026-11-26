<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('igd_visits', function (Blueprint $table) {
            $table->id();

            $table->string('visit_number')->unique();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            $table->foreignId('registered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('assigned_doctor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('arrival_at');

            $table->string('triage_level')->nullable();

            $table->text('chief_complaint');

            $table->string('status')
                ->default('menunggu_triase');

            $table->string('disposition')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'arrival_at']);
            $table->index(['patient_id', 'arrival_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('igd_visits');
    }
};
