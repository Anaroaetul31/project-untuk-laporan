<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'employee_id',
        'shift_id',
        'shift_name',
        'date',
        'clock_in_time',
        'clock_in_lat',
        'clock_in_long',
        'clock_in_distance',
        'clock_in_photo_url',
        'clock_out_time',
        'overtime_hours',
        'clock_out_lat',
        'clock_out_long',
        'clock_out_distance',
        'clock_out_photo_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'overtime_hours' => 'decimal:2',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }
}
