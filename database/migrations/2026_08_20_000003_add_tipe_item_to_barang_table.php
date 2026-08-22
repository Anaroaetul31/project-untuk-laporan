<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('barang') && !Schema::hasColumn('barang', 'tipe_item')) {
            Schema::table('barang', function (Blueprint $table) {
                $table->enum('tipe_item', ['stok', 'aset'])->default('stok')->after('satuan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('barang', 'tipe_item')) {
            Schema::table('barang', function (Blueprint $table) {
                $table->dropColumn('tipe_item');
            });
        }
    }
};
