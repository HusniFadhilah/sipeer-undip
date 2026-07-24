<?php

namespace App\Http\Controllers;

use App\Models\CollectionTarget;
use App\Models\Faculty;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CollectionTargetController extends Controller
{
    public function index(Request $request)
    {
        $peerType = $this->resolvePeerType($request->input('type'));

        $targets    = CollectionTarget::global()->ofType($peerType)->orderByDesc('year')->get();
        $editId     = $request->integer('edit_id') ?: null;
        $editTarget = $editId ? $targets->firstWhere('id', $editId) : null;

        $facultyYear = $request->integer('faculty_year')
            ?: ($targets->firstWhere('is_active', true)?->year ?? $targets->first()?->year ?? now()->year);

        $faculties = Faculty::where('is_active', true)->orderBy('code')->get();
        [$globalTargetForYear, $facultyTargetMap] = CollectionTarget::targetMapForYear($facultyYear, $peerType);

        return view('admin.collection-targets.index', compact(
            'targets', 'editTarget', 'faculties', 'facultyYear', 'globalTargetForYear', 'facultyTargetMap', 'peerType'
        ));
    }

    public function store(Request $request)
    {
        $peerType = $request->input('peer_type');

        $data = $request->validate([
            'peer_type'    => ['required', Rule::in(['academic', 'employer'])],
            'year'         => ['required', 'integer', 'min:2000', 'max:2100', Rule::unique('collection_targets', 'year')->where(
                fn($q) => $q->whereNull('faculty_id')->where('peer_type', $peerType)
            )],
            'target_total' => 'required|integer|min:1',
            'is_active'    => 'boolean',
        ]);

        $data['faculty_id'] = null;
        $data['is_active']  = $request->boolean('is_active');
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $target = CollectionTarget::create($data);
        AuditLogService::log('create_collection_target', 'CollectionTarget', $target->id, ['peer_type' => $data['peer_type']]);

        return redirect()->route('collection-targets.index', ['type' => $data['peer_type'], 'faculty_year' => $target->year])
            ->with('success', __('admin.target_saved'));
    }

    public function update(Request $request, CollectionTarget $collectionTarget)
    {
        $data = $request->validate([
            'year'         => ['required', 'integer', 'min:2000', 'max:2100', Rule::unique('collection_targets', 'year')->where(
                fn($q) => $q->whereNull('faculty_id')->where('peer_type', $collectionTarget->peer_type)
            )->ignore($collectionTarget->id)],
            'target_total' => 'required|integer|min:1',
            'is_active'    => 'boolean',
        ]);

        $data['is_active']  = $request->boolean('is_active');
        $data['updated_by'] = auth()->id();

        $collectionTarget->update($data);
        AuditLogService::log('update_collection_target', 'CollectionTarget', $collectionTarget->id);

        return redirect()->route('collection-targets.index', ['type' => $collectionTarget->peer_type, 'faculty_year' => $collectionTarget->year])
            ->with('success', __('admin.target_updated'));
    }

    public function toggle(CollectionTarget $collectionTarget)
    {
        $collectionTarget->update([
            'is_active'  => !$collectionTarget->is_active,
            'updated_by' => auth()->id(),
        ]);
        AuditLogService::log('toggle_collection_target', 'CollectionTarget', $collectionTarget->id);

        return redirect()->back();
    }

    public function destroy(CollectionTarget $collectionTarget)
    {
        AuditLogService::log('delete_collection_target', 'CollectionTarget', $collectionTarget->id);
        $collectionTarget->delete();

        return redirect()->back()->with('success', __('admin.target_deleted'));
    }

    public function storeFaculty(Request $request)
    {
        $data = $request->validate([
            'peer_type'  => ['required', Rule::in(['academic', 'employer'])],
            'year'       => 'required|integer|min:2000|max:2100',
            'targets'    => 'array',
            'targets.*'  => 'nullable|integer|min:1',
        ]);

        foreach ($data['targets'] ?? [] as $facultyId => $targetTotal) {
            $facultyId = (int) $facultyId;

            if ($targetTotal === null || $targetTotal === '') {
                CollectionTarget::where('year', $data['year'])
                    ->where('faculty_id', $facultyId)
                    ->where('peer_type', $data['peer_type'])
                    ->delete();
                continue;
            }

            CollectionTarget::updateOrCreate(
                ['year' => $data['year'], 'faculty_id' => $facultyId, 'peer_type' => $data['peer_type']],
                [
                    'target_total' => $targetTotal,
                    'is_active'    => true,
                    'created_by'   => auth()->id(),
                    'updated_by'   => auth()->id(),
                ]
            );
        }
        AuditLogService::log('set_faculty_collection_targets', 'CollectionTarget', null, ['peer_type' => $data['peer_type']]);

        return redirect()->route('collection-targets.index', ['type' => $data['peer_type'], 'faculty_year' => $data['year']])
            ->with('success', __('admin.target_faculty_saved'));
    }

    public function resetFacultyTargets(Request $request)
    {
        $data = $request->validate([
            'peer_type' => ['required', Rule::in(['academic', 'employer'])],
            'year'      => 'required|integer|min:2000|max:2100',
        ]);

        CollectionTarget::where('year', $data['year'])
            ->where('peer_type', $data['peer_type'])
            ->whereNotNull('faculty_id')
            ->delete();
        AuditLogService::log('reset_faculty_collection_targets', 'CollectionTarget', null, ['peer_type' => $data['peer_type']]);

        return redirect()->route('collection-targets.index', ['type' => $data['peer_type'], 'faculty_year' => $data['year']])
            ->with('success', __('admin.target_faculty_reset'));
    }

    private function resolvePeerType(?string $type): string
    {
        return in_array($type, ['academic', 'employer'], true) ? $type : 'academic';
    }
}
