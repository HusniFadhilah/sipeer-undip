<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Services\AuditLogService;
use App\Services\ExcelTemplateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $year = $request->get('year', date('Y'));

        $query = PeerRecord::with(['faculty', 'broadSubject', 'specificSubject'])
            ->when(!$user->isAdmin(), fn($q) => $q->where('faculty_id', $user->faculty_id))
            ->when($year, fn($q) => $q->where('year', $year))
            ->when($request->faculty_id, fn($q) => $q->where('faculty_id', $request->faculty_id))
            ->when($request->peer_type, fn($q) => $q->where('peer_type', $request->peer_type))
            ->when($request->broad_subject_id, fn($q) => $q->where('broad_subject_id', $request->broad_subject_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status));

        $total = (clone $query)->count();
        $academic = (clone $query)->where('peer_type', 'academic')->count();
        $employer = (clone $query)->where('peer_type', 'employer')->count();

        $byFaculty = (clone $query)->selectRaw('faculty_id, COUNT(*) as total, peer_type')
            ->groupBy('faculty_id', 'peer_type')
            ->with('faculty')
            ->get()
            ->groupBy('faculty_id');

        $byBroadSubject = (clone $query)->selectRaw('broad_subject_id, COUNT(*) as total')
            ->groupBy('broad_subject_id')->with('broadSubject')->get();

        $byStatus = (clone $query)->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->get();

        $byYear = PeerRecord::selectRaw('year, COUNT(*) as total')
            ->when(!$user->isAdmin(), fn($q) => $q->where('faculty_id', $user->faculty_id))
            ->groupBy('year')->orderBy('year')->get();

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $broadSubjects = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
        $years = PeerRecord::distinct()->pluck('year')->sortDesc();

        $facultiesWithoutData = $user->isAdmin()
            ? $faculties->filter(fn($f) => !PeerRecord::where('faculty_id', $f->id)->where('year', $year)->exists())
            : collect();

        return view('reports.index', compact(
            'total', 'academic', 'employer', 'byFaculty', 'byBroadSubject', 'byStatus',
            'byYear', 'faculties', 'broadSubjects', 'years', 'year', 'facultiesWithoutData'
        ));
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $filters = $request->only(['year', 'faculty_id', 'peer_type', 'broad_subject_id', 'specific_subject_id', 'status']);

        if ($user->isFaculty()) {
            $filters['faculty_id'] = $user->faculty_id;
        }

        $peerType = $filters['peer_type'] ?? 'All';
        $faculty = isset($filters['faculty_id'])
            ? Faculty::find($filters['faculty_id'])?->code ?? 'All'
            : 'All';
        $year = $filters['year'] ?? 'All';
        $date = now()->format('Y-m-d');
        $filename = "SIPEER_{$peerType}_{$faculty}_{$year}_{$date}.xlsx";

        AuditLogService::log('export_data', 'PeerRecord', null, $filters);

        $records = PeerRecord::with(['faculty', 'sourceFaculty', 'broadSubject', 'specificSubject'])
            ->when($filters['year'] ?? null, fn($q) => $q->where('year', $filters['year']))
            ->when($filters['faculty_id'] ?? null, fn($q) => $q->where('faculty_id', $filters['faculty_id']))
            ->when($filters['peer_type'] ?? null, fn($q) => $q->where('peer_type', $filters['peer_type']))
            ->when($filters['broad_subject_id'] ?? null, fn($q) => $q->where('broad_subject_id', $filters['broad_subject_id']))
            ->when($filters['specific_subject_id'] ?? null, fn($q) => $q->where('specific_subject_id', $filters['specific_subject_id']))
            ->when($filters['status'] ?? null, fn($q) => $q->where('status', $filters['status']))
            ->when(!$user->isAdmin(), fn($q) => $q->where('faculty_id', $user->faculty_id))
            ->orderBy('year')
            ->orderBy('peer_type')
            ->orderBy('institution')
            ->get();

        $templatePeerType = in_array($peerType, ['academic', 'employer'], true) ? $peerType : 'academic';
        $spreadsheet = app(ExcelTemplateService::class)->generate($templatePeerType, $records);

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0, no-cache, no-store',
            'Pragma' => 'no-cache',
        ]);
    }
}
