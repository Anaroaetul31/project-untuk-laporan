<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggan_corporate_barangs', function (Blueprint $table) {
            $table->string('status_alokasi')->default('menunggu')->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('pelanggan_corporate_barangs', function (Blueprint $table) {
            $table->dropColumn('status_alokasi');
        });
    }
};
