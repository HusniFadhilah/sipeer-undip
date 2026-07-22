<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Models\SpecificSubject;
use App\Services\AuditLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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
            if ($i === 1) {
                $query->whereHas('broadSubject', fn($bs) => $bs->where('name', 'like', "%{$v}%"));
            } elseif ($i === 2) {
                $query->where('name', 'like', "%{$v}%");
            } elseif ($i === 3) {
                $query->where('sort_order', 'like', "%{$v}%");
            } elseif ($i === 4) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 1) {
            $query->orderBy(
                BroadSubject::select('name')->whereColumn('broad_subjects.id', 'specific_subjects.broad_subject_id'),
                $orderDir
            );
        } elseif ($orderCol === 2) {
            $query->orderBy('name', $orderDir);
        } elseif ($orderCol === 3) {
            $query->orderBy('sort_order', $orderDir);
        } elseif ($orderCol === 4) {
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
                    '<input type="checkbox" class="bulk-row-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="' . e($s->id) . '">',
                    '<span class="text-gray-500 text-xs">' . e($s->broadSubject?->name) . '</span>',
                    '<span class="font-medium">' . e($s->name) . '</span>',
                    '<span class="text-gray-400">' . e($s->sort_order) . '</span>',
                    $s->is_active
                        ? '<span class="badge-validated">' . $active . '</span>'
                        : '<span class="badge-need_revision">' . $inactive . '</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        . '<a href="' . route('specific-subjects.edit', $s) . '" class="text-blue-500 text-xs font-medium">' . $edit . '</a>'
                        . '<form method="POST" action="' . route('specific-subjects.destroy', $s) . '">' . csrf_field()
                        . '<input type="hidden" name="_method" value="DELETE">'
                        . '<button type="button" onclick="swalDelete(this.closest(\'form\'), ' . e(json_encode(__('admin.specific_subject_delete_confirm'))) . ')" '
                        . 'class="text-red-500 text-xs font-medium">' . $delete . '</button>'
                        . '</form></div>',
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

    public function createMultiple(Request $request)
    {
        $type = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';

        return view('admin.bulk-form', [
            'title' => 'Tambah Banyak Specific Subject',
            'action' => route('specific-subjects.store-multiple'),
            'backUrl' => route('specific-subjects.index', ['type' => $type]),
            'hidden' => ['type' => $type],
            'mode' => 'create',
            'fields' => $this->bulkFields($type),
            'rows' => old('rows', [['sort_order' => 0, 'is_active' => true]]),
        ]);
    }

    public function storeMultiple(Request $request)
    {
        $type = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';
        $rows = $this->validateBulkRows($request);

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $row['is_active'] = (bool) ($row['is_active'] ?? false);
                $subject = SpecificSubject::create($row);
                AuditLogService::log('create_specific_subject', 'SpecificSubject', $subject->id);
            }
        });

        return redirect()->route('specific-subjects.index', ['type' => $type])->with('success', 'Specific subject berhasil ditambahkan.');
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

    public function editMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('specific-subjects.index')->with('error', 'Pilih minimal satu data.');
        }

        $rows = SpecificSubject::with('broadSubject')->whereIn('id', $ids)->get()->sortBy(fn($row) => array_search($row->id, $ids))->values();
        $type = $rows->first()?->broadSubject?->type ?? 'academic';

        return view('admin.bulk-form', [
            'title' => 'Edit Multiple Specific Subject',
            'action' => route('specific-subjects.update-multiple'),
            'method' => 'PUT',
            'backUrl' => route('specific-subjects.index', ['type' => $type]),
            'hidden' => ['type' => $type],
            'mode' => 'edit',
            'fields' => $this->bulkFields($type),
            'rows' => old('rows', $rows->toArray()),
        ]);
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

    public function updateMultiple(Request $request)
    {
        $type = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';
        $rows = $this->validateBulkRows($request, true);

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $subject = SpecificSubject::findOrFail($row['id']);
                $subject->update([
                    'broad_subject_id' => $row['broad_subject_id'],
                    'name' => $row['name'],
                    'sort_order' => $row['sort_order'] ?? 0,
                    'is_active' => (bool) ($row['is_active'] ?? false),
                ]);
                AuditLogService::log('update_specific_subject', 'SpecificSubject', $subject->id);
            }
        });

        return redirect()->route('specific-subjects.index', ['type' => $type])->with('success', 'Specific subject berhasil diperbarui.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('specific-subjects.index')->with('error', 'Pilih minimal satu data.');
        }

        try {
            DB::transaction(function () use ($ids) {
                SpecificSubject::whereIn('id', $ids)->get()->each(function (SpecificSubject $subject) {
                    AuditLogService::log('delete_specific_subject', 'SpecificSubject', $subject->id);
                    $subject->delete();
                });
            });
        } catch (QueryException $e) {
            return redirect()->route('specific-subjects.index')->with('error', 'Sebagian data tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->route('specific-subjects.index')->with('success', count($ids) . ' data berhasil dihapus.');
    }

    public function show(SpecificSubject $specificSubject)
    {
        return redirect()->route('specific-subjects.index');
    }

    private function bulkFields(string $type): array
    {
        $options = BroadSubject::ofType($type)->where('is_active', true)->orderBy('sort_order')->pluck('name', 'id')->all();

        return [
            ['name' => 'broad_subject_id', 'label' => 'Broad Subject', 'type' => 'select', 'required' => true, 'options' => $options],
            ['name' => 'name', 'label' => 'Specific Subject', 'type' => 'text', 'required' => true, 'max' => 255],
            ['name' => 'sort_order', 'label' => __('admin.sort_order'), 'type' => 'number', 'default' => 0, 'min' => 0],
            ['name' => 'is_active', 'label' => __('app.active'), 'type' => 'checkbox', 'default' => true],
        ];
    }

    private function validateBulkRows(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'rows' => ['required', 'array', 'min:1', 'max:50'],
            'rows.*.broad_subject_id' => ['required', 'exists:broad_subjects,id'],
            'rows.*.name' => ['required', 'string', 'max:255'],
            'rows.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'rows.*.is_active' => ['boolean'],
        ];

        if ($isUpdate) {
            $rules['rows.*.id'] = ['required', 'integer', 'exists:specific_subjects,id'];
        }

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $isUpdate) {
            $seen = [];
            foreach ($request->input('rows', []) as $index => $row) {
                $broadId = $row['broad_subject_id'] ?? null;
                $name = trim((string) ($row['name'] ?? ''));
                if (!$broadId || $name === '') continue;

                $key = $broadId . '|' . mb_strtolower($name);
                if (isset($seen[$key])) {
                    $validator->errors()->add("rows.$index.name", 'Nama duplikat dengan baris lain pada broad subject yang sama.');
                }
                $seen[$key] = true;

                $query = SpecificSubject::where('broad_subject_id', $broadId)->where('name', $name);
                if ($isUpdate && !empty($row['id'])) {
                    $query->where('id', '!=', $row['id']);
                }
                if ($query->exists()) {
                    $validator->errors()->add("rows.$index.name", 'Nama sudah digunakan pada broad subject tersebut.');
                }
            }
        });

        $validated = $validator->validate();

        return array_values(array_map(function ($row) {
            $row['sort_order'] = $row['sort_order'] ?? 0;
            return $row;
        }, $validated['rows']));
    }

    private function bulkIds(Request $request): array
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        return collect($ids)->filter()->map(fn($id) => (int) $id)->unique()->values()->all();
    }
}
