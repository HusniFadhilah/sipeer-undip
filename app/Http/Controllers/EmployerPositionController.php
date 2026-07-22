<?php

namespace App\Http\Controllers;

use App\Models\EmployerPosition;
use App\Services\AuditLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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
            if ($i === 1) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 2) $query->where('category', 'like', "%{$v}%");
            elseif ($i === 3) $query->where('sort_order', 'like', "%{$v}%");
            elseif ($i === 4) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 1) $query->orderBy('name', $orderDir);
        elseif ($orderCol === 2) $query->orderBy('category', $orderDir);
        elseif ($orderCol === 3) $query->orderBy('sort_order', $orderDir);
        elseif ($orderCol === 4) $query->orderBy('is_active', $orderDir);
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
                    '<input type="checkbox" class="bulk-row-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="' . e($p->id) . '">',
                    '<span class="font-medium">' . e($p->name) . '</span>',
                    '<span class="text-gray-500">' . e($p->category ?? '-') . '</span>',
                    '<span class="font-mono text-gray-500">' . e($p->sort_order) . '</span>',
                    $p->is_active
                        ? '<span class="badge-validated">' . $active . '</span>'
                        : '<span class="badge-need_revision">' . $inactive . '</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        . '<a href="' . route('employer-positions.edit', $p) . '" class="text-blue-500 hover:text-blue-700 text-xs font-medium">' . $edit . '</a>'
                        . '<form method="POST" action="' . route('employer-positions.destroy', $p) . '">' . csrf_field()
                        . '<input type="hidden" name="_method" value="DELETE">'
                        . '<button type="button" onclick="swalDelete(this.closest(\'form\'), ' . e(json_encode(__('admin.employer_position_delete_confirm'))) . ')" '
                        . 'class="text-red-500 hover:text-red-700 text-xs font-medium">' . $delete . '</button>'
                        . '</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create()
    {
        return view('admin.employer-positions.create');
    }

    public function createMultiple()
    {
        return view('admin.bulk-form', [
            'title' => 'Tambah Banyak Employer Position',
            'action' => route('employer-positions.store-multiple'),
            'backUrl' => route('employer-positions.index'),
            'mode' => 'create',
            'fields' => $this->bulkFields(),
            'rows' => old('rows', [['sort_order' => 0, 'is_active' => true]]),
        ]);
    }

    public function storeMultiple(Request $request)
    {
        $rows = $this->validateBulkRows($request);

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $row['is_active'] = (bool) ($row['is_active'] ?? false);
                $position = EmployerPosition::create($row);
                AuditLogService::log('create_employer_position', 'EmployerPosition', $position->id, ['name' => $position->name]);
            }
        });

        return redirect()->route('employer-positions.index')->with('success', 'Employer position berhasil ditambahkan.');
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

    public function editMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('employer-positions.index')->with('error', 'Pilih minimal satu data.');
        }

        $rows = EmployerPosition::whereIn('id', $ids)->get()->sortBy(fn($row) => array_search($row->id, $ids))->values();

        return view('admin.bulk-form', [
            'title' => 'Edit Multiple Employer Position',
            'action' => route('employer-positions.update-multiple'),
            'method' => 'PUT',
            'backUrl' => route('employer-positions.index'),
            'mode' => 'edit',
            'fields' => $this->bulkFields(),
            'rows' => old('rows', $rows->toArray()),
        ]);
    }

    public function update(Request $request, EmployerPosition $employerPosition)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:employer_positions,name,' . $employerPosition->id,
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

    public function updateMultiple(Request $request)
    {
        $rows = $this->validateBulkRows($request, true);

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $position = EmployerPosition::findOrFail($row['id']);
                $position->update([
                    'name' => $row['name'],
                    'category' => $row['category'] ?? null,
                    'sort_order' => $row['sort_order'] ?? 0,
                    'is_active' => (bool) ($row['is_active'] ?? false),
                ]);
                AuditLogService::log('update_employer_position', 'EmployerPosition', $position->id, ['name' => $position->name]);
            }
        });

        return redirect()->route('employer-positions.index')->with('success', 'Employer position berhasil diperbarui.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('employer-positions.index')->with('error', 'Pilih minimal satu data.');
        }

        try {
            DB::transaction(function () use ($ids) {
                EmployerPosition::whereIn('id', $ids)->get()->each(function (EmployerPosition $position) {
                    AuditLogService::log('delete_employer_position', 'EmployerPosition', $position->id, ['name' => $position->name]);
                    $position->delete();
                });
            });
        } catch (QueryException $e) {
            return redirect()->route('employer-positions.index')->with('error', 'Sebagian data tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->route('employer-positions.index')->with('success', count($ids) . ' data berhasil dihapus.');
    }

    private function bulkFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.position_name'), 'type' => 'text', 'required' => true, 'max' => 150],
            ['name' => 'category', 'label' => __('admin.position_category'), 'type' => 'text', 'max' => 100],
            ['name' => 'sort_order', 'label' => __('admin.sort_order'), 'type' => 'number', 'default' => 0, 'min' => 0, 'maxValue' => 65535],
            ['name' => 'is_active', 'label' => __('app.active'), 'type' => 'checkbox', 'default' => true],
        ];
    }

    private function validateBulkRows(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'rows' => ['required', 'array', 'min:1', 'max:50'],
            'rows.*.name' => ['required', 'string', 'max:150'],
            'rows.*.category' => ['nullable', 'string', 'max:100'],
            'rows.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'rows.*.is_active' => ['boolean'],
        ];

        if ($isUpdate) {
            $rules['rows.*.id'] = ['required', 'integer', 'exists:employer_positions,id'];
        }

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $isUpdate) {
            $seen = [];
            foreach ($request->input('rows', []) as $index => $row) {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name === '') continue;
                $key = mb_strtolower($name);
                if (isset($seen[$key])) $validator->errors()->add("rows.$index.name", 'Nama duplikat dengan baris lain.');
                $seen[$key] = true;
                $query = EmployerPosition::where('name', $name);
                if ($isUpdate && !empty($row['id'])) $query->where('id', '!=', $row['id']);
                if ($query->exists()) $validator->errors()->add("rows.$index.name", 'Nama sudah digunakan.');
            }
        });

        $validated = $validator->validate();
        return array_values(array_map(fn($row) => array_merge($row, ['sort_order' => $row['sort_order'] ?? 0]), $validated['rows']));
    }

    private function bulkIds(Request $request): array
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) $ids = explode(',', $ids);
        return collect($ids)->filter()->map(fn($id) => (int) $id)->unique()->values()->all();
    }
}
