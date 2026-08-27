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
        Schema::table('asets', function (Blueprint $table) {
            $table->boolean('is_qr_printed')->default(false)->after('qr_code');
            $table->timestamp('tanggal_cetak_qr')->nullable()->after('is_qr_printed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asets', function (Blueprint $table) {
            $table->dropColumn(['is_qr_printed', 'tanggal_cetak_qr']);
        });
    }
};
