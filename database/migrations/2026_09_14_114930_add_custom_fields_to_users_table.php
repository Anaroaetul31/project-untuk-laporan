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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('kontak')->nullable()->after('password');
            $table->string('foto')->nullable()->after('kontak');
            $table->boolean('status')->default(true)->after('foto');
            $table->foreignId('wilayah_pelayanan_id')->nullable()->constrained('wilayah_pelayanans')->onDelete('set null')->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['wilayah_pelayanan_id']);
            $table->dropColumn(['username', 'kontak', 'foto', 'status', 'wilayah_pelayanan_id']);
        });
    }
};
