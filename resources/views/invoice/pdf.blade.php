<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $invoice->nomor_invoice }}</title>
    <style>
        @page {
            margin: 25px;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }
        
        .header-table {
            width: 100%;
            border-bottom: 2.5px solid #0284c7;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .logo {
            max-height: 46px;
        }
        .title-box {
            text-align: right;
        }
        .title-box h1 {
            font-size: 20px;
            color: #0284c7;
            margin: 0 0 3px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 900;
        }
        .title-box p {
            margin: 1.5px 0;
            font-size: 10.5px;
            color: #475569;
        }
        .title-box strong {
            color: #0f172a;
        }

        /* Info Cards */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .info-table td {
            vertical-align: top;
        }
        .card-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 12px;
            min-height: 95px;
        }
        .card-title {
            font-size: 9.5px;
            font-weight: 800;
            color: #0284c7;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 4px;
        }
        .client-name {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 3px;
        }
        .client-detail {
            font-size: 10.5px;
            color: #334155;
            line-height: 1.4;
        }

        /* Table Details */
        .detail-row {
            width: 100%;
            font-size: 10.5px;
            border-collapse: collapse;
        }
        .detail-row td {
            padding: 3px 0;
        }
        .detail-lbl {
            color: #475569;
        }
        .detail-val {
            text-align: right;
            font-weight: 700;
            color: #0f172a;
        }

        /* Status Badges */
        .badge-status {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 9px;
            text-transform: uppercase;
        }
        .badge-lunas { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
        .badge-pending { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }

        /* Items Table */
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .item-table th {
            background: #0284c7;
            color: #ffffff;
            padding: 8px 10px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #0284c7;
        }
        .item-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            font-size: 10.5px;
            color: #1e293b;
        }
        .item-table tr:nth-child(even) td {
            background: #f8fafc;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Summary Calculations */
        .summary-wrapper {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-table {
            width: 290px;
            float: right;
            border-collapse: collapse;
            font-size: 11px;
        }
        .summary-table td {
            padding: 4px 8px;
        }
        .summary-total {
            font-size: 13px;
            font-weight: 900;
            color: #0284c7;
            border-top: 2px solid #0284c7;
            background: #f0f9ff;
        }

        /* Bottom Notes */
        .notes-table {
            width: 100%;
            clear: both;
            margin-top: 15px;
            border-collapse: collapse;
        }
        .notes-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-left: 4px solid #0284c7;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 10px;
            color: #334155;
            line-height: 1.4;
            min-height: 65px;
        }
        .notes-title {
            font-weight: 800;
            color: #0284c7;
            text-transform: uppercase;
            font-size: 9.5px;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        /* Signature Footer */
        .footer-sig-table {
            width: 100%;
            margin-top: 20px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    @php
        $pelanggan = $invoice->proformaInvoice ? $invoice->proformaInvoice->pelangganCorporate : null;
        $proforma = $invoice->proformaInvoice;
    @endphp

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width: 50%; vertical-align: middle;">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" class="logo">
                @else
                    <h2 style="color: #0284c7; margin: 0; font-size: 22px; font-weight: 900; letter-spacing: 1px;">FIBERTRUST</h2>
                @endif
            </td>
            <td class="title-box" style="width: 50%; vertical-align: middle;">
                <h1>INVOICE RESMI</h1>
                <p>No. Invoice: <strong>{{ $invoice->nomor_invoice }}</strong></p>
                @if($invoice->nomor_pajak)
                    <p>NSFP / Faktur Pajak: <strong>{{ $invoice->nomor_pajak }}</strong></p>
                @endif
                <p>Tanggal: <strong>{{ $proforma ? \Carbon\Carbon::parse($proforma->tgl)->format('d/m/Y') : date('d/m/Y') }}</strong></p>
            </td>
        </tr>
    </table>

    <!-- Info Cards -->
    <table class="info-table">
        <tr>
            <td style="width: 52%; padding-right: 10px;">
                <div class="card-box">
                    <div class="card-title">TAGIHAN KEPADA:</div>
                    <div class="client-name">{{ $pelanggan ? $pelanggan->nama_corporate : '-' }}</div>
                    <div class="client-detail">
                        @if($proforma && $proforma->kode_corporate)
                            <div><strong>Kode Pelanggan:</strong> {{ $proforma->kode_corporate }}</div>
                        @endif
                        @if($pelanggan && $pelanggan->alamat_corporate)
                            <div>{{ $pelanggan->alamat_corporate }}</div>
                        @endif
                        @if($pelanggan && $pelanggan->main_pic_nama)
                            <div style="margin-top: 3px; color: #475569;"><strong>Attn:</strong> {{ $pelanggan->main_pic_nama }}</div>
                        @endif
                    </div>
                </div>
            </td>
            <td style="width: 48%; padding-left: 10px;">
                <div class="card-box">
                    <div class="card-title">KETENTUAN & STATUS TAGIHAN:</div>
                    <table class="detail-row">
                        <tr>
                            <td class="detail-lbl">No. Proforma Asal:</td>
                            <td class="detail-val">{{ $proforma ? $proforma->nomor_proforma : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="detail-lbl">Tgl. Jatuh Tempo:</td>
                            <td class="detail-val" style="color: #dc2626;">{{ ($proforma && $proforma->tempo) ? \Carbon\Carbon::parse($proforma->tempo)->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="detail-lbl">Status Pembayaran:</td>
                            <td class="detail-val">
                                @if($invoice->status_pembayaran === 'lunas')
                                    <span class="badge-status badge-lunas">LUNAS</span>
                                @else
                                    <span class="badge-status badge-pending">{{ strtoupper(str_replace('_', ' ', $invoice->status_pembayaran)) }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- Items Table -->
    <table class="item-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 32px;">No</th>
                <th style="text-align: left;">Deskripsi Layanan / Item Tagihan</th>
                <th class="text-right" style="width: 115px;">Harga (Rp)</th>
                <th class="text-right" style="width: 95px;">PPN (Rp)</th>
                <th class="text-right" style="width: 125px;">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->details as $index => $item)
            <tr>
                <td class="text-center" style="font-weight: 700; color: #64748b;">{{ $index + 1 }}</td>
                <td style="font-weight: 700;">{{ $item->deskripsi_item }}</td>
                <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="text-right" style="color: #64748b;">Rp {{ number_format($item->pajak, 0, ',', '.') }}</td>
                <td class="text-right" style="font-weight: 800; color: #0284c7;">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary Calculations -->
    <div class="summary-wrapper">
        <table class="summary-table">
            <tr>
                <td style="color: #475569;">Subtotal:</td>
                <td class="text-right" style="font-weight: 700;">Rp {{ number_format($proforma ? $proforma->subtotal : 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="color: #475569;">Total PPN:</td>
                <td class="text-right" style="font-weight: 700;">Rp {{ number_format($proforma ? $proforma->pajak : 0, 0, ',', '.') }}</td>
            </tr>
            @if($proforma && $proforma->potongan > 0)
            <tr>
                <td style="color: #dc2626;">Potongan / Diskon:</td>
                <td class="text-right" style="font-weight: 700; color: #dc2626;">- Rp {{ number_format($proforma->potongan, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="summary-total">
                <td style="padding-top: 6px; padding-bottom: 6px;">TOTAL TAGIHAN:</td>
                <td class="text-right" style="padding-top: 6px; padding-bottom: 6px;">Rp {{ number_format($proforma ? $proforma->total : 0, 0, ',', '.') }}</td>
            </tr>
        </table>
        <div style="clear: both;"></div>
    </div>

    <!-- Notes & Instructions -->
    <table class="notes-table">
        <tr>
            <td style="width: 50%; padding-right: 8px;">
                <div class="notes-box">
                    <div class="notes-title">INSTRUKSI PEMBAYARAN:</div>
                    {!! nl2br(e(trim($proforma ? $proforma->kolom_pembayaran : ''))) ?: '-' !!}
                </div>
            </td>
            <td style="width: 50%; padding-left: 8px;">
                <div class="notes-box">
                    <div class="notes-title">CATATAN TAGIHAN:</div>
                    {!! nl2br(e(trim($proforma ? $proforma->kolom_tagihan : ''))) ?: '-' !!}
                </div>
            </td>
        </tr>
    </table>

    <!-- Signature Block -->
    <table class="footer-sig-table">
        <tr>
            <td style="width: 55%; vertical-align: bottom; font-size: 8.5px; color: #64748b;">
                Dokumen Invoice ini diterbitkan secara resmi &amp; tersimpan dalam sistem komputerisasi.
            </td>
            <td style="width: 45%; text-align: center; vertical-align: bottom;">
                <div style="font-size: 9px; font-weight: 700; color: #475569; margin-bottom: 2px;">Hormat Kami,</div>
                <div style="height: 42px; text-align: center;">
                    @if(!empty($ttdPegawaiBase64))
                        <img src="{{ $ttdPegawaiBase64 }}" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                    @endif
                </div>
                <div style="font-size: 10.5px; font-weight: 800; color: #0f172a; border-bottom: 1px solid #0f172a; padding-bottom: 1px; display: inline-block; min-width: 120px;">
                    {{ ($pegawai && $pegawai->nama) ? $pegawai->nama : 'PT FIBERTRUST ACCESS DIGITAL' }}
                </div>
                <div style="font-size: 8.5px; color: #64748b; margin-top: 1px; text-transform: uppercase; font-weight: 600;">
                    {{ ($pegawai && $pegawai->jabatan) ? $pegawai->jabatan->name : 'Finance & Billing Department' }}
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
