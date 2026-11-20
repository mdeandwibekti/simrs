<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            // Petugas administrasi yang membuat pendaftaran
            $table->foreignId('registration_officer_id')
                ->nullable()
                ->after('doctor_id')
                ->constrained('users')
                ->nullOnDelete();

            // Keluhan awal yang disampaikan pasien
            $table->text('complaint')
                ->nullable()
                ->after('queue_number');
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropForeign([
                'registration_officer_id'
            ]);

            $table->dropColumn([
                'registration_officer_id',
                'complaint',
            ]);
        });
    }
};