<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Models\Country;
use App\Models\AcademicJobTitle;
use App\Models\EmployerIndustry;
use App\Models\EmployerPosition;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\Territory;
use App\Rules\InstitutionalEmail;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeerRecordController extends Controller
{
    public function index(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $selectedFacultyIds = $this->filterValues($request, 'faculty_ids', 'faculty_id');
        $selectedBroadSubjectIds = $this->filterValues($request, 'broad_subject_ids', 'broad_subject_id');
        $selectedSpecificSubjectIds = $this->filterValues($request, 'specific_subject_ids', 'specific_subject_id');
        $selectedStatuses = $this->filterValues($request, 'statuses', 'status');
        $selectedCountries = $this->filterValues($request, 'countries', 'country');
        $selectedTerritories = $this->filterValues($request, 'territories', 'territory');

        if ($peerType === 'employer') {
            $selectedBroadSubjectIds = [];
            $selectedSpecificSubjectIds = [];
            $selectedTerritories = [];
        }

        $query = PeerRecord::with(['faculty', 'broadSubject', 'specificSubject'])
            ->where('peer_type', $peerType)
            ->when(!$user->isAdmin(), fn($q) => $q->where('faculty_id', $user->faculty_id))
            ->when($request->year, fn($q) => $q->where('year', $request->year))
            ->when($selectedFacultyIds && $user->isAdmin(), fn($q) => $q->whereIn('faculty_id', $selectedFacultyIds))
            ->when($peerType === 'academic' && $selectedBroadSubjectIds, fn($q) => $q->whereIn('broad_subject_id', $selectedBroadSubjectIds))
            ->when($peerType === 'academic' && $selectedSpecificSubjectIds, fn($q) => $q->whereIn('specific_subject_id', $selectedSpecificSubjectIds))
            ->when($selectedStatuses, fn($q) => $q->whereIn('status', $selectedStatuses))
            ->when($selectedCountries, fn($q) => $q->whereIn('country', $selectedCountries))
            ->when($peerType === 'academic' && $selectedTerritories, fn($q) => $q->whereIn('territory', $selectedTerritories))
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($q2) use ($request) {
                    $q2->where('first_name', 'like', '%'.$request->search.'%')
                       ->orWhere('last_name', 'like', '%'.$request->search.'%')
                       ->orWhere('full_name', 'like', '%'.$request->search.'%')
                       ->orWhere('job_title', 'like', '%'.$request->search.'%')
                       ->orWhere('institution', 'like', '%'.$request->search.'%')
                       ->orWhere('email', 'like', '%'.$request->search.'%')
                       ->orWhere('country', 'like', '%'.$request->search.'%');
                });
            });

        $records = $query->orderByDesc('created_at')->get();

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $positions = EmployerPosition::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $broadSubjects = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::where('is_active', true)
            ->when($selectedBroadSubjectIds, fn($q) => $q->whereIn('broad_subject_id', $selectedBroadSubjectIds))
            ->orderBy('sort_order')->get();
        $allSpecificSubjects = SpecificSubject::where('is_active', true)
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $countryIds = $selectedCountries
            ? $countries->whereIn('name', $selectedCountries)->pluck('id')->all()
            : [];
        $territories = Territory::where('is_active', true)
            ->when($countryIds, fn($q) => $q->whereIn('country_id', $countryIds))
            ->orderBy('country_id')
            ->orderBy('name')
            ->get();
        $allTerritories = Territory::where('is_active', true)
            ->orderBy('country_id')
            ->orderBy('name')
            ->get();

        return view('peer-records.index', compact(
            'records',
            'peerType',
            'faculties',
            'broadSubjects',
            'specificSubjects',
            'allSpecificSubjects',
            'countries',
            'territories',
            'allTerritories',
            'selectedFacultyIds',
            'selectedBroadSubjectIds',
            'selectedSpecificSubjectIds',
            'selectedStatuses',
            'selectedCountries',
            'selectedTerritories'
        ));
    }

    public function create(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $positions = EmployerPosition::where('is_active', true)->orderBy('sort_order')->get();
        $industries = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->get();
        $jobTitles = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->get();
        $broadSubjects = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::where('is_active', true)
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();

        return view('peer-records.create', compact('peerType', 'faculties', 'positions', 'industries', 'jobTitles', 'broadSubjects', 'specificSubjects', 'countries', 'user'));
    }

    public function store(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $data = $this->validatePeerData($request, $peerType, $user);
        $data['created_by'] = $user->id;
        $data['updated_by'] = $user->id;

        if ($user->isFaculty()) {
            $data['faculty_id'] = $user->faculty_id;
        }

        $this->ensureUniquePeerIdentity($data, $peerType);

        $record = PeerRecord::create($data);
        AuditLogService::log('create_peer', 'PeerRecord', $record->id, ['type' => $peerType]);

        return redirect()->route('peer-records.index', $peerType)
            ->with('success', __('peer.created'));
    }

    public function show(string $peerType, PeerRecord $peerRecord)
    {
        $this->validatePeerType($peerType);
        $this->authorizeRecord($peerRecord);

        $peerRecord->load(['faculty', 'broadSubject', 'specificSubject']);

        return view('peer-records.show', compact('peerRecord', 'peerType'));
    }

    public function edit(string $peerType, PeerRecord $peerRecord)
    {
        $this->validatePeerType($peerType);
        $this->authorizeRecord($peerRecord);

        $user = Auth::user();
        if ($user->isFaculty() && $peerRecord->isLocked()) {
            return back()->with('error', __('peer.locked_cannot_edit'));
        }

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $positions = EmployerPosition::where('is_active', true)->orderBy('sort_order')->get();
        $industries = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->get();
        $jobTitles = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->get();
        $broadSubjects = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::where('is_active', true)
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $territories = Territory::where('is_active', true)
            ->orderBy('country_id')
            ->orderBy('name')
            ->get();

        return view('peer-records.edit', compact('peerRecord', 'peerType', 'faculties', 'positions', 'industries', 'jobTitles', 'broadSubjects', 'specificSubjects', 'countries', 'territories', 'user'));
    }

    public function update(Request $request, string $peerType, PeerRecord $peerRecord)
    {
        $this->validatePeerType($peerType);
        $this->authorizeRecord($peerRecord);
        $user = Auth::user();

        if ($user->isFaculty() && $peerRecord->isLocked()) {
            abort(403, __('peer.locked_cannot_edit'));
        }

        $data = $this->validatePeerData($request, $peerType, $user, $peerRecord);
        $data['updated_by'] = $user->id;

        $this->ensureUniquePeerIdentity($data, $peerType, $peerRecord);

        $peerRecord->update($data);
        AuditLogService::log('update_peer', 'PeerRecord', $peerRecord->id);

        return redirect()->route('peer-records.index', $peerType)
            ->with('success', __('peer.updated'));
    }

    public function destroy(string $peerType, PeerRecord $peerRecord)
    {
        $this->validatePeerType($peerType);
        $this->authorizeRecord($peerRecord);
        $user = Auth::user();

        if ($user->isFaculty() && $peerRecord->isLocked()) {
            abort(403, __('peer.locked_cannot_delete'));
        }

        AuditLogService::log('delete_peer', 'PeerRecord', $peerRecord->id);
        $peerRecord->delete();

        return redirect()->route('peer-records.index', $peerType)
            ->with('success', __('peer.deleted'));
    }

    public function createMultiple(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();
        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $positions = EmployerPosition::where('is_active', true)->orderBy('sort_order')->get();
        $industries = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->get();
        $jobTitles = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->get();
        $broadSubjects = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::where('is_active', true)
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $territories = Territory::where('is_active', true)
            ->orderBy('country_id')
            ->orderBy('name')
            ->get();

        return view('peer-records.create-multiple', compact('peerType', 'faculties', 'positions', 'industries', 'jobTitles', 'broadSubjects', 'specificSubjects', 'countries', 'territories', 'user'));
    }

    public function storeMultiple(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $rules = [
            'action' => 'nullable|in:draft,submit',
            'rows' => 'required|array|min:1|max:50',
            'rows.*.year' => 'required|integer|digits:4',
            'rows.*.title' => 'nullable|string|max:50',
            'rows.*.first_name' => 'required|string|max:255',
            'rows.*.last_name' => 'nullable|string|max:255',
            'rows.*.country' => 'nullable|string|max:100',
            'rows.*.email' => ['bail', 'nullable', 'email', 'max:255', new InstitutionalEmail],
            'rows.*.phone' => 'nullable|string|max:50',
            'rows.*.faculty_contact_person' => 'nullable|string|max:255',
        ];

        if ($peerType === 'employer') {
            $rules = array_merge($rules, [
                'rows.*.position'       => 'required|string|max:255',
                'rows.*.position_other' => 'nullable|string|max:255',
                'rows.*.industry'       => 'required|string|max:255',
                'rows.*.industry_other' => 'nullable|string|max:255',
                'rows.*.company'        => 'required|string|max:255',
            ]);
        } else {
            $rules = array_merge($rules, [
                'rows.*.job_title'       => 'required|string|max:255',
                'rows.*.job_title_other' => 'nullable|string|max:255',
                'rows.*.department' => 'nullable|string|max:255',
                'rows.*.institution' => 'required|string|max:255',
                'rows.*.territory' => 'nullable|string|max:100',
                'rows.*.broad_subject_id' => ['required', function ($attribute, $value, $fail) {
                    if ($value === '__other') return;
                    if (!BroadSubject::whereKey($value)->exists()) $fail(__('peer.broad_subject_invalid'));
                }],
                'rows.*.broad_subject_other' => 'nullable|string|max:255',
                'rows.*.specific_subject_id' => ['required', function ($attribute, $value, $fail) {
                    if ($value === '__other') return;
                    if (!SpecificSubject::whereKey($value)->exists()) $fail(__('peer.specific_subject_invalid'));
                }],
                'rows.*.specific_subject_other' => 'nullable|string|max:255',
            ]);
        }

        if ($user->isAdmin()) {
            $rules['rows.*.faculty_id'] = 'required|exists:faculties,id';
        }

        $validated = $request->validate($rules);

        if ($peerType === 'academic') {
            foreach ($validated['rows'] as $i => $row) {
                if (($row['broad_subject_id'] ?? null) === '__other' && empty(trim($row['broad_subject_other'] ?? ''))) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "rows.$i.broad_subject_other" => [__('peer.broad_other_required')],
                    ]);
                }
                if (($row['specific_subject_id'] ?? null) === '__other' && empty(trim($row['specific_subject_other'] ?? ''))) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "rows.$i.specific_subject_other" => [__('peer.specific_other_required')],
                    ]);
                }
            }

            foreach ($validated['rows'] as &$row) {
                if ($row['broad_subject_id'] === '__other') {
                    $row['broad_subject_other'] = trim($row['broad_subject_other'] ?? '');
                    $row['broad_subject_id'] = null;
                    $row['specific_subject_other'] = trim($row['specific_subject_other'] ?? '');
                    $row['specific_subject_id'] = null;
                } elseif ($row['specific_subject_id'] === '__other') {
                    $row['specific_subject_other'] = trim($row['specific_subject_other'] ?? '');
                    $row['specific_subject_id'] = null;
                    $row['broad_subject_other'] = null;
                } else {
                    $row['broad_subject_id'] = (int) $row['broad_subject_id'];
                    $row['broad_subject_other'] = null;
                    $row['specific_subject_other'] = null;
                }
            }
            unset($row);
        }

        $isSubmit = $request->input('action') === 'submit';
        $status   = $isSubmit
            ? ($user->isSuperAdmin() ? 'validated' : 'submitted')
            : 'draft';
        $created = 0;
        $recordsToCreate = [];

        $seenIdentities = [];

        foreach ($validated['rows'] as $index => $row) {
            $recordData = [
                'peer_type' => $peerType,
                'faculty_id' => $user->isFaculty() ? $user->faculty_id : ($row['faculty_id'] ?? null),
                'source_faculty_id' => $user->isFaculty() ? $user->faculty_id : ($row['faculty_id'] ?? null),
                'year' => $row['year'],
                'title' => $row['title'] ?? null,
                'first_name' => $row['first_name'],
                'last_name' => $row['last_name'] ?? null,
                'country' => $row['country'] ?? null,
                'email' => $row['email'] ?? null,
                'phone' => $row['phone'] ?? null,
                'faculty_contact_person' => $row['faculty_contact_person'] ?? null,
                'status' => $status,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ];

            if ($peerType === 'employer') {
                $positionVal = $row['position'] ?? null;
                $positionOther = null;
                if ($positionVal === '__other') {
                    $positionOther = trim($row['position_other'] ?? '');
                    $positionVal = null;
                }
                $industryVal = $row['industry'] ?? null;
                $industryOther = null;
                if ($industryVal === '__other') {
                    $industryOther = trim($row['industry_other'] ?? '');
                    $industryVal = null;
                }
                $recordData = array_merge($recordData, [
                    'position'           => $positionVal,
                    'position_other'     => $positionOther,
                    'industry'           => $industryVal,
                    'industry_other'     => $industryOther,
                    'company'            => $row['company'],
                    'job_title'          => null,
                    'department'         => null,
                    'institution'        => null,
                    'territory'          => null,
                    'broad_subject_id'   => null,
                    'broad_subject_other'=> null,
                    'specific_subject_id'=> null,
                    'specific_subject_other' => null,
                ]);
            } else {
                $jobTitleVal = $row['job_title'] ?? null;
                $jobTitleOther = null;
                if ($jobTitleVal === 'Other') {
                    $jobTitleOther = trim($row['job_title_other'] ?? '');
                    $jobTitleVal = null;
                }
                $recordData = array_merge($recordData, [
                    'job_title'       => $jobTitleVal,
                    'job_title_other' => $jobTitleOther,
                    'department'      => $row['department'] ?? null,
                    'institution'     => $row['institution'],
                    'territory'       => $row['territory'] ?? null,
                    'position'        => null,
                    'position_other'  => null,
                    'company'         => null,
                    'industry'        => null,
                    'industry_other'  => null,
                    'broad_subject_id' => $row['broad_subject_id'],
                    'broad_subject_other' => $row['broad_subject_other'] ?? null,
                    'specific_subject_id' => $row['specific_subject_id'],
                    'specific_subject_other' => $row['specific_subject_other'] ?? null,
                ]);
            }

            $identityKey = $this->peerIdentityKey($recordData);
            if ($identityKey !== null) {
                if (isset($seenIdentities[$identityKey])) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "rows.$index.email" => [__('peer.duplicate_identity_row', [
                            'type' => __('peer.' . $peerType . '_peer'),
                            'name' => $this->peerIdentityName($recordData),
                            'email' => $recordData['email'],
                            'row' => $seenIdentities[$identityKey] + 1,
                        ])],
                    ]);
                }

                $seenIdentities[$identityKey] = $index;
            }

            $this->ensureUniquePeerIdentity($recordData, $peerType, null, "rows.$index.email");
            $recordsToCreate[] = $recordData;
        }

        foreach ($recordsToCreate as $recordData) {
            $record = PeerRecord::create($recordData);
            AuditLogService::log('create_peer', 'PeerRecord', $record->id, ['type' => $peerType, 'bulk' => true, 'status' => $status]);
            $created++;
        }

        $msgKey = $status === 'submitted' ? 'peer.multiple_saved_submitted' : 'peer.multiple_saved_draft';

        return redirect()->route('peer-records.index', $peerType)
            ->with('success', __($msgKey, ['count' => $created]));
    }

    public function bulkDelete(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:peer_records,id',
        ]);

        $records = PeerRecord::whereIn('id', $request->ids)->get();
        $deleted = 0;

        foreach ($records as $record) {
            if ($user->isFaculty() && $record->faculty_id !== $user->faculty_id) continue;
            if ($user->isFaculty() && $record->isLocked()) continue;
            AuditLogService::log('delete_peer', 'PeerRecord', $record->id);
            $record->delete();
            $deleted++;
        }

        return redirect()->route('peer-records.index', $peerType)
            ->with('success', __('peer.bulk_deleted', ['count' => $deleted]));
    }

    public function bulkUpdateStatus(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $allowedStatuses = $user->isFaculty()
            ? 'submitted'
            : 'validated,need_revision,locked,draft,submitted';

        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:peer_records,id',
            'status' => "required|in:{$allowedStatuses}",
        ]);

        $records = PeerRecord::whereIn('id', $request->ids)->get();
        $updated = 0;

        foreach ($records as $record) {
            if ($user->isFaculty() && $record->faculty_id !== $user->faculty_id) continue;
            if ($user->isFaculty() && $record->isLocked()) continue;
            $record->update(['status' => $request->status, 'updated_by' => $user->id]);
            AuditLogService::log('change_peer_status', 'PeerRecord', $record->id, ['status' => $request->status]);
            $updated++;
        }

        return redirect()->route('peer-records.index', $peerType)
            ->with('success', __('peer.bulk_status_updated', ['count' => $updated]));
    }

    public function updateStatus(Request $request, string $peerType, PeerRecord $peerRecord)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        if ($user->isFaculty()) {
            $request->validate(['status' => 'required|in:submitted']);
            $peerRecord->update(['status' => 'submitted', 'updated_by' => $user->id]);
            AuditLogService::log('submit_peer', 'PeerRecord', $peerRecord->id);
        } else {
            $request->validate([
                'status' => 'required|in:validated,need_revision,locked,draft,submitted',
                'revision_note' => 'nullable|string',
            ]);
            $peerRecord->update([
                'status' => $request->status,
                'revision_note' => $request->revision_note,
                'updated_by' => $user->id,
            ]);
            AuditLogService::log('change_peer_status', 'PeerRecord', $peerRecord->id, ['status' => $request->status]);
        }

        return back()->with('success', __('peer.status_updated'));
    }

    private function validatePeerType(string $type): void
    {
        if (!in_array($type, ['academic', 'employer'])) {
            abort(404);
        }
    }

    private function authorizeRecord(PeerRecord $record): void
    {
        $user = Auth::user();
        if ($user->isFaculty() && $record->faculty_id !== $user->faculty_id) {
            abort(403);
        }
    }

    private function filterValues(Request $request, string $arrayKey, ?string $legacyKey = null): array
    {
        $values = $request->input($arrayKey, []);

        if (!is_array($values)) {
            $values = [$values];
        }

        if ($legacyKey && $request->filled($legacyKey)) {
            $values[] = $request->input($legacyKey);
        }

        return array_values(array_unique(array_filter($values, fn($value) => $value !== null && $value !== '')));
    }

    private function validatePeerData(Request $request, string $peerType, $user, ?PeerRecord $existing = null): array
    {
        $baseRules = [
            'year' => 'required|integer|digits:4',
            'peer_type' => 'required|in:academic,employer',
            'title' => 'nullable|string|max:50',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => ['bail', 'nullable', 'email', 'max:255', new InstitutionalEmail],
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'faculty_contact_person' => 'nullable|string|max:255',
        ];

        if ($peerType === 'employer') {
            $typeRules = [
                'position'       => 'required|string|max:255',
                'position_other' => 'required_if:position,Other|nullable|string|max:255',
                'industry'       => 'required|string|max:255',
                'industry_other' => 'required_if:industry,Other|nullable|string|max:255',
                'company'        => 'required|string|max:255',
            ];
        } else {
            $typeRules = [
                'job_title'       => 'required|string|max:255',
                'job_title_other' => 'required_if:job_title,Other|nullable|string|max:255',
                'department' => 'nullable|string|max:255',
                'institution' => 'required|string|max:255',
                'territory' => 'nullable|string|max:100',
                'broad_subject_id' => ['required', function ($attribute, $value, $fail) {
                    if ($value === '__other') {
                        return;
                    }
                    if (!BroadSubject::whereKey($value)->exists()) {
                        $fail(__('peer.broad_subject_invalid'));
                    }
                }],
                'broad_subject_other' => 'required_if:broad_subject_id,__other|nullable|string|max:255',
                'specific_subject_id' => ['required', function ($attribute, $value, $fail) {
                    if ($value === '__other') {
                        return;
                    }
                    if (!SpecificSubject::whereKey($value)->exists()) {
                        $fail('Specific subject tidak valid.');
                    }
                }],
                'specific_subject_other' => 'required_if:specific_subject_id,__other|nullable|string|max:255',
            ];
        }

        $rules = array_merge($baseRules, $typeRules);

        if ($user->isAdmin()) {
            $rules['faculty_id'] = 'required|exists:faculties,id';
            $rules['status'] = 'nullable|in:draft,submitted,need_revision,validated,locked';
            $rules['revision_note'] = 'nullable|string';
        }

        $data = $request->validate($rules);

        $data['source_faculty_id'] = $data['faculty_id'] ?? $user->faculty_id;

        if ($peerType === 'employer') {
            // Resolve position "Other"
            if (($data['position'] ?? '') === 'Other') {
                $data['position_other'] = trim($data['position_other'] ?? '');
                $data['position'] = null;
            } else {
                $data['position_other'] = null;
            }
            // Resolve industry "Other"
            if (($data['industry'] ?? '') === 'Other') {
                $data['industry_other'] = trim($data['industry_other'] ?? '');
                $data['industry'] = null;
            } else {
                $data['industry_other'] = null;
            }
            $data['job_title'] = null;
            $data['job_title_other'] = null;
            $data['department'] = null;
            $data['institution'] = null;
            $data['territory'] = null;
            $data['broad_subject_id'] = null;
            $data['broad_subject_other'] = null;
            $data['specific_subject_id'] = null;
            $data['specific_subject_other'] = null;
        } else {
            // Resolve job_title "Other"
            if (($data['job_title'] ?? '') === 'Other') {
                $data['job_title_other'] = trim($data['job_title_other'] ?? '');
                $data['job_title'] = null;
            } else {
                $data['job_title_other'] = null;
            }
            $data['position'] = null;
            $data['position_other'] = null;
            $data['company'] = null;
            $data['industry'] = null;
            $data['industry_other'] = null;

            if ($data['broad_subject_id'] === '__other') {
                $data['broad_subject_other'] = trim($data['broad_subject_other'] ?? '');
                $data['broad_subject_id'] = null;
                $data['specific_subject_other'] = trim($data['specific_subject_other'] ?? '');
                $data['specific_subject_id'] = null;
            } elseif ($data['specific_subject_id'] === '__other') {
                $data['specific_subject_other'] = trim($data['specific_subject_other'] ?? '');
                $data['specific_subject_id'] = null;
                $data['broad_subject_other'] = null;
            } else {
                $data['broad_subject_id'] = (int) $data['broad_subject_id'];
                $data['broad_subject_other'] = null;
                $data['specific_subject_other'] = null;
            }

            if ($data['specific_subject_id'] !== null && $data['broad_subject_id'] !== null) {
                $specific = SpecificSubject::find($data['specific_subject_id']);
                if (!$specific || $specific->broad_subject_id != $data['broad_subject_id']) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'specific_subject_id' => 'Specific subject tidak sesuai dengan broad subject.',
                    ]);
                }
            }
        }

        if (!isset($data['status'])) {
            $data['status'] = $existing ? $existing->status : 'draft';
        }

        return $data;
    }

    private function ensureUniquePeerIdentity(array $data, string $peerType, ?PeerRecord $ignore = null, string $field = 'email'): void
    {
        if (!$this->hasCompletePeerIdentity($data)) {
            return;
        }

        $query = PeerRecord::query()
            ->where('peer_type', $peerType)
            ->whereRaw('LOWER(TRIM(first_name)) = ?', [$this->normalizeIdentityPart($data['first_name'] ?? '')])
            ->whereRaw("LOWER(TRIM(COALESCE(last_name, ''))) = ?", [$this->normalizeIdentityPart($data['last_name'] ?? '')])
            ->whereRaw('LOWER(TRIM(email)) = ?', [$this->normalizeIdentityPart($data['email'] ?? '')]);

        if ($ignore) {
            $query->whereKeyNot($ignore->getKey());
        }

        if (!$query->exists()) {
            return;
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            $field => [__('peer.duplicate_identity', [
                'type' => __('peer.' . $peerType . '_peer'),
                'name' => $this->peerIdentityName($data),
                'email' => $data['email'],
            ])],
        ]);
    }

    private function hasCompletePeerIdentity(array $data): bool
    {
        return $this->normalizeIdentityPart($data['first_name'] ?? '') !== ''
            && $this->normalizeIdentityPart($data['email'] ?? '') !== '';
    }

    private function peerIdentityKey(array $data): ?string
    {
        if (!$this->hasCompletePeerIdentity($data)) {
            return null;
        }

        return implode('|', [
            $this->normalizeIdentityPart($data['peer_type'] ?? ''),
            $this->normalizeIdentityPart($data['first_name'] ?? ''),
            $this->normalizeIdentityPart($data['last_name'] ?? ''),
            $this->normalizeIdentityPart($data['email'] ?? ''),
        ]);
    }

    private function peerIdentityName(array $data): string
    {
        return trim(implode(' ', array_filter([
            trim((string) ($data['first_name'] ?? '')),
            trim((string) ($data['last_name'] ?? '')),
        ], fn($value) => $value !== '')));
    }

    private function normalizeIdentityPart(?string $value): string
    {
        return mb_strtolower(trim((string) $value));
    }

}
