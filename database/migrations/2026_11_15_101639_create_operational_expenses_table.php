<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operational_expenses', function (Blueprint $table) {
            $table->id();

            $table->string('expense_number')->unique();

            $table->string('category');

            $table->string('description');

            $table->decimal('amount', 14, 2);

            $table->string('payment_method')->default('tunai');

            $table->string('reference')->nullable();

            $table->date('expense_date');

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('expense_date');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operational_expenses');
    }
};
