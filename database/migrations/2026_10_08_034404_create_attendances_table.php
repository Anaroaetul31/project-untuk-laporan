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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('pegawai')->onDelete('cascade');
            $table->date('date');
            $table->time('clock_in_time')->nullable();
            $table->string('clock_in_lat')->nullable();
            $table->string('clock_in_long')->nullable();
            $table->integer('clock_in_distance')->nullable();
            $table->string('clock_in_photo_url')->nullable();
            $table->time('clock_out_time')->nullable();
            $table->string('clock_out_lat')->nullable();
            $table->string('clock_out_long')->nullable();
            $table->integer('clock_out_distance')->nullable();
            $table->string('clock_out_photo_url')->nullable();
            $table->string('status')->default('present'); // present, late, absent, etc
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
