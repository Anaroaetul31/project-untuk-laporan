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
        Schema::table('transaksi_gudang', function (Blueprint $table) {
            $table->unsignedBigInteger('user_penerima_id')->nullable()->after('keterangan');
            $table->string('status_transaksi')->default('Selesai')->after('user_penerima_id')->comment('Hold, Selesai');
            
            $table->foreign('user_penerima_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_gudang', function (Blueprint $table) {
            $table->dropForeign(['user_penerima_id']);
            $table->dropColumn(['user_penerima_id', 'status_transaksi']);
        });
    }
};
