<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengajuan Transfer - {{ $pengajuan->kode_pengajuan }}</title>
    <style>
        @page {
            margin: 10mm 15mm 12mm 15mm;
            size: a4 portrait;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            vertical-align: middle;
        }

        /* Kop Surat Resmi Perusahaan (Format Standar Umum) */
        .kop-table {
            width: 100%;
            margin-bottom: 2px;
        }
        .kop-table td {
            vertical-align: middle;
        }
        .company-name {
            font-size: 14pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            line-height: 1.2;
        }
        .company-dept {
            font-size: 8.5pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }
        .company-address {
            font-size: 7.5pt;
            color: #334155;
            line-height: 1.35;
            margin-top: 2px;
        }

        /* Garis Pembatas Kop Surat Standar Ganda (Dual Line) */
        .kop-line-thick {
            border-top: 2.5px solid #0f172a;
            margin-top: 4px;
        }
        .kop-line-thin {
            border-top: 1px solid #0f172a;
            margin-top: 2px;
            margin-bottom: 12px;
        }

        /* Judul Dokumen Resmi Terpusat */
        .doc-title-box {
            text-align: center;
            margin-bottom: 11px;
        }
        .doc-title-text {
            font-size: 12pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 3px;
        }
        .doc-subtitle-text {
            font-size: 8pt;
            color: #475569;
        }
        .doc-code-badge {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-weight: bold;
            color: #0f172a;
            background-color: #f1f5f9;
            padding: 2px 7px;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
        }

        /* Status & Alur Bar */
        .status-table {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .status-table td {
            padding: 5px 8px;
            vertical-align: middle;
            font-size: 7.5pt;
        }
        .status-pill {
            display: inline-block;
            padding: 2.5px 8px;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        .badge-menunggu  { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-dialihkan { background-color: #f3e8ff; color: #6b21a8; border: 1px solid #e9d5ff; }
        .badge-disetujui { background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-dikirim   { background-color: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
        .badge-selesai   { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-eskalasi  { background-color: #fdf2f8; color: #9d174d; border: 1px solid #fbcfe8; }
        .badge-ditolak   { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Informasi Unit Pemohon & Penyedia (2 Kolom) */
        .info-card-table {
            width: 100%;
            margin-bottom: 11px;
            border: 1px solid #cbd5e1;
            border-collapse: collapse;
        }
        .info-card-header {
            background-color: #f1f5f9;
            color: #0f172a;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 5px 8px;
            border-bottom: 1px solid #cbd5e1;
            letter-spacing: 0.3px;
        }
        .info-card-body {
            padding: 6px 8px;
            font-size: 8pt;
            vertical-align: top;
            background-color: #ffffff;
        }
        .info-field-label {
            color: #64748b;
            font-size: 7.5pt;
            display: inline-block;
            width: 95px;
        }
        .info-field-val {
            color: #0f172a;
        }

        /* Tabel Data Barang Resmi */
        .data-table {
            width: 100%;
            margin-bottom: 6px;
            border: 1px solid #0f172a;
            border-collapse: collapse;
        }
        .data-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: bold;
            text-align: center;
            padding: 6px 6px;
            border: 1px solid #334155;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .data-table td {
            font-size: 7.5pt;
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
        }
        .row-even { background-color: #ffffff; }
        .row-odd  { background-color: #f8fafc; }

        .table-summary-bar {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-top: none;
            padding: 4px 8px;
            font-size: 7.5pt;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 10px;
        }

        /* Memo Keperluan & Disposisi */
        .memo-box {
            border: 1px solid #cbd5e1;
            border-left: 3.5px solid #e42558;
            background-color: #f8fafc;
            padding: 6px 8px;
            margin-bottom: 8px;
            font-size: 7.5pt;
        }
        .memo-title {
            font-size: 7.5pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        /* Alert Disposisi PO */
        .po-alert-box {
            border: 1px dashed #f43f5e;
            background-color: #fff1f2;
            padding: 5px 8px;
            margin-bottom: 8px;
            font-size: 7pt;
            color: #9f1239;
            line-height: 1.35;
        }

        /* SOP / Ketentuan Logistik */
        .terms-box {
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            padding: 4px 8px;
            margin-bottom: 11px;
            font-size: 6.5pt;
            color: #64748b;
            line-height: 1.35;
        }

        /* Lembar Tanda Tangan 3 Kolom */
        .signature-table {
            width: 100%;
            margin-top: 5px;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            font-size: 7.5pt;
            padding: 0 4px;
        }
        .sig-role-title {
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            font-size: 7.5pt;
            margin-bottom: 2px;
        }
        .sig-dept {
            font-size: 7pt;
            color: #64748b;
        }
        .sig-container {
            height: 56px;
            margin: 3px 0;
            vertical-align: middle;
        }
        .sig-img {
            max-height: 50px;
            max-width: 130px;
            height: auto;
            width: auto;
        }
        .sig-line {
            display: inline-block;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 1px solid #0f172a;
            padding-bottom: 1px;
            min-width: 140px;
        }
        .sig-unit {
            font-size: 6.5pt;
            color: #64748b;
            margin-top: 2px;
        }

        /* Footer Audit Trail */
        .footer-table {
            width: 100%;
            margin-top: 9px;
            border-top: 1px solid #cbd5e1;
            padding-top: 4px;
            font-size: 6.5pt;
            color: #64748b;
        }

        /* Utility */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }
        .nowrap { white-space: nowrap; }
    </style>
</head>
<body>

    @php
        // Helper transparent signature (identik dengan di po_pdf dan faktur_pdf)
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

        // Ambil logo resmi perusahaan
        $logoFile = public_path('images/perusahaan/BG-1.png');
        $logoBase64 = null;
        if (file_exists($logoFile)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoFile));
        }

        // Status badge logic
        $st = strtoupper($pengajuan->status ?? 'MENUNGGU');
        $badgeClass = 'badge-menunggu';
        $statusLabel = 'Menunggu Verifikasi Stok';

        if ($st === 'DIALIHKAN') {
            $badgeClass = 'badge-dialihkan';
            $statusLabel = 'Dialihkan ke Gudang Cabang';
        } elseif ($st === 'DISETUJUI') {
            $badgeClass = 'badge-disetujui';
            $statusLabel = 'Disetujui (Siap Kirim)';
        } elseif ($st === 'DIKIRIM') {
            $badgeClass = 'badge-dikirim';
            $statusLabel = 'Dalam Pengiriman (Mutasi)';
        } elseif ($st === 'SELESAI') {
            $badgeClass = 'badge-selesai';
            $statusLabel = 'Selesai / Diterima di Tujuan';
        } elseif ($st === 'ESKALASI_PO') {
            $badgeClass = 'badge-eskalasi';
            $statusLabel = 'Dieskalasi ke Purchase Order (PO)';
        } elseif ($st === 'DITOLAK') {
            $badgeClass = 'badge-ditolak';
            $statusLabel = 'Pengajuan Ditolak';
        }

        $userPemohon = $pengajuan->userPemohon;
        $userApprover = $pengajuan->userApprover;
    @endphp

    <!-- KOP SURAT RESMI PERUSAHAAN (Format Standar Umum) -->
    <table class="kop-table">
        <tr>
            <td style="width: 16%; text-align: left; vertical-align: middle;">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" style="max-height: 48px; width: auto; max-width: 120px;">
                @endif
            </td>
            <td style="width: 68%; text-align: center; vertical-align: middle; padding: 0 4px;">
                <div class="company-name">PT FIBER TRUST INDONESIA</div>
                <div class="company-dept">DIVISI LOGISTIK &amp; PERGUDANGAN (SUPPLY CHAIN)</div>
                <div class="company-address">Menara Digital Lt. 12, Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan 12190</div>
                <div class="company-address">Telepon: (021) 5088-7200 &bull; Email: logistic@fibertrust.co.id &bull; Website: www.fibertrust.co.id</div>
            </td>
            <td style="width: 16%;"></td>
        </tr>
    </table>

    <!-- Garis Pembatas Kop Surat Standar Ganda -->
    <div class="kop-line-thick"></div>
    <div class="kop-line-thin"></div>

    <!-- JUDUL DOKUMEN & METADATA RESMI (Center Aligned) -->
    <div class="doc-title-box">
        <div class="doc-title-text">SURAT PENGAJUAN MUTASI &amp; TRANSFER BARANG</div>
        <div class="doc-subtitle-text">
            No. Dokumen: <span class="doc-code-badge">{{ $pengajuan->kode_pengajuan }}</span>
            &nbsp;&bull;&nbsp;
            Tanggal: <strong>{{ $pengajuan->tanggal_pengajuan ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->locale('id')->translatedFormat('d F Y') : \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</strong>
            &nbsp;&bull;&nbsp;
            Sifat: <strong>Internal &bull; Pemindahan Stok (Mutasi)</strong>
        </div>
    </div>

    <!-- Status Bar & Alur Disposisi -->
    <table class="status-table">
        <tr>
            <td style="width: 50%;">
                <span style="color: #475569; font-weight: bold;">STATUS DOKUMEN:</span>
                &nbsp;
                <span class="status-pill {{ $badgeClass }}">{{ $statusLabel }}</span>
            </td>
            <td style="width: 50%; text-align: right;">
                <span style="color: #64748b;">Alur Pemenuhan:</span>
                &nbsp;
                <strong style="color: #0f172a;">Gudang Utama &gt; Gudang Cabang &gt; PO</strong>
            </td>
        </tr>
    </table>

    <!-- Dua Kolom: Unit Gudang Pemohon vs Unit Gudang Penyedia -->
    <table class="info-card-table">
        <tr>
            <!-- Kolom Kiri: Gudang Pemohon -->
            <td style="width: 50%; vertical-align: top; border-right: 1px solid #cbd5e1; padding: 0;">
                <div class="info-card-header">
                    1. GUDANG PEMOHON (REQUESTING WAREHOUSE)
                </div>
                <div class="info-card-body">
                    <div style="margin-bottom: 3px;">
                        <span class="info-field-label">Nama Gudang</span>
                        <strong class="info-field-val" style="font-size: 8.5pt;">{{ $pengajuan->gudangPemohon->nama_gudang ?? '-' }}</strong>
                        <span style="color: #64748b; font-size: 7.5pt;">({{ $pengajuan->gudangPemohon->kode_gudang ?? '-' }})</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <span class="info-field-label">Lokasi / Alamat</span>
                        <span class="info-field-val">{{ $pengajuan->gudangPemohon->alamat_lokasi ?? $pengajuan->gudangPemohon->alamat ?? '-' }}</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <span class="info-field-label">Diajukan Oleh</span>
                        <strong class="info-field-val">{{ $userPemohon->name ?? 'Staff Gudang Pemohon' }}</strong>
                        @if($userPemohon && $userPemohon->nip)
                            <span style="color: #64748b; font-size: 7pt;">(NIP: {{ $userPemohon->nip }})</span>
                        @endif
                    </div>
                    <div>
                        <span class="info-field-label">Waktu Dibuat</span>
                        <span class="info-field-val">{{ $pengajuan->created_at ? $pengajuan->created_at->format('d/m/Y H:i') . ' WIB' : '-' }}</span>
                    </div>
                </div>
            </td>

            <!-- Kolom Kanan: Gudang Penyedia / Tujuan Verifikasi -->
            <td style="width: 50%; vertical-align: top; padding: 0;">
                <div class="info-card-header">
                    2. GUDANG PENYEDIA / VERIFIKATOR (FULFILLING UNIT)
                </div>
                <div class="info-card-body">
                    <div style="margin-bottom: 3px;">
                        <span class="info-field-label">Target Penyedia</span>
                        @if($pengajuan->gudangPenyedia)
                            <strong class="info-field-val" style="font-size: 8.5pt;">{{ $pengajuan->gudangPenyedia->nama_gudang }}</strong>
                            <span style="color: #64748b; font-size: 7.5pt;">({{ $pengajuan->gudangPenyedia->kode_gudang }})</span>
                        @else
                            <strong class="info-field-val" style="color: #0284c7;">Gudang Utama Pusat (Verifikasi Bertingkat)</strong>
                        @endif
                    </div>
                    <div style="margin-bottom: 3px;">
                        <span class="info-field-label">Lokasi Gudang</span>
                        <span class="info-field-val">{{ $pengajuan->gudangPenyedia->alamat_lokasi ?? ($pengajuan->gudangPenyedia->alamat ?? 'Gudang Pusat Logistik') }}</span>
                    </div>
                    <div style="margin-bottom: 3px;">
                        <span class="info-field-label">Petugas PIC</span>
                        <strong class="info-field-val">{{ $userApprover->name ?? '-' }}</strong>
                        @if($userApprover && $userApprover->nip)
                            <span style="color: #64748b; font-size: 7pt;">(NIP: {{ $userApprover->nip }})</span>
                        @endif
                    </div>
                    <div>
                        <span class="info-field-label">Mutasi Terkait</span>
                        @if($pengajuan->transaksiGudang)
                            <strong class="font-mono info-field-val" style="color: #0f172a;">{{ $pengajuan->transaksiGudang->kode_transaksi }}</strong>
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Belum ada mutasi fisik tercatat</span>
                        @endif
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Tabel Daftar Barang Yang Diminta -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">NO</th>
                <th style="width: 16%;">KODE BARANG</th>
                <th style="width: 42%; text-align: left; padding-left: 8px;">NAMA &amp; SPESIFIKASI BARANG</th>
                <th style="width: 14%;">QTY DIMINTA</th>
                <th style="width: 24%; text-align: left; padding-left: 8px;">CATATAN KHUSUS / PERUNTUKAN</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengajuan->details as $index => $item)
                <tr class="{{ $index % 2 == 0 ? 'row-even' : 'row-odd' }}">
                    <td class="text-center font-bold">{{ $index + 1 }}</td>
                    <td class="font-mono text-center font-bold" style="color: #0f172a;">
                        {{ $item->barang->kode_barang ?? '-' }}
                    </td>
                    <td style="padding-left: 8px;">
                        <strong style="color: #0f172a; font-size: 8pt;">{{ $item->barang->nama_barang ?? '-' }}</strong>
                        @if($item->barang && $item->barang->kategori)
                            <div style="font-size: 6.8pt; color: #64748b; margin-top: 1px;">
                                Kategori: <strong>{{ $item->barang->kategori }}</strong>
                            </div>
                        @endif
                    </td>
                    <td class="text-center font-bold" style="font-size: 8pt; color: #0f172a;">
                        {{ number_format($item->qty_diminta, 0, ',', '.') }} {{ $item->barang->satuan ?? 'PCS' }}
                    </td>
                    <td style="padding-left: 8px; color: #475569;">
                        {{ $item->catatan ?: '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 16px; color: #94a3b8;">
                        Tidak ada rincian barang dalam dokumen ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Bar Ringkasan Total Kuantitas -->
    <table class="table-summary-bar">
        <tr>
            <td style="width: 50%;">
                TOTAL MACAM BARANG: <strong>{{ $pengajuan->details->count() }} Jenis</strong>
            </td>
            <td style="width: 50%; text-align: right;">
                TOTAL KUANTITAS DIMINTA: <strong>{{ number_format($pengajuan->details->sum('qty_diminta'), 0, ',', '.') }} Item/Unit</strong>
            </td>
        </tr>
    </table>

    <!-- Memo Keperluan & Catatan Pengajuan -->
    <div class="memo-box">
        <div class="memo-title">Keperluan / Dasar Permintaan Barang:</div>
        <div style="color: #334155; line-height: 1.4;">
            {{ $pengajuan->keterangan ?: 'Permintaan penambahan persediaan stok barang untuk pemenuhan kebutuhan operasional harian dan menjaga ambang batas ketersediaan barang di gudang pemohon.' }}
        </div>
    </div>

    @if($st === 'ESKALASI_PO')
        <!-- Notifikasi Khusus Disposisi Eskalasi PO -->
        <div class="po-alert-box">
            <strong style="text-transform: uppercase;">Informasi Disposisi Pengadaan:</strong>
            Permintaan transfer barang ini telah dialihkan untuk penerbitan <strong>Purchase Order (PO)</strong> kepada vendor eksternal melalui Departemen Pengadaan (Procurement), dikarenakan stok fisik di Gudang Utama dan seluruh Gudang Cabang internal dalam status habis/tidak mencukupi batas minimum.
        </div>
    @endif

    <!-- Catatan SOP Ketentuan Logistik Internal -->
    <div class="terms-box">
        <strong>Ketentuan &amp; Standar Operasional Prosedur (SOP) Mutasi Stok Perusahaan:</strong><br>
        1. Dokumen ini sah sebagai permohonan resmi pemindahan aset &amp; stok persediaan antar-unit kerja PT Fiber Trust Indonesia.<br>
        2. Fisik barang yang keluar dari gudang penyedia wajib dicocokkan dengan Surat Jalan dan diperiksa keutuhan segel/kondisinya.<br>
        3. Petugas gudang pemohon wajib memverifikasi penerimaan fisik dan memperbarui status penerimaan pada sistem selambat-lambatnya 1x24 jam setelah kiriman tiba.
    </div>

    <!-- Lembar Otorisasi & Tanda Tangan 3 Kolom Formal -->
    <table class="signature-table">
        <tr>
            <!-- Kolom 1: Pemohon -->
            <td>
                <div class="sig-role-title">Yang Mengajukan,</div>
                <div class="sig-dept">Staff / PIC Gudang Pemohon</div>
                <div class="sig-container">
                    @if($userPemohon && $userPemohon->tanda_tangan && file_exists(storage_path('app/public/' . $userPemohon->tanda_tangan)))
                        @php $ttdPemohon = getTransparentSignature(storage_path('app/public/' . $userPemohon->tanda_tangan)); @endphp
                        <img src="{{ $ttdPemohon }}" class="sig-img">
                    @else
                        <div style="height: 50px;"></div>
                    @endif
                </div>
                <div>
                    <span class="sig-line">( {{ $userPemohon ? $userPemohon->name : '........................................' }} )</span>
                </div>
                <div class="sig-unit">{{ $pengajuan->gudangPemohon->nama_gudang ?? 'Unit Gudang Pemohon' }}</div>
            </td>

            <!-- Kolom 2: Verifikator / Penyedia -->
            <td>
                <div class="sig-role-title">Yang Memeriksa Stok,</div>
                <div class="sig-dept">Kepala Gudang Penyedia / Utama</div>
                <div class="sig-container">
                    @if($userApprover && $userApprover->tanda_tangan && file_exists(storage_path('app/public/' . $userApprover->tanda_tangan)))
                        @php $ttdApprover = getTransparentSignature(storage_path('app/public/' . $userApprover->tanda_tangan)); @endphp
                        <img src="{{ $ttdApprover }}" class="sig-img">
                    @elseif(file_exists(public_path('images/perusahaan/harunttd.png')) && in_array($st, ['DISETUJUI', 'DIKIRIM', 'SELESAI', 'ESKALASI_PO']))
                        @php $ttdHarun = getTransparentSignature(public_path('images/perusahaan/harunttd.png')); @endphp
                        <img src="{{ $ttdHarun }}" class="sig-img">
                    @else
                        <div style="height: 50px;"></div>
                    @endif
                </div>
                <div>
                    <span class="sig-line">( {{ $userApprover ? $userApprover->name : ($st === 'ESKALASI_PO' ? 'Petugas Logistik Pusat' : '........................................') }} )</span>
                </div>
                <div class="sig-unit">{{ $pengajuan->gudangPenyedia->nama_gudang ?? 'Gudang Utama Pusat' }}</div>
            </td>

            <!-- Kolom 3: Menyetujui (Manager Logistik) -->
            <td>
                <div class="sig-role-title">Menyetujui &amp; Mengetahui,</div>
                <div class="sig-dept">Manager Logistik &amp; Supply Chain</div>
                <div class="sig-container">
                    @if(file_exists(public_path('images/perusahaan/ttdagengfbc.png')) && in_array($st, ['DISETUJUI', 'DIKIRIM', 'SELESAI', 'ESKALASI_PO']))
                        @php $ttdAgeng = getTransparentSignature(public_path('images/perusahaan/ttdagengfbc.png')); @endphp
                        <img src="{{ $ttdAgeng }}" class="sig-img">
                    @else
                        <div style="height: 50px;"></div>
                    @endif
                </div>
                <div>
                    <span class="sig-line">( Ageng Tri Prasetyo, S.T. )</span>
                </div>
                <div class="sig-unit">Head of Logistics &amp; Supply Chain Directorate</div>
            </td>
        </tr>
    </table>

    <!-- Footer Dokumen & Audit Trail Sistem -->
    <table class="footer-table">
        <tr>
            <td style="width: 70%; text-align: left;">
                Dokumen Resmi PT Fiber Trust Indonesia &bull; Dicetak otomatis melalui Sistem Logistik Terpadu pada {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y H:i') }} WIB
            </td>
            <td style="width: 30%; text-align: right;" class="font-mono">
                REF: {{ $pengajuan->kode_pengajuan }} &bull; Hal 1 / 1
            </td>
        </tr>
    </table>

</body>
</html>
