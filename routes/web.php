<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\FacultyDownloadController;
use App\Http\Controllers\PublicSurveyController;
use App\Http\Controllers\DataResetController;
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
use App\Models\Country;
use App\Models\SpecificSubject;
use App\Models\Territory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('locale.switch');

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
        Route::get('/admin/dashboard/export-pdf', [AdminDashboardController::class, 'exportOverviewPdf'])->name('admin.dashboard.export-pdf');

        // Faculty downloads — view & download (admin + super_admin)
        Route::get('/faculties/{faculty}/downloads', [FacultyDownloadController::class, 'index'])->name('faculty-downloads.index');
        Route::get('/faculties/{faculty}/downloads/{download}/download', [FacultyDownloadController::class, 'download'])->name('faculty-downloads.download');
    });

    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/admin/import-column-settings', [ImportColumnSettingController::class, 'edit'])
            ->name('import-column-settings.edit');
        Route::put('/admin/import-column-settings', [ImportColumnSettingController::class, 'update'])
            ->name('import-column-settings.update');

        Route::get('/admin/data-reset', [DataResetController::class, 'index'])->name('data-reset.index');
        Route::delete('/admin/data-reset', [DataResetController::class, 'destroy'])->name('data-reset.destroy');

        // Faculty downloads — manage (super_admin only)
        Route::get('/faculties/{faculty}/downloads/create', [FacultyDownloadController::class, 'create'])->name('faculty-downloads.create');
        Route::post('/faculties/{faculty}/downloads', [FacultyDownloadController::class, 'store'])->name('faculty-downloads.store');
        Route::get('/faculties/{faculty}/downloads/{download}/edit', [FacultyDownloadController::class, 'edit'])->name('faculty-downloads.edit');
        Route::put('/faculties/{faculty}/downloads/{download}', [FacultyDownloadController::class, 'update'])->name('faculty-downloads.update');
        Route::delete('/faculties/{faculty}/downloads/{download}', [FacultyDownloadController::class, 'destroy'])->name('faculty-downloads.destroy');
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

    // JSON data endpoints (need web session/auth)
    Route::prefix('api')->group(function () {
        Route::get('/specific-subjects', function (Request $request) {
            $subjects = SpecificSubject::where('is_active', true)
                ->when($request->broad_subject_id, fn($q) => $q->where('broad_subject_id', $request->broad_subject_id))
                ->orderBy('sort_order')
                ->get(['id', 'name']);
            return response()->json($subjects);
        });

        Route::get('/countries', function (Request $request) {
            $countries = Country::where('is_active', true)
                ->when($request->q, fn($q) => $q->where('name', 'like', '%'.$request->q.'%'))
                ->orderBy('name')
                ->limit(50)
                ->get(['id', 'name', 'code']);
            return response()->json($countries);
        });

        Route::get('/territories', function (Request $request) {
            $territories = Territory::where('is_active', true)
                ->when($request->q, fn($q) => $q->where('name', 'like', '%'.$request->q.'%'))
                ->when($request->country, function ($q) use ($request) {
                    $country = Country::where('name', $request->country)->first();
                    if ($country) {
                        $q->where('country_id', $country->id);
                    }
                })
                ->orderBy('name')
                ->limit(50)
                ->get(['id', 'name']);
            return response()->json($territories);
        });
    });
});

// Public survey (no auth required)
Route::get('/qs-academic-survey-consent-form', [PublicSurveyController::class, 'show'])->name('public.survey.show');
Route::post('/qs-academic-survey-consent-form', [PublicSurveyController::class, 'store'])->name('public.survey.store');
Route::get('/qs-academic-survey-thank-you', fn() => view('public.survey-success'))->name('public.survey.success');

// Public API for survey form dropdowns (mirrors /api/* but without auth)
Route::prefix('public-api')->group(function () {
    Route::get('/specific-subjects', function (Request $request) {
        $subjects = SpecificSubject::where('is_active', true)
            ->when($request->broad_subject_id, fn($q) => $q->where('broad_subject_id', $request->broad_subject_id))
            ->orderBy('sort_order')
            ->get(['id', 'name']);
        return response()->json($subjects);
    });

    Route::get('/countries', function (Request $request) {
        $countries = Country::where('is_active', true)
            ->when($request->q, fn($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->orderBy('name')
            ->limit(50)
            ->get(['id', 'name', 'code']);
        return response()->json($countries);
    });

    Route::get('/territories', function (Request $request) {
        $territories = Territory::where('is_active', true)
            ->when($request->q, fn($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->country, function ($q) use ($request) {
                $country = Country::where('name', $request->country)->first();
                if ($country) {
                    $q->where('country_id', $country->id);
                }
            })
            ->orderBy('name')
            ->limit(50)
            ->get(['id', 'name']);
        return response()->json($territories);
    });
});

require __DIR__.'/auth.php';
