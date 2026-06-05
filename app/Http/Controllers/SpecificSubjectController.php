<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Models\SpecificSubject;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class SpecificSubjectController extends Controller
{
    public function index(Request $request)
    {
        $subjects = SpecificSubject::with('broadSubject')
            ->when($request->broad_subject_id, fn($q) => $q->where('broad_subject_id', $request->broad_subject_id))
            ->orderBy('broad_subject_id')->orderBy('sort_order')
            ->get();
        $broadSubjects = BroadSubject::orderBy('sort_order')->get();

        return view('admin.specific-subjects.index', compact('subjects', 'broadSubjects'));
    }

    public function create()
    {
        $broadSubjects = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.specific-subjects.create', compact('broadSubjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'broad_subject_id' => 'required|exists:broad_subjects,id',
            'name' => 'required|string|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $subject = SpecificSubject::create($data);
        AuditLogService::log('create_specific_subject', 'SpecificSubject', $subject->id);

        return redirect()->route('specific-subjects.index')->with('success', 'Specific Subject berhasil ditambahkan.');
    }

    public function edit(SpecificSubject $specificSubject)
    {
        $broadSubjects = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.specific-subjects.edit', compact('specificSubject', 'broadSubjects'));
    }

    public function update(Request $request, SpecificSubject $specificSubject)
    {
        $data = $request->validate([
            'broad_subject_id' => 'required|exists:broad_subjects,id',
            'name' => 'required|string|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $specificSubject->update($data);
        AuditLogService::log('update_specific_subject', 'SpecificSubject', $specificSubject->id);

        return redirect()->route('specific-subjects.index')->with('success', 'Specific Subject berhasil diperbarui.');
    }

    public function destroy(SpecificSubject $specificSubject)
    {
        AuditLogService::log('delete_specific_subject', 'SpecificSubject', $specificSubject->id);
        $specificSubject->delete();

        return redirect()->route('specific-subjects.index')->with('success', 'Specific Subject berhasil dihapus.');
    }

    public function show(SpecificSubject $specificSubject)
    {
        return redirect()->route('specific-subjects.index');
    }
}
