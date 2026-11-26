<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('igd_visits', function (Blueprint $table) {
            $table->text('doctor_assessment')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('doctor_notes')->nullable();

            $table->foreignId('examined_by')
                ->nullable()
                ->after('assigned_doctor_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('examined_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('igd_visits', function (Blueprint $table) {
            $table->dropForeign(['examined_by']);
            $table->dropColumn([
                'doctor_assessment',
                'diagnosis',
                'doctor_notes',
                'examined_by',
                'examined_at',
            ]);
        });
    }
};
