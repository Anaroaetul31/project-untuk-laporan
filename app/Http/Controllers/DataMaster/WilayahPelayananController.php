<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\WilayahPelayanan;
use App\Models\WilayahProvinsi;
use Dflydev\DotAccessData\Data;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;
use Yajra\DataTables\Services\DataTable;

class WilayahPelayananController extends Controller
{
    public function index()
    {
        return view('data_master.wilayah_pelayanan.index');
    }

    public function getData(Request $request)
    {
        // dd($request->all());
        try{
            if ($request->ajax()) {
                $wilayahPelayanan = WilayahPelayanan::leftJoin('master_wilayah_provinsi', 'master_wilayah_pelayanan.zone_reference', '=', 'master_wilayah_provinsi.prov_code')
                    ->select(
                        'master_wilayah_pelayanan.*',
                        'master_wilayah_provinsi.prov_code',
                        'master_wilayah_provinsi.prov_name'
                    );
                    
                return DataTables::of($wilayahPelayanan)
                    ->addIndexColumn()
                    ->addColumn('provinsi_code', function ($row) {
                        return $row->prov_code ? $row->prov_code : '-';
                    })
                    ->addColumn('provinsi_nama', function ($row) {
                        return $row->prov_name ? $row->prov_name : '-';
                    })
                    ->addColumn('kota_kab_code', function ($row) {
                        return $row->zone_code ? $row->zone_code : '-';
                    })
                    ->addColumn('kota_kab_nama', function ($row) {
                        return $row->zone_name ? $row->zone_name : '-';
                    })
                    ->addColumn('server_radius', function ($row) {
                        return $row->zone_server ? $row->zone_server : '-';
                    })
                    ->addColumn('kota_kab_alamat', function ($row) {
                        return $row->zone_alamat ? $row->zone_alamat : '-';
                    })
                    ->orderColumn('provinsi_code', 'master_wilayah_provinsi.prov_code $1')
                    ->orderColumn('provinsi_nama', 'master_wilayah_provinsi.prov_name $1')
                    ->orderColumn('kota_kab_code', 'master_wilayah_pelayanan.zone_code $1')
                    ->orderColumn('kota_kab_nama', 'master_wilayah_pelayanan.zone_name $1')
                    ->orderColumn('server_radius', 'master_wilayah_pelayanan.zone_server $1')
                    ->orderColumn('kota_kab_alamat', 'master_wilayah_pelayanan.zone_alamat $1')
                    ->filterColumn('provinsi_code', function($query, $keyword) {
                        $query->where('master_wilayah_provinsi.prov_code', 'like', "%{$keyword}%");
                    })
                    ->filterColumn('provinsi_nama', function($query, $keyword) {
                        $query->where('master_wilayah_provinsi.prov_name', 'like', "%{$keyword}%");
                    })
                    ->filterColumn('kota_kab_code', function($query, $keyword) {
                        $query->where('master_wilayah_pelayanan.zone_code', 'like', "%{$keyword}%");
                    })
                    ->filterColumn('kota_kab_nama', function($query, $keyword) {
                        $query->where('master_wilayah_pelayanan.zone_name', 'like', "%{$keyword}%");
                    })
                    ->filterColumn('server_radius', function($query, $keyword) {
                        $query->where('master_wilayah_pelayanan.zone_server', 'like', "%{$keyword}%");
                    })
                    ->filterColumn('kota_kab_alamat', function($query, $keyword) {
                        $query->where('master_wilayah_pelayanan.zone_alamat', 'like', "%{$keyword}%");
                    })
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch data'], 500);
        }
    }

    public function syncData(Request $request)
    {
        try {
            // API Configuration
            $apiSecret = env('WILAYAH_API_SECRET', '4pi_s3cr3t_k3y');
            $apiKey = md5($apiSecret . date('Y-m-d'));
            $baseUrl = 'https://support.fibertrust.id/api/wilayah_pelayanan/get_wilayah_pelayanan.php';

            // Log API configuration for debugging
            Log::info('Sync Wilayah - API Key: ' . $apiKey);
            Log::info('Sync Wilayah - Date: ' . date('Y-m-d'));
            Log::info('Sync Wilayah - Base URL: ' . $baseUrl);

            // Sync Provinsi Data
            $provinsiResponse = Http::withOptions([
                'verify' => false, // Disable SSL verification if needed
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->timeout(60)->post($baseUrl . '?action=get_provinsi');

            // Log response status and body
            Log::info('Provinsi Response Status: ' . $provinsiResponse->status());
            Log::info('Provinsi Response Body: ' . $provinsiResponse->body());

            if (!$provinsiResponse->successful()) {
                throw new \Exception('Gagal mengambil data provinsi dari API. Status: ' . $provinsiResponse->status() . '. Response: ' . $provinsiResponse->body());
            }

            $provinsiData = $provinsiResponse->json();

            if (!isset($provinsiData['success']) || !$provinsiData['success']) {
                throw new \Exception($provinsiData['message'] ?? 'Gagal mengambil data provinsi');
            }

            // Sync Kota Data
            $kotaResponse = Http::withOptions([
                'verify' => false, // Disable SSL verification if needed
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->timeout(60)->post($baseUrl . '?action=get_kota');

            // Log response status and body
            Log::info('Kota Response Status: ' . $kotaResponse->status());
            Log::info('Kota Response Body: ' . $kotaResponse->body());

            if (!$kotaResponse->successful()) {
                throw new \Exception('Gagal mengambil data kota dari API. Status: ' . $kotaResponse->status() . '. Response: ' . $kotaResponse->body());
            }

            $kotaData = $kotaResponse->json();

            if (!isset($kotaData['success']) || !$kotaData['success']) {
                throw new \Exception($kotaData['message'] ?? 'Gagal mengambil data kota');
            }

            // Begin transaction only after successful API calls
            DB::beginTransaction();

            // Clear existing provinsi data - use delete() instead of truncate()
            WilayahProvinsi::query()->delete();

            // Insert provinsi data
            foreach ($provinsiData['data'] as $provinsi) {
                WilayahProvinsi::create([
                    'prov_id' => $provinsi['prov_id'],
                    'prov_code' => $provinsi['prov_code'],
                    'prov_name' => $provinsi['prov_name'],
                ]);
            }

            // Clear existing kota data - use delete() instead of truncate()
            WilayahPelayanan::query()->delete();

            // Insert kota data
            foreach ($kotaData['data'] as $kota) {
                WilayahPelayanan::create([
                    'zone_id' => $kota['zone_id'],
                    'zone_reference' => $kota['zone_reference'],
                    'zone_code' => $kota['zone_code'],
                    'zone_name' => $kota['zone_name'],
                    'zone_server' => $kota['zone_server'] ?? '',
                    'zone_alamat' => $kota['zone_alamat'] ?? '',
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data wilayah berhasil disinkronkan. Total ' . count($provinsiData['data']) . ' provinsi dan ' . count($kotaData['data']) . ' kota/kabupaten.'
            ]);

        } catch (\Exception $e) {
            // Only rollback if transaction is active
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            
            Log::error('Sync Wilayah Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Test API Connection
    public function testApi(Request $request)
    {
        try {
            $apiSecret = env('WILAYAH_API_SECRET', '4pi_s3cr3t_k3y');
            $apiKey = md5($apiSecret . date('Y-m-d'));
            $baseUrl = 'https://support.fibertrust.id/api/wilayah_pelayanan/get_wilayah_pelayanan.php';

            $info = [
                'api_secret' => $apiSecret,
                'current_date' => date('Y-m-d'),
                'generated_api_key' => $apiKey,
                'base_url' => $baseUrl,
            ];

            // Test Provinsi API
            $provinsiResponse = Http::withOptions([
                'verify' => false,
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->timeout(60)->post($baseUrl . '?action=get_provinsi');

            $info['provinsi_status'] = $provinsiResponse->status();
            $info['provinsi_success'] = $provinsiResponse->successful();
            $info['provinsi_body'] = $provinsiResponse->body();

            return response()->json($info);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}
