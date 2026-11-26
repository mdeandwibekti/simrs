<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('examinations', function (Blueprint $table) {
            $table->boolean('recommend_inpatient')
                ->default(false)
                ->after('doctor_notes');

            $table->text('inpatient_recommendation_notes')
                ->nullable()
                ->after('recommend_inpatient');
        });
    }

    public function down(): void
    {
        Schema::table('examinations', function (Blueprint $table) {
            $table->dropColumn([
                'recommend_inpatient',
                'inpatient_recommendation_notes',
            ]);
        });
    }
};
