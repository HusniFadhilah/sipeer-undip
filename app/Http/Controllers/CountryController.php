<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Services\AuditLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CountryController extends Controller
{
    public function index()
    {
        return view('admin.countries.index');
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

        $total = Country::count();
        $query = Country::query();

        if ($search !== '') {
            $query->where(fn($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%"));
        }

        foreach ($request->input('columns', []) as $i => $col) {
            $v = trim((string) data_get($col, 'search.value', ''));
            if ($v === '') continue;
            if ($i === 1) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 2) $query->where('code', 'like', "%{$v}%");
            elseif ($i === 3) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 1) $query->orderBy('name', $orderDir);
        elseif ($orderCol === 2) $query->orderBy('code', $orderDir);
        elseif ($orderCol === 3) $query->orderBy('is_active', $orderDir);
        else $query->orderBy('name');

        $records = $query->skip($start)->take($length)->get();
        $active   = __('app.active');
        $inactive = __('app.inactive');
        $edit     = __('app.btn_edit');
        $delete   = __('app.btn_delete');

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data' => $records->map(function ($c) use ($active, $inactive, $edit, $delete) {
                return [
                    '<input type="checkbox" class="bulk-row-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="' . e($c->id) . '">',
                    e($c->name),
                    $c->code ? '<span class="font-mono text-gray-500">' . e($c->code) . '</span>' : '—',
                    $c->is_active
                        ? '<span class="badge-validated">' . $active . '</span>'
                        : '<span class="badge-need_revision">' . $inactive . '</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        . '<a href="' . route('countries.edit', $c) . '" class="text-blue-500 hover:text-blue-700 text-xs font-medium">' . $edit . '</a>'
                        . '<form method="POST" action="' . route('countries.destroy', $c) . '">' . csrf_field()
                        . '<input type="hidden" name="_method" value="DELETE">'
                        . '<button type="button" onclick="swalDelete(this.closest(\'form\'), ' . e(json_encode(__('admin.country_delete_confirm'))) . ')" '
                        . 'class="text-red-500 hover:text-red-700 text-xs font-medium">' . $delete . '</button>'
                        . '</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function createMultiple()
    {
        return view('admin.bulk-form', [
            'title' => 'Tambah Banyak Negara',
            'action' => route('countries.store-multiple'),
            'backUrl' => route('countries.index'),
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
                $country = Country::create($row);
                AuditLogService::log('create_country', 'Country', $country->id, ['name' => $country->name]);
            }
        });

        return redirect()->route('countries.index')->with('success', 'Negara berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:countries',
            'code' => 'nullable|string|size:2',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $country = Country::create($data);
        AuditLogService::log('create_country', 'Country', $country->id, ['name' => $country->name]);

        return redirect()->route('countries.index')->with('success', __('admin.country_created'));
    }

    public function edit(Country $country)
    {
        return view('admin.countries.edit', compact('country'));
    }

    public function editMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) return redirect()->route('countries.index')->with('error', 'Pilih minimal satu data.');
        $rows = Country::whereIn('id', $ids)->get()->sortBy(fn($row) => array_search($row->id, $ids))->values();

        return view('admin.bulk-form', [
            'title' => 'Edit Multiple Negara',
            'action' => route('countries.update-multiple'),
            'method' => 'PUT',
            'backUrl' => route('countries.index'),
            'mode' => 'edit',
            'fields' => $this->bulkFields(),
            'rows' => old('rows', $rows->toArray()),
        ]);
    }

    public function update(Request $request, Country $country)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:countries,name,' . $country->id,
            'code' => 'nullable|string|size:2',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $country->update($data);
        AuditLogService::log('update_country', 'Country', $country->id, ['name' => $country->name]);

        return redirect()->route('countries.index')->with('success', __('admin.country_updated'));
    }

    public function destroy(Country $country)
    {
        AuditLogService::log('delete_country', 'Country', $country->id, ['name' => $country->name]);
        $country->delete();

        return redirect()->route('countries.index')->with('success', __('admin.country_deleted'));
    }

    public function updateMultiple(Request $request)
    {
        $rows = $this->validateBulkRows($request, true);
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $country = Country::findOrFail($row['id']);
                $country->update([
                    'name' => $row['name'],
                    'code' => $row['code'] ?? null,
                    'is_active' => (bool) ($row['is_active'] ?? false),
                ]);
                AuditLogService::log('update_country', 'Country', $country->id, ['name' => $country->name]);
            }
        });

        return redirect()->route('countries.index')->with('success', 'Negara berhasil diperbarui.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) return redirect()->route('countries.index')->with('error', 'Pilih minimal satu data.');

        try {
            DB::transaction(function () use ($ids) {
                Country::whereIn('id', $ids)->get()->each(function (Country $country) {
                    AuditLogService::log('delete_country', 'Country', $country->id, ['name' => $country->name]);
                    $country->delete();
                });
            });
        } catch (QueryException $e) {
            return redirect()->route('countries.index')->with('error', 'Sebagian data tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->route('countries.index')->with('success', count($ids) . ' data berhasil dihapus.');
    }

    private function bulkFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.country_name'), 'type' => 'text', 'required' => true, 'max' => 100],
            ['name' => 'code', 'label' => __('admin.country_code'), 'type' => 'text', 'max' => 2],
            ['name' => 'is_active', 'label' => __('app.active'), 'type' => 'checkbox', 'default' => true],
        ];
    }

    private function validateBulkRows(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'rows' => ['required', 'array', 'min:1', 'max:50'],
            'rows.*.name' => ['required', 'string', 'max:100'],
            'rows.*.code' => ['nullable', 'string', 'size:2'],
            'rows.*.is_active' => ['boolean'],
        ];
        if ($isUpdate) $rules['rows.*.id'] = ['required', 'integer', 'exists:countries,id'];

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $isUpdate) {
            $seenNames = [];
            foreach ($request->input('rows', []) as $index => $row) {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name === '') continue;
                $key = mb_strtolower($name);
                if (isset($seenNames[$key])) $validator->errors()->add("rows.$index.name", 'Nama duplikat dengan baris lain.');
                $seenNames[$key] = true;
                $query = Country::where('name', $name);
                if ($isUpdate && !empty($row['id'])) $query->where('id', '!=', $row['id']);
                if ($query->exists()) $validator->errors()->add("rows.$index.name", 'Nama sudah digunakan.');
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
