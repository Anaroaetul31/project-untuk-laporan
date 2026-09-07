<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Activity::with(['causer', 'subject'])->latest();

        if ($search) {
            // Pre-fetch IDs from related tables that might match the search
            $barangIds = \App\Models\Barang::where('nama_barang', 'like', "%{$search}%")->pluck('id');
            $gudangIds = \App\Models\Gudang::where('nama_gudang', 'like', "%{$search}%")->pluck('id');
            $transaksiIds = \App\Models\TransaksiGudang::where('kode_transaksi', 'like', "%{$search}%")->pluck('id');
            $asetIds = \App\Models\Aset::where('nama_aset', 'like', "%{$search}%")->orWhere('qr_code', 'like', "%{$search}%")->pluck('id');

            $query->where(function($q) use ($search, $barangIds, $gudangIds, $transaksiIds, $asetIds) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('subject_type', 'like', "%{$search}%")
                  ->orWhere('properties', 'like', "%{$search}%")
                  ->orWhereHas('causer', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  })
                  ->orWhere(function($q3) use ($barangIds) {
                      $q3->where('subject_type', \App\Models\Barang::class)->whereIn('subject_id', $barangIds);
                  })
                  ->orWhere(function($q3) use ($gudangIds) {
                      $q3->where('subject_type', \App\Models\Gudang::class)->whereIn('subject_id', $gudangIds);
                  })
                  ->orWhere(function($q3) use ($transaksiIds) {
                      $q3->where('subject_type', \App\Models\TransaksiGudang::class)->whereIn('subject_id', $transaksiIds);
                  })
                  ->orWhere(function($q3) use ($asetIds) {
                      $q3->where('subject_type', \App\Models\Aset::class)->whereIn('subject_id', $asetIds);
                  });
            });
        }

        // Get the latest activity logs, paginated
        $logs = $query->paginate(20)->appends(['search' => $search]);

        return view('activity_log.index', compact('logs', 'search'));
    }
}
