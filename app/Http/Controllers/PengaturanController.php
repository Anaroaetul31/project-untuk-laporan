<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WilayahPelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    /**
     * Display the account settings page for the authenticated user.
     */
    public function index()
    {
        /** @var User $pegawai */
        $pegawai = Auth::user();
        $pegawai->load(['wilayahPelayanan', 'roles', 'permissions']);

        $wilayahs = WilayahPelayanan::orderBy('nama_wilayah', 'asc')->get();
        $isSuperAdmin = $pegawai->hasRole('Super Admin');

        return view('pengaturan.index', compact('pegawai', 'wilayahs', 'isSuperAdmin'));
    }

    /**
     * Update the authenticated user's account and profile data.
     */
    public function update(Request $request)
    {
        /** @var User $pegawai */
        $pegawai = Auth::user();

        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $pegawai->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $pegawai->id,
            'password' => 'nullable|string|min:8|confirmed',
            'kontak' => 'nullable|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        if ($pegawai->hasRole('Super Admin')) {
            $rules['wilayah_pelayanan_id'] = 'nullable|exists:wilayah_pelayanans,id';
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'kontak' => $request->kontak,
        ];

        if ($pegawai->hasRole('Super Admin') && $request->has('wilayah_pelayanan_id')) {
            $data['wilayah_pelayanan_id'] = $request->wilayah_pelayanan_id ?: null;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            if ($pegawai->foto && Storage::disk('public')->exists($pegawai->foto)) {
                Storage::disk('public')->delete($pegawai->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_pegawai', 'public');
        }

        $pegawai->update($data);

        return redirect()->route('pengaturan.index')->with('success', 'Pengaturan akun dan data pegawai berhasil diperbarui.');
    }
}
