<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranTermin extends Model
{

    use HasFactory;

    protected $table = 'pembayaran_termins';

    protected $fillable = [
        'faktur_pemasok_id',
        'kode_pembayaran',
        'tanggal_pembayaran',
        'jumlah_dibayar',
        'bukti_pembayaran',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'date',
        'jumlah_dibayar' => 'decimal:2',
    ];

    public function fakturPemasok()
    {
        return $this->belongsTo(FakturPemasok::class, 'faktur_pemasok_id');
    }

}

