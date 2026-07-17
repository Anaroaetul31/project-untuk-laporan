<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use App\Models\WilayahPelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pegawai.index');
    }

    /**
     * Get data for DataTables
     */
    public function getData(Request $request)
    {
        try {

            if ($request->ajax()) {

                $pegawai = Pegawai::leftJoin('roles', 'roles.id', '=', 'pegawais.jabatan')
                    ->leftJoin(
                        'master_wilayah_pelayanan',
                        'master_wilayah_pelayanan.zone_id',
                        '=',
                        'pegawais.wilayah_pelayanan'
                    )
                    ->select([
                        'pegawais.id',
                        'pegawais.nip',
                        'pegawais.nama',
                        'roles.name as jabatan',
                        'master_wilayah_pelayanan.zone_name as wilayah_pelayanan',
                        'pegawais.no_hp',
                        'pegawais.is_active',
                    ]);

                return DataTables::of($pegawai)
                    ->addIndexColumn()

                    ->addColumn('status', function ($row) {

                        if ($row->is_active) {
                            return '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-semibold">
                                    Aktif
                                </span>';
                        }

                        return '<span class="px-2 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-semibold">
                                Nonaktif
                            </span>';
                    })

                    ->addColumn('aksi', function ($row) {

                        return '
                            <div class="flex items-center justify-center gap-2">

                                <a href="' . route('pegawai.show', $row->id) . '"
                                    class="p-1.5 text-primary-400 hover:text-sky-600 cursor-pointer"
                                    title="Detail">

                                    <svg class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="2">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M1.458 12C2.732 7.943 6.523 5 12 5s9.268 2.943 10.542 7c-1.274 4.057-5.065 7-10.542 7S2.732 16.057 1.458 12z"/>

                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="3"/>

                                    </svg>

                                </a>

                                <a href="' . route('pegawai.edit', $row->id) . '"
                                    class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer"
                                    title="Edit">

                                    <svg class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="2">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>

                                    </svg>

                                </a>

                                ' . ($row->is_active ? '
                                <button
                                    onclick="deletePegawai(' . $row->id . ', \'' . e($row->nama) . '\')"
                                    class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer"
                                    title="Nonaktifkan">

                                    <svg class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="2">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5"/>

                                    </svg>

                                </button>
                                ' : '') . '

                            </div>
                        ';
                    })

                    ->rawColumns(['status', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {

            $roles = Role::orderBy('name')->get();

            $wilayah = WilayahPelayanan::whereNotNull('zone_server')
                ->where('zone_server', '<>', '')
                ->orderBy('zone_name')
                ->get();

            return view('pegawai.create', compact(
                'roles',
                'wilayah'
            ));
        } catch (\Exception $e) {

            return redirect()
                ->route('pegawai.index')
                ->with('error', 'Terjadi kesalahan : ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'                  => 'required|string|max:255',
            'nip'                   => 'required|string|max:255|unique:pegawais,nip',
            'username'              => [
                'required',
                'string',
                'max:255',
                'unique:users,username',
                'regex:/^[A-Za-z0-9_]+$/',
            ],
            'email'                 => 'required|email|max:255|unique:users,email',
            'password'              => 'required|confirmed|min:6',

            'jabatan'               => 'required|exists:roles,id',
            'wilayah_pelayanan'     => 'required',
            'no_hp'                 => 'required|string|max:20',
            'alamat'                => 'required|string',

            'is_active'             => 'required|boolean',

            'foto'                  => 'required|image|mimes:jpg,jpeg,png',
            'ttd'                   => 'required|image|mimes:jpg,jpeg,png',
        ], [
            'username.regex' => 'Username hanya boleh berisi huruf, angka, dan underscore (_).',
        ]);

        DB::beginTransaction();

        try {

            $foto = null;
            $ttd  = null;

            if ($request->hasFile('foto')) {

                $ext = $request->file('foto')->getClientOriginalExtension();

                $namaFoto =
                    'foto_' .
                    strtoupper(Str::slug($request->nama, '_')) .
                    '_' .
                    $request->nip .
                    '_' .
                    now()->format('YmdHisv') .
                    '.' .
                    $ext;

                $foto = $request->file('foto')->storeAs(
                    'pegawai/foto',
                    $namaFoto,
                    'public'
                );
            }

            if ($request->hasFile('ttd')) {

                $ext = $request->file('ttd')->getClientOriginalExtension();

                $namaTtd =
                    'ttd_' .
                    strtoupper(Str::slug($request->nama, '_')) .
                    '_' .
                    $request->nip .
                    '_' .
                    now()->format('YmdHisv') .
                    '.' .
                    $ext;

                $ttd = $request->file('ttd')->storeAs(
                    'pegawai/ttd',
                    $namaTtd,
                    'public'
                );
            }

            $noHp = '62' . ltrim($request->no_hp, '0');

            // Status User
            $userStatus = $request->is_active ? 'Aktif' : 'Nonaktif';

            // Buat User
            $user = User::create([
                'name'      => $request->nama,
                'username'  => $request->username,
                'email'     => $request->email,
                'password'  => Crypt::encryptString($request->password),
                'status'    => $userStatus,
            ]);

            // Assign Role
            $role = Role::findOrFail($request->jabatan);
            $user->assignRole($role->name);

            // Simpan Pegawai
            Pegawai::create([
                'user_id'               => $user->id,
                'nip'                   => $request->nip,
                'nama'                  => $request->nama,
                'jabatan'               => $request->jabatan,
                'wilayah_pelayanan'     => $request->wilayah_pelayanan,
                'no_hp'                 => $noHp,
                'alamat'                => $request->alamat,
                'foto'                  => $foto,
                'ttd'                   => $ttd,
                'is_active'             => $request->is_active,
            ]);

            DB::commit();

            return redirect()
                ->route('pegawai.index')
                ->with('success', 'Data pegawai berhasil ditambahkan.');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pegawai $pegawai)
    {
        $pegawai->load([
            'user',
            'wilayah'
        ]);

        return view('pegawai.detail', compact('pegawai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pegawai $pegawai)
    {
        try {

            $roles = Role::orderBy('name')->get();

            $wilayah = WilayahPelayanan::whereNotNull('zone_server')
                ->where('zone_server', '<>', '')
                ->orderBy('zone_name')
                ->get();

            return view('pegawai.edit', compact(
                'pegawai',
                'roles',
                'wilayah'
            ));
        } catch (\Exception $e) {

            return redirect()
                ->route('pegawai.index')
                ->with('error', 'Terjadi kesalahan : ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nama'                  => 'required|string|max:255',
            'nip'                   => 'required|string|max:255|unique:pegawais,nip,' . $pegawai->id,

            'jabatan'               => 'required|exists:roles,id',

            'wilayah_pelayanan'     => 'required',
            'no_hp'                 => 'required|string|max:20',
            'alamat'                => 'required|string',
            'is_active'             => 'required|boolean',

            'foto'                  => 'nullable|image|mimes:jpg,jpeg,png',
            'ttd'                   => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        DB::beginTransaction();

        try {

            $foto = $pegawai->foto;
            $ttd  = $pegawai->ttd;

            if ($request->hasFile('foto')) {

                if ($foto) {
                    Storage::disk('public')->delete($foto);
                }

                $ext = $request->file('foto')->getClientOriginalExtension();

                $namaFoto =
                    'foto_' .
                    strtoupper(Str::slug($request->nama, '_')) .
                    '_' .
                    $request->nip .
                    '_' .
                    now()->format('YmdHisv') .
                    '.' .
                    $ext;

                $foto = $request->file('foto')->storeAs(
                    'pegawai/foto',
                    $namaFoto,
                    'public'
                );
            }

            if ($request->hasFile('ttd')) {

                if ($ttd) {
                    Storage::disk('public')->delete($ttd);
                }

                $ext = $request->file('ttd')->getClientOriginalExtension();

                $namaTtd =
                    'ttd_' .
                    strtoupper(Str::slug($request->nama, '_')) .
                    '_' .
                    $request->nip .
                    '_' .
                    now()->format('YmdHisv') .
                    '.' .
                    $ext;

                $ttd = $request->file('ttd')->storeAs(
                    'pegawai/ttd',
                    $namaTtd,
                    'public'
                );
            }

            $noHp = '62' . ltrim($request->no_hp, '0');

            $pegawai->update([
                'nama'              => $request->nama,
                'nip'               => $request->nip,
                'jabatan'           => $request->jabatan,
                'wilayah_pelayanan' => $request->wilayah_pelayanan,
                'no_hp'             => $noHp,
                'alamat'            => $request->alamat,
                'foto'              => $foto,
                'ttd'               => $ttd,
                'is_active'         => $request->is_active,
            ]);

            if ($pegawai->user) {

                $pegawai->user->update([
                    'name'   => $request->nama,
                    'status' => $request->is_active ? 'Aktif' : 'Nonaktif',
                ]);

                $role = Role::findOrFail($request->jabatan);
                $pegawai->user->syncRoles([$role->name]);
            }

            DB::commit();

            return redirect()
                ->route('pegawai.index')
                ->with('success', 'Data pegawai berhasil diperbarui.');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pegawai $pegawai)
    {
        DB::beginTransaction();

        try {

            // Nonaktifkan pegawai
            $pegawai->update([
                'is_active' => false,
            ]);

            // Nonaktifkan user
            if ($pegawai->user) {

                $pegawai->user->update([
                    'status' => 'Nonaktif',
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil dinonaktifkan.'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
