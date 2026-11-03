<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_salary_settings', function (Blueprint $table) {
            $table->decimal('overtime_rate_per_hour', 15, 2)->default(20000)->after('daily_rate');
        });
    }

    public function down(): void
    {
        Schema::table('employee_salary_settings', function (Blueprint $table) {
            $table->dropColumn('overtime_rate_per_hour');
        });
    }
};
