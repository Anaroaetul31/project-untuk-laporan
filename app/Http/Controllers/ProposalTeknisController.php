<?php

namespace App\Http\Controllers;

use App\Models\ProposalTeknis;
use App\Models\ProposalServiceCost;
use App\Models\ProposalItemCost;
use App\Models\PelangganCorporate;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProposalTeknisController extends Controller
{
    public function index()
    {
        return view('proposal-teknis.index');
    }

    public function getData()
    {
        $proposals = ProposalTeknis::leftJoin('pelanggan_corporates', 'proposal_teknis.pelanggan_corporate_id', '=', 'pelanggan_corporates.id')
            ->select([
                'proposal_teknis.id', 
                'proposal_teknis.pelanggan_corporate_id', 
                'proposal_teknis.tanggal_dibuat', 
                'proposal_teknis.masa_berlaku', 
                'proposal_teknis.status',
                'pelanggan_corporates.kode_pelanggan_corporate',
                'pelanggan_corporates.nama_corporate'
            ]);

        return DataTables::of($proposals)
            ->addIndexColumn()
            ->addColumn('survey_id', function ($row) {
                return $row->kode_pelanggan_corporate ? $row->kode_pelanggan_corporate : '-';
            })
            ->addColumn('nama_pelanggan', function ($row) {
                return $row->nama_corporate ? $row->nama_corporate : '-';
            })
            ->addColumn('status', function ($row) {
                if ($row->status == 'Review Admin') {
                    return '<span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-xs font-medium">Review Admin</span>';
                } else if ($row->status == 'Review Finance') {
                    return '<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-medium">Review Finance</span>';
                } else if ($row->status == 'Menunggu Kepala Cabang') {
                    return '<span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs font-medium">Menunggu Kepala Cabang</span>';
                } else if ($row->status == 'Approved') {
                    return '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">Disetujui</span>';
                } else {
                    return '<span class="px-2 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-medium">Tidak Disetujui</span>';
                }
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="flex items-center justify-center gap-2">';
                $btn .= '<a href="' . route('proposal-teknis.edit', $row->id) . '" style="background-color: #14b8a6; color: white;" class="hover:opacity-80 focus:ring-4 focus:ring-teal-200 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-opacity tooltip" data-tip="Update / Forward Proposal">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                        </a>';
                $btn .= '<a href="' . route('proposal-teknis.show', $row->id) . '" class="text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-200 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:focus:ring-yellow-900 transition-colors tooltip" data-tip="Detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </a>';

                $btn .= '<button type="button" onclick="deleteProposal(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 transition-colors tooltip" data-tip="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>';
                $btn .= '</div>';
                return $btn;
            })
            ->filterColumn('survey_id', function($query, $keyword) {
                $query->where('pelanggan_corporates.kode_pelanggan_corporate', 'like', "%{$keyword}%");
            })
            ->filterColumn('nama_pelanggan', function($query, $keyword) {
                $query->where('pelanggan_corporates.nama_corporate', 'like', "%{$keyword}%");
            })
            ->orderColumn('survey_id', 'pelanggan_corporates.kode_pelanggan_corporate $1')
            ->orderColumn('nama_pelanggan', 'pelanggan_corporates.nama_corporate $1')
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function create()
    {
        // For 'Survey ID', we take Pelanggan Corporate that might have a survey status or just all
        $surveys = \App\Models\PelangganCorporate::all();
        $vendors = \App\Models\Vendor::all();
        return view('proposal-teknis.create', compact('surveys', 'vendors'));
    }

    public function show($id)
    {
        $proposal = ProposalTeknis::with(['pelangganCorporate', 'serviceCosts', 'itemCosts'])->findOrFail($id);
        $activities = \Spatie\Activitylog\Models\Activity::where('subject_type', ProposalTeknis::class)
            ->where('subject_id', $proposal->id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('proposal-teknis.show', compact('proposal', 'activities'));
    }

    public function getSurveyDetail($id)
    {
        $pelanggan = \App\Models\PelangganCorporate::find($id);
        
        if (!$pelanggan) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }

        // We assume 'services' relation exists in PelangganCorporate or we fetch directly from DB
        $services = DB::table('pelanggan_corporate_services')
            ->leftJoin('master_services', 'pelanggan_corporate_services.corporate_service_id', '=', 'master_services.id')
            ->where('pelanggan_id', $id)
            ->select('pelanggan_corporate_services.*', 'master_services.nama_service')
            ->get();

        // Get items/barangs from corresponding WorkOrderSurvei
        $wo = \App\Models\WorkOrderSurvei::where('pelanggan_id', $id)->first();
        $items = [];
        if ($wo) {
            $items = DB::table('workorder_survei_barangs')
                ->join('master_barangs', 'workorder_survei_barangs.barang_id', '=', 'master_barangs.id')
                ->where('workorder_survei_id', $wo->id)
                ->select('workorder_survei_barangs.jumlah', 'master_barangs.nama_barang')
                ->get();
        }

        return response()->json([
            'nama_corporate' => $pelanggan->nama_corporate,
            'email_corporate' => $pelanggan->email_corporate,
            'services' => $services,
            'items' => $items
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pelanggan_corporate_id' => 'required|exists:pelanggan_corporates,id',
            'tanggal_dibuat' => 'required|date',
            'masa_berlaku' => 'required|integer|min:1',
            'estimasi_installasi' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $proposal = ProposalTeknis::create([
                'pelanggan_corporate_id' => $request->pelanggan_corporate_id,
                'tanggal_dibuat' => $request->tanggal_dibuat,
                'masa_berlaku' => $request->masa_berlaku,
                'estimasi_installasi' => $request->estimasi_installasi,
                'status' => 'Review Admin' // Default new proposal status
            ]);

            // Save BoQ (items) from form input
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    $harga = $item['harga'] ?? 0;
                    $ppn = 0;
                    $qty = $item['qty'] ?? 1;
                    
                    $subtotal = $harga * $qty;

                    ProposalItemCost::create([
                        'proposal_teknis_id' => $proposal->id,
                        'nama_barang' => $item['nama_barang'],
                        'harga' => $harga,
                        'ppn' => $ppn,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                    ]);
                }
            }

            if (function_exists('activity')) {
                activity()
                    ->performedOn($proposal)
                    ->causedBy(auth()->user())
                    ->log('Membuat draft Proposal Teknis untuk Pelanggan ID: ' . $proposal->pelanggan_corporate_id);
            }

            DB::commit();
            return redirect()->route('proposal-teknis.createStep2', $proposal->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function createStep2($id)
    {
        $proposal = ProposalTeknis::with('pelangganCorporate')->findOrFail($id);
        $vendors = \App\Models\Vendor::all();
        
        // Fetch services based on the proposal's corporate ID
        $surveyServices = DB::table('pelanggan_corporate_services')
            ->leftJoin('master_services', 'pelanggan_corporate_services.corporate_service_id', '=', 'master_services.id')
            ->where('pelanggan_id', $proposal->pelanggan_corporate_id)
            ->select('pelanggan_corporate_services.*', 'master_services.nama_service')
            ->get();

        return view('proposal-teknis.create-step-2', compact('proposal', 'vendors', 'surveyServices'));
    }

    public function storeStep2(Request $request, $id)
    {
        try {
            $request->validate([
                'services' => 'required|array|min:1',
            ]);

            DB::beginTransaction();
            $proposal = ProposalTeknis::findOrFail($id);

            // Save services
            if ($request->has('services')) {
                foreach ($request->services as $service) {
                    $harga = $service['harga'] ?? 0;
                    $ppn = $service['ppn'] ?? 0;
                    $hargaWithPpn = $harga + ($harga * $ppn / 100);

                    ProposalServiceCost::create([
                        'proposal_teknis_id' => $proposal->id,
                        'corporate_service_id' => $service['corporate_service_id'] ?? null,
                        'deskripsi' => $service['nama_service'] ?? null,
                        'vendor' => $service['vendor'] ?? null,
                        'harga' => $harga,
                        'unit' => $service['satuan'] ?? null,
                        'ppn' => $ppn,
                        'total_harga' => $hargaWithPpn,
                        'pembayaran' => $service['pembayaran'] ?? 'C',
                    ]);

                    // Harga yang diubah di proposal ikut memperbarui harga di data survei asalnya
                    if (!empty($service['corporate_service_id'])) {
                        DB::table('pelanggan_corporate_services')
                            ->where('pelanggan_id', $proposal->pelanggan_corporate_id)
                            ->where('corporate_service_id', $service['corporate_service_id'])
                            ->update(['harga' => $harga]);
                    }
                }
            }

            $proposal->update(['status' => 'Review Admin']);

            if (function_exists('activity')) {
                activity()
                    ->performedOn($proposal)
                    ->causedBy(auth()->user())
                    ->log('Menyelesaikan Proposal Teknis ID: ' . $proposal->id);
            }

            DB::commit();
            return redirect()->route('proposal-teknis.index')->with('success', 'Proposal Teknis berhasil dibuat dan berstatus Review Admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $proposal = ProposalTeknis::with(['pelangganCorporate', 'serviceCosts', 'itemCosts'])->findOrFail($id);
        $vendors = \App\Models\Vendor::all();

        $surveyServices = DB::table('pelanggan_corporate_services')
            ->leftJoin('master_services', 'pelanggan_corporate_services.corporate_service_id', '=', 'master_services.id')
            ->where('pelanggan_id', $proposal->pelanggan_corporate_id)
            ->select('pelanggan_corporate_services.*', 'master_services.nama_service')
            ->get();

        return view('proposal-teknis.edit', compact('proposal', 'vendors', 'surveyServices'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pelanggan_corporate_id' => 'required|exists:pelanggan_corporates,id',
            'tanggal_dibuat' => 'required|date',
            'masa_berlaku' => 'required|integer|min:1',
            'estimasi_installasi' => 'required|integer|min:1',
            'status' => 'nullable|in:Approved,Rejected'
        ]);

        try {
            DB::beginTransaction();

            $proposal = ProposalTeknis::findOrFail($id);
            
            $newStatus = $proposal->status;
            if ($request->filled('status') && in_array($request->status, ['Approved', 'Rejected'])) {
                $newStatus = $request->status;
            } else {
                if ($proposal->status === 'Review Admin') {
                    $newStatus = 'Review Finance';
                } elseif ($proposal->status === 'Review Finance') {
                    $newStatus = 'Menunggu Kepala Cabang';
                }
            }

            $proposal->update([
                'tanggal_dibuat' => $request->tanggal_dibuat,
                'masa_berlaku' => $request->masa_berlaku,
                'estimasi_installasi' => $request->estimasi_installasi,
                'status' => $newStatus
            ]);

            // Sync Service Costs
            ProposalServiceCost::where('proposal_teknis_id', $proposal->id)->delete();
            if ($request->has('services')) {
                foreach ($request->services as $service) {
                    $harga = $service['harga'] ?? 0;
                    $ppn = $service['ppn'] ?? 0;
                    $hargaWithPpn = $harga + ($harga * $ppn / 100);

                    ProposalServiceCost::create([
                        'proposal_teknis_id' => $proposal->id,
                        'corporate_service_id' => $service['corporate_service_id'] ?? null,
                        'deskripsi' => $service['nama_service'] ?? null,
                        'vendor' => $service['vendor'] ?? null,
                        'harga' => $harga,
                        'unit' => $service['satuan'] ?? null,
                        'ppn' => $ppn,
                        'total_harga' => $hargaWithPpn,
                        'pembayaran' => $service['pembayaran'] ?? 'C',
                    ]);

                    // Harga yang diubah di proposal ikut memperbarui harga di data survei asalnya
                    if (!empty($service['corporate_service_id'])) {
                        DB::table('pelanggan_corporate_services')
                            ->where('pelanggan_id', $proposal->pelanggan_corporate_id)
                            ->where('corporate_service_id', $service['corporate_service_id'])
                            ->update(['harga' => $harga]);
                    }
                }
            }

            // Sync Item Costs
            ProposalItemCost::where('proposal_teknis_id', $proposal->id)->delete();
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    if (!empty($item['nama_barang']) && !empty($item['harga'])) {
                        $harga = $item['harga'];
                        $ppn = 0;
                        $qty = $item['qty'] ?? 1;
                        $subtotal = $item['subtotal'] ?? ($harga * $qty);

                        ProposalItemCost::create([
                            'proposal_teknis_id' => $proposal->id,
                            'nama_barang' => $item['nama_barang'],
                            'harga' => $harga,
                            'ppn' => $ppn,
                            'qty' => $qty,
                            'subtotal' => $subtotal,
                        ]);
                    }
                }
            }

            if (function_exists('activity')) {
                $statusLog = ($newStatus !== $proposal->status) ? " dan mengubah status ke {$newStatus}" : "";
                activity()
                    ->performedOn($proposal)
                    ->causedBy(auth()->user())
                    ->log('Memperbarui data Proposal Teknis ID: ' . $proposal->id . $statusLog);
            }

            DB::commit();

            $message = 'Data Proposal berhasil diperbarui.';
            if ($newStatus === 'Review Finance') {
                $message = 'Data Proposal berhasil disimpan dan diteruskan ke Finance.';
            } elseif ($newStatus === 'Menunggu Kepala Cabang') {
                $message = 'Data Proposal berhasil disimpan dan diteruskan ke Kepala Cabang.';
            } elseif ($newStatus === 'Approved') {
                $message = 'Data Proposal berhasil disimpan dan disetujui.';
            } elseif ($newStatus === 'Rejected') {
                $message = 'Data Proposal berhasil disimpan dan tidak disetujui.';
            }

            return redirect()->route('proposal-teknis.index')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected,Review Finance,Menunggu Kepala Cabang'
        ]);

        try {
            DB::beginTransaction();

            $proposal = ProposalTeknis::findOrFail($id);
            
            $newStatus = $request->status;
            if ($request->status === 'Approved') {
                if ($proposal->status === 'Review Finance') {
                    $newStatus = 'Menunggu Kepala Cabang';
                }
            }

            $proposal->update(['status' => $newStatus]);

            if (function_exists('activity')) {
                if ($newStatus == 'Approved') {
                    $statusText = 'Menyetujui';
                } elseif ($newStatus == 'Menunggu Kepala Cabang') {
                    $statusText = 'Meneruskan ke Kepala Cabang (Finance Approved)';
                } elseif ($newStatus == 'Review Finance') {
                    $statusText = 'Meneruskan ke Finance (Admin Approved)';
                } else {
                    $statusText = 'Menolak';
                }

                activity()
                    ->performedOn($proposal)
                    ->causedBy(auth()->user())
                    ->log("{$statusText} Proposal Teknis ID: {$proposal->id}");
            }

            $statusLabel = match($newStatus) {
                'Review Admin' => 'Review Admin',
                'Review Finance' => 'Review Finance',
                'Menunggu Kepala Cabang' => 'Menunggu Kepala Cabang',
                'Approved' => 'Disetujui',
                'Rejected' => 'Tidak Disetujui',
                default => $newStatus,
            };

            DB::commit();
            return redirect()->back()->with('success', 'Status Proposal berhasil diperbarui menjadi ' . $statusLabel);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $proposal = ProposalTeknis::findOrFail($id);
            $proposal->serviceCosts()->delete();
            $proposal->itemCosts()->delete();
            $proposal->delete();

            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user())
                    ->log('Menghapus data Proposal Teknis ID: ' . $id);
            }

            DB::commit();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Data Proposal Teknis berhasil dihapus!']);
            }
            
            if (request()->has('redirect_to') && request('redirect_to') === 'create') {
                return redirect()->route('proposal-teknis.create')->with('info', 'Anda telah kembali ke formulir awal. Silakan lengkapi ulang formulir.');
            }
            
            return redirect()->route('proposal-teknis.index')->with('success', 'Penyusunan Proposal Teknis berhasil dibatalkan dan dihapus secara permanen.');
            
        } catch (\Exception $e) {
            DB::rollBack();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Data tidak dapat dihapus karena terjadi kesalahan.'
                ], 500);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membatalkan proposal.');
        }
    }

    public function downloadPdfPelanggan($id)
    {
        \Carbon\Carbon::setLocale('id');
        $proposal = ProposalTeknis::with(['pelangganCorporate', 'serviceCosts', 'itemCosts'])->findOrFail($id);



        // Fetch signature and details of logged-in user (Account Manager / Pegawai)
        $amName = 'Account Manager';
        $amTitle = 'Divisi Corporate Sales';
        $amTtdData = '';

        if (auth()->check()) {
            $currentPegawai = \App\Models\Pegawai::where('user_id', auth()->id())->first();
            if ($currentPegawai) {
                $amName = $currentPegawai->nama;
                $amTitle = $currentPegawai->jabatan ? $currentPegawai->jabatan->name : 'Account Manager';
                if ($currentPegawai->ttd) {
                    $ttdPath = storage_path('app/public/' . $currentPegawai->ttd);
                    if (file_exists($ttdPath)) {
                        $amTtdData = base64_encode(file_get_contents($ttdPath));
                    }
                }
            }
        }

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new \Dompdf\Dompdf($options);

        // Generate proposal number
        $proposalNumber = 'PRP/' . date('Y/m', strtotime($proposal->tanggal_dibuat)) . '/' . str_pad($proposal->id, 4, '0', STR_PAD_LEFT);

        $rekenings = \App\Models\Rekening::where('is_active', 1)->get();

        $html = view('proposal-teknis.pdf-pelanggan', compact('proposal', 'proposalNumber', 'amName', 'amTitle', 'amTtdData', 'rekenings'))->render();
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="proposal-teknis-pelanggan-' . str_replace('/', '-', $proposalNumber) . '.pdf"');
    }

    public function downloadPdfInternal($id)
    {
        \Carbon\Carbon::setLocale('id');
        $proposal = ProposalTeknis::with(['pelangganCorporate', 'serviceCosts', 'itemCosts'])->findOrFail($id);



        // Fetch signature and details of logged-in user (Account Manager / Pegawai)
        $amName = 'Account Manager';
        $amTitle = 'Divisi Corporate Sales';
        $amTtdData = '';

        if (auth()->check()) {
            $currentPegawai = \App\Models\Pegawai::where('user_id', auth()->id())->first();
            if ($currentPegawai) {
                $amName = $currentPegawai->nama;
                $amTitle = $currentPegawai->jabatan ? $currentPegawai->jabatan->name : 'Account Manager';
                if ($currentPegawai->ttd) {
                    $ttdPath = storage_path('app/public/' . $currentPegawai->ttd);
                    if (file_exists($ttdPath)) {
                        $amTtdData = base64_encode(file_get_contents($ttdPath));
                    }
                }
            }
        }

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new \Dompdf\Dompdf($options);

        // Generate proposal number
        $proposalNumber = 'PRP/' . date('Y/m', strtotime($proposal->tanggal_dibuat)) . '/' . str_pad($proposal->id, 4, '0', STR_PAD_LEFT);

        $rekenings = \App\Models\Rekening::where('is_active', 1)->get();

        $html = view('proposal-teknis.pdf-internal', compact('proposal', 'proposalNumber', 'amName', 'amTitle', 'amTtdData', 'rekenings'))->render();
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="proposal-teknis-internal-' . str_replace('/', '-', $proposalNumber) . '.pdf"');
    }
}
