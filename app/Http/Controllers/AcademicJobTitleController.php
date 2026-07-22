<?php

namespace App\Http\Controllers;

use App\Models\AcademicJobTitle;
use App\Services\AuditLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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
        $confirm  = __('admin.academic_job_title_delete_confirm');

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data' => $records->map(function ($t) use ($active, $inactive, $edit, $delete, $confirm) {
                return [
                    '<input type="checkbox" class="bulk-row-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="' . e($t->id) . '">',
                    '<span class="font-medium">' . e($t->name) . '</span>',
                    '<span class="font-mono text-gray-500">' . e($t->sort_order) . '</span>',
                    $t->is_active
                        ? '<span class="badge-validated">' . $active . '</span>'
                        : '<span class="badge-need_revision">' . $inactive . '</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        . '<a href="' . route('academic-job-titles.edit', $t) . '" class="text-blue-500 hover:text-blue-700 text-xs font-medium">' . $edit . '</a>'
                        . '<form method="POST" action="' . route('academic-job-titles.destroy', $t) . '">' . csrf_field()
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
        return view('admin.academic-job-titles.create');
    }

    public function createMultiple()
    {
        return view('admin.bulk-form', [
            'title' => 'Tambah Banyak Academic Job Title',
            'action' => route('academic-job-titles.store-multiple'),
            'backUrl' => route('academic-job-titles.index'),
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
                $title = AcademicJobTitle::create($row);
                AuditLogService::log('create_academic_job_title', 'AcademicJobTitle', $title->id, ['name' => $title->name]);
            }
        });

        return redirect()->route('academic-job-titles.index')->with('success', 'Academic job title berhasil ditambahkan.');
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

    public function editMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('academic-job-titles.index')->with('error', 'Pilih minimal satu data.');
        }

        $rows = AcademicJobTitle::whereIn('id', $ids)->get()->sortBy(fn($row) => array_search($row->id, $ids))->values();

        return view('admin.bulk-form', [
            'title' => 'Edit Multiple Academic Job Title',
            'action' => route('academic-job-titles.update-multiple'),
            'method' => 'PUT',
            'backUrl' => route('academic-job-titles.index'),
            'mode' => 'edit',
            'fields' => $this->bulkFields(),
            'rows' => old('rows', $rows->toArray()),
        ]);
    }

    public function update(Request $request, AcademicJobTitle $academicJobTitle)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:academic_job_titles,name,' . $academicJobTitle->id,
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

    public function updateMultiple(Request $request)
    {
        $rows = $this->validateBulkRows($request, true);

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $title = AcademicJobTitle::findOrFail($row['id']);
                $title->update([
                    'name' => $row['name'],
                    'sort_order' => $row['sort_order'] ?? 0,
                    'is_active' => (bool) ($row['is_active'] ?? false),
                ]);
                AuditLogService::log('update_academic_job_title', 'AcademicJobTitle', $title->id, ['name' => $title->name]);
            }
        });

        return redirect()->route('academic-job-titles.index')->with('success', 'Academic job title berhasil diperbarui.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) {
            return redirect()->route('academic-job-titles.index')->with('error', 'Pilih minimal satu data.');
        }

        try {
            DB::transaction(function () use ($ids) {
                AcademicJobTitle::whereIn('id', $ids)->get()->each(function (AcademicJobTitle $title) {
                    AuditLogService::log('delete_academic_job_title', 'AcademicJobTitle', $title->id, ['name' => $title->name]);
                    $title->delete();
                });
            });
        } catch (QueryException $e) {
            return redirect()->route('academic-job-titles.index')->with('error', 'Sebagian data tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->route('academic-job-titles.index')->with('success', count($ids) . ' data berhasil dihapus.');
    }

    private function bulkFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.academic_job_title_name'), 'type' => 'text', 'required' => true, 'max' => 150],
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
            $rules['rows.*.id'] = ['required', 'integer', 'exists:academic_job_titles,id'];
        }

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $isUpdate) {
            $seen = [];
            foreach ($request->input('rows', []) as $index => $row) {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name === '') continue;

                $key = mb_strtolower($name);
                if (isset($seen[$key])) {
                    $validator->errors()->add("rows.$index.name", 'Nama duplikat dengan baris lain.');
                }
                $seen[$key] = true;

                $query = AcademicJobTitle::where('name', $name);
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
