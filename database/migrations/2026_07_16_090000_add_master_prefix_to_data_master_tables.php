<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Map of current table name => renamed table name.
     */
    private function tableMap(): array
    {
        return [
            'satuans' => 'master_satuans',
            'services' => 'master_services',
            'rekenings' => 'master_rekenings',
            'pajaks' => 'master_pajaks',
            'flags' => 'master_flags',
            'onts' => 'master_onts',
            'vendors' => 'master_vendors',
            'vendor_pic' => 'master_vendor_pic',
            'kategori_tikets' => 'master_kategori_tikets',
            'sub_kategori_tikets' => 'master_sub_kategori_tikets',
            'prioritas_tikets' => 'master_prioritas_tikets',
        ];
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tableMap() as $from => $to) {
            if (Schema::hasTable($from) && !Schema::hasTable($to)) {
                Schema::rename($from, $to);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->tableMap() as $from => $to) {
            if (Schema::hasTable($to) && !Schema::hasTable($from)) {
                Schema::rename($to, $from);
            }
        }
    }
};
