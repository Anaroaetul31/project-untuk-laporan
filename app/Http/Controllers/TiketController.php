<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use App\Models\KategoriTiket;
use App\Models\SubKategoriTiket;
use App\Models\PrioritasTiket;
use App\Models\PelangganCorporate;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TiketController extends Controller
{
    public function index()
    {
        try {
            $calonPelanggans = PelangganCorporate::orderBy('nama_corporate', 'asc')
                ->get(['id', 'nama_corporate', 'kontak_corporate']);

            $pegawais = Pegawai::where('is_active', true)
                ->orderBy('nama', 'asc')
                ->get(['id', 'nama', 'nip']);

            $kategoris = KategoriTiket::orderBy('nama', 'asc')->get(['id', 'nama']);
            $prioritass = PrioritasTiket::orderBy('nama', 'asc')->get(['id', 'nama']);

            $totalTiket = Tiket::count();
            $konfirmasiNocTiket = Tiket::whereNull('perlu_kunjungan')->where('status', 'menunggu_penunjukan_teknisi')->count();
            $menungguNocTiket = Tiket::where('perlu_kunjungan', 0)->where('status', '!=', 'selesai')->count();
            $pilihTeknisiTiket = Tiket::where('perlu_kunjungan', 1)->where('status', 'menunggu_penunjukan_teknisi')->count();
            $menungguTeknisiTiket = Tiket::where('perlu_kunjungan', 1)->where('status', 'menunggu_teknisi')->count();
            $diprosesTiket = Tiket::where('status', 'diproses')->count();
            $selesaiTiket = Tiket::where('status', 'selesai')->count();

            return view('tiket.index', compact(
                'calonPelanggans', 'pegawais', 'kategoris', 'prioritass',
                'totalTiket', 'konfirmasiNocTiket', 'menungguNocTiket', 'pilihTeknisiTiket', 'menungguTeknisiTiket', 'diprosesTiket', 'selesaiTiket'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData(Request $request)
    {
        try {
            $tikets = Tiket::with(['kategoriTiket', 'prioritasTiket', 'pelangganCorporate', 'penugasan', 'penugasans'])
                ->select('tikets.*');

            if ($request->filled('status')) {
                $st = $request->status;
                if ($st === 'konfirmasi_noc') {
                    $tikets->whereNull('perlu_kunjungan')->where('status', 'menunggu_penunjukan_teknisi');
                } elseif ($st === 'menunggu_noc') {
                    $tikets->where('perlu_kunjungan', 0)->where('status', '!=', 'selesai');
                } elseif ($st === 'pilih_teknisi') {
                    $tikets->where('perlu_kunjungan', 1)->where('status', 'menunggu_penunjukan_teknisi');
                } elseif ($st === 'menunggu_teknisi') {
                    $tikets->where('perlu_kunjungan', 1)->where('status', 'menunggu_teknisi');
                } elseif ($st === 'diproses' || $st === 'proses') {
                    $tikets->where('status', 'diproses');
                } elseif ($st === 'selesai') {
                    $tikets->where('status', 'selesai');
                } else {
                    $tikets->where('status', $st);
                }
            }

            return DataTables::of($tikets)
                ->addIndexColumn()
                ->addColumn('kode_tiket_display', function ($row) {
                    return '<a href="' . route('tiket.show', $row->id) . '" class="inline-flex items-center px-2.5 py-1 rounded-xl bg-accent/10 text-accent font-black text-xs hover:bg-accent/20 transition-all">' . e($row->kode_tiket) . '</a>';
                })
                ->addColumn('judul', function ($row) {
                    return '<span class="font-extrabold text-primary-900 dark:text-white capitalize">' . e(ucwords(strtolower($row->judul))) . '</span>';
                })
                ->addColumn('kategori', function ($row) {
                    return $row->kategoriTiket ? e($row->kategoriTiket->nama) : '-';
                })
                ->addColumn('prioritas', function ($row) {
                    if ($row->prioritasTiket) {
                        return '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black uppercase text-white shadow-sm" style="background-color: ' . e($row->prioritasTiket->warna ?: '#6b7280') . '">' . e($row->prioritasTiket->nama) . '</span>';
                    }
                    return '-';
                })
                ->addColumn('status', function ($row) {
                    if (is_null($row->perlu_kunjungan) && $row->status === 'menunggu_penunjukan_teknisi') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-900/40 dark:text-amber-300">KONFIRMASI NOC</span>';
                    } elseif (($row->perlu_kunjungan === 0 || $row->perlu_kunjungan === '0') && $row->status !== 'selesai') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border bg-indigo-100 text-indigo-800 border-indigo-300 dark:bg-indigo-900/40 dark:text-indigo-300">MENUNGGU NOC</span>';
                    } elseif ($row->perlu_kunjungan == 1 && $row->status === 'menunggu_penunjukan_teknisi') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border bg-orange-100 text-orange-800 border-orange-300 dark:bg-orange-900/40 dark:text-orange-300">PILIH TEKNISI</span>';
                    } elseif ($row->status === 'menunggu_teknisi') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-900/40 dark:text-blue-300">MENUNGGU TEKNISI</span>';
                    } elseif ($row->status === 'diproses') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border bg-purple-100 text-purple-800 border-purple-300 dark:bg-purple-900/40 dark:text-purple-300">PROSES</span>';
                    } elseif ($row->status === 'selesai') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-900/40 dark:text-emerald-300">SELESAI</span>';
                    }
                    $statusClass = 'bg-gray-100 text-gray-800 border-gray-300 dark:bg-gray-900/40 dark:text-gray-300';
                    $label = ucwords(str_replace('_', ' ', $row->status));
                    return '<span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border ' . $statusClass . '">' . e($label) . '</span>';
                })
                ->addColumn('pelanggan', function ($row) {
                    return $row->pelangganCorporate ? '<span class="font-bold text-primary-900 dark:text-white">' . e($row->pelangganCorporate->nama_corporate) . '</span>' : '-';
                })
                ->addColumn('penugasan', function ($row) {
                    if ($row->penugasans && $row->penugasans->count() > 0) {
                        $html = '<div class="flex flex-wrap gap-1">';
                        foreach ($row->penugasans as $p) {
                            $html .= '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-bold bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">' . e($p->nama) . '</span>';
                        }
                        $html .= '</div>';
                        return $html;
                    }
                    if ($row->penugasan) {
                        return '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-bold bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">' . e($row->penugasan->nama) . '</span>';
                    }
                    if ($row->perlu_kunjungan === 0 || $row->perlu_kunjungan === '0') {
                        return '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">Tanpa Kunjungan</span>';
                    }
                    return '<span class="text-primary-400 italic text-xs">Belum ditugaskan</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="flex items-center justify-center gap-1.5">';
                    
                    if (is_null($row->perlu_kunjungan) && $row->status === 'menunggu_penunjukan_teknisi') {
                        $btn .= '<button onclick="openKonfirmasiNocModal(' . $row->id . ')" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Konfirmasi NOC">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Konfirmasi NOC
                                 </button>';
                    } elseif ($row->perlu_kunjungan == 1 && $row->status === 'menunggu_penunjukan_teknisi') {
                        $btn .= '<button onclick="openPilihTeknisiModal(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Pilih Teknisi">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    Pilih Teknisi
                                 </button>';
                    } elseif ($row->status === 'menunggu_teknisi') {
                        $btn .= '<button onclick="mulaiTiket(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Mulai Tiket">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Mulai
                                 </button>';
                    } elseif ($row->status === 'diproses') {
                        $btn .= '<a href="' . route('tiket.show', $row->id) . '?action=isi_lampiran" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Isi Lampiran">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                                    Isi Lampiran
                                 </a>';
                    }

                    $btn .= '<a href="' . route('tiket.show', $row->id) . '" class="w-8 h-8 rounded-xl bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center transition-all shadow-sm tooltip" data-tip="Lihat Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>';
                    $btn .= '<button type="button" onclick="deleteTiket(' . $row->id . ')" class="w-8 h-8 rounded-xl bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center transition-all shadow-sm cursor-pointer tooltip" data-tip="Hapus Tiket">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['kode_tiket_display', 'judul', 'kategori', 'prioritas', 'status', 'pelanggan', 'penugasan', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }



    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori_tiket_id' => 'required|exists:master_kategori_tikets,id',
            'sub_kategori_tiket_id' => 'nullable|exists:master_sub_kategori_tikets,id',
            'prioritas_tiket_id' => 'required|exists:master_prioritas_tikets,id',
            'pelanggan_corporate_id' => 'required|exists:pelanggan_corporates,id',
            'lampiran' => 'nullable',
            'lampiran.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,zip,rar|max:10240',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if (Tiket::count() === 0) {
            try {
                DB::statement('ALTER TABLE tiket_penugasan AUTO_INCREMENT = 1');
                DB::statement('ALTER TABLE tikets AUTO_INCREMENT = 1');
                DB::statement('ALTER TABLE tiket_lampirans AUTO_INCREMENT = 1');
            } catch (\Exception $ex) {}
        }

        try {
            DB::beginTransaction();

            $tanggalJatuhTempo = null;
            if ($request->filled('prioritas_tiket_id')) {
                $prioritas = PrioritasTiket::find($request->prioritas_tiket_id);
                if ($prioritas && $prioritas->lama_tiket && $prioritas->satuan_tiket) {
                    $satuan = strtolower($prioritas->satuan_tiket);
                    $now = now();
                    if ($satuan === 'hari') {
                        $tanggalJatuhTempo = $now->addDays((int)$prioritas->lama_tiket);
                    } elseif ($satuan === 'jam') {
                        $tanggalJatuhTempo = $now->addHours((int)$prioritas->lama_tiket);
                    } elseif ($satuan === 'menit') {
                        $tanggalJatuhTempo = $now->addMinutes((int)$prioritas->lama_tiket);
                    }
                }
            }

            $tiket = Tiket::create([
                'kode_tiket' => Tiket::generateKodeTiket(),
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'kategori_tiket_id' => $request->kategori_tiket_id,
                'sub_kategori_tiket_id' => $request->sub_kategori_tiket_id,
                'prioritas_tiket_id' => $request->prioritas_tiket_id,
                'status' => 'menunggu_penunjukan_teknisi',
                'pelanggan_corporate_id' => $request->pelanggan_corporate_id,
                'created_by' => auth()->id(),
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
            ]);

            if ($request->hasFile('lampiran')) {
                $files = $request->file('lampiran');
                if (!is_array($files)) {
                    $files = [$files];
                }

                foreach ($files as $index => $file) {
                    $filePath = $file->store('tiket/lampiran', 'public');
                    if ($index === 0) {
                        $tiket->lampiran = $filePath;
                        $tiket->save();
                    }

                    \App\Models\TiketLampiran::create([
                        'tiket_id' => $tiket->id,
                        'jenis_lampiran' => 'Lampiran Awal',
                        'keterangan' => 'Lampiran saat pembuatan tiket',
                        'file_path' => $filePath,
                        'file_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            if (function_exists('activity')) {
                activity()
                    ->performedOn($tiket)
                    ->causedBy(auth()->user())
                    ->log('Membuat tiket baru: ' . $tiket->kode_tiket);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tiket berhasil dibuat.'
                ]);
            }
            return redirect()->route('tiket.index')->with('success', 'Tiket ' . $tiket->kode_tiket . ' berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function konfirmasiNoc(Request $request, $id)
    {
        try {
            $tiket = Tiket::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'perlu_kunjungan' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $perluKunjungan = filter_var($request->input('perlu_kunjungan'), FILTER_VALIDATE_BOOLEAN);

            $tiket->perlu_kunjungan = $perluKunjungan;
            if (!$perluKunjungan) {
                $tiket->status = 'menunggu_teknisi';
                $tiket->penugasan_id = null;
            } else {
                $tiket->status = 'menunggu_penunjukan_teknisi';
            }
            $tiket->updated_by = auth()->id();
            $tiket->save();

            return response()->json([
                'success' => true,
                'message' => $perluKunjungan ? 'Konfirmasi NOC: Perlu Kunjungan. Silakan tentukan teknisi.' : 'Konfirmasi NOC: Tidak Perlu Kunjungan. Tiket siap dimulai.'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function pilihTeknisi(Request $request, $id)
    {
        try {
            $tiket = Tiket::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'pegawai_ids' => 'required|array',
                'pegawai_ids.*' => 'exists:pegawais,id'
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $pegawaiIds = $request->input('pegawai_ids');
            
            $tiket->penugasans()->sync($pegawaiIds);
            
            $tiket->penugasan_id = $pegawaiIds[0];
            $tiket->status = 'menunggu_teknisi';
            $tiket->updated_by = auth()->id();
            $tiket->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Teknisi berhasil dipilih.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function mulai(Request $request, $id)
    {
        try {
            $tiket = Tiket::findOrFail($id);
            
            if ($tiket->status !== 'menunggu_teknisi') {
                return response()->json(['success' => false, 'message' => 'Status tiket tidak valid untuk dimulai.'], 400);
            }

            $tiket->status = 'diproses';
            $tiket->updated_by = auth()->id();
            if (empty($tiket->jam_mulai)) {
                $tiket->jam_mulai = now()->format('H:i:s');
            }
            $tiket->save();

            return response()->json([
                'success' => true,
                'message' => 'Tiket berhasil dimulai.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeLampiran(Request $request, $id)
    {
        try {
            $tiket = Tiket::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'lampiran_jenis' => 'required|array',
                'lampiran_jenis.*' => 'required|string',
                'lampiran_keterangan' => 'nullable|array',
                'lampiran_file' => 'required|array',
                'lampiran_file.*.*' => 'file|mimes:jpeg,png,jpg,gif,webp|max:20480'
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            if ($request->has('lampiran_jenis')) {
                foreach ($request->lampiran_jenis as $index => $jenis) {
                    if (empty($jenis)) continue;

                    $keterangan = $request->lampiran_keterangan[$index] ?? '-';
                    if (trim($keterangan) === '') {
                        $keterangan = '-';
                    }

                    if ($request->hasFile("lampiran_file.{$index}")) {
                        $files = $request->file("lampiran_file.{$index}");
                        if (is_array($files)) {
                            foreach ($files as $fileItem) {
                                $filePath = $fileItem->store('tiket/lampiran', 'public');
                                \App\Models\TiketLampiran::create([
                                    'tiket_id' => $tiket->id,
                                    'jenis_lampiran' => $jenis,
                                    'keterangan' => $keterangan,
                                    'file_path' => $filePath,
                                    'file_name' => $fileItem->getClientOriginalName(),
                                ]);
                                
                                if (empty($tiket->lampiran)) {
                                    $tiket->lampiran = $filePath;
                                }
                            }
                        } else {
                            $filePath = $files->store('tiket/lampiran', 'public');
                            \App\Models\TiketLampiran::create([
                                'tiket_id' => $tiket->id,
                                'jenis_lampiran' => $jenis,
                                'keterangan' => $keterangan,
                                'file_path' => $filePath,
                                'file_name' => $files->getClientOriginalName(),
                            ]);
                            
                            if (empty($tiket->lampiran)) {
                                $tiket->lampiran = $filePath;
                            }
                        }
                    }
                }
            }
            
            $tiket->status = 'selesai';
            $tiket->updated_by = auth()->id();
            if (empty($tiket->jam_selesai)) {
                $tiket->jam_selesai = now()->format('H:i:s');
            }
            if (empty($tiket->lampiran)) {
                $tiket->lampiran = '-';
            }
            $tiket->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Lampiran berhasil diunggah dan Tiket selesai.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $tiket = Tiket::with([
                'kategoriTiket', 'subKategoriTiket', 'prioritasTiket',
                'pelangganCorporate.pics', 'penugasan', 'penugasans', 'creator', 'updater'
            ])->findOrFail($id);

            return view('tiket.show', compact('tiket'));
        } catch (\Exception $e) {
            return redirect()->route('tiket.index')->with('error', 'Tiket tidak ditemukan.');
        }
    }

    public function edit($id)
    {
        try {
            $tiket = Tiket::with(['pelangganCorporate', 'kategoriTiket', 'subKategoriTiket', 'prioritasTiket', 'penugasan', 'penugasans', 'lampirans'])->findOrFail($id);

            $pegawais = Pegawai::where('is_active', true)
                ->orderBy('nama', 'asc')
                ->get(['id', 'nama', 'nip']);

            $kategoris = KategoriTiket::orderBy('nama', 'asc')->get(['id', 'nama']);
            $prioritass = PrioritasTiket::orderBy('nama', 'asc')->get(['id', 'nama']);

            $subKategoris = [];
            if ($tiket->kategori_tiket_id) {
                $subKategoris = SubKategoriTiket::where('kategori_tiket_id', $tiket->kategori_tiket_id)
                    ->orderBy('nama', 'asc')
                    ->get(['id', 'nama']);
            }

            return view('tiket.edit', compact('tiket', 'pegawais', 'kategoris', 'subKategoris', 'prioritass'));
        } catch (\Exception $e) {
            return redirect()->route('tiket.index')->with('error', 'Tiket tidak ditemukan.');
        }
    }

    public function update(Request $request, $id)
    {
        $tiket = Tiket::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori_tiket_id' => 'required|exists:master_kategori_tikets,id',
            'sub_kategori_tiket_id' => 'nullable|exists:master_sub_kategori_tikets,id',
            'prioritas_tiket_id' => 'required|exists:master_prioritas_tikets,id',
            'pelanggan_corporate_id' => 'required|exists:pelanggan_corporates,id',
            'penugasan_id' => 'nullable|exists:pegawais,id',
            'penugasan_ids' => 'nullable|array',
            'penugasan_ids.*' => 'exists:pegawais,id',
            'status' => 'nullable|in:baru,diproses,ditunda,selesai,ditutup',
            'lampiran' => 'nullable',
            'lampiran.*' => 'file|max:10240',
            'lampiran_awal' => 'nullable',
            'lampiran_awal.*' => 'file|max:10240',
            'lampiran_proposal' => 'nullable',
            'lampiran_proposal.*' => 'file|max:10240',
            'lampiran_penanganan' => 'nullable',
            'lampiran_penanganan.*' => 'file|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->only([
                'judul', 'deskripsi', 'kategori_tiket_id', 'sub_kategori_tiket_id',
                'prioritas_tiket_id', 'pelanggan_corporate_id'
            ]);
            
            $penugasanIds = $request->input('penugasan_ids', []);
            if (empty($penugasanIds) && $request->filled('penugasan_id')) {
                $penugasanIds = [$request->penugasan_id];
            }
            if ($request->has('penugasan_ids') || $request->has('penugasan_id')) {
                $data['penugasan_id'] = !empty($penugasanIds) ? $penugasanIds[0] : null;
                $tiket->penugasans()->sync($penugasanIds);
            }
            if ($request->filled('status')) {
                $data['status'] = $request->status;
                if ($request->status === 'diproses' && empty($tiket->jam_mulai)) {
                    $data['jam_mulai'] = now()->format('H:i:s');
                }
                if ($request->status === 'selesai' && empty($tiket->jam_selesai)) {
                    $data['jam_selesai'] = now()->format('H:i:s');
                }
            }
            $data['updated_by'] = auth()->id();

            if ($request->filled('prioritas_tiket_id')) {
                $prioritas = PrioritasTiket::find($request->prioritas_tiket_id);
                if ($prioritas && $prioritas->lama_tiket && $prioritas->satuan_tiket) {
                    $satuan = strtolower($prioritas->satuan_tiket);
                    $baseTime = $tiket->created_at ? $tiket->created_at->copy() : now();
                    if ($satuan === 'hari') {
                        $data['tanggal_jatuh_tempo'] = $baseTime->addDays((int)$prioritas->lama_tiket);
                    } elseif ($satuan === 'jam') {
                        $data['tanggal_jatuh_tempo'] = $baseTime->addHours((int)$prioritas->lama_tiket);
                    } elseif ($satuan === 'menit') {
                        $data['tanggal_jatuh_tempo'] = $baseTime->addMinutes((int)$prioritas->lama_tiket);
                    }
                }
            }

            // Upload Lampiran Awal / Proposal
            $filesAwal = $request->file('lampiran_proposal') ?? $request->file('lampiran_awal');
            if ($filesAwal) {
                if (!is_array($filesAwal)) {
                    $filesAwal = [$filesAwal];
                }

                foreach ($filesAwal as $index => $file) {
                    $filePath = $file->store('tiket/lampiran', 'public');
                    if ($index === 0 && empty($tiket->lampiran)) {
                        $data['lampiran'] = $filePath;
                    }

                    \App\Models\TiketLampiran::create([
                        'tiket_id' => $tiket->id,
                        'jenis_lampiran' => 'Lampiran Awal',
                        'keterangan' => 'Proposal / Lampiran Awal Tiket',
                        'file_path' => $filePath,
                        'file_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            // Upload Lampiran Penanganan Hasil/Selesai
            $filesPenanganan = $request->file('lampiran_penanganan') ?? $request->file('lampiran');
            if ($filesPenanganan) {
                if (!is_array($filesPenanganan)) {
                    $filesPenanganan = [$filesPenanganan];
                }

                foreach ($filesPenanganan as $index => $file) {
                    $filePath = $file->store('tiket/lampiran', 'public');
                    if ($index === 0 && empty($tiket->lampiran)) {
                        $data['lampiran'] = $filePath;
                    }

                    \App\Models\TiketLampiran::create([
                        'tiket_id' => $tiket->id,
                        'jenis_lampiran' => 'Lampiran Penanganan',
                        'keterangan' => 'Lampiran Hasil Penanganan Tiket',
                        'file_path' => $filePath,
                        'file_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            $tiket->update($data);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($tiket)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui tiket: ' . $tiket->kode_tiket);
            }

            DB::commit();
            return redirect()->route('tiket.index')->with('success', 'Tiket ' . $tiket->kode_tiket . ' berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:baru,diproses,selesai',
            ]);

            DB::beginTransaction();

            $tiket = Tiket::findOrFail($id);
            $tiket->status = $request->status;
            $tiket->updated_by = auth()->id();
            if ($request->status === 'diproses' && empty($tiket->jam_mulai)) {
                $tiket->jam_mulai = now()->format('H:i:s');
            }
            if ($request->status === 'selesai' && empty($tiket->jam_selesai)) {
                $tiket->jam_selesai = now()->format('H:i:s');
            }
            $tiket->save();

            if (function_exists('activity')) {
                activity()
                    ->performedOn($tiket)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui status tiket menjadi ' . $tiket->status);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Status tiket ' . $tiket->kode_tiket . ' berhasil diperbarui menjadi ' . ucfirst($tiket->status) . '.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $tiket = Tiket::findOrFail($id);
            $kode = $tiket->kode_tiket;

            $tiket->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus tiket: ' . $kode);
            }

            DB::commit();

            if (Tiket::count() === 0) {
                try {
                    DB::statement('ALTER TABLE tiket_penugasan AUTO_INCREMENT = 1');
                    DB::statement('ALTER TABLE tikets AUTO_INCREMENT = 1');
                } catch (\Exception $ex) {
                    // Ignore DDL statement warnings if any
                }
            }

            return response()->json(['success' => true, 'message' => 'Tiket ' . $kode . ' berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak dapat dihapus atau terjadi kesalahan.'
            ], 500);
        }
    }

    public function getSubKategoris($kategoriId)
    {
        $subKategoris = SubKategoriTiket::where('kategori_tiket_id', $kategoriId)
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return response()->json($subKategoris);
    }

    public function getPelangganSearch(Request $request)
    {
        $search = $request->input('q');
        $id = $request->input('id');

        $query = PelangganCorporate::whereNull('kode_pelanggan_corporate');

        if ($id) {
            $query->where('id', $id);
        } elseif ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_corporate', 'like', "%{$search}%")
                    ->orWhere('kontak_corporate', 'like', "%{$search}%")
                    ->orWhere('email_corporate', 'like', "%{$search}%");
            });
        }

        $pelanggan = $query->orderBy('nama_corporate', 'asc')
            ->limit(50)
            ->get(['id', 'nama_corporate', 'kontak_corporate', 'email_corporate']);

        return response()->json($pelanggan);
    }

    public function getPenugasanSearch(Request $request)
    {
        $search = $request->input('q');
        $id = $request->input('id');

        $query = Pegawai::where('is_active', true);

        if ($id) {
            $query->where('id', $id);
        } elseif ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        $pegawai = $query->orderBy('nama', 'asc')
            ->limit(50)
            ->get(['id', 'nama', 'nip']);

        return response()->json($pegawai);
    }

    public function destroyLampiran($lampiranId)
    {
        try {
            $lampiran = \App\Models\TiketLampiran::findOrFail($lampiranId);

            if ($lampiran->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($lampiran->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($lampiran->file_path);
            }

            $tiket = Tiket::find($lampiran->tiket_id);
            if ($tiket && $tiket->lampiran === $lampiran->file_path) {
                $nextLamp = \App\Models\TiketLampiran::where('tiket_id', $tiket->id)
                    ->where('id', '!=', $lampiran->id)
                    ->first();
                $tiket->lampiran = $nextLamp ? $nextLamp->file_path : null;
                $tiket->save();
            }

            $lampiran->delete();

            return response()->json([
                'success' => true,
                'message' => 'Lampiran berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus lampiran: ' . $e->getMessage()
            ], 500);
        }
    }
}
