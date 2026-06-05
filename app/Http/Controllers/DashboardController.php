<?php

namespace App\Http\Controllers;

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

        $year = (int) $request->integer('year', now()->year);
        $facultyId = $user->faculty_id;

        $base = PeerRecord::where('faculty_id', $facultyId)->where('year', $year);
        $academicTotal = (clone $base)->where('peer_type', 'academic')->count();
        $employerTotal = (clone $base)->where('peer_type', 'employer')->count();

        $stats = [
            'year' => $year,
            'academic_total' => $academicTotal,
            'employer_total' => $employerTotal,
            'total' => $academicTotal + $employerTotal,
            'draft' => (clone $base)->where('status', 'draft')->count(),
            'submitted' => (clone $base)->where('status', 'submitted')->count(),
            'need_revision' => (clone $base)->where('status', 'need_revision')->count(),
            'validated' => (clone $base)->where('status', 'validated')->count(),
            'locked' => (clone $base)->where('status', 'locked')->count(),
        ];

        $years = PeerRecord::where('faculty_id', $facultyId)
            ->distinct()
            ->pluck('year')
            ->sortDesc()
            ->values();

        return view('dashboard', compact('stats', 'years', 'year'));
    }
}
