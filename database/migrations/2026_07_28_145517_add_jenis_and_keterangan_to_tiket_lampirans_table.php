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
        Schema::table('tiket_lampirans', function (Blueprint $table) {
            $table->string('jenis_lampiran')->nullable()->after('tiket_id');
            $table->text('keterangan')->nullable()->after('file_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tiket_lampirans', function (Blueprint $table) {
            $table->dropColumn(['jenis_lampiran', 'keterangan']);
        });
    }
};
