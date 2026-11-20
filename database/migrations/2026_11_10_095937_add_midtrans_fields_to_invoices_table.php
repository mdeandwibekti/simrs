<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('gateway_order_id')
                ->nullable()
                ->unique();

            $table->string('gateway_transaction_id')
                ->nullable()
                ->index();

            $table->string('gateway_status')
                ->nullable();

            $table->text('qris_string')
                ->nullable();

            $table->text('qris_url')
                ->nullable();

            $table->timestamp('payment_expires_at')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropUnique(['gateway_order_id']);
            $table->dropIndex(['gateway_transaction_id']);

            $table->dropColumn([
                'gateway_order_id',
                'gateway_transaction_id',
                'gateway_status',
                'qris_string',
                'qris_url',
                'payment_expires_at',
            ]);
        });
    }
};