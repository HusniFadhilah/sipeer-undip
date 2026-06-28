<?php

namespace App\Http\Controllers;

use App\Models\CollectionTarget;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class CollectionTargetController extends Controller
{
    public function index(Request $request)
    {
        $targets    = CollectionTarget::orderByDesc('year')->get();
        $editId     = $request->integer('edit_id') ?: null;
        $editTarget = $editId ? $targets->firstWhere('id', $editId) : null;

        return view('admin.collection-targets.index', compact('targets', 'editTarget'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'year'         => 'required|integer|min:2000|max:2100|unique:collection_targets,year',
            'target_total' => 'required|integer|min:1',
            'is_active'    => 'boolean',
        ]);

        $data['is_active']  = $request->boolean('is_active');
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $target = CollectionTarget::create($data);
        AuditLogService::log('create_collection_target', 'CollectionTarget', $target->id);

        return redirect()->route('collection-targets.index')
            ->with('success', __('admin.target_saved'));
    }

    public function update(Request $request, CollectionTarget $collectionTarget)
    {
        $data = $request->validate([
            'year'         => 'required|integer|min:2000|max:2100|unique:collection_targets,year,' . $collectionTarget->id,
            'target_total' => 'required|integer|min:1',
            'is_active'    => 'boolean',
        ]);

        $data['is_active']  = $request->boolean('is_active');
        $data['updated_by'] = auth()->id();

        $collectionTarget->update($data);
        AuditLogService::log('update_collection_target', 'CollectionTarget', $collectionTarget->id);

        return redirect()->route('collection-targets.index')
            ->with('success', __('admin.target_updated'));
    }

    public function toggle(CollectionTarget $collectionTarget)
    {
        $collectionTarget->update([
            'is_active'  => !$collectionTarget->is_active,
            'updated_by' => auth()->id(),
        ]);
        AuditLogService::log('toggle_collection_target', 'CollectionTarget', $collectionTarget->id);

        return redirect()->route('collection-targets.index');
    }

    public function destroy(CollectionTarget $collectionTarget)
    {
        AuditLogService::log('delete_collection_target', 'CollectionTarget', $collectionTarget->id);
        $collectionTarget->delete();

        return redirect()->route('collection-targets.index')
            ->with('success', __('admin.target_deleted'));
    }
}
