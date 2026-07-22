<?php

namespace App\Http\Controllers;

use App\Models\BroadSubject;
use App\Services\AuditLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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
            if ($i === 1) $query->where('sort_order', 'like', "%{$v}%");
            elseif ($i === 2) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 4) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 1) $query->orderBy('sort_order', $orderDir);
        elseif ($orderCol === 2) $query->orderBy('name', $orderDir);
        elseif ($orderCol === 3) $query->orderBy('specific_subjects_count', $orderDir);
        elseif ($orderCol === 4) $query->orderBy('is_active', $orderDir);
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
                    '<input type="checkbox" class="bulk-row-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="' . e($s->id) . '">',
                    '<span class="text-gray-400">' . e($s->sort_order) . '</span>',
                    '<span class="font-medium">' . e($s->name) . '</span>',
                    (string) $s->specific_subjects_count,
                    $s->is_active
                        ? '<span class="badge-validated">' . $active . '</span>'
                        : '<span class="badge-need_revision">' . $inactive . '</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        . '<a href="' . route('broad-subjects.edit', $s) . '" class="text-blue-500 text-xs font-medium">' . $edit . '</a>'
                        . '<form method="POST" action="' . route('broad-subjects.destroy', $s) . '">' . csrf_field()
                        . '<input type="hidden" name="_method" value="DELETE">'
                        . '<button type="button" onclick="swalDelete(this.closest(\'form\'), ' . e(json_encode(__('admin.broad_subject_delete_confirm'))) . ')" '
                        . 'class="text-red-500 text-xs font-medium">' . $delete . '</button>'
                        . '</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create()
    {
        return view('admin.broad-subjects.create');
    }

    public function createMultiple(Request $request)
    {
        $type = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';

        return view('admin.bulk-form', [
            'title' => 'Tambah Banyak Broad Subject',
            'action' => route('broad-subjects.store-multiple'),
            'backUrl' => route('broad-subjects.index', ['type' => $type]),
            'hidden' => ['type' => $type],
            'mode' => 'create',
            'fields' => $this->bulkFields($type),
            'rows' => old('rows', [['type' => $type, 'sort_order' => 0, 'is_active' => true]]),
        ]);
    }

    public function storeMultiple(Request $request)
    {
        $type = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';
        $rows = $this->validateBulkRows($request);

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $row['is_active'] = (bool) ($row['is_active'] ?? false);
                $subject = BroadSubject::create($row);
                AuditLogService::log('create_broad_subject', 'BroadSubject', $subject->id);
            }
        });

        return redirect()->route('broad-subjects.index', ['type' => $type])->with('success', 'Broad subject berhasil ditambahkan.');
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

    public function editMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('broad-subjects.index')->with('error', 'Pilih minimal satu data.');
        }

        $rows = BroadSubject::whereIn('id', $ids)->get()->sortBy(fn($row) => array_search($row->id, $ids))->values();
        $type = $rows->first()?->type ?? 'academic';

        return view('admin.bulk-form', [
            'title' => 'Edit Multiple Broad Subject',
            'action' => route('broad-subjects.update-multiple'),
            'method' => 'PUT',
            'backUrl' => route('broad-subjects.index', ['type' => $type]),
            'hidden' => ['type' => $type],
            'mode' => 'edit',
            'fields' => $this->bulkFields($type),
            'rows' => old('rows', $rows->toArray()),
        ]);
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

    public function updateMultiple(Request $request)
    {
        $type = in_array($request->input('type'), ['academic', 'employer']) ? $request->input('type') : 'academic';
        $rows = $this->validateBulkRows($request, true);

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $subject = BroadSubject::findOrFail($row['id']);
                $subject->update([
                    'type' => $row['type'],
                    'name' => $row['name'],
                    'sort_order' => $row['sort_order'] ?? 0,
                    'is_active' => (bool) ($row['is_active'] ?? false),
                ]);
                AuditLogService::log('update_broad_subject', 'BroadSubject', $subject->id);
            }
        });

        return redirect()->route('broad-subjects.index', ['type' => $type])->with('success', 'Broad subject berhasil diperbarui.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('broad-subjects.index')->with('error', 'Pilih minimal satu data.');
        }

        try {
            DB::transaction(function () use ($ids) {
                BroadSubject::whereIn('id', $ids)->get()->each(function (BroadSubject $subject) {
                    AuditLogService::log('delete_broad_subject', 'BroadSubject', $subject->id);
                    $subject->delete();
                });
            });
        } catch (QueryException $e) {
            return redirect()->route('broad-subjects.index')->with('error', 'Sebagian data tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->route('broad-subjects.index')->with('success', count($ids) . ' data berhasil dihapus.');
    }

    public function show(BroadSubject $broadSubject)
    {
        return redirect()->route('broad-subjects.index');
    }

    private function bulkFields(string $type): array
    {
        return [
            ['name' => 'type', 'label' => 'Tipe Peer', 'type' => 'select', 'required' => true, 'default' => $type, 'options' => ['academic' => __('peer.academic_peer'), 'employer' => __('peer.employer_peer')]],
            ['name' => 'name', 'label' => __('admin.name'), 'type' => 'text', 'required' => true, 'max' => 255],
            ['name' => 'sort_order', 'label' => __('admin.sort_order'), 'type' => 'number', 'default' => 0, 'min' => 0],
            ['name' => 'is_active', 'label' => __('app.active'), 'type' => 'checkbox', 'default' => true],
        ];
    }

    private function validateBulkRows(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'rows' => ['required', 'array', 'min:1', 'max:50'],
            'rows.*.type' => ['required', 'in:academic,employer'],
            'rows.*.name' => ['required', 'string', 'max:255'],
            'rows.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'rows.*.is_active' => ['boolean'],
        ];

        if ($isUpdate) {
            $rules['rows.*.id'] = ['required', 'integer', 'exists:broad_subjects,id'];
        }

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $isUpdate) {
            $seen = [];
            foreach ($request->input('rows', []) as $index => $row) {
                $type = $row['type'] ?? null;
                $name = trim((string) ($row['name'] ?? ''));
                if (!$type || $name === '') continue;

                $key = $type . '|' . mb_strtolower($name);
                if (isset($seen[$key])) {
                    $validator->errors()->add("rows.$index.name", 'Nama duplikat dengan baris lain.');
                }
                $seen[$key] = true;

                $query = BroadSubject::where('type', $type)->where('name', $name);
                if ($isUpdate && !empty($row['id'])) {
                    $query->where('id', '!=', $row['id']);
                }
                if ($query->exists()) {
                    $validator->errors()->add("rows.$index.name", 'Nama sudah digunakan.');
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
