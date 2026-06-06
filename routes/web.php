<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BroadSubjectController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\ImportColumnSettingController;
use App\Http\Controllers\PeerRecordController;
use App\Http\Controllers\PeerUploadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SpecificSubjectController;
use App\Http\Controllers\TerritoryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin dashboard
    Route::middleware(['role:admin,super_admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('/faculties', FacultyController::class);
        Route::resource('/users', UserController::class);
        Route::resource('/broad-subjects', BroadSubjectController::class);
        Route::resource('/specific-subjects', SpecificSubjectController::class);
        Route::resource('/countries', CountryController::class)->except(['show']);
        Route::resource('/territories', TerritoryController::class)->except(['show']);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/admin/import-column-settings', [ImportColumnSettingController::class, 'edit'])
            ->name('import-column-settings.edit');
        Route::put('/admin/import-column-settings', [ImportColumnSettingController::class, 'update'])
            ->name('import-column-settings.update');
    });

    // Peer records (faculty + admin)
    Route::get('/peer-records/{peerType}', [PeerRecordController::class, 'index'])->name('peer-records.index');
    Route::get('/peer-records/{peerType}/create', [PeerRecordController::class, 'create'])->name('peer-records.create');
    Route::get('/peer-records/{peerType}/create-multiple', [PeerRecordController::class, 'createMultiple'])->name('peer-records.create-multiple');
    Route::post('/peer-records/{peerType}/create-multiple', [PeerRecordController::class, 'storeMultiple'])->name('peer-records.store-multiple');
    Route::post('/peer-records/{peerType}/bulk-delete', [PeerRecordController::class, 'bulkDelete'])->name('peer-records.bulk-delete');
    Route::post('/peer-records/{peerType}/bulk-status', [PeerRecordController::class, 'bulkUpdateStatus'])->name('peer-records.bulk-status');
    Route::post('/peer-records/{peerType}', [PeerRecordController::class, 'store'])->name('peer-records.store');
    Route::get('/peer-records/{peerType}/{peerRecord}', [PeerRecordController::class, 'show'])->name('peer-records.show');
    Route::get('/peer-records/{peerType}/{peerRecord}/edit', [PeerRecordController::class, 'edit'])->name('peer-records.edit');
    Route::put('/peer-records/{peerType}/{peerRecord}', [PeerRecordController::class, 'update'])->name('peer-records.update');
    Route::delete('/peer-records/{peerType}/{peerRecord}', [PeerRecordController::class, 'destroy'])->name('peer-records.destroy');
    Route::post('/peer-records/{peerType}/{peerRecord}/status', [PeerRecordController::class, 'updateStatus'])->name('peer-records.status');

    // Upload
    Route::get('/peer-records/{peerType}/upload/form', [PeerUploadController::class, 'create'])->name('peer-records.upload');
    Route::post('/peer-records/{peerType}/upload/preview', [PeerUploadController::class, 'preview'])->name('peer-records.upload.preview');
    Route::post('/peer-records/{peerType}/upload/import', [PeerUploadController::class, 'import'])->name('peer-records.upload.import');
    Route::get('/peer-records/{peerType}/template/download', [PeerUploadController::class, 'downloadTemplate'])->name('peer-records.template');

    // Reports & export
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
});

require __DIR__.'/auth.php';
