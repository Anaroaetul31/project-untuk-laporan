<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah kolom status menjadi VARCHAR di tabel tikets
        // karena mengubah enum bisa problematic tanpa doctrine/dbal, kita gunakan raw SQL
        DB::statement("ALTER TABLE tikets MODIFY COLUMN status VARCHAR(255) DEFAULT 'menunggu_penunjukan_teknisi'");

        // Update existing data if any 'baru' status exists to 'menunggu_penunjukan_teknisi'
        DB::table('tikets')->where('status', 'baru')->update(['status' => 'menunggu_penunjukan_teknisi']);

        Schema::create('tiket_lampirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tiket_id')->constrained('tikets')->onDelete('cascade');
            $table->string('file_path');
            $table->string('file_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiket_lampirans');
        // Rollback raw SQL to original ENUM structure if necessary
        DB::statement("ALTER TABLE tikets MODIFY COLUMN status ENUM('baru', 'diproses', 'ditunda', 'selesai', 'ditutup') DEFAULT 'baru'");
    }
};
