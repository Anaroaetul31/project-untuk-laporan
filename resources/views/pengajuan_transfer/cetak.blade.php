<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pengajuan Transfer - {{ $pengajuan->kode_pengajuan }}</title>
    <style>
        @page {
            size: A4;
            margin: 1.5cm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11pt;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 16pt;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .company-sub {
            font-size: 9pt;
            color: #64748b;
        }
        .doc-title {
            text-align: center;
            margin: 25px 0 20px;
        }
        .doc-title h1 {
            font-size: 14pt;
            font-weight: 800;
            margin: 0;
            text-transform: uppercase;
            text-decoration: underline;
            color: #0f172a;
        }
        .doc-title .doc-number {
            font-size: 10pt;
            font-weight: 600;
            color: #475569;
            margin-top: 4px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 10pt;
        }
        .info-table td {
            padding: 4px 6px;
            vertical-align: top;
        }
        .info-label {
            width: 18%;
            font-weight: bold;
            color: #475569;
        }
        .info-colon {
            width: 2%;
        }
        .info-val {
            width: 30%;
            color: #0f172a;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 10pt;
        }
        .items-table th, .items-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
        }
        .items-table th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-weight: 700;
            text-align: left;
            text-transform: uppercase;
            font-size: 9pt;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: monospace; }
        .notes-box {
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 9.5pt;
            margin-bottom: 30px;
            background-color: #f8fafc;
        }
        .signatures {
            width: 100%;
            margin-top: 40px;
            page-break-inside: avoid;
        }
        .signatures td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            font-size: 9.5pt;
        }
        .sig-space {
            height: 70px;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }
        .sig-role {
            font-size: 8.5pt;
            color: #64748b;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="background: #0f172a; color: white; padding: 10px 20px; margin-bottom: 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
        <span style="font-size: 10pt; font-weight: 600;">Format Pratinjau Cetak Surat Pengajuan</span>
        <button onclick="window.print()" style="background: #059669; color: white; border: none; padding: 6px 16px; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Cetak Dokumen (Print)
        </button>
    </div>

    <!-- Header Dokumen -->
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="company-name">STOKNESIA ENTERPRISE</div>
                    <div class="company-sub">Sistem Manajemen Logistik & Distribusi Pergudangan Terpadu</div>
                </td>
                <td style="text-align: right; font-size: 9pt; color: #64748b;">
                    Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Judul Dokumen -->
    <div class="doc-title">
        <h1>SURAT PENGAJUAN TRANSFER BARANG ANTAR-GUDANG</h1>
        <div class="doc-number">Nomor: {{ $pengajuan->kode_pengajuan }}</div>
    </div>

    <!-- Informasi Pengajuan -->
    <table class="info-table">
        <tr>
            <td class="info-label">Tanggal Pengajuan</td>
            <td class="info-colon">:</td>
            <td class="info-val">{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d F Y') }}</td>

            <td class="info-label">Gudang Pemohon</td>
            <td class="info-colon">:</td>
            <td class="info-val"><strong>{{ $pengajuan->gudangPemohon->nama_gudang ?? '-' }}</strong> ({{ $pengajuan->gudangPemohon->kode_gudang ?? '-' }})</td>
        </tr>
        <tr>
            <td class="info-label">Status Dokumen</td>
            <td class="info-colon">:</td>
            <td class="info-val"><strong>{{ $pengajuan->status }}</strong></td>

            <td class="info-label">Gudang Penyedia</td>
            <td class="info-colon">:</td>
            <td class="info-val"><strong>{{ $pengajuan->gudangPenyedia->nama_gudang ?? 'Belum Ditentukan' }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">Diajukan Oleh</td>
            <td class="info-colon">:</td>
            <td class="info-val">{{ $pengajuan->userPemohon->name ?? 'Staff Gudang' }}</td>

            <td class="info-label">Mutasi Terkait</td>
            <td class="info-colon">:</td>
            <td class="info-val font-mono">{{ $pengajuan->transaksiGudang->kode_transaksi ?? '-' }}</td>
        </tr>
    </table>

    <!-- Tabel Rincian Barang -->
    <table class="items-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">NO</th>
                <th style="width: 20%;">KODE BARANG</th>
                <th style="width: 40%;">NAMA BARANG</th>
                <th class="text-center" style="width: 15%;">QTY DIMINTA</th>
                <th class="text-center" style="width: 20%;">CATATAN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengajuan->details as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-mono">{{ $item->barang->kode_barang ?? '-' }}</td>
                    <td><strong>{{ $item->barang->nama_barang ?? '-' }}</strong></td>
                    <td class="text-center"><strong>{{ $item->qty_diminta }}</strong> {{ $item->barang->satuan ?? 'PCS' }}</td>
                    <td>{{ $item->catatan ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Catatan & Keperluan -->
    <div class="notes-box">
        <strong>Keperluan / Catatan Pengajuan:</strong><br>
        {{ $pengajuan->keterangan ?: 'Permintaan penambahan stok barang untuk operasional dan kebutuhan pelanggan.' }}
    </div>

    <!-- Tanda Tangan -->
    <table class="signatures">
        <tr>
            <td>
                <div>Yang Mengajukan,</div>
                <div class="sig-role">Staff / Kepala Gudang Pemohon</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ $pengajuan->userPemohon->name ?? 'Staff Pemohon' }}</div>
                <div class="sig-role">{{ $pengajuan->gudangPemohon->nama_gudang ?? 'Gudang Pemohon' }}</div>
            </td>
            <td>
                <div>Yang Memeriksa Stok,</div>
                <div class="sig-role">Kepala Gudang Penyedia / Utama</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ $pengajuan->userApprover->name ?? '( ................................ )' }}</div>
                <div class="sig-role">{{ $pengajuan->gudangPenyedia->nama_gudang ?? 'Gudang Penyedia' }}</div>
            </td>
            <td>
                <div>Menyetujui,</div>
                <div class="sig-role">Manager Operasional / Logistik</div>
                <div class="sig-space"></div>
                <div class="sig-name">( ................................ )</div>
                <div class="sig-role">Head of Supply Chain</div>
            </td>
        </tr>
    </table>

</body>
</html>

