<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_tariffs', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();
            $table->string('name');

            $table->enum('category', [
                'konsultasi',
                'tindakan',
                'administrasi',
                'lainnya',
            ])->default('lainnya');

            $table->text('description')->nullable();

            $table->decimal('price', 12, 2)->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_tariffs');
    }
};