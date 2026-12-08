<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiComparisonController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StlsController;
use App\Http\Controllers\TenagaSensorController;
use Illuminate\Support\Facades\Route;

// ─── Landing Page & Verifikasi QR e-STLS (Publik) ────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/verifikasi-stls/{ticketId}', [StlsController::class, 'verifyPublic'])->name('stls.verify');

// ─── Autentikasi ─────────────────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Dashboard Pengunjung (Role: pengunjung) ──────────────────────────────────
Route::prefix('pengunjung')->name('pengunjung.')->middleware(['auth', 'role:pengunjung'])->group(function () {
    Route::get('/', [PengunjungController::class, 'dashboard'])->name('dashboard');
    Route::get('/ajukan', [PengunjungController::class, 'pengajuanCreate'])->name('ajukan');
    Route::post('/ajukan', [PengunjungController::class, 'pengajuanStore'])->name('ajukan.store');
    Route::get('/riwayat', [PengunjungController::class, 'riwayat'])->name('riwayat');
    Route::get('/detail/{id}', [PengunjungController::class, 'detail'])->name('detail');
    Route::get('/stls/{id}', [PengunjungController::class, 'downloadStls'])->name('stls');
});

// ─── Dashboard Tenaga Sensor (Role: tenaga_sensor) ────────────────────────────
Route::prefix('tenaga-sensor')->name('ts.')->middleware(['auth', 'role:tenaga_sensor'])->group(function () {
    Route::get('/', [TenagaSensorController::class, 'dashboard'])->name('dashboard');
    Route::get('/antrian', [TenagaSensorController::class, 'antrian'])->name('antrian');
    Route::get('/telaah/{id}', [TenagaSensorController::class, 'telaah'])->name('telaah');
    Route::post('/telaah/{id}/analyze', [TenagaSensorController::class, 'reanalyze'])->name('telaah.analyze');
    Route::post('/verifikasi/{id}', [TenagaSensorController::class, 'verifikasi'])->name('verifikasi');

    // Akses ke fitur klasifikasi & analisis untuk Tenaga Sensor
    Route::get('/klasifikasi', [ClassificationController::class, 'index'])->name('klasifikasi');
    Route::get('/klasifikasi/{id}', [ClassificationController::class, 'show'])->name('klasifikasi.show');
    Route::post('/klasifikasi/{id}/verify', [ClassificationController::class, 'verify'])->name('klasifikasi.verify');
    Route::post('/klasifikasi/{id}/analyze', [ClassificationController::class, 'reanalyze'])->name('klasifikasi.analyze');
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('riwayat');
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan');
    Route::get('/perbandingan-ai', [AiComparisonController::class, 'index'])->name('perbandingan-ai');
    Route::get('/stls/{id}', [StlsController::class, 'show'])->name('stls');
});

// ─── Dashboard Admin (Role: admin) ───────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Manajemen Pengguna
    Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
    Route::get('/pengguna/tambah', [AdminController::class, 'userCreate'])->name('users.create');
    Route::post('/pengguna/tambah', [AdminController::class, 'userStore'])->name('users.store');
    Route::get('/pengguna/{id}/edit', [AdminController::class, 'userEdit'])->name('users.edit');
    Route::put('/pengguna/{id}', [AdminController::class, 'userUpdate'])->name('users.update');
    Route::delete('/pengguna/{id}', [AdminController::class, 'userDestroy'])->name('users.destroy');
    Route::post('/pengguna/import-csv', [AdminController::class, 'userImportCsv'])->name('users.import-csv');

    // Manajemen Film
    Route::get('/film', [AdminController::class, 'films'])->name('films');
    Route::delete('/film/{id}', [AdminController::class, 'filmDestroy'])->name('films.destroy');

    // Log Aktivitas
    Route::get('/log-aktivitas', [AdminController::class, 'activityLogs'])->name('activity-logs');

    // Pengaturan Landing Page
    Route::get('/pengaturan-landing', [AdminController::class, 'landingSettings'])->name('landing-settings');
    Route::post('/pengaturan-landing', [AdminController::class, 'landingSettingsUpdate'])->name('landing-settings.update');

    // Ekspor Data
    Route::get('/ekspor-csv', [AdminController::class, 'exportCsv'])->name('export-csv');

    // Akses ke seluruh modul inti untuk Admin
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/klasifikasi', [ClassificationController::class, 'index'])->name('klasifikasi');
    Route::get('/klasifikasi/{id}', [ClassificationController::class, 'show'])->name('klasifikasi.show');
    Route::post('/klasifikasi/{id}/verify', [ClassificationController::class, 'verify'])->name('klasifikasi.verify');
    Route::post('/klasifikasi/{id}/analyze', [ClassificationController::class, 'reanalyze'])->name('klasifikasi.analyze');
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('riwayat');
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan');
    Route::get('/perbandingan-ai', [AiComparisonController::class, 'index'])->name('perbandingan-ai');
    Route::get('/stls/{id}', [StlsController::class, 'show'])->name('stls');
});

// ─── Rute Inti CMS (Dilindungi auth + role admin / tenaga_sensor) ───────────
Route::middleware(['auth', 'role:admin,tenaga_sensor'])->group(function () {
    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard.home');
    Route::get('/klasifikasi', [ClassificationController::class, 'index'])->name('klasifikasi.index');
    Route::get('/klasifikasi/{id}', [ClassificationController::class, 'show'])->name('klasifikasi.show');
    Route::post('/klasifikasi/{id}/verify', [ClassificationController::class, 'verify'])->name('klasifikasi.verify');
    Route::post('/klasifikasi/{id}/analyze', [ClassificationController::class, 'reanalyze'])->name('klasifikasi.analyze');
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{id}/json', [HistoryController::class, 'downloadSingleJson'])->name('riwayat.single-json');
    Route::get('/riwayat/export/master-json', [HistoryController::class, 'downloadMasterJson'])->name('riwayat.master-json');
    Route::get('/riwayat/export/batch-csv', [HistoryController::class, 'downloadBatchCsv'])->name('riwayat.batch-csv');
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/sync-esias', [ReportController::class, 'syncEsias'])->name('laporan.sync-esias');
    Route::get('/ringkasan-laporan', [ReportController::class, 'detail'])->name('laporan.detail');
    Route::get('/perbandingan-ai', [AiComparisonController::class, 'index'])->name('ai.comparison');
    Route::post('/perbandingan-ai/benchmark', [AiComparisonController::class, 'benchmark'])->name('ai.benchmark');
    Route::get('/stls/{id}', [StlsController::class, 'show'])->name('stls.show');
});

// ─── API Endpoints (Dilindungi Autentikasi) ──────────────────────────────────
Route::prefix('api')->middleware(['auth'])->group(function () {
    Route::post('/upload/chunk', [ClassificationController::class, 'chunkUpload'])->name('api.upload.chunk');
    Route::post('/upload/complete', [ClassificationController::class, 'completeUpload'])->name('api.upload.complete');
    Route::get('/job-status', [ClassificationController::class, 'jobStatus'])->name('api.job.status');

    Route::middleware(['role:admin,tenaga_sensor'])->group(function () {
        Route::get('/reports/master-json', [HistoryController::class, 'downloadMasterJson'])->name('api.reports.master');
        Route::get('/reports/batch-csv', [HistoryController::class, 'downloadBatchCsv'])->name('api.reports.csv');
    });
});
