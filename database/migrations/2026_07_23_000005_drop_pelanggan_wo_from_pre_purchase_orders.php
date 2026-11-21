<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pre_purchase_orders', function (Blueprint $table) {
            $table->dropForeign(['pelanggan_id']);
            $table->dropColumn('pelanggan_id');

            $table->dropForeign(['wo_survei_id']);
            $table->dropColumn('wo_survei_id');
        });
    }

    public function down(): void
    {
        Schema::table('pre_purchase_orders', function (Blueprint $table) {
            $table->foreignId('pelanggan_id')->constrained('pelanggan_corporates')->cascadeOnDelete();
            $table->foreignId('wo_survei_id')->nullable()->constrained('workorder_surveis')->nullOnDelete();
        });
    }
};
