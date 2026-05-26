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
        Schema::create('pelanggan_corporate_lampirans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_corporate_id');
            $table->string('nama_file');
            $table->string('path_file');
            $table->timestamps();

            $table->foreign('pelanggan_corporate_id')->references('id')->on('pelanggan_corporates')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggan_corporate_lampirans', function (Blueprint $table) {
            $table->dropForeign(['pelanggan_corporate_id']);
        });
        Schema::dropIfExists('pelanggan_corporate_lampirans');
    }
};
