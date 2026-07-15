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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nama_service');
            $table->decimal('harga_dasar', 15, 2)->default(0);
            $table->boolean('is_ppn')->default(false);
            $table->foreignId('satuan_id')->nullable()->constrained('satuans')->onDelete('set null');
            $table->boolean('is_colocation')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
