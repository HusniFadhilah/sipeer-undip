<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class BroadSubjectController extends Controller
{
    public function index()
    {
        $subjects = BroadSubject::withCount('specificSubjects')->orderBy('sort_order')->get();
        return view('admin.broad-subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('admin.broad-subjects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:broad_subjects',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $subject = BroadSubject::create($data);
        AuditLogService::log('create_broad_subject', 'BroadSubject', $subject->id);

        return redirect()->route('broad-subjects.index')->with('success', 'Broad Subject berhasil ditambahkan.');
    }

    public function edit(BroadSubject $broadSubject)
    {
        return view('admin.broad-subjects.edit', compact('broadSubject'));
    }

    public function update(Request $request, BroadSubject $broadSubject)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:broad_subjects,name,'.$broadSubject->id,
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $broadSubject->update($data);
        AuditLogService::log('update_broad_subject', 'BroadSubject', $broadSubject->id);

        return redirect()->route('broad-subjects.index')->with('success', 'Broad Subject berhasil diperbarui.');
    }

    public function destroy(BroadSubject $broadSubject)
    {
        AuditLogService::log('delete_broad_subject', 'BroadSubject', $broadSubject->id);
        $broadSubject->delete();

        return redirect()->route('broad-subjects.index')->with('success', 'Broad Subject berhasil dihapus.');
    }

    public function show(BroadSubject $broadSubject)
    {
        return redirect()->route('broad-subjects.index');
    }
}
