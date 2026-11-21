<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('dokumen_pelanggans', 'proposal_id')) {
            Schema::table('dokumen_pelanggans', function (Blueprint $table) {
                $table->unsignedBigInteger('proposal_id')->nullable()->after('pelanggan_id');
                $table->foreign('proposal_id')
                      ->references('id')
                      ->on('proposal_teknis')
                      ->onDelete('set null');
            });
        } else {
            Schema::table('dokumen_pelanggans', function (Blueprint $table) {
                $table->foreign('proposal_id')
                      ->references('id')
                      ->on('proposal_teknis')
                      ->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::table('dokumen_pelanggans', function (Blueprint $table) {
            $table->dropForeign(['proposal_id']);
            $table->dropColumn('proposal_id');
        });
    }
};
