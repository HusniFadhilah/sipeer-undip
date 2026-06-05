<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::orderBy('code')->get();
        return view('admin.faculties.index', compact('faculties'));
    }

    public function create()
    {
        return view('admin.faculties.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:faculties',
            'name' => 'required|string|max:255',
            'pic_name' => 'nullable|string|max:255',
            'pic_email' => 'nullable|email|max:255',
            'pic_phone' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $faculty = Faculty::create($data);
        AuditLogService::log('create_faculty', 'Faculty', $faculty->id, ['name' => $faculty->name]);

        return redirect()->route('faculties.index')->with('success', 'Fakultas berhasil ditambahkan.');
    }

    public function show(Faculty $faculty)
    {
        return view('admin.faculties.show', compact('faculty'));
    }

    public function edit(Faculty $faculty)
    {
        return view('admin.faculties.edit', compact('faculty'));
    }

    public function update(Request $request, Faculty $faculty)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:faculties,code,'.$faculty->id,
            'name' => 'required|string|max:255',
            'pic_name' => 'nullable|string|max:255',
            'pic_email' => 'nullable|email|max:255',
            'pic_phone' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $faculty->update($data);
        AuditLogService::log('update_faculty', 'Faculty', $faculty->id, ['name' => $faculty->name]);

        return redirect()->route('faculties.index')->with('success', 'Fakultas berhasil diperbarui.');
    }

    public function destroy(Faculty $faculty)
    {
        AuditLogService::log('delete_faculty', 'Faculty', $faculty->id, ['name' => $faculty->name]);
        $faculty->delete();

        return redirect()->route('faculties.index')->with('success', 'Fakultas berhasil dihapus.');
    }
}
