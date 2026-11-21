<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Work Order - {{ $proposal->nomor_proposal }}</title>
    <style>
        @page { margin: 1cm 1.5cm; }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 14px; 
            color: #000; 
            line-height: 1.3;
        }
        .header {
            width: 100%;
            margin-bottom: 20px;
        }
        .header-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 10px;
        }
        .header-logo {
            text-align: right;
            margin-bottom: 20px;
        }
        .header-logo img {
            max-width: 200px;
        }
        table { width: 100%; border-collapse: collapse; }
        table td { vertical-align: top; }
        .meta-table { margin-bottom: 20px; width: 60%; }
        .meta-table td { padding: 2px 0; }
        .meta-table td:first-child { width: 120px; }
        
        .section-title {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
            margin-top: 15px;
        }
        
        .info-table td { padding: 2px 0; }
        .info-table td:first-child { width: 150px; }
        
        .checkbox {
            display: inline-block;
            font-family: monospace;
            font-size: 14px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        .items-table th, .items-table td {
            border: 1px solid #000;
            padding: 5px;
        }
        .items-table th {
            background-color: #333;
            color: #fff;
            text-align: left;
            font-weight: normal;
        }
        .items-table th.center, .items-table td.center { text-align: center; }
        
        .text-content {
            margin-top: 15px;
        }
        
        .signature-table {
            width: 100%;
            margin-top: 30px;
            text-align: center;
        }
        .signature-table td { 
            width: 33.33%; 
            padding: 0 10px; 
            vertical-align: middle;
        }
        .signature-box {
            height: 90px;
            margin: 10px auto;
            text-align: center;
            position: relative;
        }
        .signature-box img { 
            max-height: 85px; 
            max-width: 160px; 
            height: auto;
            width: auto;
        }
        
        .catatan-box {
            border: 1px solid #000;
            padding: 5px;
            margin-top: 20px;
            font-size: 11px;
        }
        
        .footer {
            margin-top: 50px;
            border-top: 1px solid #e40e73;
            padding-top: 15px;
            font-size: 11px;
        }
        .footer-table { width: 100%; }
        .footer-table td.left { width: 60%; line-height: 1.5; vertical-align: middle; }
        .footer-table td.right { width: 40%; text-align: right; vertical-align: middle; }
        .footer-logo { max-width: 60px; margin-left: 5px; }
    </style>
</head>
<body>
    @php
        $pics = $wo->pelanggan->pics->keyBy('jenis_pic');
        $mainPic = $pics['main'] ?? null;
        $financePic = $pics['finance'] ?? null;
    @endphp

    <table class="header">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%; text-align: right;">
                <div class="header-logo">
                    <!-- Placeholder logo text to mimic fibertrust -->
                    <span style="color:#e40e73; font-size: 24px; font-weight: bold; font-family: sans-serif;">fibertrust</span><br>
                    <span style="font-size: 12px; font-family: sans-serif; letter-spacing: 1px;">The Faster. The Better</span>
                </div>
            </td>
        </tr>
    </table>

    <div class="header-title">WORKORDER</div>

    <table class="meta-table">
        <tr>
            <td>Nomor</td>
            <td>: {{ $proposal->nomor_proposal }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: {{ $wo->created_at ? \Carbon\Carbon::parse($wo->created_at)->translatedFormat('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Marketing</td>
            <td>: {{ $wo->creator->name ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">Data Pelanggan</div>
    <table class="info-table">
        <tr>
            <td>Customer ID</td>
            <td>: {{ $wo->pelanggan->kode_pelanggan_corporate ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>: {{ $wo->pelanggan->nama_corporate ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: {{ $wo->pelanggan->alamat_corporate ?? '-' }}</td>
        </tr>
        <tr>
            <td>No Tlp</td>
            <td>: {{ $wo->pelanggan->kontak_corporate ?? '-' }}</td>
        </tr>
        <tr>
            <td>PIC</td>
            <td>: {{ $mainPic->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>Email</td>
            <td>: {{ $wo->pelanggan->email_corporate ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">Data Pekerjaan</div>
    <table class="info-table">
        <tr>
            <td>Jenis Pekerjaan</td>
            <td>: [ &nbsp; ] Fiber Optic &nbsp;&nbsp;&nbsp; [ &nbsp; ] Wireless &nbsp;&nbsp;&nbsp; [ &nbsp; ] VPN &nbsp;&nbsp;&nbsp; [ &nbsp; ] Colocation &nbsp;&nbsp;&nbsp; [ &nbsp; ] IT Solution</td>
        </tr>
        <tr>
            <td>Katagori Pekerjaan</td>
            <td>: [ x ] Instalasi &nbsp;&nbsp;&nbsp; [ &nbsp; ] Service &nbsp;&nbsp;&nbsp; [ &nbsp; ] Troubleshoot &nbsp;&nbsp;&nbsp; [ &nbsp; ] Maintenance &nbsp;&nbsp;&nbsp; [ &nbsp; ] Dismantle</td>
        </tr>
    </table>

    <div class="section-title">Item Pekerjaan</div>
    <table class="items-table">
        <thead>
            <tr>
                <th class="center" style="width: 5%;">No</th>
                <th style="width: 45%;">Deskripsi</th>
                <th class="center" style="width: 10%;">Jumlah</th>
                <th style="width: 25%;">Keterangan</th>
                <th class="center" style="width: 15%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center">1</td>
                <td>Pemasangan Baru Layanan<br>Vendor : Internal</td>
                <td class="center">1</td>
                <td>Instalasi Perangkat Jaringan</td>
                <td class="center">{{ $wo->tanggal ? \Carbon\Carbon::parse($wo->tanggal)->format('Y-m-d') : '-' }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Item Peralatan</div>
    <table class="items-table">
        <thead>
            <tr>
                <th class="center" style="width: 5%;">No</th>
                <th style="width: 45%;">Deskripsi</th>
                <th class="center" style="width: 10%;">Jumlah</th>
                <th style="width: 25%;">Keterangan</th>
                <th class="center" style="width: 15%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
        @forelse($wo->pelanggan->barangs as $index => $item)
            <tr>
                <td class="center">{{ $index + 1 }}</td>
                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                <td class="center">{{ $item->jumlah }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td class="center">
                    {{ optional($item->created_at)->format('Y-m-d') }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="center">Tidak ada data peralatan</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="text-content">
        Dengan ini kami mohon yang bersangkutan untuk membantu staff kami melaksanakan tugasnya.
    </div>

    <table class="signature-table">
        <tr>
            <td>Diketahui Oleh,</td>
            <td>Pelaksana,</td>
            <td>Pelanggan,</td>
        </tr>
        <tr>
            <td>
                <div class="signature-box">
                    <!-- Kosong untuk diketahui oleh -->
                </div>
            </td>
            <td>
                <div class="signature-box">
                    @if($proposal->ttd_teknisi)
                        @php $teknisiSrc = str_starts_with($proposal->ttd_teknisi, 'wo_instalasi/') ? storage_path('app/public/' . $proposal->ttd_teknisi) : $proposal->ttd_teknisi; @endphp
                        <img src="{{ $teknisiSrc }}" alt="TTD Teknisi">
                    @endif
                </div>
            </td>
            <td>
                <div class="signature-box">
                    @if($proposal->ttd_pelanggan)
                        @php $pelangganSrc = str_starts_with($proposal->ttd_pelanggan, 'wo_instalasi/') ? storage_path('app/public/' . $proposal->ttd_pelanggan) : $proposal->ttd_pelanggan; @endphp
                        <img src="{{ $pelangganSrc }}" alt="TTD Pelanggan">
                    @endif
                </div>
            </td>
        </tr>
        <tr>
            <td><strong style="text-decoration: underline;">{{ $mainPic->nama ?? '_____________________' }}</strong></td>
            <td><strong style="text-decoration: underline;">{{ $wo->teknisi->nama ?? '_____________________' }}</strong></td>
            <td><strong style="text-decoration: underline;">{{ $financePic->nama ?? '_____________________' }}</strong></td>
        </tr>
    </table>

    <div class="catatan-box">
        <strong>Catatan :</strong><br>
        Semua perangkat yang terinstalasi di lokasi pelanggan selama masa berlangganan layanan Bitsnet. Pelanggan wajib mengembalikan semua perangkat kepada Bitsnet dengan segera pada saat berhenti berlangganan layanan Bitsnet sesuai dengan permintaan pelanggan atau karena hal lainnya.
    </div>

    <table class="bottom-signature">
        <tr>
            <td>Dibuat Oleh,</td>
            <td>Diterima Oleh,</td>
        </tr>
        <tr>
            <td>
                <div class="signature-box"></div>
            </td>
            <td>
                <div class="signature-box"></div>
            </td>
        </tr>
        <tr>
            <td>( {{ $wo->creator->name ?? '_______________' }} )</td>
            <td>( _____________________ )</td>
        </tr>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td class="left" style="vertical-align: bottom;">
                    <span style="font-size: 13px; color: #e40e73;"><strong>PT. Bina Informatika Solusi</strong></span><br>
                    <span style="color: #555;">
                        Gedung Wisma Bumiputera , Lantai 7 Suite #701B<br>
                        Jl. Asia Afrika No.141-149, Kb. Pisang, Kec. Sumur Bandung,<br>
                        Kota Bandung, Jawa Barat 40112<br>
                        Telp : 0231-247618 | Email : info@fibertrust.id | www.fibertrust.id
                    </span>
                </td>
                <td class="right" style="vertical-align: bottom; text-align: right;">
                    <table style="width: auto; border:none; border-collapse:collapse; margin-left: auto;">
                        <tr>
                            <td style="padding: 0 4px; border:none;">
                                <div style="border: 1px solid #ccc; text-align: center; width: 75px; border-radius: 3px; overflow: hidden;">
                                    <div style="font-size: 7px; font-weight:bold; padding: 2px 0; color: #555; background: #fff;">CERTIFIED</div>
                                    <div style="background:#e40e73; color:white; font-size:8px; padding:2px 0; border-top: 1px solid #ccc;">ISO 27001:2013</div>
                                </div>
                            </td>
                            <td style="padding: 0 4px; border:none;">
                                <div style="border: 1px solid #ccc; text-align: center; width: 75px; border-radius: 3px; overflow: hidden;">
                                    <div style="font-size: 7px; font-weight:bold; padding: 2px 0; color: #555; background: #fff;">CERTIFIED</div>
                                    <div style="background:#e40e73; color:white; font-size:8px; padding:2px 0; border-top: 1px solid #ccc;">ISO 9001:2015</div>
                                </div>
                            </td>
                            <td style="padding: 0 0 0 4px; border:none;">
                                <div style="border: 1px solid #ccc; text-align: center; width: 75px; border-radius: 3px; overflow: hidden;">
                                    <div style="font-size: 7px; font-weight:bold; padding: 2px 0; color: #555; background: #fff;">CERTIFIED</div>
                                    <div style="background:#e40e73; color:white; font-size:8px; padding:2px 0; border-top: 1px solid #ccc;">ISO 20000-1:2018</div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
