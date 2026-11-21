<?php

namespace App\Http\Controllers;

use App\Models\PrePurchaseOrder;
use App\Models\PrePurchaseOrderItem;
use App\Models\Barang;
use App\Models\StokMutasi;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PrePurchaseOrderController extends Controller
{
    public function index()
    {
        try {
            $statistics = $this->getStatistics();
            return view('pre_purchase_order.index', compact('statistics'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    private function getStatistics()
    {
        $total = PrePurchaseOrder::count();
        $proses = PrePurchaseOrder::where('status', 'proses')->count();
        $selesai = PrePurchaseOrder::where('status', 'selesai')->count();

        return [
            'total' => $total,
            'proses' => $proses,
            'selesai' => $selesai,
        ];
    }

    public function getData(Request $request)
    {
        try {
            $status = $request->get('status', 'all');

            $data = PrePurchaseOrder::with(['creator'])
                ->select('pre_purchase_orders.*');

            if ($status !== 'all') {
                $data->where('status', $status);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status_label', function ($row) {
                    if ($row->status === 'proses') {
                        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Proses</span>';
                    }
                    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">Selesai</span>';
                })
                ->addColumn('pembayaran_label', function ($row) {
                    return $row->jenis_pembayaran === 'tunai' ? 'Tunai' : 'Credit';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="flex items-center justify-center gap-2">';
                    $btn .= '<a href="' . route('pre_purchase_order.show', $row->id) . '" class="text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Detail">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Detail
                    </a>';
                    if ($row->status === 'proses') {
                        $btn .= '<button onclick="openTerimaModal(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Konfirmasi Terima">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Konfirmasi Terima
                        </button>';
                    }
                    if ($row->status === 'selesai' && $row->bukti_terima) {
                        $btn .= '<a href="' . asset('storage/' . $row->bukti_terima) . '" target="_blank" class="text-white bg-cyan-500 hover:bg-cyan-600 focus:ring-4 focus:ring-cyan-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Lihat Bukti">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Bukti
                        </a>';
                    }
                    if ($row->status === 'proses') {
                        $btn .= '<button onclick="deletePo(' . $row->id . ')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm p-2 inline-flex items-center transition-colors tooltip" data-tip="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>';
                    }
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status_label', 'pembayaran_label', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function create(Request $request)
    {
        try {
            $semuaBarang = Barang::orderBy('nama_barang')->get();
            $kodePo = $this->generateKodePo();

            return view('pre_purchase_order.create', compact('semuaBarang', 'kodePo'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'nomor_telepon' => 'nullable|string|max:50',
            'jenis_pembayaran' => 'required|in:tunai,credit',
            'deskripsi' => 'nullable|string',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:master_barangs,id',
            'nama_barang' => 'required|array',
            'nama_barang.*' => 'required|string',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'harga' => 'required|array',
            'harga.*' => 'required|numeric|min:0',
            'ppn' => 'nullable|boolean',
            'biaya_pengiriman' => 'nullable|numeric|min:0',
        ], [
            'nama_toko.required' => 'Nama toko wajib diisi',
            'barang_id.required' => 'Minimal satu barang wajib ditambahkan',
            'barang_id.*.required' => 'Barang wajib dipilih',
            'jumlah.*.required' => 'Jumlah barang wajib diisi',
            'jumlah.*.integer' => 'Jumlah harus berupa angka',
            'jumlah.*.min' => 'Jumlah minimal 1',
            'harga.*.required' => 'Harga barang wajib diisi',
            'harga.*.numeric' => 'Harga harus berupa angka',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $itemsData = [];

            foreach ($request->barang_id as $index => $barangId) {
                $harga = (float) ($request->harga[$index] ?? 0);
                $jumlah = (int) ($request->jumlah[$index] ?? 0);
                $itemSubtotal = $harga * $jumlah;
                $subtotal += $itemSubtotal;

                $itemsData[] = [
                    'barang_id' => $barangId,
                    'nama_barang' => $request->nama_barang[$index] ?? '',
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $ppn = $request->boolean('ppn');
            $biayaPengiriman = (float) ($request->biaya_pengiriman ?? 0);
            $nilaiPpn = $ppn ? ($subtotal * 11 / 100) : 0;
            $total = $subtotal + $nilaiPpn + $biayaPengiriman;

            $kodePo = $this->generateKodePo();

            $po = PrePurchaseOrder::create([
                'kode_po' => $kodePo,
                'nama_toko' => $request->nama_toko,
                'alamat' => $request->alamat,
                'nomor_telepon' => $request->nomor_telepon,
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'deskripsi' => $request->deskripsi,
                'subtotal' => $subtotal,
                'ppn' => $ppn,
                'biaya_pengiriman' => $biayaPengiriman,
                'total' => $total,
                'status' => 'proses',
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            foreach ($itemsData as $item) {
                PrePurchaseOrderItem::create(array_merge($item, [
                    'pre_purchase_order_id' => $po->id,
                ]));
            }

            activity()
                ->performedOn($po)
                ->causedBy(auth()->user())
                ->withProperties(['attributes' => $po->toArray()])
                ->log('Membuat Pre Purchase Order: ' . $po->kode_po);

            DB::commit();

            return redirect()->route('pre_purchase_order.index')
                ->with('success', 'Pre Purchase Order berhasil dibuat dengan nomor ' . $kodePo);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $po = PrePurchaseOrder::with(['items.barang', 'creator'])->findOrFail($id);
            return view('pre_purchase_order.show', compact('po'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'bukti_terima' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'bukti_terima.required' => 'Bukti penerimaan barang wajib diupload',
            'bukti_terima.mimes' => 'Format file harus jpg, jpeg, png, atau pdf',
            'bukti_terima.max' => 'Ukuran file maksimal 5MB',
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

            $po = PrePurchaseOrder::findOrFail($id);

            if ($po->status !== 'proses') {
                return response()->json([
                    'success' => false,
                    'message' => 'Purchase Order ini sudah selesai.'
                ], 400);
            }

            if ($request->hasFile('bukti_terima')) {
                if ($po->bukti_terima && Storage::disk('public')->exists($po->bukti_terima)) {
                    Storage::disk('public')->delete($po->bukti_terima);
                }
                $path = $request->file('bukti_terima')->store('purchase_order/bukti', 'public');
                $po->bukti_terima = $path;
            }

            $po->status = 'selesai';
            $po->updated_by = auth()->id();
            $po->save();

            $po->load('items.barang');

            foreach ($po->items as $item) {
                $barang = $item->barang;
                if ($barang) {
                    $stokSebelum = $barang->stok_sekarang;
                    $barang->increment('stok_sekarang', $item->jumlah);

                    StokMutasi::create([
                        'barang_id' => $barang->id,
                        'pre_purchase_order_id' => $po->id,
                        'tipe' => 'masuk',
                        'jumlah' => $item->jumlah,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSebelum + $item->jumlah,
                        'keterangan' => 'Pembelian via PO: ' . $po->kode_po,
                        'created_by' => auth()->id(),
                    ]);
                }
            }

            activity()
                ->performedOn($po)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old' => ['status' => 'proses'],
                    'attributes' => ['status' => 'selesai']
                ])
                ->log('Konfirmasi penerimaan barang PO: ' . $po->kode_po);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Penerimaan barang berhasil dikonfirmasi. Status PO: Selesai.'
                ]);
            }

            return redirect()->route('pre_purchase_order.show', $po->id)
                ->with('success', 'Penerimaan barang berhasil dikonfirmasi.');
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

            $po = PrePurchaseOrder::findOrFail($id);
            $kode = $po->kode_po;

            if ($po->bukti_terima && Storage::disk('public')->exists($po->bukti_terima)) {
                Storage::disk('public')->delete($po->bukti_terima);
            }

            $po->delete();

            activity()
                ->causedBy(auth()->user())
                ->log('Menghapus Pre Purchase Order: ' . $kode);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Purchase Order berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus Purchase Order.'
            ], 500);
        }
    }

    private function generateKodePo()
    {
        $year = date('Y');
        $lastPo = PrePurchaseOrder::where('kode_po', 'like', "PO/FBT/{$year}-%")
            ->orderBy('kode_po', 'desc')
            ->first();

        if ($lastPo) {
            preg_match('/(\d+)$/', $lastPo->kode_po, $matches);
            $nextNum = intval($matches[1]) + 1;
        } else {
            $nextNum = 1;
        }

        return 'PO/FBT/' . $year . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
