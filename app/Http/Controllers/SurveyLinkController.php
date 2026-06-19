<?php

namespace App\Http\Controllers;

use App\Models\SurveyLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SurveyLinkController extends Controller
{
    public function index()
    {
        $links = SurveyLink::orderBy('peer_type')->orderByDesc('created_at')->get();
        return view('admin.survey-links.index', compact('links'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peer_type' => 'required|in:academic,employer',
            'label'     => 'nullable|string|max:100',
        ]);

        SurveyLink::create([
            'peer_type'  => $request->peer_type,
            'token'      => SurveyLink::generateToken(),
            'label'      => $request->label ?: null,
            'is_active'  => true,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', __('survey.link_created'));
    }

    public function toggle(SurveyLink $surveyLink)
    {
        $surveyLink->update(['is_active' => !$surveyLink->is_active]);
        return back()->with('success', __('survey.link_status_updated'));
    }

    public function destroy(SurveyLink $surveyLink)
    {
        $surveyLink->delete();
        return back()->with('success', __('survey.link_deleted'));
    }
}
