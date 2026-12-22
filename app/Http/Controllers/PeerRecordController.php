<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Models\Country;
use App\Models\AcademicJobTitle;
use App\Models\EmployerIndustry;
use App\Models\EmployerPosition;
use App\Models\Faculty;
use App\Models\ImportColumnSetting;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\Territory;
use App\Rules\BannedEmailKeyword;
use App\Rules\InstitutionalEmail;
use App\Services\AuditLogService;
use App\Services\ImportSettingService;
use App\Services\PeerDuplicateChecker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeerRecordController extends Controller
{
    private ?PeerDuplicateChecker $duplicateChecker = null;

    public function index(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $selectedFacultyIds = $this->filterValues($request, 'faculty_ids', 'faculty_id');
        $selectedBroadSubjectIds = $this->filterValues($request, 'broad_subject_ids', 'broad_subject_id');
        $selectedSpecificSubjectIds = $this->filterValues($request, 'specific_subject_ids', 'specific_subject_id');
        $selectedStatuses = $this->filterValues($request, 'statuses', 'status');
        $selectedDataSource = in_array($request->input('data_source'), PeerRecord::DATA_SOURCES, true)
            ? $request->input('data_source')
            : '';
        $selectedCountries = $this->filterValues($request, 'countries', 'country');
        $selectedTerritories = $this->filterValues($request, 'territories', 'territory');

        if ($peerType === 'employer') {
            $selectedTerritories = [];
        }

        $recordsCount = $this->peerRecordIndexQuery($request, $peerType, $user)->count();
        $records = collect();

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $positions = EmployerPosition::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $broadSubjects = BroadSubject::ofType($peerType)->where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::ofType($peerType)->where('is_active', true)
            ->when($selectedBroadSubjectIds, fn($q) => $q->whereIn('broad_subject_id', $selectedBroadSubjectIds))
            ->orderBy('sort_order')->get();
        $allSpecificSubjects = SpecificSubject::ofType($peerType)->where('is_active', true)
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
            'recordsCount',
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
            'selectedDataSource',
            'selectedCountries',
            'selectedTerritories'
        ));
    }

    public function datatable(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $baseQuery = $this->peerRecordIndexQuery($request, $peerType, $user)
            ->with(['faculty', 'broadSubject', 'specificSubject', 'createdBy', 'updatedBy']);

        $recordsTotal = (clone $baseQuery)->count();
        $filteredQuery = clone $baseQuery;

        $this->applyDataTableSearch($filteredQuery, $request, $peerType);

        $recordsFiltered = (clone $filteredQuery)->count();

        $this->applyDataTableOrder($filteredQuery, $request, $peerType);

        $start = max((int) $request->input('start', 0), 0);
        $length = (int) $request->input('length', 25);
        $length = $length > 0 ? min($length, 5000) : 25;

        $records = $filteredQuery
            ->skip($start)
            ->take($length)
            ->get();

        // Resolve multi-subject names once per page instead of one query per cell.
        $subjectNames = [
            BroadSubject::class => $this->subjectNameMap(BroadSubject::class, $records->pluck('broad_subject_ids')),
            SpecificSubject::class => $this->subjectNameMap(SpecificSubject::class, $records->pluck('specific_subject_ids')),
        ];

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $records->map(fn(PeerRecord $record) => $this->peerRecordDataTableRow($record, $peerType, $user, $subjectNames))->all(),
        ]);
    }

    public function create(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $this->ensureFeatureEnabled("internal_{$peerType}_manual");
        $user = Auth::user();

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $positions = EmployerPosition::where('is_active', true)->orderBy('sort_order')->get();
        $industries = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->get();
        $jobTitles = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->get();
        $broadSubjects = BroadSubject::ofType($peerType)->where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::ofType($peerType)->where('is_active', true)
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $reqMap = ImportColumnSetting::requiredMap(ImportColumnSetting::contextFor($peerType, 'internal'));
        $multiMap = ImportColumnSetting::multipleMap(ImportColumnSetting::contextFor($peerType, 'internal'));

        return view('peer-records.create', compact('peerType', 'faculties', 'positions', 'industries', 'jobTitles', 'broadSubjects', 'specificSubjects', 'countries', 'user', 'reqMap', 'multiMap'));
    }

    public function store(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $this->ensureFeatureEnabled("internal_{$peerType}_manual");
        $user = Auth::user();

        $data = $this->validatePeerData($request, $peerType, $user);
        $data['created_by'] = $user->id;
        $data['updated_by'] = $user->id;
        $data['data_source'] = 'web_manual';

        if ($user->isFaculty()) {
            $data['faculty_id'] = $user->faculty_id;
        }

        $this->ensureUniquePeerEmail($data, $peerType);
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
        $broadSubjects = BroadSubject::ofType($peerType)->where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::ofType($peerType)->where('is_active', true)
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $territories = Territory::where('is_active', true)
            ->orderBy('country_id')
            ->orderBy('name')
            ->get();
        $reqMap = ImportColumnSetting::requiredMap(ImportColumnSetting::contextFor($peerType, 'internal'));
        $multiMap = ImportColumnSetting::multipleMap(ImportColumnSetting::contextFor($peerType, 'internal'));

        return view('peer-records.edit', compact('peerRecord', 'peerType', 'faculties', 'positions', 'industries', 'jobTitles', 'broadSubjects', 'specificSubjects', 'countries', 'territories', 'user', 'reqMap', 'multiMap'));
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

        // A faculty edit is the resubmission step for a record returned for revision.
        if ($user->isFaculty() && $peerRecord->status === 'need_revision') {
            $data['status'] = 'submitted';
        }

        $this->ensureUniquePeerEmail($data, $peerType, $peerRecord);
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
        $this->ensureFeatureEnabled("internal_{$peerType}_multiple");
        $user = Auth::user();
        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $positions = EmployerPosition::where('is_active', true)->orderBy('sort_order')->get();
        $industries = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->get();
        $jobTitles = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->get();
        $broadSubjects = BroadSubject::ofType($peerType)->where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::ofType($peerType)->where('is_active', true)
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $territories = Territory::where('is_active', true)
            ->orderBy('country_id')
            ->orderBy('name')
            ->get();
        $reqMap = ImportColumnSetting::requiredMap(ImportColumnSetting::contextFor($peerType, 'internal'));

        return view('peer-records.create-multiple', compact('peerType', 'faculties', 'positions', 'industries', 'jobTitles', 'broadSubjects', 'specificSubjects', 'countries', 'territories', 'user', 'reqMap'));
    }

    public function storeMultiple(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $this->ensureFeatureEnabled("internal_{$peerType}_multiple");
        $user = Auth::user();

        $reqMap = ImportColumnSetting::requiredMap(
            ImportColumnSetting::contextFor($peerType, 'internal')
        );
        $r = fn(string $key): string => ($reqMap[$key] ?? true) ? 'required' : 'nullable';

        $rules = [
            'action'                        => 'nullable|in:draft,submit',
            'rows'                          => 'required|array|min:1|max:50',
            'rows.*.year'                   => 'required|integer|digits:4',
            'rows.*.title'                  => $r('title') . '|string|max:255',
            'rows.*.first_name'             => $r('first_name') . '|string|max:255',
            'rows.*.last_name'              => $r('last_name') . '|string|max:255',
            'rows.*.country'                => $r('country') . '|string|max:100',
            'rows.*.email'                  => ['bail', $r('email'), 'email', 'max:255', new InstitutionalEmail($peerType), new BannedEmailKeyword($peerType)],
            'rows.*.phone'                  => [$r('phone'), 'string', 'max:20', 'regex:/^\+?[0-9]{5,20}$/'],
            'rows.*.faculty_contact_person' => $r('faculty_contact_person') . '|string|max:255',
            'rows.*.broad_subject_id'       => [
                ($reqMap['broad_subject'] ?? true) ? 'required' : 'nullable',
                function ($attribute, $value, $fail) use ($peerType) {
                    if (!$value || $value === '__other') return;
                    if (!BroadSubject::whereKey($value)->ofType($peerType)->exists()) $fail(__('peer.broad_subject_invalid'));
                },
            ],
            'rows.*.broad_subject_other'    => 'nullable|string|max:255',
            'rows.*.specific_subject_id'    => [
                ($reqMap['specific_subject'] ?? true) ? 'required' : 'nullable',
                function ($attribute, $value, $fail) use ($peerType) {
                    if (!$value || $value === '__other') return;
                    if (!SpecificSubject::whereKey($value)->ofType($peerType)->exists()) $fail(__('peer.specific_subject_invalid'));
                },
            ],
            'rows.*.specific_subject_other' => 'nullable|string|max:255',
        ];

        if ($peerType === 'employer') {
            $rules = array_merge($rules, [
                'rows.*.position'       => $r('position') . '|string|max:255',
                'rows.*.position_other' => 'nullable|string|max:255',
                'rows.*.industry'       => $r('industry') . '|string|max:255',
                'rows.*.industry_other' => 'nullable|string|max:255',
                'rows.*.company'        => $r('company') . '|string|max:255',
            ]);
        } else {
            $rules = array_merge($rules, [
                'rows.*.job_title'             => $r('job_title') . '|string|max:255',
                'rows.*.job_title_other'       => 'nullable|string|max:255',
                'rows.*.department'            => $r('department') . '|string|max:255',
                'rows.*.institution'           => $r('institution') . '|string|max:255',
                'rows.*.territory'             => $r('territory') . '|string|max:100',
            ]);
        }

        if ($user->isAdmin()) {
            $rules['rows.*.faculty_id'] = 'required|exists:faculties,id';
        }

        $validated = $request->validate($rules, [], $this->rowAttributes($rules, $request));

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

        $isSubmit = $request->input('action') === 'submit';
        $status   = $isSubmit
            ? ($user->isSuperAdmin() ? 'validated' : 'submitted')
            : 'draft';
        $created = 0;
        $recordsToCreate = [];

        $seenEmails = [];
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
                'data_source' => 'web_manual',
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ];

            if ($peerType === 'employer') {
                $positionVal = $row['position'] ?? null;
                $positionOther = null;
                if ($positionVal === 'Other') {
                    $positionOther = trim($row['position_other'] ?? '');
                    $positionVal = null;
                }
                $industryVal = $row['industry'] ?? null;
                $industryOther = null;
                if ($industryVal === 'Other') {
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
                    'broad_subject_id'   => $row['broad_subject_id'],
                    'broad_subject_other' => $row['broad_subject_other'] ?? null,
                    'specific_subject_id' => $row['specific_subject_id'],
                    'specific_subject_other' => $row['specific_subject_other'] ?? null,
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
                $identityConflict = $this->findConflictingBatchEntry(
                    $seenIdentities[$identityKey] ?? [],
                    (int) $recordData['year']
                );
                if ($identityConflict !== null) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "rows.$index.email" => [__('peer.duplicate_identity_row', [
                            'type' => __('peer.' . $peerType . '_peer'),
                            'name' => $this->peerIdentityName($recordData),
                            'email' => $recordData['email'],
                            'row' => $identityConflict['row'] + 1,
                        ])],
                    ]);
                }

                $seenIdentities[$identityKey][] = ['row' => $index, 'year' => (int) $recordData['year']];
            }

            $emailKey = $this->peerEmailKey($recordData, $peerType);
            if ($emailKey !== null) {
                if ($this->findConflictingBatchEntry($seenEmails[$emailKey] ?? [], (int) $recordData['year']) !== null) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "rows.$index.email" => [__('peer.duplicate_email_row', [
                            'email' => $recordData['email'],
                        ])],
                    ]);
                }

                $seenEmails[$emailKey][] = ['row' => $index, 'year' => (int) $recordData['year']];
            }

            $this->ensureUniquePeerEmail($recordData, $peerType, null, "rows.$index.email");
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

    public function editMultiple(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $this->ensureFeatureEnabled("internal_{$peerType}_multiple");
        $user = Auth::user();

        $this->mergeIdList($request);
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:peer_records,id',
        ]);

        $query = PeerRecord::whereIn('id', $request->ids)->where('peer_type', $peerType);
        if ($user->isFaculty()) {
            $query->where('faculty_id', $user->faculty_id);
        }
        $records = $query->get()->sortBy(fn($record) => array_search($record->id, $request->ids))->values();

        if ($records->isEmpty()) {
            return redirect()->route('peer-records.index', $peerType)->with('error', __('peer.select_at_least_one'));
        }

        if ($user->isFaculty() && $records->contains(fn($record) => $record->isLocked())) {
            return redirect()->route('peer-records.index', $peerType)->with('error', __('peer.locked_cannot_edit'));
        }

        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        $positions = EmployerPosition::where('is_active', true)->orderBy('sort_order')->get();
        $industries = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->get();
        $jobTitles = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->get();
        $broadSubjects = BroadSubject::ofType($peerType)->where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::ofType($peerType)->where('is_active', true)
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $territories = Territory::where('is_active', true)
            ->orderBy('country_id')
            ->orderBy('name')
            ->get();

        $rows = $records->map(fn(PeerRecord $record) => [
            'id' => $record->id,
            'faculty_id' => $record->faculty_id,
            'year' => $record->year,
            'title' => $record->title,
            'first_name' => $record->first_name,
            'last_name' => $record->last_name,
            'country' => $record->country,
            'email' => $record->email,
            'phone' => $record->phone,
            'faculty_contact_person' => $record->faculty_contact_person,
            'position' => $record->position ?? ($record->position_other ? 'Other' : null),
            'position_other' => $record->position_other,
            'industry' => $record->industry ?? ($record->industry_other ? 'Other' : null),
            'industry_other' => $record->industry_other,
            'company' => $record->company,
            'job_title' => $record->job_title ?? ($record->job_title_other ? 'Other' : null),
            'job_title_other' => $record->job_title_other,
            'department' => $record->department,
            'institution' => $record->institution,
            'territory' => $record->territory,
            'broad_subject_id' => $record->broad_subject_id ?? ($record->broad_subject_other ? '__other' : null),
            'broad_subject_other' => $record->broad_subject_other,
            'specific_subject_id' => $record->specific_subject_id ?? ($record->specific_subject_other ? '__other' : null),
            'specific_subject_other' => $record->specific_subject_other,
        ])->values();

        $reqMap = ImportColumnSetting::requiredMap(ImportColumnSetting::contextFor($peerType, 'internal'));

        return view('peer-records.edit-multiple', compact('peerType', 'faculties', 'positions', 'industries', 'jobTitles', 'broadSubjects', 'specificSubjects', 'countries', 'territories', 'user', 'reqMap') + [
            'rows' => old('rows', $rows->toArray()),
        ]);
    }

    public function updateMultiple(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $this->ensureFeatureEnabled("internal_{$peerType}_multiple");
        $user = Auth::user();

        $reqMap = ImportColumnSetting::requiredMap(
            ImportColumnSetting::contextFor($peerType, 'internal')
        );
        $r = fn(string $key): string => ($reqMap[$key] ?? true) ? 'required' : 'nullable';

        $rules = [
            'rows'                          => 'required|array|min:1|max:50',
            'rows.*.id'                     => 'required|integer|exists:peer_records,id',
            'rows.*.year'                   => 'required|integer|digits:4',
            'rows.*.title'                  => $r('title') . '|string|max:255',
            'rows.*.first_name'             => $r('first_name') . '|string|max:255',
            'rows.*.last_name'              => $r('last_name') . '|string|max:255',
            'rows.*.country'                => $r('country') . '|string|max:100',
            'rows.*.email'                  => ['bail', $r('email'), 'email', 'max:255', new InstitutionalEmail($peerType), new BannedEmailKeyword($peerType)],
            'rows.*.phone'                  => [$r('phone'), 'string', 'max:20', 'regex:/^\+?[0-9]{5,20}$/'],
            'rows.*.faculty_contact_person' => $r('faculty_contact_person') . '|string|max:255',
            'rows.*.broad_subject_id'       => [
                ($reqMap['broad_subject'] ?? true) ? 'required' : 'nullable',
                function ($attribute, $value, $fail) use ($peerType) {
                    if (!$value || $value === '__other') return;
                    if (!BroadSubject::whereKey($value)->ofType($peerType)->exists()) $fail(__('peer.broad_subject_invalid'));
                },
            ],
            'rows.*.broad_subject_other'    => 'nullable|string|max:255',
            'rows.*.specific_subject_id'    => [
                ($reqMap['specific_subject'] ?? true) ? 'required' : 'nullable',
                function ($attribute, $value, $fail) use ($peerType) {
                    if (!$value || $value === '__other') return;
                    if (!SpecificSubject::whereKey($value)->ofType($peerType)->exists()) $fail(__('peer.specific_subject_invalid'));
                },
            ],
            'rows.*.specific_subject_other' => 'nullable|string|max:255',
        ];

        if ($peerType === 'employer') {
            $rules = array_merge($rules, [
                'rows.*.position'       => $r('position') . '|string|max:255',
                'rows.*.position_other' => 'nullable|string|max:255',
                'rows.*.industry'       => $r('industry') . '|string|max:255',
                'rows.*.industry_other' => 'nullable|string|max:255',
                'rows.*.company'        => $r('company') . '|string|max:255',
            ]);
        } else {
            $rules = array_merge($rules, [
                'rows.*.job_title'             => $r('job_title') . '|string|max:255',
                'rows.*.job_title_other'       => 'nullable|string|max:255',
                'rows.*.department'            => $r('department') . '|string|max:255',
                'rows.*.institution'           => $r('institution') . '|string|max:255',
                'rows.*.territory'             => $r('territory') . '|string|max:100',
            ]);
        }

        if ($user->isAdmin()) {
            $rules['rows.*.faculty_id'] = 'required|exists:faculties,id';
        }

        $validated = $request->validate($rules, [], $this->rowAttributes($rules, $request));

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

        $updated = 0;
        $seenEmails = [];
        $seenIdentities = [];

        DB::transaction(function () use ($validated, $peerType, $user, &$updated, &$seenEmails, &$seenIdentities) {
            foreach ($validated['rows'] as $index => $row) {
                $record = PeerRecord::where('id', $row['id'])->where('peer_type', $peerType)->first();
                if (!$record) continue;
                if ($user->isFaculty() && $record->faculty_id !== $user->faculty_id) continue;
                if ($user->isFaculty() && $record->isLocked()) continue;

                $recordData = [
                    'peer_type' => $peerType,
                    'year' => $row['year'],
                    'title' => $row['title'] ?? null,
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'] ?? null,
                    'country' => $row['country'] ?? null,
                    'email' => $row['email'] ?? null,
                    'phone' => $row['phone'] ?? null,
                    'faculty_contact_person' => $row['faculty_contact_person'] ?? null,
                    'updated_by' => $user->id,
                ];

                if ($user->isAdmin()) {
                    $recordData['faculty_id'] = $row['faculty_id'];
                    $recordData['source_faculty_id'] = $row['faculty_id'];
                }

                if ($user->isFaculty() && $record->status === 'need_revision') {
                    $recordData['status'] = 'submitted';
                }

                if ($peerType === 'employer') {
                    $positionVal = $row['position'] ?? null;
                    $positionOther = null;
                    if ($positionVal === 'Other') {
                        $positionOther = trim($row['position_other'] ?? '');
                        $positionVal = null;
                    }
                    $industryVal = $row['industry'] ?? null;
                    $industryOther = null;
                    if ($industryVal === 'Other') {
                        $industryOther = trim($row['industry_other'] ?? '');
                        $industryVal = null;
                    }
                    $recordData = array_merge($recordData, [
                        'position'               => $positionVal,
                        'position_other'         => $positionOther,
                        'industry'               => $industryVal,
                        'industry_other'         => $industryOther,
                        'company'                => $row['company'],
                        'broad_subject_id'       => $row['broad_subject_id'],
                        'broad_subject_other'    => $row['broad_subject_other'] ?? null,
                        'specific_subject_id'    => $row['specific_subject_id'],
                        'specific_subject_other' => $row['specific_subject_other'] ?? null,
                    ]);
                } else {
                    $jobTitleVal = $row['job_title'] ?? null;
                    $jobTitleOther = null;
                    if ($jobTitleVal === 'Other') {
                        $jobTitleOther = trim($row['job_title_other'] ?? '');
                        $jobTitleVal = null;
                    }
                    $recordData = array_merge($recordData, [
                        'job_title'              => $jobTitleVal,
                        'job_title_other'        => $jobTitleOther,
                        'department'             => $row['department'] ?? null,
                        'institution'            => $row['institution'],
                        'territory'              => $row['territory'] ?? null,
                        'broad_subject_id'       => $row['broad_subject_id'],
                        'broad_subject_other'    => $row['broad_subject_other'] ?? null,
                        'specific_subject_id'    => $row['specific_subject_id'],
                        'specific_subject_other' => $row['specific_subject_other'] ?? null,
                    ]);
                }

                $identityKey = $this->peerIdentityKey($recordData);
                if ($identityKey !== null) {
                    $identityConflict = $this->findConflictingBatchEntry(
                        $seenIdentities[$identityKey] ?? [],
                        (int) $recordData['year']
                    );
                    if ($identityConflict !== null) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            "rows.$index.email" => [__('peer.duplicate_identity_row', [
                                'type' => __('peer.' . $peerType . '_peer'),
                                'name' => $this->peerIdentityName($recordData),
                                'email' => $recordData['email'],
                                'row' => $identityConflict['row'] + 1,
                            ])],
                        ]);
                    }
                    $seenIdentities[$identityKey][] = ['row' => $index, 'year' => (int) $recordData['year']];
                }

                $emailKey = $this->peerEmailKey($recordData, $peerType);
                if ($emailKey !== null) {
                    if ($this->findConflictingBatchEntry($seenEmails[$emailKey] ?? [], (int) $recordData['year']) !== null) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            "rows.$index.email" => [__('peer.duplicate_email_row', [
                                'email' => $recordData['email'],
                            ])],
                        ]);
                    }
                    $seenEmails[$emailKey][] = ['row' => $index, 'year' => (int) $recordData['year']];
                }

                $this->ensureUniquePeerEmail($recordData, $peerType, $record, "rows.$index.email");
                $this->ensureUniquePeerIdentity($recordData, $peerType, $record, "rows.$index.email");

                $record->update($recordData);
                AuditLogService::log('update_peer', 'PeerRecord', $record->id, ['bulk' => true]);
                $updated++;
            }
        });

        return redirect()->route('peer-records.index', $peerType)
            ->with('success', __('peer.bulk_updated', ['count' => $updated]));
    }

    public function bulkDelete(Request $request, string $peerType)
    {
        $this->validatePeerType($peerType);
        $user = Auth::user();

        $this->mergeIdList($request);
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

        $this->mergeIdList($request);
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

    private function peerRecordIndexQuery(Request $request, string $peerType, $user)
    {
        $selectedFacultyIds = $this->filterValues($request, 'faculty_ids', 'faculty_id');
        $selectedBroadSubjectIds = $this->filterValues($request, 'broad_subject_ids', 'broad_subject_id');
        $selectedSpecificSubjectIds = $this->filterValues($request, 'specific_subject_ids', 'specific_subject_id');
        $selectedStatuses = $this->filterValues($request, 'statuses', 'status');
        $selectedDataSource = in_array($request->input('data_source'), PeerRecord::DATA_SOURCES, true)
            ? $request->input('data_source')
            : null;
        $selectedCountries = $this->filterValues($request, 'countries', 'country');
        $selectedTerritories = $this->filterValues($request, 'territories', 'territory');

        if ($peerType === 'employer') {
            $selectedTerritories = [];
        }

        $filterSearch = $request->input('filter_search');
        if ($filterSearch === null && is_string($request->input('search'))) {
            $filterSearch = $request->input('search');
        }

        return PeerRecord::query()
            ->where('peer_type', $peerType)
            ->when(!$user->isAdmin(), fn($q) => $q->where('faculty_id', $user->faculty_id))
            ->when($request->year, fn($q) => $q->where('year', $request->year))
            ->when($selectedFacultyIds && $user->isAdmin(), fn($q) => $q->whereIn('faculty_id', $selectedFacultyIds))
            ->when($selectedBroadSubjectIds, fn($q) => $this->whereSubjectSelection($q, 'broad_subject_id', 'broad_subject_ids', $selectedBroadSubjectIds))
            ->when($selectedSpecificSubjectIds, fn($q) => $this->whereSubjectSelection($q, 'specific_subject_id', 'specific_subject_ids', $selectedSpecificSubjectIds))
            ->when($selectedStatuses, fn($q) => $q->whereIn('status', $selectedStatuses))
            ->when($selectedDataSource, fn($q) => $q->where('data_source', $selectedDataSource))
            ->when($selectedCountries, fn($q) => $q->whereIn('country', $selectedCountries))
            ->when($peerType === 'academic' && $selectedTerritories, fn($q) => $q->whereIn('territory', $selectedTerritories))
            ->when($filterSearch, fn($q) => $this->applyPeerRecordSearch($q, $filterSearch, $peerType));
    }

    private function applyDataTableSearch($query, Request $request, string $peerType): void
    {
        $globalSearch = trim((string) $request->input('search.value', ''));
        if ($globalSearch !== '') {
            $this->applyPeerRecordSearch($query, $globalSearch, $peerType);
        }

        foreach ($request->input('columns', []) as $index => $column) {
            $value = trim((string) data_get($column, 'search.value', ''));
            if ($value === '') {
                continue;
            }

            $field = $this->peerRecordDataTableColumns($peerType)[$index] ?? null;
            if (!$field || in_array($field, ['checkbox', 'actions'], true)) {
                continue;
            }

            $query->where(function ($q) use ($field, $value) {
                $this->applyPeerRecordColumnSearch($q, $field, $value);
            });
        }
    }

    private function applyPeerRecordSearch($query, string $search, string $peerType): void
    {
        $like = '%' . $search . '%';
        $normalizedSearch = mb_strtolower(trim($search));
        $matchingSources = array_values(array_filter(PeerRecord::DATA_SOURCES, fn($source) =>
            str_contains(mb_strtolower($source), $normalizedSearch)
            || str_contains(mb_strtolower(__('peer.data_sources.' . $source)), $normalizedSearch)
        ));

        $query->where(function ($q) use ($like, $peerType, $matchingSources) {
            $q->where('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('full_name', 'like', $like)
                ->orWhere('title', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('country', 'like', $like)
                ->orWhere('phone', 'like', $like)
                ->orWhere('year', 'like', $like)
                ->orWhere('faculty_contact_person', 'like', $like)
                ->orWhere('status', 'like', $like)
                ->orWhereHas('faculty', fn($faculty) => $faculty->where('code', 'like', $like)->orWhere('name', 'like', $like));

            if ($peerType === 'employer') {
                $q->orWhere('position', 'like', $like)
                    ->orWhere('position_other', 'like', $like)
                    ->orWhere('industry', 'like', $like)
                    ->orWhere('industry_other', 'like', $like)
                    ->orWhere('company', 'like', $like);
            } else {
                $q->orWhere('job_title', 'like', $like)
                    ->orWhere('job_title_other', 'like', $like)
                    ->orWhere('department', 'like', $like)
                    ->orWhere('institution', 'like', $like);
            }

            $q->orWhere('broad_subject_other', 'like', $like)
                ->orWhere('specific_subject_other', 'like', $like)
                ->orWhereHas('broadSubject', fn($subject) => $subject->where('name', 'like', $like))
                ->orWhereHas('specificSubject', fn($subject) => $subject->where('name', 'like', $like));

            if ($matchingSources) {
                $q->orWhereIn('data_source', $matchingSources);
            }
        });
    }

    private function applyPeerRecordColumnSearch($query, string $field, string $search): void
    {
        $like = '%' . $search . '%';

        match ($field) {
            'faculty' => $query->whereHas('faculty', fn($q) => $q->where('code', 'like', $like)->orWhere('name', 'like', $like)),
            'broad_subject' => $query->where(fn($q) => $q->where('broad_subject_other', 'like', $like)->orWhereHas('broadSubject', fn($subject) => $subject->where('name', 'like', $like))),
            'specific_subject' => $query->where(fn($q) => $q->where('specific_subject_other', 'like', $like)->orWhereHas('specificSubject', fn($subject) => $subject->where('name', 'like', $like))),
            'data_source' => $this->whereDataSourceSearch($query, $search),
            default => $query->where($field, 'like', $like),
        };
    }

    private function whereDataSourceSearch($query, string $search)
    {
        $normalizedSearch = mb_strtolower(trim($search));
        $matchingSources = array_values(array_filter(PeerRecord::DATA_SOURCES, fn($source) =>
            str_contains(mb_strtolower($source), $normalizedSearch)
            || str_contains(mb_strtolower(__('peer.data_sources.' . $source)), $normalizedSearch)
        ));

        return $matchingSources
            ? $query->whereIn('data_source', $matchingSources)
            : $query->where('data_source', 'like', '%' . $search . '%');
    }

    private function applyDataTableOrder($query, Request $request, string $peerType): void
    {
        $columns = $this->peerRecordDataTableColumns($peerType);
        $order = $request->input('order.0');
        $columnIndex = (int) data_get($order, 'column', -1);
        $direction = data_get($order, 'dir') === 'asc' ? 'asc' : 'desc';
        $field = $columns[$columnIndex] ?? null;

        if (!$field || in_array($field, ['checkbox', 'actions'], true)) {
            $query->orderByDesc('created_at');
            return;
        }

        match ($field) {
            'faculty' => $query->orderBy(Faculty::select('code')->whereColumn('faculties.id', 'peer_records.faculty_id'), $direction),
            'broad_subject' => $query->orderBy(BroadSubject::select('name')->whereColumn('broad_subjects.id', 'peer_records.broad_subject_id'), $direction),
            'specific_subject' => $query->orderBy(SpecificSubject::select('name')->whereColumn('specific_subjects.id', 'peer_records.specific_subject_id'), $direction),
            default => $query->orderBy($field, $direction),
        };

        $query->orderByDesc('created_at');
    }

    private function peerRecordDataTableColumns(string $peerType): array
    {
        if ($peerType === 'employer') {
            return [
                'checkbox',
                'year',
                'faculty',
                'title',
                'first_name',
                'last_name',
                'position',
                'industry',
                'company',
                'country',
                'email',
                'broad_subject',
                'specific_subject',
                'phone',
                'faculty_contact_person',
                'status',
                'data_source',
                'created_at',
                'updated_at',
                'actions',
            ];
        }

        return [
            'checkbox',
            'year',
            'faculty',
            'title',
            'first_name',
            'last_name',
            'job_title',
            'department',
            'institution',
            'country',
            'email',
            'broad_subject',
            'specific_subject',
            'phone',
            'faculty_contact_person',
            'status',
            'data_source',
            'created_at',
            'updated_at',
            'actions',
        ];
    }

    private function peerRecordDataTableRow(PeerRecord $record, string $peerType, $user, array $subjectNames): array
    {
        $row = [
            '<input type="checkbox" class="row-checkbox rounded border-gray-300 cursor-pointer" data-id="' . $record->id . '">',
            '<span class="whitespace-nowrap">' . e($record->year) . '</span>',
            '<span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">' . e($record->faculty?->code) . '</span>',
            e($record->title),
            '<span class="font-medium whitespace-nowrap">' . e($record->first_name) . '</span>',
            e($record->last_name),
        ];

        if ($peerType === 'employer') {
            array_push(
                $row,
                '<span class="whitespace-nowrap">' . e($record->position ?: $record->position_other) . '</span>',
                e($record->industry ?: $record->industry_other),
                e($record->company),
                e($record->country),
                e($record->email),
                $this->subjectCell($record->broadSubject?->name, $record->broad_subject_other, $record->broad_subject_ids, $subjectNames[BroadSubject::class]),
                $this->subjectCell($record->specificSubject?->name, $record->specific_subject_other, $record->specific_subject_ids, $subjectNames[SpecificSubject::class]),
                e($record->phone),
            );
        } else {
            array_push(
                $row,
                '<span class="whitespace-nowrap">' . e($record->job_title ?: $record->job_title_other) . '</span>',
                e($record->department),
                e($record->institution),
                '<span class="whitespace-nowrap">' . e($record->country) . '</span>',
                e($record->email),
                $this->subjectCell($record->broadSubject?->name, $record->broad_subject_other, $record->broad_subject_ids, $subjectNames[BroadSubject::class]),
                $this->subjectCell($record->specificSubject?->name, $record->specific_subject_other, $record->specific_subject_ids, $subjectNames[SpecificSubject::class]),
                e($record->phone),
            );
        }

        $row[] = '<span class="text-xs text-gray-500" title="' . e($record->faculty_contact_person) . '">' . e($record->faculty_contact_person ?: '-') . '</span>';
        $row[] = '<span class="badge-' . $record->status . '">' . e(__('app.status_' . $record->status)) . '</span>';
        $row[] = '<span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700">' . e($record->dataSourceLabel()) . '</span>';
        $row[] = $this->auditActorCell($record->createdByDisplayName(), $record->created_at);
        $row[] = $this->auditActorCell(
            $record->hasBeenUpdated() ? $record->updatedByDisplayName() : '-',
            $record->hasBeenUpdated() ? $record->updated_at : null
        );
        $row[] = $this->peerRecordActionCell($record, $peerType, $user);

        return $row;
    }

    private function formatDataTableDate($date): string
    {
        return $date ? $date->format('d M Y H:i') : '-';
    }

    private function auditActorCell(string $actor, $date): string
    {
        return '<span class="block whitespace-nowrap text-xs font-medium text-gray-700">' . e($actor) . '</span>'
            . '<span class="block whitespace-nowrap text-[11px] text-gray-400">' . e($this->formatDataTableDate($date)) . '</span>';
    }

    /**
     * id => name for every subject referenced on the page, in display order
     * (sort_order, then id).
     *
     * @return array<int, string>
     */
    private function subjectNameMap(string $modelClass, $idLists): array
    {
        $ids = collect($idLists)
            ->filter(fn ($ids) => is_array($ids) && $ids !== [])
            ->flatten()
            ->filter(fn ($id) => is_int($id) || (is_string($id) && ctype_digit($id)))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if ($ids === []) {
            return [];
        }

        return $modelClass::query()
            ->whereIn('id', $ids)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('name', 'id')
            ->all();
    }

    /** @param array<int, string> $subjectNameMap names for the page, from subjectNameMap() */
    private function subjectCell(?string $subjectName, ?string $other, ?array $subjectIds, array $subjectNameMap): string
    {
        $names = [];

        if ($subjectIds) {
            $wanted = array_flip(array_map('intval', array_filter(
                $subjectIds,
                fn ($id) => is_int($id) || (is_string($id) && ctype_digit($id))
            )));
            $names = array_values(array_intersect_key($subjectNameMap, $wanted));
        } elseif ($subjectName) {
            $names[] = $subjectName;
        }

        if ($other) {
            $names[] = $other;
        }

        return $names ? e(implode(', ', $names)) : '';
    }

    private function peerRecordActionCell(PeerRecord $record, string $peerType, $user): string
    {
        $html = '<div class="flex items-center justify-center gap-1">';
        $html .= '<a href="' . route('peer-records.show', [$peerType, $record]) . '" class="text-gray-500 hover:text-gray-700 p-1" title="' . e(__('peer.detail_record')) . '">' . $this->iconEye() . '</a>';

        if (!$user->isFaculty() || $record->isEditableByFaculty()) {
            $html .= '<a href="' . route('peer-records.edit', [$peerType, $record]) . '" class="text-blue-500 hover:text-blue-700 p-1" title="' . e(__('app.btn_edit')) . '">' . $this->iconEdit() . '</a>';
        }

        if ($user->isFaculty() && $record->status === 'draft') {
            $html .= '<form method="POST" action="' . route('peer-records.status', [$peerType, $record]) . '" class="inline">'
                . csrf_field()
                . '<input type="hidden" name="status" value="submitted">'
                . '<button type="submit" class="text-green-500 hover:text-green-700 p-1" title="' . e(__('app.btn_submit')) . '">' . $this->iconCheck() . '</button>'
                . '</form>';
        }

        if ($user->isAdmin()) {
            $html .= '<form method="POST" action="' . route('peer-records.status', [$peerType, $record]) . '" class="inline">'
                . csrf_field()
                . '<select name="status" onchange="this.form.submit()" class="text-xs border border-gray-300 rounded px-1 py-0.5 focus:outline-none">'
                . '<option value="">' . e(__('peer.bulk_change_status')) . '</option>';

            foreach (['validated', 'need_revision', 'locked', 'draft', 'submitted'] as $status) {
                $html .= '<option value="' . $status . '">' . e(__('app.status_' . $status)) . '</option>';
            }

            $html .= '</select></form>';
        }

        if (!$user->isFaculty() || $record->isEditableByFaculty()) {
            $html .= '<form method="POST" action="' . route('peer-records.destroy', [$peerType, $record]) . '" class="inline">'
                . csrf_field()
                . method_field('DELETE')
                . '<button type="button" onclick="swalDelete(this.closest(\'form\'), \'Data peer ini akan dihapus permanen.\')" class="text-red-500 hover:text-red-700 p-1" title="' . e(__('app.btn_delete')) . '">' . $this->iconTrash() . '</button>'
                . '</form>';
        }

        return $html . '</div>';
    }

    private function iconEye(): string
    {
        return '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>';
    }

    private function iconEdit(): string
    {
        return '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>';
    }

    private function iconCheck(): string
    {
        return '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    }

    private function iconTrash(): string
    {
        return '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>';
    }

    private function validatePeerType(string $type): void
    {
        if (!in_array($type, ['academic', 'employer'])) {
            abort(404);
        }
    }

    private function rowAttributes(array $rules, Request $request): array
    {
        $rowCount = count($request->input('rows', []));
        $attributes = [];
        foreach (array_keys($rules) as $field) {
            if (!str_starts_with($field, 'rows.*.')) continue;
            $column = substr($field, strlen('rows.*.'));
            for ($i = 0; $i < $rowCount; $i++) {
                $attributes["rows.$i.$column"] = __('app.row_column_attribute', ['row' => $i + 1, 'column' => $column]);
            }
        }
        return $attributes;
    }

    /**
     * Bulk forms send the selection as one CSV field (`ids_csv`, or a CSV `ids`
     * query string for GET hand-offs) because thousands of ids[] inputs exceed
     * PHP max_input_vars. Merge every source into `ids` before validation.
     */
    private function mergeIdList(Request $request): void
    {
        $raw = $request->input('ids', []);
        $values = array_merge(
            is_array($raw) ? $raw : explode(',', (string) $raw),
            explode(',', (string) $request->input('ids_csv', '')),
        );

        $request->merge(['ids' => collect($values)
            ->map(fn ($id) => is_string($id) ? trim($id) : $id)
            ->filter(fn ($id) => $id !== null && $id !== '')
            ->map(fn ($id) => is_scalar($id) && ctype_digit((string) $id) ? (int) $id : $id)
            ->unique()
            ->values()
            ->all()]);
    }

    private function ensureFeatureEnabled(string $key): void
    {
        if (!ImportSettingService::isEnabled($key)) {
            abort(403, __('peer.feature_disabled'));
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

    private function whereSubjectSelection($query, string $legacyColumn, string $jsonColumn, array $ids): void
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        $query->where(function ($q) use ($legacyColumn, $jsonColumn, $ids) {
            $q->whereIn($legacyColumn, $ids);

            foreach ($ids as $id) {
                $q->orWhereJsonContains($jsonColumn, $id);
            }
        });
    }

    private function subjectValidationRules(string $subjectKey, string $peerType, array $reqMap, bool $allowsMultiple, string $modelClass, string $invalidMessage): array
    {
        $isRequired = ($reqMap[$subjectKey] ?? true) ? 'required' : 'nullable';
        $singleField = "{$subjectKey}_id";
        $multipleField = "{$subjectKey}_ids";
        $existsForType = function ($attribute, $value, $fail) use ($peerType, $modelClass, $invalidMessage) {
            if (!$value || $value === '__other') {
                return;
            }

            if (!$modelClass::query()->whereKey($value)->ofType($peerType)->exists()) {
                $fail($invalidMessage);
            }
        };

        if ($allowsMultiple) {
            return [
                $singleField => ['nullable'],
                $multipleField => [$isRequired, 'array'],
                "{$multipleField}.*" => [$existsForType],
            ];
        }

        return [
            $singleField => [$isRequired, $existsForType],
            $multipleField => ['nullable', 'array'],
        ];
    }

    private function normalizeSubjectSelection(array $data, string $subjectKey, bool $allowsMultiple, bool $isRequired): array
    {
        $singleField = "{$subjectKey}_id";
        $multipleField = "{$subjectKey}_ids";
        $otherField = "{$subjectKey}_other";
        $rawValues = $allowsMultiple
            ? ($data[$multipleField] ?? [])
            : [$data[$singleField] ?? null];

        if (!is_array($rawValues)) {
            $rawValues = [$rawValues];
        }

        $rawValues = array_values(array_unique(array_filter($rawValues, fn($value) => $value !== null && $value !== '')));
        $hasOther = in_array('__other', $rawValues, true);
        $ids = array_values(array_map('intval', array_filter($rawValues, fn($value) => $value !== '__other')));
        $other = $hasOther ? trim($data[$otherField] ?? '') : null;

        if ($isRequired && !$ids && !$hasOther) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                $allowsMultiple ? $multipleField : $singleField => [__('validation.required', ['attribute' => str_replace('_', ' ', $subjectKey)])],
            ]);
        }

        if ($hasOther && $other === '') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                $otherField => [$subjectKey === 'broad_subject' ? __('peer.broad_other_required') : __('peer.specific_other_required')],
            ]);
        }

        return [
            $ids[0] ?? null,
            $allowsMultiple && $ids ? $ids : null,
            $other,
        ];
    }

    private function ensureSpecificSubjectsMatchBroadSubjects(array $data, bool $specificAllowsMultiple): void
    {
        $broadIds = $data['broad_subject_ids'] ?: array_values(array_filter([$data['broad_subject_id']]));
        $specificIds = $data['specific_subject_ids'] ?: array_values(array_filter([$data['specific_subject_id']]));

        if (!$broadIds || !$specificIds) {
            return;
        }

        $specificSubjects = SpecificSubject::query()
            ->whereIn('id', $specificIds)
            ->pluck('broad_subject_id', 'id');

        foreach ($specificIds as $specificId) {
            if (!in_array((int) $specificSubjects[$specificId], array_map('intval', $broadIds), true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    $specificAllowsMultiple ? 'specific_subject_ids' : 'specific_subject_id' => [__('peer.specific_not_match')],
                ]);
            }
        }
    }

    private function validatePeerData(Request $request, string $peerType, $user, ?PeerRecord $existing = null): array
    {
        if ($existing && $existing->peer_type !== $peerType) {
            abort(404);
        }

        $reqMap = ImportColumnSetting::requiredMap(
            ImportColumnSetting::contextFor($peerType, 'internal')
        );
        $multiMap = ImportColumnSetting::multipleMap(
            ImportColumnSetting::contextFor($peerType, 'internal')
        );
        $broadMultiple = $multiMap['broad_subject'] ?? false;
        $specificMultiple = $multiMap['specific_subject'] ?? false;
        $r = fn(string $key): string => ($reqMap[$key] ?? true) ? 'required' : 'nullable';

        $baseRules = [
            'year'                   => 'required|integer|digits:4',
            'peer_type'              => 'required|in:' . $peerType,
            'title'                  => $r('title') . '|string|max:255',
            'first_name'             => $r('first_name') . '|string|max:255',
            'last_name'              => $r('last_name') . '|string|max:255',
            'email'                  => ['bail', $r('email'), 'email', 'max:255', new InstitutionalEmail($peerType), new BannedEmailKeyword($peerType)],
            'country'                => $r('country') . '|string|max:100',
            'phone'                  => [$r('phone'), 'string', 'max:20', 'regex:/^\+?[0-9]{5,20}$/'],
            'notes'                  => $r('notes') . '|string',
            'faculty_contact_person' => $r('faculty_contact_person') . '|string|max:255',
            'broad_subject_other'    => 'nullable|string|max:255',
            'specific_subject_other' => 'nullable|string|max:255',
        ];

        $baseRules = array_merge(
            $baseRules,
            $this->subjectValidationRules('broad_subject', $peerType, $reqMap, $broadMultiple, BroadSubject::class, __('peer.broad_subject_invalid')),
            $this->subjectValidationRules('specific_subject', $peerType, $reqMap, $specificMultiple, SpecificSubject::class, __('peer.specific_subject_invalid'))
        );

        if ($peerType === 'employer') {
            $typeRules = [
                'position'       => $r('position') . '|string|max:255',
                'position_other' => 'required_if:position,Other|nullable|string|max:255',
                'industry'       => $r('industry') . '|string|max:255',
                'industry_other' => 'required_if:industry,Other|nullable|string|max:255',
                'company'        => $r('company') . '|string|max:255',
            ];
        } else {
            $typeRules = [
                'job_title'       => $r('job_title') . '|string|max:255',
                'job_title_other' => 'required_if:job_title,Other|nullable|string|max:255',
                'department'      => $r('department') . '|string|max:255',
                'institution'     => $r('institution') . '|string|max:255',
                'territory'       => $r('territory') . '|string|max:100',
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
        }

        [$data['broad_subject_id'], $data['broad_subject_ids'], $data['broad_subject_other']] = $this->normalizeSubjectSelection(
            $data,
            'broad_subject',
            $broadMultiple,
            $reqMap['broad_subject'] ?? true
        );
        [$data['specific_subject_id'], $data['specific_subject_ids'], $data['specific_subject_other']] = $this->normalizeSubjectSelection(
            $data,
            'specific_subject',
            $specificMultiple,
            $reqMap['specific_subject'] ?? true
        );

        $this->ensureSpecificSubjectsMatchBroadSubjects($data, $specificMultiple);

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

        $conflict = $this->duplicateChecker()->findConflictingIdentity(
            $peerType,
            $data['first_name'] ?? '',
            $data['last_name'] ?? null,
            $data['email'] ?? '',
            isset($data['year']) ? (int) $data['year'] : null,
            $ignore?->getKey()
        );

        if (!$conflict) {
            return;
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            $field => [__('peer.duplicate_identity', [
                'type' => __('peer.' . $conflict->peer_type . '_peer'),
                'name' => $this->peerIdentityName($data),
                'email' => $data['email'],
            ])],
        ]);
    }

    private function ensureUniquePeerEmail(array $data, string $peerType, ?PeerRecord $ignore = null, string $field = 'email'): void
    {
        if ($this->peerEmailKey($data, $peerType) === null) {
            return;
        }

        $conflict = $this->duplicateChecker()->findConflictingEmail(
            $peerType,
            $data['email'] ?? '',
            isset($data['year']) ? (int) $data['year'] : null,
            $ignore?->getKey()
        );

        if (!$conflict) {
            return;
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            $field => [__('peer.duplicate_email', [
                'type' => __('peer.' . $conflict->peer_type . '_peer'),
                'email' => $data['email'],
            ])],
        ]);
    }

    private function peerEmailKey(array $data, string $peerType): ?string
    {
        if (!$this->duplicateChecker()->isEnabled()
            || $this->normalizeIdentityPart($data['email'] ?? '') === '') {
            return null;
        }

        return implode('|', [
            $this->normalizeIdentityPart($peerType),
            $this->normalizeIdentityPart($data['email'] ?? ''),
        ]);
    }

    private function findConflictingBatchEntry(array $entries, ?int $year): ?array
    {
        $checker = $this->duplicateChecker();
        foreach ($entries as $entry) {
            if ($checker->conflictsWithinYears($year, $entry['year'] ?? null)) {
                return $entry;
            }
        }

        return null;
    }

    private function duplicateChecker(): PeerDuplicateChecker
    {
        return $this->duplicateChecker ??= app(PeerDuplicateChecker::class);
    }

    private function hasCompletePeerIdentity(array $data): bool
    {
        return $this->normalizeIdentityPart($data['first_name'] ?? '') !== ''
            && $this->normalizeIdentityPart($data['email'] ?? '') !== '';
    }

    private function peerIdentityKey(array $data): ?string
    {
        if (!$this->duplicateChecker()->isEnabled()
            || !$this->hasCompletePeerIdentity($data)) {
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
