<?php

namespace App\Http\Controllers;

use App\Models\AcademicJobTitle;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class AcademicJobTitleController extends Controller
{
    public function index()
    {
        $titles = AcademicJobTitle::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.academic-job-titles.index', compact('titles'));
    }

    public function create()
    {
        return view('admin.academic-job-titles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:academic_job_titles',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        $title = AcademicJobTitle::create($data);
        AuditLogService::log('create_academic_job_title', 'AcademicJobTitle', $title->id, ['name' => $title->name]);

        return redirect()->route('academic-job-titles.index')->with('success', __('admin.academic_job_title_created'));
    }

    public function edit(AcademicJobTitle $academicJobTitle)
    {
        return view('admin.academic-job-titles.edit', compact('academicJobTitle'));
    }

    public function update(Request $request, AcademicJobTitle $academicJobTitle)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:academic_job_titles,name,'.$academicJobTitle->id,
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $academicJobTitle->update($data);
        AuditLogService::log('update_academic_job_title', 'AcademicJobTitle', $academicJobTitle->id, ['name' => $academicJobTitle->name]);

        return redirect()->route('academic-job-titles.index')->with('success', __('admin.academic_job_title_updated'));
    }

    public function destroy(AcademicJobTitle $academicJobTitle)
    {
        AuditLogService::log('delete_academic_job_title', 'AcademicJobTitle', $academicJobTitle->id, ['name' => $academicJobTitle->name]);
        $academicJobTitle->delete();

        return redirect()->route('academic-job-titles.index')->with('success', __('admin.academic_job_title_deleted'));
    }
}
