<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inpatient_admissions', function (Blueprint $table) {
            // Riwayat pengajuan pulang oleh dokter
            $table->timestamp('discharge_requested_at')->nullable()->after('discharged_at');

            $table->foreignId('discharge_requested_by')
                ->nullable()
                ->after('discharge_requested_at')
                ->constrained('users')
                ->nullOnDelete();

            // Diagnosis akhir dan kondisi pasien saat pulang
            $table->text('final_diagnosis')->nullable()->after('discharge_summary');
            $table->string('discharge_condition', 50)->nullable()->after('final_diagnosis');
            $table->text('discharge_instructions')->nullable()->after('discharge_condition');

            // Petugas administrasi yang menyelesaikan kepulangan
            $table->foreignId('discharged_by')
                ->nullable()
                ->after('discharge_instructions')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('inpatient_admissions', function (Blueprint $table) {
            $table->dropForeign(['discharge_requested_by']);
            $table->dropForeign(['discharged_by']);

            $table->dropColumn([
                'discharge_requested_at',
                'discharge_requested_by',
                'final_diagnosis',
                'discharge_condition',
                'discharge_instructions',
                'discharged_by',
            ]);
        });
    }
};
