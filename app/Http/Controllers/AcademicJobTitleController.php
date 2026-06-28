<?php

namespace App\Http\Controllers;

use App\Models\AcademicJobTitle;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class AcademicJobTitleController extends Controller
{
    public function index()
    {
        return view('admin.academic-job-titles.index');
    }

    public function datatable(Request $request)
    {
        $draw   = (int) $request->input('draw', 1);
        $start  = max((int) $request->input('start', 0), 0);
        $length = (int) $request->input('length', 10);
        $length = $length > 0 ? min($length, 100) : 10;
        $search = trim((string) $request->input('search.value', ''));
        $orderCol = (int) $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';

        $total = AcademicJobTitle::count();
        $query = AcademicJobTitle::query();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        foreach ($request->input('columns', []) as $i => $col) {
            $v = trim((string) data_get($col, 'search.value', ''));
            if ($v === '') continue;
            if ($i === 0) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 1) $query->where('sort_order', 'like', "%{$v}%");
            elseif ($i === 2) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 0) $query->orderBy('name', $orderDir);
        elseif ($orderCol === 1) $query->orderBy('sort_order', $orderDir);
        elseif ($orderCol === 2) $query->orderBy('is_active', $orderDir);
        else $query->orderBy('sort_order')->orderBy('name');

        $records = $query->skip($start)->take($length)->get();
        $active   = __('app.active');
        $inactive = __('app.inactive');
        $edit     = __('app.btn_edit');
        $delete   = __('app.btn_delete');
        $confirm  = __('admin.academic_job_title_delete_confirm');

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data' => $records->map(function ($t) use ($active, $inactive, $edit, $delete, $confirm) {
                return [
                    '<span class="font-medium">'.e($t->name).'</span>',
                    '<span class="font-mono text-gray-500">'.e($t->sort_order).'</span>',
                    $t->is_active
                        ? '<span class="badge-validated">'.$active.'</span>'
                        : '<span class="badge-need_revision">'.$inactive.'</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        .'<a href="'.route('academic-job-titles.edit', $t).'" class="text-blue-500 hover:text-blue-700 text-xs font-medium">'.$edit.'</a>'
                        .'<form method="POST" action="'.route('academic-job-titles.destroy', $t).'">'.csrf_field()
                        .'<input type="hidden" name="_method" value="DELETE">'
                        .'<button type="button" onclick="swalDelete(this.closest(\'form\'), '.e(json_encode($confirm)).')" '
                        .'class="text-red-500 hover:text-red-700 text-xs font-medium">'.$delete.'</button>'
                        .'</form></div>',
                ];
            })->all(),
        ]);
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
