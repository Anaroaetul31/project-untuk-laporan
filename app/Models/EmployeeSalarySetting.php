<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSalarySetting extends Model
{
    use HasFactory;

    protected $table = 'employee_salary_settings';

    protected $fillable = [
        'employee_id',
        'salary_type',
        'basic_salary',
        'daily_rate',
        'overtime_rate_per_hour',
        'notes',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'overtime_rate_per_hour' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
