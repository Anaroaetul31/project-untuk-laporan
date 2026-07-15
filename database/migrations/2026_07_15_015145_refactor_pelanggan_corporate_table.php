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
        Schema::table('pelanggan_corporates', function (Blueprint $table) {
            $table->dropColumn('main_pic_nama');
            $table->dropColumn('main_pic_bagian');
            $table->dropColumn('main_pic_jabatan');
            $table->dropColumn('main_pic_email');
            $table->dropColumn('main_pic_kontak');
            $table->dropColumn('finance_pic_nama');
            $table->dropColumn('finance_pic_bagian');
            $table->dropColumn('finance_pic_jabatan');
            $table->dropColumn('finance_pic_email');
            $table->dropColumn('finance_pic_kontak');
            $table->dropColumn('technical_pic_nama');
            $table->dropColumn('technical_pic_bagian');
            $table->dropColumn('technical_pic_jabatan');
            $table->dropColumn('technical_pic_email');
            $table->dropColumn('technical_pic_kontak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggan_corporates', function (Blueprint $table) {
            //
        });
    }
};
