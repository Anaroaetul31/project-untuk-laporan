<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Marketing;
use App\Models\Grade;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MarketingController extends Controller
{
    public function index()
    {
        try {
            return view('data_master.marketing.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                // We use rightJoin or just get from marketings table joined with pegawais
                $marketings = Marketing::with(['pegawai', 'grade'])->select('marketings.*');

                return DataTables::of($marketings)
                    ->addIndexColumn()
                    ->addColumn('nip', function ($marketing) {
                        return $marketing->pegawai ? $marketing->pegawai->nip : '-';
                    })
                    ->addColumn('nama_pegawai', function ($marketing) {
                        return $marketing->pegawai ? $marketing->pegawai->nama : '-';
                    })
                    ->addColumn('grade', function ($marketing) {
                        if ($marketing->grade) {
                            return '<x-badge type="primary">' . $marketing->grade->nama_grade . '</x-badge>';
                        }
                        return '<x-badge type="gray">Belum ada Grade</x-badge>';
                    })
                    ->addColumn('rincian', function ($marketing) {
                        return $marketing->grade ? $marketing->grade->rincian : '-';
                    })
                    ->addColumn('aksi', function ($marketing) {
                        $edit_url = route('marketing.edit', $marketing->id);
                        return '
                            <div class="flex items-center justify-start gap-2">
                                <a href="' . $edit_url . '" title="Ubah Grade" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                            </div>
                        ';
                    })
                    ->rawColumns(['grade', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        try {
            $marketing = Marketing::with(['pegawai', 'grade'])->findOrFail($id);
            $grades = Grade::all();

            return view('data_master.marketing.edit', compact('marketing', 'grades'));
        } catch (\Exception $e) {
            return redirect()->route('marketing.index')->with('error', 'Data marketing tidak ditemukan');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $marketing = Marketing::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'grade_id' => 'nullable|exists:grades,id'
            ], [
                'grade_id.exists' => 'Grade tidak valid',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            $old_data = $marketing->toArray();

            $marketing->update([
                'grade_id' => $request->grade_id
            ]);

            // Activity log (requires spatie/laravel-activitylog)
            if (function_exists('activity')) {
                activity()
                    ->performedOn($marketing)
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'old' => $old_data,
                        'attributes' => $marketing->toArray()
                    ])
                    ->log('Mengubah grade marketing id: ' . $marketing->id);
            }

            DB::commit();

            return redirect()->route('marketing.index')->with('success', 'Grade marketing berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }
}
