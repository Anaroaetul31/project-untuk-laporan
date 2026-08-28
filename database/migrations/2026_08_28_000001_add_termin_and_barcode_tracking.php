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
        Schema::create('pembayaran_termins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faktur_pemasok_id')->constrained('faktur_pemasok')->onDelete('cascade');
            $table->string('kode_pembayaran')->unique();
            $table->date('tanggal_pembayaran');
            $table->decimal('jumlah_dibayar', 15, 2);
            $table->string('bukti_pembayaran')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('purchase_orders', 'tipe_pembayaran')) {
                $table->string('tipe_pembayaran')->default('lunas')->after('metode_pembayaran');
            }
            if (!Schema::hasColumn('purchase_orders', 'file_perjanjian')) {
                $table->string('file_perjanjian')->nullable()->after('tipe_pembayaran');
            }
        });

        Schema::table('faktur_pemasok', function (Blueprint $table) {
            if (!Schema::hasColumn('faktur_pemasok', 'tipe_pembayaran')) {
                $table->string('tipe_pembayaran')->default('lunas')->after('status_pembayaran');
            }
            if (!Schema::hasColumn('faktur_pemasok', 'file_perjanjian')) {
                $table->string('file_perjanjian')->nullable()->after('file_faktur');
            }
            if (!Schema::hasColumn('faktur_pemasok', 'sisa_pembayaran')) {
                $table->decimal('sisa_pembayaran', 15, 2)->nullable()->after('total_harga');
            }
        });

        Schema::table('transaksi_gudang', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi_gudang', 'status_pelabelan')) {
                $table->string('status_pelabelan')->default('selesai')->after('keterangan');
            }
            if (!Schema::hasColumn('transaksi_gudang', 'total_qty')) {
                $table->integer('total_qty')->default(0)->after('status_pelabelan');
            }
            if (!Schema::hasColumn('transaksi_gudang', 'barcoded_qty')) {
                $table->integer('barcoded_qty')->default(0)->after('total_qty');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_termins');

        Schema::table('faktur_pemasok', function (Blueprint $table) {
            $table->dropColumn(['file_perjanjian', 'sisa_pembayaran']);
        });

        Schema::table('transaksi_gudang', function (Blueprint $table) {
            $table->dropColumn(['status_pelabelan', 'total_qty', 'barcoded_qty']);
        });
    }
};
