<?php

namespace App\Http\Controllers;

use App\Models\Cluster;
use App\Models\Pegawai;
use App\Models\PelangganCorporate;
use App\Models\PelangganCorporateLampiran;
use App\Models\PelangganPIC;
use App\Models\Rekening;
use App\Models\Service;
use App\Models\WilayahPelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\Village;
use Yajra\DataTables\Facades\DataTables;

class PelangganCorporateController extends Controller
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

    private function badgeHtml(?string $value, array $classMap, string $defaultClass): string
    {
        if (empty($value)) {
            return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">-</span>';
        }

        $class = $classMap[$value] ?? $defaultClass;

        return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md ' . $class . '">' . e($value) . '</span>';
    }

    private function generateKodeCorporate(): string
    {
        $prefix = 'CORP' . now()->format('Ym');

        do {
            $kode = $prefix . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (PelangganCorporate::where('kode_corporate', $kode)->exists());

        return $kode;
    }

    /**
     * Log activity for this module. log_name is always 'pelanggan_corporate';
     * subject_id is set from $pelanggan when available.
     */
    private function logActivity(?PelangganCorporate $pelanggan, string $description, array $properties = []): void
    {
        $activity = activity('pelanggan_corporate')->causedBy(auth()->user());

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
        return view('pelanggan_corporate.index');
    }

    /**
     * Get data for DataTables.
     */
    public function getData(Request $request)
    {
        try {
            if (!auth()->user()->can('read-pelanggancorporate')) {
                $this->logActivity(null, 'Gagal melihat daftar pelanggan corporate: tidak memiliki izin');

                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk melihat data pelanggan corporate'
                ], 403);
            }

            if ($request->ajax()) {
                $pelanggan = PelangganCorporate::with(['pics' => function ($query) {
                    $query->where('jenis_pic', 'main');
                }])->select('pelanggan_corporates.*');

                $this->logActivity(null, 'Melihat daftar data pelanggan corporate');

                return DataTables::of($pelanggan)
                    ->addIndexColumn()
                    ->addColumn('customer_id', function ($row) {
                        return $row->kode_corporate;
                    })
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
                    ->addColumn('workorder', function ($row) {
                        return $row->status_progress ?? '-';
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
                    ->addColumn('status_internet', function ($row) {
                        return $this->badgeHtml($row->status_internet, [
                            'aktif' => 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400',
                        ], 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400');
                    })
                    ->addColumn('aksi', function ($row) {
                        $showUrl = route('pelanggan_corporate.show', $row->id);
                        $html = '
                            <div class="flex items-center justify-center gap-2">
                                <a href="' . $showUrl . '" title="Lihat Detail" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer inline-flex">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                        ';

                        if (auth()->user()->can('update-pelanggancorporate')) {
                            $editUrl = route('pelanggan_corporate.edit', $row->id);
                            $html .= '
                                <a href="' . $editUrl . '" title="Edit" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer inline-flex">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                            ';
                        }

                        $html .= '</div>';

                        return $html;
                    })
                    ->rawColumns(['status', 'progress', 'status_internet', 'aksi'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal mengambil data pelanggan corporate: ' . $e->getMessage());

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
                $this->logActivity(null, 'Gagal membuka form tambah pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk menambahkan pelanggan corporate');
            }

            $agents = $this->getAgents();
            $banks = Rekening::where('is_active', true)->orderBy('nomor_rekening')->get();
            $services = Service::orderBy('nama_service')->get();
            $syarat_bayar_options = [7, 15, 25, 30, 60];
            $provinces = Province::orderBy('name')->get();
            $wilayah_pelayanans = WilayahPelayanan::where('zone_server', '!=', '')->orderBy('zone_name')->get();
            $clusters = Cluster::orderBy('nama')->get();

            $this->logActivity(null, 'Membuka form tambah pelanggan corporate');

            return view('pelanggan_corporate.create', compact('agents', 'banks', 'services', 'syarat_bayar_options', 'provinces', 'wilayah_pelayanans', 'clusters'));
        } catch (\Exception $e) {
            $this->logActivity(null, 'Gagal membuka form tambah pelanggan corporate: ' . $e->getMessage());

            return redirect()->route('pelanggan_corporate.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cascading dropdown: cities by province.
     */
    public function getCities(string $provinceId)
    {
        $province = Province::find($provinceId);
        $cities = $province
            ? City::where('province_code', $province->code)->orderBy('name')->get(['id', 'name'])
            : collect();

        return response()->json(['success' => true, 'data' => $cities]);
    }

    /**
     * Cascading dropdown: districts by city.
     */
    public function getDistricts(string $cityId)
    {
        $city = City::find($cityId);
        $districts = $city
            ? District::where('city_code', $city->code)->orderBy('name')->get(['id', 'name'])
            : collect();

        return response()->json(['success' => true, 'data' => $districts]);
    }

    /**
     * Cascading dropdown: villages by district.
     */
    public function getVillages(string $districtId)
    {
        $district = District::find($districtId);
        $villages = $district
            ? Village::where('district_code', $district->code)->orderBy('name')->get(['id', 'name'])
            : collect();

        return response()->json(['success' => true, 'data' => $villages]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            if (!auth()->user()->can('create-pelanggancorporate')) {
                $this->logActivity(null, 'Gagal menambahkan pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk menambahkan pelanggan corporate');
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
                'bank' => 'required|string|max:100',
                'no_va' => 'nullable|string|max:50',
                'atas_nama' => 'nullable|string|max:255',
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
            ]);

            if ($validator->fails()) {
                $this->logActivity(null, 'Gagal menambahkan pelanggan corporate: validasi gagal', [
                    'errors' => $validator->errors()->toArray(),
                ]);

                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            $pelanggan = PelangganCorporate::create([
                'kode_corporate' => $this->generateKodeCorporate(),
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

            $this->logActivity($pelanggan, 'Menambahkan pelanggan corporate baru: ' . $pelanggan->nama_corporate, [
                'attributes' => $pelanggan->toArray(),
            ]);

            DB::commit();

            return redirect()->route('pelanggan_corporate.index')->with('success', 'Pelanggan corporate berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();

            $this->logActivity(isset($pelanggan) ? $pelanggan : null, 'Gagal menambahkan pelanggan corporate: ' . $e->getMessage());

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
                'pics',
                'lampiran',
            ])->findOrFail($id);

            if (!auth()->user()->can('read-pelanggancorporate')) {
                $this->logActivity($pelanggan, 'Gagal melihat detail pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk melihat detail pelanggan corporate');
            }

            $pics_by_jenis = $pelanggan->pics->keyBy('jenis_pic');
            $form_orders = $pelanggan->lampiran->where('kategori', 'form_order');
            $lampiran_groups = $pelanggan->lampiran->where('kategori', 'lampiran')->groupBy('nama_file');

            $this->logActivity($pelanggan, 'Melihat detail pelanggan corporate: ' . $pelanggan->nama_corporate);

            return view('pelanggan_corporate.show', compact('pelanggan', 'pics_by_jenis', 'form_orders', 'lampiran_groups'));
        } catch (\Exception $e) {
            $this->logActivity(isset($pelanggan) ? $pelanggan : null, 'Gagal melihat detail pelanggan corporate: ' . $e->getMessage());

            return redirect()->route('pelanggan_corporate.index')->with('error', 'Data pelanggan corporate tidak ditemukan');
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
                $this->logActivity($pelanggan, 'Gagal membuka form edit pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk mengedit pelanggan corporate');
            }

            $agents = $this->getAgents();
            $banks = Rekening::where('is_active', true)->orderBy('nomor_rekening')->get();
            $services = Service::orderBy('nama_service')->get();
            $syarat_bayar_options = [7, 15, 25, 30, 60];
            $provinces = Province::orderBy('name')->get();
            $wilayah_pelayanans = WilayahPelayanan::where('zone_server', '!=', '')->orderBy('zone_name')->get();
            $clusters = Cluster::orderBy('nama')->get();

            $province = $pelanggan->provinsi_id ? Province::find($pelanggan->provinsi_id) : null;
            $city = $pelanggan->kota_id ? City::find($pelanggan->kota_id) : null;
            $district = $pelanggan->kecamatan_id ? District::find($pelanggan->kecamatan_id) : null;

            $cities = $province ? City::where('province_code', $province->code)->orderBy('name')->get(['id', 'name']) : collect();
            $districts = $city ? District::where('city_code', $city->code)->orderBy('name')->get(['id', 'name']) : collect();
            $villages = $district ? Village::where('district_code', $district->code)->orderBy('name')->get(['id', 'name']) : collect();

            $pics_by_jenis = $pelanggan->pics->keyBy('jenis_pic');
            $form_orders = $pelanggan->lampiran->where('kategori', 'form_order');
            $lampiran_groups = $pelanggan->lampiran->where('kategori', 'lampiran')->groupBy('nama_file');

            $this->logActivity($pelanggan, 'Membuka form edit pelanggan corporate: ' . $pelanggan->nama_corporate);

            return view('pelanggan_corporate.edit', compact(
                'pelanggan',
                'agents',
                'banks',
                'services',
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
            $this->logActivity(isset($pelanggan) ? $pelanggan : null, 'Gagal membuka form edit pelanggan corporate: ' . $e->getMessage());

            return redirect()->route('pelanggan_corporate.index')->with('error', 'Data pelanggan corporate tidak ditemukan');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $pelanggan = PelangganCorporate::findOrFail($id);

            if (!auth()->user()->can('update-pelanggancorporate')) {
                $this->logActivity($pelanggan, 'Gagal memperbarui pelanggan corporate: tidak memiliki izin');

                return back()->with('error', 'Anda tidak memiliki izin untuk mengedit pelanggan corporate');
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
                'bank' => 'required|string|max:100',
                'no_va' => 'nullable|string|max:50',
                'atas_nama' => 'nullable|string|max:255',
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
            ]);

            if ($validator->fails()) {
                $this->logActivity($pelanggan, 'Gagal memperbarui pelanggan corporate: validasi gagal', [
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

            $this->logActivity($pelanggan, 'Mengubah data pelanggan corporate: ' . $pelanggan->nama_corporate, [
                'old' => $old_data,
                'attributes' => $pelanggan->fresh()->toArray(),
            ]);

            DB::commit();

            return redirect()->route('pelanggan_corporate.index')->with('success', 'Pelanggan corporate berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();

            $this->logActivity(isset($pelanggan) ? $pelanggan : null, 'Gagal memperbarui pelanggan corporate: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PelangganCorporate $pelangganCorporate)
    {
        //
    }
}
