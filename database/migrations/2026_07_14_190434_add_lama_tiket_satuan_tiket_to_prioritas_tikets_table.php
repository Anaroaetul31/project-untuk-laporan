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
        Schema::table('prioritas_tikets', function (Blueprint $table) {
            $table->integer('lama_tiket')->nullable()->after('warna');
            $table->string('satuan_tiket')->nullable()->after('lama_tiket'); // Hari, Jam, Menit
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prioritas_tikets', function (Blueprint $table) {
            $table->dropColumn(['lama_tiket', 'satuan_tiket']);
        });
    }
};
