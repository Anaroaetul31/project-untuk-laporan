<?php

namespace App\Http\Controllers;

use App\Models\WilayahPelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WilayahPelayananController extends Controller
{
    /**
     * Display a listing of the resource.
     * Super Admin: sees all wilayah.
     * Others: sees only their own assigned wilayah.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return view('wilayah_pelayanan.index', compact('isSuperAdmin'));
    }

    /**
     * Get data for DataTables (Server-side)
     */
    public function getDataJson(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        if ($isSuperAdmin) {
            $query = WilayahPelayanan::query();
        } else {
            $wilayahId = $user->wilayah_pelayanan_id;
            if ($wilayahId) {
                $query = WilayahPelayanan::where('id', $wilayahId);
            } else {
                $query = WilayahPelayanan::where('id', 0); // No wilayah
            }
        }

        // Search logic
        if ($request->filled('search') && isset($request->search['value'])) {
            $search = trim($request->search['value']);
            $query->where(function($q) use ($search) {
                $q->where('kota_kab_nama', 'like', "%{$search}%")
                  ->orWhere('nama_wilayah', 'like', "%{$search}%")
                  ->orWhere('provinsi_nama', 'like', "%{$search}%")
                  ->orWhere('kota_kab_code', 'like', "%{$search}%")
                  ->orWhere('provinsi_code', 'like', "%{$search}%");
            });
        }

        // Get total records before pagination
        $totalRecords = $query->count();
        $totalFiltered = $totalRecords; // Without advanced filtering they are the same here (except search, wait, totalFiltered is AFTER search)

        // Re-count after search
        $totalFiltered = $query->count();

        // Order logic
        if ($request->has('order')) {
            $orderColumnIndex = $request->order[0]['column'];
            $orderDir = $request->order[0]['dir'];
            $columns = ['provinsi_code', 'provinsi_nama', 'kota_kab_code', 'kota_kab_nama', 'server_radius', 'kota_kab_alamat'];

            if (isset($columns[$orderColumnIndex])) {
                $query->orderBy($columns[$orderColumnIndex], $orderDir);
            } else {
                $query->orderBy('provinsi_nama')->orderBy('kota_kab_nama');
            }
        } else {
            $query->orderBy('provinsi_nama')->orderBy('kota_kab_nama');
        }

        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);

        if ($length != -1) {
            $query->offset($start)->limit($length);
        }

        $wilayahs = $query->get();

        $data = [];
        foreach ($wilayahs as $w) {
            $data[] = [
                '', // Placeholder for NO
                $w->provinsi_code ?: '-',
                $w->provinsi_nama ?: '-',
                $w->kota_kab_code ?: '-',
                $w->kota_kab_nama ?: $w->nama_wilayah,
                $w->server_radius ?: '-',
                $w->kota_kab_alamat ?: '-'
            ];
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalRecords), // Total records BEFORE search
            "recordsFiltered" => intval($totalFiltered), // Total records AFTER search
            "data" => $data
        ]);
    }

    /**
     * Sync data with central API
     */
    public function sync(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('kelola_wilayah'), 403, 'Akses ditolak.');

        $apiSecret = env('WILAYAH_API_SECRET', '4pi_s3cr3t_k3y');
        $apiKey = md5($apiSecret . date('Y-m-d'));
        $baseUrl = 'https://support.fibertrust.id/api/wilayah_pelayanan/get_wilayah_pelayanan.php';

        try {
            // Sync Provinsi Data
            $provinsiResponse = Http::withOptions(['verify' => false])
                ->withHeaders(['Authorization' => 'Bearer ' . $apiKey])
                ->timeout(60)
                ->post($baseUrl . '?action=get_provinsi');

            if (!$provinsiResponse->successful()) {
                throw new \Exception('Gagal mengambil data provinsi dari API. Status: ' . $provinsiResponse->status());
            }
            $provinsiData = $provinsiResponse->json();
            if (!isset($provinsiData['success']) || !$provinsiData['success']) {
                throw new \Exception($provinsiData['message'] ?? 'Gagal mengambil data provinsi');
            }

            // Map provinsi by prov_code
            $provinsiMap = [];
            if (isset($provinsiData['data']) && is_array($provinsiData['data'])) {
                foreach ($provinsiData['data'] as $prov) {
                    $provinsiMap[$prov['prov_code']] = $prov['prov_name'];
                }
            }

            // Sync Kota Data
            $kotaResponse = Http::withOptions(['verify' => false])
                ->withHeaders(['Authorization' => 'Bearer ' . $apiKey])
                ->timeout(60)
                ->post($baseUrl . '?action=get_kota');

            if (!$kotaResponse->successful()) {
                throw new \Exception('Gagal mengambil data kota dari API. Status: ' . $kotaResponse->status());
            }
            $kotaData = $kotaResponse->json();
            if (!isset($kotaData['success']) || !$kotaData['success']) {
                throw new \Exception($kotaData['message'] ?? 'Gagal mengambil data kota');
            }

            $count = 0;
            if (isset($kotaData['data']) && is_array($kotaData['data'])) {
                foreach ($kotaData['data'] as $kota) {
                    if (!isset($kota['zone_code'])) {
                        continue;
                    }

                    $provCode = $kota['zone_reference'] ?? null;
                    $provName = $provCode && isset($provinsiMap[$provCode]) ? $provinsiMap[$provCode] : null;

                    WilayahPelayanan::updateOrCreate(
                        ['kota_kab_code' => $kota['zone_code']],
                        [
                            'provinsi_code' => $provCode,
                            'provinsi_nama' => $provName,
                            'kota_kab_nama' => $kota['zone_name'] ?? null,
                            'server_radius' => $kota['zone_server'] ?? null,
                            'kota_kab_alamat' => $kota['zone_alamat'] ?? null,
                            // Maintain backward compatibility for existing relations
                            'nama_wilayah' => $kota['zone_name'] ?? 'Wilayah ' . $kota['zone_code'],
                        ]
                    );
                    $count++;
                }
            }
            
            return redirect()->route('wilayah_pelayanan.index')->with('success', "Berhasil mensinkronisasi {$count} data wilayah pelayanan.");

        } catch (\Exception $e) {
            return redirect()->route('wilayah_pelayanan.index')->with('error', 'Terjadi kesalahan sinkronisasi: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     * Only Super Admin can create.
     */
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('kelola_wilayah'), 403, 'Akses ditolak.');

        $request->validate([
            'nama_wilayah' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        WilayahPelayanan::create([
            'nama_wilayah' => $request->nama_wilayah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('wilayah_pelayanan.index')->with('success', 'Wilayah pelayanan berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     * Only Super Admin can update.
     */
    public function update(Request $request, string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('kelola_wilayah'), 403, 'Akses ditolak.');

        $request->validate([
            'nama_wilayah' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $wilayah = WilayahPelayanan::findOrFail($id);
        $wilayah->update([
            'nama_wilayah' => $request->nama_wilayah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('wilayah_pelayanan.index')->with('success', 'Wilayah pelayanan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Only Super Admin can delete.
     */
    public function destroy(string $id)
    {
        abort_unless(Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('kelola_wilayah'), 403, 'Akses ditolak.');

        $wilayah = WilayahPelayanan::findOrFail($id);
        $wilayah->delete();

        return redirect()->route('wilayah_pelayanan.index')->with('success', 'Wilayah pelayanan berhasil dihapus!');
    }
}