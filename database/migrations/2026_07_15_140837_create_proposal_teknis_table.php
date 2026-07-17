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
        Schema::create('proposal_teknis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_corporate_id')->comment('Berperan sebagai Survey ID');
            $table->date('tanggal_dibuat')->nullable();
            $table->integer('masa_berlaku')->nullable()->comment('Dalam satuan hari');
            $table->string('status')->default('Review');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_teknis');
    }
};
