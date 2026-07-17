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
        Schema::table('pegawai', function (Blueprint $table) {
            // Rename kolom
            $table->renameColumn('jabatan', 'jabatan_id');
        });

        Schema::table('pegawai', function (Blueprint $table) {
            // Ubah tipe data
            $table->unsignedBigInteger('jabatan_id')->change();

            // Tambahkan foreign key
            $table->foreign('jabatan_id')
                ->references('id')
                ->on('jabatan')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('wilayah_pelayanan')
                ->references('zone_code')
                ->on('wilayah_pelayanan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            //
        });
    }
};
