<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tikets', 'perlu_kunjungan')) {
            Schema::table('tikets', function (Blueprint $table) {
                $table->boolean('perlu_kunjungan')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tikets', 'perlu_kunjungan')) {
            Schema::table('tikets', function (Blueprint $table) {
                $table->dropColumn('perlu_kunjungan');
            });
        }
    }
};
