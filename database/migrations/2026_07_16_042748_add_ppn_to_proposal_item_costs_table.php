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
        Schema::table('proposal_item_costs', function (Blueprint $table) {
            $table->integer('ppn')->default(0)->after('harga')->comment('Dalam persen (%)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposal_item_costs', function (Blueprint $table) {
            $table->dropColumn('ppn');
        });
    }
};
