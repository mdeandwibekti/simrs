<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inpatient_beds', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_id')
                ->constrained('inpatient_rooms')
                ->restrictOnDelete();

            $table->string('bed_number', 30);

            $table->string('status')->default('tersedia');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['room_id', 'bed_number']);
            $table->index(['room_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpatient_beds');
    }
};
