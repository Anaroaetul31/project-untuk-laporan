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
        Schema::create('proposal_service_costs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proposal_teknis_id');
            $table->unsignedBigInteger('corporate_service_id')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('vendor')->nullable();
            $table->decimal('harga', 15, 2)->nullable();
            $table->string('unit')->nullable();
            $table->boolean('ppn')->default(true);
            $table->decimal('total_harga', 15, 2)->nullable();
            $table->enum('pembayaran', ['C', 'O'])->default('C');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_service_costs');
    }
};
