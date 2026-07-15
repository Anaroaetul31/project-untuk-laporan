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
        Schema::create('master_wilayah_pelayanan', function (Blueprint $table) {
            $table->id();
            $table->string('zone_id')->unique();
            $table->string('zone_reference');
            $table->string('zone_code');
            $table->string('zone_name');
            $table->string('zone_server');
            $table->text('zone_alamat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_wilayah_pelayanan');
    }
};
