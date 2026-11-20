<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nursing_assessments', function (Blueprint $table) {
            $table->text('complaint')
                ->nullable()
                ->after('oxygen_saturation');

            $table->text('notes')
                ->nullable()
                ->after('complaint');
        });
    }

    public function down(): void
    {
        Schema::table('nursing_assessments', function (Blueprint $table) {
            $table->dropColumn([
                'complaint',
                'notes',
            ]);
        });
    }
};