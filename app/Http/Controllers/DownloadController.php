<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\FacultyDownload;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $data = $request->validate([
            'scope'               => 'required|in:global,faculty',
            'faculty_ids'         => 'required_if:scope,faculty|array|min:1',
            'faculty_ids.*'       => 'exists:faculties,id',
            'files'               => 'required|array|min:1|max:20',
            'files.*.file'        => 'required|file|max:51200',
            'files.*.title'       => 'required|string|max:255',
            'files.*.description' => 'nullable|string|max:1000',
            'files.*.sort_order'  => 'nullable|integer|min:0|max:9999',
        ]);

        $isGlobal = $data['scope'] === 'global';
        $facultyIds = $isGlobal ? [] : $data['faculty_ids'];

        $created = 0;
        foreach ($request->input('files') as $i => $meta) {
            if (!$request->hasFile("files.{$i}.file")) continue;

            $file = $request->file("files.{$i}.file");
            $stored = $this->storeFile($file, $isGlobal);

            $download = FacultyDownload::create([
                'faculty_id'        => null,
                'is_global'         => $isGlobal,
                'title'             => $meta['title'],
                'description'       => $meta['description'] ?? null,
                'original_filename' => $file->getClientOriginalName(),
                'stored_filename'   => $stored,
                'file_size'         => $file->getSize(),
                'mime_type'         => $file->getMimeType(),
                'sort_order'        => (int) ($meta['sort_order'] ?? 0),
                'is_active'         => true,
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
        $data = $request->validate([
            'scope'         => 'required|in:global,faculty',
            'faculty_ids'   => 'required_if:scope,faculty|array|min:1',
            'faculty_ids.*' => 'exists:faculties,id',
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string|max:1000',
            'file'          => 'nullable|file|max:51200',
            'sort_order'    => 'nullable|integer|min:0|max:9999',
            'is_active'     => 'nullable|boolean',
        ]);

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

        $download->is_global   = $isGlobal;
        $download->faculty_id  = null;
        $download->title       = $data['title'];
        $download->description = $data['description'] ?? null;
        $download->sort_order  = $data['sort_order'] ?? 0;
        $download->is_active   = isset($data['is_active']) ? (bool) $data['is_active'] : $download->is_active;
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

    private function storeFile($file, bool $isGlobal): string
    {
        $ext = $file->getClientOriginalExtension();
        $prefix = $isGlobal ? 'global' : 'scoped';
        $stored = $prefix . '/' . Str::uuid() . '.' . $ext;

        Storage::disk('local')->putFileAs('faculty-downloads', $file, $stored);

        return $stored;
    }
}
