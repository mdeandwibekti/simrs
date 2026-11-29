<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inpatient_nursing_notes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inpatient_admission_id')
                ->constrained('inpatient_admissions')
                ->cascadeOnDelete();

            $table->foreignId('nurse_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('recorded_at');

            // Catatan perkembangan pasien
            $table->text('subjective')->nullable();
            $table->text('objective')->nullable();
            $table->text('assessment')->nullable();
            $table->text('plan')->nullable();

            // Tindakan yang dilakukan perawat
            $table->text('intervention')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'inpatient_admission_id',
                'recorded_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpatient_nursing_notes');
    }
};
