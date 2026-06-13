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
        $downloads = $faculty->downloads()->orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        return view('admin.faculties.downloads.index', compact('faculty', 'downloads'));
    }

    public function create(Faculty $faculty)
    {
        return view('admin.faculties.downloads.create', compact('faculty'));
    }

    public function store(Request $request, Faculty $faculty)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file'        => 'required|file|max:51200',
            'sort_order'  => 'nullable|integer|min:0|max:9999',
        ]);

        $file = $request->file('file');
        $ext  = $file->getClientOriginalExtension();
        $stored = $faculty->id . '/' . Str::uuid() . '.' . $ext;

        Storage::disk('local')->putFileAs('faculty-downloads', $file, $stored);

        FacultyDownload::create([
            'faculty_id'        => $faculty->id,
            'title'             => $data['title'],
            'description'       => $data['description'] ?? null,
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename'   => $stored,
            'file_size'         => $file->getSize(),
            'mime_type'         => $file->getMimeType(),
            'sort_order'        => $data['sort_order'] ?? 0,
            'uploaded_by'       => Auth::id(),
        ]);

        AuditLogService::log('create_faculty_download', 'Faculty', $faculty->id, ['title' => $data['title']]);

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
        $download->save();

        AuditLogService::log('update_faculty_download', 'Faculty', $faculty->id, ['title' => $data['title']]);

        return redirect()->route('faculty-downloads.index', $faculty)
            ->with('success', __('admin.download_updated'));
    }

    public function download(Faculty $faculty, FacultyDownload $download)
    {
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
