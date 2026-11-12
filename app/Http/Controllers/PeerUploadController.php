<?php

namespace App\Http\Controllers;

use App\Exceptions\UnreadableImportFileException;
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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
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
        ]);

        $file = $request->file('file');
        $stored = $file->store('uploads/peer', 'local');
        $fallbackYear = now()->year;

        try {
            $service = new PeerImportPreviewService();
            $preview = $service->preview($stored, $peerType, $user, $fallbackYear);
        } catch (UnreadableImportFileException $exception) {
            Storage::disk('local')->delete($stored);
            $this->rejectUnreadableImportFile($exception, $file->getClientOriginalName());
        }

        $batch = UploadBatch::create([
            'faculty_id' => $user->isFaculty() ? $user->faculty_id : 0,
            'uploaded_by' => $user->id,
            'peer_type' => $peerType,
            'year' => $fallbackYear,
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
            'year'                 => $fallbackYear,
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
            'use_selected_rows' => 'sometimes|accepted',
            'selected_rows' => 'sometimes|array',
            'selected_rows.*' => 'required|integer|min:1|distinct',
        ]);

        $usesSelectedRows = $request->boolean('use_selected_rows');
        $selectedRows = $usesSelectedRows
            ? array_map('intval', $request->input('selected_rows', []))
            : null;

        if ($usesSelectedRows && empty($selectedRows)) {
            return back()->with('error', __('peer.no_import_rows_selected'));
        }

        $batch = UploadBatch::findOrFail($request->batch_id);

        if ($batch->status !== 'preview') {
            return back()->with('error', __('peer.batch_processed'));
        }

        try {
            $service = new PeerImportPreviewService();
            $preview = $service->preview($batch->stored_filename, $peerType, $user, $batch->year);
        } catch (UnreadableImportFileException $exception) {
            $this->rejectUnreadableImportFile($exception, $batch->original_filename);
        }

        $validRowsByNumber = collect($preview['rows'])
            ->filter(fn (array $row) => $row['valid'])
            ->keyBy(fn (array $row) => (int) $row['row']);

        if ($selectedRows !== null) {
            foreach ($selectedRows as $rowNumber) {
                if (!$validRowsByNumber->has($rowNumber)) {
                    throw ValidationException::withMessages([
                        'selected_rows' => __('peer.invalid_selected_rows'),
                    ]);
                }
            }
        }

        $imported = 0;
        foreach ($preview['rows'] as $row) {
            if (!$row['valid']) continue;
            if ($selectedRows !== null && !in_array((int) $row['row'], $selectedRows, true)) continue;

            $facultyId = $user->isFaculty() ? $user->faculty_id : ($row['data']['faculty_id'] ?? null);

            PeerRecord::create(array_merge($row['data'], [
                'faculty_id' => $facultyId,
                'upload_batch_id' => $batch->id,
                'data_source' => 'excel_import',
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

    private function rejectUnreadableImportFile(UnreadableImportFileException $exception, ?string $filename = null): never
    {
        Log::warning('Peer import file could not be parsed.', [
            'filename' => $filename,
            'exception' => $exception::class,
            'message' => $exception->getMessage(),
        ]);

        throw ValidationException::withMessages([
            'file' => __('peer.upload_invalid_file'),
        ]);
    }
}
