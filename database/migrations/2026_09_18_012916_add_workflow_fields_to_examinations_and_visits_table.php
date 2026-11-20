    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('examinations', function (Blueprint $table) {
            $table->foreignId('visit_id')
                ->nullable()
                ->after('doctor_id')
                ->constrained('visits')
                ->nullOnDelete();

            $table->text('prescription')
                ->nullable()
                ->after('treatment');
        });

        Schema::table('visits', function (Blueprint $table) {
            $table->foreignId('pharmacy_officer_id')
                ->nullable()
                ->after('registration_officer_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->text('pharmacy_notes')
                ->nullable()
                ->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropForeign(['pharmacy_officer_id']);
            $table->dropColumn(['pharmacy_officer_id', 'pharmacy_notes']);
        });

        Schema::table('examinations', function (Blueprint $table) {
            $table->dropForeign(['visit_id']);
            $table->dropColumn(['visit_id', 'prescription']);
        });
    }
};
