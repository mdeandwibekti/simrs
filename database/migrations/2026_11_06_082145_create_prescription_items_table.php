<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('examination_id')
                ->constrained('examinations')
                ->cascadeOnDelete();

            $table->foreignId('visit_id')
                ->constrained('visits')
                ->cascadeOnDelete();

            $table->foreignId('medicine_id')
                ->constrained('medicines')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity');

            $table->string('dosage')->nullable();
            $table->string('frequency')->nullable();
            $table->string('duration')->nullable();
            $table->text('instructions')->nullable();

            // Harga disimpan sebagai snapshot agar perubahan
            // harga master obat tidak mengubah resep lama.
            $table->decimal('unit_price', 12, 2);

            $table->timestamps();

            $table->index(['visit_id', 'medicine_id']);
            $table->index('examination_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};