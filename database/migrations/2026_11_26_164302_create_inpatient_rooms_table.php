<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inpatient_rooms', function (Blueprint $table) {
            $table->id();

            $table->string('room_number', 30)->unique();
            $table->string('room_name')->nullable();

            $table->string('room_class', 50);
            $table->string('floor', 30)->nullable();

            $table->decimal('daily_rate', 14, 2)->default(0);

            $table->string('status')->default('aktif');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['room_class', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpatient_rooms');
    }
};
