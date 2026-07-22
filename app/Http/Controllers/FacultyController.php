<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Services\AuditLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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
            if ($i === 1) $query->where('code', 'like', "%{$v}%");
            elseif ($i === 2) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 3) $query->where('pic_name', 'like', "%{$v}%");
            elseif ($i === 4) $query->where('pic_email', 'like', "%{$v}%");
            elseif ($i === 5) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        $colMap = [null, 'code', 'name', 'pic_name', 'pic_email', 'is_active'];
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
                    '<input type="checkbox" class="bulk-row-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="' . e($f->id) . '">',
                    '<span class="font-mono font-semibold text-sipeer">' . e($f->code) . '</span>',
                    '<span class="font-medium">' . e($f->name) . '</span>',
                    e($f->pic_name),
                    e($f->pic_email),
                    $f->is_active
                        ? '<span class="badge-validated">' . $active . '</span>'
                        : '<span class="badge-need_revision">' . $inactive . '</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        . '<a href="' . route('faculty-downloads.index', $f) . '" class="text-sipeer hover:text-orange-700 text-xs font-medium">' . $dlLabel . '</a>'
                        . '<a href="' . route('faculties.edit', $f) . '" class="text-blue-500 hover:text-blue-700 text-xs font-medium">' . $edit . '</a>'
                        . '<form method="POST" action="' . route('faculties.destroy', $f) . '">' . csrf_field()
                        . '<input type="hidden" name="_method" value="DELETE">'
                        . '<button type="button" onclick="swalDelete(this.closest(\'form\'), ' . e(json_encode(__('admin.faculty_delete_confirm'))) . ')" '
                        . 'class="text-red-500 hover:text-red-700 text-xs font-medium">' . $delete . '</button>'
                        . '</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create()
    {
        return view('admin.faculties.create');
    }

    public function createMultiple()
    {
        return view('admin.bulk-form', [
            'title' => 'Tambah Banyak Fakultas',
            'action' => route('faculties.store-multiple'),
            'backUrl' => route('faculties.index'),
            'mode' => 'create',
            'fields' => $this->bulkFields(),
            'rows' => old('rows', [['is_active' => true]]),
        ]);
    }

    public function storeMultiple(Request $request)
    {
        $rows = $this->validateBulkRows($request);
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $row['is_active'] = (bool) ($row['is_active'] ?? false);
                $faculty = Faculty::create($row);
                AuditLogService::log('create_faculty', 'Faculty', $faculty->id, ['name' => $faculty->name]);
            }
        });

        return redirect()->route('faculties.index')->with('success', 'Fakultas berhasil ditambahkan.');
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

    public function editMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) return redirect()->route('faculties.index')->with('error', 'Pilih minimal satu data.');
        $rows = Faculty::whereIn('id', $ids)->get()->sortBy(fn($row) => array_search($row->id, $ids))->values();

        return view('admin.bulk-form', [
            'title' => 'Edit Multiple Fakultas',
            'action' => route('faculties.update-multiple'),
            'method' => 'PUT',
            'backUrl' => route('faculties.index'),
            'mode' => 'edit',
            'fields' => $this->bulkFields(),
            'rows' => old('rows', $rows->toArray()),
        ]);
    }

    public function update(Request $request, Faculty $faculty)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:faculties,code,' . $faculty->id,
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

    public function updateMultiple(Request $request)
    {
        $rows = $this->validateBulkRows($request, true);
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $faculty = Faculty::findOrFail($row['id']);
                $faculty->update([
                    'code' => $row['code'],
                    'name' => $row['name'],
                    'pic_name' => $row['pic_name'] ?? null,
                    'pic_email' => $row['pic_email'] ?? null,
                    'pic_phone' => $row['pic_phone'] ?? null,
                    'is_active' => (bool) ($row['is_active'] ?? false),
                ]);
                AuditLogService::log('update_faculty', 'Faculty', $faculty->id, ['name' => $faculty->name]);
            }
        });

        return redirect()->route('faculties.index')->with('success', 'Fakultas berhasil diperbarui.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) return redirect()->route('faculties.index')->with('error', 'Pilih minimal satu data.');

        try {
            DB::transaction(function () use ($ids) {
                Faculty::whereIn('id', $ids)->get()->each(function (Faculty $faculty) {
                    AuditLogService::log('delete_faculty', 'Faculty', $faculty->id, ['name' => $faculty->name]);
                    $faculty->delete();
                });
            });
        } catch (QueryException $e) {
            return redirect()->route('faculties.index')->with('error', 'Sebagian data tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->route('faculties.index')->with('success', count($ids) . ' data berhasil dihapus.');
    }

    private function bulkFields(): array
    {
        return [
            ['name' => 'code', 'label' => __('admin.faculty_code'), 'type' => 'text', 'required' => true, 'max' => 20],
            ['name' => 'name', 'label' => __('admin.faculty_name'), 'type' => 'text', 'required' => true, 'max' => 255],
            ['name' => 'pic_name', 'label' => __('admin.faculty_pic_name'), 'type' => 'text', 'max' => 255],
            ['name' => 'pic_email', 'label' => __('admin.faculty_pic_email'), 'type' => 'email', 'max' => 255],
            ['name' => 'pic_phone', 'label' => __('admin.faculty_pic_phone'), 'type' => 'text', 'max' => 50],
            ['name' => 'is_active', 'label' => __('app.active'), 'type' => 'checkbox', 'default' => true],
        ];
    }

    private function validateBulkRows(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'rows' => ['required', 'array', 'min:1', 'max:50'],
            'rows.*.code' => ['required', 'string', 'max:20'],
            'rows.*.name' => ['required', 'string', 'max:255'],
            'rows.*.pic_name' => ['nullable', 'string', 'max:255'],
            'rows.*.pic_email' => ['nullable', 'email', 'max:255'],
            'rows.*.pic_phone' => ['nullable', 'string', 'max:50'],
            'rows.*.is_active' => ['boolean'],
        ];
        if ($isUpdate) $rules['rows.*.id'] = ['required', 'integer', 'exists:faculties,id'];

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $isUpdate) {
            $seen = [];
            foreach ($request->input('rows', []) as $index => $row) {
                $code = trim((string) ($row['code'] ?? ''));
                if ($code === '') continue;
                $key = mb_strtolower($code);
                if (isset($seen[$key])) $validator->errors()->add("rows.$index.code", 'Kode duplikat dengan baris lain.');
                $seen[$key] = true;
                $query = Faculty::where('code', $code);
                if ($isUpdate && !empty($row['id'])) $query->where('id', '!=', $row['id']);
                if ($query->exists()) $validator->errors()->add("rows.$index.code", 'Kode sudah digunakan.');
            }
        });

        return array_values($validator->validate()['rows']);
    }

    private function bulkIds(Request $request): array
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) $ids = explode(',', $ids);
        return collect($ids)->filter()->map(fn($id) => (int) $id)->unique()->values()->all();
    }
}
