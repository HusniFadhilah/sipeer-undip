<?php

namespace App\Http\Controllers;

use App\Models\CollectionTarget;
use App\Models\PeerRecord;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $year      = (int) $request->integer('year', now()->year);
        $facultyId = $user->faculty_id;

        $base           = PeerRecord::where('faculty_id', $facultyId)->where('year', $year);
        $academicTotal  = (clone $base)->where('peer_type', 'academic')->count();
        $employerTotal  = (clone $base)->where('peer_type', 'employer')->count();

        $academicTargetTotal = null;
        $employerTargetTotal = null;
        $academicTargetIsSpecific = false;
        $employerTargetIsSpecific = false;

        if ($year > 0) {
            [$academicTarget, $academicFacultyTargetMap] = CollectionTarget::targetMapForYear($year, 'academic');
            [$employerTarget, $employerFacultyTargetMap] = CollectionTarget::targetMapForYear($year, 'employer');

            // A faculty-specific override row is active on its own terms —
            // it doesn't depend on the global row also being active.
            $academicFacultyTarget = $academicFacultyTargetMap->get($facultyId) ?? $academicTarget;
            $employerFacultyTarget = $employerFacultyTargetMap->get($facultyId) ?? $employerTarget;

            $academicTargetTotal = ($academicFacultyTarget && $academicFacultyTarget->is_active && ($academicFacultyTarget->target_total ?? 0) > 0)
                ? $academicFacultyTarget->target_total : null;
            $employerTargetTotal = ($employerFacultyTarget && $employerFacultyTarget->is_active && ($employerFacultyTarget->target_total ?? 0) > 0)
                ? $employerFacultyTarget->target_total : null;
            $academicTargetIsSpecific = $academicFacultyTargetMap->has($facultyId);
            $employerTargetIsSpecific = $employerFacultyTargetMap->has($facultyId);
        }

        $stats = [
            'year'           => $year,
            'academic_total' => $academicTotal,
            'employer_total' => $employerTotal,
            'total'          => $academicTotal + $employerTotal,
            'draft'          => (clone $base)->where('status', 'draft')->count(),
            'submitted'      => (clone $base)->where('status', 'submitted')->count(),
            'need_revision'  => (clone $base)->where('status', 'need_revision')->count(),
            'validated'      => (clone $base)->where('status', 'validated')->count(),
            'locked'         => (clone $base)->where('status', 'locked')->count(),
            'academic_target_total'       => $academicTargetTotal,
            'employer_target_total'       => $employerTargetTotal,
            'academic_target_is_specific' => $academicTargetIsSpecific,
            'employer_target_is_specific' => $employerTargetIsSpecific,
        ];

        // Per status breakdown by peer type (for chart)
        $statusBreakdown = [];
        foreach (['draft', 'submitted', 'need_revision', 'validated', 'locked'] as $st) {
            $statusBreakdown[$st] = [
                'academic' => (clone $base)->where('peer_type', 'academic')->where('status', $st)->count(),
                'employer' => (clone $base)->where('peer_type', 'employer')->where('status', $st)->count(),
            ];
        }

        // Recent records
        $recentRecords = PeerRecord::with(['broadSubject', 'specificSubject'])
            ->where('faculty_id', $facultyId)
            ->where('year', $year)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $years = PeerRecord::where('faculty_id', $facultyId)
            ->distinct()
            ->pluck('year')
            ->sortDesc()
            ->merge([now()->year])
            ->unique()
            ->values();

        return view('dashboard', compact('stats', 'years', 'year', 'statusBreakdown', 'recentRecords'));
    }
}
