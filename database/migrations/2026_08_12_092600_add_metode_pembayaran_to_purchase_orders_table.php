<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->string('metode_pembayaran')->default('transfer_bank')->after('ongkir');
            $table->string('midtrans_order_id')->nullable()->after('metode_pembayaran');
            $table->string('midtrans_transaction_status')->nullable()->after('midtrans_order_id');
            $table->string('midtrans_snap_token')->nullable()->after('midtrans_transaction_status');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'midtrans_order_id',
                'midtrans_transaction_status',
                'midtrans_snap_token',
            ]);
        });
    }
};
