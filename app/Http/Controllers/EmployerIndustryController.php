<?php

namespace App\Http\Controllers;

use App\Models\EmployerIndustry;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class EmployerIndustryController extends Controller
{
    public function index()
    {
        $industries = EmployerIndustry::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.employer-industries.index', compact('industries'));
    }

    public function create()
    {
        return view('admin.employer-industries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:employer_industries',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        $industry = EmployerIndustry::create($data);
        AuditLogService::log('create_employer_industry', 'EmployerIndustry', $industry->id, ['name' => $industry->name]);

        return redirect()->route('employer-industries.index')->with('success', __('admin.employer_industry_created'));
    }

    public function edit(EmployerIndustry $employerIndustry)
    {
        return view('admin.employer-industries.edit', compact('employerIndustry'));
    }

    public function update(Request $request, EmployerIndustry $employerIndustry)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:employer_industries,name,'.$employerIndustry->id,
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $employerIndustry->update($data);
        AuditLogService::log('update_employer_industry', 'EmployerIndustry', $employerIndustry->id, ['name' => $employerIndustry->name]);

        return redirect()->route('employer-industries.index')->with('success', __('admin.employer_industry_updated'));
    }

    public function destroy(EmployerIndustry $employerIndustry)
    {
        AuditLogService::log('delete_employer_industry', 'EmployerIndustry', $employerIndustry->id, ['name' => $employerIndustry->name]);
        $employerIndustry->delete();

        return redirect()->route('employer-industries.index')->with('success', __('admin.employer_industry_deleted'));
    }
}
