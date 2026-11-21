<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kwitansi Pembayaran - {{ $invoice->nomor_invoice }}</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }
        
        /* Frame Kwitansi Executive Double Border */
        .receipt-outer {
            border: 2px solid #0f172a;
            border-radius: 8px;
            padding: 3px;
            background: #ffffff;
        }
        .receipt-inner {
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 16px 18px;
            background: #ffffff;
        }

        /* Top Header */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .logo {
            max-height: 40px;
        }
        .title-box {
            text-align: right;
        }
        .title-box h1 {
            font-size: 18px;
            color: #0f172a;
            margin: 0 0 2px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 900;
        }
        .title-box p {
            margin: 1px 0;
            font-size: 10px;
            color: #475569;
        }
        .inv-no {
            color: #0284c7;
            font-weight: 800;
        }

        /* Content Table */
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .content-table td {
            padding: 6px 4px;
            vertical-align: top;
            font-size: 11px;
            border-bottom: 1px solid #f1f5f9;
        }
        .content-table tr:last-child td {
            border-bottom: none;
        }
        .lbl {
            width: 135px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.5px;
            padding-top: 6px;
        }
        .val {
            color: #0f172a;
        }

        /* Client Info */
        .client-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.3px;
        }
        .client-sub {
            font-size: 9.5px;
            color: #64748b;
            margin-top: 1px;
        }

        /* Amount Box */
        .amount-card {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-left: 4px solid #0284c7;
            border-radius: 6px;
            padding: 6px 12px;
        }
        .amount-num {
            font-size: 16px;
            font-weight: 900;
            color: #0369a1;
            line-height: 1.2;
        }
        .amount-spell {
            font-size: 10px;
            font-style: italic;
            color: #334155;
            margin-top: 2px;
            font-weight: 600;
        }

        /* Items List */
        .items-ul {
            margin: 3px 0 0 0;
            padding-left: 14px;
            color: #334155;
            font-size: 10px;
        }
        .items-ul li {
            margin-bottom: 2px;
        }

        /* Paid Badge */
        .badge-lunas {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Footer Table */
        .footer-table {
            width: 100%;
            margin-top: 10px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 8px;
        }
        .notes-box {
            font-size: 8.5px;
            color: #64748b;
            line-height: 1.35;
        }
    </style>
</head>
<body>

@php
function penyebut($nilai) {
    $nilai = abs($nilai);
    $huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
    $temp = "";
    if ($nilai < 12) {
        $temp = " ". $huruf[$nilai];
    } else if ($nilai < 20) {
        $temp = penyebut($nilai - 10). " Belas";
    } else if ($nilai < 100) {
        $temp = penyebut((int)($nilai/10)). " Puluh". penyebut($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " Seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = penyebut((int)($nilai/100)) . " Ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " Seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = penyebut((int)($nilai/1000)) . " Ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
        $temp = penyebut((int)($nilai/1000000)) . " Juta" . penyebut($nilai % 1000000);
    } else if ($nilai < 1000000000000) {
        $temp = penyebut((int)($nilai/1000000000)) . " Milyar" . penyebut(fmod($nilai,1000000000));
    }
    return $temp;
}
function terbilang($nilai) {
    if($nilai < 0) {
        $hasil = "Minus ". trim(penyebut($nilai));
    } else {
        $hasil = trim(penyebut($nilai));
    }
    return $hasil ? $hasil . " Rupiah" : "Nol Rupiah";
}
$totalVal = $invoice->proformaInvoice ? $invoice->proformaInvoice->total : 0;
$terbilangTeks = terbilang($totalVal);
@endphp

<div class="receipt-outer">
    <div class="receipt-inner">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="width: 50%; vertical-align: middle;">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" class="logo">
                    @else
                        <h2 style="color: #0284c7; margin: 0; font-size: 20px; font-weight: 900; letter-spacing: 1px;">FIBERTRUST</h2>
                    @endif
                </td>
                <td class="title-box" style="width: 50%; vertical-align: middle;">
                    <h1>KWITANSI PEMBAYARAN</h1>
                    <p>No. Invoice: <span class="inv-no">{{ $invoice->nomor_invoice }}</span></p>
                    <p>Tanggal Bayar: <strong>{{ $invoice->tgl_bayar ? \Carbon\Carbon::parse($invoice->tgl_bayar)->format('d F Y') : date('d F Y') }}</strong></p>
                </td>
            </tr>
        </table>

        <!-- Body Data -->
        <table class="content-table">
            <tr>
                <td class="lbl">Telah Diterima Dari</td>
                <td class="val">
                    <div class="client-title">
                        {{ ($invoice->proformaInvoice && $invoice->proformaInvoice->pelangganCorporate) ? $invoice->proformaInvoice->pelangganCorporate->nama_corporate : '-' }}
                    </div>
                    <div class="client-sub">Kode Pelanggan: {{ $invoice->proformaInvoice ? $invoice->proformaInvoice->kode_corporate : '-' }}</div>
                </td>
            </tr>
            <tr>
                <td class="lbl">Uang Sejumlah</td>
                <td class="val">
                    <div class="amount-card">
                        <div class="amount-num">Rp {{ number_format($totalVal, 0, ',', '.') }}</div>
                        <div class="amount-spell">Terbilang: {{ $terbilangTeks }}</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="lbl">Untuk Pembayaran</td>
                <td class="val">
                    Pembayaran Lunas untuk Invoice <strong>{{ $invoice->nomor_invoice }}</strong>
                    @if($invoice->proformaInvoice)
                        <span style="color: #64748b;">(Ref Proforma: {{ $invoice->proformaInvoice->nomor_proforma }})</span>
                    @endif
                    <ul class="items-ul">
                        @foreach($invoice->details as $item)
                            <li>{{ $item->deskripsi_item }} &mdash; <strong>Rp {{ number_format($item->total, 0, ',', '.') }}</strong></li>
                        @endforeach
                    </ul>
                </td>
            </tr>
            <tr>
                <td class="lbl">Metode Bayar</td>
                <td class="val">
                    <strong style="color: #0f172a;">{{ $invoice->metode_pembayaran ?: 'Transfer Bank' }}</strong>
                </td>
            </tr>
            <tr>
                <td class="lbl">Status Tagihan</td>
                <td class="val">
                    <span class="badge-lunas">LUNAS / PAID</span>
                </td>
            </tr>
        </table>

        <!-- Footer Signatures -->
        <table class="footer-table">
            <tr>
                <td style="width: 55%; vertical-align: bottom;">
                    <div class="notes-box">
                        <strong>Catatan:</strong><br>
                        - Kwitansi ini merupakan bukti pembayaran resmi yang sah.<br>
                        - Diterbitkan secara otomatis & tersimpan dalam sistem komputerisasi.
                    </div>
                </td>
                <td style="width: 45%; vertical-align: bottom; text-align: center;">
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
                        {{ ($pegawai && $pegawai->jabatan) ? $pegawai->jabatan->name : 'Kasir & Keuangan' }}
                    </div>
                </td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
