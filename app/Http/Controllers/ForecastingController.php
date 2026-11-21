<?php

namespace App\Http\Controllers;

use App\Models\Forecasting;
use App\Models\PelangganCorporate;
use App\Models\Satuan;
use App\Models\ForecastingService;
use App\Models\Service;
use App\Models\Vendor;
use App\Models\Barang;
use App\Models\ForecastingBarang;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ForecastingController extends Controller
{
    /**
     * Role yang berperan sebagai "Finance" di alur forecasting: bisa edit saat
     * status diajukan, dan satu-satunya yang bisa menyetujui / mengembalikan.
     */
    private function isFinanceRole(): bool
    {
        return auth()->user()->hasRole(['Finance HO', 'Super Admin']);
    }

    /**
     * Role yang bisa membuat & mengajukan forecasting ke Finance. Marketing/SPV
     * Marketing sengaja tidak termasuk—mereka hanya bisa menyimpan draft.
     */
    private function canAjukanFinance(): bool
    {
        return auth()->user()->hasRole(['Admin', 'Super Admin', 'Admin HO']);
    }

    /**
     * Samakan pelanggan_corporate_services & pelanggan_corporate_barangs dengan
     * isi forecasting saat ini. Dua tabel ini jadi patokan tetap untuk proposal,
     * kontrak, dan kebutuhan barang, jadi harus selalu ikut berubah setiap kali
     * forecasting diedit/ditambah servicenya.
     */
    private function syncPelangganCorporateFromForecasting(Forecasting $forecasting): void
    {
        $forecasting->loadMissing(['services.vendor', 'barangs', 'pelanggan']);

        $forecasting->pelanggan->corporateServices()->delete();
        $forecasting->pelanggan->barangs()->delete();

        foreach ($forecasting->services as $service) {
            $forecasting->pelanggan->corporateServices()->create([
                'corporate_service_id' => $service->service_id,
                'deskripsi' => $service->deskripsi,
                'vendor' => optional($service->vendor)->nama_vendor,
                'vendor_id' => $service->vendor_id,
                'harga' => $service->harga,
                'unit' => $service->unit,
                'ppn' => $service->ppn,
                'status' => 'B',
            ]);
        }

        foreach ($forecasting->barangs as $barang) {
            $forecasting->pelanggan->barangs()->create([
                'barang_id' => $barang->barang_id,
                'jumlah' => $barang->jumlah,
                'harga' => $barang->harga,
                'satuan' => $barang->satuan,
                'keterangan' => $barang->keterangan,
            ]);
        }
    }

    public function index(PelangganCorporate $pelanggan)
    {
        return view('forecasting.index', compact('pelanggan'));
    }

    /**
     * Daftar Forecasting global (semua pelanggan), untuk menu sidebar sendiri.
     */
    public function indexAll()
    {
        $statistics = [
            'total' => Forecasting::count(),
            'dibuat' => Forecasting::where('status', 'dibuat')->count(),
            'diajukan' => Forecasting::where('status', 'diajukan')->count(),
            'disetujui' => Forecasting::where('status', 'disetujui')->count(),
        ];

        $isFinance = $this->isFinanceRole();

        return view('forecasting.all', compact('statistics', 'isFinance'));
    }

    public function getAllData(Request $request)
    {
        $query = Forecasting::query()
            ->with([
                'pelanggan',
                'services.service',
                'masaKontrakSatuan',
                'proposalTeknis',
            ]);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        return DataTables::of($query)

            ->addIndexColumn()

            ->addColumn('kode_pelanggan', function ($row) {
                return optional($row->pelanggan)->kode_pelanggan_corporate ?? '-';
            })

            ->addColumn('nama_pelanggan', function ($row) {
                return optional($row->pelanggan)->nama_corporate ?? '-';
            })

            ->editColumn('tanggal', function ($row) {
                return optional($row->tanggal)->format('d/m/Y');
            })

            ->editColumn('masa_kontrak', function ($row) {
                return $row->masa_kontrak . ' ' . optional($row->masaKontrakSatuan)->nama_satuan;
            })

            ->addColumn('layanan', function ($row) {
                return '<div class="max-w-[320px] whitespace-normal break-words">'
                    . $row->services
                    ->pluck('service.nama_service')
                    ->filter()
                    ->implode('<br>')
                    . '</div>';
            })

            ->addColumn('status_badge', function ($row) {
                return $this->getStatusBadge($row->status);
            })

            ->addColumn('action', function ($row) {
                return $this->getActionButtons($row);
            })

            ->filterColumn('status', function ($query, $keyword) {
                $query->where('status', 'like', "%{$keyword}%");
            })

            ->filterColumn('nama_pelanggan', function ($query, $keyword) {
                $query->whereHas('pelanggan', function ($q) use ($keyword) {
                    $q->where('nama_corporate', 'like', "%{$keyword}%");
                });
            })

            ->rawColumns([
                'layanan',
                'status_badge',
                'action',
            ])

            ->make(true);
    }

    public function getData(Request $request, PelangganCorporate $pelanggan)
    {
        if ($request->ajax()) {

            $query = Forecasting::query()
                ->with([
                    'services.service',
                    'masaKontrakSatuan',
                    'proposalTeknis',
                ])
                ->where('pelanggan_corporate_id', $pelanggan->id);

            return DataTables::of($query)

                ->addIndexColumn()

                ->editColumn('tanggal', function ($row) {
                    return optional($row->tanggal)->format('d/m/Y');
                })

                ->editColumn('masa_kontrak', function ($row) {
                    return $row->masa_kontrak . ' ' . optional($row->masaKontrakSatuan)->nama_satuan;
                })

                ->addColumn('layanan', function ($row) {
                    return '<div class="max-w-[320px] whitespace-normal break-words">'
                        . $row->services
                        ->pluck('service.nama_service')
                        ->filter()
                        ->implode('<br>')
                        . '</div>';
                })

                ->addColumn('status_badge', function ($row) {
                    return $this->getStatusBadge($row->status);
                })

                ->addColumn('action', function ($row) {
                    return $this->getActionButtons($row);
                })

                ->filterColumn('status', function ($query, $keyword) {
                    $query->where('status', 'like', "%{$keyword}%");
                })

                ->filterColumn('masa_kontrak', function ($query, $keyword) {

                    $keyword = strtolower(str_replace(' ', '', $keyword));

                    if (str_contains($keyword, 'bulan')) {
                        $keyword = str_replace('bulan', '', $keyword);
                    }

                    $query->where('masa_kontrak', 'like', "%{$keyword}%");
                })

                ->rawColumns([
                    'layanan',
                    'status_badge',
                    'action',
                ])

                ->make(true);
        }
    }

    /**
     * Badge status forecasting, dipakai di tabel per-pelanggan maupun daftar
     * global. dibuat = draft (bisa diedit Admin/Marketing), diajukan = menunggu
     * Finance, disetujui = final (Proposal Teknis otomatis dibuat).
     */
    private function getStatusBadge(string $status): string
    {
        switch ($status) {

            case 'dibuat':
                return '<span class="px-2 py-1 rounded-full text-xs bg-primary-100 text-primary-700">Dibuat</span>';

            case 'diajukan':
                return '<span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">Diajukan ke Finance</span>';

            case 'disetujui':
                return '<span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">Disetujui</span>';

            case 'revisi':
                return '<span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">Revisi</span>';

            default:
                return '<span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-700">' . ucfirst($status) . '</span>';
        }
    }

    /**
     * Tombol aksi per baris forecasting: Detail selalu ada; Edit/Hapus/Ubah
     * Status tergantung status forecasting & role user yang login.
     */
    private function getActionButtons(Forecasting $row): string
    {
        $action = '
            <div class="flex items-center justify-center gap-2">

                <a
                    href="' . route('forecasting.show', $row) . '"
                    class="p-1.5 text-primary-400 hover:text-primary-900 cursor-pointer"
                    title="Detail">

                    <svg class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        stroke-width="2">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>

                    </svg>

                </a>
        ';

        if ($row->status == 'dibuat') {

            $action .= '
                <a
                    href="' . route('forecasting.edit', $row) . '"
                    class="p-1.5 text-primary-400 hover:text-primary-900 cursor-pointer"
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

                </a>

                <button
                    onclick="deleteForecasting(' . $row->id . ', \'' . e($row->kode_forecasting) . '\')"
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
            ';
        } elseif ($row->status == 'diajukan' && $this->isFinanceRole()) {

            $action .= '
                <a
                    href="' . route('forecasting.edit', $row) . '"
                    class="p-1.5 text-primary-400 hover:text-primary-900 cursor-pointer"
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

                </a>

                <button
                    onclick="openStatusModal(' . $row->id . ')"
                    class="p-1.5 text-primary-400 hover:text-green-600 cursor-pointer"
                    title="Setujui / Kembalikan">

                    <svg class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        stroke-width="2">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M7 16V4m0 0l-3 3m3-3l3 3M17 8v12m0 0l3-3m-3 3l-3-3" />

                    </svg>

                </button>
            ';
        }

        $action .= '</div>';

        return $action;
    }

    public function create(PelangganCorporate $pelanggan)
    {
        // Forecasting hanya bisa dibuat manual untuk yang pertama (sumber data dari WO
        // Survei). Forecasting ke-2 dan seterusnya hanya dibuat otomatis lewat proses
        // negosiasi ulang proposal, supaya rantai datanya tetap runut.
        if (Forecasting::where('pelanggan_corporate_id', $pelanggan->id)->exists()) {
            return redirect()
                ->route('calon_pelanggan_corporate.show', [
                    'id' => $pelanggan->id,
                    'tab' => 'forecasting',
                ])
                ->with('error', 'Forecasting untuk pelanggan ini sudah ada. Forecasting baru hanya dibuat otomatis lewat proses negosiasi ulang proposal.');
        }

        $pelanggan->load([
            'pics',
            'corporateServices.service',
            'corporateServices.vendor',
            'barangs',
            'workOrderSurvei.barangs',
        ]);

        $existingServices = $pelanggan->corporateServices;

        $existingBarangs = $pelanggan->barangs;

        if ($existingBarangs->isEmpty()) {
            $existingBarangs = optional($pelanggan->workOrderSurvei)
                ->barangs
                ?? collect();
        }

        $prefix = 'FC-' . now()->format('Ym');

        $last = Forecasting::where('kode_forecasting', 'like', $prefix . '-%')
            ->orderByDesc('kode_forecasting')
            ->first();

        $number = 1;

        if ($last) {
            $number = ((int) substr($last->kode_forecasting, -3)) + 1;
        }

        $nextKodeForecasting = sprintf('%s-%03d', $prefix, $number);

        $satuans = Satuan::whereIn('nama_satuan', ['Bulan', 'Tahun'])
            ->orderBy('nama_satuan')
            ->get();

        $services = Service::with('satuan')
            ->orderBy('nama_service')
            ->get();

        $vendors = Vendor::orderBy('nama_vendor')
            ->get();

        $barangs = Barang::orderBy('nama_barang')
            ->get();

        return view('forecasting.create', compact(
            'pelanggan',
            'nextKodeForecasting',
            'satuans',
            'services',
            'vendors',
            'barangs',
            'existingServices',
            'existingBarangs'
        ));
    }

    public function store(Request $request, PelangganCorporate $pelanggan)
    {
        if (Forecasting::where('pelanggan_corporate_id', $pelanggan->id)->exists()) {
            return redirect()
                ->route('calon_pelanggan_corporate.show', [
                    'id' => $pelanggan->id,
                    'tab' => 'forecasting',
                ])
                ->with('error', 'Forecasting untuk pelanggan ini sudah ada. Forecasting baru hanya dibuat otomatis lewat proses negosiasi ulang proposal.');
        }

        $request->validate([
            'services' => ['required', 'array', 'min:1'],
            'services.*.service_id' => ['required', 'exists:master_services,id'],
            'services.*.deskripsi' => ['nullable', 'string'],
            'services.*.vendor_id' => ['required', 'exists:master_vendors,id'],
            'services.*.harga' => ['nullable', 'numeric', 'min:0'],
            'services.*.unit' => ['nullable', 'string'],
            'services.*.ppn' => ['nullable', 'boolean'],

            'barangs' => ['required', 'array', 'min:1'],
            'barangs.*.barang_id' => ['required', 'exists:master_barangs,id'],
            'barangs.*.jumlah' => ['required', 'integer', 'min:1'],
            'barangs.*.harga' => ['nullable', 'numeric', 'min:0'],
            'barangs.*.keterangan' => ['nullable', 'string'],

            'masa_kontrak' => ['required', 'integer', 'min:1'],
            'masa_kontrak_satuan_id' => ['required', 'exists:master_satuans,id'],
            'spreadsheet_json' => ['nullable'],
            'catatan' => ['nullable', 'string'],
        ]);

        foreach ($request->services as $service) {

            $vendor = Vendor::find($service['vendor_id']);

            if (
                $vendor &&
                strtolower(trim($vendor->nama_vendor)) !== 'fibertrust' &&
                empty($service['harga'])
            ) {
                return back()
                    ->withErrors([
                        'services' => 'HPP wajib diisi untuk vendor selain Fibertrust.'
                    ])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($request, $pelanggan, &$forecasting) {

            $forecasting = Forecasting::create([
                'pelanggan_corporate_id' => $pelanggan->id,
                'workorder_survei_id' => optional($pelanggan->workOrderSurvei)->id,
                'kode_forecasting' => $this->generateKodeForecasting(),
                'tanggal' => now(),
                'masa_kontrak' => $request->masa_kontrak,
                'masa_kontrak_satuan_id' => $request->masa_kontrak_satuan_id,
                'status' => 'dibuat',
                'spreadsheet_json' => $request->spreadsheet_json,
                'catatan' => $request->catatan,
                'created_by' => auth()->id(),
            ]);

            foreach ($request->services as $service) {

                $masterService = Service::with('satuan')
                    ->find($service['service_id']);

                ForecastingService::create([
                    'forecasting_id' => $forecasting->id,
                    'service_id'     => $service['service_id'],
                    'deskripsi'      => $service['deskripsi'] ?? null,
                    'vendor_id'      => $service['vendor_id'] ?? null,
                    'harga'          => $service['harga'] ?? null,
                    'unit'           => $masterService?->satuan?->nama_satuan,
                    'ppn'            => !empty($service['ppn']),
                    'colocation'     => !empty($service['colocation']),
                    'pembayaran'     => $service['pembayaran'] ?? 'bulanan',
                ]);
            }

            foreach ($request->barangs ?? [] as $barang) {

                ForecastingBarang::create([
                    'forecasting_id' => $forecasting->id,
                    'barang_id' => $barang['barang_id'],
                    'jumlah' => $barang['jumlah'],
                    'harga' => isset($barang['harga']) ? (float) str_replace(['.', ','], '', (string) $barang['harga']) : 0,
                    'keterangan' => $barang['keterangan'] ?? null,
                ]);
            }
        });

        $this->syncPelangganCorporateFromForecasting($forecasting);

        // Hanya Admin/Super Admin/Admin HO yang bisa langsung mengajukan
        // forecasting ke Finance. Marketing/SPV Marketing hanya bisa menyimpan
        // draft (status tetap 'dibuat').
        if ($this->canAjukanFinance() && $request->input('action') === 'ajukan_finance') {
            $forecasting->update(['status' => 'diajukan']);

            return redirect()
                ->route('forecasting.index')
                ->with('success', 'Forecasting ' . $forecasting->kode_forecasting . ' berhasil diajukan ke Finance.');
        }

        return redirect()
            ->route('calon_pelanggan_corporate.show', [
                'id' => $pelanggan->id,
                'tab' => 'forecasting',
            ])
            ->with('success', 'Forecasting berhasil dibuat.');
    }

    public function show(Forecasting $forecasting)
    {
        $forecasting->load([
            'pelanggan.pics',
            'services.service',
            'services.vendor',
            'barangs.barang',
            'masaKontrakSatuan',
            'creator',
        ]);
        return view('forecasting.show', compact('forecasting'));
    }

    public function edit(Forecasting $forecasting)
    {
        if ($forecasting->status === 'disetujui') {
            return redirect()
                ->route('calon_pelanggan_corporate.show', [
                    'id' => $forecasting->pelanggan_corporate_id,
                    'tab' => 'forecasting',
                ])
                ->with('error', 'Forecasting yang sudah disetujui tidak bisa diedit lagi.');
        }

        $isFinance = $this->isFinanceRole();

        if ($forecasting->status === 'diajukan' && !$isFinance) {
            return redirect()
                ->route('calon_pelanggan_corporate.show', [
                    'id' => $forecasting->pelanggan_corporate_id,
                    'tab' => 'forecasting',
                ])
                ->with('error', 'Forecasting ini sedang diajukan ke Finance dan hanya bisa diedit oleh Finance.');
        }

        $forecasting->load([
            'pelanggan.pics',
            'services.service',
            'services.vendor',
            'barangs.barang',
            'masaKontrakSatuan',
            'creator',
            'proposalTeknis',
        ]);

        $satuans = Satuan::whereIn('nama_satuan', ['Bulan', 'Tahun'])
            ->orderBy('nama_satuan')
            ->get();

        $services = Service::with('satuan')
            ->orderBy('nama_service')
            ->get();

        $vendors = Vendor::orderBy('nama_vendor')
            ->get();

        $barangs = Barang::orderBy('nama_barang')
            ->get();

        $canAjukanFinance = $this->canAjukanFinance();

        return view('forecasting.edit', compact(
            'forecasting',
            'satuans',
            'services',
            'vendors',
            'barangs',
            'isFinance',
            'canAjukanFinance'
        ));
    }

    public function update(Request $request, Forecasting $forecasting)
    {
        if ($forecasting->status === 'disetujui') {
            return redirect()
                ->route('calon_pelanggan_corporate.show', [
                    'id' => $forecasting->pelanggan_corporate_id,
                    'tab' => 'forecasting',
                ])
                ->with('error', 'Forecasting yang sudah disetujui tidak bisa diedit lagi.');
        }

        $isFinance = $this->isFinanceRole();

        if ($forecasting->status === 'diajukan' && !$isFinance) {
            return redirect()
                ->route('calon_pelanggan_corporate.show', [
                    'id' => $forecasting->pelanggan_corporate_id,
                    'tab' => 'forecasting',
                ])
                ->with('error', 'Forecasting ini sedang diajukan ke Finance dan hanya bisa diedit oleh Finance.');
        }

        $request->validate([
            'services' => ['required', 'array', 'min:1'],
            'services.*.service_id' => ['required', 'exists:master_services,id'],
            'services.*.deskripsi' => ['nullable', 'string'],
            'services.*.vendor_id' => ['required', 'exists:master_vendors,id'],
            'services.*.harga' => ['nullable', 'numeric', 'min:0'],
            'services.*.unit' => ['nullable', 'string'],
            'services.*.ppn' => ['nullable', 'boolean'],

            'barangs' => ['required', 'array', 'min:1'],
            'barangs.*.barang_id' => ['required', 'exists:master_barangs,id'],
            'barangs.*.jumlah' => ['required', 'integer', 'min:1'],
            'barangs.*.harga' => ['nullable', 'numeric', 'min:0'],
            'barangs.*.keterangan' => ['nullable', 'string'],

            'masa_kontrak' => ['required', 'integer', 'min:1'],
            'masa_kontrak_satuan_id' => ['required', 'exists:master_satuans,id'],
            'spreadsheet_json' => ['nullable'],
            'catatan' => ['nullable', 'string'],
        ]);

        foreach ($request->services as $service) {

            $vendor = Vendor::find($service['vendor_id']);

            if (
                $vendor &&
                strtolower(trim($vendor->nama_vendor)) !== 'fibertrust' &&
                empty($service['harga'])
            ) {
                return back()
                    ->withErrors([
                        'services' => 'HPP wajib diisi untuk vendor selain Fibertrust.'
                    ])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($request, $forecasting) {

            $forecasting->update([
                'masa_kontrak' => $request->masa_kontrak,
                'masa_kontrak_satuan_id' => $request->masa_kontrak_satuan_id,
                'spreadsheet_json' => $request->spreadsheet_json,
                'catatan' => $request->catatan,
            ]);

            $forecasting->services()->delete();
            $forecasting->barangs()->delete();

            foreach ($request->services as $service) {

                $masterService = Service::with('satuan')
                    ->find($service['service_id']);

                ForecastingService::create([
                    'forecasting_id' => $forecasting->id,
                    'service_id'     => $service['service_id'],
                    'deskripsi'      => $service['deskripsi'] ?? null,
                    'vendor_id'      => $service['vendor_id'] ?? null,
                    'harga'          => $service['harga'] ?? null,
                    'unit'           => $masterService?->satuan?->nama_satuan,
                    'ppn'            => !empty($service['ppn']),
                    'colocation'     => !empty($service['colocation']),
                    'pembayaran'     => $service['pembayaran'] ?? 'bulanan',
                ]);
            }

            foreach ($request->barangs ?? [] as $barang) {

                ForecastingBarang::create([
                    'forecasting_id' => $forecasting->id,
                    'barang_id' => $barang['barang_id'],
                    'jumlah' => $barang['jumlah'],
                    'harga' => isset($barang['harga']) ? (float) str_replace(['.', ','], '', (string) $barang['harga']) : 0,
                    'keterangan' => $barang['keterangan'] ?? null,
                ]);
            }
        });

        $this->syncPelangganCorporateFromForecasting($forecasting);

        $action = $request->input('action');

        // Hanya Admin/Super Admin/Admin HO yang bisa mengajukan forecasting
        // berstatus 'dibuat' ke Finance. Marketing/SPV Marketing hanya bisa
        // menyimpan perubahan (status tetap 'dibuat').
        if ($forecasting->status === 'dibuat' && $this->canAjukanFinance() && $action === 'ajukan_finance') {
            $forecasting->update(['status' => 'diajukan']);

            return redirect()
                ->route('forecasting.index')
                ->with('success', 'Forecasting ' . $forecasting->kode_forecasting . ' berhasil diajukan ke Finance.');
        }

        // Finance menyetujui/mengembalikan langsung dari halaman edit—perubahan
        // konten (kalau ada) ikut tersimpan dulu sebelum status berubah.
        if ($isFinance && $forecasting->status === 'diajukan' && in_array($action, ['approve', 'kembalikan'], true)) {

            if ($action === 'approve') {
                $forecasting->update(['status' => 'disetujui']);
                $this->syncPelangganCorporateFromForecasting($forecasting);

                app(ProposalTeknisController::class)->createFromForecasting($forecasting);

                return redirect()
                    ->route('forecasting.index')
                    ->with('success', 'Forecasting ' . $forecasting->kode_forecasting . ' disetujui. Proposal Teknis otomatis dibuat dan menunggu review Admin.');
            }

            $forecasting->update(['status' => 'dibuat']);

            return redirect()
                ->route('forecasting.index')
                ->with('success', 'Forecasting ' . $forecasting->kode_forecasting . ' dikembalikan ke status Dibuat.');
        }

        // Finance yang hanya menyimpan perubahan (tanpa approve/kembalikan) saat
        // status masih diajukan diarahkan kembali ke daftar Forecasting, karena
        // bukan bagian alur kerja mereka sehari-hari.
        if ($isFinance && $forecasting->status === 'diajukan') {
            return redirect()
                ->route('forecasting.index')
                ->with('success', 'Perubahan Forecasting ' . $forecasting->kode_forecasting . ' berhasil disimpan.');
        }

        return redirect()
            ->route('calon_pelanggan_corporate.show', [
                'id' => $forecasting->pelanggan->id,
                'tab' => 'forecasting',
            ])
            ->with('success', 'Forecasting berhasil diperbarui.');
    }

    /**
     * Aksi Finance saat forecasting berstatus 'diajukan': setujui (otomatis
     * membuat Proposal Teknis) atau kembalikan ke 'dibuat' supaya Admin/
     * Marketing bisa mengedit lagi.
     */
    public function updateStatus(Request $request, Forecasting $forecasting)
    {
        $request->validate([
            'status' => ['required', 'in:disetujui,dibuat'],
            'catatan' => ['nullable', 'string'],
        ]);

        if (!$this->isFinanceRole()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Finance yang bisa menyetujui atau mengembalikan forecasting ini.',
            ], 403);
        }

        if ($forecasting->status !== 'diajukan') {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak dapat diubah.',
            ], 422);
        }

        $forecasting->update([
            'status' => $request->status,
            'catatan' => $request->status === 'dibuat'
                ? $request->catatan
                : $forecasting->catatan,
        ]);

        if ($request->status === 'disetujui') {
            $this->syncPelangganCorporateFromForecasting($forecasting);

            app(ProposalTeknisController::class)->createFromForecasting($forecasting);

            return response()->json([
                'success' => true,
                'message' => 'Forecasting disetujui. Proposal Teknis otomatis dibuat dan menunggu review Admin.',
                'redirect' => route('forecasting.index'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Forecasting dikembalikan ke status Dibuat, sekarang bisa diedit lagi oleh Admin/Marketing.',
            'redirect' => route('forecasting.index'),
        ]);
    }


    public function destroy(Forecasting $forecasting)
    {
        try {

            $forecasting->delete();

            return response()->json([
                'success' => true,
                'message' => 'Forecasting berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Forecasting gagal dihapus.',
            ], 500);
        }
    }

    /**
     * Generate kode forecasting.
     * Format: FC-YYYYMM-001
     */
    private function generateKodeForecasting(): string
    {
        $prefix = 'FC-' . now()->format('Ym');

        $last = Forecasting::where('kode_forecasting', 'like', $prefix . '-%')
            ->orderByDesc('kode_forecasting')
            ->first();

        $number = 1;

        if ($last) {
            $lastNumber = (int) substr($last->kode_forecasting, -3);
            $number = $lastNumber + 1;
        }

        return sprintf('%s-%03d', $prefix, $number);
    }
}
