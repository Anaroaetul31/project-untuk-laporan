<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use App\Services\LayananKodeOtomatis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemasokController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemasok::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('kode_pemasok', 'like', "%{$search}%")
                  ->orWhere('nama_pemasok', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%")
                  ->orWhere('nama_bank', 'like', "%{$search}%")
                  ->orWhere('nomor_rekening', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'ada_rekening') {
                $query->whereNotNull('nomor_rekening')->where('nomor_rekening', '!=', '');
            } elseif ($request->status === 'tanpa_rekening') {
                $query->where(function($q) {
                    $q->whereNull('nomor_rekening')->orWhere('nomor_rekening', '');
                });
            }
        }

        $pemasok = $query->latest()->paginate(10)->withQueryString();
        $kodeOtomatis = LayananKodeOtomatis::buatKodePemasok();
        return view('pemasok.index', compact('pemasok', 'kodeOtomatis'));
    }

    public function getDataJson(Request $request)
    {
        try {
            $draw = intval($request->input('draw', 1));
            $start = max(0, intval($request->input('start', 0)));
            $length = intval($request->input('length', 10));
            if ($length <= 0) {
                $length = 10;
            }

            // DataTables sends search as an array: ['value' => '...', 'regex' => 'false']
            $searchParam = $request->input('search');
            $searchValue = '';
            if (is_array($searchParam) && isset($searchParam['value'])) {
                $searchValue = trim((string)$searchParam['value']);
            } elseif (is_string($searchParam)) {
                $searchValue = trim($searchParam);
            }

            if (!$searchValue && $request->filled('q') && is_string($request->input('q'))) {
                $searchValue = trim($request->input('q'));
            }

            $statusFilter = $request->input('status');

            $query = Pemasok::query();

            if ($searchValue !== '') {
                $query->where(function($q) use ($searchValue) {
                    $q->where('kode_pemasok', 'like', "%{$searchValue}%")
                      ->orWhere('nama_pemasok', 'like', "%{$searchValue}%")
                      ->orWhere('telepon', 'like', "%{$searchValue}%")
                      ->orWhere('nama_bank', 'like', "%{$searchValue}%")
                      ->orWhere('nomor_rekening', 'like', "%{$searchValue}%")
                      ->orWhere('alamat', 'like', "%{$searchValue}%");
                });
            }

            if ($statusFilter) {
                if ($statusFilter === 'ada_rekening') {
                    $query->whereNotNull('nomor_rekening')->where('nomor_rekening', '!=', '');
                } elseif ($statusFilter === 'tanpa_rekening') {
                    $query->where(function($q) {
                        $q->whereNull('nomor_rekening')->orWhere('nomor_rekening', '');
                    });
                }
            }

            $totalRecords = Pemasok::count();
            $totalFiltered = $query->count();

            $orderParam = $request->input('order');
            $orderColIdx = null;
            $orderDir = 'desc';
            if (is_array($orderParam) && isset($orderParam[0])) {
                $orderColIdx = isset($orderParam[0]['column']) ? intval($orderParam[0]['column']) : null;
                $orderDir = (isset($orderParam[0]['dir']) && strtolower($orderParam[0]['dir']) === 'asc') ? 'asc' : 'desc';
            }

            $columnsMap = [
                0 => 'kode_pemasok',
                1 => 'nama_pemasok',
                2 => 'telepon',
                3 => 'nomor_rekening',
                4 => 'alamat',
            ];
            $orderColumn = $columnsMap[$orderColIdx] ?? 'id';
            $query->orderBy($orderColumn, $orderDir);

            $items = $query->offset($start)->limit($length)->get();

        $data = [];
        foreach ($items as $p) {
            $colKode = '<span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-mono text-[11px] font-bold border border-slate-200/60 shadow-2xs whitespace-nowrap">' . e($p->kode_pemasok) . '</span>';
            $colNama = '<div class="font-bold text-slate-900">' . e($p->nama_pemasok) . '</div>';

            if ($p->telepon) {
                $colTelepon = '<a href="tel:' . e($p->telepon) . '" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1.5 whitespace-nowrap">
                    <i class="fa-solid fa-phone text-xs"></i>
                    ' . e($p->telepon) . '
                </a>';
            } else {
                $colTelepon = '<span class="text-slate-400 font-medium text-xs">-</span>';
            }

            $rekeningBadges = '';
            if ($p->nomor_rekening || $p->nomor_ewallet) {
                $rekeningBadges .= '<div class="flex flex-col space-y-1.5">';
                if ($p->nomor_rekening) {
                    $bankName = $p->nama_bank ?: 'Bank';
                    $rekeningBadges .= '<div class="text-[10px] font-semibold text-emerald-800 bg-emerald-50/80 px-2.5 py-1 rounded-md border border-emerald-200/80 w-fit inline-flex items-center gap-1.5 shadow-2xs">
                        <i class="fa-solid fa-building-columns text-[9px]"></i>
                        <span>' . e($bankName) . ': ' . e($p->nomor_rekening) . '</span>' .
                        ($p->nama_penerima ? ' <span class="text-emerald-700 font-bold">(a.n. ' . e($p->nama_penerima) . ')</span>' : '') .
                    '</div>';
                }
                if ($p->nomor_ewallet) {
                    $ewalletName = $p->nama_ewallet ?: 'E-Wallet';
                    $rekeningBadges .= '<div class="text-[10px] font-semibold text-indigo-700 bg-indigo-50/80 px-2.5 py-1 rounded-md border border-indigo-100/80 w-fit inline-flex items-center gap-1.5 shadow-2xs">
                        <i class="fa-solid fa-wallet text-[9px]"></i>
                        <span>' . e($ewalletName) . ': ' . e($p->nomor_ewallet) . '</span>' .
                        ($p->nama_akun_ewallet ? ' <span class="text-indigo-800 font-bold">(a.n. ' . e($p->nama_akun_ewallet) . ')</span>' : '') .
                    '</div>';
                }
                $rekeningBadges .= '</div>';
            } else {
                $rekeningBadges = '<span class="text-slate-400 font-medium text-xs">-</span>';
            }

            if ($p->alamat) {
                $colAlamat = '<div class="flex items-center gap-2.5">
                    <span class="text-xs font-semibold text-slate-700 max-w-[150px] sm:max-w-[200px] truncate" title="' . e($p->alamat) . '">' . e($p->alamat) . '</span>
                    <a href="https://www.google.com/maps/search/?api=1&query=' . urlencode($p->alamat) . '" target="_blank" class="px-3 py-1.5 bg-emerald-50/90 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/90 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition-all shrink-0">
                        <span>Maps</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>';
            } else {
                $colAlamat = '<span class="text-slate-400 font-medium text-xs">-</span>';
            }

            $detailUrl = route('pemasok.show', $p->id);
            $deleteUrl = route('pemasok.destroy', $p->id);
            $csrfToken = csrf_token();
            $pemasokJson = htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8');

            $colAksi = '<div class="flex items-center gap-1.5">
                <a href="' . $detailUrl . '" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Detail Supplier">
                    <i class="fa-solid fa-eye text-xs"></i>
                </a>';
            if (auth()->user()->can('kelola_pemasok')) {
                $colAksi .= '
                <button type="button" onclick=\'openModalEditPemasok(' . $pemasokJson . ')\' class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Edit Supplier">
                    <i class="fa-solid fa-pen text-xs"></i>
                </button>
                <form action="' . $deleteUrl . '" method="POST" class="inline-block" onsubmit="return confirm(\'Apakah Anda yakin ingin menghapus supplier ' . e($p->nama_pemasok) . '? Data yang dihapus tidak dapat dikembalikan.\');">
                    <input type="hidden" name="_token" value="' . $csrfToken . '">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Supplier">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </button>
                </form>';
            }
            $colAksi .= '</div>';

            $data[] = [
                'kode_pemasok' => $colKode,
                'nama_pemasok' => $colNama,
                'telepon'      => $colTelepon,
                'rekening'     => $rekeningBadges,
                'alamat'       => $colAlamat,
                'aksi'         => $colAksi,
            ];
        }

            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $totalFiltered,
                'data'            => $data,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('DataTables Pemasok Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'draw'            => intval($request->input('draw', 1)),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'Terjadi kesalahan saat memproses data di server: ' . $e->getMessage(),
            ], 200);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemasok' => 'required|string|max:255',
            'nama_bank' => 'nullable|string|max:255',
            'nomor_rekening' => 'nullable|string|max:255',
            'nama_penerima' => 'nullable|string|max:255',
            'nama_ewallet' => 'nullable|string|max:255',
            'nomor_ewallet' => 'nullable|string|max:255',
            'nama_akun_ewallet' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $kodePemasok = LayananKodeOtomatis::buatKodePemasok();

            Pemasok::create([
                'kode_pemasok' => $kodePemasok,
                'nama_pemasok' => $request->nama_pemasok,
                'nama_bank' => $request->nama_bank,
                'nomor_rekening' => $request->nomor_rekening,
                'nama_penerima' => $request->nama_penerima,
                'nama_ewallet' => $request->nama_ewallet,
                'nomor_ewallet' => $request->nomor_ewallet,
                'nama_akun_ewallet' => $request->nama_akun_ewallet,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
            ]);

            DB::commit();
            return redirect()->route('pemasok.index')->with('success', 'Data Pemasok/Toko berhasil ditambahkan dengan kode: ' . $kodePemasok);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan Pemasok: ' . $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pemasok' => 'required|string|max:255',
            'nama_bank' => 'nullable|string|max:255',
            'nomor_rekening' => 'nullable|string|max:255',
            'nama_penerima' => 'nullable|string|max:255',
            'nama_ewallet' => 'nullable|string|max:255',
            'nomor_ewallet' => 'nullable|string|max:255',
            'nama_akun_ewallet' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $pemasok = Pemasok::findOrFail($id);
            $pemasok->update([
                'nama_pemasok' => $request->nama_pemasok,
                'nama_bank' => $request->nama_bank,
                'nomor_rekening' => $request->nomor_rekening,
                'nama_penerima' => $request->nama_penerima,
                'nama_ewallet' => $request->nama_ewallet,
                'nomor_ewallet' => $request->nomor_ewallet,
                'nama_akun_ewallet' => $request->nama_akun_ewallet,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
            ]);

            DB::commit();
            return redirect()->route('pemasok.index')->with('success', 'Data Pemasok berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengupdate Pemasok: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $pemasok = Pemasok::findOrFail($id);
        $purchaseOrders = $pemasok->purchaseOrders()->latest()->take(10)->get();
        return view('pemasok.show', compact('pemasok', 'purchaseOrders'));
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $pemasok = Pemasok::findOrFail($id);
            $pemasok->delete();

            DB::commit();
            return redirect()->route('pemasok.index')->with('success', 'Data Pemasok berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus Pemasok: ' . $e->getMessage());
        }
    }
}
