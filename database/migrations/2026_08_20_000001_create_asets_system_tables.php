<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add tipe_item to detail_purchase_orders
        if (Schema::hasTable('detail_purchase_orders') && !Schema::hasColumn('detail_purchase_orders', 'tipe_item')) {
            Schema::table('detail_purchase_orders', function (Blueprint $table) {
                $table->string('tipe_item')->default('stok')->after('subtotal');
            });
        }

        // 2. Add tipe_item to detail_faktur_pemasoks
        if (Schema::hasTable('detail_faktur_pemasoks') && !Schema::hasColumn('detail_faktur_pemasoks', 'tipe_item')) {
            Schema::table('detail_faktur_pemasoks', function (Blueprint $table) {
                $table->string('tipe_item')->default('stok')->after('subtotal');
            });
        }

        // 3. Create asets table
        if (!Schema::hasTable('asets')) {
            Schema::create('asets', function (Blueprint $table) {
                $table->id();
                $table->string('kode_aset')->unique();
                $table->string('qr_code')->unique();
                $table->string('nama_aset');
                $table->foreignId('barang_id')->nullable()->constrained('barang')->nullOnDelete();
                $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->nullOnDelete();
                $table->foreignId('faktur_pemasok_id')->nullable()->constrained('faktur_pemasok')->nullOnDelete();
                $table->foreignId('gudang_id')->nullable()->constrained('gudangs')->nullOnDelete();
                
                $table->enum('status', ['tersedia', 'terpasang', 'rusak', 'maintenance'])->default('tersedia');
                
                // Info Pelanggan & Lokasi GIS
                $table->string('nama_pelanggan')->nullable();
                $table->string('telepon_pelanggan')->nullable();
                $table->text('alamat_pemasangan')->nullable();
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->dateTime('tanggal_pemasangan')->nullable();
                
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }

        // 4. Create riwayat_asets table
        if (!Schema::hasTable('riwayat_asets')) {
            Schema::create('riwayat_asets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('aset_id')->constrained('asets')->onDelete('cascade');
                $table->enum('aksi', ['diterima_po', 'terpasang', 'ditarik', 'rusak', 'maintenance']);
                $table->text('keterangan')->nullable();
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_asets');
        Schema::dropIfExists('asets');

        if (Schema::hasColumn('detail_faktur_pemasoks', 'tipe_item')) {
            Schema::table('detail_faktur_pemasoks', function (Blueprint $table) {
                $table->dropColumn('tipe_item');
            });
        }

        if (Schema::hasColumn('detail_purchase_orders', 'tipe_item')) {
            Schema::table('detail_purchase_orders', function (Blueprint $table) {
                $table->dropColumn('tipe_item');
            });
        }
    }
};
