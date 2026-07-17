<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\ProposalServiceCost;
use App\Models\ProposalItemCost;
use App\Models\WorkOrderSurvei;
use App\Models\PelangganCorporate;
use App\Models\PelangganCorporateService;
use App\Models\Barang;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProposalController extends Controller
{
    public function index()
    {
        try {
            return view('proposal.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData()
    {
        try {
            $proposals = Proposal::with(['workOrderSurvei', 'pelanggan'])
                ->select('proposals.*');

            return DataTables::of($proposals)
                ->addIndexColumn()
                ->addColumn('nomor_wo', function ($row) {
                    return $row->workOrderSurvei ? $row->workOrderSurvei->nomor_wo : '-';
                })
                ->addColumn('pelanggan_nama', function ($row) {
                    return $row->pelanggan ? $row->pelanggan->nama_corporate : '-';
                })
                ->addColumn('tanggal_dibuat', function ($row) {
                    return \Carbon\Carbon::parse($row->tanggal_dibuat)->format('d/m/Y');
                })
                ->addColumn('masa_berlaku', function ($row) {
                    return \Carbon\Carbon::parse($row->masa_berlaku)->format('d/m/Y');
                })
                ->addColumn('status_label', function ($row) {
                    return $this->getStatusBadge($row->status);
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    $btn .= '<a href="' . route('proposal.show', $row->id) . '" class="text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Lihat">';
                    $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>';
                    $btn .= '</a>';
                    $btn .= '<button onclick="deleteProposal(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors tooltip" data-tip="Hapus">';
                    $btn .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>';
                    $btn .= '</button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['nomor_wo', 'pelanggan_nama', 'status_label', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            $surveis = WorkOrderSurvei::with('pelanggan')->orderBy('nomor_wo', 'desc')->get();
            return view('proposal.create', compact('surveis'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'wo_survei_id' => 'required|exists:workorder_surveis,id',
            'tanggal_dibuat' => 'required|date',
            'masa_berlaku' => 'required|date|after_or_equal:tanggal_dibuat',
            'catatan' => 'nullable|string',
            'service_pelanggan_id' => 'nullable|array',
            'service_pelanggan_id.*' => 'nullable|exists:pelanggan_corporate_services,id',
            'service_harga' => 'nullable|array',
            'service_harga.*' => 'nullable|numeric|min:0',
            'service_total' => 'nullable|array',
            'service_total.*' => 'nullable|numeric|min:0',
        ], [
            'wo_survei_id.required' => 'Survey WO wajib dipilih',
            'wo_survei_id.exists' => 'Survey WO tidak valid',
            'tanggal_dibuat.required' => 'Tanggal dibuat wajib diisi',
            'tanggal_dibuat.date' => 'Format tanggal tidak valid',
            'masa_berlaku.required' => 'Masa berlaku wajib diisi',
            'masa_berlaku.after_or_equal' => 'Masa berlaku harus setelah atau sama dengan tanggal dibuat',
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

            $wo = WorkOrderSurvei::findOrFail($request->wo_survei_id);

            $proposal = Proposal::create([
                'wo_survei_id' => $request->wo_survei_id,
                'pelanggan_id' => $wo->pelanggan_id,
                'tanggal_dibuat' => $request->tanggal_dibuat,
                'masa_berlaku' => $request->masa_berlaku,
                'status' => 'review',
                'catatan' => $request->catatan,
            ]);

            if ($request->has('service_pelanggan_id')) {
                foreach ($request->service_pelanggan_id as $index => $pelangganServiceId) {
                    if (empty($pelangganServiceId)) continue;

                    $pelangganService = PelangganCorporateService::find($pelangganServiceId);
                    if (!$pelangganService) continue;

                    ProposalServiceCost::create([
                        'proposal_id' => $proposal->id,
                        'pelanggan_service_id' => $pelangganServiceId,
                        'deskripsi' => $pelangganService->deskripsi,
                        'harga' => $request->service_harga[$index] ?? $pelangganService->harga ?? 0,
                        'unit' => $pelangganService->unit,
                        'ppn' => $pelangganService->ppn ?? false,
                        'total_harga' => $request->service_total[$index] ?? $pelangganService->total_harga ?? 0,
                    ]);
                }
            }

            if (function_exists('activity')) {
                activity()
                    ->performedOn($proposal)
                    ->causedBy(auth()->user())
                    ->log('Membuat Proposal Teknisi: ' . $proposal->wo_survei->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Proposal berhasil disimpan.',
                    'redirect' => route('proposal.create_barang', $proposal->id)
                ]);
            }

            return redirect()->route('proposal.create_barang', $proposal->id)->with('success', 'Proposal berhasil disimpan.');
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

    public function createBarang($id)
    {
        try {
            $proposal = Proposal::with(['workOrderSurvei.barangs.barang', 'serviceCosts.pelangganService', 'pelanggan'])->findOrFail($id);
            $barangs = Barang::orderBy('nama_barang')->get();
            return view('proposal.create_barang', compact('proposal', 'barangs'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function storeBarang(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:master_barangs,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'harga' => 'required|array|min:1',
            'harga.*' => 'required|numeric|min:0',
        ], [
            'barang_id.required' => 'Harap pilih minimal satu barang.',
            'barang_id.*.required' => 'Nama barang wajib dipilih.',
            'barang_id.*.exists' => 'Barang tidak valid.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.*.required' => 'Jumlah barang wajib diisi.',
            'jumlah.*.integer' => 'Jumlah harus berupa angka.',
            'jumlah.*.min' => 'Jumlah barang harus lebih besar dari 0.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.*.required' => 'Harga wajib diisi.',
            'harga.*.numeric' => 'Harga harus berupa angka.',
            'harga.*.min' => 'Harga tidak boleh kurang dari 0.',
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

            $proposal = Proposal::findOrFail($id);
            $proposal->itemCosts()->delete();

            if ($request->has('barang_id')) {
                foreach ($request->barang_id as $index => $barangId) {
                    if (empty($barangId)) continue;

                    $jumlah = $request->jumlah[$index] ?? 0;
                    $harga = $request->harga[$index] ?? 0;
                    $subtotal = $jumlah * $harga;

                    ProposalItemCost::create([
                        'proposal_id' => $proposal->id,
                        'barang_id' => $barangId,
                        'jumlah' => $jumlah,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ]);
                }
            }

            if (function_exists('activity')) {
                activity()
                    ->performedOn($proposal)
                    ->causedBy(auth()->user())
                    ->log('Menambahkan item barang ke Proposal: ' . $proposal->wo_survei->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Proposal berhasil disimpan.',
                    'redirect' => route('proposal.show', $proposal->id)
                ]);
            }

            return redirect()->route('proposal.show', $proposal->id)->with('success', 'Proposal berhasil disimpan.');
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
            $proposal = Proposal::with([
                'workOrderSurvei',
                'pelanggan',
                'serviceCosts.pelangganService.serviceCorporate',
                'itemCosts.barang'
            ])->findOrFail($id);
            return view('proposal.show', compact('proposal'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $proposal = Proposal::with(['workOrderSurvei', 'pelanggan', 'serviceCosts', 'itemCosts'])->findOrFail($id);
            $surveis = WorkOrderSurvei::with('pelanggan')->orderBy('nomor_wo', 'desc')->get();
            return view('proposal.create', compact('proposal', 'surveis'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'tanggal_dibuat' => 'required|date',
            'masa_berlaku' => 'required|date|after_or_equal:tanggal_dibuat',
            'catatan' => 'nullable|string',
        ], [
            'tanggal_dibuat.required' => 'Tanggal dibuat wajib diisi',
            'masa_berlaku.required' => 'Masa berlaku wajib diisi',
            'masa_berlaku.after_or_equal' => 'Masa berlaku harus setelah atau sama dengan tanggal dibuat',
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

            $proposal = Proposal::findOrFail($id);
            $proposal->update([
                'tanggal_dibuat' => $request->tanggal_dibuat,
                'masa_berlaku' => $request->masa_berlaku,
                'catatan' => $request->catatan,
            ]);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($proposal)
                    ->causedBy(auth()->user())
                    ->log('Mengubah Proposal: ' . $proposal->wo_survei->nomor_wo);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Proposal berhasil diperbarui.'
                ]);
            }

            return redirect()->route('proposal.show', $id)->with('success', 'Proposal berhasil diperbarui.');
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

            $proposal = Proposal::findOrFail($id);
            $nomor = $proposal->wo_survei->nomor_wo ?? '-';
            $proposal->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus Proposal: ' . $nomor);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Proposal berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus proposal.'
            ], 500);
        }
    }

    public function getSurveyData($id)
    {
        try {
            $wo = WorkOrderSurvei::with(['pelanggan', 'barangs.barang'])->findOrFail($id);
            $services = PelangganCorporateService::with('serviceCorporate')
                ->where('pelanggan_corporate_id', $wo->pelanggan_id)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'pelanggan_nama' => $wo->pelanggan->nama_corporate ?? '-',
                    'pelanggan_email' => $wo->pelanggan->email_corporate ?? '-',
                    'services' => $services->map(function ($s) {
                        return [
                            'id' => $s->id,
                            'deskripsi' => $s->deskripsi ?? $s->serviceCorporate->nama ?? '-',
                            'vendor' => $s->vendor ?? '-',
                            'harga' => $s->harga ?? 0,
                            'unit' => $s->unit ?? '-',
                            'ppn' => $s->ppn ?? false,
                            'total_harga' => $s->total_harga ?? 0,
                        ];
                    }),
                    'barangs' => $wo->barangs->map(function ($b) {
                        return [
                            'barang_id' => $b->barang_id,
                            'nama_barang' => $b->barang->nama_barang ?? '-',
                            'jumlah' => $b->jumlah,
                        ];
                    }),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getStatusBadge($status)
    {
        $classes = [
            'review' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
            'approved' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
            'rejected' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
        ];

        $labels = [
            'review' => 'Review',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ];

        $class = $classes[$status] ?? 'bg-gray-100 text-gray-800';
        $label = $labels[$status] ?? $status;

        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . $class . '">' . $label . '</span>';
    }
}
