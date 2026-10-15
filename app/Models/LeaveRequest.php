<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_cuti';

    public const JENIS = [
        'tahunan' => 'Cuti Tahunan',
        'menikah' => 'Cuti Menikah',
        'sakit' => 'Izin Sakit',
        'lainnya' => 'Izin Lainnya',
    ];

    public const STATUS = [
        'menunggu' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];

    protected $fillable = [
        'kode_pengajuan',
        'employee_id',
        'diajukan_oleh',
        'jenis_cuti',
        'keterangan_jenis',
        'tanggal_mulai',
        'tanggal_selesai',
        'jumlah_hari',
        'alasan',
        'lampiran',
        'status',
        'catatan_persetujuan',
        'diproses_oleh',
        'diproses_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'diproses_pada' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis_cuti] ?? ucfirst($this->jenis_cuti);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get list of file attachment paths.
     *
     * @return array<int, string>
     */
    public function getLampiranListAttribute(): array
    {
        if (empty($this->lampiran)) {
            return [];
        }

        $decoded = json_decode($this->lampiran, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        return [$this->lampiran];
    }
}
