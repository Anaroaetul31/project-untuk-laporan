<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('terminasi_pelanggans')
            ->where('status', 'draft')
            ->update(['status' => 'menunggu_penunjukan_teknisi']);

        DB::table('terminasi_pelanggans')
            ->where('status', 'ditugaskan')
            ->update(['status' => 'menunggu_teknisi']);
    }

    public function down(): void
    {
        DB::table('terminasi_pelanggans')
            ->where('status', 'menunggu_penunjukan_teknisi')
            ->update(['status' => 'draft']);

        DB::table('terminasi_pelanggans')
            ->where('status', 'menunggu_teknisi')
            ->update(['status' => 'ditugaskan']);
    }
};
