<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->cascadeOnDelete();

            // Sumber rincian biaya.
            $table->string('item_type');
            // konsultasi, tindakan, obat, administrasi, lainnya

            // Relasi master tarif jika item berupa layanan.
            $table->foreignId('service_tariff_id')
                ->nullable()
                ->constrained('service_tariffs')
                ->nullOnDelete();

            // Relasi obat jika item berupa obat.
            $table->foreignId('medicine_id')
                ->nullable()
                ->constrained('medicines')
                ->nullOnDelete();

            // Relasi resep dokter.
            $table->foreignId('prescription_item_id')
                ->nullable()
                ->constrained('prescription_items')
                ->nullOnDelete();

            // Nama disimpan sebagai snapshot.
            $table->string('item_name');

            $table->unsignedInteger('quantity')->default(1);

            // Harga saat invoice dibuat.
            $table->decimal('unit_price', 14, 2)->default(0);

            $table->decimal('subtotal', 14, 2)->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('item_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};