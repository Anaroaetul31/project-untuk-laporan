<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PelangganCorporate;
use App\Models\Pegawai;
use App\Models\StokMutasi;
use App\Models\TerminasiLampiran;
use App\Models\TerminasiPelanggan;
use App\Models\WorkOrderSurveiBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class TerminasiPelangganController extends Controller
{
    public function index()
    {
        $pelanggans = PelangganCorporate::whereIn('status_pelanggan', ['aktif', 'isolir'])
            ->orderBy('nama_corporate')->get();
        $pegawais = Pegawai::where('is_active', true)->orderBy('nama')->get();
        $statistics = $this->getStatistics();

        return view('terminasi.index', compact('pelanggans', 'pegawais', 'statistics'));
    }

    private function getStatistics()
    {
        $total = TerminasiPelanggan::count();
        $menunggu = TerminasiPelanggan::whereIn('status', ['menunggu_penunjukan_teknisi', 'menunggu_teknisi'])->count();
        $proses = TerminasiPelanggan::where('status', 'proses')->count();
        $selesai = TerminasiPelanggan::where('status', 'selesai')->count();

        return compact('total', 'menunggu', 'proses', 'selesai');
    }

    public function getData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect()->back();
            }

            $status = $request->get('status');

            $data = TerminasiPelanggan::with(['pelanggan', 'creator', 'teknisi'])
                ->select('terminasi_pelanggans.*');

            if ($status && $status !== 'all') {
                if ($status === 'menunggu') {
                    $data->whereIn('status', ['menunggu_penunjukan_teknisi', 'menunggu_teknisi']);
                } else {
                    $data->where('status', $status);
                }
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nomor_terminasi', function ($row) {
                    return $row->nomor_terminasi;
                })
                ->addColumn('pelanggan', function ($row) {
                    return $row->pelanggan->nama_corporate ?? '-';
                })
                ->addColumn('tanggal_terminasi', function ($row) {
                    return $row->tanggal_terminasi ? $row->tanggal_terminasi->format('d M Y') : '-';
                })
                ->addColumn('alasan_label', function ($row) {
                    $labels = [
                        'pindah_isp' => 'Pindah ISP',
                        'tutup_usaha' => 'Tutup Usaha',
                        'kredit_macet' => 'Kredit Macet',
                        'tidak_puas_layanan' => 'Tidak Puas Layanan',
                        'lainnya' => 'Lainnya',
                    ];
                    return $labels[$row->alasan] ?? $row->alasan;
                })
                ->addColumn('teknisi_nama', function ($row) {
                    return $row->teknisi ? $row->teknisi->nama : '-';
                })
                ->addColumn('status_badge', function ($row) {
                    $labels = [
                        'menunggu_penunjukan_teknisi' => 'Menunggu Penunjukan',
                        'menunggu_teknisi' => 'Menunggu Teknisi',
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ];
                    $classes = [
                        'menunggu_penunjukan_teknisi' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
                        'menunggu_teknisi' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                        'proses' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                        'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                        'dibatalkan' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                    ];
                    $label = $labels[$row->status] ?? $row->status;
                    $class = $classes[$row->status] ?? 'bg-gray-100 text-gray-800';
                    return '<span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md ' . $class . '">' . $label . '</span>';
                })
                ->addColumn('aksi', function ($row) {
                    $btn = '<div class="flex items-center justify-center gap-2">';

                    if ($row->status === 'menunggu_penunjukan_teknisi') {
                        $btn .= '<button onclick="openPilihTeknisiModal(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Pilih Teknisi">';
                        $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>';
                        $btn .= 'Pilih Teknisi';
                        $btn .= '</button>';
                    } elseif ($row->status === 'menunggu_teknisi') {
                        $btn .= '<button onclick="mulaiTerminasi(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Mulai Terminasi">';
                        $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
                        $btn .= 'Mulai';
                        $btn .= '</button>';
                    } elseif ($row->status === 'proses') {
                        $btn .= '<button onclick="inputHasilTerminasi(' . $row->id . ')" class="text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-300 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors tooltip" data-tip="Input Hasil Terminasi">';
                        $btn .= '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
                        $btn .= 'Input Hasil Terminasi';
                        $btn .= '</button>';
                    }

                    $btn .= '<a href="' . route('terminasi.show', $row->id) . '" class="p-1.5 text-primary-400 hover:text-accent cursor-pointer" title="Detail">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>';

                    $btn .= '<button onclick="deleteTerminasi(' . $row->id . ')" class="p-1.5 text-red-400 hover:text-red-600 cursor-pointer" title="Hapus">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>';

                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status_badge', 'aksi'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'pelanggan_corporate_id' => 'required|exists:pelanggan_corporates,id',
                'tanggal_terminasi' => 'required|date',
                'alasan' => 'required|in:pindah_isp,tutup_usaha,kredit_macet,tidak_puas_layanan,lainnya',
                'keterangan' => 'nullable|string',
                'penyetuju_pelanggan' => 'required|string|max:200',
                'penyetuju_jabatan' => 'required|string|max:200',
                'bukti_konfirmasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ], [
                'pelanggan_corporate_id.required' => 'Pelanggan wajib dipilih',
                'pelanggan_corporate_id.exists' => 'Pelanggan tidak ditemukan',
                'tanggal_terminasi.required' => 'Tanggal terminasi wajib diisi',
                'tanggal_terminasi.date' => 'Format tanggal tidak valid',
                'alasan.required' => 'Alasan terminasi wajib dipilih',
                'alasan.in' => 'Alasan terminasi tidak valid',
                'penyetuju_pelanggan.required' => 'Nama penyetuju dari pihak pelanggan wajib diisi',
                'penyetuju_pelanggan.max' => 'Nama penyetuju maksimal 200 karakter',
                'penyetuju_jabatan.required' => 'Jabatan penyetuju wajib diisi',
                'penyetuju_jabatan.max' => 'Jabatan penyetuju maksimal 200 karakter',
                'bukti_konfirmasi.mimes' => 'Bukti konfirmasi harus berupa file: jpg, jpeg, png, pdf',
                'bukti_konfirmasi.max' => 'Ukuran bukti konfirmasi maksimal 2MB',
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
                }
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $pelanggan = PelangganCorporate::findOrFail($request->pelanggan_corporate_id);

            if ($pelanggan->status_pelanggan === 'terminate') {
                return redirect()->back()->with('error', 'Pelanggan sudah di-terminate sebelumnya');
            }

            if (!in_array($pelanggan->status_pelanggan, ['aktif', 'isolir'])) {
                return redirect()->back()->with('error', 'Status pelanggan tidak memungkinkan untuk di-terminate');
            }

            $existingDraft = TerminasiPelanggan::where('pelanggan_corporate_id', $pelanggan->id)
                ->whereIn('status', ['menunggu_penunjukan_teknisi', 'menunggu_teknisi', 'proses'])
                ->first();

            if ($existingDraft) {
                return redirect()->back()->with('error', 'Pelanggan masih memiliki proses terminasi yang belum selesai (No. ' . $existingDraft->nomor_terminasi . ')');
            }

            DB::beginTransaction();

            $nomor = $this->generateNomorTerminasi();

            $data = [
                'pelanggan_corporate_id' => $pelanggan->id,
                'nomor_terminasi' => $nomor,
                'tanggal_terminasi' => $request->tanggal_terminasi,
                'alasan' => $request->alasan,
                'keterangan' => $request->keterangan,
                'penyetuju_pelanggan' => $request->penyetuju_pelanggan,
                'penyetuju_jabatan' => $request->penyetuju_jabatan,
                'status' => 'menunggu_penunjukan_teknisi',
                'created_by' => auth()->user()->id,
            ];

            if ($request->hasFile('bukti_konfirmasi')) {
                $data['bukti_konfirmasi'] = $request->file('bukti_konfirmasi')->store('terminasi/bukti_konfirmasi', 'public');
            }

            $terminasi = TerminasiPelanggan::create($data);

            activity()
                ->performedOn($pelanggan)
                ->causedBy(auth()->user())
                ->withProperties([
                    'alasan' => $request->alasan,
                    'keterangan' => $request->keterangan,
                    'tanggal_terminasi' => $request->tanggal_terminasi,
                    'nomor_terminasi' => $nomor,
                    'penyetuju_pelanggan' => $request->penyetuju_pelanggan,
                    'penyetuju_jabatan' => $request->penyetuju_jabatan,
                ])
                ->log('Membuat terminasi: ' . $pelanggan->nama_corporate);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Terminasi berhasil dibuat dengan nomor ' . $nomor, 'statistics' => $this->getStatistics()]);
            }
            return redirect()->back()->with('success', 'Proses terminasi berhasil dimulai');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $terminasi = TerminasiPelanggan::with(['pelanggan', 'teknisi', 'lampirans.creator'])
                ->findOrFail($id);

            $allocatedBarangs = collect();
            if ($terminasi->pelanggan) {
                $allocatedBarangs = WorkOrderSurveiBarang::with(['barang', 'workorderSurvei'])
                    ->whereHas('workorderSurvei', fn($q) =>
                        $q->where('pelanggan_id', $terminasi->pelanggan_corporate_id)
                          ->where('status', 'selesai')
                    )
                    ->where('status_alokasi', 'dialokasikan')
                    ->get();
            }

            $step1Perangkat = [];
            if ($terminasi->perangkat_ditarik && count($terminasi->perangkat_ditarik) > 0) {
                $step1Perangkat = $terminasi->perangkat_ditarik;
            } else {
                foreach ($allocatedBarangs as $wb) {
                    $step1Perangkat[] = [
                        'barang_id' => $wb->barang_id,
                        'kode' => $wb->barang->kode_barang ?? '',
                        'nama' => $wb->barang->nama_barang ?? '',
                        'kondisi' => 'baik',
                        'jumlah' => $wb->jumlah,
                        'keterangan' => '',
                        'milik_perusahaan' => true,
                    ];
                }
            }

            $existingFotoMap = [];
            $existingPortLampiran = null;
            foreach ($terminasi->lampirans as $lamp) {
                if (str_starts_with($lamp->keterangan, 'Foto: ')) {
                    $existingFotoMap[substr($lamp->keterangan, 6)] = $lamp;
                } elseif (str_starts_with($lamp->keterangan, 'Bukti Port ODP/OLT')) {
                    $existingPortLampiran = $lamp;
                }
            }

            $currentStep = 1;
            if ($terminasi->status === 'proses') {
                $stepParam = (int) request('step', 1);
                if (in_array($stepParam, [1, 2, 3])) {
                    $currentStep = $stepParam;
                } elseif ($terminasi->catatan) {
                    $currentStep = 3;
                } elseif ($terminasi->perangkat_ditarik && count($terminasi->perangkat_ditarik) > 0) {
                    $currentStep = 2;
                }
            }

            $detailSteps = ['Pencatatan Perangkat', 'Catatan & Verifikasi', 'Finalisasi'];
            $barangs = Barang::orderBy('nama_barang')->get();

            return view('terminasi.show', compact('terminasi', 'step1Perangkat', 'existingFotoMap', 'existingPortLampiran', 'currentStep', 'detailSteps', 'barangs'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function pilihTeknisi(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'teknisi_1' => 'required|exists:pegawais,id',
                'teknisi_2' => 'nullable|array',
                'teknisi_2.*' => 'exists:pegawais,id',
            ], [
                'teknisi_1.required' => 'Teknisi utama wajib dipilih',
                'teknisi_1.exists' => 'Teknisi tidak valid',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);
            $terminasi->update([
                'teknisi_1' => $request->teknisi_1,
                'teknisi_2' => $request->teknisi_2,
                'status' => 'menunggu_teknisi',
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Menugaskan teknisi ke terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Teknisi berhasil ditugaskan', 'statistics' => $this->getStatistics()]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function mulai($id)
    {
        try {
            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);
            if ($terminasi->status !== 'menunggu_teknisi') {
                return response()->json(['success' => false, 'message' => 'Terminasi harus dalam status Ditugaskan'], 400);
            }

            $terminasi->update([
                'jam_mulai' => now()->format('H:i:s'),
                'status' => 'proses',
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Memulai proses terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Proses terminasi dimulai', 'statistics' => $this->getStatistics()]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function simpanBarang(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);
            if ($terminasi->status !== 'proses') {
                return response()->json(['success' => false, 'message' => 'Terminasi harus dalam status Proses'], 400);
            }

            $perangkatDitarik = [];
            if ($request->perangkat_ditarik) {
                foreach ($request->perangkat_ditarik as $index => $item) {
                    $barang = null;
                    if (!empty($item['barang_id'])) {
                        $barang = Barang::find($item['barang_id']);
                    }

        $entry = [
            'barang_id' => $item['barang_id'] ?? null,
            'nama' => $barang ? $barang->nama_barang : ($item['nama'] ?? ''),
            'kode' => $barang ? $barang->kode_barang : ($item['kode'] ?? ''),
            'sn' => '',
            'kondisi' => $item['kondisi'] ?? 'baik',
            'jumlah' => (int)($item['jumlah'] ?? 1),
            'milik_perusahaan' => true,
            'keterangan' => $item['keterangan'] ?? '',
        ];
                    $perangkatDitarik[] = $entry;

                    $file = $request->file('perangkat_ditarik.' . $index . '.foto');
                    if ($file) {
                        $namaFoto = 'Foto: ' . ($entry['nama'] ?? 'Perangkat');
                        $oldLampirans = $terminasi->lampirans()
                            ->where('keterangan', $namaFoto)->get();
                        foreach ($oldLampirans as $l) {
                            Storage::disk('public')->delete($l->file);
                            $l->delete();
                        }
                        $path = $file->store('terminasi/lampiran', 'public');
                        TerminasiLampiran::create([
                            'terminasi_id' => $terminasi->id,
                            'file' => $path,
                            'keterangan' => $namaFoto,
                            'created_by' => auth()->id(),
                        ]);
                    }
                }
            }

            $portFile = $request->file('port_odp_bukti');
            $keteranganPort = $request->keterangan_port;
            if ($portFile) {
                $oldPorts = $terminasi->lampirans()
                    ->where('keterangan', 'like', 'Bukti Port ODP/OLT%')->get();
                foreach ($oldPorts as $l) {
                    Storage::disk('public')->delete($l->file);
                    $l->delete();
                }
                $path = $portFile->store('terminasi/lampiran', 'public');
                TerminasiLampiran::create([
                    'terminasi_id' => $terminasi->id,
                    'file' => $path,
                    'keterangan' => 'Bukti Port ODP/OLT' . ($keteranganPort ? ': ' . $keteranganPort : ''),
                    'created_by' => auth()->id(),
                ]);
            }
            if ($portFile || $keteranganPort) {
                $catatanBaru = '';
                if ($keteranganPort) {
                    $catatanBaru = 'Port ODP/OLT: ' . $keteranganPort;
                }
                if ($catatanBaru) {
                    $terminasi->update([
                        'catatan' => ($terminasi->catatan ? $terminasi->catatan . "\n\n" : '') . $catatanBaru,
                    ]);
                }
            }

            $terminasi->update([
                'perangkat_ditarik' => $perangkatDitarik,
                'updated_by' => auth()->id(),
            ]);

            $currentNames = collect($perangkatDitarik)->pluck('nama')->filter()->values();
            $orphanedLampirans = $terminasi->lampirans()
                ->where('keterangan', 'like', 'Foto: %')
                ->get()
                ->filter(function ($l) use ($currentNames) {
                    $name = substr($l->keterangan, 6);
                    return !$currentNames->contains($name);
                });
            foreach ($orphanedLampirans as $l) {
                Storage::disk('public')->delete($l->file);
                $l->delete();
            }

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Mencatat barang terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Barang berhasil dicatat', 'redirect' => route('terminasi.show', [$terminasi->id, 'step' => 2])]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function hapusPerangkat($id, $index)
    {
        try {
            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);
            if ($terminasi->status !== 'proses') {
                return response()->json(['success' => false, 'message' => 'Terminasi harus dalam status Proses'], 400);
            }

            $perangkat = $terminasi->perangkat_ditarik ?? [];

            if (!isset($perangkat[$index])) {
                return response()->json(['success' => false, 'message' => 'Perangkat tidak ditemukan'], 404);
            }

            $nama = $perangkat[$index]['nama'] ?? null;
            if ($nama) {
                $lampirans = $terminasi->lampirans()
                    ->where('keterangan', 'Foto: ' . $nama)
                    ->get();
                foreach ($lampirans as $l) {
                    Storage::disk('public')->delete($l->file);
                    $l->delete();
                }
            }

            array_splice($perangkat, $index, 1);
            $terminasi->update([
                'perangkat_ditarik' => array_values($perangkat),
                'updated_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Menghapus perangkat dari terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Perangkat berhasil dihapus']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function simpanCatatan(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);
            if ($terminasi->status !== 'proses') {
                return response()->json(['success' => false, 'message' => 'Terminasi harus dalam status Proses'], 400);
            }

            if ($request->catatan) {
                $catatan = $terminasi->catatan;
                $catatan = ($catatan ? $catatan . "\n\n" : '') . $request->catatan;
                $terminasi->update([
                    'catatan' => $catatan,
                    'updated_by' => auth()->id(),
                ]);
            }

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Mencatat catatan terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Catatan berhasil disimpan', 'redirect' => route('terminasi.show', [$terminasi->id, 'step' => 3])]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function selesai(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);
            if ($terminasi->status !== 'proses') {
                return response()->json(['success' => false, 'message' => 'Terminasi harus dalam status Proses'], 400);
            }

            $pelanggan = $terminasi->pelanggan;

            // Use perangkat_ditarik from DB
            $perangkatDitarik = $terminasi->perangkat_ditarik ?? [];

            // Process stock returns
            foreach ($perangkatDitarik as $item) {
                if (!empty($item['milik_perusahaan']) && !empty($item['barang_id'])) {
                    $barang = Barang::find($item['barang_id']);
                    if ($barang) {
                        $stokSebelum = $barang->stok_sekarang;
                        $barang->increment('stok_sekarang', $item['jumlah'] ?? 1);

                        StokMutasi::create([
                            'barang_id' => $item['barang_id'],
                            'pelanggan_id' => $terminasi->pelanggan_corporate_id,
                            'tipe' => 'masuk',
                            'jumlah' => $item['jumlah'] ?? 1,
                            'stok_sebelum' => $stokSebelum,
                            'stok_sesudah' => $barang->stok_sekarang,
                            'keterangan' => 'Return terminasi: ' . $terminasi->nomor_terminasi,
                            'created_by' => auth()->id(),
                        ]);
                    }
                }
            }

            $terminasi->update([
                'jam_selesai' => now()->format('H:i:s'),
                'status' => 'selesai',
                'updated_by' => auth()->id(),
            ]);

            $pelanggan->update([
                'status_pelanggan' => 'terminate',
                'status_internet' => 'nonaktif',
            ]);

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->withProperties(['perangkat_ditarik' => $perangkatDitarik])
                ->log('Menyelesaikan terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Terminasi selesai']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function storeLampiran(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
                'keterangan' => 'nullable|string',
            ], [
                'file.required' => 'File wajib diupload',
                'file.mimes' => 'Format file harus jpg, jpeg, png, atau pdf',
                'file.max' => 'Ukuran file maksimal 5MB',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);
            $file = $request->file('file');
            $path = $file->store('terminasi/lampiran', 'public');

            $lampiran = TerminasiLampiran::create([
                'terminasi_id' => $terminasi->id,
                'file' => $path,
                'keterangan' => $request->keterangan,
                'created_by' => auth()->id(),
            ]);

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Menambahkan lampiran ke terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Lampiran berhasil diupload']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function addLampiran(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'files' => 'required|array',
                'files.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
            ], [
                'files.required' => 'File wajib diupload',
                'files.*.mimes' => 'Format file harus jpg, jpeg, png, atau pdf',
                'files.*.max' => 'Ukuran file maksimal 5MB',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);
            $uploaded = [];

            foreach ($request->file('files') as $file) {
                $path = $file->store('terminasi/lampiran', 'public');
                $lampiran = TerminasiLampiran::create([
                    'terminasi_id' => $terminasi->id,
                    'file' => $path,
                    'created_by' => auth()->id(),
                ]);
                $uploaded[] = $lampiran;
            }

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Menambahkan ' . count($uploaded) . ' lampiran ke terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => count($uploaded) . ' lampiran berhasil diupload']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function hapusLampiran($lampiranId)
    {
        try {
            DB::beginTransaction();

            $lampiran = TerminasiLampiran::findOrFail($lampiranId);
            $terminasi = $lampiran->terminasi;

            if (!in_array($terminasi->status, ['menunggu_penunjukan_teknisi', 'menunggu_teknisi', 'proses'])) {
                return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus lampiran pada terminasi yang sudah selesai'], 400);
            }

            Storage::disk('public')->delete($lampiran->file);
            $lampiran->delete();

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Menghapus lampiran terminasi: ' . $terminasi->nomor_terminasi);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Lampiran berhasil dihapus']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $terminasi = TerminasiPelanggan::findOrFail($id);

            // If terminasi was completed, restore pelanggan for re-testing
            if ($terminasi->status === 'selesai' && $terminasi->pelanggan) {
                $terminasi->pelanggan->update([
                    'status_pelanggan' => 'aktif',
                    'status_internet' => 'aktif',
                ]);
            }

            foreach ($terminasi->lampirans as $lampiran) {
                Storage::disk('public')->delete($lampiran->file);
            }

            activity()
                ->performedOn($terminasi)
                ->causedBy(auth()->user())
                ->log('Menghapus terminasi: ' . $terminasi->nomor_terminasi);

            $terminasi->delete();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Terminasi berhasil dihapus', 'statistics' => $this->getStatistics()]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    private function generateNomorTerminasi()
    {
        $year = date('Y');
        $last = TerminasiPelanggan::where('nomor_terminasi', 'like', "TRM/FBT/{$year}-%")
            ->orderBy('nomor_terminasi', 'desc')
            ->first();

        if ($last) {
            preg_match('/(\d+)$/', $last->nomor_terminasi, $matches);
            $nextNum = intval($matches[1]) + 1;
        } else {
            $nextNum = 1;
        }

        return 'TRM/FBT/' . $year . '-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }
}
