<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        return view('admin.faculties.index');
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

        $total = Faculty::count();
        $query = Faculty::query();

        if ($search !== '') {
            $query->where(fn($q) => $q
                ->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('pic_name', 'like', "%{$search}%")
                ->orWhere('pic_email', 'like', "%{$search}%"));
        }

        foreach ($request->input('columns', []) as $i => $col) {
            $v = trim((string) data_get($col, 'search.value', ''));
            if ($v === '') continue;
            if ($i === 0) $query->where('code', 'like', "%{$v}%");
            elseif ($i === 1) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 2) $query->where('pic_name', 'like', "%{$v}%");
            elseif ($i === 3) $query->where('pic_email', 'like', "%{$v}%");
            elseif ($i === 4) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        $colMap = ['code', 'name', 'pic_name', 'pic_email', 'is_active'];
        $orderField = $colMap[$orderCol] ?? null;
        if ($orderField) $query->orderBy($orderField, $orderDir);
        else $query->orderBy('code');

        $records = $query->skip($start)->take($length)->get();
        $active   = __('app.active');
        $inactive = __('app.inactive');
        $dlLabel  = __('admin.downloads');
        $edit     = __('app.btn_edit');
        $delete   = __('app.btn_delete');

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data' => $records->map(function ($f) use ($active, $inactive, $dlLabel, $edit, $delete) {
                return [
                    '<span class="font-mono font-semibold text-sipeer">'.e($f->code).'</span>',
                    '<span class="font-medium">'.e($f->name).'</span>',
                    e($f->pic_name),
                    e($f->pic_email),
                    $f->is_active
                        ? '<span class="badge-validated">'.$active.'</span>'
                        : '<span class="badge-need_revision">'.$inactive.'</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        .'<a href="'.route('faculty-downloads.index', $f).'" class="text-sipeer hover:text-orange-700 text-xs font-medium">'.$dlLabel.'</a>'
                        .'<a href="'.route('faculties.edit', $f).'" class="text-blue-500 hover:text-blue-700 text-xs font-medium">'.$edit.'</a>'
                        .'<form method="POST" action="'.route('faculties.destroy', $f).'">'.csrf_field()
                        .'<input type="hidden" name="_method" value="DELETE">'
                        .'<button type="button" onclick="swalDelete(this.closest(\'form\'), '.e(json_encode(__('admin.faculty_delete_confirm'))).')" '
                        .'class="text-red-500 hover:text-red-700 text-xs font-medium">'.$delete.'</button>'
                        .'</form></div>',
                ];
            })->all(),
        ]);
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

        return redirect()->route('faculties.index')->with('success', __('admin.faculty_created'));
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

        return redirect()->route('faculties.index')->with('success', __('admin.faculty_updated'));
    }

    public function destroy(Faculty $faculty)
    {
        AuditLogService::log('delete_faculty', 'Faculty', $faculty->id, ['name' => $faculty->name]);
        $faculty->delete();

        return redirect()->route('faculties.index')->with('success', __('admin.faculty_deleted'));
    }
}
