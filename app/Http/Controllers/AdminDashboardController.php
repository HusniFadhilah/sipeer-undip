<?php

namespace App\Http\Controllers;

use App\Models\CollectionTarget;
use App\Models\Faculty;
use App\Models\PeerRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $year      = $request->filled('year') ? (int) $request->input('year') : now()->year;
        $facultyId = $request->integer('faculty_id') ?: null;
        $peerType  = $request->input('peer_type', '');
        if (!in_array($peerType, ['academic', 'employer'])) {
            $peerType = '';
        }

        $faculties = Faculty::where('is_active', true)
            ->orderBy('code')
            ->get();

        $selectedFaculty = $facultyId ? $faculties->firstWhere('id', $facultyId) : null;

        // If facultyId not found in active faculties, reset it
        if ($facultyId && !$selectedFaculty) {
            $facultyId = null;
        }

        $totalFaculties = $facultyId ? 1 : $faculties->count();

        $facultiesWithData = PeerRecord::query()
            ->when($year, fn($q) => $q->where('year', $year))
            ->when($facultyId, fn($q) => $q->where('faculty_id', $facultyId))
            ->when($peerType !== '', fn($q) => $q->where('peer_type', $peerType))
            ->distinct('faculty_id')
            ->count('faculty_id');

        $base = PeerRecord::query()
            ->when($year, fn($q) => $q->where('year', $year))
            ->when($facultyId, fn($q) => $q->where('faculty_id', $facultyId))
            ->when($peerType !== '', fn($q) => $q->where('peer_type', $peerType));

        $academicTotal = (clone $base)->where('peer_type', 'academic')->count();
        $employerTotal = (clone $base)->where('peer_type', 'employer')->count();

        $stats = [
            'year'                   => $year,
            'total_faculties'        => $totalFaculties,
            'faculties_with_data'    => $facultiesWithData,
            'faculties_without_data' => $totalFaculties - $facultiesWithData,
            'academic_total'         => $academicTotal,
            'employer_total'         => $employerTotal,
            'total'                  => $academicTotal + $employerTotal,
            'validated'              => (clone $base)->where('status', 'validated')->count(),
            'locked'                 => (clone $base)->where('status', 'locked')->count(),
            'need_revision'          => (clone $base)->where('status', 'need_revision')->count(),
            'submitted'              => (clone $base)->where('status', 'submitted')->count(),
            'draft'                  => (clone $base)->where('status', 'draft')->count(),
        ];

        $facultiesForStats = $facultyId
            ? $faculties->where('id', $facultyId)
            : $faculties;

        [$academicTarget, $academicFacultyTargetMap, $employerTarget, $employerFacultyTargetMap] = $this->resolveTargetsForYear($year);

        $facultyStats = [];
        foreach ($facultiesForStats as $faculty) {
            $fBase = PeerRecord::where('faculty_id', $faculty->id)
                ->when($year, fn($q) => $q->where('year', $year))
                ->when($peerType !== '', fn($q) => $q->where('peer_type', $peerType));

            $academicFacultyTarget = $academicFacultyTargetMap->get($faculty->id) ?? $academicTarget;
            $employerFacultyTarget = $employerFacultyTargetMap->get($faculty->id) ?? $employerTarget;

            $facultyStats[] = [
                'faculty'                     => $faculty,
                'academic'                    => (clone $fBase)->where('peer_type', 'academic')->count(),
                'employer'                    => (clone $fBase)->where('peer_type', 'employer')->count(),
                'total'                       => (clone $fBase)->count(),
                'academic_target_total'       => $this->activeTargetTotal($academicFacultyTarget),
                'academic_target_is_specific' => $academicFacultyTargetMap->has($faculty->id),
                'employer_target_total'       => $this->activeTargetTotal($employerFacultyTarget),
                'employer_target_is_specific' => $employerFacultyTargetMap->has($faculty->id),
            ];
        }

        $hasAcademicTarget = collect($facultyStats)->contains(fn($fs) => $fs['academic_target_total'] !== null);
        $hasEmployerTarget = collect($facultyStats)->contains(fn($fs) => $fs['employer_target_total'] !== null);

        $broadSubjectStats = (clone $base)
            ->join('specific_subjects', 'peer_records.specific_subject_id', '=', 'specific_subjects.id')
            ->join('broad_subjects', 'specific_subjects.broad_subject_id', '=', 'broad_subjects.id')
            ->selectRaw("broad_subjects.name as label, MIN(broad_subjects.sort_order) as sort_order, COUNT(*) as total, SUM(CASE WHEN peer_records.peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_records.peer_type='employer' THEN 1 ELSE 0 END) as employer")
            ->groupBy('broad_subjects.name')
            ->orderBy('sort_order')
            ->get();

        $specificSubjectStats = (clone $base)
            ->join('specific_subjects', 'peer_records.specific_subject_id', '=', 'specific_subjects.id')
            ->selectRaw("specific_subjects.name as label, COUNT(*) as total, SUM(CASE WHEN peer_records.peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_records.peer_type='employer' THEN 1 ELSE 0 END) as employer")
            ->groupBy('specific_subjects.name')
            ->orderByDesc('total')
            ->get();

        // Peers whose broad/specific subject was submitted as free-text "Other" (no
        // matching master-data row, so they're excluded from the joins above). Kept
        // as a separate bucket so the dashboard can opt in via "Semua Data + Data
        // Lainnya" instead of always mixing unmoderated text into the main stats.
        $broadSubjectOtherStats = (clone $base)
            ->whereNull('broad_subject_id')
            ->whereNotNull('broad_subject_other')
            ->where('broad_subject_other', '!=', '')
            ->selectRaw("broad_subject_other as label, COUNT(*) as total, SUM(CASE WHEN peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_type='employer' THEN 1 ELSE 0 END) as employer")
            ->groupBy('broad_subject_other')
            ->orderByDesc('total')
            ->get();

        $specificSubjectOtherStats = (clone $base)
            ->whereNull('specific_subject_id')
            ->whereNotNull('specific_subject_other')
            ->where('specific_subject_other', '!=', '')
            ->selectRaw("specific_subject_other as label, COUNT(*) as total, SUM(CASE WHEN peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_type='employer' THEN 1 ELSE 0 END) as employer")
            ->groupBy('specific_subject_other')
            ->orderByDesc('total')
            ->get();

        $topN = fn(string $field) => (clone $base)
            ->whereNotNull($field)
            ->where($field, '!=', '')
            ->selectRaw("{$field} as label, COUNT(*) as total, SUM(CASE WHEN peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_type='employer' THEN 1 ELSE 0 END) as employer")
            ->groupBy($field)
            ->orderByDesc('total')
            ->limit(15)
            ->get();

        $topDepartments  = $topN('department');
        $topInstitutions = $topN('institution');
        $topJobTitles    = $topN('job_title');
        $topCountries    = $topN('country');
        $topTerritories  = $topN('territory');
        $topPositions    = $topN('position');
        $topIndustries   = $topN('industry');
        $topCompanies    = $topN('company');

        $years = PeerRecord::distinct()
            ->pluck('year')
            ->sortDesc()
            ->values();

        $yearlyStats = $year === 0
            ? (clone $base)
                ->selectRaw("year, COUNT(*) as total, SUM(CASE WHEN peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_type='employer' THEN 1 ELSE 0 END) as employer")
                ->groupBy('year')
                ->orderBy('year')
                ->get()
            : collect();

        $chartFacultyRows = collect($facultyStats)->map(fn($fs) => [
            'code'     => $fs['faculty']->code,
            'name'     => $fs['faculty']->name,
            'academic' => $fs['academic'],
            'employer' => $fs['employer'],
            'total'    => $fs['total'],
        ])->values();

        return view('admin.dashboard', compact(
            'stats', 'facultyStats', 'years', 'year',
            'faculties', 'facultyId', 'selectedFaculty', 'peerType',
            'chartFacultyRows', 'yearlyStats',
            'broadSubjectStats', 'specificSubjectStats',
            'broadSubjectOtherStats', 'specificSubjectOtherStats',
            'topDepartments', 'topInstitutions', 'topJobTitles', 'topCountries', 'topTerritories',
            'topPositions', 'topIndustries', 'topCompanies',
            'academicTarget', 'employerTarget', 'hasAcademicTarget', 'hasEmployerTarget'
        ));
    }

    private function resolveTargetsForYear(int $year): array
    {
        if ($year <= 0) {
            return [null, collect(), null, collect()];
        }

        [$academicTarget, $academicFacultyTargetMap] = CollectionTarget::targetMapForYear($year, 'academic');
        [$employerTarget, $employerFacultyTargetMap] = CollectionTarget::targetMapForYear($year, 'employer');

        return [$academicTarget, $academicFacultyTargetMap, $employerTarget, $employerFacultyTargetMap];
    }

    /**
     * A target row (global or faculty-specific) only counts if it is itself
     * marked active — a faculty override doesn't depend on the global row's
     * active flag, and vice versa.
     */
    private function activeTargetTotal(?CollectionTarget $target): ?int
    {
        return ($target && $target->is_active && ($target->target_total ?? 0) > 0) ? $target->target_total : null;
    }

    public function exportOverviewPdf(Request $request)
    {
        ini_set('memory_limit', '256M');
        [$stats, $facultyStats, $broadSubjectStats, $specificSubjectStats, $topDepartments, $topInstitutions, $topJobTitles, $topCountries,
         $topPositions, $topIndustries, $topCompanies, $domesticStats, $internationalStats,
         $year, $selectedFaculty, $logoBase64, $peerType,
         $academicTarget, $employerTarget, $hasAcademicTarget, $hasEmployerTarget] = $this->buildPdfData($request);

        $pdf = Pdf::loadView('admin.dashboard-pdf', compact(
            'stats', 'facultyStats', 'broadSubjectStats', 'specificSubjectStats',
            'topDepartments', 'topInstitutions', 'topJobTitles', 'topCountries',
            'topPositions', 'topIndustries', 'topCompanies', 'domesticStats', 'internationalStats',
            'year', 'selectedFaculty', 'logoBase64', 'peerType',
            'academicTarget', 'employerTarget', 'hasAcademicTarget', 'hasEmployerTarget'
        ) + ['chartImages' => []])->setPaper('A4', 'portrait');

        $facultyCode = $selectedFaculty ? $selectedFaculty->code : 'All';
        $filename    = "SIPEER_Overview_{$facultyCode}_{$year}_" . now()->format('Y-m-d') . ".pdf";
        return $pdf->stream($filename);
    }

    public function exportOverviewPdfPost(Request $request)
    {
        ini_set('memory_limit', '512M');
        [$stats, $facultyStats, $broadSubjectStats, $specificSubjectStats, $topDepartments, $topInstitutions, $topJobTitles, $topCountries,
         $topPositions, $topIndustries, $topCompanies, $domesticStats, $internationalStats,
         $year, $selectedFaculty, $logoBase64, $peerType,
         $academicTarget, $employerTarget, $hasAcademicTarget, $hasEmployerTarget] = $this->buildPdfData($request);

        // Collect captured chart images (base64 PNG from JS canvas capture)
        $chartImages = [];
        foreach ([
            'fac', 'type',
            'department', 'institution', 'job_title', 'position', 'industry', 'company',
            'subject', 'subject_broad', 'subject_specific',
            'map', 'map_domestic', 'map_intl',
        ] as $key) {
            $val = $request->input("chart_{$key}", '');
            if ($val && str_starts_with($val, 'data:image/')) {
                $chartImages[$key] = $val;
            }
        }

        $pdf = Pdf::loadView('admin.dashboard-pdf', compact(
            'stats', 'facultyStats', 'broadSubjectStats', 'specificSubjectStats',
            'topDepartments', 'topInstitutions', 'topJobTitles', 'topCountries',
            'topPositions', 'topIndustries', 'topCompanies', 'domesticStats', 'internationalStats',
            'year', 'selectedFaculty', 'logoBase64', 'chartImages', 'peerType',
            'academicTarget', 'employerTarget', 'hasAcademicTarget', 'hasEmployerTarget'
        ))->setPaper('A4', empty($chartImages) ? 'portrait' : 'landscape');

        $facultyCode = $selectedFaculty ? $selectedFaculty->code : 'All';
        $filename    = "SIPEER_Overview_{$facultyCode}_{$year}_" . now()->format('Y-m-d') . ".pdf";
        return $pdf->stream($filename);
    }

    private function buildPdfData(Request $request): array
    {
        $year      = (int) $request->integer('year', now()->year);
        $facultyId = $request->integer('faculty_id') ?: null;
        $peerType  = $request->input('peer_type', 'both');
        if (!in_array($peerType, ['academic', 'employer'])) {
            $peerType = 'both';
        }

        $faculties = Faculty::where('is_active', true)->orderBy('code')->get();
        $selectedFaculty = $facultyId ? $faculties->firstWhere('id', $facultyId) : null;
        if ($facultyId && !$selectedFaculty) {
            $facultyId = null;
        }

        $totalFaculties = $facultyId ? 1 : $faculties->count();

        $facultiesWithData = PeerRecord::where('year', $year)
            ->when($facultyId, fn($q) => $q->where('faculty_id', $facultyId))
            ->when($peerType !== 'both', fn($q) => $q->where('peer_type', $peerType))
            ->distinct('faculty_id')->count('faculty_id');

        $base = PeerRecord::query()
            ->when($year, fn($q) => $q->where('year', $year))
            ->when($facultyId, fn($q) => $q->where('faculty_id', $facultyId))
            ->when($peerType !== 'both', fn($q) => $q->where('peer_type', $peerType));

        $academicTotal = (clone $base)->where('peer_type', 'academic')->count();
        $employerTotal = (clone $base)->where('peer_type', 'employer')->count();

        $stats = [
            'year'                   => $year,
            'total_faculties'        => $totalFaculties,
            'faculties_with_data'    => $facultiesWithData,
            'faculties_without_data' => $totalFaculties - $facultiesWithData,
            'academic_total'         => $academicTotal,
            'employer_total'         => $employerTotal,
            'total'                  => $academicTotal + $employerTotal,
            'validated'              => (clone $base)->where('status', 'validated')->count(),
            'locked'                 => (clone $base)->where('status', 'locked')->count(),
            'need_revision'          => (clone $base)->where('status', 'need_revision')->count(),
            'submitted'              => (clone $base)->where('status', 'submitted')->count(),
            'draft'                  => (clone $base)->where('status', 'draft')->count(),
        ];

        $facultiesForStats = $facultyId ? $faculties->where('id', $facultyId) : $faculties;

        [$academicTarget, $academicFacultyTargetMap, $employerTarget, $employerFacultyTargetMap] = $this->resolveTargetsForYear($year);

        $facultyStats = [];
        foreach ($facultiesForStats as $faculty) {
            $fBase = PeerRecord::where('faculty_id', $faculty->id)
                ->when($year, fn($q) => $q->where('year', $year))
                ->when($peerType !== 'both', fn($q) => $q->where('peer_type', $peerType));

            $academicFacultyTarget = $academicFacultyTargetMap->get($faculty->id) ?? $academicTarget;
            $employerFacultyTarget = $employerFacultyTargetMap->get($faculty->id) ?? $employerTarget;

            $facultyStats[] = [
                'faculty'                     => $faculty,
                'academic'                    => (clone $fBase)->where('peer_type', 'academic')->count(),
                'employer'                    => (clone $fBase)->where('peer_type', 'employer')->count(),
                'total'                       => (clone $fBase)->count(),
                'academic_target_total'       => $this->activeTargetTotal($academicFacultyTarget),
                'academic_target_is_specific' => $academicFacultyTargetMap->has($faculty->id),
                'employer_target_total'       => $this->activeTargetTotal($employerFacultyTarget),
                'employer_target_is_specific' => $employerFacultyTargetMap->has($faculty->id),
            ];
        }

        $hasAcademicTarget = collect($facultyStats)->contains(fn($fs) => $fs['academic_target_total'] !== null);
        $hasEmployerTarget = collect($facultyStats)->contains(fn($fs) => $fs['employer_target_total'] !== null);

        $broadSubjectStats = (clone $base)
            ->join('specific_subjects', 'peer_records.specific_subject_id', '=', 'specific_subjects.id')
            ->join('broad_subjects', 'specific_subjects.broad_subject_id', '=', 'broad_subjects.id')
            ->selectRaw("broad_subjects.name as label, MIN(broad_subjects.sort_order) as sort_order, COUNT(*) as total, SUM(CASE WHEN peer_records.peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_records.peer_type='employer' THEN 1 ELSE 0 END) as employer")
            ->groupBy('broad_subjects.name')
            ->orderBy('sort_order')
            ->get();

        $specificSubjectStats = (clone $base)
            ->join('specific_subjects', 'peer_records.specific_subject_id', '=', 'specific_subjects.id')
            ->selectRaw("specific_subjects.name as label, COUNT(*) as total, SUM(CASE WHEN peer_records.peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_records.peer_type='employer' THEN 1 ELSE 0 END) as employer")
            ->groupBy('specific_subjects.name')
            ->orderByDesc('total')
            ->get();

        // PDF is a static report (no interactive toggle), so free-text "Other" broad/
        // specific subjects — normally excluded by the joins above — are folded into
        // one extra "Lainnya" row per table instead of being silently dropped.
        $appendOtherRow = function ($stats, string $nullColumn, string $otherColumn) use ($base) {
            $other = (clone $base)
                ->whereNull($nullColumn)
                ->whereNotNull($otherColumn)
                ->where($otherColumn, '!=', '')
                ->selectRaw("COUNT(*) as total, SUM(CASE WHEN peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_type='employer' THEN 1 ELSE 0 END) as employer")
                ->first();

            if ($other && $other->total > 0) {
                $stats->push((object) [
                    'label'      => __('peer.other'),
                    'sort_order' => PHP_INT_MAX,
                    'total'      => $other->total,
                    'academic'   => $other->academic,
                    'employer'   => $other->employer,
                ]);
            }

            return $stats;
        };
        $broadSubjectStats    = $appendOtherRow($broadSubjectStats, 'broad_subject_id', 'broad_subject_other');
        $specificSubjectStats = $appendOtherRow($specificSubjectStats, 'specific_subject_id', 'specific_subject_other');

        $topN = fn(string $field) => (clone $base)
            ->whereNotNull($field)->where($field, '!=', '')
            ->selectRaw("{$field} as label, COUNT(*) as total, SUM(CASE WHEN peer_type='academic' THEN 1 ELSE 0 END) as academic, SUM(CASE WHEN peer_type='employer' THEN 1 ELSE 0 END) as employer")
            ->groupBy($field)->orderByDesc('total')->limit(10)->get();

        $topDepartments  = $topN('department');
        $topInstitutions = $topN('institution');
        $topJobTitles    = $topN('job_title');
        $topCountries    = $topN('country');
        $topPositions    = $topN('position');
        $topIndustries   = $topN('industry');
        $topCompanies    = $topN('company');

        $domesticBase = (clone $base)->whereNotNull('country')->where('country', '!=', '')->whereRaw('LOWER(country) = ?', ['indonesia']);
        $domesticStats = [
            'academic' => (clone $domesticBase)->where('peer_type', 'academic')->count(),
            'employer' => (clone $domesticBase)->where('peer_type', 'employer')->count(),
        ];
        $domesticStats['total'] = $domesticStats['academic'] + $domesticStats['employer'];

        $internationalBase = (clone $base)->whereNotNull('country')->where('country', '!=', '')->whereRaw('LOWER(country) != ?', ['indonesia']);
        $internationalStats = [
            'academic' => (clone $internationalBase)->where('peer_type', 'academic')->count(),
            'employer' => (clone $internationalBase)->where('peer_type', 'employer')->count(),
        ];
        $internationalStats['total'] = $internationalStats['academic'] + $internationalStats['employer'];

        $logoPath   = public_path('images/logo-undip.png');
        $logoBase64 = is_file($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : '';

        return [$stats, $facultyStats, $broadSubjectStats, $specificSubjectStats, $topDepartments, $topInstitutions, $topJobTitles, $topCountries,
                $topPositions, $topIndustries, $topCompanies, $domesticStats, $internationalStats,
                $year, $selectedFaculty, $logoBase64, $peerType,
                $academicTarget, $employerTarget, $hasAcademicTarget, $hasEmployerTarget];
    }
}
