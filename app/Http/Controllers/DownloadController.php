<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\FacultyDownload;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DownloadController extends Controller
{
    public function index(Request $request)
    {
        $query = FacultyDownload::query()->with('faculties');

        if ($request->scope === 'global') {
            $query->where('is_global', true);
        } elseif ($request->scope === 'faculty') {
            $query->where('is_global', false);
            if ($request->filled('faculty_id')) {
                $query->whereHas('faculties', fn($f) => $f->where('faculty_id', $request->faculty_id));
            }
        }

        $downloads = $query->orderByDesc('created_at')->get();
        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();

        return view('admin.downloads.index', compact('downloads', 'faculties'));
    }

    public function create()
    {
        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();

        return view('admin.downloads.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $this->ensureUploadsAreValid($request);

        $data = $request->validate([
            'scope'               => 'required|in:global,faculty',
            'faculty_ids'         => 'required_if:scope,faculty|array|min:1',
            'faculty_ids.*'       => 'exists:faculties,id',
            'files'               => 'required|array|min:1|max:20',
            'files.*.file'        => 'required|file|max:51200',
            'files.*.title'       => 'required|string|max:255',
            'files.*.description' => 'nullable|string|max:1000',
            'files.*.sort_order'  => 'nullable|integer|min:0|max:9999',
            'files.*.thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'files.*.show_as_popup' => 'nullable|boolean',
        ], $this->uploadValidationMessages($request));

        $isGlobal = $data['scope'] === 'global';
        $facultyIds = $isGlobal ? [] : $data['faculty_ids'];

        $created = 0;
        foreach ($request->input('files') as $i => $meta) {
            if (!$request->hasFile("files.{$i}.file")) continue;

            $file = $request->file("files.{$i}.file");
            $stored = $this->storeFile($file, $isGlobal);
            $thumbnail = $request->hasFile("files.{$i}.thumbnail")
                ? $this->storeThumbnail($request->file("files.{$i}.thumbnail"))
                : null;

            $download = FacultyDownload::create([
                'faculty_id'        => null,
                'is_global'         => $isGlobal,
                'title'             => $meta['title'],
                'description'       => $meta['description'] ?? null,
                'original_filename' => $file->getClientOriginalName(),
                'stored_filename'   => $stored,
                'thumbnail_filename'=> $thumbnail,
                'file_size'         => $file->getSize(),
                'mime_type'         => $file->getMimeType(),
                'sort_order'        => (int) ($meta['sort_order'] ?? 0),
                'is_active'         => true,
                'show_as_popup'     => (bool) ($meta['show_as_popup'] ?? false),
                'uploaded_by'       => Auth::id(),
            ]);

            if (!$isGlobal) {
                $download->faculties()->sync($facultyIds);
            }

            $created++;
        }

        AuditLogService::log('create_download', 'FacultyDownload', null, [
            'count' => $created,
            'scope' => $data['scope'],
            'faculty_ids' => $facultyIds,
        ]);

        return redirect()->route('downloads.index')
            ->with('success', __('admin.download_created'));
    }

    public function edit(FacultyDownload $download)
    {
        $download->load('faculties');
        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();

        return view('admin.downloads.edit', compact('download', 'faculties'));
    }

    public function update(Request $request, FacultyDownload $download)
    {
        $this->ensureUploadsAreValid($request);

        $data = $request->validate([
            'scope'         => 'required|in:global,faculty',
            'faculty_ids'   => 'required_if:scope,faculty|array|min:1',
            'faculty_ids.*' => 'exists:faculties,id',
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string|max:1000',
            'file'          => 'nullable|file|max:51200',
            'thumbnail'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_thumbnail' => 'nullable|boolean',
            'sort_order'    => 'nullable|integer|min:0|max:9999',
            'is_active'     => 'nullable|boolean',
            'show_as_popup' => 'nullable|boolean',
        ], $this->uploadValidationMessages($request));

        $isGlobal = $data['scope'] === 'global';

        if ($request->hasFile('file')) {
            Storage::disk('local')->delete('faculty-downloads/' . $download->stored_filename);

            $file = $request->file('file');
            $stored = $this->storeFile($file, $isGlobal);

            $download->original_filename = $file->getClientOriginalName();
            $download->stored_filename   = $stored;
            $download->file_size         = $file->getSize();
            $download->mime_type         = $file->getMimeType();
        }

        if ($request->boolean('remove_thumbnail') && $download->thumbnail_filename) {
            Storage::disk('local')->delete('faculty-download-thumbnails/' . $download->thumbnail_filename);
            $download->thumbnail_filename = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($download->thumbnail_filename) {
                Storage::disk('local')->delete('faculty-download-thumbnails/' . $download->thumbnail_filename);
            }
            $download->thumbnail_filename = $this->storeThumbnail($request->file('thumbnail'));
        }

        $download->is_global   = $isGlobal;
        $download->faculty_id  = null;
        $download->title       = $data['title'];
        $download->description = $data['description'] ?? null;
        $download->sort_order  = $data['sort_order'] ?? 0;
        $download->is_active   = isset($data['is_active']) ? (bool) $data['is_active'] : $download->is_active;
        $download->show_as_popup = $request->boolean('show_as_popup');
        $download->save();

        $download->faculties()->sync($isGlobal ? [] : $data['faculty_ids']);

        AuditLogService::log('update_download', 'FacultyDownload', $download->id);

        return redirect()->route('downloads.index')
            ->with('success', __('admin.download_updated'));
    }

    public function toggle(FacultyDownload $download)
    {
        $download->update(['is_active' => !$download->is_active]);
        AuditLogService::log('toggle_download', 'FacultyDownload', $download->id, [
            'is_active' => $download->is_active,
        ]);

        return back()->with('success', $download->is_active ? __('app.btn_activate') : __('app.btn_deactivate'));
    }

    public function destroy(FacultyDownload $download)
    {
        Storage::disk('local')->delete('faculty-downloads/' . $download->stored_filename);
        if ($download->thumbnail_filename) {
            Storage::disk('local')->delete('faculty-download-thumbnails/' . $download->thumbnail_filename);
        }
        AuditLogService::log('delete_download', 'FacultyDownload', $download->id, ['title' => $download->title]);
        $download->delete();

        return redirect()->route('downloads.index')
            ->with('success', __('admin.download_deleted'));
    }

    public function download(FacultyDownload $download)
    {
        $this->authorizeDownloadAccess($download);

        $path = 'faculty-downloads/' . $download->stored_filename;

        if (!Storage::disk('local')->exists($path)) {
            abort(404, __('admin.file_not_found'));
        }

        AuditLogService::log('download_file', 'FacultyDownload', $download->id, ['title' => $download->title]);

        return Storage::disk('local')->download($path, $download->original_filename);
    }

    public function thumbnail(FacultyDownload $download)
    {
        $this->authorizeDownloadAccess($download);

        if (!$download->thumbnail_filename) {
            abort(404, __('admin.file_not_found'));
        }

        $path = 'faculty-download-thumbnails/' . $download->thumbnail_filename;

        if (!Storage::disk('local')->exists($path)) {
            abort(404, __('admin.file_not_found'));
        }

        return response()->file(Storage::disk('local')->path($path));
    }

    public function markPopupSeen(Request $request)
    {
        $data = $request->validate([
            'download_ids' => 'required|array',
            'download_ids.*' => 'integer|exists:faculty_downloads,id',
        ]);

        $user = Auth::user();
        $downloads = $this->popupDownloadsForUser($user)
            ->whereIn('id', $data['download_ids'])
            ->pluck('id');

        foreach ($downloads as $downloadId) {
            DB::table('download_popup_views')->updateOrInsert(
                ['download_id' => $downloadId, 'user_id' => $user->id],
                ['updated_at' => now(), 'created_at' => now()]
            );
        }

        return response()->json(['ok' => true]);
    }

    public function facultyIndex(Faculty $faculty)
    {
        $user = Auth::user();

        if ($user->isFaculty() && $user->faculty_id !== $faculty->id) {
            abort(403);
        }

        $facultyQuery = FacultyDownload::where('is_global', false)
            ->whereHas('faculties', fn($f) => $f->where('faculty_id', $faculty->id));
        $globalQuery = FacultyDownload::globalOnly();

        if ($user->isFaculty()) {
            $facultyQuery->active();
            $globalQuery->active();
        }

        $downloads = $facultyQuery->orderBy('sort_order')->orderByDesc('created_at')->get();
        $globalDownloads = $globalQuery->orderBy('sort_order')->orderByDesc('created_at')->get();

        return view('admin.faculties.downloads.index', compact('faculty', 'downloads', 'globalDownloads'));
    }

    public function facultyDownload(Faculty $faculty, FacultyDownload $download)
    {
        $user = Auth::user();

        if ($user->isFaculty() && $user->faculty_id !== $faculty->id) {
            abort(403);
        }

        $this->authorizeDownloadAccess($download);

        $path = 'faculty-downloads/' . $download->stored_filename;

        if (!Storage::disk('local')->exists($path)) {
            abort(404, __('admin.file_not_found'));
        }

        AuditLogService::log('download_faculty_file', 'FacultyDownload', $download->id, [
            'faculty' => $faculty->code,
            'title'   => $download->title,
        ]);

        return Storage::disk('local')->download($path, $download->original_filename);
    }

    private function authorizeDownloadAccess(FacultyDownload $download): void
    {
        $user = Auth::user();

        if ($download->is_global) {
            if ($user->isFaculty() && !$download->is_active) {
                abort(404, __('admin.file_not_found'));
            }
            return;
        }

        if ($user->isFaculty()) {
            if (!$download->faculties->contains('id', $user->faculty_id)) {
                abort(403);
            }
            if (!$download->is_active) {
                abort(404, __('admin.file_not_found'));
            }
        }
    }

    public static function unseenPopupDownloadsForUser($user)
    {
        if (!$user) {
            return collect();
        }

        return (new self())->popupDownloadsForUser($user)
            ->whereDoesntHave('popupViews', fn($query) => $query->where('user_id', $user->id))
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();
    }

    private function popupDownloadsForUser($user)
    {
        return FacultyDownload::query()
            ->active()
            ->where('show_as_popup', true)
            ->where(function ($query) use ($user) {
                if ($user->isFaculty()) {
                    $query->where('is_global', true)
                        ->orWhereHas('faculties', fn($faculty) => $faculty->where('faculty_id', $user->faculty_id));
                    return;
                }

                $query->where(function ($inner) {
                    $inner->where('is_global', true)
                        ->orWhere('is_global', false);
                });
            });
    }

    private function ensureUploadsAreValid(Request $request): void
    {
        $errors = [];

        foreach (Arr::dot($request->allFiles()) as $field => $file) {
            if (!$file instanceof UploadedFile || $file->isValid()) {
                continue;
            }

            $filename = $file->getClientOriginalName() ?: __('admin.upload_unknown_filename');
            $errors[$field] = __('admin.upload_failed', [
                'file' => $filename,
                'reason' => $this->uploadFailureReason($file, str_ends_with($field, 'thumbnail')),
            ]);
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function uploadFailureReason(UploadedFile $file, bool $isThumbnail): string
    {
        return match ($file->getError()) {
            UPLOAD_ERR_INI_SIZE => __('admin.upload_reason_server_limit', [
                'limit' => $this->formatIniSize((string) ini_get('upload_max_filesize')),
            ]),
            UPLOAD_ERR_FORM_SIZE => __('admin.upload_reason_form_limit', [
                'limit' => $isThumbnail ? '2 MB' : '50 MB',
            ]),
            UPLOAD_ERR_PARTIAL => __('admin.upload_reason_partial'),
            UPLOAD_ERR_NO_FILE => __('admin.upload_reason_no_file'),
            UPLOAD_ERR_NO_TMP_DIR => __('admin.upload_reason_no_tmp_dir'),
            UPLOAD_ERR_CANT_WRITE => __('admin.upload_reason_cant_write'),
            UPLOAD_ERR_EXTENSION => __('admin.upload_reason_extension'),
            default => __('admin.upload_reason_unknown'),
        };
    }

    private function uploadValidationMessages(Request $request): array
    {
        $messages = [
            'files.*.file.required' => __('admin.upload_file_required'),
            'files.*.file.uploaded' => __('admin.upload_failed_unknown'),
            'files.*.file.max' => __('admin.upload_file_too_large_generic', ['limit' => '50 MB']),
            'files.*.thumbnail.uploaded' => __('admin.upload_failed_unknown'),
            'files.*.thumbnail.max' => __('admin.upload_thumbnail_too_large_generic', ['limit' => '2 MB']),
            'files.*.thumbnail.image' => __('admin.upload_thumbnail_invalid_generic'),
            'files.*.thumbnail.mimes' => __('admin.upload_thumbnail_type_generic'),
            'file.uploaded' => __('admin.upload_failed_unknown'),
            'file.max' => __('admin.upload_file_too_large_generic', ['limit' => '50 MB']),
            'thumbnail.uploaded' => __('admin.upload_failed_unknown'),
            'thumbnail.max' => __('admin.upload_thumbnail_too_large_generic', ['limit' => '2 MB']),
            'thumbnail.image' => __('admin.upload_thumbnail_invalid_generic'),
            'thumbnail.mimes' => __('admin.upload_thumbnail_type_generic'),
        ];

        foreach (Arr::dot($request->allFiles()) as $field => $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $filename = $file->getClientOriginalName() ?: __('admin.upload_unknown_filename');
            $isThumbnail = str_ends_with($field, 'thumbnail');
            $limit = $isThumbnail ? '2 MB' : '50 MB';

            $messages["{$field}.uploaded"] = __('admin.upload_failed', [
                'file' => $filename,
                'reason' => __('admin.upload_reason_unknown'),
            ]);
            $messages["{$field}.max"] = __('admin.upload_file_too_large', [
                'file' => $filename,
                'limit' => $limit,
            ]);

            if ($isThumbnail) {
                $messages["{$field}.image"] = __('admin.upload_thumbnail_invalid', ['file' => $filename]);
                $messages["{$field}.mimes"] = __('admin.upload_thumbnail_type', ['file' => $filename]);
            }
        }

        return $messages;
    }

    private function formatIniSize(string $size): string
    {
        $size = strtoupper(trim($size));

        return preg_replace('/([KMGT])$/', ' $1B', $size) ?: $size;
    }

    private function storeFile($file, bool $isGlobal): string
    {
        $ext = $file->getClientOriginalExtension();
        $prefix = $isGlobal ? 'global' : 'scoped';
        $stored = $prefix . '/' . Str::uuid() . '.' . $ext;

        Storage::disk('local')->putFileAs('faculty-downloads', $file, $stored);

        return $stored;
    }

    private function storeThumbnail($file): string
    {
        $ext = $file->getClientOriginalExtension();
        $stored = Str::uuid() . '.' . $ext;

        Storage::disk('local')->putFileAs('faculty-download-thumbnails', $file, $stored);

        return $stored;
    }
}
