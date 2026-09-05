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
