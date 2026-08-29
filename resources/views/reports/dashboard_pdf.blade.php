<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Eksekutif Inventoris & Logistik Gudang - Stoknesia</title>
    <style>
        @page {
            margin: 25px 30px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h1 {
            color: #0f172a;
            font-size: 16px;
            margin: 0 0 4px 0;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            color: #64748b;
            font-size: 10px;
            margin: 0;
        }
        .section-title {
            background-color: #f1f5f9;
            color: #0f172a;
            font-size: 11px;
            font-weight: bold;
            padding: 6px 10px;
            margin-top: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #059669;
            border-radius: 2px;
        }
        .kpi-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .kpi-card {
            width: 25%;
            padding: 8px 10px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .kpi-title {
            font-size: 9px;
            color: #475569;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .kpi-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.data-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            padding: 7px 8px;
            text-align: left;
            border: 1px solid #0f172a;
        }
        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            font-size: 10px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Document Header -->
    <div class="header">
        <h1>LAPORAN EKSEKUTIF INVENTORIS & LOGISTIK GUDANG</h1>
        <p>STOKNESIA • Tanggal Ekspor: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y - H:i') }} WIB</p>
    </div>

    <!-- Section 1: KPI Metrik Ringkasan Utama -->
    <div class="section-title">1. METRIK RINGKASAN UTAMA</div>
    <table class="kpi-grid">
        <tr>
            <td class="kpi-card">
                <div class="kpi-title">Nilai Total Stok</div>
                <div class="kpi-value">{{ $formattedValue ?? 'Rp 0' }}</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-title">Stok Di Bawah Minimum</div>
                <div class="kpi-value">{{ $lowStockCount ?? 0 }} Jenis Item</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-title">PO Menunggu</div>
                <div class="kpi-value">{{ $poMenunggu ?? 0 }} PO</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-title">Total Jenis Barang</div>
                <div class="kpi-value">{{ $totalBarang ?? 0 }} Item</div>
            </td>
        </tr>
    </table>

    <!-- Section 2: Daftar Stok Minimum -->
    <div class="section-title">2. DAFTAR BARANG DI BAWAH STOK MINIMUM (≤ 5 UNIT)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 20%;">Kode SKU</th>
                <th style="width: 45%;">Nama Barang</th>
                <th style="width: 15%;" class="text-right">Sisa Stok</th>
                <th style="width: 15%;" class="text-center">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lowStockItems as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->kode_barang }}</strong></td>
                    <td>{{ $item->nama_barang }}</td>
                    <td class="text-right" style="color: #dc2626; font-weight: bold;">{{ $item->stok }}</td>
                    <td class="text-center">{{ $item->satuan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #64748b; padding: 12px;">Semua stok barang aman (di atas batas minimum).</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Section 3: Riwayat Transaksi Gudang Terbaru -->
    <div class="section-title">3. RIWAYAT TRANSAKSI GUDANG TERBARU</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 20%;">Waktu & Tanggal</th>
                <th style="width: 40%;">Nama Barang</th>
                <th style="width: 15%;" class="text-center">Jenis Trx</th>
                <th style="width: 20%;" class="text-right">Jumlah Qty</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksiGudangTerbaru as $index => $trx)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    @php
                        $namaBarangStr = $trx->detailItems->map(fn($item) => $item->barang->nama_barang ?? 'Item')->implode(', ') ?: ($trx->keterangan ?: 'Multi Item');
                        $totalQty = $trx->detailItems->sum('jumlah') ?: ($trx->jumlah ?? 0);
                    @endphp
                    <td>{{ $trx->tanggal_transaksi ? \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d/m/Y H:i') : '-' }}</td>
                    <td>{{ $namaBarangStr }}</td>
                    <td class="text-center">
                        @if(strtoupper($trx->jenis_transaksi) == 'MASUK')
                            <span class="badge badge-success">MASUK (+)</span>
                        @else
                            <span class="badge badge-danger">KELUAR (-)</span>
                        @endif
                    </td>
                    <td class="text-right"><strong>{{ $totalQty }}</strong> unit</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #64748b; padding: 12px;">Belum ada riwayat transaksi gudang terbaru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Section 4: Aktivitas Purchase Order (PO) Terbaru -->
    <div class="section-title">4. AKTIVITAS PURCHASE ORDER (PO) TERBARU</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 20%;">Kode PO</th>
                <th style="width: 35%;">Nama Pemasok</th>
                <th style="width: 20%;" class="text-right">Total Nominal</th>
                <th style="width: 20%;" class="text-center">Status PO</th>
            </tr>
        </thead>
        <tbody>
            @forelse($poTerbaru as $index => $po)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $po->kode_po }}</strong></td>
                    <td>{{ $po->pemasok->nama_pemasok ?? '-' }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($po->total_harga, 0, ',', '.') }}</strong></td>
                    <td class="text-center">
                        <span class="badge badge-warning">{{ str_replace('_', ' ', strtoupper($po->status)) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #64748b; padding: 12px;">Belum ada aktivitas PO terbaru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan secara otomatis oleh Sistem Manajemen PENGADAAN & LOGISTIK STOKNESIA pada {{ date('d/m/Y H:i:s') }}.
    </div>

</body>
</html>
