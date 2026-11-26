<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('igd_assessments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('igd_visit_id')
                ->constrained('igd_visits')
                ->cascadeOnDelete();

            $table->foreignId('assessed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('assessed_at');

            $table->string('triage_level');

            $table->text('chief_complaint')->nullable();

            $table->string('airway')->nullable();
            $table->string('breathing')->nullable();
            $table->string('circulation')->nullable();
            $table->string('consciousness')->nullable();

            $table->string('blood_pressure')->nullable();
            $table->unsignedSmallInteger('pulse')->nullable();
            $table->unsignedSmallInteger('respiratory_rate')->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->decimal('oxygen_saturation', 5, 2)->nullable();

            $table->unsignedTinyInteger('pain_scale')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['igd_visit_id', 'assessed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('igd_assessments');
    }
};