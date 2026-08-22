<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('barang', 'stok_minimum')) {
            Schema::table('barang', function (Blueprint $table) {
                $table->integer('stok_minimum')->default(5)->after('stok');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('barang', 'stok_minimum')) {
            Schema::table('barang', function (Blueprint $table) {
                $table->dropColumn('stok_minimum');
            });
        }
    }
};
