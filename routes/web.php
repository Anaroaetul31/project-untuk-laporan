<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OvertimeRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ShiftSwapController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login.index');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('/login/2fa', [LoginController::class, 'showTwoFactorForm'])->name('login.2fa');
Route::post('/login/2fa', [LoginController::class, 'verifyTwoFactor'])->name('login.2fa.verify');
Route::post('/login/2fa/cancel', [LoginController::class, 'cancelTwoFactor'])->name('login.2fa.cancel');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin,hrd'])->group(function () {
    Route::get('/pegawai', [EmployeeController::class, 'index'])->name('pegawai.index');
    Route::get('/pegawai/export', [EmployeeController::class, 'export'])->name('pegawai.export');
    Route::get('/pegawai/create', [EmployeeController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai', [EmployeeController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/{id}/edit', [EmployeeController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/{id}', [EmployeeController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [EmployeeController::class, 'destroy'])->name('pegawai.destroy');
});

Route::middleware('auth')->controller(LeaveRequestController::class)->group(function () {
    Route::get('/cuti', 'index')->name('cuti.index');
    Route::post('/cuti', 'store')->name('cuti.store');
    Route::delete('/cuti/{leave}', 'destroy')->name('cuti.destroy');

    // Khusus Admin & HRD
    Route::middleware('role:admin,hrd')->group(function () {
        Route::get('/cuti/kelola', 'kelola')->name('cuti.kelola');
        Route::get('/cuti/export', 'export')->name('cuti.export');
        Route::patch('/cuti/{leave}/setujui', 'approve')->name('cuti.approve');
        Route::patch('/cuti/{leave}/tolak', 'reject')->name('cuti.reject');
        Route::patch('/cuti/{leave}/reset', 'resetStatus')->name('cuti.reset');
    });
});

Route::get('/penggajian', [PayrollController::class, 'index'])->name('penggajian.index')->middleware('auth');
Route::get('/penggajian/cetak/{id?}', [PayrollController::class, 'cetak'])->name('penggajian.cetak')->middleware('auth');

Route::get('/kalender', [ScheduleController::class, 'index'])->middleware('auth')->name('kalender');
Route::get('/kalender/cetak', [ScheduleController::class, 'cetak'])->middleware('auth')->name('kalender.cetak');
Route::get('/kalender/cetak-pengajuan', [ScheduleController::class, 'cetakPengajuan'])->middleware('auth')->name('kalender.cetak-pengajuan');
Route::post('/kalender/sync', [ScheduleController::class, 'sync'])->middleware('auth')->name('kalender.sync');
Route::get('/kalender/sync-google', [ScheduleController::class, 'syncGoogleCalendar'])->middleware('auth')->name('kalender.sync-google');
Route::get('/kalender/export-ics', [ScheduleController::class, 'exportIcs'])->middleware('auth')->name('kalender.export-ics');
Route::get('/kalender/feed.ics', [ScheduleController::class, 'exportIcs'])->middleware('auth')->name('kalender.feed');

// Agenda Kalender (Popup Topbar & Manajemen)
Route::middleware('auth')->group(function () {
    Route::get('/agenda/monthly', [AgendaController::class, 'getMonthly'])->name('agenda.monthly');
    Route::post('/agenda/store', [AgendaController::class, 'store'])->name('agenda.store');
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('agenda.destroy');
});

// Modul Presensi & Biometrik Wajah
Route::middleware('auth')->group(function () {
    Route::get('/absensi', [AttendanceController::class, 'index'])->name('absensi');
    Route::post('/absensi/store', [AttendanceController::class, 'store'])->name('absensi.store');
    Route::post('/absensi/register-face', [AttendanceController::class, 'registerFace'])->name('absensi.register-face');
    Route::post('/absensi/reset-pulang-test', [AttendanceController::class, 'resetPulangTest'])->name('absensi.reset-pulang-test');
});

// Modul Lembur Pegawai
Route::middleware('auth')->prefix('lembur')->group(function () {
    Route::get('/', [OvertimeRequestController::class, 'index'])->name('lembur.index');
    Route::post('/', [OvertimeRequestController::class, 'store'])->name('lembur.store');
    Route::delete('/{id}', [OvertimeRequestController::class, 'destroy'])->name('lembur.destroy');
});

Route::get('/pengaturan', [SettingController::class, 'index'])->middleware(['auth', 'role:admin,hrd'])->name('pengaturan');
Route::post('/pengaturan', [SettingController::class, 'store'])->middleware(['auth', 'role:admin,hrd'])->name('pengaturan.store');

Route::middleware('auth')->prefix('pengaturan-akun')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('pengaturan-akun');
    Route::post('/update-preferences', [ProfileController::class, 'updatePreferences'])->name('pengaturan-akun.update-preferences');
    Route::post('/update-profil', [ProfileController::class, 'updateProfile'])->name('pengaturan-akun.update-profil');
    Route::post('/update-password', [ProfileController::class, 'updatePassword'])->name('pengaturan-akun.update-password');
});

// 2FA Routes
Route::prefix('pengaturan-akun/2fa')->middleware('auth')->group(function () {
    Route::get('/setup', [TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('/confirm', [TwoFactorController::class, 'confirm'])->name('2fa.confirm');
    Route::get('/recovery-codes', [TwoFactorController::class, 'recoveryCodes'])->name('2fa.recovery-codes');
    Route::post('/regenerate-recovery-codes', [TwoFactorController::class, 'regenerateRecoveryCodes'])->name('2fa.regenerate-recovery-codes');
    Route::get('/download-recovery-codes', [TwoFactorController::class, 'downloadRecoveryCodes'])->name('2fa.download-recovery-codes');
    Route::post('/update-wa', [TwoFactorController::class, 'updateWaNumber'])->name('2fa.update-wa');
    Route::post('/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
});

Route::get('/notifikasi', function () {
    return view('notifikasi.index');
})->middleware('auth')->name('notifikasi');

Route::get('/kalender-kerja', [AgendaController::class, 'index'])->middleware('auth')->name('kalender.kerja');

// HRD Routes
Route::prefix('hrd')->middleware(['auth', 'role:admin,hrd'])->group(function () {
    Route::get('/approval-cuti', [LeaveRequestController::class, 'kelola'])->name('hrd.approval-cuti');
    Route::get('/approval-cuti/export', [LeaveRequestController::class, 'export'])->name('hrd.approval-cuti.export');

    // Persetujuan Lembur Karyawan
    Route::get('/approval-lembur', [OvertimeRequestController::class, 'hrdIndex'])->name('hrd.approval-lembur');
    Route::post('/approval-lembur/{id}/approve', [OvertimeRequestController::class, 'approve'])->name('hrd.approval-lembur.approve');
    Route::post('/approval-lembur/{id}/reject', [OvertimeRequestController::class, 'reject'])->name('hrd.approval-lembur.reject');

    // Jabatan CRUD & Export
    Route::get('/jabatan', [JabatanController::class, 'index'])->name('hrd.jabatan');
    Route::post('/jabatan', [JabatanController::class, 'store'])->name('hrd.jabatan.store');
    Route::put('/jabatan/{id}', [JabatanController::class, 'update'])->name('hrd.jabatan.update');
    Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy'])->name('hrd.jabatan.destroy');
    Route::get('/jabatan/export', [JabatanController::class, 'export'])->name('hrd.jabatan.export');

    // Divisi CRUD & Export
    Route::get('/divisi', [DivisiController::class, 'index'])->name('hrd.divisi');
    Route::post('/divisi', [DivisiController::class, 'store'])->name('hrd.divisi.store');
    Route::put('/divisi/{id}', [DivisiController::class, 'update'])->name('hrd.divisi.update');
    Route::delete('/divisi/{id}', [DivisiController::class, 'destroy'])->name('hrd.divisi.destroy');
    Route::get('/divisi/export', [DivisiController::class, 'export'])->name('hrd.divisi.export');

    // Rekap Absensi & Export Excel/PDF
    Route::get('/rekap-absensi', [RekapAbsensiController::class, 'index'])->name('hrd.rekap-absensi');
    Route::get('/rekap-absensi/export-excel', [RekapAbsensiController::class, 'exportExcel'])->name('hrd.rekap-absensi.export-excel');
    Route::get('/rekap-absensi/export-pdf', [RekapAbsensiController::class, 'exportPdf'])->name('hrd.rekap-absensi.export-pdf');

    Route::get('/rekap-absensi/export-karyawan', [RekapAbsensiController::class, 'exportKaryawan'])->name('hrd.rekap-absensi.export-karyawan');

    Route::get('/payroll', [PayrollController::class, 'hrdIndex'])->name('hrd.payroll');
    Route::get('/payroll/create', [PayrollController::class, 'create'])->name('hrd.payroll.create');
    Route::get('/payroll/preview', [PayrollController::class, 'previewAttendance'])->name('hrd.payroll.preview');
    Route::post('/payroll/generate', [PayrollController::class, 'generateMonthlyPayroll'])->name('hrd.payroll.generate');
    Route::patch('/payroll/{id}/status', [PayrollController::class, 'updateStatus'])->name('hrd.payroll.update-status');
    Route::delete('/payroll/{id}', [PayrollController::class, 'destroy'])->name('hrd.payroll.destroy');

    // Pengaturan Gaji, Tunjangan & Potongan
    Route::get('/tunjangan', [\App\Http\Controllers\AllowanceController::class, 'index'])->name('hrd.tunjangan.index');
    Route::get('/tunjangan/karyawan/{id}/edit', [\App\Http\Controllers\AllowanceController::class, 'editEmployeeSalary'])->name('hrd.tunjangan.edit');
    Route::post('/tunjangan/karyawan/{id}', [\App\Http\Controllers\AllowanceController::class, 'updateEmployeeSalary'])->name('hrd.tunjangan.update');
    Route::get('/tunjangan/karyawan/{id}/data', [\App\Http\Controllers\AllowanceController::class, 'getEmployeeSalaryData'])->name('hrd.tunjangan.data');
    Route::post('/tunjangan/komponen', [\App\Http\Controllers\AllowanceController::class, 'storeComponent'])->name('hrd.tunjangan.component.store');
    Route::delete('/tunjangan/komponen/{id}', [\App\Http\Controllers\AllowanceController::class, 'destroyComponent'])->name('hrd.tunjangan.component.destroy');

    // Manajemen Shift & Plotting Jadwal
    Route::get('/shift', [ShiftController::class, 'index'])->name('hrd.shift.index');
    Route::get('/shift/assign', [ShiftController::class, 'assignPage'])->name('hrd.shift.assign.page');
    Route::get('/shift/auto-generate', [ShiftController::class, 'autoGeneratePage'])->name('hrd.shift.auto-generate.page');
    Route::get('/shift/search-employees', [ShiftController::class, 'searchEmployees'])->name('hrd.shift.search-employees');
    Route::post('/shift', [ShiftController::class, 'store'])->name('hrd.shift.store');
    Route::get('/shift/{id}', fn () => redirect()->route('hrd.shift.index'));
    Route::put('/shift/{id}', [ShiftController::class, 'update'])->name('hrd.shift.update');
    Route::delete('/shift/{id}', [ShiftController::class, 'destroy'])->name('hrd.shift.destroy');
    Route::post('/shift/assign', [ShiftController::class, 'assign'])->name('hrd.shift.assign');
    Route::post('/shift/auto-generate', [ShiftController::class, 'autoGenerate'])->name('hrd.shift.auto-generate');
    Route::delete('/shift/schedule/{id}', [ShiftController::class, 'destroySchedule'])->name('hrd.shift.schedule.destroy');
    Route::post('/shift/default', [ShiftController::class, 'setDefaultShift'])->name('hrd.shift.default');
    Route::get('/shift/export-excel', [ShiftController::class, 'exportExcel'])->name('hrd.shift.export-excel');

    // Persetujuan Tukar Shift oleh HRD
    Route::post('/shift/swap/{id}/approve', [ShiftSwapController::class, 'hrdApprove'])->name('hrd.shift.swap.approve');
    Route::post('/shift/swap/{id}/reject', [ShiftSwapController::class, 'hrdReject'])->name('hrd.shift.swap.reject');

    // Manajemen Role & Hak Akses (Permissions Spatie)
    Route::get('/roles', [RolePermissionController::class, 'index'])->name('hrd.roles.index');
    Route::get('/roles/list', [RolePermissionController::class, 'rolesList'])->name('hrd.roles.list');
    Route::get('/roles/{id}/edit', [RolePermissionController::class, 'editRole'])->name('hrd.roles.edit');
    Route::put('/roles/{id}', [RolePermissionController::class, 'updateRole'])->name('hrd.roles.update');
    Route::post('/roles', [RolePermissionController::class, 'storeRole'])->name('hrd.roles.store');
    Route::delete('/roles/{id}', [RolePermissionController::class, 'destroyRole'])->name('hrd.roles.destroy');
    Route::put('/roles/{id}/permissions', [RolePermissionController::class, 'updateRolePermissions'])->name('hrd.roles.update-permissions');
    Route::post('/roles/assign-user', [RolePermissionController::class, 'assignUserRole'])->name('hrd.roles.assign-user');

    // Manajemen Permission CRUD
    Route::post('/permissions', [RolePermissionController::class, 'storePermission'])->name('hrd.permissions.store');
    Route::put('/permissions/{id}', [RolePermissionController::class, 'updatePermission'])->name('hrd.permissions.update');
    Route::delete('/permissions/{id}', [RolePermissionController::class, 'destroyPermission'])->name('hrd.permissions.destroy');
});

// Tukar Shift Pegawai (Shift Swap Antar Karyawan)
Route::middleware('auth')->prefix('tukar-shift')->group(function () {
    Route::get('/', [ShiftSwapController::class, 'index'])->name('tukar-shift.index');
    Route::get('/jadwal-rekan', [ShiftSwapController::class, 'getColleagueSchedules'])->name('tukar-shift.jadwal-rekan');
    Route::post('/', [ShiftSwapController::class, 'store'])->name('tukar-shift.store');
    Route::post('/{id}/rekan-respond', [ShiftSwapController::class, 'rekanRespond'])->name('tukar-shift.rekan-respond');
    Route::post('/{id}/cancel', [ShiftSwapController::class, 'cancel'])->name('tukar-shift.cancel');
});

// Alias & Shortcut URL untuk Manajemen Shift agar akses langsung tanpa prefix /hrd tidak menghasilkan 404
Route::get('/shift', fn () => redirect()->route('hrd.shift.index'))->middleware(['auth', 'role:admin,hrd'])->name('shift.index');
Route::get('/shifts', fn () => redirect()->route('hrd.shift.index'))->middleware(['auth', 'role:admin,hrd']);
Route::get('/manajemen-shift', fn () => redirect()->route('hrd.shift.index'))->middleware(['auth', 'role:admin,hrd']);

Route::get('/bantuan', [HelpController::class, 'index'])->name('bantuan.index')->middleware('auth');
Route::post('/bantuan/chat', [HelpController::class, 'chat'])->name('bantuan.chat')->middleware('auth');
