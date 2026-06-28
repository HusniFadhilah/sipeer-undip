<?php

namespace App\Http\Controllers;

use App\Models\EmployerPosition;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class EmployerPositionController extends Controller
{
    public function index()
    {
        return view('admin.employer-positions.index');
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

        $total = EmployerPosition::count();
        $query = EmployerPosition::query();

        if ($search !== '') {
            $query->where(fn($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%"));
        }

        foreach ($request->input('columns', []) as $i => $col) {
            $v = trim((string) data_get($col, 'search.value', ''));
            if ($v === '') continue;
            if ($i === 0) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 1) $query->where('category', 'like', "%{$v}%");
            elseif ($i === 2) $query->where('sort_order', 'like', "%{$v}%");
            elseif ($i === 3) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 0) $query->orderBy('name', $orderDir);
        elseif ($orderCol === 1) $query->orderBy('category', $orderDir);
        elseif ($orderCol === 2) $query->orderBy('sort_order', $orderDir);
        elseif ($orderCol === 3) $query->orderBy('is_active', $orderDir);
        else $query->orderBy('sort_order')->orderBy('name');

        $records = $query->skip($start)->take($length)->get();
        $active   = __('app.active');
        $inactive = __('app.inactive');
        $edit     = __('app.btn_edit');
        $delete   = __('app.btn_delete');

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data' => $records->map(function ($p) use ($active, $inactive, $edit, $delete) {
                return [
                    '<span class="font-medium">'.e($p->name).'</span>',
                    '<span class="text-gray-500">'.e($p->category ?? '-').'</span>',
                    '<span class="font-mono text-gray-500">'.e($p->sort_order).'</span>',
                    $p->is_active
                        ? '<span class="badge-validated">'.$active.'</span>'
                        : '<span class="badge-need_revision">'.$inactive.'</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        .'<a href="'.route('employer-positions.edit', $p).'" class="text-blue-500 hover:text-blue-700 text-xs font-medium">'.$edit.'</a>'
                        .'<form method="POST" action="'.route('employer-positions.destroy', $p).'">'.csrf_field()
                        .'<input type="hidden" name="_method" value="DELETE">'
                        .'<button type="button" onclick="swalDelete(this.closest(\'form\'), '.e(json_encode(__('admin.employer_position_delete_confirm'))).')" '
                        .'class="text-red-500 hover:text-red-700 text-xs font-medium">'.$delete.'</button>'
                        .'</form></div>',
                ];
            })->all(),
        ]);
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
