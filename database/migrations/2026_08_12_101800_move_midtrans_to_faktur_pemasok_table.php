<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Remove from purchase_orders
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'midtrans_order_id',
                'midtrans_snap_token',
                'midtrans_transaction_status',
            ]);
        });

        // 2. Add to faktur_pemasok
        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->string('metode_pembayaran')->nullable()->after('status_pembayaran');
            $table->string('midtrans_order_id')->nullable()->after('metode_pembayaran');
            $table->string('midtrans_snap_token')->nullable()->after('midtrans_order_id');
            $table->string('midtrans_transaction_status')->nullable()->after('midtrans_snap_token');
        });
    }

    public function down(): void
    {
        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'midtrans_order_id',
                'midtrans_snap_token',
                'midtrans_transaction_status',
            ]);
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->string('metode_pembayaran')->nullable();
            $table->string('midtrans_order_id')->nullable();
            $table->string('midtrans_snap_token')->nullable();
            $table->string('midtrans_transaction_status')->nullable();
        });
    }
};
