<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('detail_faktur_pemasok') && !Schema::hasColumn('detail_faktur_pemasok', 'tipe_item')) {
            Schema::table('detail_faktur_pemasok', function (Blueprint $table) {
                $table->string('tipe_item')->default('stok')->after('subtotal');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('detail_faktur_pemasok', 'tipe_item')) {
            Schema::table('detail_faktur_pemasok', function (Blueprint $table) {
                $table->dropColumn('tipe_item');
            });
        }
    }
};
