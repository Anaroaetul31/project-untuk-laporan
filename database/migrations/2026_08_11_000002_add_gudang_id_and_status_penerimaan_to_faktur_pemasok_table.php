<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->foreignId('gudang_id')->nullable()->after('purchase_order_id')->constrained('gudangs')->onDelete('set null');
            $table->enum('status_penerimaan', ['belum', 'diterima'])->default('belum')->after('status_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->dropForeign(['gudang_id']);
            $table->dropColumn(['gudang_id', 'status_penerimaan']);
        });
    }
};
