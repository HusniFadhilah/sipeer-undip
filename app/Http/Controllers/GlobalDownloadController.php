<?php

namespace App\Http\Controllers;

use App\Models\FacultyDownload;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GlobalDownloadController extends Controller
{
    public function index()
    {
        $downloads = FacultyDownload::whereNull('faculty_id')
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.global-downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.global-downloads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'files'               => 'required|array|min:1|max:20',
            'files.*.file'        => 'required|file|max:51200',
            'files.*.title'       => 'required|string|max:255',
            'files.*.description' => 'nullable|string|max:1000',
            'files.*.sort_order'  => 'nullable|integer|min:0|max:9999',
        ]);

        $created = 0;
        foreach ($request->input('files') as $i => $meta) {
            if (!$request->hasFile("files.{$i}.file")) continue;

            $file   = $request->file("files.{$i}.file");
            $ext    = $file->getClientOriginalExtension();
            $stored = 'global/' . Str::uuid() . '.' . $ext;

            Storage::disk('local')->putFileAs('faculty-downloads', $file, $stored);

            FacultyDownload::create([
                'faculty_id'        => null,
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

        AuditLogService::log('create_global_download', 'FacultyDownload', null, ['count' => $created]);

        return redirect()->route('global-downloads.index')
            ->with('success', __('admin.download_created'));
    }

    public function edit(FacultyDownload $download)
    {
        abort_if($download->faculty_id !== null, 404);

        return view('admin.global-downloads.edit', compact('download'));
    }

    public function update(Request $request, FacultyDownload $download)
    {
        abort_if($download->faculty_id !== null, 404);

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
            $stored = 'global/' . Str::uuid() . '.' . $ext;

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

        AuditLogService::log('update_global_download', 'FacultyDownload', $download->id);

        return redirect()->route('global-downloads.index')
            ->with('success', __('admin.download_updated'));
    }

    public function toggle(FacultyDownload $download)
    {
        abort_if($download->faculty_id !== null, 404);
        $download->update(['is_active' => !$download->is_active]);
        AuditLogService::log('toggle_global_download', 'FacultyDownload', $download->id);

        return back();
    }

    public function download(FacultyDownload $download)
    {
        abort_if($download->faculty_id !== null, 404);

        $user = Auth::user();
        if ($user->isFaculty() && !$download->is_active) {
            abort(404, __('admin.file_not_found'));
        }

        $path = 'faculty-downloads/' . $download->stored_filename;

        if (!Storage::disk('local')->exists($path)) {
            abort(404, __('admin.file_not_found'));
        }

        AuditLogService::log('download_global_file', 'FacultyDownload', $download->id, [
            'title' => $download->title,
        ]);

        return Storage::disk('local')->download($path, $download->original_filename);
    }

    public function destroy(FacultyDownload $download)
    {
        abort_if($download->faculty_id !== null, 404);

        Storage::disk('local')->delete('faculty-downloads/' . $download->stored_filename);
        AuditLogService::log('delete_global_download', 'FacultyDownload', $download->id, ['title' => $download->title]);
        $download->delete();

        return redirect()->route('global-downloads.index')
            ->with('success', __('admin.download_deleted'));
    }
}
