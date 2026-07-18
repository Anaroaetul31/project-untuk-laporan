<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Proposal Teknis (INTERNAL) - {{ $proposalNumber }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #334155; /* Soft Slate Dark */
            font-size: 10px;
            line-height: 1.4;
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
            font-size: 8.5px;
            color: #64748b; /* Soft gray-blue */
            line-height: 1.4;
        }
        .info-box strong {
            color: #1e293b;
            font-size: 10.5px;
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
            font-size: 15px;
            font-weight: bold;
            color: #1e293b;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-title p {
            font-size: 9.5px;
            color: #64748b;
            margin: 4px 0 0 0;
        }

        /* Info Section */
        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #475569; /* Slate Gray */
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            margin-top: 12px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .info-table td {
            padding: 6px 10px;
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
            margin-bottom: 12px;
        }
        .data-table th {
            background-color: #f8fafc; /* Soft gray background */
            color: #1e293b;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8.5px;
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            letter-spacing: 0.5px;
        }
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: middle;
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
            font-size: 10.5px;
            border-top: 1.5px solid #cbd5e1;
        }

        /* Syarat & Ketentuan */
        .terms-box {
            background-color: #fef9c3; /* Soft Yellow background */
            border-left: 3px solid #eab308; /* Yellow border */
            padding: 8px 10px;
            margin-top: 15px;
            margin-bottom: 15px;
        }
        .terms-title {
            font-weight: bold;
            color: #854d0e;
            font-size: 9px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .terms-box ul {
            margin: 0;
            padding-left: 15px;
            color: #713f12;
        }
        .terms-box li {
            margin-bottom: 3px;
            font-size: 9px;
        }

        /* Signatures */
        .signature-container {
            width: 100%;
            margin-top: 25px;
        }
        .signature-col {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .signature-space {
            height: 50px;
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
            font-size: 8.5px;
            color: #64748b;
        }
        .text-rose-600 {
            color: #e11d48 !important;
            font-weight: bold;
        }
        .text-green-600 {
            color: #16a34a !important;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Header / Kop Surat -->
    @php
        $companyName = 'PT. FIBER TRUST';
        $clientName = $proposal->pelangganCorporate->nama_corporate ?? '-';
        if (str_starts_with($clientName, 'PT ')) {
            $clientName = 'PT. ' . substr($clientName, 3);
        }
    @endphp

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
                <img src="data:image/png;base64,{{ $logoData }}" style="height: 35px;">
            @else
                <div style="font-size: 22px; font-weight: bold; color: #1e293b;">fiber<span style="color: #e91e63;">trust</span> <span style="font-size: 10px; color: #64748b;">(INTERNAL)</span></div>
            @endif
        </div>
        <div class="info-box">
            <strong>{{ $companyName }} - INTERNAL USE ONLY</strong><br>
            Graha ADI Lt. 3, Jl. Raya Kebayoran Lama No. 12, Jakarta Selatan, DKI Jakarta 12210<br>
            Email: info@fibertrust.net.id | Website: www.fibertrust.net.id
        </div>
        <div class="clear"></div>
    </div>

    <!-- Document Info Header -->
    <div class="doc-title">
        <h1>ANALISIS KELAYAKAN BISNIS & PROPOSAL HARGA (INTERNAL)</h1>
    </div>

    <!-- Info Section (Formal Internal Memo Header) -->
    @php
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $tanggal = \Carbon\Carbon::parse($proposal->tanggal_dibuat);
        $tanggalIndo = $tanggal->format('d') . ' ' . $bulanIndo[(int)$tanggal->format('m')] . ' ' . $tanggal->format('Y');
    @endphp
    <table style="width: 100%; margin-top: 15px; margin-bottom: 20px; border-bottom: 1.5px solid #cbd5e1; padding-bottom: 12px; font-size: 11px; line-height: 1.6;">
        <tr>
            <td style="width: 15%; font-weight: bold; vertical-align: top;">KEPADA</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 42%; vertical-align: top;">Kepala Cabang / Manajemen {{ $companyName }}</td>
            <td style="width: 15%; font-weight: bold; vertical-align: top;">NO. PROPOSAL</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 22%; vertical-align: top;">{{ $proposalNumber }}</td>
        </tr>
        <tr>
            <td style="width: 15%; font-weight: bold; vertical-align: top;">DARI</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 42%; vertical-align: top;">{{ $amName }} ({{ $amTitle }})</td>
            <td style="width: 15%; font-weight: bold; vertical-align: top;">TANGGAL</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 22%; vertical-align: top;">{{ $tanggalIndo }}</td>
        </tr>
        <tr>
            <td style="width: 15%; font-weight: bold; vertical-align: top;">HAL</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 42%; vertical-align: top;">Analisis Kelayakan Bisnis & Proposal Harga</td>
            <td style="width: 15%; font-weight: bold; vertical-align: top;">EST. INSTALASI</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 22%; vertical-align: top;">{{ $proposal->estimasi_installasi ?? '-' }} Hari Kerja</td>
        </tr>
        <tr>
            <td style="width: 15%; font-weight: bold; vertical-align: top;">PELANGGAN</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td colspan="4" style="vertical-align: top;"><strong>{{ $clientName }}</strong></td>
        </tr>
    </table>

    <!-- Intro Memo Block -->
    <div style="font-size: 11px; line-height: 1.6; margin-bottom: 20px; color: #334155;">
        Melalui memo ini disampaikan analisis kelayakan bisnis dan proposal harga internal untuk rencana penyediaan layanan internet dan infrastruktur jaringan bagi calon pelanggan <strong>{{ $clientName }}</strong> dengan rincian HPP, tarif jual, dan estimasi margin sebagai berikut:
    </div>

    <!-- BoQ / Barang Section -->
    <div class="section-title">A. Bill of Quantity (Pengadaan Barang / Material - One-Time Cost)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 55%;">Nama Barang / Material</th>
                <th style="width: 15%;" class="text-right">Harga Satuan (Rp)</th>
                <th style="width: 10%;" class="text-center">Kuantitas</th>
                <th style="width: 15%;" class="text-right">Subtotal (Rp)</th>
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
                    <td colspan="5" class="text-center" style="color: #64748b; padding: 12px;">Tidak ada komponen pengadaan barang.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="4" class="total-label">Total Penjualan Barang (One-Time) :</td>
                <td class="total-amount">{{ number_format($totalBarang, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Services / Layanan Section -->
    <div class="section-title">B. Biaya Bulanan / Layanan (Services - Recurring Cost & Profit Analysis)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 26%;">Deskripsi Layanan</th>
                <th style="width: 15%;">Vendor</th>
                <th style="width: 15%;" class="text-right">HPP / Modal (Rp)</th>
                <th style="width: 15%;" class="text-right">Tarif Jual (Rp)</th>
                <th style="width: 10%;" class="text-center">PPN</th>
                <th style="width: 15%;" class="text-right">Profit / Margin (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $totalLayanan = 0; 
                $totalHpp = 0;
                $totalMargin = 0;
            @endphp
            @forelse($proposal->serviceCosts as $key => $service)
                @php 
                    $totalLayanan += $service->total_harga; 
                    $serviceHpp = 0;
                    if ($service->corporate_service_id) {
                        $baseService = \App\Models\Service::find($service->corporate_service_id);
                        if ($baseService) {
                            $serviceHpp = $baseService->harga_dasar;
                        }
                    }
                    $totalHpp += $serviceHpp;
                    $margin = $service->harga - $serviceHpp;
                    $totalMargin += $margin;
                @endphp
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $service->deskripsi }}</td>
                    <td>{{ $service->vendor ?? '-' }}</td>
                    <td class="text-right">{{ number_format($serviceHpp, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($service->harga, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $service->ppn > 0 ? 'Ya ('.$service->ppn.'%)' : 'Tidak' }}</td>
                    <td class="text-right {{ $margin < 0 ? 'text-rose-600' : 'text-green-600' }}">{{ number_format($margin, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="color: #64748b; padding: 12px;">Tidak ada rincian layanan bulanan.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="4" class="total-label">Total HPP / Modal Bulanan :</td>
                <td colspan="3" class="total-amount" style="text-align: left; padding-left: 8px;">{{ number_format($totalHpp, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="4" class="total-label">Total Tarif Jual Bulanan (Excl. PPN) :</td>
                <td colspan="3" class="total-amount" style="text-align: left; padding-left: 8px;">{{ number_format($proposal->serviceCosts->sum('harga'), 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="4" class="total-label">Total Estimasi Keuntungan / Margin Bulanan :</td>
                <td colspan="3" class="total-amount {{ $totalMargin < 0 ? 'text-rose-600' : 'text-green-600' }}" style="text-align: left; padding-left: 8px;">{{ number_format($totalMargin, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Syarat & Ketentuan (Internal Notes) -->
    <div class="terms-box">
        <div class="terms-title">Catatan Penggunaan Dokumen (Internal)</div>
        <ul>
            <li>Dokumen ini memuat data rahasia perusahaan termasuk struktur HPP (Harga Pokok Penjualan) dan margin profit.</li>
            <li>Dilarang keras menyebarluaskan versi dokumen internal ini kepada pihak luar, termasuk klien/pelanggan.</li>
            <li>Status persetujuan proposal saat ini adalah <strong>{{ $proposal->status }}</strong>.</li>
            <li>Rekening pembayaran resmi perusahaan yang terdaftar:
                <ul style="margin-top: 5px; list-style-type: square; padding-left: 15px; color: #713f12;">
                    @forelse($rekenings as $rek)
                        <li><strong>{{ $rek->tipe }}</strong> - A/N {{ $rek->atas_nama }} (No. Rek: {{ $rek->nomor_rekening }})</li>
                    @empty
                        <li>Bank Mandiri - A/N PT. FIBER TRUST (No. Rek: 123-00-1234567-8)</li>
                    @endforelse
                </ul>
            </li>
        </ul>
    </div>

    <!-- Signatures (Internal Approval Flow) -->
    <table class="signature-container">
        <tr>
            <td class="signature-col" style="width: 33%;">
                <div>Disiapkan Oleh,</div>
                <div class="font-bold" style="color: #1e293b; margin-top: 2px;">Account Manager</div>
                <div class="signature-space">
                    @if(!empty($amTtdData))
                        <img src="data:image/png;base64,{{ $amTtdData }}" style="height: 45px; margin-top: 2px; margin-bottom: 3px;">
                    @else
                        <div style="height: 50px;"></div>
                    @endif
                </div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $amName }}</div>
                <div class="signature-title">{{ $amTitle }}</div>
            </td>
            <td class="signature-col" style="width: 33%;">
                <div>Diketahui Oleh,</div>
                <div class="font-bold" style="color: #1e293b; margin-top: 2px;">Finance</div>
                <div class="signature-space"></div>
                <div class="signature-line"></div>
                <div class="signature-name">______________________</div>
                <div class="signature-title">Divisi Finance</div>
            </td>
            <td class="signature-col" style="width: 33%;">
                <div>Disetujui Oleh,</div>
                <div class="font-bold" style="color: #1e293b; margin-top: 2px;">Kepala Cabang</div>
                <div class="signature-space"></div>
                <div class="signature-line"></div>
                <div class="signature-name">______________________</div>
                <div class="signature-title">Kepala Cabang {{ $companyName }}</div>
            </td>
        </tr>
    </table>

</body>
</html>
