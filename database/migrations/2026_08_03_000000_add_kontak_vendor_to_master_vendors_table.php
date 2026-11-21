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
        if (Schema::hasTable('master_vendors')) {
            Schema::table('master_vendors', function (Blueprint $table) {
                if (!Schema::hasColumn('master_vendors', 'kontak_vendor')) {
                    $table->string('kontak_vendor')->nullable()->after('alamat_vendor');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('master_vendors')) {
            Schema::table('master_vendors', function (Blueprint $table) {
                if (Schema::hasColumn('master_vendors', 'kontak_vendor')) {
                    $table->dropColumn('kontak_vendor');
                }
            });
        }
    }
};
