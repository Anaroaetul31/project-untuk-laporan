<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Proposal Teknis - {{ $proposalNumber }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #334155; /* Soft Slate Dark */
            font-size: 11px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        
        /* Header / Kop Surat */
        .header-container {
            border-bottom: 1.5px solid #cbd5e1; /* Soft gray border */
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .logo-box {
            float: left;
            width: 40%;
        }
        .info-box {
            float: right;
            width: 55%;
            text-align: right;
            font-size: 9px;
            color: #64748b; /* Soft gray-blue */
            line-height: 1.4;
        }
        .info-box strong {
            color: #1e293b;
            font-size: 11px;
        }
        .clear {
            clear: both;
        }

        /* Document Title */
        .doc-title {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .doc-title h1 {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-title p {
            font-size: 10px;
            color: #64748b;
            margin: 4px 0 0 0;
        }

        /* Info Section */
        .section-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #475569; /* Slate Gray */
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            margin-top: 15px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .info-table td {
            padding: 8px 12px;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-label {
            font-weight: bold;
            color: #475569;
            width: 130px;
        }
        .info-value {
            color: #1e293b;
        }

        /* Data Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th {
            background-color: #f1f5f9; /* Soft light gray */
            color: #475569;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            letter-spacing: 0.5px;
        }
        .data-table td {
            border: 1px solid #e2e8f0;
            padding: 8px 10px;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
        
        /* Summary Row */
        .total-label {
            text-align: right;
            font-weight: bold;
            background-color: #f8fafc;
            color: #475569;
            border-top: 1.5px solid #cbd5e1;
        }
        .total-amount {
            text-align: right;
            font-weight: bold;
            background-color: #f8fafc;
            color: #1e293b;
            font-size: 11.5px;
            border-top: 1.5px solid #cbd5e1;
        }

        /* Syarat & Ketentuan */
        .terms-box {
            background-color: #fef9c3; /* Soft Yellow background */
            border-left: 3px solid #eab308; /* Yellow border */
            padding: 10px 12px;
            margin-top: 15px;
            margin-bottom: 20px;
        }
        .terms-title {
            font-weight: bold;
            color: #854d0e;
            font-size: 10px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .terms-box ul {
            margin: 0;
            padding-left: 15px;
            color: #713f12;
        }
        .terms-box li {
            margin-bottom: 4px;
            font-size: 9.5px;
        }

        /* Signatures */
        .signature-container {
            width: 100%;
            margin-top: 30px;
        }
        .signature-col {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .signature-space {
            height: 55px;
        }
        .signature-line {
            width: 180px;
            border-bottom: 1px solid #94a3b8;
            margin: 0 auto;
        }
        .signature-name {
            font-weight: bold;
            color: #1e293b;
            margin-top: 5px;
        }
        .signature-title {
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- Header / Kop Surat -->
    <div class="header-container">
        <div class="logo-box" style="margin-top: 5px;">
            @php
                $logoPath = public_path('images/fbt.png');
                $logoData = '';
                if (file_exists($logoPath)) {
                    $logoData = base64_encode(file_get_contents($logoPath));
                }
            @endphp
            @if($logoData)
                <img src="data:image/png;base64,{{ $logoData }}" style="height: 38px;">
            @else
                <div style="font-size: 24px; font-weight: bold; color: #1e293b;">fiber<span style="color: #e91e63;">trust</span></div>
            @endif
        </div>
        <div class="info-box">
            <strong>PT. FIBER TRUST</strong><br>
            Graha ADI Lt. 3, Jl. Raya Kebayoran Lama No. 12, Jakarta Selatan, DKI Jakarta 12210<br>
            Email: info@fibertrust.net.id | Website: www.fibertrust.net.id
        </div>
        <div class="clear"></div>
    </div>

    <!-- Document Info Header -->
    <div class="doc-title">
        <h1>Proposal Penawaran Teknis & Harga</h1>
        <p>No. Dokumen: <strong>{{ $proposalNumber }}</strong></p>
    </div>

    <!-- Info Section -->
    <div class="section-title">Informasi Pelanggan & Dokumen</div>
    <table class="info-table">
        <tr>
            <td class="info-label">Nama Perusahaan</td>
            <td class="info-value"><strong>{{ $proposal->pelangganCorporate->nama_corporate ?? '-' }}</strong></td>
            <td class="info-label">Tanggal Penawaran</td>
            <td class="info-value">{{ \Carbon\Carbon::parse($proposal->tanggal_dibuat)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="info-label">Email Perusahaan</td>
            <td class="info-value">{{ $proposal->pelangganCorporate->email_corporate ?? '-' }}</td>
            <td class="info-label">Masa Berlaku Penawaran</td>
            <td class="info-value">{{ $proposal->masa_berlaku }} Hari</td>
        </tr>
        <tr>
            <td class="info-label">Survey ID</td>
            <td class="info-value">{{ $proposal->pelangganCorporate->kode_pelanggan_corporate ?? '-' }}</td>
            <td class="info-label">Estimasi Instalasi</td>
            <td class="info-value">{{ $proposal->estimasi_installasi ?? '-' }} Hari Kerja (setelah tanda tangan PO)</td>
        </tr>
    </table>

    <!-- BoQ / Barang Section -->
    <div class="section-title">A. Bill of Quantity (Pengadaan Barang / Material)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 50%;">Nama Barang / Material</th>
                <th style="width: 15%;" class="text-right">Harga Satuan (Rp)</th>
                <th style="width: 10%;" class="text-center">Kuantitas</th>
                <th style="width: 20%;" class="text-right">Subtotal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalBarang = 0; @endphp
            @forelse($proposal->itemCosts as $key => $item)
                @php $totalBarang += $item->subtotal; @endphp
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td class="text-right">{{ number_format($item->harga, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-right">{{ number_format($item->subtotal, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #64748b; padding: 15px;">Tidak ada komponen pengadaan barang.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="4" class="total-label">Total Biaya Pengadaan Barang (One-Time Cost) :</td>
                <td class="total-amount">{{ number_format($totalBarang, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Services / Layanan Section -->
    <div class="section-title">B. Biaya Bulanan / Layanan (Services)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 35%;">Deskripsi Layanan</th>
                <th style="width: 20%;">Vendor</th>
                <th style="width: 15%;" class="text-right">Tarif Dasar (Rp)</th>
                <th style="width: 10%;" class="text-center">PPN</th>
                <th style="width: 15%;" class="text-right">Total Tarif (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalLayanan = 0; @endphp
            @forelse($proposal->serviceCosts as $key => $service)
                @php $totalLayanan += $service->total_harga; @endphp
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $service->deskripsi }}</td>
                    <td>{{ $service->vendor ?? '-' }}</td>
                    <td class="text-right">{{ number_format($service->harga, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $service->ppn > 0 ? 'Ya ('.$service->ppn.'%)' : 'Tidak' }}</td>
                    <td class="text-right">{{ number_format($service->total_harga, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="color: #64748b; padding: 15px;">Tidak ada rincian layanan tambahan.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="5" class="total-label">Total Biaya Layanan Bulanan (Recurring Cost) :</td>
                <td class="total-amount">{{ number_format($totalLayanan, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Syarat & Ketentuan -->
    <div class="terms-box">
        <div class="terms-title">Syarat & Ketentuan</div>
        <ul>
            <li>Semua biaya pengadaan barang/material di bagian (A) bersifat <strong>One-Time Cost</strong> (dibayar satu kali di awal).</li>
            <li>Biaya layanan di bagian (B) bersifat <strong>Recurring Cost</strong> dan akan ditagihkan secara berkala setiap bulannya.</li>
            <li>Tarif penawaran harga di atas belum termasuk PPN 11% kecuali dinyatakan lain pada tabel rincian layanan.</li>
            <li>Penawaran harga ini berlaku secara sah selama <strong>{{ $proposal->masa_berlaku }} hari</strong> terhitung sejak tanggal dokumen ini diterbitkan.</li>
            <li>Pekerjaan instalasi akan dimulai selambat-lambatnya 3 hari setelah diterimanya Purchase Order (PO) resmi dari pelanggan.</li>
            <li>Minimal masa kontrak berlangganan layanan adalah selama <strong>12 bulan</strong> sejak status layanan dinyatakan aktif (*Go-Live*).</li>
        </ul>
    </div>

    <!-- Signatures -->
    <table class="signature-container">
        <tr>
            <td class="signature-col">
                <div>Disiapkan Oleh,</div>
                <div class="font-bold" style="color: #1e293b; margin-top: 2px;">PT. Fiber Trust</div>
                <div class="signature-space">
                    @if(!empty($amTtdData))
                        <img src="data:image/png;base64,{{ $amTtdData }}" style="height: 50px; margin-top: 2px; margin-bottom: 3px;">
                    @else
                        <div style="height: 55px;"></div>
                    @endif
                </div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $amName }}</div>
                <div class="signature-title">{{ $amTitle }}</div>
            </td>
            <td class="signature-col">
                <div>Disetujui & Diterima Oleh,</div>
                <div class="font-bold" style="color: #1e293b; margin-top: 2px;">{{ $proposal->pelangganCorporate->nama_corporate ?? 'Pelanggan Corporate' }}</div>
                <div class="signature-space"></div>
                <div class="signature-line"></div>
                <div class="signature-name">Perwakilan Resmi</div>
                <div class="signature-title">Tanda Tangan & Cap Perusahaan</div>
            </td>
        </tr>
    </table>

</body>
</html>
