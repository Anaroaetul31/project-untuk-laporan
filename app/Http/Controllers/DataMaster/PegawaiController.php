<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\User;
use App\Models\Grade;
use App\Models\Marketing;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{
    public function index()
    {
        try {
            $jabatans = Pegawai::select('jabatan')->whereNotNull('jabatan')->where('jabatan', '!=', '')->distinct()->orderBy('jabatan')->pluck('jabatan');
            $roles = Role::where('name', '!=', 'super_admin')->get();
            $grades = Grade::all();
            return view('data_master.pegawai.index', compact('jabatans', 'roles', 'grades'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $pegawais = Pegawai::with(['user', 'marketing.grade'])->select('pegawais.*');

                return DataTables::of($pegawais)
                    ->addIndexColumn()
                    ->addColumn('profil', function ($pegawai) {
                        $avatar_url = $pegawai->foto ? asset('storage/' . $pegawai->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($pegawai->nama) . '&background=1e1e2d&color=fff';
                        return '
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full overflow-hidden bg-primary-100 shrink-0">
                                    <img src="' . $avatar_url . '" alt="Foto" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white">' . $pegawai->nama . '</div>
                                    <div class="text-xs text-primary-400">' . ($pegawai->nip ?? '-') . '</div>
                                </div>
                            </div>
                        ';
                    })
                    ->addColumn('jabatan', function ($pegawai) {
                        if ($pegawai->jabatan) {
                            return '<x-badge type="primary">' . $pegawai->jabatan . '</x-badge>';
                        }
                        return '<x-badge type="gray">Belum ada Jabatan</x-badge>';
                    })
                    ->addColumn('kontak', function ($pegawai) {
                        return $pegawai->no_hp ?? '-';
                    })
                    ->addColumn('status', function ($pegawai) {
                        $statusText = $pegawai->is_active ? 'Aktif' : 'Nonaktif';
                        $type = $pegawai->is_active ? 'success' : 'danger';
                        return '<x-badge type="' . $type . '">' . $statusText . '</x-badge>';
                    })
                    ->addColumn('aksi', function ($pegawai) {
                        $edit_url = route('pegawai.edit', $pegawai->id);
                        $delete_url = route('pegawai.destroy', $pegawai->id);
                        return '
                            <div class="flex items-center justify-start gap-2">
                                <a href="' . $edit_url . '" title="Edit Pegawai" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="' . $delete_url . '" method="POST" class="inline" onsubmit="return confirm(\'Apakah Anda yakin ingin menonaktifkan pegawai ini?\');">
                                    '.csrf_field().'
                                    '.method_field('DELETE').'
                                    <button type="submit" title="Nonaktifkan Pegawai" class="p-1.5 text-red-400 hover:text-red-600 cursor-pointer transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        ';
                    })
                    ->rawColumns(['profil', 'jabatan', 'status', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        try {
            $roles = Role::all();
            $grades = Grade::all();
            return view('data_master.pegawai.form', compact('roles', 'grades'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role_name' => 'required|string',
            'nip' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'wilayah_pelayanan' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ttd' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'grade_id' => 'nullable|exists:grades,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            // Create User
            $user = User::create([
                'name' => $request->nama,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => 'Aktif'
            ]);

            $role = Role::firstOrCreate(['name' => $request->role_name, 'guard_name' => 'web']);
            $user->assignRole($role->name);

            // Handle file uploads
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('pegawai/foto', 'public');
            }

            $ttdPath = null;
            if ($request->hasFile('ttd')) {
                $ttdPath = $request->file('ttd')->store('pegawai/ttd', 'public');
            }

            // Create Pegawai
            $pegawai = Pegawai::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'nama' => $request->nama,
                'jabatan' => $request->role_name,
                'wilayah_pelayanan' => $request->wilayah_pelayanan,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'foto' => $fotoPath,
                'ttd' => $ttdPath,
                'is_active' => true
            ]);

            // If Role is Marketing
            if (strtolower($request->role_name) === 'marketing') {
                Marketing::create([
                    'pegawai_id' => $pegawai->id,
                    'grade_id' => $request->grade_id
                ]);
            }

            if (function_exists('activity')) {
                activity()
                    ->performedOn($pegawai)
                    ->causedBy(auth()->user())
                    ->log('Menambah data pegawai baru: ' . $pegawai->nama);
            }

            DB::commit();
            return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $pegawai = Pegawai::with(['user', 'marketing'])->findOrFail($id);
            $roles = Role::all();
            $grades = Grade::all();
            return view('data_master.pegawai.form', compact('pegawai', 'roles', 'grades'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $pegawai->user_id,
            'email' => 'required|email|max:255|unique:users,email,' . $pegawai->user_id,
            'password' => 'nullable|string|min:6',
            'role_name' => 'required|string',
            'nip' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'wilayah_pelayanan' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ttd' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'grade_id' => 'nullable|exists:grades,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            // Update User
            $userData = [
                'name' => $request->nama,
                'username' => $request->username,
                'email' => $request->email,
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $pegawai->user->update($userData);
            $role = Role::firstOrCreate(['name' => $request->role_name, 'guard_name' => 'web']);
            $pegawai->user->syncRoles([$role->name]);

            // Handle file uploads
            $fotoPath = $pegawai->foto;
            if ($request->hasFile('foto')) {
                if ($fotoPath) { Storage::disk('public')->delete($fotoPath); }
                $fotoPath = $request->file('foto')->store('pegawai/foto', 'public');
            }

            $ttdPath = $pegawai->ttd;
            if ($request->hasFile('ttd')) {
                if ($ttdPath) { Storage::disk('public')->delete($ttdPath); }
                $ttdPath = $request->file('ttd')->store('pegawai/ttd', 'public');
            }

            // Update Pegawai
            $pegawai->update([
                'nip' => $request->nip,
                'nama' => $request->nama,
                'jabatan' => $request->role_name,
                'wilayah_pelayanan' => $request->wilayah_pelayanan,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'foto' => $fotoPath,
                'ttd' => $ttdPath,
            ]);

            // Handle Marketing
            if (strtolower($request->role_name) === 'marketing') {
                $marketing = Marketing::firstOrNew(['pegawai_id' => $pegawai->id]);
                $marketing->grade_id = $request->grade_id;
                $marketing->save();
            } else {
                Marketing::where('pegawai_id', $pegawai->id)->delete();
            }

            if (function_exists('activity')) {
                activity()
                    ->performedOn($pegawai)
                    ->causedBy(auth()->user())
                    ->log('Mengubah data pegawai: ' . $pegawai->nama);
            }

            DB::commit();
            return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $pegawai = Pegawai::with('user')->findOrFail($id);

            // Soft delete/Nonaktifkan
            $pegawai->update(['is_active' => false]);
            if ($pegawai->user) {
                $pegawai->user->update(['status' => 'Nonaktif']);
            }

            if (function_exists('activity')) {
                activity()
                    ->performedOn($pegawai)
                    ->causedBy(auth()->user())
                    ->log('Menonaktifkan data pegawai: ' . $pegawai->nama);
            }

            DB::commit();
            return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dinonaktifkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pegawai.index')->with('error', 'Gagal menonaktifkan pegawai: ' . $e->getMessage());
        }
    }
}
