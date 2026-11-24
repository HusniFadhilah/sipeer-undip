<?php

namespace App\Http\Controllers;

use App\Models\AcademicJobTitle;
use App\Models\BroadSubject;
use App\Models\Country;
use App\Models\EmployerIndustry;
use App\Models\EmployerPosition;
use App\Models\Faculty;
use App\Models\ImportColumnSetting;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\SurveyLink;
use App\Rules\BannedEmailKeyword;
use App\Rules\InstitutionalEmail;
use App\Services\ImportSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PublicSurveyController extends Controller
{
    public function show(string $token)
    {
        $link = SurveyLink::where('token', $token)->where('is_active', true)->firstOrFail();
        $this->ensureModeEnabled($link);

        $faculties        = $this->facultiesForLink($link);
        $broadSubjects    = collect();
        $specificSubjects = collect();
        $jobTitles        = collect();
        $positions        = collect();
        $industries       = collect();

        if ($link->peer_type === 'academic') {
            $broadSubjects = BroadSubject::ofType('academic')->where('is_active', true)->orderBy('sort_order')->get();
            $specificSubjects = SpecificSubject::ofType('academic')->where('is_active', true)
                ->orderBy('broad_subject_id')
                ->orderBy('sort_order')
                ->get();
            $jobTitles = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->get();
        } else {
            $positions  = EmployerPosition::where('is_active', true)->orderBy('sort_order')->get();
            $industries = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->get();
        }

        $countries = Country::where('is_active', true)->orderBy('name')->get();

        $formType = $link->form_type ?? 'nominate';
        $reqMap = ImportColumnSetting::requiredMap(
            ImportColumnSetting::contextFor($link->peer_type, $formType === 'self' ? 'survey_self' : 'survey_nomination')
        );

        return view('public.survey-form', [
            'peerType'        => $link->peer_type,
            'token'           => $token,
            'surveyTitle'     => $link->survey_title,
            'formType'        => $formType,
            'faculties'       => $faculties,
            'broadSubjects'   => $broadSubjects,
            'specificSubjects'=> $specificSubjects,
            'jobTitles'       => $jobTitles,
            'positions'       => $positions,
            'industries'      => $industries,
            'countries'       => $countries,
            'consentHeading'  => $link->consent_heading,
            'consentIntro'    => $link->consent_intro,
            'consentItems'    => $link->consentItemsArray(),
            'reqMap'          => $reqMap,
        ]);
    }

    public function store(Request $request, string $token)
    {
        $link     = SurveyLink::where('token', $token)->where('is_active', true)->firstOrFail();
        $this->ensureModeEnabled($link);
        $peerType = $link->peer_type;
        $formType = $link->form_type ?? 'nominate';
        $isSelf   = $formType === 'self';

        $this->sanitizePlainTextInputs($request, [
            'title', 'first_name', 'last_name', 'submitter_first_name', 'submitter_last_name',
            'country', 'phone', 'position', 'position_other', 'industry', 'industry_other', 'company',
            'job_title', 'job_title_other', 'department', 'institution', 'territory',
            'broad_subject_other', 'specific_subject_other',
        ]);

        $reqMap = ImportColumnSetting::requiredMap(
            ImportColumnSetting::contextFor($peerType, $isSelf ? 'survey_self' : 'survey_nomination')
        );
        $r = fn(string $key): string => ($reqMap[$key] ?? true) ? 'required' : 'nullable';

        $commonRules = [
            'consent'    => 'required|accepted',
            'faculty_id' => ['bail', 'required', 'integer', Rule::exists('faculties', 'id')->where('is_active', true)],
            'title'      => $r('title').'|string|max:255',
            'first_name' => $r('first_name').'|string|max:255',
            'last_name'  => $r('last_name').'|string|max:255',
            'email'      => ['bail', $r('email'), 'string', 'email:rfc', 'max:255', new InstitutionalEmail($peerType), new BannedEmailKeyword($peerType)],
            'country'    => ['bail', $r('country'), 'string', 'max:100', Rule::in(Country::where('is_active', true)->pluck('name')->all())],
            'phone'      => [$r('phone'), 'string', 'max:20', 'regex:/^\+?[0-9]{5,20}$/'],
        ];

        if (!$isSelf) {
            $commonRules['submitter_first_name'] = 'required|string|max:255';
            $commonRules['submitter_last_name']  = 'required|string|max:255';
            $commonRules['submitter_email']      = 'required|string|email:rfc|max:255';
        }

        if ($peerType === 'employer') {
            $allowedPositions = EmployerPosition::where('is_active', true)->pluck('name')->push('Other')->all();
            $allowedIndustries = EmployerIndustry::where('is_active', true)->pluck('name')->push('Other')->all();
            $rules = array_merge($commonRules, [
                'position'       => [$r('position'), 'string', 'max:255', Rule::in($allowedPositions)],
                'position_other' => 'required_if:position,Other|nullable|string|max:255',
                'industry'       => [$r('industry'), 'string', 'max:255', Rule::in($allowedIndustries)],
                'industry_other' => 'required_if:industry,Other|nullable|string|max:255',
                'company'        => $r('company').'|string|max:255',
            ]);
        } else {
            $allowedJobTitles = AcademicJobTitle::where('is_active', true)->pluck('name')->push('Other')->all();
            $rules = array_merge($commonRules, [
                'job_title'              => [$r('job_title'), 'string', 'max:255', Rule::in($allowedJobTitles)],
                'job_title_other'        => 'required_if:job_title,Other|nullable|string|max:255',
                'department'             => $r('department').'|string|max:255',
                'institution'            => $r('institution').'|string|max:255',
                'territory'              => $r('territory').'|string|max:100',
                'broad_subject_id'       => [
                    'bail',
                    ($reqMap['broad_subject'] ?? true) ? 'required' : 'nullable',
                    'string',
                    function ($attr, $value, $fail) {
                        if (!$value || $value === '__other') return;
                        if (!BroadSubject::ofType('academic')->where('is_active', true)->whereKey($value)->exists()) $fail('Broad subject tidak valid.');
                    },
                ],
                'broad_subject_other'    => 'required_if:broad_subject_id,__other|nullable|string|max:255',
                'specific_subject_id'    => [
                    'bail',
                    ($reqMap['specific_subject'] ?? true) ? 'required' : 'nullable',
                    'string',
                    function ($attr, $value, $fail) {
                        if (!$value || $value === '__other') return;
                        if (!SpecificSubject::ofType('academic')->where('is_active', true)->whereKey($value)->exists()) $fail('Specific subject tidak valid.');
                    },
                ],
                'specific_subject_other' => 'required_if:specific_subject_id,__other|nullable|string|max:255',
            ]);
        }

        $validated = $request->validate($rules, [
            'consent.required' => 'Anda harus menyetujui pernyataan persetujuan untuk melanjutkan.',
            'consent.accepted'  => 'Anda harus menyetujui pernyataan persetujuan untuk melanjutkan.',
        ]);

        $this->ensureFacultyAllowedForLink($link, (int) $validated['faculty_id']);

        $submitterName  = $isSelf
            ? trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''))
            : trim(($validated['submitter_first_name'] ?? '') . ' ' . ($validated['submitter_last_name'] ?? ''));
        $submitterEmail = $isSelf
            ? ($validated['email'] ?? null)
            : ($validated['submitter_email'] ?? null);

        if ($peerType === 'employer') {
            $positionVal   = $validated['position'] ?? null;
            $positionOther = null;
            if ($positionVal === 'Other') {
                $positionOther = trim($validated['position_other'] ?? '');
                $positionVal   = null;
            }
            $industryVal   = $validated['industry'] ?? null;
            $industryOther = null;
            if ($industryVal === 'Other') {
                $industryOther = trim($validated['industry_other'] ?? '');
                $industryVal   = null;
            }

            $recordData = [
                'faculty_id'       => $validated['faculty_id'],
                'source_faculty_id'=> $validated['faculty_id'],
                'year'             => (int) date('Y'),
                'peer_type'        => 'employer',
                'title'            => $validated['title'] ?? null,
                'first_name'       => $validated['first_name'] ?? null,
                'last_name'        => $validated['last_name'] ?? null,
                'position'         => $positionVal,
                'position_other'   => $positionOther,
                'industry'         => $industryVal,
                'industry_other'   => $industryOther,
                'company'          => $validated['company'] ?? null,
                'country'          => $validated['country'] ?? null,
                'email'            => $validated['email'] ?? null,
                'phone'            => $validated['phone'] ?? null,
                'status'           => 'submitted',
                'submitter_name'   => $submitterName,
                'submitter_email'  => $submitterEmail,
                'data_source'      => $isSelf ? 'survey_self' : 'survey_nomination',
                'created_by'       => null,
                'updated_by'       => null,
            ];

            $this->ensureUniquePeerEmail($recordData, 'employer');
            $this->ensureUniquePeerIdentity($recordData, 'employer');

            PeerRecord::create($recordData);
        } else {
            $broadSubjectId       = $validated['broad_subject_id'] ?? null;
            $specificSubjectId    = $validated['specific_subject_id'] ?? null;
            $broadSubjectOther    = null;
            $specificSubjectOther = null;

            if ($broadSubjectId === '__other') {
                $broadSubjectOther    = trim($validated['broad_subject_other'] ?? '');
                $broadSubjectId       = null;
                $specificSubjectOther = trim($validated['specific_subject_other'] ?? '');
                $specificSubjectId    = null;
            } elseif ($specificSubjectId === '__other') {
                if (!$broadSubjectId) {
                    throw ValidationException::withMessages([
                        'broad_subject_id' => 'Pilih broad subject yang valid terlebih dahulu.',
                    ]);
                }
                $specificSubjectOther = trim($validated['specific_subject_other'] ?? '');
                $specificSubjectId    = null;
                $broadSubjectId       = (int) $broadSubjectId;
            } elseif ($specificSubjectId) {
                $specific = SpecificSubject::ofType('academic')
                    ->where('is_active', true)
                    ->whereKey($specificSubjectId)
                    ->first();
                if (!$broadSubjectId || !$specific || (int) $specific->broad_subject_id !== (int) $broadSubjectId) {
                    throw ValidationException::withMessages([
                        'specific_subject_id' => 'Specific subject tidak sesuai dengan broad subject.',
                    ]);
                }
                $broadSubjectId    = (int) $broadSubjectId;
                $specificSubjectId = (int) $specificSubjectId;
            }

            $jobTitleVal   = $validated['job_title'] ?? null;
            $jobTitleOther = null;
            if ($jobTitleVal === 'Other') {
                $jobTitleOther = trim($validated['job_title_other'] ?? '');
                $jobTitleVal   = null;
            }

            $recordData = [
                'faculty_id'             => $validated['faculty_id'],
                'source_faculty_id'      => $validated['faculty_id'],
                'year'                   => (int) date('Y'),
                'peer_type'              => 'academic',
                'title'                  => $validated['title'] ?? null,
                'first_name'             => $validated['first_name'] ?? null,
                'last_name'              => $validated['last_name'] ?? null,
                'job_title'              => $jobTitleVal,
                'job_title_other'        => $jobTitleOther,
                'department'             => $validated['department'] ?? null,
                'institution'            => $validated['institution'] ?? null,
                'broad_subject_id'       => $broadSubjectId,
                'broad_subject_other'    => $broadSubjectOther,
                'specific_subject_id'    => $specificSubjectId,
                'specific_subject_other' => $specificSubjectOther,
                'email'                  => $validated['email'] ?? null,
                'country'                => $validated['country'] ?? null,
                'territory'              => $validated['territory'] ?? null,
                'phone'                  => $validated['phone'] ?? null,
                'status'                 => 'submitted',
                'submitter_name'         => $submitterName,
                'submitter_email'        => $submitterEmail,
                'data_source'            => $isSelf ? 'survey_self' : 'survey_nomination',
                'created_by'             => null,
                'updated_by'             => null,
            ];

            $this->ensureUniquePeerEmail($recordData, 'academic');
            $this->ensureUniquePeerIdentity($recordData, 'academic');

            PeerRecord::create($recordData);
        }

        return redirect()->route('public.survey.success')
            ->with('survey_token', $token)
            ->with('survey_peer_type', $peerType)
            ->with('survey_is_self', $isSelf);
    }

    public function showByType(string $peerType)
    {
        $link = $this->firstEnabledLink($peerType);

        $faculties        = $this->facultiesForLink($link);
        $broadSubjects    = $specificSubjects = $jobTitles = $positions = $industries = collect();

        if ($peerType === 'academic') {
            $broadSubjects    = BroadSubject::ofType('academic')->where('is_active', true)->orderBy('sort_order')->get();
            $specificSubjects = SpecificSubject::ofType('academic')->where('is_active', true)->orderBy('broad_subject_id')->orderBy('sort_order')->get();
            $jobTitles        = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->get();
        } else {
            $positions  = EmployerPosition::where('is_active', true)->orderBy('sort_order')->get();
            $industries = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->get();
        }

        $countries = Country::where('is_active', true)->orderBy('name')->get();

        return view('public.survey-form', [
            'peerType'         => $peerType,
            'token'            => $link->token,
            'surveyTitle'      => $link->survey_title,
            'formType'         => $link->form_type ?? 'nominate',
            'formAction'       => route('public.survey.by-type.store', $peerType),
            'faculties'        => $faculties,
            'broadSubjects'    => $broadSubjects,
            'specificSubjects' => $specificSubjects,
            'jobTitles'        => $jobTitles,
            'positions'        => $positions,
            'industries'       => $industries,
            'countries'        => $countries,
            'consentHeading'   => $link->consent_heading,
            'consentIntro'     => $link->consent_intro,
            'consentItems'     => $link->consentItemsArray(),
        ]);
    }

    public function storeByType(Request $request, string $peerType)
    {
        $link = $this->firstEnabledLink($peerType);

        return $this->store($request, $link->token);
    }

    private function firstEnabledLink(string $peerType): SurveyLink
    {
        $links = SurveyLink::where('peer_type', $peerType)
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $link = $links->first(function (SurveyLink $link) {
            $formType = $link->form_type ?? 'nominate';
            $modeKey = "survey_{$link->peer_type}_" . ($formType === 'self' ? 'self' : 'nomination');
            return ImportSettingService::isEnabled($modeKey);
        });

        abort_if(!$link, 404);

        return $link;
    }

    private function ensureModeEnabled(SurveyLink $link): void
    {
        $formType = $link->form_type ?? 'nominate';
        $modeKey = "survey_{$link->peer_type}_" . ($formType === 'self' ? 'self' : 'nomination');

        abort_if(!ImportSettingService::isEnabled($modeKey), 404);
    }

    private function facultiesForLink(SurveyLink $link): Collection
    {
        $query = Faculty::where('is_active', true)->orderBy('name');

        if ($link->restrictsToSelectedFaculties()) {
            $facultyIds = $link->faculties()->pluck('faculties.id');
            if ($facultyIds->isNotEmpty()) {
                $query->whereIn('id', $facultyIds);
            }
        }

        return $query->get();
    }

    private function ensureFacultyAllowedForLink(SurveyLink $link, int $facultyId): void
    {
        if (!$link->restrictsToSelectedFaculties()) {
            return;
        }

        $allowedFacultyIds = $link->faculties()->pluck('faculties.id');
        if ($allowedFacultyIds->isEmpty() || $allowedFacultyIds->contains($facultyId)) {
            return;
        }

        throw ValidationException::withMessages([
            'faculty_id' => __('survey.faculty_not_allowed'),
        ]);
    }

    private function ensureUniquePeerIdentity(array $data, string $peerType): void
    {
        if ($this->normalizeIdentityPart($data['first_name'] ?? '') === ''
            || $this->normalizeIdentityPart($data['email'] ?? '') === '') {
            return;
        }

        $conflict = app(\App\Services\PeerDuplicateChecker::class)->findConflictingIdentity(
            $peerType,
            $data['first_name'] ?? '',
            $data['last_name'] ?? null,
            $data['email'] ?? '',
            isset($data['year']) ? (int) $data['year'] : null
        );

        if (!$conflict) {
            return;
        }

        throw ValidationException::withMessages([
            'email' => [__('peer.duplicate_identity', [
                'type' => __('peer.' . $conflict->peer_type . '_peer'),
                'name' => trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')),
                'email' => $data['email'],
            ])],
        ]);
    }

    private function ensureUniquePeerEmail(array $data, string $peerType): void
    {
        if ($this->normalizeIdentityPart($data['email'] ?? '') === '') {
            return;
        }

        $conflict = app(\App\Services\PeerDuplicateChecker::class)->findConflictingEmail(
            $peerType,
            $data['email'] ?? '',
            isset($data['year']) ? (int) $data['year'] : null
        );

        if (!$conflict) {
            return;
        }

        throw ValidationException::withMessages([
            'email' => [__('peer.duplicate_email', [
                'type' => __('peer.' . $conflict->peer_type . '_peer'),
                'email' => $data['email'],
            ])],
        ]);
    }

    private function normalizeIdentityPart(?string $value): string
    {
        return mb_strtolower(trim((string) $value));
    }

    private function sanitizePlainTextInputs(Request $request, array $fields): void
    {
        $sanitized = [];
        foreach ($fields as $field) {
            $value = $request->input($field);
            if (! is_string($value)) {
                continue;
            }

            $value = strip_tags($value);
            $sanitized[$field] = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value) ?? $value;
        }

        $request->merge($sanitized);
    }
}
