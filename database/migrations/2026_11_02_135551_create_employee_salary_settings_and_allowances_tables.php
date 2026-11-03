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
        $empTable = Schema::hasTable('pegawai') ? 'pegawai' : 'employees';

        // 1. Tabel master komponen tunjangan / potongan (bisa dipakai berulang atau custom)
        if (! Schema::hasTable('allowance_components')) {
            Schema::create('allowance_components', function (Blueprint $table) {
                $table->id();
                $table->string('name'); // misal: Tunjangan Makan, Tunjangan Transport, BPJS Ketenagakerjaan, PPh 21
                $table->enum('type', ['allowance', 'deduction']); // tunjangan (penambah) atau potongan (pengurang)
                $table->decimal('default_amount', 15, 2)->default(0);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Tabel konfigurasi gaji, tunjangan, dan potongan per karyawan
        if (! Schema::hasTable('employee_salary_settings')) {
            Schema::create('employee_salary_settings', function (Blueprint $table) use ($empTable) {
                $table->id();
                $table->foreignId('employee_id')->constrained($empTable)->cascadeOnDelete();
                $table->enum('salary_type', ['bulanan', 'harian'])->default('bulanan');
                $table->decimal('basic_salary', 15, 2)->default(0);
                $table->decimal('daily_rate', 15, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique('employee_id');
            });
        }

        // 3. Tabel relasi item tunjangan/potongan aktif per karyawan
        if (! Schema::hasTable('employee_allowance_items')) {
            Schema::create('employee_allowance_items', function (Blueprint $table) use ($empTable) {
                $table->id();
                $table->foreignId('employee_id')->constrained($empTable)->cascadeOnDelete();
                $table->foreignId('component_id')->nullable()->constrained('allowance_components')->nullOnDelete();
                $table->string('title'); // nama tunjangan / potongan
                $table->enum('type', ['allowance', 'deduction']); // tunjangan / potongan
                $table->decimal('amount', 15, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_allowance_items');
        Schema::dropIfExists('employee_salary_settings');
        Schema::dropIfExists('allowance_components');
    }
};
