<?php

namespace App\Http\Controllers;

use App\Models\PelangganCorporate;
use App\Models\WorkOrderSurvei;
use App\Models\WorkOrderInstalasi;
use App\Models\TerminasiPelanggan;
use App\Models\Tiket;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {


            // 1. Data Pelanggan Berdasarkan Status (status_pelanggan: prospek, aktif, nonaktif/hold, terminate)
            if (\Illuminate\Support\Facades\Schema::hasColumn('pelanggan_corporates', 'status_pelanggan')) {
                $pelangganAktifCount = PelangganCorporate::where('status_pelanggan', 'aktif')->count();
                $pelangganOnProgressCount = PelangganCorporate::where('status_pelanggan', 'prospek')->count();
                $pelangganTidakAktifCount = PelangganCorporate::whereIn('status_pelanggan', ['nonaktif', 'tidak_aktif', 'hold'])->count();
                $pelangganTerminatedCount = PelangganCorporate::where('status_pelanggan', 'terminate')->count();
            } else {
                $pelangganAktifCount = PelangganCorporate::whereNotNull('kode_pelanggan_corporate')->count();
                $pelangganOnProgressCount = PelangganCorporate::whereNull('kode_pelanggan_corporate')->count();
                $pelangganTidakAktifCount = 0;
                $pelangganTerminatedCount = TerminasiPelanggan::count();
            }

            // 2. Ringkasan Status Tiket (Dihitung 1 kali tanpa query ganda)
            $ringkasanTiket = [
                'total_tiket'      => Tiket::count(),
                'konfirmasi_noc'   => Tiket::whereNull('perlu_kunjungan')->where('status', 'menunggu_penunjukan_teknisi')->count(),
                'menunggu_noc'     => Tiket::where('perlu_kunjungan', 0)->where('status', '!=', 'selesai')->count(),
                'pilih_teknisi'    => Tiket::where('perlu_kunjungan', 1)->where('status', 'menunggu_penunjukan_teknisi')->count(),
                'menunggu_teknisi' => Tiket::where('perlu_kunjungan', 1)->where('status', 'menunggu_teknisi')->count(),
                'diproses'         => Tiket::where('status', 'diproses')->count(),
                'selesai'          => Tiket::where('status', 'selesai')->count(),
            ];

            $tiketAktifCount = $ringkasanTiket['konfirmasi_noc'] + $ringkasanTiket['menunggu_noc'] + $ringkasanTiket['pilih_teknisi'] + $ringkasanTiket['menunggu_teknisi'] + $ringkasanTiket['diproses'];
            $woSurveiBerjalanCount = WorkOrderSurvei::where('status', 'diproses')->count();
            $woInstalasiBerjalanCount = WorkOrderInstalasi::where('status', 'diproses')->count();

            // 3. Progress dari tiap Pelanggan (Calon & Aktif Terbaru)
            $progressPelanggan = PelangganCorporate::orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($pelanggan) {
                    $status = strtolower($pelanggan->status_pelanggan ?? '');
                    $progress = strtolower($pelanggan->status_progress ?? '');
                    
                    if ($status === 'aktif' || !empty($pelanggan->kode_pelanggan_corporate) || $progress === 'aktif') {
                        $stage = 'Pelanggan Aktif';
                        $percent = 100;
                    } elseif ($progress === 'pengadaan_barang' || $progress === 'instalasi') {
                        $stage = 'WO Instalasi';
                        $percent = 85;
                    } elseif ($progress === 'pembuatan_kontrak' || $progress === 'kontrak') {
                        $stage = 'Kontrak';
                        $percent = 70;
                    } elseif ($progress === 'penawaran_proposal' || $progress === 'proposal') {
                        $stage = 'Proposal Teknis';
                        $percent = 55;
                    } elseif ($progress === 'forecasting') {
                        $stage = 'Forecasting';
                        $percent = 40;
                    } elseif ($progress === 'survey') {
                        $stage = 'WO Survei';
                        $percent = 25;
                    } elseif (in_array($status, ['nonaktif', 'tidak_aktif', 'hold']) || $progress === 'ditunda') {
                        $stage = 'Hold / Ditunda';
                        $percent = 50;
                    } elseif ($status === 'terminate' || $progress === 'terminate') {
                        $stage = 'Terminasi';
                        $percent = 0;
                    } else {
                        $stage = 'Calon Pelanggan';
                        $percent = 15;
                    }

                    $pelanggan->current_stage = $stage;
                    $pelanggan->progress_percent = $percent;
                    return $pelanggan;
                });

            // 4. Statistik Pertumbuhan Pelanggan Per Tahun & Per Bulan (Akumulasi 10 Tahun Terakhir)
            $tahunAktif = (int) date('Y');
            $years = [];
            $newCustomersYearly = [];
            $churnCustomersYearly = [];

            for ($i = 9; $i >= 0; $i--) {
                $y = $tahunAktif - $i;
                $years[] = (string) $y;
                $newCustomersYearly[] = 0;
                $churnCustomersYearly[] = 0;
            }

            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            $newCustomersMonthlyByYear = [];
            $churnCustomersMonthlyByYear = [];
            foreach ($years as $y) {
                $newCustomersMonthlyByYear[$y] = array_fill(0, 12, 0);
                $churnCustomersMonthlyByYear[$y] = array_fill(0, 12, 0);
            }

            $pelangganBaruGroup = PelangganCorporate::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', '>=', $tahunAktif - 9)
            ->groupBy('year')
            ->get();

            foreach ($pelangganBaruGroup as $item) {
                $index = array_search((string) $item->year, $years);
                if ($index !== false) {
                    $newCustomersYearly[$index] = (int) $item->total;
                }
            }

            $pelangganBaruMonthlyGroup = PelangganCorporate::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', '>=', $tahunAktif - 9)
            ->groupBy('year', 'month')
            ->get();

            foreach ($pelangganBaruMonthlyGroup as $item) {
                $yStr = (string) $item->year;
                $mIdx = (int) $item->month - 1;
                if (isset($newCustomersMonthlyByYear[$yStr]) && $mIdx >= 0 && $mIdx < 12) {
                    $newCustomersMonthlyByYear[$yStr][$mIdx] = (int) $item->total;
                }
            }

            $churnGroup = TerminasiPelanggan::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', '>=', $tahunAktif - 9)
            ->groupBy('year')
            ->get();

            foreach ($churnGroup as $item) {
                $index = array_search((string) $item->year, $years);
                if ($index !== false) {
                    $churnCustomersYearly[$index] = (int) $item->total;
                }
            }

            $churnMonthlyGroup = TerminasiPelanggan::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', '>=', $tahunAktif - 9)
            ->groupBy('year', 'month')
            ->get();

            foreach ($churnMonthlyGroup as $item) {
                $yStr = (string) $item->year;
                $mIdx = (int) $item->month - 1;
                if (isset($churnCustomersMonthlyByYear[$yStr]) && $mIdx >= 0 && $mIdx < 12) {
                    $churnCustomersMonthlyByYear[$yStr][$mIdx] = (int) $item->total;
                }
            }

            // 5. Statistik Pertumbuhan Tiket Per Tahun & Bulan (6 Status)
            $tiketKonfirmasiNocYearly = array_fill(0, 10, 0);
            $tiketMenungguNocYearly   = array_fill(0, 10, 0);
            $tiketPilihTeknisiYearly  = array_fill(0, 10, 0);
            $tiketMenungguTeknisiYearly = array_fill(0, 10, 0);
            $tiketDiprosesYearly     = array_fill(0, 10, 0);
            $tiketSelesaiYearly      = array_fill(0, 10, 0);

            $tiketMonthlyByYear = [];
            foreach ($years as $y) {
                $tiketMonthlyByYear[$y] = [
                    'konfirmasi_noc'   => array_fill(0, 12, 0),
                    'menunggu_noc'     => array_fill(0, 12, 0),
                    'pilih_teknisi'    => array_fill(0, 12, 0),
                    'menunggu_teknisi' => array_fill(0, 12, 0),
                    'diproses'         => array_fill(0, 12, 0),
                    'selesai'          => array_fill(0, 12, 0),
                ];
            }

            $tiketHistoryGroup = Tiket::select(
                'perlu_kunjungan',
                'status',
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', '>=', $tahunAktif - 9)
            ->groupBy('perlu_kunjungan', 'status', 'year')
            ->get();

            foreach ($tiketHistoryGroup as $item) {
                $index = array_search((string) $item->year, $years);
                if ($index !== false) {
                    $pk = $item->perlu_kunjungan;
                    $st = $item->status;
                    $tot = (int) $item->total;

                    if (is_null($pk) && $st === 'menunggu_penunjukan_teknisi') {
                        $tiketKonfirmasiNocYearly[$index] += $tot;
                    } elseif (($pk === 0 || $pk === '0') && $st !== 'selesai') {
                        $tiketMenungguNocYearly[$index] += $tot;
                    } elseif ($pk == 1 && $st === 'menunggu_penunjukan_teknisi') {
                        $tiketPilihTeknisiYearly[$index] += $tot;
                    } elseif ($st === 'menunggu_teknisi') {
                        $tiketMenungguTeknisiYearly[$index] += $tot;
                    } elseif ($st === 'diproses') {
                        $tiketDiprosesYearly[$index] += $tot;
                    } elseif ($st === 'selesai') {
                        $tiketSelesaiYearly[$index] += $tot;
                    }
                }
            }

            $tiketMonthlyGroup = Tiket::select(
                'perlu_kunjungan',
                'status',
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', '>=', $tahunAktif - 9)
            ->groupBy('perlu_kunjungan', 'status', 'year', 'month')
            ->get();

            foreach ($tiketMonthlyGroup as $item) {
                $yStr = (string) $item->year;
                $mIdx = (int) $item->month - 1;
                if (isset($tiketMonthlyByYear[$yStr]) && $mIdx >= 0 && $mIdx < 12) {
                    $pk = $item->perlu_kunjungan;
                    $st = $item->status;
                    $tot = (int) $item->total;

                    if (is_null($pk) && $st === 'menunggu_penunjukan_teknisi') {
                        $tiketMonthlyByYear[$yStr]['konfirmasi_noc'][$mIdx] += $tot;
                    } elseif (($pk === 0 || $pk === '0') && $st !== 'selesai') {
                        $tiketMonthlyByYear[$yStr]['menunggu_noc'][$mIdx] += $tot;
                    } elseif ($pk == 1 && $st === 'menunggu_penunjukan_teknisi') {
                        $tiketMonthlyByYear[$yStr]['pilih_teknisi'][$mIdx] += $tot;
                    } elseif ($st === 'menunggu_teknisi') {
                        $tiketMonthlyByYear[$yStr]['menunggu_teknisi'][$mIdx] += $tot;
                    } elseif ($st === 'diproses') {
                        $tiketMonthlyByYear[$yStr]['diproses'][$mIdx] += $tot;
                    } elseif ($st === 'selesai') {
                        $tiketMonthlyByYear[$yStr]['selesai'][$mIdx] += $tot;
                    }
                }
            }

            return view('dashboard', compact(
                'pelangganAktifCount',
                'pelangganOnProgressCount',
                'pelangganTidakAktifCount',
                'pelangganTerminatedCount',
                'tiketAktifCount',
                'woSurveiBerjalanCount',
                'woInstalasiBerjalanCount',
                'progressPelanggan',
                'years',
                'months',
                'newCustomersYearly',
                'churnCustomersYearly',
                'newCustomersMonthlyByYear',
                'churnCustomersMonthlyByYear',
                'ringkasanTiket',
                'tiketKonfirmasiNocYearly',
                'tiketMenungguNocYearly',
                'tiketPilihTeknisiYearly',
                'tiketMenungguTeknisiYearly',
                'tiketDiprosesYearly',
                'tiketSelesaiYearly',
                'tiketMonthlyByYear',
                'tahunAktif'
            ));
        } catch (\Throwable $e) {
            \Log::error('Dashboard error: ' . $e->getMessage());

            $tahunAktif = (int) date('Y');
            $years = array_map('strval', range($tahunAktif - 9, $tahunAktif));
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

            $newCustomersMonthlyByYear = [];
            $churnCustomersMonthlyByYear = [];
            $tiketMonthlyByYear = [];
            foreach ($years as $y) {
                $newCustomersMonthlyByYear[$y] = array_fill(0, 12, 0);
                $churnCustomersMonthlyByYear[$y] = array_fill(0, 12, 0);
                $tiketMonthlyByYear[$y] = [
                    'konfirmasi_noc'   => array_fill(0, 12, 0),
                    'menunggu_noc'     => array_fill(0, 12, 0),
                    'pilih_teknisi'    => array_fill(0, 12, 0),
                    'menunggu_teknisi' => array_fill(0, 12, 0),
                    'diproses'         => array_fill(0, 12, 0),
                    'selesai'          => array_fill(0, 12, 0),
                ];
            }
            
            return view('dashboard', [
                'pelangganAktifCount' => 0,
                'pelangganOnProgressCount' => 0,
                'pelangganTidakAktifCount' => 0,
                'pelangganTerminatedCount' => 0,
                'tiketAktifCount' => 0,
                'woSurveiBerjalanCount' => 0,
                'woInstalasiBerjalanCount' => 0,
                'progressPelanggan' => collect(),
                'years' => $years,
                'months' => $months,
                'newCustomersYearly' => array_fill(0, 10, 0),
                'churnCustomersYearly' => array_fill(0, 10, 0),
                'newCustomersMonthlyByYear' => $newCustomersMonthlyByYear,
                'churnCustomersMonthlyByYear' => $churnCustomersMonthlyByYear,
                'ringkasanTiket' => ['konfirmasi_noc' => 0, 'menunggu_noc' => 0, 'pilih_teknisi' => 0, 'menunggu_teknisi' => 0, 'diproses' => 0, 'selesai' => 0],
                'tiketKonfirmasiNocYearly' => array_fill(0, 10, 0),
                'tiketMenungguNocYearly' => array_fill(0, 10, 0),
                'tiketPilihTeknisiYearly' => array_fill(0, 10, 0),
                'tiketMenungguTeknisiYearly' => array_fill(0, 10, 0),
                'tiketDiprosesYearly' => array_fill(0, 10, 0),
                'tiketSelesaiYearly' => array_fill(0, 10, 0),
                'tiketMonthlyByYear' => $tiketMonthlyByYear,
                'tahunAktif' => $tahunAktif
            ]);
        }
    }
}
