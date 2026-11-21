<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PelangganCorporate;
use App\Models\PelangganCorporateBarang;
use App\Models\StokMutasi;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KebutuhanBarangController extends Controller
{
    public function index()
    {
        try {
            $statistics = $this->getStatistics();
            $allPelanggan = PelangganCorporate::select('id', 'nama_corporate', 'kode_pelanggan_corporate')->orderBy('nama_corporate')->get();
            return view('kebutuhan_barang.index', compact('allPelanggan', 'statistics'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    private function getStatistics()
    {
        $baseQuery = PelangganCorporate::where('is_kebutuhan_barang_hidden', false)
            ->where(function($query) {
                $query->where(function($q) {
                    $q->whereHas('dokumen')
                      ->whereDoesntHave('dokumen', function ($sq) {
                          $sq->where('status', '!=', 'disetujui');
                      })
                      ->whereHas('proposalTeknis', function ($sq) {
                          $sq->where('status', 'Diterima');
                      });
                })
                ->orWhere('is_kebutuhan_barang_manual', true);
            });

        $total = (clone $baseQuery)->count();

        $menungguAlokasi = (clone $baseQuery)
            ->whereHas('barangs', function($q) {
                $q->where('status_alokasi', 'menunggu');
            })
            ->count();

        $sudahDialokasikan = $total - $menungguAlokasi;

        return [
            'total' => $total,
            'menunggu_alokasi' => $menungguAlokasi,
            'sudah_dialokasikan' => $sudahDialokasikan,
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan_corporates,id'
        ]);

        try {
            $pelanggan = PelangganCorporate::findOrFail($request->pelanggan_id);
            $pelanggan->is_kebutuhan_barang_manual = true;
            $pelanggan->is_kebutuhan_barang_hidden = false;
            $pelanggan->save();

            return response()->json(['success' => true, 'message' => 'Data berhasil ditambahkan.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $pelanggan = PelangganCorporate::findOrFail($id);

            // Revert allocations
            $pcbs = PelangganCorporateBarang::where('pelanggan_corporate_id', $id)
                ->where('status_alokasi', 'dialokasikan')
                ->get();

            foreach ($pcbs as $pcb) {
                $barang = Barang::find($pcb->barang_id);
                if ($barang) {
                    $jumlah = $pcb->jumlah;
                    $stokSebelum = $barang->stok_sekarang;
                    $barang->increment('stok_sekarang', $jumlah);

                    StokMutasi::create([
                        'barang_id' => $barang->id,
                        'pelanggan_id' => $pelanggan->id,
                        'tipe' => 'masuk',
                        'jumlah' => $jumlah,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSebelum + $jumlah,
                        'keterangan' => 'Pembatalan alokasi (Hapus Kebutuhan Barang)',
                        'created_by' => auth()->id(),
                    ]);
                }
                $pcb->status_alokasi = 'menunggu';
                $pcb->save();
            }

            $pelanggan->is_kebutuhan_barang_manual = false;
            $pelanggan->is_kebutuhan_barang_hidden = true;
            $pelanggan->save();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus dan alokasi (jika ada) telah dibatalkan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getPelangganData(Request $request)
    {
        try {
            $statusAlokasi = $request->get('status_alokasi', 'all');

            $pelanggans = PelangganCorporate::select('id', 'nama_corporate', 'kontak_corporate', 'kode_pelanggan_corporate')
                ->where('is_kebutuhan_barang_hidden', false)
                ->where(function($query) {
                    $query->where(function($q) {
                        $q->whereHas('dokumen')
                          ->whereDoesntHave('dokumen', function ($sq) {
                              $sq->where('status', '!=', 'disetujui');
                          })
                          ->whereHas('proposalTeknis', function ($sq) {
                              $sq->where('status', 'Diterima');
                          });
                    })
                    ->orWhere('is_kebutuhan_barang_manual', true);
                })
                ->orderBy('nama_corporate');

            if ($statusAlokasi === 'menunggu_alokasi') {
                $pelanggans->whereHas('barangs', function($q) {
                    $q->where('status_alokasi', 'menunggu');
                });
            } elseif ($statusAlokasi === 'sudah_dialokasikan') {
                $pelanggans->whereDoesntHave('barangs', function($q) {
                    $q->where('status_alokasi', 'menunggu');
                });
            }

            return DataTables::of($pelanggans)
                ->addIndexColumn()
                ->addColumn('kode', fn($row) => $row->kode_pelanggan_corporate ?? '-')
                ->addColumn('nama', fn($row) => $row->nama_corporate)
                ->addColumn('kontak', fn($row) => $row->kontak_corporate ?? '-')
                ->addColumn('status_alokasi', function ($row) {
                    $pendingCount = PelangganCorporateBarang::where('pelanggan_corporate_id', $row->id)
                        ->where('status_alokasi', 'menunggu')->count();

                    if ($pendingCount === 0) {
                        $totalCount = PelangganCorporateBarang::where('pelanggan_corporate_id', $row->id)->count();

                        if ($totalCount === 0) {
                            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary-100 text-primary-500 dark:bg-primary-700 dark:text-primary-400">-</span>';
                        }

                        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-300">Sudah Dialokasikan</span>';
                    }

                    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Menunggu Alokasi</span>';
                })
                ->addColumn('aksi', function ($row) {
                    $btn = '<div class="flex gap-2 justify-center">';
                    $btn .= '<a href="' . route('kebutuhan_barang.detail', $row->id) . '" class="text-white bg-accent hover:bg-accent/90 focus:ring-4 focus:ring-accent/30 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                        Detail
                    </a>';
                    $btn .= '<button onclick="deleteKebutuhanBarang(' . $row->id . ')" class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Hapus
                    </button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status_alokasi', 'aksi'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function getData()
    {
        try {
            $barangs = PelangganCorporateBarang::with([
                'barang',
                'pelanggan',
            ])
                ->whereHas('pelanggan', fn($q) => $q->where('is_kebutuhan_barang_hidden', false))
                ->orderBy('pelanggan_corporate_id')
                ->orderBy('id');

            return DataTables::of($barangs)
                ->addIndexColumn()
                ->addColumn('kode_pelanggan', fn($row) => $row->pelanggan->kode_pelanggan_corporate ?? '-')
                ->addColumn('nama_pelanggan', fn($row) => $row->pelanggan->nama_corporate)
                ->addColumn('kode_barang', fn($row) => $row->barang?->kode_barang ?? '-')
                ->addColumn('nama_barang', fn($row) => $row->barang?->nama_barang ?? '-')
                ->addColumn('butuh', fn($row) => $row->jumlah)
                ->addColumn('stok', fn($row) => $row->barang?->stok_sekarang ?? 0)
                ->addColumn('status_stok', function ($row) {
                    $stok = $row->barang?->stok_sekarang ?? 0;
                    $cukup = $stok >= $row->jumlah;
                    return $cukup
                        ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">Aman</span>'
                        : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">Kurang ' . abs($stok - $row->jumlah) . '</span>';
                })
                ->addColumn('status_alokasi', function ($row) {
                    $status = $row->status_alokasi ?? 'menunggu';
                    return $status === 'dialokasikan'
                        ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-300">Telah Dialokasikan</span>'
                        : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Menunggu Alokasi</span>';
                })
                ->addColumn('aksi', function ($row) {
                    $id = $row->pelanggan_corporate_id;
                    $stok = $row->barang?->stok_sekarang ?? 0;
                    $cukup = $stok >= $row->jumlah;
                    $dialokasikan = ($row->status_alokasi ?? 'menunggu') === 'dialokasikan';

                    $btn = '<div class="flex items-center justify-center gap-1">';
                    $btn .= '<a href="' . route('kebutuhan_barang.detail', $id) . '" class="text-white bg-accent hover:bg-accent/90 focus:ring-4 focus:ring-accent/30 font-medium rounded-lg text-xs px-2.5 py-1.5 inline-flex items-center transition-colors">Detail</a>';

                    if ($dialokasikan) {
                        $btn .= '<span class="text-xs text-emerald-600 dark:text-emerald-400 font-medium px-2">Selesai</span>';
                    } elseif ($cukup) {
                        $btn .= '<button onclick="alokasiBarang(' . $row->barang_id . ', \'' . addslashes($row->barang?->nama_barang ?? '') . '\', ' . $row->jumlah . ', ' . $id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-xs px-2.5 py-1.5 inline-flex items-center transition-colors">Alokasi</button>';
                    } else {
                        $btn .= '<a href="' . route('pre_purchase_order.create') . '?pelanggan_id=' . $id . '" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-xs px-2.5 py-1.5 inline-flex items-center transition-colors">Beli</a>';
                    }

                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status_stok', 'status_alokasi', 'aksi'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function alokasi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'barang_id' => 'required|exists:master_barangs,id',
            'pelanggan_id' => 'required|exists:pelanggan_corporates,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $barang = Barang::findOrFail($request->barang_id);
            $jumlah = (int) $request->jumlah;

            if ($barang->stok_sekarang < $jumlah) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stok_sekarang
                ], 400);
            }

            $stokSebelum = $barang->stok_sekarang;
            $barang->decrement('stok_sekarang', $jumlah);

            StokMutasi::create([
                'barang_id' => $barang->id,
                'pelanggan_id' => $request->pelanggan_id,
                'tipe' => 'keluar',
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSebelum - $jumlah,
                'keterangan' => 'Alokasi untuk pelanggan',
                'created_by' => auth()->id(),
            ]);

            PelangganCorporateBarang::where('pelanggan_corporate_id', $request->pelanggan_id)
                ->where('barang_id', $request->barang_id)
                ->update(['status_alokasi' => 'dialokasikan']);

            activity()
                ->performedOn($barang)
                ->causedBy(auth()->user())
                ->withProperties([
                    'pelanggan_id' => $request->pelanggan_id,
                    'jumlah' => $jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSebelum - $jumlah,
                ])
                ->log('Alokasi barang: ' . $barang->nama_barang . ' sebanyak ' . $jumlah);

            DB::commit();

            // Check if fully allocated
            $allSudahDialokasikan = PelangganCorporateBarang::where('pelanggan_corporate_id', $request->pelanggan_id)
                ->get()
                ->filter(fn($pcb) => $pcb->barang_id)
                ->every(fn($pcb) => ($pcb->status_alokasi ?? 'menunggu') === 'dialokasikan');

            if ($allSudahDialokasikan) {
                \App\Http\Controllers\WorkOrderInstalasiController::autoCreateDraft($request->pelanggan_id);
            }

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil dialokasikan. Stok ' . $barang->nama_barang . ': ' . ($stokSebelum - $jumlah),
                'stok_baru' => $stokSebelum - $jumlah,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function riwayat($barangId)
    {
        try {
            $mutasis = StokMutasi::with(['pelanggan', 'creator'])
                ->where('barang_id', $barangId)
                ->orderBy('created_at', 'desc')
                ->take(20)
                ->get()
                ->map(function ($m) {
                    return [
                        'id' => $m->id,
                        'tipe' => $m->tipe,
                        'tipe_label' => $m->tipe === 'masuk'
                            ? '<span class="text-green-600 font-semibold">Masuk</span>'
                            : '<span class="text-red-600 font-semibold">Keluar</span>',
                        'jumlah' => $m->jumlah,
                        'stok_sebelum' => $m->stok_sebelum,
                        'stok_sesudah' => $m->stok_sesudah,
                        'pelanggan' => $m->pelanggan->nama_corporate ?? '-',
                        'keterangan' => $m->keterangan ?? '-',
                        'created_at' => $m->created_at->format('d/m/Y H:i'),
                        'created_by' => $m->creator->name ?? '-',
                    ];
                });

            return response()->json(['success' => true, 'data' => $mutasis]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function detail($id)
    {
        try {
            $pelanggan = PelangganCorporate::findOrFail($id);

            $pcbs = PelangganCorporateBarang::where('pelanggan_corporate_id', $id)
                ->with('barang')
                ->get();

            if (!$pelanggan->is_kebutuhan_barang_manual && $pcbs->isEmpty()) {
                return redirect()->route('kebutuhan_barang.index')
                    ->with('error', 'Pelanggan belum memenuhi syarat untuk Kebutuhan Barang.');
            }

            $items = [];

            foreach ($pcbs as $pcb) {
                $barang = $pcb->barang;
                if (!$barang) continue;

                $stok = $barang->stok_sekarang ?? 0;
                $butuh = $pcb->jumlah;
                $selisih = $stok - $butuh;
                $cukup = $selisih >= 0;

                $items[] = (object) [
                    'barang_id' => $barang->id,
                    'kode_barang' => $barang->kode_barang,
                    'nama_barang' => $barang->nama_barang,
                    'butuh' => $butuh,
                    'satuan' => $pcb->satuan ?? 'unit',
                    'stok' => $stok,
                    'selisih' => $selisih,
                    'cukup' => $cukup,
                ];
            }

            $allCukup = collect($items)->every(fn($i) => $i->cukup);
            $allSudahDialokasikan = $pcbs
                ->filter(fn($pcb) => $pcb->barang)
                ->every(fn($pcb) => ($pcb->status_alokasi ?? 'menunggu') === 'dialokasikan');

            return view('kebutuhan_barang.detail', compact('pelanggan', 'items', 'allCukup', 'allSudahDialokasikan'));
        } catch (\Exception $e) {
            return redirect()->route('kebutuhan_barang.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
