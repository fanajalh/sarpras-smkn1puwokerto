<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetProposalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request, AuthController $auth, MaintenanceController $maintenance) {
    if ($request->user()) {
        return redirect($auth->homeRouteFor($request->user()));
    }

    return $maintenance->pelaporan($request);
})->name('home');

// Halaman Publik: Portal Pelaporan Kerusakan, Papan Tiket Publik, Scan QR, & Landing QR Aset Role-Aware
Route::get('/pelaporan', [MaintenanceController::class, 'pelaporan'])->name('pelaporan');
Route::post('/pelaporan', [MaintenanceController::class, 'store'])->middleware('throttle:public-report')->name('pelaporan.store');
Route::get('/tiket', [MaintenanceController::class, 'publicTickets'])->name('tiket.index');
Route::get('/scan', [AssetController::class, 'scan'])->name('scan');
Route::get('/scan/lookup', [AssetController::class, 'scanLookup'])->middleware('throttle:scan-lookup')->name('scan.lookup');
Route::get('/aset/{asset}', [AssetController::class, 'show'])->whereNumber('asset')->name('aset.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:password-reset')->name('password.email');

    Route::get('/reset-password/{token?}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:password-reset')->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil Pengguna
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    // Pusat Notifikasi
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/read-all', [NotificationController::class, 'markAllRead'])->name('notifikasi.read-all');

    // Denah Sekolah (Akses seluruh pengguna terautentikasi)
    Route::get('/denah', [LocationController::class, 'denah'])->name('denah.index');

    // Simpan Tiket Perbaikan (Admin/Petugas Terautentikasi)
    Route::post('/perbaikan', [MaintenanceController::class, 'store'])->name('perbaikan.store');

    // Detail Aset Default (untuk petugas)
    Route::get('/aset/detail', [AssetController::class, 'show'])->name('aset.detail');

    // Overview Dashboard (Waka, Operator, Kepala Sekolah)
    Route::middleware('role:waka_sarpras|operator_sarpras|kepala_sekolah')->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export/pdf', [ReportController::class, 'exportPdf'])->middleware('throttle:heavy-export')->name('laporan.pdf');
        Route::get('/laporan/export/excel', [ReportController::class, 'exportExcel'])->middleware('throttle:heavy-export')->name('laporan.excel');
        Route::get('/anggaran', [BudgetProposalController::class, 'index'])->name('anggaran.index');
    });

    // Pengajuan Usulan Anggaran (Waka & Operator Sarpras)
    Route::middleware('role:waka_sarpras|operator_sarpras')->group(function (): void {
        Route::post('/anggaran', [BudgetProposalController::class, 'store'])->name('anggaran.store');
    });

    // Dashboard Pimpinan
    Route::middleware('role:kepala_sekolah|waka_sarpras')->group(function (): void {
        Route::get('/pimpinan/dashboard', [DashboardController::class, 'pimpinan'])->name('pimpinan.dashboard');
    });

    // Approval & Review Anggaran (Hanya Kepala Sekolah)
    Route::middleware('role:kepala_sekolah')->group(function (): void {
        Route::post('/anggaran/{proposal}/decide', [BudgetProposalController::class, 'decide'])->whereNumber('proposal')->name('anggaran.decide');
    });

    // Realisasi Anggaran Setelah Disetujui (Hanya Waka Sarpras)
    Route::middleware('role:waka_sarpras')->group(function (): void {
        Route::post('/anggaran/{proposal}/realize', [BudgetProposalController::class, 'realize'])->whereNumber('proposal')->name('anggaran.realize');
    });

    // Update & Hapus Usulan Anggaran (Waka & Operator Sarpras)
    Route::middleware('role:waka_sarpras|operator_sarpras')->group(function (): void {
        Route::put('/anggaran/{proposal}', [BudgetProposalController::class, 'update'])->whereNumber('proposal')->name('anggaran.update');
        Route::delete('/anggaran/{proposal}', [BudgetProposalController::class, 'destroy'])->whereNumber('proposal')->name('anggaran.destroy');
    });

    // Dashboard Teknisi
    Route::middleware('role:teknisi|waka_sarpras|operator_sarpras')->group(function (): void {
        Route::get('/teknisi/dashboard', [DashboardController::class, 'teknisi'])->name('teknisi.dashboard');
        Route::post('/teknisi/tasks/{task}/update', [DashboardController::class, 'updateTeknisiTask'])->whereNumber('task')->name('teknisi.tasks.update');
    });

    // Master Lokasi, Inventaris Aset, & Manajemen Tiket Admin (Waka & Operator Sarpras)
    Route::middleware('role:waka_sarpras|operator_sarpras')->group(function (): void {
        Route::get('/lokasi', [LocationController::class, 'index'])->name('lokasi.index');
        Route::post('/lokasi/gedung', [LocationController::class, 'storeBuilding'])->name('lokasi.gedung.store');
        Route::put('/lokasi/gedung/{building}', [LocationController::class, 'updateBuilding'])->whereNumber('building')->name('lokasi.gedung.update');
        Route::delete('/lokasi/gedung/{building}', [LocationController::class, 'destroyBuilding'])->whereNumber('building')->name('lokasi.gedung.destroy');
        Route::post('/lokasi/ruangan', [LocationController::class, 'storeRoom'])->name('lokasi.ruangan.store');
        Route::put('/lokasi/ruangan/{room}', [LocationController::class, 'updateRoom'])->whereNumber('room')->name('lokasi.ruangan.update');
        Route::delete('/lokasi/ruangan/{room}', [LocationController::class, 'destroyRoom'])->whereNumber('room')->name('lokasi.ruangan.destroy');

        Route::get('/aset', [AssetController::class, 'index'])->name('aset.index');
        Route::get('/aset/tambah', [AssetController::class, 'create'])->name('aset.create');
        Route::post('/aset', [AssetController::class, 'store'])->name('aset.store');
        Route::get('/aset/{asset}/edit', [AssetController::class, 'edit'])->whereNumber('asset')->name('aset.edit');
        Route::put('/aset/{asset}', [AssetController::class, 'update'])->whereNumber('asset')->name('aset.update');
        Route::delete('/aset/{asset}', [AssetController::class, 'destroy'])->whereNumber('asset')->name('aset.destroy');
        Route::post('/aset/{asset}/split', [AssetController::class, 'split'])->whereNumber('asset')->name('aset.split');
        Route::post('/aset/mutasi', [AssetController::class, 'mutate'])->name('aset.mutasi');
        Route::get('/aset/cetak-qr', [AssetController::class, 'printQr'])->middleware('throttle:heavy-export')->name('aset.cetak-qr');

        Route::get('/laporan-masuk', [MaintenanceController::class, 'laporanMasuk'])->name('laporan-masuk.index');
        Route::get('/perbaikan/buat', [MaintenanceController::class, 'create'])->name('perbaikan.create');
        Route::post('/perbaikan/{ticket}/kelola', [MaintenanceController::class, 'manage'])->whereNumber('ticket')->name('perbaikan.manage');
    });

    // Monitoring & Lihat/Detail Perbaikan (Teknisi hanya bisa lihat tugasnya & update via teknisi.tasks.update)
    Route::middleware('role:waka_sarpras|operator_sarpras|teknisi')->group(function (): void {
        Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
        Route::post('/monitoring', [MonitoringController::class, 'store'])->name('monitoring.store');

        Route::get('/perbaikan', [MaintenanceController::class, 'index'])->name('perbaikan.index');
        Route::get('/perbaikan/detail', [MaintenanceController::class, 'show'])->name('perbaikan.detail');
        Route::get('/perbaikan/{ticket}', [MaintenanceController::class, 'show'])->whereNumber('ticket')->name('perbaikan.show');
    });

    // Pengaturan & Audit Log (Waka Sarpras)
    Route::middleware('role:waka_sarpras')->group(function (): void {
        Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [SettingController::class, 'updateSettings'])->name('pengaturan.update');
        Route::post('/pengaturan/periods', [SettingController::class, 'storePeriod'])->name('pengaturan.periods.store');
        Route::post('/pengaturan/users', [SettingController::class, 'storeUser'])->name('pengaturan.users.store');
        Route::put('/pengaturan/users/{user}', [SettingController::class, 'updateUser'])->whereNumber('user')->name('pengaturan.users.update');
        Route::delete('/pengaturan/users/{user}', [SettingController::class, 'destroyUser'])->whereNumber('user')->name('pengaturan.users.destroy');
        Route::get('/audit-log', [SettingController::class, 'auditLog'])->name('audit-log');
    });
});
