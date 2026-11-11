<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\FacultyDownload;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FacultyDownloadController extends Controller
{
    public function index(Faculty $faculty)
    {
        $user = Auth::user();

        // Faculty role: can only view their own faculty, active only
        if ($user->isFaculty()) {
            if ($user->faculty_id !== $faculty->id) {
                abort(403);
            }
            $downloads = $faculty->downloads()->active()->orderBy('sort_order')->orderBy('created_at', 'desc')->get();
            $globalDownloads = FacultyDownload::whereNull('faculty_id')->active()->orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        } else {
            $downloads = $faculty->downloads()->orderBy('sort_order')->orderBy('created_at', 'desc')->get();
            $globalDownloads = FacultyDownload::whereNull('faculty_id')->orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        }

        return view('admin.faculties.downloads.index', compact('faculty', 'downloads', 'globalDownloads'));
    }

    public function create(Faculty $faculty)
    {
        return view('admin.faculties.downloads.create', compact('faculty'));
    }

    public function store(Request $request, Faculty $faculty)
    {
        $request->validate([
            'files'              => 'required|array|min:1|max:20',
            'files.*.file'       => 'required|file|max:51200',
            'files.*.title'      => 'required|string|max:255',
            'files.*.description'=> 'nullable|string|max:1000',
            'files.*.sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        $created = 0;
        foreach ($request->input('files') as $i => $meta) {
            if (!$request->hasFile("files.{$i}.file")) continue;

            $file   = $request->file("files.{$i}.file");
            $ext    = $file->getClientOriginalExtension();
            $stored = $faculty->id . '/' . Str::uuid() . '.' . $ext;

            Storage::disk('local')->putFileAs('faculty-downloads', $file, $stored);

            FacultyDownload::create([
                'faculty_id'        => $faculty->id,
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

            $created++;
        }

        AuditLogService::log('create_faculty_download', 'Faculty', $faculty->id, ['count' => $created]);

        return redirect()->route('faculty-downloads.index', $faculty)
            ->with('success', __('admin.download_created'));
    }

    public function edit(Faculty $faculty, FacultyDownload $download)
    {
        return view('admin.faculties.downloads.edit', compact('faculty', 'download'));
    }

    public function update(Request $request, Faculty $faculty, FacultyDownload $download)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file'        => 'nullable|file|max:51200',
            'sort_order'  => 'nullable|integer|min:0|max:9999',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('local')->delete('faculty-downloads/' . $download->stored_filename);

            $file   = $request->file('file');
            $ext    = $file->getClientOriginalExtension();
            $stored = $faculty->id . '/' . Str::uuid() . '.' . $ext;

            Storage::disk('local')->putFileAs('faculty-downloads', $file, $stored);

            $download->original_filename = $file->getClientOriginalName();
            $download->stored_filename   = $stored;
            $download->file_size         = $file->getSize();
            $download->mime_type         = $file->getMimeType();
        }

        $download->title       = $data['title'];
        $download->description = $data['description'] ?? null;
        $download->sort_order  = $data['sort_order'] ?? 0;
        $download->is_active   = isset($data['is_active']) ? (bool) $data['is_active'] : $download->is_active;
        $download->save();

        AuditLogService::log('update_faculty_download', 'Faculty', $faculty->id, ['title' => $data['title']]);

        return redirect()->route('faculty-downloads.index', $faculty)
            ->with('success', __('admin.download_updated'));
    }

    public function toggle(Faculty $faculty, FacultyDownload $download)
    {
        $download->update(['is_active' => !$download->is_active]);
        AuditLogService::log('toggle_faculty_download', 'FacultyDownload', $download->id, [
            'is_active' => $download->is_active,
        ]);

        return back()->with('success', $download->is_active ? 'File diaktifkan.' : 'File dinonaktifkan.');
    }

    public function download(Faculty $faculty, FacultyDownload $download)
    {
        $user = Auth::user();

        if ($user->isFaculty() && !$download->is_active) {
            abort(404, __('admin.file_not_found'));
        }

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

    public function destroy(Faculty $faculty, FacultyDownload $download)
    {
        Storage::disk('local')->delete('faculty-downloads/' . $download->stored_filename);
        AuditLogService::log('delete_faculty_download', 'Faculty', $faculty->id, ['title' => $download->title]);
        $download->delete();

        return redirect()->route('faculty-downloads.index', $faculty)
            ->with('success', __('admin.download_deleted'));
    }
}
