<?php

namespace App\Http\Controllers;

use App\Models\EmployerIndustry;
use App\Services\AuditLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EmployerIndustryController extends Controller
{
    public function index()
    {
        return view('admin.employer-industries.index');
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

        $total = EmployerIndustry::count();
        $query = EmployerIndustry::query();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        foreach ($request->input('columns', []) as $i => $col) {
            $v = trim((string) data_get($col, 'search.value', ''));
            if ($v === '') continue;
            if ($i === 1) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 2) $query->where('sort_order', 'like', "%{$v}%");
            elseif ($i === 3) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 1) $query->orderBy('name', $orderDir);
        elseif ($orderCol === 2) $query->orderBy('sort_order', $orderDir);
        elseif ($orderCol === 3) $query->orderBy('is_active', $orderDir);
        else $query->orderBy('sort_order')->orderBy('name');

        $records = $query->skip($start)->take($length)->get();
        $active   = __('app.active');
        $inactive = __('app.inactive');
        $edit     = __('app.btn_edit');
        $delete   = __('app.btn_delete');
        $confirm  = __('admin.employer_industry_delete_confirm');

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data' => $records->map(function ($ind) use ($active, $inactive, $edit, $delete, $confirm) {
                return [
                    '<input type="checkbox" class="bulk-row-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="' . e($ind->id) . '">',
                    '<span class="font-medium">' . e($ind->name) . '</span>',
                    '<span class="font-mono text-gray-500">' . e($ind->sort_order) . '</span>',
                    $ind->is_active
                        ? '<span class="badge-validated">' . $active . '</span>'
                        : '<span class="badge-need_revision">' . $inactive . '</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        . '<a href="' . route('employer-industries.edit', $ind) . '" class="text-blue-500 hover:text-blue-700 text-xs font-medium">' . $edit . '</a>'
                        . '<form method="POST" action="' . route('employer-industries.destroy', $ind) . '">' . csrf_field()
                        . '<input type="hidden" name="_method" value="DELETE">'
                        . '<button type="button" onclick="swalDelete(this.closest(\'form\'), ' . e(json_encode($confirm)) . ')" '
                        . 'class="text-red-500 hover:text-red-700 text-xs font-medium">' . $delete . '</button>'
                        . '</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create()
    {
        return view('admin.employer-industries.create');
    }

    public function createMultiple()
    {
        return view('admin.bulk-form', [
            'title' => 'Tambah Banyak Employer Industry',
            'action' => route('employer-industries.store-multiple'),
            'backUrl' => route('employer-industries.index'),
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
                $industry = EmployerIndustry::create($row);
                AuditLogService::log('create_employer_industry', 'EmployerIndustry', $industry->id, ['name' => $industry->name]);
            }
        });

        return redirect()->route('employer-industries.index')->with('success', 'Employer industry berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:employer_industries',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        $industry = EmployerIndustry::create($data);
        AuditLogService::log('create_employer_industry', 'EmployerIndustry', $industry->id, ['name' => $industry->name]);

        return redirect()->route('employer-industries.index')->with('success', __('admin.employer_industry_created'));
    }

    public function edit(EmployerIndustry $employerIndustry)
    {
        return view('admin.employer-industries.edit', compact('employerIndustry'));
    }

    public function editMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('employer-industries.index')->with('error', 'Pilih minimal satu data.');
        }

        $rows = EmployerIndustry::whereIn('id', $ids)->get()->sortBy(fn($row) => array_search($row->id, $ids))->values();

        return view('admin.bulk-form', [
            'title' => 'Edit Multiple Employer Industry',
            'action' => route('employer-industries.update-multiple'),
            'method' => 'PUT',
            'backUrl' => route('employer-industries.index'),
            'mode' => 'edit',
            'fields' => $this->bulkFields(),
            'rows' => old('rows', $rows->toArray()),
        ]);
    }

    public function update(Request $request, EmployerIndustry $employerIndustry)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:employer_industries,name,' . $employerIndustry->id,
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_active' => 'boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $employerIndustry->update($data);
        AuditLogService::log('update_employer_industry', 'EmployerIndustry', $employerIndustry->id, ['name' => $employerIndustry->name]);

        return redirect()->route('employer-industries.index')->with('success', __('admin.employer_industry_updated'));
    }

    public function destroy(EmployerIndustry $employerIndustry)
    {
        AuditLogService::log('delete_employer_industry', 'EmployerIndustry', $employerIndustry->id, ['name' => $employerIndustry->name]);
        $employerIndustry->delete();

        return redirect()->route('employer-industries.index')->with('success', __('admin.employer_industry_deleted'));
    }

    public function updateMultiple(Request $request)
    {
        $rows = $this->validateBulkRows($request, true);

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $industry = EmployerIndustry::findOrFail($row['id']);
                $industry->update([
                    'name' => $row['name'],
                    'sort_order' => $row['sort_order'] ?? 0,
                    'is_active' => (bool) ($row['is_active'] ?? false),
                ]);
                AuditLogService::log('update_employer_industry', 'EmployerIndustry', $industry->id, ['name' => $industry->name]);
            }
        });

        return redirect()->route('employer-industries.index')->with('success', 'Employer industry berhasil diperbarui.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('employer-industries.index')->with('error', 'Pilih minimal satu data.');
        }

        try {
            DB::transaction(function () use ($ids) {
                EmployerIndustry::whereIn('id', $ids)->get()->each(function (EmployerIndustry $industry) {
                    AuditLogService::log('delete_employer_industry', 'EmployerIndustry', $industry->id, ['name' => $industry->name]);
                    $industry->delete();
                });
            });
        } catch (QueryException $e) {
            return redirect()->route('employer-industries.index')->with('error', 'Sebagian data tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->route('employer-industries.index')->with('success', count($ids) . ' data berhasil dihapus.');
    }

    private function bulkFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.employer_industry_name'), 'type' => 'text', 'required' => true, 'max' => 150],
            ['name' => 'sort_order', 'label' => __('admin.sort_order'), 'type' => 'number', 'default' => 0, 'min' => 0, 'maxValue' => 65535],
            ['name' => 'is_active', 'label' => __('app.active'), 'type' => 'checkbox', 'default' => true],
        ];
    }

    private function validateBulkRows(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'rows' => ['required', 'array', 'min:1', 'max:50'],
            'rows.*.name' => ['required', 'string', 'max:150'],
            'rows.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'rows.*.is_active' => ['boolean'],
        ];

        if ($isUpdate) {
            $rules['rows.*.id'] = ['required', 'integer', 'exists:employer_industries,id'];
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
                $query = EmployerIndustry::where('name', $name);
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
