# AGENTS.md — Corp-FBT (Fibertrust Corporate Management System)

## Deskripsi Project

Aplikasi manajemen pelanggan corporate untuk PT Fibertrust (FBT). Dibangun menggunakan **Laravel 13** dengan **Tailwind CSS v4**, **Yajra DataTables** server-side, dan **Spatie Permission** untuk role & permission management. Database menggunakan **MySQL**.

---

## Tech Stack

| Layer | Teknologi |
|---|---|
| Framework | Laravel 13 (PHP 8.3+) |
| Frontend | Blade Templates + Tailwind CSS v4 + Vite 8 |
| DataTables | Yajra Laravel DataTables (server-side) |
| Auth & RBAC | Spatie Laravel Permission |
| Activity Log | Spatie Laravel Activitylog |
| PDF | Spatie Laravel PDF, DomPDF |
| Excel | Maatwebsite Excel |
| Alert | SweetAlert2 (CDN) |
| Wilayah ID | Laravolt Indonesia |
| Font | Instrument Sans (Bunny Fonts via Vite) |
| Database | MySQL |

---

## Naming Convention (WAJIB)

- **Variabel**: Snake Case → `work_order`, `calon_pelanggan`, `user`
- **Model**: PascalCase Bahasa Indonesia → `WorkOrderAktivasi`, `CalonPelanggan`, `Pelanggan`, `PelangganCorporate`
- **Field Database**: Snake Case Bahasa Indonesia → `nama`, `status`, `tanggal_aktivasi`, `nomor_hp`
- **Controller**: PascalCase + `Controller` suffix → `UserController`, `JabatanController`
- **View folder**: Snake Case → `data_master/`, `wilayah_pelayanan/`
- **Route name**: Dot notation → `data-master.jabatan.index`, `user.getData`

---

## Architecture Rules (WAJIB)

### 1. Selalu Gunakan Try-Catch

Setiap method di controller HARUS dibungkus `try { ... } catch (\Exception $e) { ... }`. Contoh pattern:

```php
public function store(Request $request)
{
    try {
        DB::beginTransaction();
        // ... logic ...
        DB::commit();
        return redirect()->route('...');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
```

### 2. Selalu Gunakan Activity Log

Setiap operasi **Create, Update, Delete** WAJIB mencatat activity log menggunakan `spatie/laravel-activitylog`:

```php
// Create
activity()
    ->performedOn($model)
    ->causedBy(auth()->user())
    ->withProperties(['attributes' => $model->toArray()])
    ->log('Menambahkan data baru: ' . $model->nama);

// Update
activity()
    ->performedOn($model)
    ->causedBy(auth()->user())
    ->withProperties([
        'old' => $old_data,
        'attributes' => $model->toArray()
    ])
    ->log('Mengubah data: ' . $model->nama);

// Delete
activity()
    ->performedOn($model)
    ->causedBy(auth()->user())
    ->withProperties(['old' => $model->toArray()])
    ->log('Menghapus data: ' . $model_nama);
```

### 3. DataTable Server-Side (2 Fungsi Wajib)

Setiap halaman yang menampilkan tabel HARUS menggunakan **Yajra DataTables server-side** dengan pattern 2 fungsi:

1. **`index()`** — Mengembalikan view
2. **`getData()`** — Mengembalikan data JSON untuk DataTables via AJAX

```php
public function index()
{
    return view('module.index');
}

public function getData(Request $request)
{
    try {
        if ($request->ajax()) {
            $data = Model::select([...]);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('aksi', function ($row) { ... })
                ->rawColumns([...])
                ->make(true);
        }
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}
```

Route pattern untuk DataTables:
```php
Route::get('/', [Controller::class, 'index'])->name('index');
Route::get('/get-data', [Controller::class, 'getData'])->name('getData');
```

### 4. Validation dengan Pesan Bahasa Indonesia

Gunakan `Validator::make()` dengan custom message dalam Bahasa Indonesia:

```php
$validator = Validator::make($request->all(), [
    'nama' => 'required|string|max:255',
], [
    'nama.required' => 'Nama wajib diisi',
]);

if ($validator->fails()) {
    return redirect()->back()->withErrors($validator)->withInput();
}
```

### 5. DB Transaction untuk Write Operations

Setiap operasi tulis (create/update/delete yang melibatkan lebih dari satu tabel) WAJIB menggunakan `DB::beginTransaction()`, `DB::commit()`, dan `DB::rollBack()`.

### 6. CRUD Architecture Pattern (Modal vs Separate Pages)

**KEPUTUSAN ARSITEKTUR:** Pilihan antara modal-based CRUD dan separate pages ditentukan oleh kompleksitas form.

#### **A. Modal-Based CRUD (untuk Simple Forms)**

**Gunakan untuk:**
- Form dengan 1-4 field sederhana
- Tidak ada file upload kompleks
- Module Tier 1: Satuan ✅, Permission ✅, ONT, Pajak, Rekening, Flags

**Pattern (mengikuti PermissionController & SatuanController):**

**Controller Structure (6 methods, NO create() method):**
```php
- index() → return view
- getData() → return DataTables JSON
- store() → return JSON response
- show($id) → return JSON dengan data (untuk populate edit modal)
- update() → return JSON response
- destroy() → return JSON response
```

**Routes:**
```php
Route::get('/', [Controller::class, 'index'])->name('index');
Route::get('/get-data', [Controller::class, 'getData'])->name('getData');
Route::post('/', [Controller::class, 'store'])->name('store');
Route::get('/{id}', [Controller::class, 'show'])->name('show');
Route::put('/{id}', [Controller::class, 'update'])->name('update');
Route::delete('/{id}', [Controller::class, 'destroy'])->name('destroy');
```

**View Structure:** Single `index.blade.php` dengan:
- DataTable HTML
- Modal #1: Create (modalTambah...)
- Modal #2: Edit (modalEdit...)
- Modal #3: Delete (modalHapus...)
- JavaScript: AJAX handlers untuk semua operasi

**Keuntungan:**
- Single-page experience (no page reload)
- Faster UX
- Fewer files (1 view vs 3 views)
- Modern pattern

#### **B. Separate Pages CRUD (untuk Complex Forms)**

**Gunakan untuk:**
- Form dengan 5+ fields
- Form dengan relasi kompleks (checkbox groups, multiple selects)
- Form dengan file upload multiple
- Module kompleks: Jabatan (dengan permission assignment)

**Pattern (mengikuti JabatanController):**

**Controller Structure (7 methods):**
```php
- index() → return view
- getData() → return DataTables JSON
- create() → return view dengan form
- store() → return redirect dengan flash message
- edit($id) → return view dengan data
- update() → return redirect dengan flash message
- destroy() → return JSON response
```

**Routes:**
```php
Route::get('/', [Controller::class, 'index'])->name('index');
Route::get('/get-data', [Controller::class, 'getData'])->name('getData');
Route::get('/create', [Controller::class, 'create'])->name('create');
Route::post('/', [Controller::class, 'store'])->name('store');
Route::get('/{id}/edit', [Controller::class, 'edit'])->name('edit');
Route::put('/{id}', [Controller::class, 'update'])->name('update');
Route::delete('/{id}', [Controller::class, 'destroy'])->name('destroy');
```

**View Structure:**
- `index.blade.php` - DataTable
- `create.blade.php` - Form tambah
- `edit.blade.php` - Form edit

**Keuntungan:**
- More space untuk form kompleks
- Easier untuk handle complex validations
- Traditional but proven pattern

---

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── Controller.php
│   │   ├── UserController.php
│   │   ├── PegawaiController.php
│   │   ├── PelangganCorporateController.php
│   │   ├── PelangganCorporateLampiranController.php
│   │   ├── PelangganCorporateServiceController.php
│   │   ├── ServiceCorporateController.php
│   │   └── DataMaster/
│   │       ├── JabatanController.php
│   │       ├── PermissionController.php
│   │       └── WilayahPelayananController.php
│   └── Requests/
│       └── PelangganCorporateStoreRequest.php
├── Models/
│   ├── User.php
│   ├── Pegawai.php
│   ├── PelangganCorporate.php
│   ├── PelangganCorporateLampiran.php
│   ├── PelangganCorporateService.php
│   ├── ServiceCorporate.php
│   ├── WilayahPelayanan.php
│   └── WilayahProvinsi.php
└── Providers/

resources/views/
├── layouts/
│   ├── app.blade.php          ← Layout utama
│   ├── sidebar.blade.php      ← Sidebar navigasi
│   └── topbar.blade.php       ← Topbar
├── components/
│   ├── badge.blade.php        ← Komponen badge
│   └── modal.blade.php        ← Komponen modal (x-modal)
├── auth/
├── dashboard.blade.php
├── data_master/
│   ├── jabatan/
│   ├── permission/
│   └── wilayah_pelayanan/
├── user/
├── produk/
└── paket/
```

---

## Design System & UI Pattern

### Warna Utama (Theme)
Didefinisikan di `resources/css/app.css` menggunakan Tailwind CSS v4 `@theme`:

- **Primary palette**: `--color-primary-50` hingga `--color-primary-950`
  - Base utama: `#1e1e2d` (primary-900) — dark navy
- **Accent**: `#e40e73` (magenta/pink)
- **Font**: Instrument Sans

### Komponen UI yang Sudah Ada
- **`<x-badge type="...">`** — Badge dengan tipe: `success`, `danger`, `primary`, `outline`
- **`<x-modal id="..." title="..." maxWidth="...">`** — Modal dengan animasi slide-up, support `<x-slot name="footer">`
- **SweetAlert2** — Untuk konfirmasi delete dan notifikasi

### Layout Pattern
- Semua halaman authenticated menggunakan `@extends('layouts.app')` dan `@section('content')`
- Sidebar mendukung submenu collapsible via `toggleSubmenu()` JS function
- Dark mode toggle tersedia via `toggleDarkMode()` JS function
- Background pattern: `bg-pattern-plus` class

### DataTable Kolom Aksi (Standar)
```php
->addColumn('aksi', function ($row) {
    return '
        <div class="flex items-center justify-center gap-2">
            <a href="' . route('...edit', $row->id) . '" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer">
                <!-- SVG Edit Icon -->
            </a>
            <button onclick="deleteFunction(' . $row->id . ')" class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer">
                <!-- SVG Delete Icon -->
            </button>
        </div>
    ';
})
```

---

## Routing Pattern

Semua route terproteksi `auth` middleware. Struktur route:

```php
Route::middleware('auth')->group(function () {
    // Simple routes
    Route::prefix('module')->name('module.')->group(function () {
        Route::get('/', [Controller::class, 'index'])->name('index');
        Route::get('/get-data', [Controller::class, 'getData'])->name('getData');
        Route::get('/create', [Controller::class, 'create'])->name('create');
        Route::post('/', [Controller::class, 'store'])->name('store');
        Route::get('/{id}/edit', [Controller::class, 'edit'])->name('edit');
        Route::put('/{id}', [Controller::class, 'update'])->name('update');
        Route::delete('/{id}', [Controller::class, 'destroy'])->name('destroy');
    });

    // Sub-module (Data Master)
    Route::prefix('data-master')->name('data-master.')->group(function () {
        Route::prefix('sub-module')->name('sub-module.')->group(function () {
            // ... routes
        });
    });
});
```

---

## Model Pattern

- Semua model extend `Illuminate\Database\Eloquent\Model` (kecuali User)
- Gunakan `protected $fillable = [...]` untuk mass assignment
- User menggunakan PHP Attributes: `#[Fillable([...])]` dan `#[Hidden([...])]`
- User menggunakan trait: `HasFactory`, `Notifiable`, `HasRoles`
- Relasi dideklarasikan sebagai method di model

---

## Backlog Fitur (Belum Diimplementasikan)

Berikut menu/fitur yang masih perlu dibuat berdasarkan dokumen backlog:

### Menu Marketing (Read + Update)
- Nomor Pegawai, Nama Pegawai, Grade, Rincian

### Menu Pegawai (CRUD)
- Form: Nama, Username, Password, Email, Jabatan (Role), Grade (khusus marketing), Kontak, Wilayah Pelayanan, Foto Profil, Foto Tanda Tangan, user_id
- **Note**: Jika jabatan = marketing, tambahkan data ke tabel marketing

### Menu Master Satuan (CRUD)
- Form: nama satuan

### Menu Master Service (CRUD)
- Form: nama service, harga dasar (default 0), harga + ppn (yes/no), satuan (relasi tabel satuan), colocation (yes/no)

### Menu Vendor (CRUD)
- Form Vendor: Nama*, Email*, Kontak*, Alamat
- Form PIC (many): Nama PIC*, Bagian PIC*, Email PIC*, Kontak PIC*

### Menu Rekening (CRUD)
- Form: No rekening, Atas nama, Nomor VA, Tipe Rekening (Dinas, Umum PPN, Umum Non PPN)

### Menu ONT (CRUD)
- Form: Nama

### Menu Pajak (CRUD)
- Form: nama, rate (integer), rate pembagi (desimal)

### Menu Flags (CRUD)
- Form: Nama, Logo, Warna

### Menu Wilayah (Read Only + Sync) ✅ SUDAH ADA
- Data disinkronisasi dari project lain

### Menu Master Tiket
- CRUD Kategori: nama kategori
- CRUD Sub-kategori: kategori_id, nama subkategori
- CRUD Prioritas: nama prioritas, warna prioritas, lama tiket, satuan tiket

### Menu Cluster (CRUD)
- Form: Nama Cluster, Wilayah Pelayanan (relasi ke tabel wilayah pelayanan yang ada server radius)

---

## Urutan Prioritas Implementasi

Berikut adalah rekomendasi urutan pengerjaan berdasarkan tingkat kesulitan dan dependensi:

### Tier 1 — Paling Gampang (CRUD Sederhana, 1 tabel, sedikit field)
1. **Master Satuan**: (1 field: `nama`) - Dibutuhkan oleh tabel lain, kerjakan pertama.
2. **ONT**: (1 field: `nama`)
3. **Pajak**: (3 field: `nama`, `rate`, `rate_pembagi`)
4. **Rekening**: (4 field: `no_rekening`, `atas_nama`, `nomor_va`, `tipe`)
5. **Flags**: (3 field: `nama`, `logo`, `warna`)

### Tier 2 — Sedang (Ada relasi antar tabel)
6. **Cluster**: (2 field + relasi ke `wilayah_pelayanan`)
7. **Master Service**: (Relasi ke tabel `satuan`, toggle ppn/colocation)
8. **Master Tiket**: (3 sub-CRUD: Kategori, Sub-kategori, Prioritas)

### Tier 3 — Kompleks (Multi-tabel, logika bisnis)
9. **Vendor**: (Relasi one-to-many Vendor -> PIC)
10. **Pegawai**: (Banyak field, relasi ke User + Role, upload foto, logika khusus marketing)
11. **Marketing**: (Tergantung Pegawai selesai dulu)

**Rekomendasi Utama:** Mulai dari pembuatan **Master Satuan** karena strukturnya paling sederhana dan dibutuhkan oleh menu lain seperti Master Service.
Opsi
---

## Tips Implementasi

1. **Saat membuat CRUD baru**, ikuti pattern dari `JabatanController` (CRUD lengkap) atau `PermissionController` (CRUD via modal AJAX)
2. **Saat menambah menu sidebar**, edit `resources/views/layouts/sidebar.blade.php` — gunakan pattern submenu yang sudah ada
3. **Migration**: Penamaan file otomatis dari artisan, nama tabel snake_case plural Bahasa Indonesia
4. **Seeder**: Buat seeder terpisah per modul, register di `DatabaseSeeder`
5. **Form Request**: Boleh digunakan (contoh: `PelangganCorporateStoreRequest`), atau validasi langsung di controller
6. **Response JSON** untuk AJAX operations (delete, modal CRUD):
   ```php
   return response()->json(['success' => true, 'message' => '...']);
   ```
7. **Response Redirect** untuk form submission standar:
   ```php
   return redirect()->route('...')->with('success', '...');
   ```
