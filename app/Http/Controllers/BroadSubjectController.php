<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BroadSubjectController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.broad-subjects.index');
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
        $type   = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';

        $total = BroadSubject::ofType($type)->count();
        $query = BroadSubject::ofType($type)->withCount('specificSubjects');

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        foreach ($request->input('columns', []) as $i => $col) {
            $v = trim((string) data_get($col, 'search.value', ''));
            if ($v === '') continue;
            if ($i === 0) $query->where('sort_order', 'like', "%{$v}%");
            elseif ($i === 1) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 3) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 0) $query->orderBy('sort_order', $orderDir);
        elseif ($orderCol === 1) $query->orderBy('name', $orderDir);
        elseif ($orderCol === 2) $query->orderBy('specific_subjects_count', $orderDir);
        elseif ($orderCol === 3) $query->orderBy('is_active', $orderDir);
        else $query->orderBy('sort_order');

        $records = $query->skip($start)->take($length)->get();
        $active   = __('app.active');
        $inactive = __('app.inactive');
        $edit     = __('app.btn_edit');
        $delete   = __('app.btn_delete');

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data' => $records->map(function ($s) use ($active, $inactive, $edit, $delete) {
                return [
                    '<span class="text-gray-400">'.e($s->sort_order).'</span>',
                    '<span class="font-medium">'.e($s->name).'</span>',
                    (string) $s->specific_subjects_count,
                    $s->is_active
                        ? '<span class="badge-validated">'.$active.'</span>'
                        : '<span class="badge-need_revision">'.$inactive.'</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        .'<a href="'.route('broad-subjects.edit', $s).'" class="text-blue-500 text-xs font-medium">'.$edit.'</a>'
                        .'<form method="POST" action="'.route('broad-subjects.destroy', $s).'">'.csrf_field()
                        .'<input type="hidden" name="_method" value="DELETE">'
                        .'<button type="button" onclick="swalDelete(this.closest(\'form\'), '.e(json_encode(__('admin.broad_subject_delete_confirm'))).')" '
                        .'class="text-red-500 text-xs font-medium">'.$delete.'</button>'
                        .'</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create()
    {
        return view('admin.broad-subjects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:academic,employer',
            'name' => ['required', 'string', 'max:255', Rule::unique('broad_subjects')->where('type', $request->input('type'))],
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $subject = BroadSubject::create($data);
        AuditLogService::log('create_broad_subject', 'BroadSubject', $subject->id);

        return redirect()->route('broad-subjects.index', ['type' => $data['type']])->with('success', __('admin.broad_subject_created'));
    }

    public function edit(BroadSubject $broadSubject)
    {
        return view('admin.broad-subjects.edit', compact('broadSubject'));
    }

    public function update(Request $request, BroadSubject $broadSubject)
    {
        $data = $request->validate([
            'type' => 'required|in:academic,employer',
            'name' => ['required', 'string', 'max:255', Rule::unique('broad_subjects')->where('type', $request->input('type'))->ignore($broadSubject->id)],
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $broadSubject->update($data);
        AuditLogService::log('update_broad_subject', 'BroadSubject', $broadSubject->id);

        return redirect()->route('broad-subjects.index', ['type' => $data['type']])->with('success', __('admin.broad_subject_updated'));
    }

    public function destroy(BroadSubject $broadSubject)
    {
        AuditLogService::log('delete_broad_subject', 'BroadSubject', $broadSubject->id);
        $broadSubject->delete();

        return redirect()->route('broad-subjects.index')->with('success', __('admin.broad_subject_deleted'));
    }

    public function show(BroadSubject $broadSubject)
    {
        return redirect()->route('broad-subjects.index');
    }
}
