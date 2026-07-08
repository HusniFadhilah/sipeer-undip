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
        $type = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';
        $broadSubjects = BroadSubject::ofType($type)->orderBy('sort_order')->get();
        return view('admin.specific-subjects.index', compact('broadSubjects'));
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
        $bsId   = $request->input('broad_subject_id');
        $type   = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';

        $total = SpecificSubject::ofType($type)->count();
        $query = SpecificSubject::ofType($type);

        if ($bsId) {
            $query->where('broad_subject_id', $bsId);
        }

        if ($search !== '') {
            $query->where(fn($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhereHas('broadSubject', fn($bs) => $bs->where('name', 'like', "%{$search}%")));
        }

        foreach ($request->input('columns', []) as $i => $col) {
            $v = trim((string) data_get($col, 'search.value', ''));
            if ($v === '') continue;
            if ($i === 0) {
                $query->whereHas('broadSubject', fn($bs) => $bs->where('name', 'like', "%{$v}%"));
            } elseif ($i === 1) {
                $query->where('name', 'like', "%{$v}%");
            } elseif ($i === 2) {
                $query->where('sort_order', 'like', "%{$v}%");
            } elseif ($i === 3) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 0) {
            $query->orderBy(
                BroadSubject::select('name')->whereColumn('broad_subjects.id', 'specific_subjects.broad_subject_id'),
                $orderDir
            );
        } elseif ($orderCol === 1) {
            $query->orderBy('name', $orderDir);
        } elseif ($orderCol === 2) {
            $query->orderBy('sort_order', $orderDir);
        } elseif ($orderCol === 3) {
            $query->orderBy('is_active', $orderDir);
        } else {
            $query->orderBy('broad_subject_id')->orderBy('sort_order');
        }

        $records = $query->with('broadSubject')->skip($start)->take($length)->get();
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
                    '<span class="text-gray-500 text-xs">'.e($s->broadSubject?->name).'</span>',
                    '<span class="font-medium">'.e($s->name).'</span>',
                    '<span class="text-gray-400">'.e($s->sort_order).'</span>',
                    $s->is_active
                        ? '<span class="badge-validated">'.$active.'</span>'
                        : '<span class="badge-need_revision">'.$inactive.'</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        .'<a href="'.route('specific-subjects.edit', $s).'" class="text-blue-500 text-xs font-medium">'.$edit.'</a>'
                        .'<form method="POST" action="'.route('specific-subjects.destroy', $s).'">'.csrf_field()
                        .'<input type="hidden" name="_method" value="DELETE">'
                        .'<button type="button" onclick="swalDelete(this.closest(\'form\'), '.e(json_encode(__('admin.specific_subject_delete_confirm'))).')" '
                        .'class="text-red-500 text-xs font-medium">'.$delete.'</button>'
                        .'</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create(Request $request)
    {
        $type = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';
        $broadSubjects = BroadSubject::ofType($type)->where('is_active', true)->orderBy('sort_order')->get();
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

        $type = BroadSubject::find($data['broad_subject_id'])?->type ?? 'academic';
        return redirect()->route('specific-subjects.index', ['type' => $type])->with('success', __('admin.specific_subject_created'));
    }

    public function edit(SpecificSubject $specificSubject)
    {
        $type = $specificSubject->broadSubject?->type ?? 'academic';
        $broadSubjects = BroadSubject::ofType($type)->where('is_active', true)->orderBy('sort_order')->get();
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

        $type = BroadSubject::find($data['broad_subject_id'])?->type ?? 'academic';
        return redirect()->route('specific-subjects.index', ['type' => $type])->with('success', __('admin.specific_subject_updated'));
    }

    public function destroy(SpecificSubject $specificSubject)
    {
        AuditLogService::log('delete_specific_subject', 'SpecificSubject', $specificSubject->id);
        $specificSubject->delete();

        return redirect()->route('specific-subjects.index')->with('success', __('admin.specific_subject_deleted'));
    }

    public function show(SpecificSubject $specificSubject)
    {
        return redirect()->route('specific-subjects.index');
    }
}
