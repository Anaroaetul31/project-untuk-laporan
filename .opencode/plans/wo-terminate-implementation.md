# WO TERMINATE - Implementation Plan

## Files to Create (8)

### 1. Migration: workorder_terminates
- Table: `workorder_terminates`
- Columns: id, pelanggan_corporate_id (FK), terminasi_id (FK nullable), nomor_wo (unique), tanggal, status (default: draft), teknisi_1 (FK nullable), teknisi_2 (json nullable), jam_mulai (nullable), jam_selesai (nullable), perangkat_ditarik (json nullable), catatan (nullable), created_by (FK nullable), updated_by (FK nullable), timestamps

### 2. Migration: workorder_terminate_lampirans
- Table: `workorder_terminate_lampirans`
- Columns: id, workorder_terminate_id (FK cascade), file, keterangan (nullable), created_by (FK nullable), timestamps

### 3. Model: WorkOrderTerminate
- Relasi: pelanggan(), terminasi(), teknisi(), lampirans(), creator(), updater()
- Accessors: getTeknisi2IdsAttribute, getTeknisi2NamesAttribute, getNomorUrutAttribute
- Casts: teknisi_2 (array), tanggal (date), jam_mulai/jam_selesai (datetime:H:i:s), perangkat_ditarik (array)

### 4. Model: WorkOrderTerminateLampiran
- Relasi: workOrder(), creator()

### 5. Controller: WorkOrderTerminateController
Methods:
- `index()` — view with statistics (total, draft, ditugaskan, proses, selesai)
- `getStatistics()` — count per status
- `getData()` — DataTables server-side with pelanggan, teknisi
- `store()` — create WO, generate nomor_wo (WO/T/FBT/2026-XXX)
- `show($id)` — detail page
- `pilihTeknisi()` — assign teknisi_1 + teknisi_2
- `mulai()` — set jam_mulai, status → 'proses'
- `selesai()` — set jam_selesai, status → 'selesai'
- `storeLampiran()` — upload lampiran
- `addLampiran()` — add multiple lampiran
- `destroy()` — delete WO

### 6. View: wo_terminate/index.blade.php
- Dark header (#212130) with badge "WORK ORDER TERMINATE"
- 5 stat cards: Total, Draft, Ditugaskan, Proses, Selesai
- DataTable: No, Nomor WO, Pelanggan, Tanggal, Teknisi, Status, Aksi
- Modal: Tambah WO (pilih pelanggan), Pilih Teknisi

### 7. View: wo_terminate/show.blade.php
- Info WO (nomor, status, tanggal)
- Info pelanggan
- Info teknisi
- Timeline/status workflow buttons
- Lampiran list
- Form perangkat ditarik

### 8. View: wo_terminate/_lampiran.blade.php (partial)

## Files to Modify (3)

### 9. routes/web.php
```php
Route::prefix('wo-terminate')->name('wo_terminate.')->group(function () {
    Route::get('/', [WorkOrderTerminateController::class, 'index'])->name('index');
    Route::get('/get-data', [WorkOrderTerminateController::class, 'getData'])->name('data');
    Route::get('/get-statistics', [WorkOrderTerminateController::class, 'getStatistics'])->name('statistics');
    Route::post('/', [WorkOrderTerminateController::class, 'store'])->name('store');
    Route::get('/{id}', [WorkOrderTerminateController::class, 'show'])->name('show');
    Route::post('/{id}/pilih-teknisi', [WorkOrderTerminateController::class, 'pilihTeknisi'])->name('pilih_teknisi');
    Route::post('/{id}/mulai', [WorkOrderTerminateController::class, 'mulai'])->name('mulai');
    Route::post('/{id}/selesai', [WorkOrderTerminateController::class, 'selesai'])->name('selesai');
    Route::post('/{id}/store-lampiran', [WorkOrderTerminateController::class, 'storeLampiran'])->name('store_lampiran');
    Route::post('/{id}/add-lampiran', [WorkOrderTerminateController::class, 'addLampiran'])->name('add_lampiran');
    Route::delete('/{id}', [WorkOrderTerminateController::class, 'destroy'])->name('destroy');
});
```

### 10. sidebar.blade.php
Add menu "WO Terminate" after "Terminasi" menu item.

### 11. PermissionSeeder.php
Add 'WorkOrderTerminate' => 'WO Terminate' module.

## Reference Pattern
Model: WorkOrderInstalasi (81 lines)
Controller: WorkOrderInstalasiController (1085 lines) — follow same structure
Views: wo_instalasi/index.blade.php (902 lines)

## Status Workflow
draft → ditugaskan (pilih teknisi) → proses (mulai) → selesai
                                                                  ↘ dibatalkan

## Notes
- Permission: `create-workorderterminate`, `read-workorderterminate`, `update-workorderterminate`, `delete-workorderterminate`
- Nomor WO: `WO/T/FBT/{tahun}-{XXX}` (auto increment per tahun, padding 3 digit)
- Storage: `wo_terminate/lampiran/` for uploaded files
