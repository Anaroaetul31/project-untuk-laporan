<?php

namespace App\Http\Controllers;

use App\Models\Cluster;
use App\Models\Flag;
use App\Models\Pegawai;
use App\Models\PelangganCorporate;
use App\Models\PelangganCorporateLampiran;
use App\Models\PelangganCorporateService;
use App\Models\PelangganPIC;
use App\Models\Rekening;
use App\Models\Service;
use App\Models\Vendor;
use App\Models\WilayahPelayanan;
use App\Models\WorkOrderSurvei;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\Village;
use Yajra\DataTables\Facades\DataTables;

class CalonPelangganCorporateController extends Controller
{
    /**
     * List of active pegawai to use as agent options.
     */
    private function getAgents()
    {
        return Pegawai::where('is_active', true)
            ->orderBy('nama')
            ->get(['nip as kode', 'nama']);
    }

    /**
     * Replace all service rows for a pelanggan. Satuan & pajak selalu diambil dari
     * data master_services saat ini, bukan dari input klien.
     */
    private function saveServices(PelangganCorporate $pelanggan, Request $request): void
    {
        PelangganCorporateService::where('pelanggan_id', $pelanggan->id)->delete();

        foreach ($request->input('service', []) as $item) {
            if (empty($item['master_service_id'])) {
                continue;
            }

            $service = Service::find($item['master_service_id']);

            if (!$service) {
                continue;
            }

            PelangganCorporateService::create([
                'pelanggan_id' => $pelanggan->id,
                'corporate_service_id' => $service->id,
                'deskripsi' => $item['deskripsi'] ?? null,
                'vendor' => $item['vendor'] ?? null,
                'harga' => $item['harga'] ?? null,
                'unit' => optional($service->satuan)->nama_satuan,
                'ppn' => $service->is_ppn,
            ]);
        }
    }

    /**
     * Generate nomor WO Survei, format sama dengan WorkOrderSurveiController: WO/S/FBT/{tahun}-{urut}.
     */
    private function generateNomorWo(): string
    {
        $year = date('Y');
        $lastWo = WorkOrderSurvei::where('nomor_wo', 'like', "WO/S/FBT/{$year}-%")
            ->orderBy('nomor_wo', 'desc')
            ->first();

        if ($lastWo) {
            preg_match('/(\d+)$/', $lastWo->nomor_wo, $matches);
            $nextNum = intval($matches[1]) + 1;
        } else {
            $nextNum = 1;
        }

        return 'WO/S/FBT/' . $year . '-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Buat WO Survei dari data calon pelanggan yang baru dilengkapi, lalu majukan
     * status_progress pelanggan ke tahap survey. Dijaga agar hanya berjalan sekali
     * per pelanggan (tidak duplikat kalau data calon diedit lagi).
     */
    private function createWorkOrderFromCalon(PelangganCorporate $pelanggan): ?WorkOrderSurvei
    {
        if (WorkOrderSurvei::where('pelanggan_id', $pelanggan->id)->exists()) {
            return null;
        }

        $wo = WorkOrderSurvei::create([
            'pelanggan_id' => $pelanggan->id,
            'nomor_wo' => $this->generateNomorWo(),
            'tanggal' => now()->toDateString(),
            'status' => 'menunggu_penunjukan_teknisi',
        ]);

        $pelanggan->update(['status_progress' => 'survey']);

        if (function_exists('activity')) {
            activity()
                ->performedOn($wo)
                ->causedBy(auth()->user())
                ->log('Membuat Work Order Survei otomatis dari calon pelanggan corporate: ' . $wo->nomor_wo);
        }

        return $wo;
    }

    private function badgeHtml(?string $value, array $classMap, string $defaultClass): string
    {
        if (empty($value)) {
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">-</span>';
        }

        $class = $classMap[$value] ?? $defaultClass;

        return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md ' . $class . '">' . e($value) . '</span>';
    }

    /**
     * Log activity for this module. log_name is always 'calon_pelanggan_corporate';
     * subject_id is set from $pelanggan when available.
     */
    private function logActivity(?PelangganCorporate $pelanggan, string $description, array $properties = []): void
    {
        $activity = activity('calon_pelanggan_corporate')->causedBy(auth()->user());

        if ($pelanggan) {
            $activity->performedOn($pelanggan);
        }

        if (!empty($properties)) {
            $activity->withProperties($properties);
        }

        $activity->log($description);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('calon_pelanggan_corporate.index');
    }

    /**
     * Get data for DataTables.
     */
    public function getData(Request $request)
    {
        try {
            if (!auth()->user()->can('read-pelanggancorporate')) {
                $this->logActivity(null, 'Gagal melihat daftar calon pelanggan corporate: tidak memiliki izin');

                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk melihat data calon pelanggan corporate'
                ], 403);
            }

            if ($request->ajax()) {
                $pelanggan = PelangganCorporate::with(['pics' => function ($query) {
                    $query->where('jenis_pic', 'main');
                }])->whereNull('kode_pelanggan_corporate')->select('pelanggan_corporates.*');

                $this->logActivity(null, 'Melihat daftar data calon pelanggan corporate');

                return DataTables::of($pelanggan)
                    ->addIndexColumn()
                    ->addColumn('name', function ($row) {
                        return $row->nama_corporate;
                    })
                    ->addColumn('kontak', function ($row) {
                        return $row->kontak_corporate;
                    })
                    ->addColumn('email', function ($row) {
                        return $row->email_corporate;
                    })
                    ->addColumn('main_pic', function ($row) {
                        return optional($row->pics->first())->nama ?? '-';
                    })
                    ->addColumn('agent', function ($row) {
                        return $row->kode_agent ?? '-';
                    })
                    ->addColumn('status', function ($row) {
                        return $this->badgeHtml($row->status_pelanggan, [
                            'aktif' => 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400',
                            'prospek' => 'bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200',
                        ], 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400');
                    })
                    ->addColumn('progress', function ($row) {
                        return $this->badgeHtml($row->status_progress, [], 'bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200');
                    })
                    ->addColumn('aksi', function ($row) {
                        $showUrl = route('calon_pelanggan_corporate.show', $row->id);
                        $html = '<div class="flex items-center justify-center gap-2">
                            <a href="' . $showUrl . '" title="Lihat Detail" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer inline-flex">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                        ';

                        if (auth()->user()->can('update-pelanggancorporate') && $row->status_progress === 'admin') {
                            $editUrl = route('calon_pelanggan_corporate.edit', $row->id);
                            $html .= '
                                <a href="' . $editUrl . '" title="Lengkapi Data" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer inline-flex">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                            ';
                        }

                        if (auth()->user()->can('delete-pelanggancorporate')) {
                            $html .= '
                                <button type="button" onclick="hapusCalonPelanggan(' . $row->id . ')" title="Hapus" class="p-1.5 text-red-400 hover:text-red-700 cursor-pointer inline-flex">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" />
                                    </svg>
                                </button>
                            ';
                        }

                        $html .= '</div>';

                        return $html;
                    })
                    ->rawColumns(['status', 'progress', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal mengambil data calon pelanggan corporate: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            if (!auth()->user()->can('create-pelanggancorporate')) {
                $this->logActivity(null, 'Gagal membuka form tambah calon pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk menambahkan calon pelanggan corporate');
            }

            $agents = $this->getAgents();
            $banks = Rekening::where('is_active', true)->orderBy('nomor_rekening')->get();
            $services = Service::with('satuan')->orderBy('nama_service')->get();
            $flags = Flag::orderBy('nama')->get();
            $syarat_bayar_options = [7, 15, 25, 30, 60];
            $provinces = Province::orderBy('name')->get();
            $wilayah_pelayanans = WilayahPelayanan::where('zone_server', '!=', '')->orderBy('zone_name')->get();
            $clusters = collect();

            $this->logActivity(null, 'Membuka form tambah calon pelanggan corporate');

            return view('calon_pelanggan_corporate.create', compact('agents', 'banks', 'services', 'flags', 'syarat_bayar_options', 'provinces', 'wilayah_pelayanans', 'clusters'));
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuka form tambah calon pelanggan corporate: ' . $e->getMessage());

            return redirect()->route('calon_pelanggan_corporate.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage. kode_pelanggan_corporate belum bisa diisi
     * di alur ini, tetap null sampai ada alur lain yang mengisinya.
     */
    public function store(Request $request)
    {
        try {
            if (!auth()->user()->can('create-pelanggancorporate')) {
                $this->logActivity(null, 'Gagal menambahkan calon pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk menambahkan calon pelanggan corporate');
            }

            $validator = Validator::make($request->all(), [
                'nama_corporate' => 'required|string|max:255',
                'kontak_corporate' => 'required|string|max:50',
                'email_corporate' => 'required|email|max:255',
                'npwp_corporate' => 'required|string|max:50',
                'alamat_corporate' => 'required|string',
                'provinsi_id' => 'nullable|exists:indonesia_provinces,id',
                'kota_id' => 'nullable|exists:indonesia_cities,id',
                'kecamatan_id' => 'nullable|exists:indonesia_districts,id',
                'kelurahan_id' => 'nullable|exists:indonesia_villages,id',
                'titik_koordinat' => 'nullable|string|max:100',
                'cluster_id' => 'nullable|exists:master_clusters,id',
                'wilayah_pelayanan_id' => 'nullable|exists:master_wilayah_pelayanan,zone_code',
                'kode_agent' => 'required|string|max:50',
                'syarat_bayar' => 'required|integer|in:7,15,25,30,60',
                'master_rekening_id' => 'required|exists:master_rekenings,id',
                'flag' => 'nullable|exists:master_flags,code',
                'form_order' => 'nullable|array',
                'form_order.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
                'lampiran' => 'nullable|array',
                'lampiran.*.nama_lampiran' => 'required_with:lampiran.*.file|string|max:255',
                'lampiran.*.file' => 'nullable|array',
                'lampiran.*.file.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
                'main_pic.nama' => 'required|string|max:255',
                'main_pic.bagian' => 'nullable|string|max:255',
                'main_pic.jabatan' => 'nullable|string|max:255',
                'main_pic.email' => 'nullable|email|max:255',
                'main_pic.kontak' => 'nullable|string|max:50',
                'finance_pic.nama' => 'required|string|max:255',
                'finance_pic.bagian' => 'nullable|string|max:255',
                'finance_pic.jabatan' => 'nullable|string|max:255',
                'finance_pic.email' => 'nullable|email|max:255',
                'finance_pic.kontak' => 'nullable|string|max:50',
                'teknis_pic.nama' => 'required|string|max:255',
                'teknis_pic.bagian' => 'nullable|string|max:255',
                'teknis_pic.jabatan' => 'nullable|string|max:255',
                'teknis_pic.email' => 'nullable|email|max:255',
                'teknis_pic.kontak' => 'nullable|string|max:50',
                'service' => 'nullable|array',
                'service.*.master_service_id' => 'nullable|exists:master_services,id',
                'service.*.deskripsi' => 'nullable|string|max:255',
                'service.*.vendor' => 'nullable|string|max:255',
                'service.*.harga' => 'nullable|numeric|min:0',
            ]);

            if ($validator->fails()) {
                $this->logActivity(null, 'Gagal menambahkan calon pelanggan corporate: validasi gagal', [
                    'errors' => $validator->errors()->toArray(),
                ]);

                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            $pelanggan = PelangganCorporate::create([
                'nama_corporate' => $request->nama_corporate,
                'kontak_corporate' => $request->kontak_corporate,
                'email_corporate' => $request->email_corporate,
                'npwp_corporate' => $request->npwp_corporate,
                'alamat_corporate' => $request->alamat_corporate,
                'provinsi_id' => $request->provinsi_id,
                'kota_id' => $request->kota_id,
                'kecamatan_id' => $request->kecamatan_id,
                'kelurahan_id' => $request->kelurahan_id,
                'wilayah_pelayanan_id' => $request->wilayah_pelayanan_id,
                'titik_koordinat' => $request->titik_koordinat,
                'cluster_id' => $request->cluster_id,
                'kode_agent' => $request->kode_agent,
                'syarat_bayar' => $request->syarat_bayar,
                'master_rekening_id' => $request->master_rekening_id,
                'flag' => $request->flag,
                'status_pelanggan' => 'prospek',
                'status_progress' => 'admin',
                'status_internet' => 'nonaktif',
            ]);

            // PIC: main, finance, teknis
            foreach (['main', 'finance', 'teknis'] as $jenis_pic) {
                $pic = $request->input($jenis_pic . '_pic', []);

                if (!empty($pic['nama'])) {
                    PelangganPIC::create([
                        'pelanggan_corporate_id' => $pelanggan->id,
                        'jenis_pic' => $jenis_pic,
                        'nama' => $pic['nama'],
                        'bagian' => $pic['bagian'] ?? null,
                        'jabatan' => $pic['jabatan'] ?? null,
                        'email' => $pic['email'] ?? null,
                        'kontak' => $pic['kontak'] ?? null,
                    ]);
                }
            }

            // Form Order (bisa banyak file, tanpa nama custom)
            if ($request->hasFile('form_order')) {
                foreach ($request->file('form_order') as $file) {
                    $path = $file->store('pelanggan_corporate/form_order', 'public');

                    PelangganCorporateLampiran::create([
                        'pelanggan_corporate_id' => $pelanggan->id,
                        'kategori' => 'form_order',
                        'nama_file' => $file->getClientOriginalName(),
                        'path_file' => $path,
                    ]);
                }
            }

            // Lampiran (nama custom, bisa lebih dari satu file per nama, disimpan satu row per file)
            foreach ($request->input('lampiran', []) as $index => $item) {
                if (empty($item['nama_lampiran']) || !$request->hasFile("lampiran.$index.file")) {
                    continue;
                }

                foreach ($request->file("lampiran.$index.file") as $file) {
                    $path = $file->store('pelanggan_corporate/lampiran', 'public');

                    PelangganCorporateLampiran::create([
                        'pelanggan_corporate_id' => $pelanggan->id,
                        'kategori' => 'lampiran',
                        'nama_file' => $item['nama_lampiran'],
                        'path_file' => $path,
                    ]);
                }
            }

            $this->saveServices($pelanggan, $request);

            $this->logActivity($pelanggan, 'Menambahkan calon pelanggan corporate baru: ' . $pelanggan->nama_corporate, [
                'attributes' => $pelanggan->toArray(),
            ]);

            DB::commit();

            return redirect()->route('calon_pelanggan_corporate.index')->with('success', 'Calon pelanggan corporate berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();

            $this->logActivity(isset($pelanggan) ? $pelanggan : null, 'Gagal menambahkan calon pelanggan corporate: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $pelanggan = PelangganCorporate::with([
                'provinsi',
                'kota',
                'kecamatan',
                'kelurahan',
                'wilayahPelayanan',
                'cluster',
                'rekening',
                'pics',
                'lampiran',
            ])->whereNull('kode_pelanggan_corporate')->findOrFail($id);

            if (!auth()->user()->can('read-pelanggancorporate')) {
                $this->logActivity($pelanggan, 'Gagal melihat detail calon pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk melihat detail calon pelanggan corporate');
            }

            $pics_by_jenis = $pelanggan->pics->keyBy('jenis_pic');
            $form_orders = $pelanggan->lampiran->where('kategori', 'form_order');
            $lampiran_groups = $pelanggan->lampiran->where('kategori', 'lampiran')->groupBy('nama_file');
            $pelanggan_services = PelangganCorporateService::with('service.satuan')->where('pelanggan_id', $pelanggan->id)->get();

            $this->logActivity($pelanggan, 'Melihat detail calon pelanggan corporate: ' . $pelanggan->nama_corporate);

            return view('calon_pelanggan_corporate.show', compact('pelanggan', 'pics_by_jenis', 'form_orders', 'lampiran_groups', 'pelanggan_services'));
        } catch (\Exception $e) {
            $this->logActivity(isset($pelanggan) ? $pelanggan : null, 'Gagal melihat detail calon pelanggan corporate: ' . $e->getMessage());

            return redirect()->route('calon_pelanggan_corporate.index')->with('error', 'Data calon pelanggan corporate tidak ditemukan');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $pelanggan = PelangganCorporate::with(['pics', 'lampiran'])->findOrFail($id);

            if (!auth()->user()->can('update-pelanggancorporate')) {
                $this->logActivity($pelanggan, 'Gagal membuka form edit calon pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk mengedit calon pelanggan corporate');
            }

            if ($pelanggan->status_progress !== 'admin') {
                $this->logActivity($pelanggan, 'Gagal membuka form edit calon pelanggan corporate: data sudah tidak bisa diubah');

                return redirect()->route('calon_pelanggan_corporate.index')->with('error', 'Data calon pelanggan ini sudah dilengkapi dan tidak bisa diubah lagi');
            }

            $agents = $this->getAgents();
            $banks = Rekening::where('is_active', true)->orderBy('nomor_rekening')->get();
            $services = Service::with('satuan')->orderBy('nama_service')->get();
            $vendors = Vendor::orderBy('nama_vendor')->get();
            $flags = Flag::orderBy('nama')->get();
            $pelanggan_services = PelangganCorporateService::with('service.satuan')->where('pelanggan_id', $pelanggan->id)->get();
            $syarat_bayar_options = [7, 15, 25, 30, 60];
            $provinces = Province::orderBy('name')->get();
            $wilayah_pelayanans = WilayahPelayanan::where('zone_server', '!=', '')->orderBy('zone_name')->get();

            $province = $pelanggan->provinsi_id ? Province::find($pelanggan->provinsi_id) : null;
            $city = $pelanggan->kota_id ? City::find($pelanggan->kota_id) : null;
            $district = $pelanggan->kecamatan_id ? District::find($pelanggan->kecamatan_id) : null;
            $wilayahPelayanan = $pelanggan->wilayah_pelayanan_id ? WilayahPelayanan::where('zone_code', $pelanggan->wilayah_pelayanan_id)->first() : null;

            $cities = $province ? City::where('province_code', $province->code)->orderBy('name')->get(['id', 'name']) : collect();
            $districts = $city ? District::where('city_code', $city->code)->orderBy('name')->get(['id', 'name']) : collect();
            $villages = $district ? Village::where('district_code', $district->code)->orderBy('name')->get(['id', 'name']) : collect();
            $clusters = $wilayahPelayanan ? Cluster::where('wilayah_pelayanan_id', $wilayahPelayanan->id)->orderBy('nama')->get() : collect();

            $pics_by_jenis = $pelanggan->pics->keyBy('jenis_pic');
            $form_orders = $pelanggan->lampiran->where('kategori', 'form_order');
            $lampiran_groups = $pelanggan->lampiran->where('kategori', 'lampiran')->groupBy('nama_file');

            $this->logActivity($pelanggan, 'Membuka form edit calon pelanggan corporate: ' . $pelanggan->nama_corporate);

            return view('calon_pelanggan_corporate.edit', compact(
                'pelanggan',
                'agents',
                'banks',
                'services',
                'vendors',
                'flags',
                'pelanggan_services',
                'syarat_bayar_options',
                'provinces',
                'wilayah_pelayanans',
                'clusters',
                'cities',
                'districts',
                'villages',
                'pics_by_jenis',
                'form_orders',
                'lampiran_groups'
            ));
        } catch (\Exception $e) {
            $this->logActivity(isset($pelanggan) ? $pelanggan : null, 'Gagal membuka form edit calon pelanggan corporate: ' . $e->getMessage());

            return redirect()->route('calon_pelanggan_corporate.index')->with('error', 'Data calon pelanggan corporate tidak ditemukan');
        }
    }

    /**
     * Update the specified resource in storage. kode_pelanggan_corporate belum bisa diisi
     * di alur ini, tetap null sampai ada alur lain yang mengisinya.
     */
    public function update(Request $request, string $id)
    {
        try {
            $pelanggan = PelangganCorporate::findOrFail($id);

            if (!auth()->user()->can('update-pelanggancorporate')) {
                $this->logActivity($pelanggan, 'Gagal memperbarui calon pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk mengedit calon pelanggan corporate');
            }

            if ($pelanggan->status_progress !== 'admin') {
                $this->logActivity($pelanggan, 'Gagal memperbarui calon pelanggan corporate: data sudah tidak bisa diubah');

                return redirect()->route('calon_pelanggan_corporate.index')->with('error', 'Data calon pelanggan ini sudah dilengkapi dan tidak bisa diubah lagi');
            }

            $validator = Validator::make($request->all(), [
                'nama_corporate' => 'required|string|max:255',
                'kontak_corporate' => 'required|string|max:50',
                'email_corporate' => 'required|email|max:255',
                'npwp_corporate' => 'required|string|max:50',
                'alamat_corporate' => 'required|string',
                'provinsi_id' => 'nullable|exists:indonesia_provinces,id',
                'kota_id' => 'nullable|exists:indonesia_cities,id',
                'kecamatan_id' => 'nullable|exists:indonesia_districts,id',
                'kelurahan_id' => 'nullable|exists:indonesia_villages,id',
                'wilayah_pelayanan_id' => 'nullable|exists:master_wilayah_pelayanan,zone_code',
                'kode_agent' => 'required|string|max:50',
                'titik_koordinat' => 'nullable|string|max:100',
                'cluster_id' => 'nullable|exists:master_clusters,id',
                'syarat_bayar' => 'required|integer|in:7,15,25,30,60',
                'master_rekening_id' => 'required|exists:master_rekenings,id',
                'flag' => 'nullable|exists:master_flags,code',
                'form_order' => 'nullable|array',
                'form_order.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
                'lampiran' => 'nullable|array',
                'lampiran.*.nama_lampiran' => 'required_with:lampiran.*.file|string|max:255',
                'lampiran.*.file' => 'nullable|array',
                'lampiran.*.file.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
                'hapus_lampiran' => 'nullable|array',
                'hapus_lampiran.*' => 'integer|exists:pelanggan_corporate_lampirans,id',
                'main_pic.nama' => 'required|string|max:255',
                'main_pic.bagian' => 'nullable|string|max:255',
                'main_pic.jabatan' => 'nullable|string|max:255',
                'main_pic.email' => 'nullable|email|max:255',
                'main_pic.kontak' => 'nullable|string|max:50',
                'finance_pic.nama' => 'required|string|max:255',
                'finance_pic.bagian' => 'nullable|string|max:255',
                'finance_pic.jabatan' => 'nullable|string|max:255',
                'finance_pic.email' => 'nullable|email|max:255',
                'finance_pic.kontak' => 'nullable|string|max:50',
                'teknis_pic.nama' => 'required|string|max:255',
                'teknis_pic.bagian' => 'nullable|string|max:255',
                'teknis_pic.jabatan' => 'nullable|string|max:255',
                'teknis_pic.email' => 'nullable|email|max:255',
                'teknis_pic.kontak' => 'nullable|string|max:50',
                'service' => 'nullable|array',
                'service.*.master_service_id' => 'nullable|exists:master_services,id',
                'service.*.deskripsi' => 'nullable|string|max:255',
                'service.*.vendor' => 'nullable|string|max:255',
                'service.*.harga' => 'nullable|numeric|min:0',
            ]);

            if ($validator->fails()) {
                $this->logActivity($pelanggan, 'Gagal memperbarui calon pelanggan corporate: validasi gagal', [
                    'errors' => $validator->errors()->toArray(),
                ]);

                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            $old_data = $pelanggan->toArray();

            $pelanggan->update([
                'nama_corporate' => $request->nama_corporate,
                'kontak_corporate' => $request->kontak_corporate,
                'email_corporate' => $request->email_corporate,
                'npwp_corporate' => $request->npwp_corporate,
                'alamat_corporate' => $request->alamat_corporate,
                'provinsi_id' => $request->provinsi_id,
                'kota_id' => $request->kota_id,
                'kecamatan_id' => $request->kecamatan_id,
                'kelurahan_id' => $request->kelurahan_id,
                'wilayah_pelayanan_id' => $request->wilayah_pelayanan_id,
                'titik_koordinat' => $request->titik_koordinat,
                'cluster_id' => $request->cluster_id,
                'kode_agent' => $request->kode_agent,
                'syarat_bayar' => $request->syarat_bayar,
                'master_rekening_id' => $request->master_rekening_id,
                'flag' => $request->flag,
            ]);

            // PIC: main, finance, teknis (update jika sudah ada, buat baru jika belum)
            foreach (['main', 'finance', 'teknis'] as $jenis_pic) {
                $pic = $request->input($jenis_pic . '_pic', []);

                if (!empty($pic['nama'])) {
                    PelangganPIC::updateOrCreate(
                        ['pelanggan_corporate_id' => $pelanggan->id, 'jenis_pic' => $jenis_pic],
                        [
                            'nama' => $pic['nama'],
                            'bagian' => $pic['bagian'] ?? null,
                            'jabatan' => $pic['jabatan'] ?? null,
                            'email' => $pic['email'] ?? null,
                            'kontak' => $pic['kontak'] ?? null,
                        ]
                    );
                }
            }

            // Hapus lampiran/form order yang dipilih untuk dihapus
            foreach ($request->input('hapus_lampiran', []) as $lampiran_id) {
                $lampiran = PelangganCorporateLampiran::where('pelanggan_corporate_id', $pelanggan->id)->find($lampiran_id);

                if ($lampiran) {
                    Storage::disk('public')->delete($lampiran->path_file);
                    $lampiran->delete();
                }
            }

            // Form Order baru (ditambahkan, tidak menghapus yang lama)
            if ($request->hasFile('form_order')) {
                foreach ($request->file('form_order') as $file) {
                    $path = $file->store('pelanggan_corporate/form_order', 'public');

                    PelangganCorporateLampiran::create([
                        'pelanggan_corporate_id' => $pelanggan->id,
                        'kategori' => 'form_order',
                        'nama_file' => $file->getClientOriginalName(),
                        'path_file' => $path,
                    ]);
                }
            }

            // Lampiran baru (ditambahkan, tidak menghapus yang lama)
            foreach ($request->input('lampiran', []) as $index => $item) {
                if (empty($item['nama_lampiran']) || !$request->hasFile("lampiran.$index.file")) {
                    continue;
                }

                foreach ($request->file("lampiran.$index.file") as $file) {
                    $path = $file->store('pelanggan_corporate/lampiran', 'public');

                    PelangganCorporateLampiran::create([
                        'pelanggan_corporate_id' => $pelanggan->id,
                        'kategori' => 'lampiran',
                        'nama_file' => $item['nama_lampiran'],
                        'path_file' => $path,
                    ]);
                }
            }

            $this->saveServices($pelanggan, $request);

            $wo = $this->createWorkOrderFromCalon($pelanggan);

            $this->logActivity($pelanggan, 'Melengkapi data calon pelanggan corporate: ' . $pelanggan->nama_corporate, [
                'old' => $old_data,
                'attributes' => $pelanggan->fresh()->toArray(),
            ]);

            DB::commit();

            $successMessage = 'Data calon pelanggan corporate berhasil diperbarui';

            if ($wo) {
                $successMessage .= ' dan Work Order Survei ' . $wo->nomor_wo . ' berhasil dibuat';
            }

            return redirect()->route('calon_pelanggan_corporate.index')->with('success', $successMessage);
        } catch (\Exception $e) {
            DB::rollBack();

            $this->logActivity(isset($pelanggan) ? $pelanggan : null, 'Gagal memperbarui calon pelanggan corporate: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $pelanggan = PelangganCorporate::whereNull('kode_pelanggan_corporate')->findOrFail($id);

            if (!auth()->user()->can('delete-pelanggancorporate')) {
                $this->logActivity($pelanggan, 'Gagal menghapus calon pelanggan corporate: tidak memiliki izin');

                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk menghapus calon pelanggan corporate'
                ], 403);
            }

            $nama = $pelanggan->nama_corporate;
            $pelanggan->delete();

            $this->logActivity(null, 'Menghapus calon pelanggan corporate: ' . $nama);

            return response()->json([
                'success' => true,
                'message' => 'Calon pelanggan corporate berhasil dihapus'
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == '23000') {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak dapat dihapus karena sedang digunakan di dokumen lain (seperti WO Survei atau Proposal).'
                ], 400);
            }
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan database saat menghapus data.'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
