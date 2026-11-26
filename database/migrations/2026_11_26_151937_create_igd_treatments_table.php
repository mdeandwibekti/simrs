<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('igd_treatments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('igd_visit_id')
                ->constrained('igd_visits')
                ->cascadeOnDelete();

            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('doctor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('treatment_type');
            $table->string('treatment_name');

            $table->text('description')->nullable();

            $table->unsignedInteger('quantity')->default(1);

            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('subtotal', 14, 2)->default(0);

            $table->string('status')->default('direncanakan');

            $table->dateTime('performed_at')->nullable();

            $table->timestamps();

            $table->index(['igd_visit_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('igd_treatments');
    }
};