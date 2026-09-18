<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Supplier Invoice {{ $faktur->kode_faktur }}</title>
    <style>
        @page {
            margin: 12mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            line-height: 1.35;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            vertical-align: middle;
        }

        /* Kop Surat Corporate Formal */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #0f766e;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .company-name {
            font-size: 15pt;
            font-weight: bold;
            color: #0f766e;
            letter-spacing: 0.5px;
        }
        .company-dept {
            font-size: 8pt;
            color: #475569;
            margin-top: 1px;
        }
        .doc-title {
            font-size: 13pt;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-meta {
            font-size: 8pt;
            color: #475569;
            text-align: right;
            margin-top: 2px;
        }

        /* Status Badge Table */
        .status-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }
        .status-table td {
            padding: 6px 10px;
            vertical-align: middle;
            font-size: 8pt;
        }
        .status-badge {
            display: inline;
            padding: 3px 7px;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
            line-height: 1.2;
            vertical-align: middle;
            white-space: nowrap;
        }
        .badge-lunas { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-menunggu { background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .badge-diterima { background-color: #ccfbf1; color: #0f766e; border: 1px solid #99f6e4; }
        .badge-belum { background-color: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; }

        /* Informasi Vendor, Rekening & Meta Faktur Table */
        .info-table {
            width: 100%;
            margin-bottom: 14px;
            border: 1px solid #cbd5e1;
        }
        .info-table td {
            padding: 6px 10px;
            font-size: 8.5pt;
            vertical-align: top;
        }
        .info-box-title {
            font-size: 8pt;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            margin-bottom: 4px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 2px;
        }

        /* Tabel Data Barang Faktur */
        .data-table {
            width: 100%;
            margin-bottom: 12px;
            border: 1px solid #cbd5e1;
        }
        .data-table th {
            background-color: #f0fdf4;
            color: #064e3b;
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            border-bottom: 2px solid #047857;
        }
        .data-table td {
            font-size: 8pt;
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
        }
        .row-even { background-color: #ffffff; }
        .row-odd { background-color: #f8fafc; }

        /* Summary Total Block */
        .total-table {
            width: 48%;
            float: right;
            margin-bottom: 14px;
            border: 1px solid #cbd5e1;
        }
        .total-table td {
            padding: 4px 8px;
            font-size: 8.5pt;
            border: 1px solid #cbd5e1;
        }
        .total-highlight {
            background-color: #0f766e;
            color: #ffffff;
            font-weight: bold;
            font-size: 10pt;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-left: left; }
        .font-bold { font-weight: bold; }
        .nowrap { white-space: nowrap; }
        .clear { clear: both; }

        /* Proof of Delivery / Image Block */
        .proof-box {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            margin-bottom: 14px;
            background-color: #f8fafc;
        }

        /* Block Tanda Tangan Formal */
        .signature-table {
            width: 100%;
            margin-top: 25px;
            margin-bottom: 10px;
        }
        .signature-table td {
            vertical-align: top;
            font-size: 8pt;
        }

        .footer {
            margin-top: 15px;
            font-size: 7.5pt;
            color: #64748b;
            border-top: 1px solid #cbd5e1;
            padding-top: 4px;
        }
    </style>
</head>
<body>

    @php
        if (!function_exists('getTransparentSignature')) {
            function getTransparentSignature($path) {
                if (!file_exists($path)) return $path;
                
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png'])) return $path;
                
                $hash = md5_file($path);
                $tempDir = storage_path('app/public/temp_signatures');
                if (!file_exists($tempDir)) {
                    @mkdir($tempDir, 0777, true);
                }
                
                $tempPath = $tempDir . '/trans_' . $hash . '.png';
                if (file_exists($tempPath)) return $tempPath;
                
                if ($ext == 'png') {
                    $img = @imagecreatefrompng($path);
                } else {
                    $img = @imagecreatefromjpeg($path);
                }
                
                if (!$img) return $path;
                
                $width = imagesx($img);
                $height = imagesy($img);
                
                $newImg = imagecreatetruecolor($width, $height);
                imagealphablending($newImg, false);
                imagesavealpha($newImg, true);
                $transparent = imagecolorallocatealpha($newImg, 255, 255, 255, 127);
                imagefill($newImg, 0, 0, $transparent);
                
                for ($x = 0; $x < $width; $x++) {
                    for ($y = 0; $y < $height; $y++) {
                        $color = imagecolorat($img, $x, $y);
                        $alphaOriginal = ($color >> 24) & 0x7F;
                        $r = ($color >> 16) & 0xFF;
                        $g = ($color >> 8) & 0xFF;
                        $b = $color & 0xFF;
                        
                        // If already highly transparent, keep it transparent
                        if ($ext == 'png' && $alphaOriginal > 100) {
                            imagesetpixel($newImg, $x, $y, $transparent);
                            continue;
                        }
                        
                        // If pixel is light (background), make it transparent
                        if ($r > 190 && $g > 190 && $b > 190) {
                            imagesetpixel($newImg, $x, $y, $transparent);
                        } else {
                            $alpha = 0; 
                            $avg = ($r + $g + $b) / 3;
                            if ($avg > 120) {
                                $alpha = (int) (($avg - 120) * 127 / 70);
                                if ($alpha > 127) $alpha = 127;
                                if ($alpha < 0) $alpha = 0;
                            }
                            $newColor = imagecolorallocatealpha($newImg, $r, $g, $b, $alpha);
                            imagesetpixel($newImg, $x, $y, $newColor);
                        }
                    }
                }
                
                @imagepng($newImg, $tempPath);
                imagedestroy($img);
                imagedestroy($newImg);
                
                return $tempPath;
            }
        }

        $po = $faktur->purchaseOrder;
        $pemasok = $po ? $po->pemasok : null;
        $gudang = $faktur->gudang ?? ($po ? $po->gudang : null);
        
        // User yang Membuat Faktur
        $dibuatActivity = Spatie\Activitylog\Models\Activity::where('subject_type', 'App\Models\FakturPemasok')
            ->where('subject_id', $faktur->id)
            ->where('event', 'created')
            ->first();
        $dibuatOlehUser = $dibuatActivity && $dibuatActivity->causer ? $dibuatActivity->causer : null;

        // User yang Menerima Faktur (Gudang)
        $diterimaOlehUser = null;
        if ($faktur->status_penerimaan === 'diterima') {
            $diterimaActivity = Spatie\Activitylog\Models\Activity::where('subject_type', 'App\Models\FakturPemasok')
                ->where('subject_id', $faktur->id)
                ->where('event', 'updated')
                ->where('properties->attributes->status_penerimaan', 'diterima')
                ->first();
            
            if ($diterimaActivity && $diterimaActivity->causer) {
                $diterimaOlehUser = $diterimaActivity->causer;
            } elseif ($faktur->transaksiGudang && $faktur->transaksiGudang->count() > 0) {
                $trx = $faktur->transaksiGudang->first();
                $trxActivity = Spatie\Activitylog\Models\Activity::where('subject_type', 'App\Models\TransaksiGudang')
                    ->where('subject_id', $trx->id)
                    ->where('event', 'created')
                    ->first();
                if ($trxActivity && $trxActivity->causer) {
                    $diterimaOlehUser = $trxActivity->causer;
                }
            }
        }
    @endphp

    <!-- Kop Surat Corporate Supplier Invoice -->
    <table class="kop-table">
        <tr>
            <td style="width: 55%;">
                <div class="company-name">Aksesdigital LOGISTIK</div>
                <div class="company-dept">Dokumen Resmi Faktur Pemasok & Penerimaan Barang</div>
            </td>
            <td style="width: 45%;">
                <div class="doc-title">SUPPLIER INVOICE</div>
                <div class="doc-meta">No. Faktur: <strong>{{ $faktur->kode_faktur }}</strong></div>
                <div class="doc-meta">Ref. PO: <strong>{{ $po ? $po->kode_po : '-' }}</strong></div>
                <div class="doc-meta">No. Invoice Toko: <strong>{{ $faktur->nomor_faktur_toko ?? '-' }}</strong></div>
                <div class="doc-meta">Tanggal Faktur: {{ $faktur->tanggal_faktur ? \Carbon\Carbon::parse($faktur->tanggal_faktur)->locale('id')->translatedFormat('d F Y') : '-' }}</div>
            </td>
        </tr>
    </table>

    <!-- Dual Status Summary -->
    <table class="status-table">
        <tr>
            <td style="width: 50%; border-right: 1px solid #cbd5e1;">
                <span style="color: #475569; font-weight: bold;">STATUS PEMBAYARAN:</span> &nbsp;
                @if($faktur->status_pembayaran === 'lunas')
                    <span class="status-badge badge-lunas">LUNAS</span>
                @else
                    <span class="status-badge badge-menunggu">BELUM LUNAS (MENUNGGU)</span>
                @endif
            </td>
            <td style="width: 50%; text-align: right;">
                <span style="color: #475569; font-weight: bold;">STATUS BARANG GUDANG:</span> &nbsp;
                @if($faktur->status_penerimaan === 'diterima')
                    <span class="status-badge badge-diterima">SUDAH DITERIMA DI GUDANG</span>
                @else
                    <span class="status-badge badge-belum">BELUM DITERIMA</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- Info Pemasok, Rekening Bank/E-Wallet & Gudang Penerima -->
    <table class="info-table">
        <tr>
            <td style="width: 50%; border-right: 1px solid #cbd5e1;">
                <div class="info-box-title">PEMASOK / TOKO & REKENING PEMBAYARAN:</div>
                <strong style="font-size: 10pt; color: #0f172a;">{{ $pemasok ? $pemasok->nama_pemasok : '-' }}</strong><br>
                <span>Kontak: {{ $pemasok ? $pemasok->telepon : '-' }} &bull; {{ $pemasok ? $pemasok->email : '-' }}</span><br>
                <span>Alamat: {{ $pemasok ? $pemasok->alamat : '-' }}</span>
                
                <div style="margin-top: 6px; padding-top: 4px; border-top: 1px dashed #cbd5e1;">
                    <strong style="color: #0f766e;">Detail Metode Pembayaran:</strong><br>
                    @php
                        $metode = $faktur->metode_pembayaran ?? ($po ? $po->metode_pembayaran : 'transfer');
                    @endphp
                    @if($metode === 'transfer')
                        <span>Metode: <strong>Transfer Bank</strong></span><br>
                        <span>Bank: <strong>{{ $faktur->nama_bank ?? ($pemasok->nama_bank ?? '-') }}</strong></span><br>
                        <span>No. Rekening: <strong>{{ $faktur->nomor_rekening ?? ($pemasok->nomor_rekening ?? '-') }}</strong></span><br>
                        <span>Atas Nama: <strong>{{ $faktur->nama_penerima ?? ($pemasok->nama_pemilik_rekening ?? '-') }}</strong></span>
                    @elseif($metode === 'ewallet')
                        <span>Metode: <strong>E-Wallet / QRIS</strong></span><br>
                        <span>E-Wallet: <strong>{{ $faktur->nama_ewallet ?? ($pemasok->nama_ewallet ?? '-') }}</strong></span><br>
                        <span>No. HP / QRIS: <strong>{{ $faktur->nomor_ewallet ?? ($pemasok->nomor_ewallet ?? '-') }}</strong></span><br>
                        <span>Atas Nama: <strong>{{ $faktur->nama_penerima_ewallet ?? ($pemasok->nama_pemilik_ewallet ?? '-') }}</strong></span>
                    @else
                        <span>Metode: <strong>Cash / Tunai</strong></span><br>
                        <span>Penerima: <strong>{{ $faktur->nama_penerima ?? ($pemasok->nama_pemasok ?? '-') }}</strong></span>
                    @endif
                </div>
            </td>
            <td style="width: 50%;">
                <div class="info-box-title">GUDANG PENERIMA & KETENTUAN PO:</div>
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 2px 0; color: #475569;">Gudang Tujuan:</td>
                        <td style="padding: 2px 0; text-align: right;" class="font-bold">
                            {{ $gudang ? ucwords(strtolower($gudang->nama_gudang)) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0; color: #475569;">Alamat Gudang:</td>
                        <td style="padding: 2px 0; text-align: right;">
                            {{ $gudang ? ($gudang->alamat_lokasi ?? $gudang->alamat ?? '-') : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 2px 0; color: #475569;">Skema Pembayaran:</td>
                        <td style="padding: 2px 0; text-align: right;" class="font-bold">
                            @php
                                $tF = strtolower($faktur->tipe_pembayaran ?? 'lunas');
                                $jT = $faktur->jumlah_termin ?? ($po->jumlah_termin ?? 1);
                                if ($tF === 'termin') {
                                    $labelFSkema = 'TERM OF PAYMENT (' . $jT . ' KALI)';
                                } elseif ($tF === 'cbd') {
                                    $labelFSkema = 'CBD (CASH BEFORE DELIVERY - DIMUKA)';
                                } elseif ($tF === 'cod') {
                                    $labelFSkema = 'COD (CASH ON DELIVERY - DI TEMPAT)';
                                } else {
                                    $labelFSkema = 'CASH / LUNAS (SEKALIGUS)';
                                }
                            @endphp
                            {{ $labelFSkema }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0; color: #475569;">Tanggal Diterima:</td>
                        <td style="padding: 2px 0; text-align: right;" class="font-bold">
                            @php
                                $trxMasuk = $faktur->transaksiGudang ? $faktur->transaksiGudang->where('jenis_transaksi', 'MASUK')->first() : null;
                                $tglTerima = $faktur->tanggal_terima ?? ($trxMasuk ? $trxMasuk->tanggal_transaksi : null);
                                if (!$tglTerima && $faktur->status_penerimaan === 'diterima') {
                                    $tglTerima = $faktur->updated_at;
                                }
                            @endphp
                            {{ $tglTerima ? \Carbon\Carbon::parse($tglTerima)->locale('id')->translatedFormat('d F Y') : 'Belum Diterima' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Tabel Detail Rincian Barang Faktur -->
    <div class="info-box-title" style="margin-bottom: 6px;">RINCIAN BARANG PADA FAKTUR:</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">NO</th>
                <th style="width: 18%;">KODE BARANG</th>
                <th style="width: 37%;">NAMA BARANG</th>
                <th style="width: 10%;">QTY</th>
                <th style="width: 10%;">SATUAN</th>
                <th style="width: 20%;">HARGA SATUAN (RP)</th>
                <th style="width: 20%;">SUBTOTAL (RP)</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $subtotalItems = 0; 
            @endphp
            @forelse($faktur->detailItems as $index => $item)
                @php
                    $subtotalItem = $item->jumlah * $item->harga_satuan;
                    $subtotalItems += $subtotalItem;
                @endphp
                <tr class="{{ $index % 2 == 0 ? 'row-even' : 'row-odd' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center font-bold">{{ $item->barang->kode_barang ?? '-' }}</td>
                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                    <td class="text-center font-bold">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->barang->satuan ?? 'pcs' }}</td>
                    <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($subtotalItem, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 10px; color: #94a3b8;">Tidak ada rincian barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Calculations Summary Table -->
    @php
        $diskon = $po ? (float) ($po->diskon ?? 0) : 0;
        $ongkir = $po ? (float) ($po->ongkir ?? 0) : 0;
        $nilaiPpn = 0;
        if ($po && $po->kena_ppn) {
            $persenPpn = (float) ($po->persen_ppn ?? 11);
            $tipePpn = $po->tipe_ppn ?? 'sesudah_diskon';
            if ($tipePpn === 'sebelum_diskon') {
                $dasarPpn = $subtotalItems;
            } else {
                $dasarPpn = max(0, $subtotalItems - $diskon);
            }
            $nilaiPpn = round(($dasarPpn * $persenPpn) / 100);
        }
        $totalAkhirFaktur = max(0, $subtotalItems - $diskon) + $ongkir + $nilaiPpn;
    @endphp

    <table class="total-table">
        <tr>
            <td style="width: 55%;" class="text-left">Subtotal Produk:</td>
            <td style="width: 45%;" class="text-right font-bold">Rp {{ number_format($subtotalItems, 0, ',', '.') }}</td>
        </tr>
        @if($diskon > 0)
        <tr>
            <td class="text-left" style="color: #b91c1c;">Diskon PO:</td>
            <td class="text-right font-bold" style="color: #b91c1c;">- Rp {{ number_format($diskon, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if($ongkir > 0)
        <tr>
            <td class="text-left">Ongkos Kirim:</td>
            <td class="text-right font-bold">Rp {{ number_format($ongkir, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if($nilaiPpn > 0)
        <tr>
            <td class="text-left">PPN ({{ $po->persen_ppn ?? 11 }}%{{ $diskon > 0 ? ' dari DPP Rp ' . number_format($dasarPpn, 0, ',', '.') : '' }}):</td>
            <td class="text-right font-bold">Rp {{ number_format($nilaiPpn, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr class="total-highlight">
            <td class="text-left">TOTAL FAKTUR:</td>
            <td class="text-right">Rp {{ number_format($totalAkhirFaktur, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="clear"></div>

    <!-- Catatan Tambahan Faktur / PO -->
    @if($faktur->catatan || ($po && $po->catatan))
        <div class="proof-box" style="margin-top: 6px;">
            <strong style="color: #0f766e;">Catatan Dokumen Faktur / PO:</strong><br>
            <span>{{ $faktur->catatan ?? $po->catatan }}</span>
        </div>
    @endif

    <!-- Proof of Delivery / Upload Image Section if exists -->
    @if($faktur->file_invoice)
        <div class="proof-box">
            <strong style="color: #0f766e;">Lampiran Dokumen Invoice / Bukti Penerimaan:</strong><br>
            <span style="font-size: 7.5pt; color: #64748b;">Dokumen fisik invoice terlampir pada sistem: {{ basename($faktur->file_invoice) }}</span>
        </div>
    @endif

    <!-- Block Tanda Tangan 3 Pihak -->
    <table class="signature-table">
        <tr>
            <td style="width: 33%; text-align: center;">
                <div>Dibuat Oleh,</div>
                <div style="font-size: 7.5pt; color: #64748b; margin-top: 2px;">Admin Pengadaan</div>
                <div style="height: 70px; margin: 5px 0;">
                    @if($dibuatOlehUser && $dibuatOlehUser->tanda_tangan && file_exists(storage_path('app/public/' . $dibuatOlehUser->tanda_tangan)))
                        @php $ttdPath1 = getTransparentSignature(storage_path('app/public/' . $dibuatOlehUser->tanda_tangan)); @endphp
                        <img src="{{ $ttdPath1 }}" style="height: 65px; width: auto; max-width: 150px; margin-top: 5px;">
                    @else
                        <div style="height: 70px;"></div>
                    @endif
                </div>
                <div class="font-bold" style="display: inline-block; padding: 0 15px;">
                    ( {{ $dibuatOlehUser ? $dibuatOlehUser->name : 'Staff Logistik' }} )
                </div>
            </td>
            <td style="width: 34%; text-align: center;">
                <div>Diterima Oleh,</div>
                <div style="font-size: 7.5pt; color: #64748b; margin-top: 2px;">Petugas Gudang</div>
                <div style="height: 70px; margin: 5px 0;">
                    @if($diterimaOlehUser && $diterimaOlehUser->tanda_tangan && file_exists(storage_path('app/public/' . $diterimaOlehUser->tanda_tangan)))
                        @php $ttdPath2 = getTransparentSignature(storage_path('app/public/' . $diterimaOlehUser->tanda_tangan)); @endphp
                        <img src="{{ $ttdPath2 }}" style="height: 65px; width: auto; max-width: 150px; margin-top: 5px;">
                    @else
                        <div style="height: 70px;"></div>
                    @endif
                </div>
                <div class="font-bold" style="display: inline-block; padding: 0 15px;">
                    ( {{ $diterimaOlehUser ? $diterimaOlehUser->name : 'Kepala Gudang' }} )
                </div>
            </td>
            <td style="width: 33%; text-align: center;">
                <div>Disetujui Oleh,</div>
                <div style="font-size: 7.5pt; color: #64748b; margin-top: 2px;">Pemasok / Toko Supplier</div>
                <div style="height: 70px; margin: 5px 0;"></div>
                <div class="font-bold" style="display: inline-block; padding: 0 15px;">
                    ( {{ $pemasok ? $pemasok->nama_pemasok : 'Pemasok/Toko Supplier' }} )
                </div>
            </td>
        </tr>
    </table>

    <!-- Footer Catatan Formal -->
    <div class="footer">
        <table style="width: 100%;">
            <tr>
                <td style="width: 60%;">Dokumen ini diterbitkan secara resmi oleh Sistem Manajemen Logistik Aksesdigital.</td>
                <td style="width: 40%; text-align: right;">Dicetak pada: {{ date('d F Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>

</body>
</html>
