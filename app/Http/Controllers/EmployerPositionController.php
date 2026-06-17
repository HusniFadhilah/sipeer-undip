<?php

namespace App\Http\Controllers;

use App\Models\EmployerPosition;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class EmployerPositionController extends Controller
{
    public function index()
    {
        $positions = EmployerPosition::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.employer-positions.index', compact('positions'));
    }

    public function create()
    {
        return view('admin.employer-positions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:employer_positions',
            'category' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        $position = EmployerPosition::create($data);
        AuditLogService::log('create_employer_position', 'EmployerPosition', $position->id, ['name' => $position->name]);

        return redirect()->route('employer-positions.index')->with('success', __('admin.employer_position_created'));
    }

    public function edit(EmployerPosition $employerPosition)
    {
        return view('admin.employer-positions.edit', compact('employerPosition'));
    }

    public function update(Request $request, EmployerPosition $employerPosition)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:employer_positions,name,'.$employerPosition->id,
            'category' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $employerPosition->update($data);
        AuditLogService::log('update_employer_position', 'EmployerPosition', $employerPosition->id, ['name' => $employerPosition->name]);

        return redirect()->route('employer-positions.index')->with('success', __('admin.employer_position_updated'));
    }

    public function destroy(EmployerPosition $employerPosition)
    {
        AuditLogService::log('delete_employer_position', 'EmployerPosition', $employerPosition->id, ['name' => $employerPosition->name]);
        $employerPosition->delete();

        return redirect()->route('employer-positions.index')->with('success', __('admin.employer_position_deleted'));
    }
}
