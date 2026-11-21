<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kontrak extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_kontrak',
        'nama_kontrak',
        'tanggal',
        'status',
        'file_surat_kontrak',
        'ttd_pegawai',
        'ttd_pelanggan',
    ];

    /**
     * Relasi ke ProposalTeknis berdasarkan nama_corporate yang ada di nama_kontrak.
     * Karena tabel kontraks tidak memiliki kolom proposal_id,
     * relasi ini dilakukan melalui pencarian nama perusahaan.
     */
    public function getPelangganCorporate()
    {
        // Ambil nama corporate dari nama_kontrak
        // Format: "Kontrak Layanan Internet - NAMA PERUSAHAAN"
        $namaKontrak = strtolower(trim($this->nama_kontrak));

        return PelangganCorporate::all()->first(function ($pc) use ($namaKontrak) {
            if (empty($pc->nama_corporate)) return false;
            $namaCorporateLower = strtolower(trim($pc->nama_corporate));
            return str_contains($namaKontrak, $namaCorporateLower) || str_contains($namaCorporateLower, $namaKontrak);
        });
    }
}
