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
        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->string('metode_pembayaran')->nullable()->after('status_penerimaan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->dropColumn('metode_pembayaran');
        });
    }
};
