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
        Schema::table('pegawais', function (Blueprint $table) {
            // Rename kolom
            $table->renameColumn('jabatan', 'jabatan_id');
        });

        Schema::table('pegawais', function (Blueprint $table) {
            // Ubah tipe data
            $table->unsignedBigInteger('jabatan_id')->change();

            // Tambahkan foreign key
            $table->foreign('jabatan_id')
                ->references('id')
                ->on('roles')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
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
