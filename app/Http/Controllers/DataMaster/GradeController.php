<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('data_master.grade.index');
    }

    /**
     * Datatables
     */
    public function getData(Request $request)
    {
        if ($request->ajax()) {

            $query = Grade::query();

            return DataTables::of($query)
                ->filter(function ($query) use ($request) {

                    $search = trim(strtolower($request->input('search.value')));

                    if ($search !== '') {

                        $query->where(function ($q) use ($search) {

                            $q->orWhereRaw('LOWER(code) LIKE ?', ["%{$search}%"]);
                            $q->orWhereRaw('LOWER(name) LIKE ?', ["%{$search}%"]);
                            $q->orWhereRaw('CAST(rincian AS CHAR) LIKE ?', ["%{$search}%"]);
                        });
                    }
                }, false)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    return '
                    <div class="flex items-center justify-center gap-2">

                        <button
                            onclick="editGrade(' . $row->id . ')"
                            class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer"
                            title="Edit">

                            <svg class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="2">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586"/>

                            </svg>

                        </button>

                        <button
                            onclick="deleteGrade(' . $row->id . ', \'' . e($row->name) . '\')"
                            class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer"
                            title="Hapus">

                            <svg class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="2">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5"/>

                            </svg>

                        </button>

                    </div>
                ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    /**
     * Store
     */
    public function store(Request $request)
    {
        try {

            $validator = Validator::make(
                $request->all(),
                [
                    'code'    => 'required|max:10|unique:grades,code',
                    'name'    => 'required|max:50',
                    'rincian' => 'nullable|integer',
                ],
                [
                    'code.required'    => 'Kode grade wajib diisi.',
                    'code.max'         => 'Kode grade maksimal 10 karakter.',
                    'code.unique'      => 'Kode grade sudah digunakan.',

                    'name.required'    => 'Nama grade wajib diisi.',
                    'name.max'         => 'Nama grade maksimal 50 karakter.',

                    'rincian.integer'  => 'Rincian harus berupa angka.',
                ]
            );

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ]);
            }

            Grade::create([
                'code'     => $request->code,
                'name'     => $request->name,
                'rincian'  => $request->rincian,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Grade berhasil ditambahkan.',
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show
     */
    public function show($id)
    {
        try {

            $grade = Grade::findOrFail($id);

            return response()->json($grade);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update
     */
    public function update(Request $request, $id)
    {
        try {

            $grade = Grade::findOrFail($id);

            $validator = Validator::make(
                $request->all(),
                [
                    'code'    => 'required|max:10|unique:grades,code,' . $grade->id,
                    'name'    => 'required|max:50',
                    'rincian' => 'nullable|integer',
                ],
                [
                    'code.required'    => 'Kode grade wajib diisi.',
                    'code.max'         => 'Kode grade maksimal 10 karakter.',
                    'code.unique'      => 'Kode grade sudah digunakan.',

                    'name.required'    => 'Nama grade wajib diisi.',
                    'name.max'         => 'Nama grade maksimal 50 karakter.',

                    'rincian.integer'  => 'Rincian harus berupa angka.',
                ]
            );

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ]);
            }

            $grade->update([
                'code'     => $request->code,
                'name'     => $request->name,
                'rincian'  => $request->rincian,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Grade berhasil diubah.',
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Destroy
     */
    public function destroy($id)
    {
        try {

            $grade = Grade::findOrFail($id);

            if ($grade->marketings()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Grade sedang digunakan Marketing.',
                ]);
            }

            $grade->delete();

            return response()->json([
                'success' => true,
                'message' => 'Grade berhasil dihapus.',
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
