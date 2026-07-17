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
        Schema::create('workorder_survei_barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workorder_survei_id')->constrained('workorder_surveis')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('master_barangs')->onDelete('restrict');
            $table->integer('jumlah')->default(0);
            $table->timestamps();

            $table->index('workorder_survei_id');
            $table->index('barang_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workorder_survei_barangs');
    }
};
