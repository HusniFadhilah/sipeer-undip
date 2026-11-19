<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Services\AuditLogService;
use App\Services\ExcelTemplateService;
use Barryvdh\DomPDF\Facade\Pdf;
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

        $facultyIdsWithData = $user->isAdmin()
            ? PeerRecord::where('year', $year)->distinct()->pluck('faculty_id')->all()
            : [];
        $facultiesWithoutData = $user->isAdmin()
            ? $faculties->filter(fn($f) => !in_array($f->id, $facultyIdsWithData))
            : collect();

        return view('reports.index', compact(
            'total', 'academic', 'employer', 'byBroadSubject', 'byStatus',
            'byYear', 'faculties', 'broadSubjects', 'years', 'year', 'facultiesWithoutData'
        ));
    }

    public function export(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $user = Auth::user();
        $filters = $request->only([
            'year',
            'faculty_id',
            'peer_type',
            'broad_subject_ids',
            'broad_subject_id',
            'specific_subject_ids',
            'specific_subject_id',
            'status',
            'data_source',
            'search',
            'dt_search',
            'dt_columns',
        ]);

        if ($user->isFaculty()) {
            $filters['faculty_id'] = $user->faculty_id;
        }
        $broadSubjectIds = $this->filterValues($filters, 'broad_subject_ids', 'broad_subject_id');
        $specificSubjectIds = $this->filterValues($filters, 'specific_subject_ids', 'specific_subject_id');

        $peerType = $filters['peer_type'] ?? 'All';
        $faculty = isset($filters['faculty_id'])
            ? Faculty::find($filters['faculty_id'])?->code ?? 'All'
            : 'All';
        $year = $filters['year'] ?? 'All';
        $date = now()->format('Y-m-d');
        $filename = "SIPEER_{$peerType}_{$faculty}_{$year}_{$date}.xlsx";

        AuditLogService::log('export_data', 'PeerRecord', null, $filters);

        $recordsQuery = PeerRecord::with(['faculty', 'broadSubject', 'specificSubject', 'createdBy', 'updatedBy'])
            ->when($filters['year'] ?? null, fn($q) => $q->where('year', $filters['year']))
            ->when($filters['faculty_id'] ?? null, fn($q) => $q->where('faculty_id', $filters['faculty_id']))
            ->when($filters['peer_type'] ?? null, fn($q) => $q->where('peer_type', $filters['peer_type']))
            ->when($broadSubjectIds, fn($q) => $this->whereSubjectSelection($q, 'broad_subject_id', 'broad_subject_ids', $broadSubjectIds))
            ->when($specificSubjectIds, fn($q) => $this->whereSubjectSelection($q, 'specific_subject_id', 'specific_subject_ids', $specificSubjectIds))
            ->when($filters['status'] ?? null, fn($q) => $q->where('status', $filters['status']))
            ->when($filters['data_source'] ?? null, fn($q) => $q->where('data_source', $filters['data_source']))
            ->when($filters['search'] ?? null, fn($q) => $this->applyGlobalSearch($q, $filters['search']))
            ->when($filters['dt_search'] ?? null, fn($q) => $this->applyGlobalSearch($q, $filters['dt_search']))
            ->when($filters['dt_columns'] ?? null, fn($q) => $this->applyDataTableColumnFilters($q, $filters['dt_columns'], $filters['peer_type'] ?? null))
            ->when(!$user->isAdmin(), fn($q) => $q->where('faculty_id', $user->faculty_id))
            ->orderBy('year')
            ->orderBy('peer_type')
            ->orderBy('institution');

        $recordsForType = fn (string $type) => (clone $recordsQuery)
            ->where('peer_type', $type)
            ->lazy(250);

        if (in_array($peerType, ['academic', 'employer'], true)) {
            $spreadsheet = app(ExcelTemplateService::class)->generate($peerType, $recordsForType($peerType));
        } else {
            $hasAcademic = (clone $recordsQuery)->where('peer_type', 'academic')->exists();
            $hasEmployer = (clone $recordsQuery)->where('peer_type', 'employer')->exists();

            if (!$hasAcademic && !$hasEmployer) {
                $spreadsheet = app(ExcelTemplateService::class)->generate('employer', collect());
            } elseif (!$hasAcademic) {
                $spreadsheet = app(ExcelTemplateService::class)->generate('employer', $recordsForType('employer'));
            } elseif (!$hasEmployer) {
                $spreadsheet = app(ExcelTemplateService::class)->generate('academic', $recordsForType('academic'));
            } else {
                $academicBook = app(ExcelTemplateService::class)->generate('academic', $recordsForType('academic'));
                $employerBook = app(ExcelTemplateService::class)->generate('employer', $recordsForType('employer'));
                $academicBook->getSheetByName('Template')->setTitle('Academic');
                $employerSheet = clone $employerBook->getSheetByName('Template');
                $employerSheet->setTitle('Employer');
                $academicBook->addSheet($employerSheet, 2);
                $spreadsheet = $academicBook;
            }
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0, no-cache, no-store',
            'Pragma' => 'no-cache',
        ]);
    }

    public function exportPdf(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(120);

        $user = Auth::user();
        $filters = $request->only(['year', 'faculty_id', 'peer_type', 'broad_subject_ids', 'broad_subject_id', 'specific_subject_ids', 'specific_subject_id', 'status']);

        if ($user->isFaculty()) {
            $filters['faculty_id'] = $user->faculty_id;
        }
        $broadSubjectIds = $this->filterValues($filters, 'broad_subject_ids', 'broad_subject_id');
        $specificSubjectIds = $this->filterValues($filters, 'specific_subject_ids', 'specific_subject_id');

        $records = PeerRecord::with(['faculty', 'broadSubject', 'specificSubject'])
            ->when($filters['year'] ?? null, fn($q) => $q->where('year', $filters['year']))
            ->when($filters['faculty_id'] ?? null, fn($q) => $q->where('faculty_id', $filters['faculty_id']))
            ->when($filters['peer_type'] ?? null, fn($q) => $q->where('peer_type', $filters['peer_type']))
            ->when($broadSubjectIds, fn($q) => $this->whereSubjectSelection($q, 'broad_subject_id', 'broad_subject_ids', $broadSubjectIds))
            ->when($specificSubjectIds, fn($q) => $this->whereSubjectSelection($q, 'specific_subject_id', 'specific_subject_ids', $specificSubjectIds))
            ->when($filters['status'] ?? null, fn($q) => $q->where('status', $filters['status']))
            ->when(!$user->isAdmin(), fn($q) => $q->where('faculty_id', $user->faculty_id))
            ->orderBy('year')->orderBy('peer_type')->orderBy('institution')
            ->get();

        AuditLogService::log('export_pdf', 'PeerRecord', null, $filters);

        // Ensure DomPDF font cache directory exists
        $fontsDir = storage_path('fonts');
        if (!is_dir($fontsDir)) {
            mkdir($fontsDir, 0775, true);
        }

        $logoPath = public_path('images/logo-undip.png');
        $logoBase64 = is_file($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : '';

        $peerTypeLabel = match($filters['peer_type'] ?? null) {
            'academic' => 'Academic',
            'employer' => 'Employer',
            default    => __('admin.pdf_academic_and_employer'),
        };

        $docTitle = __('admin.export_data_title', ['label' => $peerTypeLabel]);

        $filterYear         = $filters['year'] ?? __('admin.label_all');
        $filterPeerType     = ucfirst($filters['peer_type'] ?? __('admin.label_all'));
        $filterFaculty      = isset($filters['faculty_id'])
            ? (Faculty::find($filters['faculty_id'])?->name ?? __('admin.label_all'))
            : __('admin.label_all');
        $filterStatus       = isset($filters['status'])
            ? ucfirst(str_replace('_', ' ', $filters['status']))
            : __('admin.label_all');
        $filterBroadSubject = isset($filters['broad_subject_id'])
            ? (BroadSubject::find($filters['broad_subject_id'])?->name ?? __('admin.label_all'))
            : __('admin.label_all');

        $pdf = Pdf::loadView('reports.pdf', compact(
            'records', 'logoBase64', 'docTitle',
            'filterYear', 'filterPeerType', 'filterFaculty', 'filterStatus', 'filterBroadSubject'
        ))->setPaper('A4', 'landscape');

        $peerType = $filters['peer_type'] ?? 'All';
        $year     = $filters['year'] ?? 'All';
        $date     = now()->format('Y-m-d');
        $filename = "SIPEER_{$peerType}_{$year}_{$date}.pdf";

        return $pdf->download($filename);
    }

    private function applyGlobalSearch($query, ?string $search)
    {
        $term = trim((string) $search);
        if ($term === '') {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $like = '%'.$term.'%';
            $q->where('title', 'like', $like)
                ->orWhere('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('full_name', 'like', $like)
                ->orWhere('job_title', 'like', $like)
                ->orWhere('department', 'like', $like)
                ->orWhere('institution', 'like', $like)
                ->orWhere('position', 'like', $like)
                ->orWhere('industry', 'like', $like)
                ->orWhere('company', 'like', $like)
                ->orWhere('country', 'like', $like)
                ->orWhere('territory', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('phone', 'like', $like)
                ->orWhere('status', 'like', $like)
                ->orWhereHas('faculty', fn($faculty) => $faculty
                    ->where('code', 'like', $like)
                    ->orWhere('name', 'like', $like))
                ->orWhereHas('broadSubject', fn($subject) => $subject->where('name', 'like', $like))
                ->orWhereHas('specificSubject', fn($subject) => $subject->where('name', 'like', $like));

            $matchingSources = array_values(array_filter(PeerRecord::DATA_SOURCES, fn($source) =>
                str_contains(mb_strtolower($source), mb_strtolower($term))
                || str_contains(mb_strtolower(__('peer.data_sources.' . $source)), mb_strtolower($term))
            ));
            if ($matchingSources) {
                $q->orWhereIn('data_source', $matchingSources);
            }
        });
    }

    private function filterValues(array $filters, string $arrayKey, ?string $legacyKey = null): array
    {
        $values = $filters[$arrayKey] ?? [];

        if (!is_array($values)) {
            $values = [$values];
        }

        if ($legacyKey && !empty($filters[$legacyKey])) {
            $values[] = $filters[$legacyKey];
        }

        return array_values(array_unique(array_filter($values, fn($value) => $value !== null && $value !== '')));
    }

    private function whereSubjectSelection($query, string $legacyColumn, string $jsonColumn, array $ids): void
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        $query->where(function ($q) use ($legacyColumn, $jsonColumn, $ids) {
            $q->whereIn($legacyColumn, $ids);

            foreach ($ids as $id) {
                $q->orWhereJsonContains($jsonColumn, $id);
            }
        });
    }

    private function applyDataTableColumnFilters($query, ?string $encodedFilters, ?string $peerType = null)
    {
        $filters = json_decode((string) $encodedFilters, true);
        if (!is_array($filters)) {
            return $query;
        }

        $academicColumnHandlers = [
            1 => fn($q, $term) => $q->whereHas('faculty', fn($faculty) => $faculty
                ->where('code', 'like', '%'.$term.'%')
                ->orWhere('name', 'like', '%'.$term.'%')),
            2 => fn($q, $term) => $q->where('title', 'like', '%'.$term.'%'),
            3 => fn($q, $term) => $q->where('first_name', 'like', '%'.$term.'%'),
            4 => fn($q, $term) => $q->where('last_name', 'like', '%'.$term.'%'),
            5 => fn($q, $term) => $q->where('job_title', 'like', '%'.$term.'%'),
            6 => fn($q, $term) => $q->where('department', 'like', '%'.$term.'%'),
            7 => fn($q, $term) => $q->where('institution', 'like', '%'.$term.'%'),
            8 => fn($q, $term) => $q->where(function ($q) use ($term) {
                $q->where('country', 'like', '%'.$term.'%')->orWhere('territory', 'like', '%'.$term.'%');
            }),
            9 => fn($q, $term) => $q->where('email', 'like', '%'.$term.'%'),
            10 => fn($q, $term) => $q->whereHas('broadSubject', fn($subject) => $subject->where('name', 'like', '%'.$term.'%')),
            11 => fn($q, $term) => $q->whereHas('specificSubject', fn($subject) => $subject->where('name', 'like', '%'.$term.'%')),
            12 => fn($q, $term) => $q->where('phone', 'like', '%'.$term.'%'),
            13 => fn($q, $term) => $q->where('faculty_contact_person', 'like', '%'.$term.'%'),
            14 => fn($q, $term) => $q->where('status', 'like', '%'.strtolower(str_replace(' ', '_', $term)).'%'),
            16 => fn($q, $term) => $this->whereDataSourceSearch($q, $term),
        ];

        $employerColumnHandlers = [
            1 => fn($q, $term) => $q->whereHas('faculty', fn($faculty) => $faculty
                ->where('code', 'like', '%'.$term.'%')
                ->orWhere('name', 'like', '%'.$term.'%')),
            2 => fn($q, $term) => $q->where('title', 'like', '%'.$term.'%'),
            3 => fn($q, $term) => $q->where('first_name', 'like', '%'.$term.'%'),
            4 => fn($q, $term) => $q->where('last_name', 'like', '%'.$term.'%'),
            5 => fn($q, $term) => $q->where('position', 'like', '%'.$term.'%'),
            6 => fn($q, $term) => $q->where('industry', 'like', '%'.$term.'%'),
            7 => fn($q, $term) => $q->where('company', 'like', '%'.$term.'%'),
            8 => fn($q, $term) => $q->where('country', 'like', '%'.$term.'%'),
            9 => fn($q, $term) => $q->where('email', 'like', '%'.$term.'%'),
            10 => fn($q, $term) => $q->where('phone', 'like', '%'.$term.'%'),
            11 => fn($q, $term) => $q->where('faculty_contact_person', 'like', '%'.$term.'%'),
            12 => fn($q, $term) => $q->where('status', 'like', '%'.strtolower(str_replace(' ', '_', $term)).'%'),
            16 => fn($q, $term) => $this->whereDataSourceSearch($q, $term),
        ];

        $columnHandlers = $peerType === 'employer' ? $employerColumnHandlers : $academicColumnHandlers;

        foreach ($filters as $columnIndex => $term) {
            $term = trim((string) $term);
            $handler = $columnHandlers[(int) $columnIndex] ?? null;

            if ($term !== '' && $handler) {
                $handler($query, $term);
            }
        }

        return $query;
    }

    private function whereDataSourceSearch($query, string $term)
    {
        $normalizedTerm = mb_strtolower(trim($term));
        $matchingSources = array_values(array_filter(PeerRecord::DATA_SOURCES, fn($source) =>
            str_contains(mb_strtolower($source), $normalizedTerm)
            || str_contains(mb_strtolower(__('peer.data_sources.' . $source)), $normalizedTerm)
        ));

        return $matchingSources
            ? $query->whereIn('data_source', $matchingSources)
            : $query->where('data_source', 'like', '%' . $term . '%');
    }
}
