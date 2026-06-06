<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\BroadSubject;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) $request->integer('year', now()->year);

        $faculties = Faculty::where('is_active', true)
            ->orderBy('code')
            ->get();
        $totalFaculties = $faculties->count();

        $facultiesWithData = PeerRecord::where('year', $year)
            ->distinct('faculty_id')
            ->count('faculty_id');

        $base = PeerRecord::query()->when($year, fn($q) => $q->where('year', $year));
        $academicTotal = (clone $base)->where('peer_type', 'academic')->count();
        $employerTotal = (clone $base)->where('peer_type', 'employer')->count();

        $stats = [
            'year' => $year,
            'total_faculties' => $totalFaculties,
            'faculties_with_data' => $facultiesWithData,
            'faculties_without_data' => $totalFaculties - $facultiesWithData,
            'academic_total' => $academicTotal,
            'employer_total' => $employerTotal,
            'total' => $academicTotal + $employerTotal,
            'validated' => (clone $base)->where('status', 'validated')->count(),
            'locked' => (clone $base)->where('status', 'locked')->count(),
            'need_revision' => (clone $base)->where('status', 'need_revision')->count(),
            'submitted' => (clone $base)->where('status', 'submitted')->count(),
            'draft' => (clone $base)->where('status', 'draft')->count(),
        ];

        $facultyStats = [];
        foreach ($faculties as $faculty) {
            $fBase = PeerRecord::where('faculty_id', $faculty->id)->when($year, fn($q) => $q->where('year', $year));

            $facultyStats[] = [
                'faculty' => $faculty,
                'academic' => (clone $fBase)->where('peer_type', 'academic')->count(),
                'employer' => (clone $fBase)->where('peer_type', 'employer')->count(),
                'total' => (clone $fBase)->count(),
            ];
        }

        $subjectStats = BroadSubject::withCount(['specificSubjects as peer_count' => function ($q) use ($year) {
            $q->join('peer_records', 'specific_subjects.id', '=', 'peer_records.specific_subject_id')
              ->when($year, fn($q2) => $q2->where('peer_records.year', $year));
        }])->orderBy('name')->get();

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
        $topCountries    = $topN('country');
        $topTerritories  = $topN('territory');

        $years = PeerRecord::distinct()
            ->pluck('year')
            ->sortDesc()
            ->values();

        $chartFacultyLabels = $faculties->pluck('code')->toJson();
        $chartAcademic = collect($facultyStats)->pluck('academic')->toJson();
        $chartEmployer = collect($facultyStats)->pluck('employer')->toJson();

        return view('admin.dashboard', compact(
            'stats', 'facultyStats', 'years', 'year',
            'chartFacultyLabels', 'chartAcademic', 'chartEmployer', 'subjectStats',
            'topDepartments', 'topInstitutions', 'topCountries', 'topTerritories'
        ));
    }
}
