<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\FakturPemasok;
use App\Models\Pemasok;
use App\Models\PurchaseOrder;
use App\Models\TransaksiGudang;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DashboardController extends Controller
{
    public function index()
    {
        $wilayahId = auth()->user()->hasRole('Super Admin') ? null : auth()->user()->wilayah_pelayanan_id;

        $totalPemasok = Pemasok::count();
        $totalBarang = Barang::count();

        // Scope PO
        $poQuery = PurchaseOrder::query();
        if ($wilayahId) {
            $poQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $totalPO = (clone $poQuery)->count();
        $poMenunggu = (clone $poQuery)->where('status', 'menunggu_proses')->count();
        $totalPengeluaran = (clone $poQuery)->where('status', '!=', 'dibatalkan')->sum('total_harga');
        $poTerbaru = (clone $poQuery)->with('pemasok')->latest()->take(5)->get();

        // Scope Faktur
        $fakturQuery = FakturPemasok::query();
        if ($wilayahId) {
            $fakturQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $fakturMenungguBayar = (clone $fakturQuery)->where('status_pembayaran', 'menunggu')->count();
        $fakturLunas = (clone $fakturQuery)->where('status_pembayaran', 'lunas')->count();

        // Scope GudangBarang
        $gbQuery = \App\Models\GudangBarang::query();
        if ($wilayahId) {
            $gbQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
        $totalStokGudang = (clone $gbQuery)->sum('stok');
        $lowStockCount = (clone $gbQuery)->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->count();
        $totalValue = (clone $gbQuery)->with('barang')->get()->sum(function($gb) { 
            return $gb->stok * ($gb->harga_beli ?: ($gb->barang->harga_beli ?? 0)); 
        });

        // Scope Aset
        $asetQuery = \App\Models\Aset::query();
        if ($wilayahId) {
            $asetQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $asetTerpasangList = (clone $asetQuery)->with('barang')->whereIn('status', ['terpasang', 'dipasang'])->get();
        $nilaiAsetTerpasang = $asetTerpasangList->sum(function($a) { return $a->barang ? (float) $a->barang->harga_beli : 0; });
        $countAsetTerpasang = $asetTerpasangList->count();

        // Scope TransaksiGudang
        $tgQuery = TransaksiGudang::query();
        if ($wilayahId) {
            $tgQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
        $transaksiGudangTerbaru = (clone $tgQuery)->with(['gudang', 'detailItems.barang'])->latest('tanggal_transaksi')->take(5)->get();

        // Data Chart Tren Real Berdasarkan Filter Periode
        $periode = request('periode', '6');
        if ($periode === '3') {
            $monthsCount = 3;
        } elseif ($periode === '12') {
            $monthsCount = 12;
        } elseif ($periode === 'all') {
            $monthsCount = 24;
        } else {
            $monthsCount = 6;
        }

        $chartLabels = [];
        $chartData = [];
        for ($i = ($monthsCount - 1); $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $chartLabels[] = $date->format('M Y');
            $sumQuery = PurchaseOrder::whereYear('tanggal_po', $date->year)
                ->whereMonth('tanggal_po', $date->month)
                ->where('status', '!=', 'dibatalkan');
            if ($wilayahId) {
                $sumQuery->where('wilayah_pelayanan_id', $wilayahId);
            }
            $sum = $sumQuery->sum('total_harga');
            $chartData[] = (float) $sum;
        }

        return view('dashboard', compact(
            'totalPemasok',
            'totalBarang',
            'totalPO',
            'poMenunggu',
            'totalStokGudang',
            'lowStockCount',
            'fakturMenungguBayar',
            'fakturLunas',
            'totalValue',
            'totalPengeluaran',
            'nilaiAsetTerpasang',
            'countAsetTerpasang',
            'poTerbaru',
            'transaksiGudangTerbaru',
            'chartLabels',
            'chartData'
        ));
    }

    public function exportCsv()
    {
        $filename = "Laporan_Eksekutif_Stoknesia_" . date('Ymd_His') . ".xlsx";
        $wilayahId = auth()->user()->hasRole('Super Admin') ? null : auth()->user()->wilayah_pelayanan_id;

        $totalBarang = Barang::count();
        $totalPemasok = Pemasok::count();
        
        $poQuery = PurchaseOrder::query();
        if ($wilayahId) {
            $poQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $totalPO = (clone $poQuery)->count();
        $poMenunggu = (clone $poQuery)->where('status', 'menunggu_proses')->count();
        
        $gbQuery = \App\Models\GudangBarang::query();
        if ($wilayahId) {
            $gbQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
        $totalValue = (clone $gbQuery)->with('barang')->get()->sum(function($gb) { 
            return $gb->stok * ($gb->harga_beli ?: ($gb->barang->harga_beli ?? 0)); 
        });
        $formattedValue = 'Rp ' . number_format($totalValue > 0 ? $totalValue : 0, 0, ',', '.');
        
        $asetQuery = \App\Models\Aset::query();
        if ($wilayahId) {
            $asetQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $asetTerpasangList = (clone $asetQuery)->with('barang')->whereIn('status', ['terpasang', 'dipasang'])->get();
        $nilaiAsetTerpasang = $asetTerpasangList->sum(function($a) { return $a->barang ? (float) $a->barang->harga_beli : 0; });
        $countAsetTerpasang = $asetTerpasangList->count();
        $formattedNilaiAsetTerpasang = 'Rp ' . number_format($nilaiAsetTerpasang, 0, ',', '.') . ' (' . $countAsetTerpasang . ' Unit)';

        $lowStockItems = (clone $gbQuery)->with('barang')->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->get();
        $lowStockCount = $lowStockItems->count();

        $poTerbaru = (clone $poQuery)->with('pemasok')->latest()->take(10)->get();
        
        $tgQuery = TransaksiGudang::query();
        if ($wilayahId) {
            $tgQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
        $transaksiGudangTerbaru = (clone $tgQuery)->with(['gudang', 'detailItems.barang'])->latest('tanggal_transaksi')->take(10)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Eksekutif');
        $sheet->setShowGridLines(true);

        // Styling Definitions
        $styleTitle = [
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '0F172A']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];

        $styleSubtitle = [
            'font' => ['size' => 9.5, 'color' => ['rgb' => '64748B']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];

        $styleSectionHeader = [
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '0F172A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ];

        $styleTableHeader = [
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '0F172A']]],
        ];

        $styleKpiLabel = [
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => '475569']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ];

        $styleKpiVal = [
            'font' => ['bold' => true, 'size' => 10.5, 'color' => ['rgb' => '0F172A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFFFF']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ];

        $styleDataRowEven = [
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFFFF']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];

        $styleDataRowOdd = [
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];

        $styleTotalRow = [
            'font' => ['bold' => true, 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '1E293B']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];

        // 1. Report Title & Subtitle
        $sheet->setCellValue('A1', 'LAPORAN EKSEKUTIF INVENTORIS & LOGISTIK GUDANG');
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1:H1')->applyFromArray($styleTitle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->setCellValue('A2', 'STOKNESIA • Tanggal Ekspor: ' . date('d F Y - H:i') . ' WIB');
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2:H2')->applyFromArray($styleSubtitle);
        $sheet->getRowDimension(2)->setRowHeight(20);

        // 2. Section 1: KPI Summary
        $sheet->setCellValue('A4', '1. METRIK RINGKASAN UTAMA');
        $sheet->mergeCells('A4:H4');
        $sheet->getStyle('A4:H4')->applyFromArray($styleSectionHeader);
        $sheet->getRowDimension(4)->setRowHeight(26);

        $kpis = [
            ['Nilai Total Stok Gudang', $formattedValue],
            ['Nilai Aset Terpasang (Lapangan)', $formattedNilaiAsetTerpasang],
            ['Peringatan Stok Menipis (<= 5 Unit)', $lowStockCount . ' Barang'],
            ['PO Menunggu Proses', $poMenunggu . ' PO'],
            ['Total Jenis Barang', $totalBarang . ' Item'],
        ];

        $row = 5;
        foreach ($kpis as $kpi) {
            $sheet->setCellValue("A{$row}", $kpi[0]);
            $sheet->mergeCells("A{$row}:C{$row}");
            $sheet->getStyle("A{$row}:C{$row}")->applyFromArray($styleKpiLabel);

            $sheet->setCellValue("D{$row}", $kpi[1]);
            $sheet->mergeCells("D{$row}:H{$row}");
            $sheet->getStyle("D{$row}:H{$row}")->applyFromArray($styleKpiVal);
            $sheet->getRowDimension($row)->setRowHeight(24);
            $row++;
        }

        // 3. Section 2: Critical Stock Items
        $row += 1;
        $sheet->setCellValue("A{$row}", '2. DAFTAR BARANG STOK MENIPIS (CRITICAL REORDER <= 5)');
        $sheet->mergeCells("A{$row}:H{$row}");
        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleSectionHeader);
        $sheet->getRowDimension($row)->setRowHeight(26);
        $row++;

        $headers1 = ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Stok', 'Satuan', 'Harga Beli', 'Total Nilai Stok'];
        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        foreach ($headers1 as $i => $h) {
            $sheet->setCellValue($cols[$i] . $row, $h);
        }
        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleTableHeader);
        $sheet->getRowDimension($row)->setRowHeight(26);
        $row++;

        $totalSubtotalStokMenipis = 0;
        if ($lowStockItems->count() > 0) {
            foreach ($lowStockItems as $idx => $b) {
                $subtotal = $b->harga_beli * $b->stok;
                $totalSubtotalStokMenipis += $subtotal;
                $style = ($idx % 2 == 0) ? $styleDataRowEven : $styleDataRowOdd;

                $sheet->setCellValue("A{$row}", $idx + 1);
                $sheet->setCellValue("B{$row}", $b->kode_barang);
                $sheet->setCellValue("C{$row}", $b->nama_barang);
                $sheet->setCellValue("D{$row}", $b->kategori);
                $sheet->setCellValue("E{$row}", $b->stok);
                $sheet->setCellValue("F{$row}", $b->satuan);
                $sheet->setCellValue("G{$row}", 'Rp ' . number_format($b->harga_beli, 0, ',', '.'));
                $sheet->setCellValue("H{$row}", 'Rp ' . number_format($subtotal, 0, ',', '.'));

                $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($style);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("H{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getRowDimension($row)->setRowHeight(22);
                $row++;
            }
        } else {
            $sheet->setCellValue("A{$row}", 'Semua stok barang dalam kondisi aman (> 5 unit).');
            $sheet->mergeCells("A{$row}:H{$row}");
            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleDataRowEven);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($row)->setRowHeight(24);
            $row++;
        }

        // Total Row
        $sheet->setCellValue("A{$row}", 'TOTAL NILAI BARANG STOK MENIPIS');
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->setCellValue("E{$row}", $lowStockItems->sum('stok'));
        $sheet->setCellValue("H{$row}", 'Rp ' . number_format($totalSubtotalStokMenipis, 0, ',', '.'));
        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleTotalRow);
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("H{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension($row)->setRowHeight(24);
        $row++;

        // 4. Section 3: Recent POs
        $row += 1;
        $sheet->setCellValue("A{$row}", '3. DAFTAR PURCHASE ORDER TERBARU');
        $sheet->mergeCells("A{$row}:H{$row}");
        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleSectionHeader);
        $sheet->getRowDimension($row)->setRowHeight(26);
        $row++;

        $sheet->setCellValue("A{$row}", 'No');
        $sheet->setCellValue("B{$row}", 'No. PO');
        $sheet->setCellValue("C{$row}", 'Supplier / Toko');
        $sheet->mergeCells("C{$row}:D{$row}");
        $sheet->setCellValue("E{$row}", 'Tanggal PO');
        $sheet->setCellValue("F{$row}", 'Status');
        $sheet->setCellValue("G{$row}", 'Total Nominal');
        $sheet->mergeCells("G{$row}:H{$row}");
        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleTableHeader);
        $sheet->getRowDimension($row)->setRowHeight(26);
        $row++;

        if ($poTerbaru->count() > 0) {
            foreach ($poTerbaru as $idx => $po) {
                $style = ($idx % 2 == 0) ? $styleDataRowEven : $styleDataRowOdd;
                $statusText = match($po->status) {
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                    default => 'Menunggu Proses',
                };
                $tgl = $po->tanggal_po ? $po->tanggal_po->format('d/m/Y') : '-';

                $sheet->setCellValue("A{$row}", $idx + 1);
                $sheet->setCellValue("B{$row}", $po->kode_po);
                $sheet->setCellValue("C{$row}", $po->pemasok->nama_pemasok ?? '-');
                $sheet->mergeCells("C{$row}:D{$row}");
                $sheet->setCellValue("E{$row}", $tgl);
                $sheet->setCellValue("F{$row}", $statusText);
                $sheet->setCellValue("G{$row}", 'Rp ' . number_format($po->total_harga ?? 0, 0, ',', '.'));
                $sheet->mergeCells("G{$row}:H{$row}");

                $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($style);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getRowDimension($row)->setRowHeight(22);
                $row++;
            }
        } else {
            $sheet->setCellValue("A{$row}", 'Belum ada data Purchase Order.');
            $sheet->mergeCells("A{$row}:H{$row}");
            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleDataRowEven);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($row)->setRowHeight(24);
            $row++;
        }

        // 5. Section 4: Inventory Movements
        $row += 1;
        $sheet->setCellValue("A{$row}", '4. RIWAYAT TRANSAKSI GUDANG TERBARU');
        $sheet->mergeCells("A{$row}:H{$row}");
        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleSectionHeader);
        $sheet->getRowDimension($row)->setRowHeight(26);
        $row++;

        $sheet->setCellValue("A{$row}", 'No');
        $sheet->setCellValue("B{$row}", 'Kode Transaksi');
        $sheet->setCellValue("C{$row}", 'Nama Barang');
        $sheet->mergeCells("C{$row}:D{$row}");
        $sheet->setCellValue("E{$row}", 'Jenis');
        $sheet->setCellValue("F{$row}", 'Jumlah');
        $sheet->setCellValue("G{$row}", 'Tanggal');
        $sheet->setCellValue("H{$row}", 'Keterangan');
        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleTableHeader);
        $sheet->getRowDimension($row)->setRowHeight(26);
        $row++;

        if ($transaksiGudangTerbaru->count() > 0) {
            foreach ($transaksiGudangTerbaru as $idx => $tg) {
                $style = ($idx % 2 == 0) ? $styleDataRowEven : $styleDataRowOdd;
                $isMasuk = strtolower($tg->jenis_transaksi) === 'masuk';
                $jenisText = $isMasuk ? 'Masuk (+)' : 'Keluar (-)';
                $tgl = $tg->tanggal_transaksi ? $tg->tanggal_transaksi->format('d/m/Y H:i') : '-';
                $namaBarangStr = $tg->detailItems->map(fn($item) => $item->barang->nama_barang ?? 'Item')->implode(', ') ?: ($tg->keterangan ?: 'Multi Item');
                $totalQty = $tg->detailItems->sum('jumlah') ?: ($tg->jumlah ?? 0);

                $sheet->setCellValue("A{$row}", $idx + 1);
                $sheet->setCellValue("B{$row}", $tg->kode_transaksi);
                $sheet->setCellValue("C{$row}", $namaBarangStr);
                $sheet->mergeCells("C{$row}:D{$row}");
                $sheet->setCellValue("E{$row}", $jenisText);
                $sheet->setCellValue("F{$row}", $totalQty);
                $sheet->setCellValue("G{$row}", $tgl);
                $sheet->setCellValue("H{$row}", $tg->keterangan ?? '-');

                $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($style);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getRowDimension($row)->setRowHeight(22);
                $row++;
            }
        } else {
            $sheet->setCellValue("A{$row}", 'Belum ada data transaksi gudang.');
            $sheet->mergeCells("A{$row}:H{$row}");
            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleDataRowEven);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($row)->setRowHeight(24);
            $row++;
        }

        // Auto-fit column widths generous padding
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output file download
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function exportPdf()
    {
        $filename = "Laporan_Eksekutif_Stoknesia_" . date('Ymd_His') . ".pdf";
        $wilayahId = auth()->user()->hasRole('Super Admin') ? null : auth()->user()->wilayah_pelayanan_id;

        $totalBarang = Barang::count();
        $totalPemasok = Pemasok::count();
        
        $poQuery = PurchaseOrder::query();
        if ($wilayahId) {
            $poQuery->where('wilayah_pelayanan_id', $wilayahId);
        }
        $totalPO = (clone $poQuery)->count();
        $poMenunggu = (clone $poQuery)->where('status', 'menunggu_proses')->count();
        
        $gbQuery = \App\Models\GudangBarang::query();
        if ($wilayahId) {
            $gbQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
        $totalValue = (clone $gbQuery)->with('barang')->get()->sum(function($gb) { 
            return $gb->stok * ($gb->harga_beli ?: ($gb->barang->harga_beli ?? 0)); 
        });
        $formattedValue = 'Rp ' . number_format($totalValue > 0 ? $totalValue : 0, 0, ',', '.');
        
        $lowStockItems = (clone $gbQuery)->with('barang')->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->get();
        $lowStockCount = $lowStockItems->count();

        $poTerbaru = (clone $poQuery)->with('pemasok')->latest()->take(10)->get();
        
        $tgQuery = TransaksiGudang::query();
        if ($wilayahId) {
            $tgQuery->whereHas('gudang', function ($q) use ($wilayahId) {
                $q->where('wilayah_pelayanan_id', $wilayahId);
            });
        }
        $transaksiGudangTerbaru = (clone $tgQuery)->with(['gudang', 'detailItems.barang'])->latest('tanggal_transaksi')->take(10)->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.dashboard_pdf', compact(
            'totalBarang',
            'totalPemasok',
            'totalPO',
            'poMenunggu',
            'formattedValue',
            'lowStockItems',
            'lowStockCount',
            'poTerbaru',
            'transaksiGudangTerbaru'
        ))->setPaper('a4', 'portrait');

        try {
            $folderPath = storage_path('app/public/laporan_pdf');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }
            file_put_contents($folderPath . '/' . $filename, $pdf->output());
        } catch (\Exception $e) {
            // Tetap izinkan download jika storage bermasalah
        }

        return $pdf->download($filename);
    }
}
