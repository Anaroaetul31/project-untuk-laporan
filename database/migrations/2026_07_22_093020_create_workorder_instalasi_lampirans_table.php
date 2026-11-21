<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workorder_instalasi_lampirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workorder_instalasi_id')->constrained('workorder_instalasis')->cascadeOnDelete();
            $table->string('file', 255);
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workorder_instalasi_lampirans');
    }
};