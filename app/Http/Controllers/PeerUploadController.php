<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\ImportColumnSetting;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\UploadBatch;
use App\Services\AuditLogService;
use App\Services\ExcelTemplateService;
use App\Services\ImportSettingService;
use App\Services\PeerImportPreviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PeerUploadController extends Controller
{
    public function create(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $this->ensureFeatureEnabled("internal_{$peerType}_excel");
        $requiredColumns = ImportColumnSetting::ordered(
                ImportColumnSetting::contextFor($peerType, 'excel')
            )
            ->where('is_required', true)
            ->pluck('label')
            ->implode(', ');

        return view('peer-records.upload', compact('peerType', 'requiredColumns'));
    }

    public function preview(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $this->ensureFeatureEnabled("internal_{$peerType}_excel");
        $user = Auth::user();

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'year' => 'required|integer|digits:4',
        ]);

        $file = $request->file('file');
        $stored = $file->store('uploads/peer', 'local');

        $service = new PeerImportPreviewService();
        $preview = $service->preview($stored, $peerType, $user, $request->year);

        $batch = UploadBatch::create([
            'faculty_id' => $user->isFaculty() ? $user->faculty_id : 0,
            'uploaded_by' => $user->id,
            'peer_type' => $peerType,
            'year' => $request->year,
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename' => $stored,
            'total_rows' => $preview['total'],
            'valid_rows' => $preview['valid'],
            'invalid_rows' => $preview['invalid'],
            'status' => 'preview',
            'uploaded_at' => now(),
        ]);

        AuditLogService::log('upload_excel', 'UploadBatch', $batch->id, [
            'filename' => $file->getClientOriginalName(),
            'peer_type' => $peerType,
        ]);

        return view('peer-records.upload-preview', [
            'peerType'             => $peerType,
            'batch'                => $batch,
            'rows'                 => $preview['rows'],
            'year'                 => $request->year,
            'facultyNames'         => Faculty::pluck('name', 'id')->all(),
            'broadSubjectNames'    => BroadSubject::pluck('name', 'id')->all(),
            'specificSubjectNames' => SpecificSubject::pluck('name', 'id')->all(),
        ]);
    }

    public function import(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $this->ensureFeatureEnabled("internal_{$peerType}_excel");
        $user = Auth::user();

        $request->validate([
            'batch_id' => 'required|exists:upload_batches,id',
        ]);

        $batch = UploadBatch::findOrFail($request->batch_id);

        if ($batch->status !== 'preview') {
            return back()->with('error', __('peer.batch_processed'));
        }

        $service = new PeerImportPreviewService();
        $preview = $service->preview($batch->stored_filename, $peerType, $user, $batch->year);

        $imported = 0;
        foreach ($preview['rows'] as $row) {
            if (!$row['valid']) continue;

            $facultyId = $user->isFaculty() ? $user->faculty_id : ($row['data']['faculty_id'] ?? null);

            PeerRecord::create(array_merge($row['data'], [
                'faculty_id' => $facultyId,
                'upload_batch_id' => $batch->id,
                'created_by' => $user->id,
                'updated_by' => $user->id,
                'status' => 'draft',
            ]));
            $imported++;
        }

        $batch->update(['status' => 'imported', 'valid_rows' => $imported]);
        AuditLogService::log('import_excel', 'UploadBatch', $batch->id, ['imported' => $imported]);

        return redirect()->route('peer-records.index', $peerType)
            ->with('success', __('peer.imported', ['count' => $imported]));
    }

    public function downloadTemplate(string $peerType)
    {
        $this->validatePeerType($peerType);

        $service = new ExcelTemplateService();
        $spreadsheet = $service->generate($peerType);

        $filename = "SIPEER_Template_" . ucfirst($peerType) . ".xlsx";

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0, no-cache, no-store',
            'Pragma'              => 'no-cache',
        ]);
    }

    private function validatePeerType(string $type): void
    {
        if (!in_array($type, ['academic', 'employer'])) {
            abort(404);
        }
    }

    private function ensureFeatureEnabled(string $key): void
    {
        if (!ImportSettingService::isEnabled($key)) {
            abort(403, __('peer.feature_disabled'));
        }
    }
}
