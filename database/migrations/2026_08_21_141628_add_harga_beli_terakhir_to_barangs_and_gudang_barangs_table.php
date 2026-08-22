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
        if (Schema::hasTable('barang')) {
            Schema::table('barang', function (Blueprint $table) {
                if (!Schema::hasColumn('barang', 'harga_beli_terakhir')) {
                    $table->decimal('harga_beli_terakhir', 15, 2)->nullable()->after('harga_beli');
                }
            });
        }

        if (Schema::hasTable('gudang_barang')) {
            Schema::table('gudang_barang', function (Blueprint $table) {
                if (!Schema::hasColumn('gudang_barang', 'harga_beli_terakhir')) {
                    $table->decimal('harga_beli_terakhir', 15, 2)->nullable()->after('harga_beli');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('barang')) {
            Schema::table('barang', function (Blueprint $table) {
                if (Schema::hasColumn('barang', 'harga_beli_terakhir')) {
                    $table->dropColumn('harga_beli_terakhir');
                }
            });
        }

        if (Schema::hasTable('gudang_barang')) {
            Schema::table('gudang_barang', function (Blueprint $table) {
                if (Schema::hasColumn('gudang_barang', 'harga_beli_terakhir')) {
                    $table->dropColumn('harga_beli_terakhir');
                }
            });
        }
    }
};
