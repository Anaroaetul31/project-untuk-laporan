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
        Schema::create('workorder_survei_lampirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workorder_survei_id')->constrained('workorder_surveis')->onDelete('cascade');
            $table->string('jenis_lampiran', 255);
            $table->string('file', 255);
            $table->timestamps();

            $table->index('workorder_survei_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workorder_survei_lampirans');
    }
};
