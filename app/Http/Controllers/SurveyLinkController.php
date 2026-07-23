<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\SurveyLink;
use App\Services\ImportSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SurveyLinkController extends Controller
{
    public function index()
    {
        $links = SurveyLink::with('faculties')->orderBy('peer_type')->orderByDesc('created_at')->get();
        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();

        return view('admin.survey-links.index', compact('links', 'faculties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peer_type'            => ['required', Rule::in(['academic', 'employer'])],
            'label'                => ['nullable', 'string', 'max:100'],
            'survey_title'         => ['nullable', 'string', 'max:200'],
            'form_type'            => ['nullable', Rule::in(['nominate', 'self'])],
            'show_in_faculty_menu' => ['nullable', 'boolean'],
            'visibility_scope'     => ['nullable', Rule::in(['global', 'faculty'])],
            'faculty_ids'          => [
                Rule::requiredIf(fn() => $request->boolean('show_in_faculty_menu') && $request->input('visibility_scope') === 'faculty'),
                'array',
            ],
            'faculty_ids.*'        => ['integer', Rule::exists('faculties', 'id')->where('is_active', true)],
            'custom_token' => [
                'nullable',
                'string',
                'max:100',
                'regex:/\A[A-Za-z0-9_-]+\z/',
                Rule::notIn(['academic-peer-form', 'employer-peer-form']),
                Rule::unique('survey_links', 'token'),
            ],
            'consent_heading'      => ['nullable', 'string', 'max:255'],
            'consent_intro'        => ['nullable', 'string', 'max:1000'],
            'consent_items'        => ['nullable', 'string', 'max:4000'],
        ]);

        $formType = $validated['form_type'] ?? 'nominate';
        $modeKey = "survey_{$validated['peer_type']}_" . ($formType === 'self' ? 'self' : 'nomination');

        if (!ImportSettingService::isEnabled($modeKey)) {
            return back()->withErrors(['form_type' => __('survey.mode_disabled')])->withInput();
        }

        $link = SurveyLink::create([
            'peer_type'            => $validated['peer_type'],
            'token'                => ($validated['custom_token'] ?? null) ?: SurveyLink::generateToken(),
            'label'                => ($validated['label'] ?? null) ?: null,
            'survey_title'         => ($validated['survey_title'] ?? null) ?: null,
            'form_type'            => $validated['form_type'] ?? 'nominate',
            'visibility_scope'     => $validated['visibility_scope'] ?? 'global',
            'is_active'            => true,
            'show_in_faculty_menu' => $request->boolean('show_in_faculty_menu'),
            'created_by'           => Auth::id(),
            'consent_heading'      => ($validated['consent_heading'] ?? null) ?: null,
            'consent_intro'        => ($validated['consent_intro'] ?? null) ?: null,
            'consent_items'        => ($validated['consent_items'] ?? null) ?: null,
        ]);

        $this->syncFacultyVisibility($link, $validated);

        return back()->with('success', __('survey.link_created'));
    }

    public function updateVisibility(Request $request, SurveyLink $surveyLink)
    {
        $validated = $request->validate([
            'show_in_faculty_menu' => ['nullable', 'boolean'],
            'visibility_scope'     => ['required', Rule::in(['global', 'faculty'])],
            'faculty_ids'          => [
                Rule::requiredIf(fn() => $request->boolean('show_in_faculty_menu') && $request->input('visibility_scope') === 'faculty'),
                'array',
            ],
            'faculty_ids.*'        => ['integer', Rule::exists('faculties', 'id')->where('is_active', true)],
        ]);

        $surveyLink->update([
            'show_in_faculty_menu' => $request->boolean('show_in_faculty_menu'),
            'visibility_scope'     => $validated['visibility_scope'],
        ]);

        $this->syncFacultyVisibility($surveyLink, $validated);

        return back()->with('success', __('survey.link_visibility_updated'));
    }

    public function facultyIndex()
    {
        $user = Auth::user();
        abort_if(!$user || !$user->isFaculty() || !$user->faculty_id, 403);

        $links = SurveyLink::visibleToFaculty((int) $user->faculty_id)
            ->orderBy('peer_type')
            ->orderByDesc('created_at')
            ->get();

        return view('faculty.survey-links.index', compact('links'));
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

    private function syncFacultyVisibility(SurveyLink $surveyLink, array $validated): void
    {
        if (($validated['visibility_scope'] ?? 'global') !== 'faculty') {
            $surveyLink->faculties()->sync([]);
            return;
        }

        $surveyLink->faculties()->sync($validated['faculty_ids'] ?? []);
    }
}
