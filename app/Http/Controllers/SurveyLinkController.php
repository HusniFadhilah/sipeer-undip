<?php

namespace App\Http\Controllers;

use App\Models\SurveyLink;
use App\Services\ImportSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SurveyLinkController extends Controller
{
    public function index()
    {
        $links = SurveyLink::orderBy('peer_type')->orderByDesc('created_at')->get();
        return view('admin.survey-links.index', compact('links'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peer_type'    => ['required', Rule::in(['academic', 'employer'])],
            'label'        => ['nullable', 'string', 'max:100'],
            'survey_title' => ['nullable', 'string', 'max:200'],
            'form_type'    => ['nullable', Rule::in(['nominate', 'self'])],
            'custom_token' => [
                'nullable',
                'string',
                'max:100',
                'regex:/\A[A-Za-z0-9_-]+\z/',
                Rule::notIn(['academic-peer-form', 'employer-peer-form']),
                Rule::unique('survey_links', 'token'),
            ],
        ]);

        $formType = $validated['form_type'] ?? 'nominate';
        $modeKey = "survey_{$validated['peer_type']}_" . ($formType === 'self' ? 'self' : 'nomination');

        if (!ImportSettingService::isEnabled($modeKey)) {
            return back()->withErrors(['form_type' => __('survey.mode_disabled')])->withInput();
        }

        SurveyLink::create([
            'peer_type'    => $validated['peer_type'],
            'token'        => ($validated['custom_token'] ?? null) ?: SurveyLink::generateToken(),
            'label'        => ($validated['label'] ?? null) ?: null,
            'survey_title' => ($validated['survey_title'] ?? null) ?: null,
            'form_type'    => $validated['form_type'] ?? 'nominate',
            'is_active'    => true,
            'created_by'   => Auth::id(),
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
