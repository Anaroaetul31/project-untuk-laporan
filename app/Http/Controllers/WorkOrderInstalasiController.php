<?php

namespace App\Http\Controllers;

use App\Models\WorkOrderInstalasi;
use App\Models\WorkOrderInstalasiLampiran;
use App\Models\WorkOrderProposal;
use App\Models\BeritaAcaraInstalasi;
use App\Models\PelangganCorporate;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class WorkOrderInstalasiController extends Controller
{
    public function index()
    {
        try {
            $pelanggans = PelangganCorporate::whereHas('workOrderSurvei', function($q) {
                $q->where('status', 'selesai')->whereHas('barangs', function($q2) {
                    $q2->where('status_alokasi', 'dialokasikan');
                });
            })->whereDoesntHave('workOrderSurvei', function($q) {
                $q->where('status', 'selesai')->whereHas('barangs', function($q2) {
                    $q2->where('status_alokasi', 'menunggu');
                });
            })->whereDoesntHave('workOrderInstalasi', function($q) {
                $q->where('status', '!=', 'selesai');
            })->orderBy('nama_corporate')->get();
            $pegawais = Pegawai::where('is_active', true)->orderBy('nama')->get();
            $statistics = $this->getStatistics();
            return view('wo_instalasi.index', compact('pelanggans', 'pegawais', 'statistics'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    private function getStatistics()
    {
        $total = WorkOrderInstalasi::count();

        $menungguTeknisi = WorkOrderInstalasi::where(function ($q) {
            $q->where('status', 'menunggu_teknisi')
              ->orWhere(function ($q2) {
                  $q2->where('status', 'draft')
                     ->where(function ($q3) {
                         $q3->whereNull('teknisi_1')->orWhereNull('jam_mulai');
                     });
              });
        })->count();

        $prosesTeknisi = WorkOrderInstalasi::whereIn('status', [
            'proses_teknisi', 'menunggu_teknisi_isi_dokumen', 'menunggu_hasil_tes'
        ])->count();

        $menungguNoc = WorkOrderInstalasi::where('status', 'menunggu_noc')->count();

        $menungguKacab = WorkOrderInstalasi::whereIn('status', [
            'menunggu_ttd', 'menunggu_kacab', 'menunggu_konfirmasi_kacab'
        ])->count();

        $selesai = WorkOrderInstalasi::where('status', 'selesai')->count();

        return [
            'total' => $total,
            'menunggu_teknisi' => $menungguTeknisi,
            'proses_teknisi' => $prosesTeknisi,
            'menunggu_noc' => $menungguNoc,
            'menunggu_kacab' => $menungguKacab,
            'selesai' => $selesai,
        ];
    }

    public function getData(Request $request)
    {
        try {
            $status = $request->get('status');

            $wo = WorkOrderInstalasi::with(['pelanggan', 'teknisi', 'workOrderProposal', 'beritaAcara'])
                ->select('workorder_instalasis.*');

            if ($status && $status !== 'all') {
                if ($status === 'menunggu_teknisi') {
                    $wo->where(function ($q) {
                        $q->where('status', 'menunggu_teknisi')
                          ->orWhere(function ($q2) {
                              $q2->where('status', 'draft')
                                 ->where(function ($q3) {
                                     $q3->whereNull('teknisi_1')->orWhereNull('jam_mulai');
                                 });
                          });
                    });
                } elseif ($status === 'proses_teknisi') {
                    $wo->whereIn('status', ['proses_teknisi', 'menunggu_teknisi_isi_dokumen', 'menunggu_hasil_tes']);
                } elseif ($status === 'menunggu_kacab') {
                    $wo->whereIn('status', ['menunggu_ttd', 'menunggu_kacab', 'menunggu_konfirmasi_kacab']);
                } else {
                    $wo->where('status', $status);
                }
            }

            return DataTables::of($wo)
                ->addIndexColumn()
                ->addColumn('pelanggan_nama', function ($row) {
                    return $row->pelanggan ? $row->pelanggan->nama_corporate : '-';
                })
                ->addColumn('teknisi_nama', function ($row) {
                    return $row->teknisi ? $row->teknisi->nama : '-';
                })
                ->addColumn('status', function ($row) {
                    $classes = [
                        'menunggu_teknisi' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                        'menunggu_noc' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
                        'menunggu_hasil_tes' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-300',
                        'menunggu_ttd' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300',
                        'menunggu_kacab' => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-300',
                        'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                    ];

                    if ($row->status === 'draft') {
                        if (!$row->teknisi_1) {
                            $label = 'Menunggu penunjukkan teknisi';
                        } elseif (empty($row->jam_mulai)) {
                            $label = 'Menunggu Teknisi';
                        } else {
                            $label = 'Draft';
                        }
                        $class = $classes['menunggu_teknisi'];
                    } elseif ($row->status === 'menunggu_teknisi_isi_dokumen') {
                        $label = 'Menunggu Isi Dokumen';
                        $class = 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300';
                    } else {
                        $labels = [
                            'menunggu_noc' => 'Menunggu NOC',
                            'menunggu_hasil_tes' => 'Menunggu Hasil Tes',
                            'menunggu_ttd' => 'Menunggu Tanda Tangan',
                            'menunggu_kacab' => 'Menunggu Konfirmasi Kacab',
                            'selesai' => 'Selesai',
                        ];
                        $class = $classes[$row->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300';
                        $label = $labels[$row->status] ?? $row->status;
                    }

                    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . $class . '">' . $label . '</span>';
                })
                ->addColumn('action', function ($row) {
                    $showUrl = route('wo_instalasi.show', $row->id);
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    
                    // BA (Berita Acara) Icon Button
                    // if (in_array($row->status, ['menunggu_ttd', 'menunggu_kacab', 'selesai'])) {
                    if ($row->status === 'selesai') {
                        $baId = $row->beritaAcara->id ?? 0;
                        $btn .= '<button onclick="openBaPdf(' . $baId . ')" class="text-white font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" style="background-color: #8b5cf6;" title="Berita Acara">';
                        $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>';
                        $btn .= '</button>';
                    }

                    // Proposal Icon Button
                    $btn .= '<button onclick="openProposalPdf(' . $row->id . ')" class="text-white font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" style="background-color: #6366f1;" title="Proposal">';
                    $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>';
                    $btn .= '</button>';
                    
                    if ($row->status === 'selesai') {
                        // Nothing extra
                    }
                    elseif ($row->status === 'menunggu_kacab') {
                        $btn .= '<a href="' . $showUrl . '" class="text-white bg-cyan-500 hover:bg-cyan-600 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Review Kacab">';
                        $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                        $btn .= '</a>';
                    }
                    elseif ($row->status === 'menunggu_ttd') {
                        $proposal = $row->workOrderProposal;
                        $proposalId = $proposal->id ?? 0;
                        $proposalDone = $proposal && $proposal->status === 'selesai';

                        if (!$proposalDone) {
                            $nextRole = $proposal && $proposal->ttd_teknisi ? 'pelanggan' : 'teknisi';
                            $btn .= '<button onclick="openSignProposalModal(' . $row->id . ', ' . $proposalId . ', \'' . $nextRole . '\')" class="text-white bg-yellow-500 hover:bg-yellow-600 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Tanda Tangan Proposal">';
                            $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>';
                            $btn .= '</button>';
                        }
                    }
                    elseif ($row->status === 'menunggu_noc') {
                        $btn .= '<a href="' . $showUrl . '" class="text-white bg-accent hover:bg-accent/90 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Review NOC">';
                        $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                        $btn .= '</a>';
                    }
                    elseif ($row->status === 'menunggu_teknisi_isi_dokumen' || $row->status === 'menunggu_hasil_tes') {
                        $title = $row->status === 'menunggu_hasil_tes' ? 'Input Hasil Tes' : 'Isi Dokumen';
                        $btn .= '<a href="' . $showUrl . '" class="text-white bg-accent hover:bg-opacity-90 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="' . $title . '">';
                        $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>';
                        $btn .= '</a>';
                    }
                    else {
                        if (!$row->teknisi_1) {
                            $btn .= '<button onclick="openPilihTeknisiModal(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Pilih Teknisi">';
                            $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>';
                            $btn .= '</button>';
                        } elseif (empty($row->jam_mulai)) {
                            $btn .= '<button onclick="mulaiInstalasi(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Mulai">';
                            $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                            $btn .= '</button>';
                        } else {
                            $btn .= '<a href="' . $showUrl . '" class="text-white bg-accent hover:bg-opacity-90 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Isi Dokumen">';
                            $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>';
                            $btn .= '</a>';
                        }
                    }

                    // Detail
                    $btn .= '<a href="' . $showUrl . '" class="text-white bg-green-500 hover:bg-green-600 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Detail">';
                    $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>';
                    $btn .= '</a>';
                    
                    // Delete
                    $btn .= '<button onclick="deleteWo(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors" title="Hapus">';
                    $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>';
                    $btn .= '</button>';

                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['pelanggan_nama', 'teknisi_nama', 'status', 'action'])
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
        ], [
            'pelanggan_id.required' => 'Pelanggan wajib dipilih',
            'pelanggan_id.exists' => 'Pelanggan tidak valid',
            'tanggal.required' => 'Tanggal wajib diisi',
            'tanggal.date' => 'Format tanggal tidak valid',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $nomorWo = $this->generateNomorWo();

            $wo = WorkOrderInstalasi::create([
                'pelanggan_id' => $request->pelanggan_id,
                'nomor_wo' => $nomorWo,
                'tanggal' => $request->tanggal,
                'status' => 'draft',
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('Membuat Work Order Instalasi: ' . $wo->nomor_wo);

            $this->createWorkOrderProposal($wo);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Work Order Instalasi berhasil dibuat dengan nomor ' . $nomorWo]);
            }
            return redirect()->route('wo_instalasi.index')->with('success', 'Work Order Instalasi berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $wo = WorkOrderInstalasi::with(['pelanggan', 'teknisi', 'lampirans.creator', 'beritaAcara', 'workOrderProposal'])->findOrFail($id);
            $pegawais = Pegawai::where('is_active', true)->orderBy('nama')->get();
            return view('wo_instalasi.show', compact('wo', 'pegawais'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public static function autoCreateDraft($pelanggan_id)
    {
        $exists = \App\Models\WorkOrderInstalasi::where('pelanggan_id', $pelanggan_id)
            ->where('status', '!=', 'selesai')
            ->exists();
            
        if ($exists) return;

        $instance = new self();
        $nomorWo = $instance->generateNomorWo();

        $wo = \App\Models\WorkOrderInstalasi::create([
            'pelanggan_id' => $pelanggan_id,
            'nomor_wo' => $nomorWo,
            'tanggal' => date('Y-m-d'),
            'status' => 'draft',
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        activity()
            ->performedOn($wo)
            ->causedBy(auth()->user())
            ->log('Membuat Work Order Instalasi Otomatis (Alokasi Kebutuhan Barang): ' . $wo->nomor_wo);

        $instance->createWorkOrderProposal($wo);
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
                return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);
            $wo->update([
                'teknisi_1' => $request->teknisi_1,
                'teknisi_2' => $request->teknisi_2,
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('Memilih teknisi untuk Work Order Instalasi: ' . $wo->nomor_wo);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Teknisi berhasil ditunjuk.']);
            }
            return redirect()->route('wo_instalasi.index')->with('success', 'Teknisi berhasil ditunjuk.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function mulai($id)
    {
        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);

            if ($wo->status !== 'draft') {
                return response()->json([
                    'success' => false,
                    'message' => 'Work Order tidak dalam status draft.'
                ], 400);
            }

            if (!$wo->teknisi_1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Teknisi belum ditunjuk. Pilih teknisi terlebih dahulu.'
                ], 400);
            }

            if ($wo->jam_mulai) {
                return response()->json([
                    'success' => false,
                    'message' => 'Instalasi sudah dimulai.'
                ], 400);
            }

            $wo->update([
                'jam_mulai' => now()->format('H:i:s'),
                'status' => 'menunggu_teknisi_isi_dokumen',
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('Memulai instalasi Work Order: ' . $wo->nomor_wo);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Instalasi dimulai.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function storeLampiran(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'file.required' => 'File wajib dipilih',
            'file.max' => 'File maksimal 10MB',
            'file.mimes' => 'Format file harus JPG, PNG, PDF, DOC, atau DOCX',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);
            $filePath = $request->file('file')->store('wo_instalasi/lampiran', 'public');

            $lampiran = WorkOrderInstalasiLampiran::create([
                'workorder_instalasi_id' => $wo->id,
                'file' => $filePath,
                'keterangan' => $request->keterangan,
                'created_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('Menambahkan lampiran Work Order Instalasi: ' . $wo->nomor_wo);

            $ba = $wo->beritaAcara;

            if (!$ba) {
                $nomorBa = $this->generateNomorBa();
                $ba = BeritaAcaraInstalasi::create([
                    'work_order_id' => $wo->id,
                    'nomor_ba' => $nomorBa,
                    'status' => 'menunggu_ttd',
                    'created_by' => auth()->id(),
                ]);

                $pdfPath = $this->generatePdfBa($ba);
                $ba->update([
                    'pdf_path' => $pdfPath,
                    'generated_at' => now(),
                ]);

                activity()
                    ->performedOn($ba)
                    ->causedBy(auth()->user())
                    ->log('Membuat Berita Acara Instalasi: ' . $ba->nomor_ba);
            } else {
                $pdfPath = $this->generatePdfBa($ba);
                $ba->update([
                    'pdf_path' => $pdfPath,
                    'generated_at' => now(),
                ]);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lampiran berhasil diupload. Berita Acara diperbarui.',
                    'ba' => $ba
                ]);
            }
            return redirect()->back()->with('success', 'Lampiran berhasil diupload. Berita Acara diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function addLampiran(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'files' => 'nullable|array',
            'files.*' => 'nullable|array',
            'files.*.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string|max:255',
            'existing_files' => 'nullable|array',
            'existing_files.*' => 'nullable|string|max:500',
        ], [
            'files.*.*.max' => 'Masing-masing file maksimal 10MB',
            'files.*.*.mimes' => 'Format file harus JPG, PNG, PDF, DOC, atau DOCX',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);

            $keepFiles = $request->existing_files ?? [];

            foreach ($wo->lampirans as $lampiran) {
                if (!in_array($lampiran->file, $keepFiles)) {
                    if ($lampiran->file && Storage::disk('public')->exists($lampiran->file)) {
                        Storage::disk('public')->delete($lampiran->file);
                    }
                    $lampiran->delete();
                }
            }

            $newCount = 0;

            $allFiles = $request->file('files', []);
            if (!empty($allFiles) && is_array($allFiles)) {
                foreach ($allFiles as $rowIndex => $rowFiles) {
                    $catatan = $request->keterangan[$rowIndex] ?? null;
                    foreach ($rowFiles as $file) {
                        if ($file && $file->isValid()) {
                            $filePath = $file->store('wo_instalasi/lampiran', 'public');
                            WorkOrderInstalasiLampiran::create([
                                'workorder_instalasi_id' => $wo->id,
                                'file' => $filePath,
                                'keterangan' => $catatan,
                                'created_by' => auth()->id(),
                            ]);
                            $newCount++;
                        }
                    }
                }
            }

            if ($newCount > 0) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Menambahkan ' . $newCount . ' lampiran Work Order Instalasi: ' . $wo->nomor_wo);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Lampiran berhasil disimpan.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function deleteLampiran(Request $request, $id, $lampiranId)
    {
        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);
            $lampiran = WorkOrderInstalasiLampiran::where('workorder_instalasi_id', $wo->id)->findOrFail($lampiranId);

            if ($lampiran->file && Storage::disk('public')->exists($lampiran->file)) {
                Storage::disk('public')->delete($lampiran->file);
            }
            $lampiran->delete();

            $ba = $wo->beritaAcara;
            if ($ba) {
                $pdfPath = $this->generatePdfBa($ba);
                $ba->update(['pdf_path' => $pdfPath, 'generated_at' => now()]);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Lampiran berhasil dihapus.']);
            }
            return redirect()->back()->with('success', 'Lampiran berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function submitHasilTes(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'lampiran_file' => 'required|array|min:1',
            'lampiran_file.*' => 'required|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
            'lampiran_keterangan' => 'nullable|array',
            'lampiran_keterangan.*' => 'nullable|string|max:255',
        ], [
            'lampiran_file.required' => 'Minimal harus ada 1 lampiran hasil tes',
            'lampiran_file.min' => 'Minimal harus ada 1 lampiran hasil tes',
            'lampiran_file.*.required' => 'File lampiran tidak boleh kosong',
            'lampiran_file.*.max' => 'Masing-masing file maksimal 10MB',
            'lampiran_file.*.mimes' => 'Format file harus JPG, PNG, PDF, DOC, atau DOCX',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);

            if ($wo->status !== 'menunggu_hasil_tes') {
                return response()->json(['success' => false, 'message' => 'WO tidak dalam status menunggu hasil tes.'], 400);
            }

            $allFiles = $request->file('lampiran_file', []);
            foreach ($allFiles as $rowIndex => $file) {
                if ($file && $file->isValid()) {
                    $filePath = $file->store('wo_instalasi/lampiran', 'public');
                    $keterangan = $request->lampiran_keterangan[$rowIndex] ?? 'Hasil Tes Kecepatan / Lainnya';
                    if (empty(trim($keterangan))) {
                        $keterangan = 'Hasil Tes Kecepatan / Lainnya';
                    }
                    WorkOrderInstalasiLampiran::create([
                        'workorder_instalasi_id' => $wo->id,
                        'file' => $filePath,
                        'keterangan' => $keterangan,
                        'created_by' => auth()->id(),
                    ]);
                }
            }

            $wo->update([
                'status' => 'menunggu_kacab',
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('Teknisi submit hasil tes kecepatan untuk WO Instalasi: ' . $wo->nomor_wo);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Hasil tes berhasil disimpan. Menunggu konfirmasi Kepala Cabang.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function addLampiranNoc(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'lampiran_file' => 'nullable|array',
            'lampiran_file.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
            'lampiran_keterangan' => 'nullable|array',
            'lampiran_keterangan.*' => 'nullable|string|max:255',
        ], [
            'lampiran_file.*.max' => 'Masing-masing file maksimal 10MB',
            'lampiran_file.*.mimes' => 'Format file harus JPG, PNG, PDF, DOC, atau DOCX',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);

            $newCount = 0;

            $allFiles = $request->file('lampiran_file', []);
            if (!empty($allFiles) && is_array($allFiles)) {
                foreach ($allFiles as $rowIndex => $file) {
                    if ($file && $file->isValid()) {
                        $filePath = $file->store('wo_instalasi/lampiran', 'public');
                        WorkOrderInstalasiLampiran::create([
                            'workorder_instalasi_id' => $wo->id,
                            'file' => $filePath,
                            'keterangan' => $request->lampiran_keterangan[$rowIndex] ?? null,
                            'created_by' => auth()->id(),
                        ]);
                        $newCount++;
                    }
                }
            }

            if ($newCount > 0) {
                activity()
                    ->performedOn($wo)
                    ->causedBy(auth()->user())
                    ->log('Menambahkan ' . $newCount . ' lampiran oleh NOC untuk Work Order Instalasi: ' . $wo->nomor_wo);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Lampiran NOC berhasil ditambahkan.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function konfirmasiNoc(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'catatan_noc' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);

            if ($wo->status !== 'menunggu_noc') {
                return response()->json(['success' => false, 'message' => 'WO tidak dalam status menunggu review NOC.'], 400);
            }

            if (!$wo->jam_mulai) {
                return response()->json(['success' => false, 'message' => 'Instalasi belum dimulai.'], 400);
            }

            if (!$wo->jam_selesai) {
                return response()->json(['success' => false, 'message' => 'Instalasi belum selesai.'], 400);
            }

            $wo->update([
                'catatan_noc' => $request->catatan_noc,
                'status' => 'menunggu_hasil_tes',
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('NOC mengkonfirmasi Work Order Instalasi: ' . $wo->nomor_wo);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'NOC berhasil dikonfirmasi. Menunggu Teknisi upload hasil tes kecepatan.'
                ]);
            }

            return redirect()->back()->with('success', 'NOC berhasil dikonfirmasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function submitTandaTangan(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|in:teknisi,pelanggan',
            'ttd_type' => 'required|in:canvas,upload',
            'ttd_data' => 'required|string',
        ], [
            'role.required' => 'Role tanda tangan wajib dipilih',
            'ttd_type.required' => 'Tipe tanda tangan wajib dipilih',
            'ttd_data.required' => 'Tanda tangan wajib diisi',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);
            $ba = $wo->beritaAcara;

            if (!$ba) {
                return response()->json(['success' => false, 'message' => 'Berita Acara belum tersedia. Upload lampiran terlebih dahulu.'], 400);
            }

            if ($ba->status !== 'menunggu_ttd') {
                return response()->json(['success' => false, 'message' => 'Berita Acara sudah selesai ditandatangani'], 400);
            }

            if ($request->role === 'teknisi' && $ba->ttd_teknisi) {
                return response()->json(['success' => false, 'message' => 'Teknisi sudah menandatangani Berita Acara ini'], 400);
            }
            if ($request->role === 'pelanggan' && $ba->ttd_pelanggan) {
                return response()->json(['success' => false, 'message' => 'Pelanggan sudah menandatangani Berita Acara ini'], 400);
            }
            if ($request->role === 'pelanggan' && !$ba->ttd_teknisi) {
                return response()->json(['success' => false, 'message' => 'Teknisi harus menandatangani terlebih dahulu'], 400);
            }

            $ttdData = $request->ttd_data;

            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $ttdData));
            $fileName = 'ttd_' . $request->role . '_ba_' . $ba->id . '_' . time() . '.png';
            $filePath = 'wo_instalasi/ttd/' . $fileName;
            Storage::disk('public')->put($filePath, $imageData);
            $ttdData = $filePath;

            $updateData = [];
            if ($request->role === 'teknisi') {
                $updateData['ttd_teknisi'] = $ttdData;
                $updateData['ttd_teknisi_type'] = $request->ttd_type;
                $updateData['ttd_teknisi_at'] = now();
            } else {
                $updateData['ttd_pelanggan'] = $ttdData;
                $updateData['ttd_pelanggan_type'] = $request->ttd_type;
                $updateData['ttd_pelanggan_at'] = now();
            }

            $ba->update($updateData);

            if ($ba->ttd_teknisi && $ba->ttd_pelanggan) {
                $ba->update(['status' => 'selesai']);
                $wo->update(['status' => 'menunggu_kacab', 'updated_by' => auth()->id()]);
            }

            $pdfPath = $this->generatePdfBa($ba->fresh());
            $ba->update(['pdf_path' => $pdfPath]);

            activity()
                ->performedOn($ba)
                ->causedBy(auth()->user())
                ->log('Tanda tangan ' . $request->role . ' untuk Berita Acara: ' . $ba->nomor_ba);

            DB::commit();

            $message = 'Tanda tangan ' . ($request->role === 'teknisi' ? 'Teknisi' : 'Pelanggan') . ' berhasil disimpan.';
            if ($ba->fresh()->status === 'selesai') {
                $message .= ' Berita Acara selesai ditandatangani. WO Instalasi menunggu konfirmasi Kepala Cabang.';
            }

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function konfirmasiKacab(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);

            if ($wo->status !== 'menunggu_kacab') {
                return response()->json(['success' => false, 'message' => 'Status tidak valid atau belum menunggu konfirmasi.'], 400);
            }

            $wo->update([
                'status' => 'selesai',
                'updated_by' => auth()->id()
            ]);

            if ($wo->pelanggan) {
                $wo->pelanggan->update(['status_internet' => 'aktif']);
            }

            // Create or update BAA with draft or menunggu_ttd_pelanggan status (auto-pulling Teknisi TTD)
            $ttdTeknisi = $wo->teknisi->ttd ?? null;
            $status = $ttdTeknisi ? 'menunggu_ttd_pelanggan' : 'draft';

            $ba = $wo->beritaAcara;
            if (!$ba) {
                $nomorBa = $this->generateNomorBa();
                $ba = BeritaAcaraInstalasi::create([
                    'work_order_id' => $wo->id,
                    'nomor_ba'      => $nomorBa,
                    'status'        => $status,
                    'ttd_teknisi'   => $ttdTeknisi,
                    'ttd_teknisi_at'=> $ttdTeknisi ? now() : null,
                    'created_by'    => auth()->id(),
                ]);
            } else {
                $ba->update([
                    'status'        => $status,
                    'ttd_teknisi'   => $ttdTeknisi,
                    'ttd_teknisi_at'=> $ttdTeknisi ? now() : null,
                ]);
            }

            $pdfPath = $this->generatePdfBa($ba);
            $ba->update([
                'pdf_path'     => $pdfPath,
                'generated_at' => now(),
            ]);

            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('Kepala Cabang mengkonfirmasi Work Order Instalasi: ' . $wo->nomor_wo . '. Berita Acara ' . $nomorBa . ' dibuat.');

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Konfirmasi berhasil! Berita Acara telah dibuat dan siap untuk ditandatangani.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }

    }

    public function downloadPdf($id)
    {
        try {
            $ba = BeritaAcaraInstalasi::with('workOrder.pelanggan', 'workOrder.lampirans', 'workOrder.teknisi')->findOrFail($id);

            // Regenerate BA if not finished to reflect latest data
            if ($ba->status !== 'selesai' || !$ba->pdf_path || !Storage::disk('public')->exists($ba->pdf_path)) {
                $pdfPath = $this->generatePdfBa($ba);
                $ba->update(['pdf_path' => $pdfPath, 'generated_at' => now()]);
            }

            $safeFilename = 'BA_' . str_replace(['/', '\\'], '_', $ba->nomor_ba) . '.pdf';
            return Storage::disk('public')->download($ba->pdf_path, $safeFilename);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function selesai(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'catatan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);

            if (!in_array($wo->status, ['draft', 'menunggu_teknisi_isi_dokumen'])) {
                return response()->json(['success' => false, 'message' => 'WO ini sudah selesai'], 400);
            }

            if (!$wo->jam_mulai) {
                return response()->json(['success' => false, 'message' => 'Instalasi belum dimulai. Klik Mulai terlebih dahulu.'], 400);
            }

            if ($wo->lampirans()->count() === 0) {
                return response()->json(['success' => false, 'message' => 'Upload minimal 1 dokumen terlebih dahulu'], 400);
            }

            $wo->update([
                'jam_selesai' => now()->format('H:i:s'),
                'catatan' => $request->catatan,
                'status' => 'menunggu_noc',
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('Dokumen Work Order Instalasi disimpan, menunggu review NOC: ' . $wo->nomor_wo);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Dokumen berhasil disimpan. WO dikirim ke NOC untuk review.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);
            $nomor = $wo->nomor_wo;

            foreach ($wo->lampirans as $lampiran) {
                if ($lampiran->file && Storage::disk('public')->exists($lampiran->file)) {
                    Storage::disk('public')->delete($lampiran->file);
                }
            }

            $ba = $wo->beritaAcara;
            if ($ba) {
                if ($ba->pdf_path && Storage::disk('public')->exists($ba->pdf_path)) {
                    Storage::disk('public')->delete($ba->pdf_path);
                }
                foreach (['ttd_teknisi', 'ttd_pelanggan'] as $ttdField) {
                    if ($ba->$ttdField && Storage::disk('public')->exists($ba->$ttdField)) {
                        Storage::disk('public')->delete($ba->$ttdField);
                    }
                }
                $ba->delete();
            }

            $proposal = $wo->workOrderProposal;
            if ($proposal) {
                if ($proposal->pdf_path && Storage::disk('public')->exists($proposal->pdf_path)) {
                    Storage::disk('public')->delete($proposal->pdf_path);
                }
                foreach (['ttd_teknisi', 'ttd_pelanggan'] as $ttdField) {
                    if ($proposal->$ttdField && Storage::disk('public')->exists($proposal->$ttdField)) {
                        Storage::disk('public')->delete($proposal->$ttdField);
                    }
                }
                $proposal->delete();
            }

            $wo->delete();

            activity()
                ->causedBy(auth()->user())
                ->log('Menghapus Work Order Instalasi: ' . $nomor);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Work Order Instalasi berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menghapus Work Order Instalasi.'], 500);
        }
    }

    private function generatePdfBa(BeritaAcaraInstalasi $ba)
    {
        $wo = $ba->workOrder->load(['pelanggan', 'pelanggan.pics', 'lampirans', 'teknisi']);

        $pdf = Pdf::loadView('wo_instalasi.pdf', compact('ba', 'wo'));
        $pdf->setPaper('A4', 'portrait');

        $fileName = 'ba_instalasi/' . $ba->nomor_ba . '_' . time() . '.pdf';
        $filePath = 'wo_instalasi/' . $fileName;

        Storage::disk('public')->put($filePath, $pdf->output());

        return $filePath;
    }

    private function generateNomorWo()
    {
        $year = date('Y');
        $lastWo = WorkOrderInstalasi::where('nomor_wo', 'like', "WO/I/FBT/{$year}-%")
            ->orderBy('nomor_wo', 'desc')
            ->first();

        if ($lastWo) {
            preg_match('/(\d+)$/', $lastWo->nomor_wo, $matches);
            $nextNum = intval($matches[1]) + 1;
        } else {
            $nextNum = 1;
        }

        return 'WO/I/FBT/' . $year . '-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    private function generateNomorBa()
    {
        $year = date('Y');
        $lastBa = BeritaAcaraInstalasi::where('nomor_ba', 'like', "BA/I/FBT/{$year}-%")
            ->orderBy('nomor_ba', 'desc')
            ->first();

        if ($lastBa) {
            preg_match('/(\d+)$/', $lastBa->nomor_ba, $matches);
            $nextNum = intval($matches[1]) + 1;
        } else {
            $nextNum = 1;
        }

        return 'BA/I/FBT/' . $year . '-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    private function getStatusBadgeBa($status)
    {
        $classes = [
            'menunggu_ttd' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
            'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
        ];

        $labels = [
            'menunggu_ttd' => 'Menunggu TTD',
            'selesai' => 'Selesai',
        ];

        $class = $classes[$status] ?? 'bg-gray-100 text-gray-800';
        $label = $labels[$status] ?? $status;

        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . $class . '">' . $label . '</span>';
    }

    private function generateNomorProposal()
    {
        $year = date('Y');
        $lastProposal = WorkOrderProposal::where('nomor_proposal', 'like', "WO_FBT_{$year}-%")
            ->orderBy('nomor_proposal', 'desc')
            ->first();

        if ($lastProposal) {
            preg_match('/(\d+)$/', $lastProposal->nomor_proposal, $matches);
            $nextNum = intval($matches[1]) + 1;
        } else {
            $nextNum = 1;
        }

        return 'WO_FBT_' . $year . '-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    private function generatePdfProposal(WorkOrderProposal $proposal)
    {
        $wo = $proposal->workOrder->load(['pelanggan', 'lampirans', 'teknisi']);

        $pdf = Pdf::loadView('wo_instalasi.proposal_pdf', compact('proposal', 'wo'));
        $pdf->setPaper('A4', 'portrait');

        $fileName = 'proposal_wo/' . $proposal->nomor_proposal . '_' . time() . '.pdf';
        $filePath = 'wo_instalasi/' . $fileName;

        Storage::disk('public')->put($filePath, $pdf->output());

        return $filePath;
    }

    public function createWorkOrderProposal(WorkOrderInstalasi $wo)
    {
        $nomorProposal = $this->generateNomorProposal();

        $proposal = WorkOrderProposal::create([
            'work_order_id' => $wo->id,
            'nomor_proposal' => $nomorProposal,
            'status' => 'menunggu_ttd',
            'created_by' => auth()->id(),
        ]);

        $pdfPath = $this->generatePdfProposal($proposal);
        $proposal->update([
            'pdf_path' => $pdfPath,
            'generated_at' => now(),
        ]);

        activity()
            ->performedOn($proposal)
            ->causedBy(auth()->user())
            ->log('WorkOrderProposal dibuat: ' . $nomorProposal);

        return $proposal;
    }

    public function signProposal(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'proposal_id' => 'required|exists:work_order_proposals,id',
            'role' => 'required|in:teknisi,pelanggan',
            'ttd_type' => 'required|in:canvas,upload',
            'ttd_data' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $wo = WorkOrderInstalasi::findOrFail($id);
            $proposal = WorkOrderProposal::findOrFail($request->proposal_id);

            if ($proposal->work_order_id !== $wo->id) {
                return response()->json(['success' => false, 'message' => 'Proposal tidak sesuai dengan WO'], 400);
            }

            if ($proposal->status !== 'menunggu_ttd') {
                return response()->json(['success' => false, 'message' => 'Proposal sudah selesai ditandatangani'], 400);
            }

            if ($request->role === 'teknisi' && $proposal->ttd_teknisi) {
                return response()->json(['success' => false, 'message' => 'Teknisi sudah menandatangani proposal ini'], 400);
            }
            if ($request->role === 'pelanggan' && $proposal->ttd_pelanggan) {
                return response()->json(['success' => false, 'message' => 'Pelanggan sudah menandatangani proposal ini'], 400);
            }
            if ($request->role === 'pelanggan' && !$proposal->ttd_teknisi) {
                return response()->json(['success' => false, 'message' => 'Teknisi harus menandatangani terlebih dahulu'], 400);
            }

            $ttdData = $request->ttd_data;

            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $ttdData));
            $fileName = 'ttd_' . $request->role . '_proposal_' . $proposal->id . '_' . time() . '.png';
            $filePath = 'wo_instalasi/ttd/' . $fileName;
            Storage::disk('public')->put($filePath, $imageData);
            $ttdData = $filePath;

            $updateData = [];
            if ($request->role === 'teknisi') {
                $updateData['ttd_teknisi'] = $ttdData;
                $updateData['ttd_teknisi_type'] = $request->ttd_type;
                $updateData['ttd_teknisi_at'] = now();
            } else {
                $updateData['ttd_pelanggan'] = $ttdData;
                $updateData['ttd_pelanggan_type'] = $request->ttd_type;
                $updateData['ttd_pelanggan_at'] = now();
            }

            $proposal->update($updateData);

            if ($proposal->ttd_teknisi && $proposal->ttd_pelanggan) {
                $proposal->update(['status' => 'selesai']);
                $wo->update(['status' => 'menunggu_kacab', 'updated_by' => auth()->id()]);
            }

            $pdfPath = $this->generatePdfProposal($proposal->fresh());
            $proposal->update(['pdf_path' => $pdfPath]);

            activity()
                ->performedOn($proposal)
                ->causedBy(auth()->user())
                ->log('Tanda tangan ' . $request->role . ' untuk WorkOrderProposal: ' . $proposal->nomor_proposal);

            DB::commit();

            $message = 'Tanda tangan ' . ($request->role === 'teknisi' ? 'Teknisi' : 'Pelanggan') . ' berhasil disimpan.';
            if ($proposal->fresh()->status === 'selesai') {
                $message .= ' Proposal selesai ditandatangani. WO Instalasi menunggu konfirmasi Kepala Cabang.';
            }

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function downloadProposalPdf($id)
    {
        try {
            $wo = WorkOrderInstalasi::findOrFail($id);
            $proposal = $wo->workOrderProposal;

            if (!$proposal) {
                return redirect()->back()->with('error', 'Proposal belum tersedia');
            }

            // Always regenerate PDF if not finished to reflect current data (e.g. newly selected teknisi)
            if ($proposal->status !== 'selesai' || !$proposal->pdf_path || !Storage::disk('public')->exists($proposal->pdf_path)) {
                $pdfPath = $this->generatePdfProposal($proposal);
                $proposal->update(['pdf_path' => $pdfPath, 'generated_at' => now()]);
            }

            $safeFilename = 'Proposal_' . str_replace(['/', '\\'], '_', $proposal->nomor_proposal) . '.pdf';
            return response()->file(storage_path('app/public/' . $proposal->pdf_path), [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $safeFilename . '"',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
