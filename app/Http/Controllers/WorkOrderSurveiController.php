<?php

namespace App\Http\Controllers;

use App\Models\WorkOrderSurvei;
use App\Models\WorkOrderSurveiLampiran;
use App\Models\WorkOrderSurveiBarang;
use App\Models\PelangganCorporate;
use App\Models\Pegawai;
use App\Models\Barang;
use App\Models\ProposalTeknis;
use App\Models\ProposalItemCost;
use App\Models\ProposalServiceCost;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class WorkOrderSurveiController extends Controller
{
    public function index()
    {
        try {
            $pelanggans = PelangganCorporate::orderBy('nama_corporate')->get();
            $pegawais = Pegawai::where('is_active', true)->orderBy('nama')->get();
            return view('wo_survei.index', compact('pelanggans', 'pegawais'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $wo = WorkOrderSurvei::with(['pelanggan', 'teknisi1'])
                ->select('workorder_surveis.*');

            return DataTables::of($wo)
                ->addIndexColumn()
                ->addColumn('pelanggan_nama', function ($row) {
                    return $row->pelanggan ? $row->pelanggan->nama_corporate : '-';
                })
                ->addColumn('teknisi_1_nama', function ($row) {
                    return $row->teknisi1 ? $row->teknisi1->nama : '-';
                })
                ->addColumn('teknisi_2_nama', function ($row) {
                    return $row->teknisi_2_names;
                })
                ->addColumn('status_label', function ($row) {
                    return $this->getStatusBadge($row->status);
                })
                ->addColumn('progress_label', function ($row) {
                    return $this->getProgressBadge($row->progress);
                })
                ->addColumn('kontak', function ($row) {
                    return $row->pelanggan ? $row->pelanggan->kontak_corporate ?? '-' : '-';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    $showUrl = route('wo_survei.show', $row->id);
                    $detailUrl = route('wo_survei.detail', $row->id);

                    if ($row->status === 'menunggu_penunjukan_teknisi') {
                        $btn .= '<button onclick="openPilihTeknisiModal(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Pilih Teknisi">';
                        $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>';
                        $btn .= 'Pilih Teknisi';
                        $btn .= '</button>';
                    } elseif ($row->status === 'menunggu_teknisi') {
                        if (empty($row->jam_mulai)) {
                            $btn .= '<button onclick="mulaiSurvei(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Mulai Survei">';
                            $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
                            $btn .= 'Mulai';
                            $btn .= '</button>';
                        } else {
                            $btn .= '<a href="' . $showUrl . '" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Isi Lampiran">';
                            $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>';
                            $btn .= 'Isi Lampiran';
                            $btn .= '</a>';
                        }
                    } elseif ($row->status === 'menunggu_noc') {
                        $btn .= '<a href="' . $showUrl . '" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Konfirmasi NOC">';
                        $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
                        $btn .= 'Konfirmasi NOC';
                        $btn .= '</a>';
                    } elseif ($row->status === 'menunggu_konfirmasi_kepala_cabang') {
                        $btn .= '<a href="' . $showUrl . '" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Approve">';
                        $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
                        $btn .= 'Approve';
                        $btn .= '</a>';
                    }

                    $btn .= '<a href="' . $detailUrl . '" class="text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Detail">';
                    $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>';
                    $btn .= 'Detail';
                    $btn .= '</a>';

                    $btn .= '<button onclick="deleteWo(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors tooltip" data-tip="Hapus">';
                    $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>';
                    $btn .= '</button>';

                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['pelanggan_nama', 'kontak', 'teknisi_1_nama', 'teknisi_2_nama', 'status_label', 'progress_label', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pelanggan_id' => 'required|exists:pelanggan_corporates,id',
            'tanggal' => 'required|date',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $nomorWo = $this->generateNomorWo();

            $wo = WorkOrderSurvei::create([
                'pelanggan_id' => $request->pelanggan_id,
                'nomor_wo' => $nomorWo,
                'tanggal' => $request->tanggal,
                'status' => 'menunggu_penunjukan_teknisi',
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Membuat Work Order Survei: ' . $wo->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Work Order Survei berhasil dibuat dengan nomor ' . $nomorWo
                ]);
            }

            return redirect()->route('wo_survei.index')->with('success', 'Work Order Survei berhasil dibuat.');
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

    public function show($id)
    {
        try {
            $wo = WorkOrderSurvei::with(['pelanggan', 'teknisi1', 'lampirans', 'barangs.barang'])->findOrFail($id);
            $barangs = Barang::orderBy('nama_barang')->get();
            $satuans = \App\Models\Satuan::orderBy('nama_satuan')->get();
            $lampiransGrouped = $wo->lampirans->groupBy('jenis_lampiran');

            $currentStep = 1;
            if ($wo->status === 'menunggu_teknisi') {
                if (in_array(request('step'), [1, 2, 3])) {
                    $currentStep = (int) request('step');
                } else {
                    if ($wo->lampirans->count() > 0 && $wo->barangs->count() == 0) {
                        $currentStep = 2;
                    } elseif ($wo->lampirans->count() > 0 && $wo->barangs->count() > 0) {
                        $currentStep = 3;
                    }
                }
            }

            return view('wo_survei.show', compact('wo', 'barangs', 'satuans', 'lampiransGrouped', 'currentStep'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        try {
            $wo = WorkOrderSurvei::with(['pelanggan', 'teknisi1', 'lampirans', 'barangs.barang'])->findOrFail($id);
            $lampiransGrouped = $wo->lampirans->groupBy('jenis_lampiran');
            return view('wo_survei.detail', compact('wo', 'lampiransGrouped'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function pilihTeknisi(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'teknisi_1' => 'required|exists:pegawais,id',
            'teknisi_2' => 'nullable|array',
            'teknisi_2.*' => 'exists:pegawais,id',
        ], [
            'teknisi_1.required' => 'Teknisi 1 wajib dipilih',
            'teknisi_1.exists' => 'Teknisi 1 tidak valid',
            'teknisi_2.*.exists' => 'Teknisi 2 tidak valid',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);
            $wo->update([
                'teknisi_1' => $request->teknisi_1,
                'teknisi_2' => $request->teknisi_2,
                'progress' => 'ss_teknisi',
                'status' => 'menunggu_teknisi',
                'updated_by' => auth()->id(),
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Memilih teknisi untuk Work Order: ' . $wo->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Teknisi berhasil ditunjuk.'
                ]);
            }

            return redirect()->route('wo_survei.index')->with('success', 'Teknisi berhasil ditunjuk.');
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

    public function mulaiSurvei($id)
    {
        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);
            
            if ($wo->status !== 'menunggu_teknisi') {
                return response()->json([
                    'success' => false,
                    'message' => 'Work Order tidak dalam status menunggu teknisi.'
                ], 400);
            }

            $wo->update([
                'jam_mulai' => now()->format('H:i:s'),
                'updated_by' => auth()->id(),
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Memulai survei Work Order: ' . $wo->nomor_wo);
            }

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Survei dimulai. Silakan isi lampiran dan data survei.',
                    'redirect' => route('wo_survei.show', $wo->id)
                ]);
            }

            return redirect()->route('wo_survei.show', $wo->id)->with('success', 'Survei dimulai.');
        } catch (\Exception $e) {
            DB::rollBack();

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function storeLampiran(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'lampiran_jenis' => 'nullable|array',
            'lampiran_jenis.*' => 'nullable|string|max:255',
            'lampiran_file' => 'nullable|array',
            'lampiran_file.*' => 'nullable|array',
            'lampiran_file.*.*' => 'nullable|file|max:10240',
            'lampiran_keterangan' => 'nullable|array',
            'lampiran_keterangan.*' => 'nullable|string|max:255',
            'lampiran_existing_file' => 'nullable|array',
            'lampiran_existing_file.*' => 'nullable|array',
            'lampiran_existing_file.*.*' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);

            // Collect existing files that will be reused (from lampiran_existing_file hidden fields)
            $existingFilesAll = $request->lampiran_existing_file ?? [];
            $reusedFiles = [];
            foreach ($existingFilesAll as $rowFiles) {
                if (is_array($rowFiles)) {
                    foreach ($rowFiles as $f) {
                        if (!empty($f)) $reusedFiles[] = $f;
                    }
                } elseif (!empty($rowFiles)) {
                    $reusedFiles[] = $rowFiles;
                }
            }

            // Delete only files that are NOT being reused
            foreach ($wo->lampirans as $lampiran) {
                if ($lampiran->file && !in_array($lampiran->file, $reusedFiles)) {
                    if (Storage::disk('public')->exists($lampiran->file)) {
                        Storage::disk('public')->delete($lampiran->file);
                    }
                }
            }
            $wo->lampirans()->delete();

            if ($request->has('lampiran_jenis')) {
                foreach ($request->lampiran_jenis as $index => $jenis) {
                    if (empty($jenis)) continue;

                    $keterangan = $request->lampiran_keterangan[$index] ?? null;

                    // Create records for new uploaded files
                    if ($request->hasFile("lampiran_file.{$index}")) {
                        $files = $request->file("lampiran_file.{$index}");
                        if (is_array($files)) {
                            foreach ($files as $fileItem) {
                                $filePath = $fileItem->store('wo_survei/lampiran', 'public');
                                WorkOrderSurveiLampiran::create([
                                    'workorder_survei_id' => $wo->id,
                                    'jenis_lampiran' => $jenis,
                                    'file' => $filePath,
                                    'keterangan' => $keterangan,
                                    'source' => 'survei',
                                ]);
                            }
                        } else {
                            $filePath = $files->store('wo_survei/lampiran', 'public');
                            WorkOrderSurveiLampiran::create([
                                'workorder_survei_id' => $wo->id,
                                'jenis_lampiran' => $jenis,
                                'file' => $filePath,
                                'keterangan' => $keterangan,
                                'source' => 'survei',
                            ]);
                        }
                    }

                    // Create records for kept existing files
                    $existingForRow = $request->lampiran_existing_file[$index] ?? [];
                    if (!is_array($existingForRow)) $existingForRow = array_filter([$existingForRow]);
                    foreach ($existingForRow as $existingFile) {
                        if (!empty($existingFile)) {
                            WorkOrderSurveiLampiran::create([
                                'workorder_survei_id' => $wo->id,
                                'jenis_lampiran' => $jenis,
                                'file' => $existingFile,
                                'keterangan' => $keterangan,
                                'source' => 'survei',
                            ]);
                        }
                    }
                }
            }

            $wo->update(['updated_by' => auth()->id()]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Menyimpan lampiran Work Order: ' . $wo->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lampiran berhasil disimpan.'
                ]);
            }

            return redirect()->back()->with('success', 'Lampiran berhasil disimpan.');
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

    public function storeBarang(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:master_barangs,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'satuan' => 'nullable|array',
            'satuan.*' => 'nullable|string|max:50',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string|max:255',
        ], [
            'barang_id.required' => 'Harap pilih minimal satu barang.',
            'barang_id.*.required' => 'Nama barang wajib dipilih.',
            'barang_id.*.exists' => 'Barang tidak valid.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.*.required' => 'Jumlah barang wajib diisi.',
            'jumlah.*.integer' => 'Jumlah harus berupa angka.',
            'jumlah.*.min' => 'Jumlah barang harus lebih besar dari 0.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);
            $wo->barangs()->delete();

            if ($request->has('barang_id')) {
                foreach ($request->barang_id as $index => $barangId) {
                    if (empty($barangId)) continue;

                    WorkOrderSurveiBarang::create([
                        'workorder_survei_id' => $wo->id,
                        'barang_id' => $barangId,
                        'jumlah' => $request->jumlah[$index] ?? 0,
                        'satuan' => $request->satuan[$index] ?? null,
                        'keterangan' => $request->keterangan[$index] ?? null,
                        'created_by' => auth()->user()->name,
                    ]);
                }
            }

            $wo->update(['updated_by' => auth()->id()]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Menyimpan barang Work Order: ' . $wo->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Barang berhasil disimpan.'
                ]);
            }

            return redirect()->back()->with('success', 'Barang berhasil disimpan.');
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

    public function submitSurvei(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'catatan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);

            $updateData = [
                'jam_selesai' => now()->format('H:i:s'),
                'catatan' => $request->catatan,
                'status' => 'menunggu_noc',
                'progress' => 'teknisi',
                'updated_by' => auth()->id(),
            ];

            if ($request->hasFile('file')) {
                if ($wo->file && Storage::disk('public')->exists($wo->file)) {
                    Storage::disk('public')->delete($wo->file);
                }
                $updateData['file'] = $request->file('file')->store('wo_survei', 'public');
            }

            $wo->update($updateData);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Submit survei Work Order: ' . $wo->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Survei berhasil disubmit.'
                ]);
            }

            return redirect()->route('wo_survei.index')->with('success', 'Survei berhasil disubmit.');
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

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:menunggu_noc,menunggu_konfirmasi_kepala_cabang,selesai',
            'progress' => 'nullable|in:ss_teknisi,teknisi,kepala_cabang',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);
            $wo->update([
                'status' => $request->status,
                'progress' => $request->progress ?? $wo->progress,
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Update status Work Order: ' . $wo->nomor_wo . ' -> ' . $request->status);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status berhasil diperbarui.'
                ]);
            }

            return redirect()->back()->with('success', 'Status berhasil diperbarui.');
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

    public function updateBarangQty(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'barang_id' => 'required|array',
            'barang_id.*' => 'required|exists:master_barangs,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:0',
        ], [
            'barang_id.*.exists' => 'Barang tidak valid',
            'jumlah.*.integer' => 'Jumlah harus berupa angka',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);

            foreach ($request->barang_id as $index => $barangId) {
                WorkOrderSurveiBarang::where('workorder_survei_id', $wo->id)
                    ->where('barang_id', $barangId)
                    ->update([
                        'jumlah' => $request->jumlah[$index] ?? 0,
                        'updated_by' => auth()->user()->name,
                    ]);
            }

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Mengubah qty barang Work Order: ' . $wo->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Qty barang berhasil diperbarui.'
                ]);
            }

            return redirect()->back()->with('success', 'Qty barang berhasil diperbarui.');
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

    public function addLampiran(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'noc_lampiran_jenis' => 'nullable|array',
            'noc_lampiran_jenis.*' => 'nullable|string|max:255',
            'noc_lampiran_file' => 'nullable|array',
            'noc_lampiran_file.*' => 'nullable|file|max:10240',
            'noc_lampiran_keterangan' => 'nullable|array',
            'noc_lampiran_keterangan.*' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $wo = WorkOrderSurvei::findOrFail($id);

            if ($request->has('noc_lampiran_jenis')) {
                foreach ($request->noc_lampiran_jenis as $index => $jenis) {
                    if (empty($jenis)) continue;

                    if ($request->hasFile("noc_lampiran_file.{$index}")) {
                        $files = $request->file("noc_lampiran_file.{$index}");
                        if (is_array($files)) {
                            foreach ($files as $fileItem) {
                                $filePath = $fileItem->store('wo_survei/lampiran', 'public');
                                WorkOrderSurveiLampiran::create([
                                    'workorder_survei_id' => $wo->id,
                                    'jenis_lampiran' => $jenis,
                                    'file' => $filePath,
                                    'keterangan' => $request->noc_lampiran_keterangan[$index] ?? null,
                                    'source' => 'noc',
                                ]);
                            }
                        } else {
                            $filePath = $files->store('wo_survei/lampiran', 'public');
                            WorkOrderSurveiLampiran::create([
                                'workorder_survei_id' => $wo->id,
                                'jenis_lampiran' => $jenis,
                                'file' => $filePath,
                                'keterangan' => $request->noc_lampiran_keterangan[$index] ?? null,
                                'source' => 'noc',
                            ]);
                        }
                    } else {
                        WorkOrderSurveiLampiran::create([
                            'workorder_survei_id' => $wo->id,
                            'jenis_lampiran' => $jenis,
                            'file' => null,
                            'keterangan' => $request->noc_lampiran_keterangan[$index] ?? null,
                            'source' => 'noc',
                        ]);
                    }
                }
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Lampiran berhasil ditambahkan.']);
            }
            return redirect()->back()->with('success', 'Lampiran berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function addBarang(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'barang_id' => 'required|exists:master_barangs,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'barang_id.required' => 'Barang wajib dipilih',
            'barang_id.exists' => 'Barang tidak valid',
            'jumlah.required' => 'Jumlah wajib diisi',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $wo = WorkOrderSurvei::findOrFail($id);

            WorkOrderSurveiBarang::create([
                'workorder_survei_id' => $wo->id,
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan ?? null,
                'created_by' => auth()->user()->name,
            ]);

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Barang berhasil ditambahkan.']);
            }
            return redirect()->back()->with('success', 'Barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function deleteBarang(Request $request, $id, $barangId)
    {
        try {
            $wo = WorkOrderSurvei::findOrFail($id);
            WorkOrderSurveiBarang::where('workorder_survei_id', $wo->id)->where('id', $barangId)->delete();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Barang berhasil dihapus.']);
            }
            return redirect()->back()->with('success', 'Barang berhasil dihapus.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function konfirmasiNoc(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);

            $wo->update([
                'status' => 'menunggu_konfirmasi_kepala_cabang',
                'progress' => 'kepala_cabang',
                'catatan_noc' => $request->catatan_noc ?? null,
                'updated_by' => auth()->id(),
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Konfirmasi NOC Work Order: ' . $wo->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Berhasil dikonfirmasi NOC.'
                ]);
            }

            return redirect()->back()->with('success', 'Berhasil dikonfirmasi NOC.');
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

    public function approved(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::with('barangs.barang')->findOrFail($id);
            $alreadyApproved = $wo->status === 'selesai';

            $wo->update([
                'status' => 'selesai',
                'updated_by' => auth()->id(),
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Approve Work Order: ' . $wo->nomor_wo);
            }

            $proposal = null;

            if (!$alreadyApproved) {
                $proposal = $this->createProposalFromWorkOrder($wo);
            }

            DB::commit();

            $message = 'Work Order berhasil di-approve.';

            if ($proposal) {
                $message .= ' Proposal Teknis berhasil dibuat otomatis.';
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }

            return redirect()->back()->with('success', $message);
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

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $wo = WorkOrderSurvei::findOrFail($id);
            $nomor = $wo->nomor_wo;

            if ($wo->file && Storage::disk('public')->exists($wo->file)) {
                Storage::disk('public')->delete($wo->file);
            }

            foreach ($wo->lampirans as $lampiran) {
                if ($lampiran->file && Storage::disk('public')->exists($lampiran->file)) {
                    Storage::disk('public')->delete($lampiran->file);
                }
            }

            $wo->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus Work Order Survei: ' . $nomor);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Work Order Survei berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus Work Order Survei.'
            ], 500);
        }
    }

    /**
     * Buat Proposal Teknis otomatis dari data Work Order Survei yang sudah di-approve:
     * barang hasil survei jadi item cost (harga masih 0, diisi manual saat review),
     * service yang dipilih pelanggan jadi service cost.
     */
    private function createProposalFromWorkOrder(WorkOrderSurvei $wo): ProposalTeknis
    {
        $proposal = ProposalTeknis::create([
            'pelanggan_corporate_id' => $wo->pelanggan_id,
            'tanggal_dibuat' => now()->toDateString(),
            'status' => 'Review Admin',
        ]);

        PelangganCorporate::where('id', $wo->pelanggan_id)->update([
            'status_progress' => 'Pembuatan Proposal Teknis',
        ]);

        foreach ($wo->barangs as $barang) {
            ProposalItemCost::create([
                'proposal_teknis_id' => $proposal->id,
                'nama_barang' => optional($barang->barang)->nama_barang,
                'harga' => 0,
                'ppn' => 0,
                'qty' => $barang->jumlah,
                'subtotal' => 0,
            ]);
        }

        $services = DB::table('pelanggan_corporate_services')
            ->where('pelanggan_id', $wo->pelanggan_id)
            ->get();

        foreach ($services as $service) {
            $ppnPercent = $service->ppn ? 11 : 0;
            $harga = $service->harga ?? 0;

            ProposalServiceCost::create([
                'proposal_teknis_id' => $proposal->id,
                'corporate_service_id' => $service->corporate_service_id,
                'deskripsi' => $service->deskripsi,
                'vendor' => $service->vendor,
                'harga' => $harga,
                'unit' => $service->unit,
                'ppn' => $ppnPercent,
                'total_harga' => $harga + ($harga * $ppnPercent / 100),
                'pembayaran' => $service->pembayaran ?? 'C',
            ]);
        }

        if (function_exists('activity')) {
            activity()
                ->performedOn($proposal)
                ->causedBy(auth()->user())
                ->log('Membuat Proposal Teknis otomatis dari Work Order Survei: ' . $wo->nomor_wo);
        }

        return $proposal;
    }

    private function generateNomorWo()
    {
        $year = date('Y');
        $lastWo = WorkOrderSurvei::where('nomor_wo', 'like', "WO/S/FBT/{$year}-%")
            ->orderBy('nomor_wo', 'desc')
            ->first();

        if ($lastWo) {
            preg_match('/(\d+)$/', $lastWo->nomor_wo, $matches);
            $nextNum = intval($matches[1]) + 1;
        } else {
            $nextNum = 1;
        }

        return 'WO/S/FBT/' . $year . '-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    private function getStatusBadge($status)
    {
        $classes = [
            'menunggu_penunjukan_teknisi' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
            'menunggu_teknisi' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
            'menunggu_noc' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
            'menunggu_konfirmasi_kepala_cabang' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300',
            'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
        ];

        $labels = [
            'menunggu_penunjukan_teknisi' => 'Menunggu Penunjukan Teknisi',
            'menunggu_teknisi' => 'Menunggu Teknisi',
            'menunggu_noc' => 'Menunggu NOC',
            'menunggu_konfirmasi_kepala_cabang' => 'Menunggu Konfirmasi Kepala Cabang',
            'selesai' => 'Selesai',
        ];

        $class = $classes[$status] ?? 'bg-gray-100 text-gray-800';
        $label = $labels[$status] ?? $status;

        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . $class . '">' . $label . '</span>';
    }

    private function getProgressBadge($progress)
    {
        if (empty($progress)) return '-';

        $classes = [
            'ss_teknisi' => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-300',
            'teknisi' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-300',
            'kepala_cabang' => 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-300',
        ];

        $labels = [
            'ss_teknisi' => 'SS Teknisi',
            'teknisi' => 'Teknisi',
            'kepala_cabang' => 'Kepala Cabang',
        ];

        $class = $classes[$progress] ?? 'bg-gray-100 text-gray-800';
        $label = $labels[$progress] ?? $progress;

        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . $class . '">' . $label . '</span>';
    }
}
