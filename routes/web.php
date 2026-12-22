<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AcademicJobTitleController;
use App\Http\Controllers\CollectionTargetController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\NewsletterEngagementController;
use App\Http\Controllers\NewsletterTemplateController;
use App\Http\Controllers\EmployerIndustryController;
use App\Http\Controllers\ImportSettingController;
use App\Http\Controllers\PublicSurveyController;
use App\Http\Controllers\SurveyLinkController;
use App\Http\Controllers\DataResetController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BroadSubjectController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployerPositionController;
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
use App\Models\AcademicJobTitle;
use App\Models\EmployerIndustry;
use App\Models\EmployerPosition;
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

// Public newsletter engagement links are protected by unguessable recipient tokens.
Route::get('/newsletter/open/{token}', [NewsletterEngagementController::class, 'open'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->middleware('throttle:120,1')
    ->name('newsletter.open');
Route::get('/newsletter/respond/{token}', [NewsletterEngagementController::class, 'responseForm'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->middleware('throttle:30,1')
    ->name('newsletter.response');
Route::post('/newsletter/respond/{token}', [NewsletterEngagementController::class, 'submitResponse'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->middleware('throttle:10,1')
    ->name('newsletter.response.submit');
Route::get('/newsletter/images/{filename}', [NewsletterEngagementController::class, 'image'])
    ->where('filename', '[A-Fa-f0-9-]+\.(?:jpg|png|gif|webp)')
    ->name('newsletter.image');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password-prompt/dismiss', [ProfileController::class, 'dismissPasswordPrompt'])->name('profile.password-prompt.dismiss');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin dashboard
    Route::middleware(['role:admin,super_admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        // Datatable endpoints (must be before resource routes to avoid wildcard conflicts)
        Route::get('/countries/datatable', [CountryController::class, 'datatable'])->name('countries.datatable');
        Route::get('/faculties/datatable', [FacultyController::class, 'datatable'])->name('faculties.datatable');
        Route::get('/users/datatable', [UserController::class, 'datatable'])->name('users.datatable');
        Route::get('/broad-subjects/datatable', [BroadSubjectController::class, 'datatable'])->name('broad-subjects.datatable');
        Route::get('/specific-subjects/datatable', [SpecificSubjectController::class, 'datatable'])->name('specific-subjects.datatable');
        Route::get('/academic-job-titles/datatable', [AcademicJobTitleController::class, 'datatable'])->name('academic-job-titles.datatable');
        Route::get('/employer-industries/datatable', [EmployerIndustryController::class, 'datatable'])->name('employer-industries.datatable');
        Route::get('/employer-positions/datatable', [EmployerPositionController::class, 'datatable'])->name('employer-positions.datatable');
        Route::get('/broad-subjects/create-multiple', [BroadSubjectController::class, 'createMultiple'])->name('broad-subjects.create-multiple');
        Route::post('/broad-subjects/store-multiple', [BroadSubjectController::class, 'storeMultiple'])->name('broad-subjects.store-multiple');
        Route::get('/broad-subjects/edit-multiple', [BroadSubjectController::class, 'editMultiple'])->name('broad-subjects.edit-multiple');
        Route::put('/broad-subjects/update-multiple', [BroadSubjectController::class, 'updateMultiple'])->name('broad-subjects.update-multiple');
        Route::delete('/broad-subjects/destroy-multiple', [BroadSubjectController::class, 'destroyMultiple'])->name('broad-subjects.destroy-multiple');
        Route::get('/specific-subjects/create-multiple', [SpecificSubjectController::class, 'createMultiple'])->name('specific-subjects.create-multiple');
        Route::post('/specific-subjects/store-multiple', [SpecificSubjectController::class, 'storeMultiple'])->name('specific-subjects.store-multiple');
        Route::get('/specific-subjects/edit-multiple', [SpecificSubjectController::class, 'editMultiple'])->name('specific-subjects.edit-multiple');
        Route::put('/specific-subjects/update-multiple', [SpecificSubjectController::class, 'updateMultiple'])->name('specific-subjects.update-multiple');
        Route::delete('/specific-subjects/destroy-multiple', [SpecificSubjectController::class, 'destroyMultiple'])->name('specific-subjects.destroy-multiple');
        Route::get('/academic-job-titles/create-multiple', [AcademicJobTitleController::class, 'createMultiple'])->name('academic-job-titles.create-multiple');
        Route::post('/academic-job-titles/store-multiple', [AcademicJobTitleController::class, 'storeMultiple'])->name('academic-job-titles.store-multiple');
        Route::get('/academic-job-titles/edit-multiple', [AcademicJobTitleController::class, 'editMultiple'])->name('academic-job-titles.edit-multiple');
        Route::put('/academic-job-titles/update-multiple', [AcademicJobTitleController::class, 'updateMultiple'])->name('academic-job-titles.update-multiple');
        Route::delete('/academic-job-titles/destroy-multiple', [AcademicJobTitleController::class, 'destroyMultiple'])->name('academic-job-titles.destroy-multiple');
        Route::get('/employer-industries/create-multiple', [EmployerIndustryController::class, 'createMultiple'])->name('employer-industries.create-multiple');
        Route::post('/employer-industries/store-multiple', [EmployerIndustryController::class, 'storeMultiple'])->name('employer-industries.store-multiple');
        Route::get('/employer-industries/edit-multiple', [EmployerIndustryController::class, 'editMultiple'])->name('employer-industries.edit-multiple');
        Route::put('/employer-industries/update-multiple', [EmployerIndustryController::class, 'updateMultiple'])->name('employer-industries.update-multiple');
        Route::delete('/employer-industries/destroy-multiple', [EmployerIndustryController::class, 'destroyMultiple'])->name('employer-industries.destroy-multiple');
        Route::get('/employer-positions/create-multiple', [EmployerPositionController::class, 'createMultiple'])->name('employer-positions.create-multiple');
        Route::post('/employer-positions/store-multiple', [EmployerPositionController::class, 'storeMultiple'])->name('employer-positions.store-multiple');
        Route::get('/employer-positions/edit-multiple', [EmployerPositionController::class, 'editMultiple'])->name('employer-positions.edit-multiple');
        Route::put('/employer-positions/update-multiple', [EmployerPositionController::class, 'updateMultiple'])->name('employer-positions.update-multiple');
        Route::delete('/employer-positions/destroy-multiple', [EmployerPositionController::class, 'destroyMultiple'])->name('employer-positions.destroy-multiple');
        Route::get('/faculties/create-multiple', [FacultyController::class, 'createMultiple'])->name('faculties.create-multiple');
        Route::post('/faculties/store-multiple', [FacultyController::class, 'storeMultiple'])->name('faculties.store-multiple');
        Route::get('/faculties/edit-multiple', [FacultyController::class, 'editMultiple'])->name('faculties.edit-multiple');
        Route::put('/faculties/update-multiple', [FacultyController::class, 'updateMultiple'])->name('faculties.update-multiple');
        Route::delete('/faculties/destroy-multiple', [FacultyController::class, 'destroyMultiple'])->name('faculties.destroy-multiple');
        Route::get('/countries/create-multiple', [CountryController::class, 'createMultiple'])->name('countries.create-multiple');
        Route::post('/countries/store-multiple', [CountryController::class, 'storeMultiple'])->name('countries.store-multiple');
        Route::get('/countries/edit-multiple', [CountryController::class, 'editMultiple'])->name('countries.edit-multiple');
        Route::put('/countries/update-multiple', [CountryController::class, 'updateMultiple'])->name('countries.update-multiple');
        Route::delete('/countries/destroy-multiple', [CountryController::class, 'destroyMultiple'])->name('countries.destroy-multiple');
        Route::get('/territories/create-multiple', [TerritoryController::class, 'createMultiple'])->name('territories.create-multiple');
        Route::post('/territories/store-multiple', [TerritoryController::class, 'storeMultiple'])->name('territories.store-multiple');
        Route::get('/territories/edit-multiple', [TerritoryController::class, 'editMultiple'])->name('territories.edit-multiple');
        Route::put('/territories/update-multiple', [TerritoryController::class, 'updateMultiple'])->name('territories.update-multiple');
        Route::delete('/territories/destroy-multiple', [TerritoryController::class, 'destroyMultiple'])->name('territories.destroy-multiple');
        Route::resource('/faculties', FacultyController::class);
        Route::resource('/users', UserController::class);
        Route::resource('/broad-subjects', BroadSubjectController::class);
        Route::resource('/specific-subjects', SpecificSubjectController::class);
        Route::resource('/countries', CountryController::class)->except(['show']);
        Route::resource('/territories', TerritoryController::class)->except(['show']);
        Route::resource('/academic-job-titles', AcademicJobTitleController::class)->except(['show']);
        Route::resource('/employer-industries', EmployerIndustryController::class)->except(['show']);
        Route::resource('/employer-positions', EmployerPositionController::class)->except(['show']);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/admin/dashboard/export-pdf', [AdminDashboardController::class, 'exportOverviewPdf'])->name('admin.dashboard.export-pdf');
        Route::post('/admin/dashboard/export-pdf', [AdminDashboardController::class, 'exportOverviewPdfPost'])->name('admin.dashboard.export-pdf-post');

    });

    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/admin/newsletter-senders', [\App\Http\Controllers\NewsletterSenderController::class, 'index'])->name('newsletter-senders.index');
        Route::post('/admin/newsletter-senders', [\App\Http\Controllers\NewsletterSenderController::class, 'store'])->name('newsletter-senders.store');
        Route::get('/admin/newsletter-senders/bulk-edit', [\App\Http\Controllers\NewsletterSenderController::class, 'bulkEdit'])->name('newsletter-senders.bulk-edit');
        Route::put('/admin/newsletter-senders/bulk', [\App\Http\Controllers\NewsletterSenderController::class, 'bulkUpdate'])->name('newsletter-senders.bulk-update');
        Route::delete('/admin/newsletter-senders/bulk', [\App\Http\Controllers\NewsletterSenderController::class, 'bulkDestroy'])->name('newsletter-senders.bulk-destroy');
        Route::get('/admin/newsletter-senders/{newsletterSender}/edit', [\App\Http\Controllers\NewsletterSenderController::class, 'edit'])->name('newsletter-senders.edit');
        Route::put('/admin/newsletter-senders/{newsletterSender}', [\App\Http\Controllers\NewsletterSenderController::class, 'update'])->name('newsletter-senders.update');
        Route::delete('/admin/newsletter-senders/{newsletterSender}', [\App\Http\Controllers\NewsletterSenderController::class, 'destroy'])->name('newsletter-senders.destroy');
        Route::get('/admin/newsletter-email-template', [\App\Http\Controllers\NewsletterEmailTemplateController::class, 'edit'])->name('newsletter-email-template.edit');
        Route::put('/admin/newsletter-email-template', [\App\Http\Controllers\NewsletterEmailTemplateController::class, 'update'])->name('newsletter-email-template.update');
        // Unified file & download management
        Route::get('/admin/downloads', [DownloadController::class, 'index'])->name('downloads.index');
        Route::get('/admin/downloads/create', [DownloadController::class, 'create'])->name('downloads.create');
        Route::post('/admin/downloads', [DownloadController::class, 'store'])->name('downloads.store');
        Route::get('/admin/downloads/{download}/edit', [DownloadController::class, 'edit'])->name('downloads.edit');
        Route::put('/admin/downloads/{download}', [DownloadController::class, 'update'])->name('downloads.update');
        Route::patch('/admin/downloads/{download}/toggle', [DownloadController::class, 'toggle'])->name('downloads.toggle');
        Route::delete('/admin/downloads/{download}', [DownloadController::class, 'destroy'])->name('downloads.destroy');

        // Data input settings (import/create/survey-link toggles)
        Route::get('/admin/data-input-settings', [ImportSettingController::class, 'edit'])->name('data-input-settings.edit');
        Route::put('/admin/data-input-settings', [ImportSettingController::class, 'update'])->name('data-input-settings.update');

        // Collection targets
        Route::get('/admin/collection-targets', [CollectionTargetController::class, 'index'])->name('collection-targets.index');
        Route::post('/admin/collection-targets', [CollectionTargetController::class, 'store'])->name('collection-targets.store');
        Route::put('/admin/collection-targets/{collectionTarget}', [CollectionTargetController::class, 'update'])->name('collection-targets.update');
        Route::patch('/admin/collection-targets/{collectionTarget}/toggle', [CollectionTargetController::class, 'toggle'])->name('collection-targets.toggle');
        Route::delete('/admin/collection-targets/{collectionTarget}', [CollectionTargetController::class, 'destroy'])->name('collection-targets.destroy');
        Route::post('/admin/collection-targets/faculty', [CollectionTargetController::class, 'storeFaculty'])->name('collection-targets.faculty.store');
        Route::post('/admin/collection-targets/faculty/reset', [CollectionTargetController::class, 'resetFacultyTargets'])->name('collection-targets.faculty.reset');

        Route::get('/admin/import-column-settings', [ImportColumnSettingController::class, 'edit'])
            ->name('import-column-settings.edit');
        Route::put('/admin/import-column-settings', [ImportColumnSettingController::class, 'update'])
            ->name('import-column-settings.update');

        Route::get('/admin/duplicate-settings', [\App\Http\Controllers\DuplicateSettingController::class, 'edit'])
            ->name('duplicate-settings.edit');
        Route::put('/admin/duplicate-settings', [\App\Http\Controllers\DuplicateSettingController::class, 'update'])
            ->name('duplicate-settings.update');

        Route::get('/admin/banned-email-settings', [\App\Http\Controllers\BannedEmailSettingController::class, 'edit'])
            ->name('banned-email-settings.edit');
        Route::put('/admin/banned-email-settings', [\App\Http\Controllers\BannedEmailSettingController::class, 'update'])
            ->name('banned-email-settings.update');

        Route::get('/admin/data-reset', [DataResetController::class, 'index'])->name('data-reset.index');
        Route::delete('/admin/data-reset', [DataResetController::class, 'destroy'])->name('data-reset.destroy');

        // Survey links management
        Route::get('/admin/survey-links', [SurveyLinkController::class, 'index'])->name('survey-links.index');
        Route::post('/admin/survey-links', [SurveyLinkController::class, 'store'])->name('survey-links.store');
        Route::patch('/admin/survey-links/{surveyLink}/visibility', [SurveyLinkController::class, 'updateVisibility'])->name('survey-links.visibility');
        Route::patch('/admin/survey-links/{surveyLink}/toggle', [SurveyLinkController::class, 'toggle'])->name('survey-links.toggle');
        Route::delete('/admin/survey-links/{surveyLink}', [SurveyLinkController::class, 'destroy'])->name('survey-links.destroy');

        // Audit log purge (super admin only)
        Route::delete('/audit-logs/{auditLog}', [AuditLogController::class, 'destroy'])->name('audit-logs.destroy');
        Route::post('/audit-logs/bulk-delete', [AuditLogController::class, 'bulkDestroy'])->name('audit-logs.bulk-delete');

    });

    // Unified downloads — download (all authenticated roles)
    Route::get('/downloads/{download}/download', [DownloadController::class, 'download'])->name('downloads.download');
    Route::get('/downloads/{download}/thumbnail', [DownloadController::class, 'thumbnail'])->name('downloads.thumbnail');
    Route::post('/downloads/popup-seen', [DownloadController::class, 'markPopupSeen'])->name('downloads.popup-seen');

    // Faculty downloads — read-only view & download (all authenticated roles)
    Route::get('/faculties/{faculty}/downloads', [DownloadController::class, 'facultyIndex'])->name('faculty-downloads.index');
    Route::get('/faculties/{faculty}/downloads/{download}/download', [DownloadController::class, 'facultyDownload'])->name('faculty-downloads.download');

    // Faculty survey links — read-only view when enabled by superadmin
    Route::get('/faculty/survey-links', [SurveyLinkController::class, 'facultyIndex'])->name('faculty-survey-links.index');

    // Peer records (faculty + admin)
    Route::get('/peer-records/{peerType}', [PeerRecordController::class, 'index'])->name('peer-records.index');
    Route::get('/peer-records/{peerType}/datatable', [PeerRecordController::class, 'datatable'])->name('peer-records.datatable');
    Route::get('/peer-records/{peerType}/create', [PeerRecordController::class, 'create'])->name('peer-records.create');
    Route::get('/peer-records/{peerType}/create-multiple', [PeerRecordController::class, 'createMultiple'])->name('peer-records.create-multiple');
    Route::post('/peer-records/{peerType}/create-multiple', [PeerRecordController::class, 'storeMultiple'])->name('peer-records.store-multiple');
    Route::post('/peer-records/{peerType}/bulk-delete', [PeerRecordController::class, 'bulkDelete'])->name('peer-records.bulk-delete');
    Route::post('/peer-records/{peerType}/bulk-status', [PeerRecordController::class, 'bulkUpdateStatus'])->name('peer-records.bulk-status');
    Route::get('/peer-records/{peerType}/edit-multiple', [PeerRecordController::class, 'editMultiple'])->name('peer-records.edit-multiple');
    Route::put('/peer-records/{peerType}/update-multiple', [PeerRecordController::class, 'updateMultiple'])->name('peer-records.update-multiple');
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

    // Email blast (admin only)
    Route::middleware(['role:admin,super_admin'])->group(function () {
        Route::get('/emails', [EmailController::class, 'index'])->name('emails.index');
        Route::post('/emails/bulk-retry-failed', [EmailController::class, 'bulkRetryFailed'])->name('emails.bulk-retry-failed');
        Route::post('/emails/bulk-resend', [EmailController::class, 'bulkResend'])->name('emails.bulk-resend');
        Route::delete('/emails/bulk', [EmailController::class, 'bulkDestroy'])->name('emails.bulk-destroy');
        Route::get('/emails/compose', [EmailController::class, 'compose'])->name('emails.compose');
        Route::get('/emails/preview', [EmailController::class, 'preview'])->name('emails.preview');
        Route::post('/emails/preview', [EmailController::class, 'preview'])->name('emails.preview.post');
        Route::post('/emails/translate', [EmailController::class, 'translate'])->middleware('throttle:10,1')->name('emails.translate');
        Route::post('/emails/send', [EmailController::class, 'send'])->name('emails.send');
        Route::post('/emails/editor-images', [EmailController::class, 'uploadEditorImage'])->name('emails.editor-images.store');
        Route::post('/emails/templates', [NewsletterTemplateController::class, 'store'])->name('emails.templates.store');
        Route::delete('/emails/templates/{newsletterTemplate}', [NewsletterTemplateController::class, 'destroy'])->name('emails.templates.destroy');
        Route::get('/emails/{emailCampaign}', [EmailController::class, 'show'])->name('emails.show');
        Route::post('/emails/{emailCampaign}/recipients', [EmailController::class, 'addRecipient'])->name('emails.recipients.store');
        Route::delete('/emails/{emailCampaign}/recipients/{recipient}', [EmailController::class, 'destroyRecipient'])->name('emails.recipients.destroy');
        Route::get('/emails/{emailCampaign}/progress', [EmailController::class, 'progress'])->name('emails.progress');
        Route::post('/emails/{emailCampaign}/retry', [EmailController::class, 'retryFailed'])->name('emails.retry');
        Route::post('/emails/{emailCampaign}/cancel', [EmailController::class, 'cancel'])->name('emails.cancel');
        Route::delete('/emails/{emailCampaign}', [EmailController::class, 'destroy'])->name('emails.destroy');
        Route::get('/emails/{emailCampaign}/attachments/{attachment}', [EmailController::class, 'downloadAttachment'])->name('emails.attachments.download');
    });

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

        Route::get('/employer-positions', function (Request $request) {
            $positions = EmployerPosition::where('is_active', true)
                ->when($request->q, fn($q) => $q->where('name', 'like', '%'.$request->q.'%'))
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(50)
                ->get(['id', 'name', 'category']);
            return response()->json($positions);
        });

        Route::get('/employer-industries', function () {
            $industries = EmployerIndustry::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name']);
            return response()->json($industries);
        });

        Route::get('/academic-job-titles', function () {
            $titles = AcademicJobTitle::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name']);
            return response()->json($titles);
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
// Clean URL aliases — must come before the generic {token} route
Route::get('/qs/{peerType}-peer-form', [PublicSurveyController::class, 'showByType'])
    ->where('peerType', 'academic|employer')
    ->middleware('throttle:120,1')
    ->name('public.survey.by-type');
Route::post('/qs/{peerType}-peer-form', [PublicSurveyController::class, 'storeByType'])
    ->where('peerType', 'academic|employer')
    ->middleware('throttle:30,1')
    ->name('public.survey.by-type.store');
Route::get('/qs/{token}', [PublicSurveyController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{32}')
    ->middleware('throttle:120,1')
    ->name('public.survey.show');
Route::post('/qs/{token}', [PublicSurveyController::class, 'store'])
    ->where('token', '[A-Za-z0-9]{32}')
    ->middleware('throttle:30,1')
    ->name('public.survey.store');
Route::get('/qs-thank-you', fn() => view('public.survey-success'))->name('public.survey.success');
// Legacy URL — redirects to first active academic survey link
Route::get('/qs-academic-survey-consent-form', function () {
    $link = \App\Models\SurveyLink::where('peer_type', 'academic')
        ->where('is_active', true)
        ->orderBy('id')
        ->first();
    if (!$link) abort(404);
    return redirect()->route('public.survey.show', $link->token);
})->name('public.survey.legacy');

// Public API for survey form dropdowns (mirrors /api/* but without auth)
Route::prefix('public-api')->group(function () {
    Route::get('/peer-email-check', function (Request $request) {
        $request->validate([
            'peer_type' => 'required|in:academic,employer',
            'email' => 'required|email',
            'ignore_id' => 'nullable|integer',
            'year' => 'nullable|integer|digits:4',
        ]);

        $conflict = app(\App\Services\PeerDuplicateChecker::class)->findConflictingEmail(
            $request->peer_type,
            $request->email,
            $request->filled('year') ? $request->integer('year') : (int) date('Y'),
            $request->filled('ignore_id') ? $request->integer('ignore_id') : null
        );

        return response()->json(['exists' => $conflict !== null]);
    })->name('public.peer-email-check');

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

// Locale prefix routes — set session locale then redirect to same path without prefix
// e.g. /id/admin/dashboard → sets locale=id → redirects to /admin/dashboard
Route::get('/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    $qs = request()->getQueryString();
    return redirect('/' . ($qs ? '?' . $qs : ''));
})->where('locale', 'id|en');

Route::get('/{locale}/{any}', function (string $locale, string $any) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    $qs = request()->getQueryString();
    return redirect('/' . $any . ($qs ? '?' . $qs : ''));
})->where(['locale' => 'id|en', 'any' => '.*']);

// Route::get('migrateseed', function () {
//         Illuminate\Support\Facades\Artisan::call(
//         'migrate',
//         array(
//             '--path' => 'database/migrations/2026_11_06_000004_create_newsletter_sender_accounts.php'
//         )
//     );
// });

// Route::get('clearcache', function () {
//     Illuminate\Support\Facades\Artisan::call('cache:clear');
//     Illuminate\Support\Facades\Artisan::call('route:clear');
//     Illuminate\Support\Facades\Artisan::call('view:clear');
//     Illuminate\Support\Facades\Artisan::call('config:clear');
//     Illuminate\Support\Facades\Artisan::call('config:cache');
// });

require __DIR__.'/auth.php';
