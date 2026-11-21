<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Berita Acara Instalasi - {{ $ba->nomor_ba }}</title>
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
            margin-bottom: 30px;
        }
        .header-logo {
            margin-bottom: 20px;
        }
        .header-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .header-subtitle {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
        }
        
        .section-header {
            background-color: #e5e7eb;
            text-align: center;
            font-weight: bold;
            padding: 5px;
            border: 1px solid #000;
            margin-top: 15px;
            text-transform: uppercase;
        }
        
        table { width: 100%; border-collapse: collapse; }
        table td { vertical-align: top; }
        
        .info-table {
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
        }
        .info-table td { padding: 4px 8px; }
        .info-table td.col-1 { width: 25%; }
        .info-table td.col-2 { width: 2%; text-align: center; }
        .info-table td.col-3 { width: 35%; }
        .info-table td.col-4 { width: 20%; }
        .info-table td.col-5 { width: 2%; text-align: center; }
        .info-table td.col-6 { width: 16%; }
        
        .items-table th, .items-table td {
            border: 1px solid #000;
            padding: 4px 8px;
        }
        .items-table th {
            background-color: #e5e7eb;
            font-weight: bold;
            text-align: left;
        }
        .items-table th.center, .items-table td.center { text-align: center; }
        
        .pernyataan-box {
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 10px;
            text-align: justify;
            font-size: 13px;
        }
        
        .signature-table {
            width: 100%;
            margin-top: 30px;
            text-align: center;
        }
        .signature-table td { 
            width: 50%; 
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
        .stamp-bg {
            position: absolute;
            opacity: 0.15;
            z-index: -1;
            width: 90px;
            height: 90px;
            border: 2px solid blue;
            border-radius: 50%;
            text-align: center;
            left: 50%;
            margin-left: -45px;
            top: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: blue;
            font-weight: bold;
            transform: rotate(-15deg);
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
    </style>
</head>
<body>
    @php
        $pics = $wo->pelanggan->pics->keyBy('jenis_pic');
        $mainPic = $pics['main'] ?? null;
        $teknisPic = $pics['teknis'] ?? null;
    @endphp

    <div class="header">
        <div class="header-logo">
            <!-- Placeholder logo text to mimic fibertrust -->
            <span style="color:#e40e73; font-size: 24px; font-weight: bold; font-family: sans-serif;">fibertrust</span><br>
            <span style="font-size: 12px; font-family: sans-serif; letter-spacing: 1px;">The Faster. The Better</span>
        </div>
        
        <div class="header-title">BERITA ACARA AKTIVASI</div>
        <div class="header-subtitle">No : {{ $ba->nomor_ba }}</div>
    </div>

    <div class="section-header">DATA PELANGGAN</div>
    <table class="info-table">
        <tr>
            <td class="col-1">Nama Lengkap</td>
            <td class="col-2">:</td>
            <td class="col-3">{{ $mainPic->nama ?? '-' }}</td>
            <td class="col-4"></td>
            <td class="col-5"></td>
            <td class="col-6"></td>
        </tr>
        <tr>
            <td class="col-1">Jabatan</td>
            <td class="col-2">:</td>
            <td class="col-3">{{ $mainPic->jabatan ?? '-' }}</td>
            <td class="col-4"></td>
            <td class="col-5"></td>
            <td class="col-6"></td>
        </tr>
        <tr>
            <td class="col-1">Nama Perusahaan</td>
            <td class="col-2">:</td>
            <td class="col-3">{{ $wo->pelanggan->nama_corporate ?? '-' }}</td>
            <td class="col-4"></td>
            <td class="col-5"></td>
            <td class="col-6"></td>
        </tr>
        <tr>
            <td class="col-1">Alamat</td>
            <td class="col-2">:</td>
            <td colspan="4">{{ $wo->pelanggan->alamat_corporate ?? '-' }}</td>
        </tr>
        <tr>
            <td class="col-1">Telepon Kantor</td>
            <td class="col-2">:</td>
            <td class="col-3">{{ $wo->pelanggan->kontak_corporate ?? '-' }}</td>
            <td class="col-4">Kode Pos</td>
            <td class="col-5">:</td>
            <td class="col-6">-</td>
        </tr>
        <tr>
            <td class="col-1">Faksimail Kantor</td>
            <td class="col-2">:</td>
            <td class="col-3">-</td>
            <td class="col-4">Kontak Person Teknik</td>
            <td class="col-5">:</td>
            <td class="col-6">{{ $wo->teknisi->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="col-1">Handphone</td>
            <td class="col-2">:</td>
            <td class="col-3">{{ $wo->pelanggan->kontak_corporate ?? '-' }}</td>
            <td class="col-4">Teknikal C/P Hp</td>
            <td class="col-5">:</td>
            <td class="col-6">-</td>
        </tr>
    </table>

    <div class="section-header">PEKERJAAN</div>
    <table class="info-table">
        <tr>
            <td colspan="6" style="padding-top: 10px;">
                <strong>Jenis Pekerjaan</strong><br>
                [ &nbsp; ] Fiber Optic &nbsp;&nbsp;&nbsp; [ &nbsp; ] Wireless &nbsp;&nbsp;&nbsp; [ &nbsp; ] VPN &nbsp;&nbsp;&nbsp; [ &nbsp; ] Colocation &nbsp;&nbsp;&nbsp; [ &nbsp; ] IT Solution &nbsp;&nbsp;&nbsp; [ &nbsp; ] Lainnya:.....
            </td>
        </tr>
        <tr>
            <td colspan="6" style="padding-bottom: 10px;">
                <strong>Katagori Pekerjaan</strong><br>
                [ x ] Instalasi &nbsp;&nbsp;&nbsp; [ &nbsp; ] Service &nbsp;&nbsp;&nbsp; [ &nbsp; ] Troubleshoot &nbsp;&nbsp;&nbsp; [ &nbsp; ] Maintenance &nbsp;&nbsp;&nbsp; [ &nbsp; ] Dismantle &nbsp;&nbsp;&nbsp; [ &nbsp; ] Lainnya:.....
                <br><br>
                Tanggal Aktivasi &nbsp;&nbsp;&nbsp; : <strong>{{ $ba->created_at ? \Carbon\Carbon::parse($ba->created_at)->format('Y-m-d') : '-' }}</strong>
            </td>
        </tr>
    </table>

    <div class="section-header">LAYANAN DAN PERALATAN</div>
    <table class="items-table">
        <tr><td colspan="5" style="border:none; border-left:1px solid #000; border-right:1px solid #000; font-weight:bold;">Pekerjaan</td></tr>
        <tr>
            <th class="center" style="width: 5%;">No</th>
            <th style="width: 45%;">Deskripsi</th>
            <th class="center" style="width: 15%;">Jumlah</th>
            <th style="width: 20%;">Keterangan</th>
            <th class="center" style="width: 15%;">Tanggal</th>
        </tr>
        @forelse($wo->pelanggan->corporateServices as $service)
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td>{{ $service->service->nama_service ?? '-' }}</td>
                <td class="center">1</td>
                <td>Pemasangan Baru</td>
                <td class="center">{{ $ba->created_at->format('Y-m-d') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="center">Tidak ada layanan.</td>
            </tr>
        @endforelse
    </table>

    <table class="items-table" style="margin-top: 0;">
        <tr><td colspan="5" style="border:none; border-left:1px solid #000; border-right:1px solid #000; font-weight:bold;">Peralatan</td></tr>
        <tr>
            <th class="center" style="width: 5%;">No</th>
            <th style="width: 45%;">Deskripsi</th>
            <th class="center" style="width: 15%;">Jumlah</th>
            <th style="width: 20%;">Keterangan</th>
            <th class="center" style="width: 15%;">Tanggal</th>
        </tr>
        <tr><td class="center">1</td><td></td><td></td><td></td><td></td></tr>
        <tr><td class="center">2</td><td></td><td></td><td></td><td></td></tr>
        <tr><td class="center">3</td><td></td><td></td><td></td><td></td></tr>
    </table>

    <div class="section-header">PERNYATAAN</div>
    <div class="pernyataan-box">
        Telah selesai dipasang dan ditest dengan hasil baik serta dinyatakan siap digunakan/dioperasikan terhitung sejak tanggal penandatanganan Berita Acara Aktivasi Ini. Dalam hal pelanggan belum menandatangani berita acara aktivasi (BAA) dalam waktu 7 hari kalender sejak Fiberconnect mengeluarkan berita acara aktivasi, pelanggan dianggap menyetujui BAA tersebut dan Fiberconnect berhak untuk menagih pelanggan<br>
        Demikian Berita Acara Aktivasi ini dibuat dalam rangkap 2 (dua) asli yang sama bunyinya dan mempunyai kekuatan hukum yang sama setelah ditandatangani oleh kedua belah pihak.
    </div>

    <div class="date-text">
        Cirebon, {{ $ba->created_at ? \Carbon\Carbon::parse($ba->created_at)->translatedFormat('d F Y') : '-' }}
    </div>

    <table class="signature-table">
        <tr>
            <td><strong>PIHAK PERTAMA</strong></td>
            <td><strong>PIHAK KEDUA</strong></td>
        </tr>
        <tr>
            <td>
                <div class="signature-box">
                    @if($ba->ttd_teknisi)
                        @php 
                            if (str_starts_with($ba->ttd_teknisi, 'wo_instalasi/') || str_starts_with($ba->ttd_teknisi, 'signatures/') || str_starts_with($ba->ttd_teknisi, 'pegawai/')) {
                                $teknisiSrc = storage_path('app/public/' . $ba->ttd_teknisi);
                            } else {
                                $teknisiSrc = $ba->ttd_teknisi;
                            }
                        @endphp
                        <img src="{{ $teknisiSrc }}" alt="TTD Teknisi">
                    @endif
                </div>
            </td>
            <td>
                <div class="signature-box">
                    @if($ba->ttd_pelanggan)
                        @php 
                            if (str_starts_with($ba->ttd_pelanggan, 'wo_instalasi/') || str_starts_with($ba->ttd_pelanggan, 'signatures/')) {
                                $pelangganSrc = storage_path('app/public/' . $ba->ttd_pelanggan);
                            } else {
                                $pelangganSrc = $ba->ttd_pelanggan;
                            }
                        @endphp
                        <img src="{{ $pelangganSrc }}" alt="TTD Pelanggan">
                    @else
                        <!-- Placeholder stamp -->
                        <div class="stamp-bg">
                            <span style="font-size: 24px;">WIFIKU</span><br>
                            <span style="font-size: 10px;">all connected</span>
                        </div>
                    @endif
                </div>
            </td>
        </tr>
        <tr>
            <td><strong style="text-decoration: underline;">{{ $wo->teknisi->nama ?? '_____________________' }}</strong></td>
            <td><strong style="text-decoration: underline;">{{ $mainPic->nama ?? '_____________________' }}</strong></td>
        </tr>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td class="left" style="vertical-align: bottom;">
                    <span style="font-size: 13px; color: #e40e73;"><strong>PT. Bina Informatika Solusi</strong></span><br>
                    <span style="color: #555;">
                        Jl. Prakarsa Muda No.258 Kelurahan Pekiringan,<br>
                        Kec. Kesambi, Kota Cirebon, Jawa Barat 45131<br>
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
