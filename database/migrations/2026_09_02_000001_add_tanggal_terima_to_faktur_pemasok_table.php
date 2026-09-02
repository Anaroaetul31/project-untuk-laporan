<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->date('tanggal_terima')->nullable()->after('status_penerimaan');
        });
    }

    public function down(): void
    {
        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->dropColumn('tanggal_terima');
        });
    }
};
