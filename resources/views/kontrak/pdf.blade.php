<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Kontrak {{ $kontrak->nomor_kontrak }}</title>
    <style>
        @page {
            margin: 15mm 20mm 25mm 20mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #111111;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 4px double #000000;
            padding-bottom: 8px;
            margin-bottom: 25px;
        }
        .header-logo {
            max-height: 55px;
        }
        .company-info {
            text-align: right;
            font-size: 9.5pt;
            line-height: 1.35;
        }
        .title-section {
            text-align: center;
            margin-bottom: 25px;
        }
        .title-section h3 {
            margin: 0;
            font-size: 14pt;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .title-section p {
            margin: 4px 0 0 0;
            font-weight: bold;
            color: #1f2937;
        }
        .page-break {
            page-break-after: always;
        }
        .signature-table {
            width: 100%;
            margin-top: 40px;
            border-collapse: collapse;
            text-align: center;
        }
        .signature-img {
            max-height: 75px;
            max-width: 180px;
            display: block;
            margin: 0 auto;
        }
        .footer {
            position: fixed;
            bottom: -15mm;
            left: 0;
            right: 0;
            height: 45px;
        }
        .footer-table {
            width: 100%;
            border-top: 1px solid #374151;
            padding-top: 9px;
        }
        ol {
            margin-top: 5px;
            margin-bottom: 15px;
            padding-left: 20px;
        }
        li {
            margin-bottom: 5px;
            text-align: justify;
        }
        p {
            text-align: justify;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <!-- FOOTER REPEATED ON ALL PAGES -->
    <div class="footer">
        <table class="footer-table" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 45%; text-align: left; vertical-align: top;">
                    <!-- Teks 'Halaman X dari Y Halaman' otomatis disisipkan oleh Canvas Dompdf -->
                </td>
                <td style="width: 55%; text-align: right; vertical-align: top; font-size: 9.5pt; line-height: 1.35; font-family: 'Times New Roman', Times, serif; color: #111111;">
                    Jl. Prakarsa Muda No. 258, Bedeng Batu, Kec.<br>
                    Kesambi, Kota Cirebon, Jawa Barat 45131
                </td>
            </tr>
        </table>
    </div>

    <!-- HALAMAN 1 -->
    <table class="header-table">
        <tr>
            <td style="width: 45%; vertical-align: middle;">
                @if($logo_base64)
                    <img src="{{ $logo_base64 }}" class="header-logo" alt="Logo Fibertrust">
                @else
                    <strong style="font-size: 18pt; color: #e11d48; font-weight: bold;">fibertrust</strong><br>
                    <span style="font-size: 8pt; color: #4b5563;">The Faster, The Better</span>
                @endif
            </td>
            <td class="company-info">
                <strong style="font-size: 11pt;">PT Bina Informatika Solusi</strong><br>
                Jl. Prakarsa Muda No. 258, Bedeng Batu, Kec.<br>
                Kesambi, Kota Cirebon, Jawa Barat 45131<br>
                Telp : 6281111111920 / fibertrust.id
            </td>
        </tr>
    </table>

    <div class="title-section">
        <h3>DRAFT KONTRAK</h3>
        <p>No. {{ $kontrak->nomor_kontrak }}</p>
    </div>

    <p>Terhitung sejak tanggal <strong>{{ \Carbon\Carbon::parse($kontrak->tanggal)->format('d F Y') }}</strong>, yang bertanda tangan di bawah ini:</p>

    <p style="margin-top: 10px; margin-bottom: 5px;"><strong>PT Bina Informatika Solusi (Fibertrust)</strong>, dalam hal ini diwakili oleh:</p>

    @php
        $jabatan_pegawai = ($pegawai && $pegawai->jabatan) ? (is_object($pegawai->jabatan) ? $pegawai->jabatan->name : $pegawai->jabatan) : 'Account Executive';
    @endphp

    <table style="width: 100%; margin-left: 15px; margin-bottom: 12px;" cellpadding="4">
        <tr>
            <td style="width: 180px;"><strong>Nama</strong></td>
            <td>: <strong>{{ $pegawai ? $pegawai->nama : '' }}</strong></td>
        </tr>
        <tr>
            <td><strong>Jabatan</strong></td>
            <td>: <strong>{{ $jabatan_pegawai }}</strong></td>
        </tr>
        <tr>
            <td><strong>Alamat</strong></td>
            <td>: <strong>{{ $pegawai ? ($pegawai->alamat ?: '') : '' }}</strong></td>
        </tr>
    </table>

    <p>Dalam hal ini bertindak sebagai Penyedia Layanan Internet (ISP) dan selanjutnya disebut sebagai <strong>PIHAK PERTAMA</strong>.</p>

    @php
        $main_pic = ($pelanggan_corporate && $pelanggan_corporate->pics) ? $pelanggan_corporate->pics->where('jenis_pic', 'main')->first() : null;
        $nama_pic = ($main_pic && $main_pic->nama) ? $main_pic->nama : (($pelanggan_corporate && $pelanggan_corporate->main_pic_nama) ? $pelanggan_corporate->main_pic_nama : ($pelanggan_corporate ? $pelanggan_corporate->nama_corporate : $kontrak->nama_kontrak));
        $jabatan_pic = ($main_pic && $main_pic->jabatan) ? $main_pic->jabatan : (($pelanggan_corporate && $pelanggan_corporate->main_pic_jabatan) ? $pelanggan_corporate->main_pic_jabatan : 'Direktur');
    @endphp

    <table style="width: 100%; margin-left: 15px; margin-top: 15px; margin-bottom: 15px;" cellpadding="4">
        <tr>
            <td style="width: 180px;"><strong>Nama Perusahaan</strong></td>
            <td>: <strong>{{ $pelanggan_corporate ? $pelanggan_corporate->nama_corporate : $kontrak->nama_kontrak }}</strong></td>
        </tr>
        <tr>
            <td><strong>Diwakili Oleh</strong></td>
            <td>: <strong>{{ $nama_pic }}</strong></td>
        </tr>
        <tr>
            <td><strong>Jabatan</strong></td>
            <td>: <strong>{{ $jabatan_pic }}</strong></td>
        </tr>
        <tr>
            <td><strong>Alamat Pemasangan</strong></td>
            <td>: <strong>{{ $pelanggan_corporate ? ($pelanggan_corporate->alamat_corporate ?: '') : '' }}</strong></td>
        </tr>
    </table>

    <p>Dalam hal ini bertindak sebagai <em>Pelanggan</em> dan selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong>.</p>

    <p>Kedua belah pihak secara bersama-sama sepakat untuk mengikatkan diri dalam Perjanjian Berlangganan Layanan Akses Internet (Fibertrust) dengan syarat dan ketentuan sebagai berikut:</p>

    <div style="text-align: center; margin-top: 20px;">
        <strong>PASAL 1</strong><br>
        <strong>RUANG LINGKUP LAYANAN</strong>
    </div>
    <ol>
        <li><strong>Layanan Internet:</strong> PIHAK PERTAMA sepakat untuk menyediakan dan menyalurkan layanan akses internet (Internet Service Provider) kepada PIHAK KEDUA di lokasi pemasangan yang telah disepakati.</li>
        <li><strong>Kapasitas Bandwidth:</strong> Layanan internet yang diberikan memiliki kapasitas bandwidth sesuai dengan paket layanan yang dipilih oleh PIHAK KEDUA pada Proposal Teknis.</li>
    </ol>

    <div class="page-break"></div>

    <!-- HALAMAN 2 -->
    <table class="header-table">
        <tr>
            <td style="width: 45%; vertical-align: middle;">
                @if($logo_base64)
                    <img src="{{ $logo_base64 }}" class="header-logo" alt="Logo Fibertrust">
                @else
                    <strong style="font-size: 18pt; color: #e11d48; font-weight: bold;">fibertrust</strong><br>
                    <span style="font-size: 8pt; color: #4b5563;">The Faster, The Better</span>
                @endif
            </td>
            <td class="company-info">
                <strong style="font-size: 11pt;">PT Bina Informatika Solusi</strong><br>
                Jl. Prakarsa Muda No. 258, Bedeng Batu, Kec.<br>
                Kesambi, Kota Cirebon, Jawa Barat 45131<br>
                Telp : 6281111111920 / fibertrust.id
            </td>
        </tr>
    </table>

    <div style="text-align: center; margin-top: 10px;">
        <strong>PASAL 2</strong><br>
        <strong>HAK DAN KEWAJIBAN PIHAK KEDUA</strong>
    </div>
    <p>Hak dan kewajiban Pihak Kedua adalah:</p>
    <ol>
        <li>Berhak mendapatkan layanan akses internet sesuai dengan spesifikasi dan Service Level Agreement (SLA) yang ditawarkan oleh PIHAK PERTAMA.</li>
        <li>Berhak mendapatkan layanan dukungan teknis (Technical Support) apabila terjadi gangguan pada koneksi internet.</li>
        <li>Berkewajiban membayar biaya instalasi (jika ada) dan biaya berlangganan bulanan secara penuh dan tepat waktu sesuai tagihan (invoice) dari PIHAK PERTAMA.</li>
        <li>Wajib menyediakan daya listrik yang stabil dan ruang penempatan perangkat (router/modem/ONT) yang aman dari gangguan cuaca maupun pihak tidak berkepentingan.</li>
        <li>Wajib menjaga dan merawat perangkat keras milik PIHAK PERTAMA yang dipinjamkan/ditempatkan di lokasi PIHAK KEDUA. Segala kerusakan atau kehilangan perangkat akibat kelalaian PIHAK KEDUA menjadi tanggung jawab PIHAK KEDUA.</li>
    </ol>

    <div style="text-align: center; margin-top: 25px;">
        <strong>PASAL 3</strong><br>
        <strong>HAK DAN KEWAJIBAN PIHAK PERTAMA</strong>
    </div>
    <p>Hak dan kewajiban Pihak Pertama adalah:</p>
    <ol>
        <li>Wajib menyediakan akses internet selama 24 jam sehari, 7 hari seminggu dengan kestabilan koneksi yang optimal.</li>
        <li>Wajib melakukan tindakan perbaikan dan pemeliharaan jaringan (maintenance) secepat mungkin apabila terjadi kendala teknis atau gangguan layanan.</li>
        <li>Berhak untuk melakukan pemeliharaan jaringan terjadwal dengan memberikan pemberitahuan sebelumnya kepada PIHAK KEDUA.</li>
        <li>Berhak menerima pembayaran biaya berlangganan internet dan biaya lainnya tepat pada waktunya.</li>
        <li>Berhak melakukan isolir sementara (suspend) atau pemutusan layanan secara sepihak apabila PIHAK KEDUA terlambat atau gagal melunasi tagihan melebihi batas waktu yang ditetapkan.</li>
    </ol>

    <div class="page-break"></div>

    <!-- HALAMAN 3 -->
    <table class="header-table">
        <tr>
            <td style="width: 45%; vertical-align: middle;">
                @if($logo_base64)
                    <img src="{{ $logo_base64 }}" class="header-logo" alt="Logo Fibertrust">
                @else
                    <strong style="font-size: 18pt; color: #e11d48; font-weight: bold;">fibertrust</strong><br>
                    <span style="font-size: 8pt; color: #4b5563;">The Faster, The Better</span>
                @endif
            </td>
            <td class="company-info">
                <strong style="font-size: 11pt;">PT Bina Informatika Solusi</strong><br>
                Jl. Prakarsa Muda No. 258, Bedeng Batu, Kec.<br>
                Kesambi, Kota Cirebon, Jawa Barat 45131<br>
                Telp : 6281111111920 / fibertrust.id
            </td>
        </tr>
    </table>

    <div style="text-align: center; margin-top: 10px;">
        <strong>PASAL 4</strong><br>
        <strong>BIAYA LAYANAN DAN SISTEM PEMBAYARAN</strong>
    </div>
    <p>Ketentuan mengenai biaya dan pembayaran:</p>
    <ol>
        <li>PIHAK KEDUA sepakat untuk membayar biaya berlangganan bulanan (belum termasuk PPN) sesuai paket layanan internet Fibertrust yang disepakati.</li>
        <li>Pembayaran tagihan wajib dilakukan paling lambat tanggal 10 (sepuluh) setiap bulannya.</li>
        <li>Pembayaran ditujukan secara transfer bank ke rekening resmi PIHAK PERTAMA: <strong>BANK BCA Rek. 7850604619 a.n. PT Bina Informatika Solusi</strong>.</li>
        <li>Keterlambatan pembayaran akan dikenakan sanksi berupa teguran lisan, tertulis, hingga pemutusan jaringan secara sepihak oleh PIHAK PERTAMA.</li>
    </ol>

    <div style="text-align: center; margin-top: 25px;">
        <strong>PASAL 5</strong><br>
        <strong>JANGKA WAKTU PERJANJIAN</strong>
    </div>
    <ol>
        <li>Perjanjian ini berlaku selama 1 (satu) tahun terhitung sejak layanan internet mulai diaktifkan.</li>
        <li>Apabila PIHAK KEDUA memutuskan layanan sebelum masa kontrak 1 (satu) tahun berakhir, maka PIHAK KEDUA wajib membayar biaya penalti sesuai dengan ketentuan yang berlaku.</li>
        <li>Perjanjian ini akan diperpanjang secara otomatis untuk periode berikutnya jika tidak ada pemberitahuan tertulis pengakhiran kontrak dari salah satu pihak, minimal 14 (empat belas) hari sebelum masa kontrak berakhir.</li>
    </ol>

    <div style="text-align: center; margin-top: 25px;">
        <strong>PASAL 6</strong><br>
        <strong>ETIKA PENGGUNAAN DAN KETENTUAN LAIN</strong>
    </div>
    <ol>
        <li>PIHAK KEDUA dilarang keras menggunakan koneksi internet dari PIHAK PERTAMA untuk aktivitas yang bertentangan dengan hukum di Indonesia, seperti perjudian, pornografi, penyebaran malware, atau kejahatan siber lainnya.</li>
        <li>PIHAK PERTAMA dibebaskan dari segala tuntutan hukum yang diakibatkan oleh penyalahgunaan akses internet oleh PIHAK KEDUA.</li>
        <li><strong>Force Majeure:</strong> Segala gangguan yang diakibatkan oleh bencana alam, pemadaman listrik massal, atau kebijakan pemerintah, tidak dapat dituntut ganti rugi oleh salah satu pihak.</li>
    </ol>

    <div class="page-break"></div>

    <!-- HALAMAN 4 (PENGESAHAN TANDA TANGAN RAPI) -->
    <table class="header-table">
        <tr>
            <td style="width: 45%; vertical-align: middle;">
                @if($logo_base64)
                    <img src="{{ $logo_base64 }}" class="header-logo" alt="Logo Fibertrust">
                @else
                    <strong style="font-size: 18pt; color: #e11d48; font-weight: bold;">fibertrust</strong><br>
                    <span style="font-size: 8pt; color: #4b5563;">The Faster, The Better</span>
                @endif
            </td>
            <td class="company-info">
                <strong style="font-size: 11pt;">PT Bina Informatika Solusi</strong><br>
                Jl. Prakarsa Muda No. 258, Bedeng Batu, Kec.<br>
                Kesambi, Kota Cirebon, Jawa Barat 45131<br>
                Telp : 6281111111920 / fibertrust.id
            </td>
        </tr>
    </table>

    <div style="text-align: center; margin-top: 20px; margin-bottom: 25px;">
        <h3>LEMBAR PENGESAHAN KONTRAK</h3>
        <p style="margin-top: 5px;">No. Kontrak: {{ $kontrak->nomor_kontrak }}</p>
    </div>

    <p style="text-align: justify;">Demikian Surat Perjanjian Kontrak ini dibuat dan ditandatangani oleh kedua belah pihak secara sadar dan tanpa paksaan pada tanggal <strong>{{ \Carbon\Carbon::parse($kontrak->tanggal)->format('d F Y') }}</strong>.</p>

    <!-- LEMBAR PENGESAHAN TERSTRUKTUR DAN RAPI -->
    <table class="signature-table">
        <tr>
            <td style="width: 50%; font-weight: bold; font-size: 11pt; padding-bottom: 8px;">PIHAK PERTAMA</td>
            <td style="width: 50%; font-weight: bold; font-size: 11pt; padding-bottom: 8px;">PIHAK KEDUA</td>
        </tr>
        <tr>
            <td style="height: 85px; vertical-align: middle; text-align: center;">
                @if($ttd_pegawai_base64)
                    <img src="{{ $ttd_pegawai_base64 }}" class="signature-img" alt="TTD Pegawai">
                @endif
            </td>
            <td style="height: 85px; vertical-align: middle; text-align: center;">
                @if($ttd_pelanggan_base64)
                    <img src="{{ $ttd_pelanggan_base64 }}" class="signature-img" alt="TTD Pelanggan">
                @endif
            </td>
        </tr>
        <tr>
            <td style="vertical-align: top; text-align: center; padding-top: 6px;">
                <span style="font-weight: bold; font-size: 11pt;">( {{ $pegawai ? $pegawai->nama : 'PT Bina Informatika Solusi' }} )</span><br>
                <span style="font-size: 9.5pt; color: #374151;">{{ ($pegawai && $pegawai->jabatan) ? $pegawai->jabatan->name : 'Account Executive' }}</span>
            </td>
            <td style="vertical-align: top; text-align: center; padding-top: 6px;">
                <span style="font-weight: bold; font-size: 11pt;">( {{ $nama_pic }} )</span><br>
                <span style="font-size: 9.5pt; color: #374151;">{{ $jabatan_pic }}</span>
            </td>
        </tr>
    </table>

</body>
</html>
