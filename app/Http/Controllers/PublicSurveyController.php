<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\SurveyLink;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PublicSurveyController extends Controller
{
    public function show(string $token)
    {
        $link = SurveyLink::where('token', $token)->where('is_active', true)->firstOrFail();

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $broadSubjects    = collect();
        $specificSubjects = collect();

        if ($link->peer_type === 'academic') {
            $broadSubjects = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
            $specificSubjects = SpecificSubject::where('is_active', true)
                ->orderBy('broad_subject_id')
                ->orderBy('sort_order')
                ->get();
        }

        return view('public.survey-form', [
            'peerType'        => $link->peer_type,
            'token'           => $token,
            'faculties'       => $faculties,
            'broadSubjects'   => $broadSubjects,
            'specificSubjects'=> $specificSubjects,
        ]);
    }

    public function store(Request $request, string $token)
    {
        $link = SurveyLink::where('token', $token)->where('is_active', true)->firstOrFail();
        $peerType = $link->peer_type;

        $commonRules = [
            'consent'        => 'required|accepted',
            'submitter_name' => 'required|string|max:255',
            'submitter_email'=> 'required|email|max:255',
            'faculty_id'     => 'required|exists:faculties,id',
            'title'          => 'nullable|string|max:50',
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'nullable|string|max:255',
            'email'          => 'nullable|email|max:255',
            'country'        => 'nullable|string|max:100',
            'phone'          => 'nullable|string|max:50',
        ];

        if ($peerType === 'employer') {
            $rules = array_merge($commonRules, [
                'position' => 'required|string|max:255',
                'industry' => 'required|string|max:255',
                'company'  => 'required|string|max:255',
            ]);
        } else {
            $rules = array_merge($commonRules, [
                'job_title'              => 'required|string|max:255',
                'department'             => 'nullable|string|max:255',
                'institution'            => 'required|string|max:255',
                'territory'              => 'nullable|string|max:100',
                'broad_subject_id'       => ['required', function ($attr, $value, $fail) {
                    if ($value === '__other') return;
                    if (!BroadSubject::whereKey($value)->exists()) $fail('Broad subject tidak valid.');
                }],
                'broad_subject_other'    => 'required_if:broad_subject_id,__other|nullable|string|max:255',
                'specific_subject_id'    => ['required', function ($attr, $value, $fail) {
                    if ($value === '__other') return;
                    if (!SpecificSubject::whereKey($value)->exists()) $fail('Specific subject tidak valid.');
                }],
                'specific_subject_other' => 'required_if:specific_subject_id,__other|nullable|string|max:255',
            ]);
        }

        $validated = $request->validate($rules, [
            'consent.required' => 'Anda harus menyetujui pernyataan persetujuan untuk melanjutkan.',
            'consent.accepted'  => 'Anda harus menyetujui pernyataan persetujuan untuk melanjutkan.',
        ]);

        if ($peerType === 'employer') {
            PeerRecord::create([
                'faculty_id'    => $validated['faculty_id'],
                'source_faculty_id' => $validated['faculty_id'],
                'year'          => (int) date('Y'),
                'peer_type'     => 'employer',
                'title'         => $validated['title'] ?? null,
                'first_name'    => $validated['first_name'],
                'last_name'     => $validated['last_name'] ?? null,
                'position'      => $validated['position'],
                'industry'      => $validated['industry'],
                'company'       => $validated['company'],
                'country'       => $validated['country'] ?? null,
                'email'         => $validated['email'] ?? null,
                'phone'         => $validated['phone'] ?? null,
                'status'        => 'submitted',
                'submitter_name' => $validated['submitter_name'],
                'submitter_email'=> $validated['submitter_email'],
                'created_by'    => null,
                'updated_by'    => null,
            ]);
        } else {
            $broadSubjectId       = $validated['broad_subject_id'];
            $specificSubjectId    = $validated['specific_subject_id'];
            $broadSubjectOther    = null;
            $specificSubjectOther = null;

            if ($broadSubjectId === '__other') {
                $broadSubjectOther    = trim($validated['broad_subject_other'] ?? '');
                $broadSubjectId       = null;
                $specificSubjectOther = trim($validated['specific_subject_other'] ?? '');
                $specificSubjectId    = null;
            } elseif ($specificSubjectId === '__other') {
                $specificSubjectOther = trim($validated['specific_subject_other'] ?? '');
                $specificSubjectId    = null;
                $broadSubjectId       = (int) $broadSubjectId;
            } else {
                $broadSubjectId    = (int) $broadSubjectId;
                $specificSubjectId = (int) $specificSubjectId;

                $specific = SpecificSubject::find($specificSubjectId);
                if (!$specific || $specific->broad_subject_id != $broadSubjectId) {
                    throw ValidationException::withMessages([
                        'specific_subject_id' => 'Specific subject tidak sesuai dengan broad subject.',
                    ]);
                }
            }

            PeerRecord::create([
                'faculty_id'             => $validated['faculty_id'],
                'source_faculty_id'      => $validated['faculty_id'],
                'year'                   => (int) date('Y'),
                'peer_type'              => 'academic',
                'title'                  => $validated['title'] ?? null,
                'first_name'             => $validated['first_name'],
                'last_name'              => $validated['last_name'] ?? null,
                'job_title'              => $validated['job_title'],
                'department'             => $validated['department'] ?? null,
                'institution'            => $validated['institution'],
                'broad_subject_id'       => $broadSubjectId,
                'broad_subject_other'    => $broadSubjectOther,
                'specific_subject_id'    => $specificSubjectId,
                'specific_subject_other' => $specificSubjectOther,
                'email'                  => $validated['email'] ?? null,
                'country'                => $validated['country'] ?? null,
                'territory'              => $validated['territory'] ?? null,
                'phone'                  => $validated['phone'] ?? null,
                'status'                 => 'submitted',
                'submitter_name'         => $validated['submitter_name'],
                'submitter_email'        => $validated['submitter_email'],
                'created_by'             => null,
                'updated_by'             => null,
            ]);
        }

        return redirect()->route('public.survey.success');
    }
}
