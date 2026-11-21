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
        Schema::table('proposal_teknis', function (Blueprint $table) {
            $table->string('file_proposal')->nullable()->after('status')->comment('File PDF Proposal Teknis Pelanggan');
            $table->string('file_proposal_kantor')->nullable()->after('file_proposal')->comment('File PDF Proposal Teknis Kantor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposal_teknis', function (Blueprint $table) {
            $table->dropColumn(['file_proposal', 'file_proposal_kantor']);
        });
    }
};
