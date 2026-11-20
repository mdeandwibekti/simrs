<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE visits
            MODIFY status ENUM(
                'menunggu',
                'diperiksa perawat',
                'menunggu dokter',
                'diperiksa dokter',
                'menunggu farmasi',
                'obat diproses',
                'selesai',
                'batal'
            )
            NOT NULL
            DEFAULT 'menunggu'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE visits
            MODIFY status ENUM(
                'menunggu',
                'dipanggil',
                'diperiksa',
                'selesai',
                'batal'
            )
            NOT NULL
            DEFAULT 'menunggu'
        ");
    }
};