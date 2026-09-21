<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanBarangDetail extends Model
{
    use HasFactory;

    protected $table = 'permintaan_barang_details';

    protected $fillable = [
        'permintaan_barang_id',
        'barang_id',
        'qty_diminta',
        'qty_dikirim',
    ];

    /**
     * Get the permintaan barang that owns the detail.
     */
    public function permintaanBarang(): BelongsTo
    {
        return $this->belongsTo(PermintaanBarang::class, 'permintaan_barang_id');
    }

    /**
     * Get the barang associated with the detail.
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
