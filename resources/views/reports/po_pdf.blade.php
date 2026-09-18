<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Purchase Order {{ $po->kode_po }}</title>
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
            border-bottom: 3px double #1e293b;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .company-name {
            font-size: 15pt;
            font-weight: bold;
            color: #0f172a;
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

        /* Informasi Vendor & PO Meta Table */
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
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 4px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 2px;
        }

        /* Tabel Data Barang PO */
        .data-table {
            width: 100%;
            margin-bottom: 12px;
            border: 1px solid #cbd5e1;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            border-bottom: 2px solid #334155;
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
            width: 45%;
            float: right;
            margin-bottom: 14px;
            border: 1px solid #cbd5e1;
        }
        .total-table td {
            padding: 4px 8px;
            font-size: 8.5pt;
            border: 1px solid #cbd5e1;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .nowrap { white-space: nowrap; }

        .clear { clear: both; }

        /* Block Tanda Tangan Formal */
        .signature-table {
            width: 100%;
            margin-top: 30px;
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

    <!-- Kop Surat Formal -->
    <table class="kop-table">
        <tr>
            <td style="width: 55%;">
                <div class="company-name">Aksesdigital LOGISTIK</div>
                <div class="company-dept">Departemen Pengadaan (Procurement) & Logistik</div>
            </td>
            <td style="width: 45%;">
                <div class="doc-title">PURCHASE ORDER</div>
                <div class="doc-meta">No. PO: <strong>{{ $po->kode_po }}</strong></div>
                <div class="doc-meta">Tanggal PO: {{ $po->tanggal_po ? \Carbon\Carbon::parse($po->tanggal_po)->locale('id')->translatedFormat('d F Y') : \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</div>
            </td>
        </tr>
    </table>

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
                        
                        if ($ext == 'png' && $alphaOriginal > 100) {
                            imagesetpixel($newImg, $x, $y, $transparent);
                            continue;
                        }
                        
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

        // User yang Membuat PO
        $dibuatActivity = Spatie\Activitylog\Models\Activity::where('subject_type', 'App\Models\PurchaseOrder')
            ->where('subject_id', $po->id)
            ->where('event', 'created')
            ->first();
        $dibuatOlehUser = $dibuatActivity && $dibuatActivity->causer ? $dibuatActivity->causer : null;
    @endphp

    <!-- Info Pemasok & Meta PO -->
    <table class="info-table">
        <tr>
            <td style="width: 50%; border-right: 1px solid #cbd5e1;">
                <div class="info-box-title">DITUJUKAN KEPADA (PEMASOK / VENDOR):</div>
                <strong style="font-size: 10pt; color: #0f172a;">{{ $po->pemasok->nama_pemasok ?? '-' }}</strong><br>
                <span>Kontak Telepon: {{ $po->pemasok->telepon ?? '-' }} &bull; Email: {{ $po->pemasok->email ?? '-' }}</span><br>
                <span>Alamat Pemasok: {{ $po->pemasok->alamat ?? '-' }}</span>
            </td>
            <td style="width: 50%;">
                <div class="info-box-title">INFORMASI DOKUMEN PO:</div>
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 1px 0; color: #475569;">Gudang Tujuan:</td>
                        <td style="padding: 1px 0; text-align: right;" class="font-bold">
                            {{ $po->gudang ? ucwords(strtolower($po->gudang->nama_gudang)) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 0; color: #475569;">Alamat Gudang:</td>
                        <td style="padding: 1px 0; text-align: right;">
                            {{ $po->gudang ? ($po->gudang->alamat_lokasi ?? $po->gudang->alamat ?? '-') : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 0; color: #475569;">Skema Pembayaran:</td>
                        <td style="padding: 1px 0; text-align: right;" class="font-bold">
                            @php
                                $tPo = strtolower($po->tipe_pembayaran ?? 'lunas');
                                if ($tPo === 'termin') {
                                    $labelPoSkema = 'TERM OF PAYMENT (' . ($po->jumlah_termin ?? 1) . ' KALI)';
                                } elseif ($tPo === 'cbd') {
                                    $labelPoSkema = 'CBD (CASH BEFORE DELIVERY - DIMUKA)';
                                } elseif ($tPo === 'cod') {
                                    $labelPoSkema = 'COD (CASH ON DELIVERY - DI TEMPAT)';
                                } else {
                                    $labelPoSkema = 'CASH / LUNAS (SEKALIGUS)';
                                }
                            @endphp
                            {{ $labelPoSkema }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 0; color: #475569;">Metode Pembayaran:</td>
                        <td style="padding: 1px 0; text-align: right;" class="font-bold">
                            @php
                                $metodeNames = [
                                    'cash' => 'Cash / Tunai',
                                    'transfer' => 'Transfer Bank',
                                    'ewallet' => 'E-Wallet / QRIS',
                                    'bca_va' => 'BCA Virtual Account',
                                    'bni_va' => 'BNI Virtual Account',
                                    'bri_va' => 'BRI Virtual Account',
                                    'echannel' => 'Mandiri Bill',
                                    'gopay' => 'GoPay',
                                    'shopeepay' => 'ShopeePay',
                                    'qris' => 'QRIS',
                                ];
                                $name = $metodeNames[$po->metode_pembayaran] ?? strtoupper($po->metode_pembayaran ?? 'Transfer Bank');
                            @endphp
                            {{ $name }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 0; color: #475569;">Waktu Cetak Dokumen:</td>
                        <td style="padding: 1px 0; text-align: right;">{{ date('d/m/Y H:i') }} WIB</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Tabel Rincian Item PO -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">NO.</th>
                <th style="width: 18%;">KODE BARANG</th>
                <th style="width: 36%;">NAMA BARANG</th>
                <th style="width: 10%;">KUANTITAS</th>
                <th style="width: 8%;">SATUAN</th>
                <th style="width: 12%;">HARGA SATUAN</th>
                <th style="width: 12%;">SUBTOTAL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($po->detailItems as $idx => $item)
                <tr class="{{ $idx % 2 == 0 ? 'row-even' : 'row-odd' }}">
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center font-bold nowrap">{{ $item->barang->kode_barang ?? '-' }}</td>
                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                    <td class="text-center font-bold">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->barang->satuan ?? 'Pcs' }}</td>
                    <td class="text-right nowrap">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right font-bold nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="color: #64748b; font-style: italic; padding: 10px;">
                        Tidak ada rincian item barang pada Purchase Order ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ringkasan Total Harga -->
    <table class="total-table">
        <tr>
            <td style="color: #475569;">Subtotal Barang</td>
            <td class="text-right font-bold">Rp {{ number_format($po->subtotal ?? 0, 0, ',', '.') }}</td>
        </tr>
        @if($po->kena_ppn)
        <tr>
            <td style="color: #475569;">PPN ({{ number_format($po->persen_ppn ?? 11, 0) }}%)</td>
            <td class="text-right font-bold">Rp {{ number_format($po->nilai_ppn ?? 0, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if(($po->diskon ?? 0) > 0)
        <tr>
            <td style="color: #475569;">Diskon PO</td>
            <td class="text-right font-bold" style="color: #b91c1c;">- Rp {{ number_format($po->diskon, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if(($po->ongkir ?? 0) > 0)
        <tr>
            <td style="color: #475569;">Ongkos Kirim</td>
            <td class="text-right font-bold" style="color: #0284c7;">Rp {{ number_format($po->ongkir, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr style="background-color: #f1f5f9;">
            <td class="font-bold" style="color: #0f172a;">TOTAL KESELURUHAN</td>
            <td class="text-right font-bold" style="color: #047857; font-size: 9.5pt;">Rp {{ number_format($po->total_harga ?? 0, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="clear"></div>

    @if($po->catatan)
        <div style="margin-top: 6px; padding: 8px 10px; background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 4px; font-size: 8pt;">
            <strong style="color: #475569;">Catatan & Instruksi Pemesanan:</strong><br>
            <span>{{ $po->catatan }}</span>
        </div>
    @endif

    <!-- Signature Block (Sentuhan Manusia Formal) -->
    <table class="signature-table">
        <tr>
            <td style="width: 50%; text-align: center;">
                Dibuat & Diterbitkan oleh,<br>
                <strong>Departemen Pengadaan (Procurement)</strong>
                <div style="height: 70px; margin: 5px 0;">
                    @if($dibuatOlehUser && $dibuatOlehUser->tanda_tangan && file_exists(storage_path('app/public/' . $dibuatOlehUser->tanda_tangan)))
                        @php $ttdPath = getTransparentSignature(storage_path('app/public/' . $dibuatOlehUser->tanda_tangan)); @endphp
                        <img src="{{ $ttdPath }}" style="height: 65px; width: auto; max-width: 150px; margin-top: 5px;">
                    @else
                        <div style="height: 70px;"></div>
                    @endif
                </div>
                ( <strong>{{ $dibuatOlehUser ? $dibuatOlehUser->name : '___________________________' }}</strong> )
            </td>
            <td style="width: 50%; text-align: center;">
                Disetujui / Diterima oleh,<br>
                <strong>Pemasok / Vendor Resmi</strong>
                <div style="height: 70px; margin: 5px 0;">
                    <div style="height: 70px;"></div>
                </div>
                ( <strong>{{ $po->pemasok->nama_pemasok ?? '___________________________' }}</strong> )
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        Dokumen Purchase Order Resmi &bull; Aksesdigital Procurement System &bull; Dicetak otomatis pada {{ date('d/m/Y H:i') }} WIB
    </div>

</body>
</html>
