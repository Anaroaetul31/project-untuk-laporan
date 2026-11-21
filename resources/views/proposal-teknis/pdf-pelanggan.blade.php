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
            background-color: #f8fafc; /* Soft gray background */
            color: #1e293b;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            letter-spacing: 0.5px;
        }
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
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
            font-size: 11.5px;
            border-top: 1.5px solid #cbd5e1;
        }

        .terms-box {
            margin-top: 15px;
            margin-bottom: 20px;
        }
        .terms-title {
            font-weight: bold;
            color: #1e293b;
            font-size: 11px;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        .terms-box ol {
            margin: 0;
            padding-left: 15px;
            color: #334155;
        }
        .terms-box li {
            margin-bottom: 4px;
            font-size: 11px;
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
        @page {
            margin: 120px 50px 80px 50px;
        }
        header {
            position: fixed;
            top: -90px;
            left: 0px;
            right: 0px;
            height: 70px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        footer {
            position: fixed;
            bottom: -50px;
            left: 0px;
            right: 0px;
            height: 30px;
            text-align: right;
            font-size: 10px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
        .pagenum:before {
            content: counter(page);
        }
        .pagecount:before {
            content: counter(pages);
        }
        .watermark {
            position: fixed;
            top: 25%;
            left: 15%;
            width: 70%;
            opacity: 0.05;
            z-index: -1000;
            text-align: center;
        }
        .watermark img {
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 50%; vertical-align: middle;">
                    <?php 
                        $logoPath = public_path('images/fbt.png');
                        $logoData = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
                    ?>
                    @if(!empty($logoData))
                        <img src="data:image/png;base64,{{ $logoData }}" style="height: 45px;">
                    @else
                        <h2 style="margin: 0; color: #1e293b;">PT. AKSES DIGITAL</h2>
                    @endif
                </td>
                <td style="width: 50%; text-align: right; vertical-align: middle; font-size: 9px; color: #64748b; line-height: 1.4;">
                    <strong>PT. AKSES DIGITAL</strong><br>
                    Graha ADI Lt. 3, Jl. Raya Kebayoran Lama No. 12, Jakarta Selatan 12210<br>
                    Email: info@aksesdigital.id | Web: www.aksesdigital.id
                </td>
            </tr>
        </table>
    </header>

    <footer>
        <i>Dokumen resmi diterbitkan oleh PT. AKSES DIGITAL</i> &nbsp;|&nbsp; Halaman <span class="pagenum"></span> dari <span class="pagecount"></span>
    </footer>

    <div class="watermark">
        @if(!empty($logoData))
            <img src="data:image/png;base64,{{ $logoData }}">
        @endif
    </div>

    <main>

    <!-- Header / Kop Surat -->
    @php
        $companyName = 'PT. AKSES DIGITAL';
        $clientName = $proposal->pelangganCorporate->nama_corporate ?? '-';
        if (str_starts_with($clientName, 'PT ')) {
            $clientName = 'PT. ' . substr($clientName, 3);
        }
    @endphp


    <!-- Document Info Header -->
    <div class="doc-title">
        <h1>SURAT PENAWARAN HARGA</h1>
    </div>

    <!-- Info Section (Formal Letter Format) -->
    @php
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $tanggal = \Carbon\Carbon::parse($proposal->tanggal_dibuat);
        $tanggalIndo = $tanggal->format('d') . ' ' . $bulanIndo[(int)$tanggal->format('m')] . ' ' . $tanggal->format('Y');
    @endphp
    <!-- Tanggal Surat -->
    @php
        $rawKota = $proposal->pelangganCorporate->kota->name ?? 'Jakarta';
        $cleanKota = preg_replace('/^(KOTA ADM\.|KOTA|KABUPATEN|KAB\.)\s+/i', '', $rawKota);
        $cleanKota = ucwords(strtolower($cleanKota));
    @endphp
    <div style="font-size: 11px; line-height: 1.7; margin-top: 5px; margin-bottom: 10px; text-align: right; color: #334155;">
        {{ $cleanKota }}, {{ $tanggalIndo }}
    </div>

    <table style="width: 100%; margin-top: 10px; margin-bottom: 5px; font-size: 11px; line-height: 1.7;">
        <tr>
            <td style="width: 15%; vertical-align: top; font-weight: bold;">Nomor</td>
            <td style="width: 2%; vertical-align: top;">:</td>
            <td colspan="4" style="vertical-align: top;">{{ $proposalNumber }}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; font-weight: bold;">Perihal</td>
            <td style="vertical-align: top;">:</td>
            <td colspan="4" style="vertical-align: top;">Penawaran Harga Layanan Infrastruktur Jaringan</td>
        </tr>
    </table>

    <!-- Address Block (Formal Indonesian Letter Format) -->
    @php
        $picName = $proposal->pelangganCorporate->main_pic_nama ?? '';
        $picJabatan = $proposal->pelangganCorporate->main_pic_jabatan ?? '';
        $clientCompanyName = $proposal->pelangganCorporate->nama_corporate ?? '-';
        $alamat = $proposal->pelangganCorporate->alamat_corporate ?? '';
    @endphp
    <div style="font-size: 11px; line-height: 1.7; margin-top: 20px; margin-bottom: 5px; color: #334155;">
        <strong>Kepada Yth.</strong><br>
        @if(!empty($picName))
            <strong>{{ $picName }}</strong><br>
            @if(!empty($picJabatan))
                {{ $picJabatan }}<br>
            @endif
        @else
            <strong>Bapak/Ibu Pimpinan</strong><br>
        @endif
        <strong>{{ $clientCompanyName }}</strong><br>
        @if(!empty($alamat))
            {{ $alamat }}<br>
        @endif
        <span style="font-style: italic;">Di Tempat</span>
    </div>

    <!-- Intro Letter Block -->
    <div style="font-size: 11px; line-height: 1.7; margin-top: 25px; margin-bottom: 20px; color: #334155;">
        Dengan hormat,<br><br>
        Menindaklanjuti pembicaraan dan kebutuhan infrastruktur jaringan internet di perusahaan Bapak/Ibu, bersama ini kami dari <strong>{{ $companyName }}</strong> bermaksud menyampaikan penawaran harga dengan rincian sebagai berikut:
    </div>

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
                    <td class="text-right">{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #64748b; padding: 15px;">Tidak ada komponen pengadaan barang.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="4" class="total-label">Total Biaya Pengadaan Barang (One-Time Cost) :</td>
                <td class="total-amount">{{ number_format($totalBarang, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Services / Layanan Section -->
    <div class="section-title">B. Biaya Bulanan / Layanan (Services)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 50%;">Deskripsi Layanan</th>
                <th style="width: 20%;" class="text-right">Tarif Dasar (Rp)</th>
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
                    <td class="text-right">{{ number_format($service->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $service->ppn > 0 ? 'Ya ('.$service->ppn.'%)' : 'Tidak' }}</td>
                    <td class="text-right">{{ number_format($service->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #64748b; padding: 15px;">Tidak ada rincian layanan tambahan.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="4" class="total-label">Total Biaya Layanan Bulanan (Recurring Cost) :</td>
                <td class="total-amount">{{ number_format($totalLayanan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Ringkasan Total Penawaran -->
    <div class="section-title">C. Ringkasan Total Penawaran</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 70%; text-align: left;">Kategori Pembiayaan</th>
                <th style="width: 30%; text-align: right;">Total Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1. Total Biaya Pengadaan Barang (One-Time Cost)</td>
                <td class="text-right">{{ number_format($totalBarang, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>2. Total Biaya Layanan Bulanan (Recurring Cost)</td>
                <td class="text-right">{{ number_format($totalLayanan, 0, ',', '.') }}</td>
            </tr>
            <tr style="background-color: #f8fafc; font-weight: bold;">
                <td style="font-weight: bold; border-top: 1.5px solid #cbd5e1; background-color: #f1f5f9; color: #1e293b; padding: 8px 10px;">Grand Total Investasi Awal (Bulan Pertama) :</td>
                <td class="text-right" style="font-weight: bold; border-top: 1.5px solid #cbd5e1; background-color: #f1f5f9; color: #1e293b; font-size: 11px; padding: 8px 10px;">{{ number_format($totalBarang + $totalLayanan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Syarat & Ketentuan -->
    <div class="terms-box">
        <div class="terms-title">Syarat dan Ketentuan:</div>
        <ol>
            <li>Harga pengadaan material (Bagian A) bersifat <em>One-Time Charge</em> (dibayarkan sekali di awal).</li>
            <li>Biaya layanan (Bagian B) bersifat <em>Monthly Recurring Charge</em> (ditagihkan secara berkala setiap bulan).</li>
            <li>Harga di atas belum termasuk PPN 11% (kecuali ada keterangan khusus).</li>
            <li>Penawaran ini berlaku selama <strong>{{ $proposal->masa_berlaku }} hari</strong> sejak tanggal diterbitkan.</li>
            <li>Estimasi waktu pengerjaan/instalasi adalah <strong>{{ $proposal->estimasi_installasi ?? '-' }} hari kerja</strong> setelah diterimanya <em>Purchase Order</em> (PO).</li>
            <li>Masa kontrak berlangganan minimal selama <strong>12 bulan</strong> sejak layanan aktif.</li>
            <li>Jatuh tempo pembayaran tagihan adalah <strong>{{ $proposal->pelangganCorporate->syarat_bayar ?? 14 }} hari</strong> setelah <em>invoice</em> diterima.</li>
            <li>Pembayaran ditransfer ke rekening resmi perusahaan:
                <ul style="margin-top: 3px; padding-left: 10px; list-style-type: none;">
                    @forelse($rekenings as $rek)
                        <li>- <strong>{{ $rek->tipe }}</strong> a/n {{ $rek->atas_nama }} (No. Rek: {{ $rek->nomor_rekening }})</li>
                    @empty
                        <li>- Bank Mandiri a/n PT. AKSES DIGITAL (No. Rek: 123-00-1234567-8)</li>
                    @endforelse
                </ul>
            </li>
        </ol>
    </div>

    <!-- Closing Letter Block -->
    <div style="font-size: 11px; line-height: 1.6; margin-top: 20px; margin-bottom: 25px; color: #334155;">
        Demikian penawaran ini kami sampaikan. Kami sangat menantikan kesempatan untuk dapat menjalin kerja sama dengan perusahaan yang Bapak/Ibu pimpin. Jika ada hal yang perlu didiskusikan lebih lanjut, jangan ragu untuk menghubungi kami.<br><br>
        Atas perhatian dan waktu yang diberikan, kami ucapkan terima kasih.
    </div>

    <!-- Signatures -->
    <table class="signature-container">
        <tr>
            <td class="signature-col">
                <div>Disiapkan Oleh,</div>
                <div class="font-bold" style="color: #1e293b; margin-top: 2px;">{{ $companyName }}</div>
                @if(!empty($amTtdData))
                    <div style="text-align: center;">
                        <img src="data:image/png;base64,{{ $amTtdData }}" style="max-height: 55px; margin-top: 10px; margin-bottom: 5px;">
                    </div>
                @else
                    <div style="height: 70px;"></div>
                @endif
                <div class="signature-line"></div>
                <div class="signature-name">{{ $amName }}</div>
                <div class="signature-title">{{ $amTitle }}</div>
            </td>
            <td class="signature-col">
                <div>Disetujui & Diterima Oleh,</div>
                <div class="font-bold" style="color: #1e293b; margin-top: 2px;">{{ $clientName }}</div>
                <div style="height: 70px;"></div>
                <div class="signature-line"></div>
                <div class="signature-name">Perwakilan Resmi</div>
                <div class="signature-title">Tanda Tangan & Cap Perusahaan</div>
            </td>
        </tr>
    </table>

</main>
</body>
</html>
