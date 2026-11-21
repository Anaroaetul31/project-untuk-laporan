<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pajak (ppn) & colocation tidak lagi jadi nilai baku di master_services.
     * master_services sekarang cuma patokan nama_service & harga_dasar. ppn,
     * colocation, dan pembayaran jadi pilihan manual per baris service yang
     * dipilih pelanggan (pelanggan_corporate_services, forecasting_services,
     * proposal_service_costs).
     */
    public function up(): void
    {
        Schema::table('master_services', function (Blueprint $table) {
            $table->dropColumn(['is_ppn', 'is_colocation']);
        });

        Schema::table('pelanggan_corporate_services', function (Blueprint $table) {
            $table->boolean('colocation')->default(false)->after('ppn');
        });

        Schema::table('forecasting_services', function (Blueprint $table) {
            $table->boolean('colocation')->default(false)->after('ppn');
            $table->string('pembayaran', 20)->default('bulanan')->after('colocation');
        });

        Schema::table('proposal_service_costs', function (Blueprint $table) {
            $table->boolean('colocation')->default(false)->after('ppn');
        });

        // pembayaran di pelanggan_corporate_services & proposal_service_costs
        // sebelumnya enum('C','O'). Ganti jadi varchar dengan nilai baru:
        // bulanan, tahunan, one_time_payment. Data lama: C (Continue) -> bulanan,
        // O (One Time) -> one_time_payment.
        DB::statement("ALTER TABLE `pelanggan_corporate_services` MODIFY COLUMN `pembayaran` VARCHAR(20) NOT NULL DEFAULT 'bulanan'");
        DB::table('pelanggan_corporate_services')->where('pembayaran', 'C')->update(['pembayaran' => 'bulanan']);
        DB::table('pelanggan_corporate_services')->where('pembayaran', 'O')->update(['pembayaran' => 'one_time_payment']);

        DB::statement("ALTER TABLE `proposal_service_costs` MODIFY COLUMN `pembayaran` VARCHAR(20) NOT NULL DEFAULT 'bulanan'");
        DB::table('proposal_service_costs')->where('pembayaran', 'C')->update(['pembayaran' => 'bulanan']);
        DB::table('proposal_service_costs')->where('pembayaran', 'O')->update(['pembayaran' => 'one_time_payment']);
    }

    public function down(): void
    {
        Schema::table('master_services', function (Blueprint $table) {
            $table->boolean('is_ppn')->default(false);
            $table->boolean('is_colocation')->default(false);
        });

        DB::table('pelanggan_corporate_services')->where('pembayaran', 'bulanan')->update(['pembayaran' => 'C']);
        DB::table('pelanggan_corporate_services')->where('pembayaran', '!=', 'C')->update(['pembayaran' => 'O']);
        DB::statement("ALTER TABLE `pelanggan_corporate_services` MODIFY COLUMN `pembayaran` ENUM('C','O') NOT NULL DEFAULT 'C'");

        DB::table('proposal_service_costs')->where('pembayaran', 'bulanan')->update(['pembayaran' => 'C']);
        DB::table('proposal_service_costs')->where('pembayaran', '!=', 'C')->update(['pembayaran' => 'O']);
        DB::statement("ALTER TABLE `proposal_service_costs` MODIFY COLUMN `pembayaran` ENUM('C','O') NOT NULL DEFAULT 'C'");

        Schema::table('pelanggan_corporate_services', function (Blueprint $table) {
            $table->dropColumn('colocation');
        });

        Schema::table('forecasting_services', function (Blueprint $table) {
            $table->dropColumn(['colocation', 'pembayaran']);
        });

        Schema::table('proposal_service_costs', function (Blueprint $table) {
            $table->dropColumn('colocation');
        });
    }
};
