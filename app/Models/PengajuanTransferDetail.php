<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanTransferDetail extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_transfer_details';

    protected $fillable = [
        'pengajuan_transfer_id',
        'barang_id',
        'qty_diminta',
        'qty_disetujui',
        'catatan',
    ];

    public function pengajuanTransfer(): BelongsTo
    {
        return $this->belongsTo(PengajuanTransfer::class, 'pengajuan_transfer_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}

