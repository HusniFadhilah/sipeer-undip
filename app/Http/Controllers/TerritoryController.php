<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Territory;
use App\Services\AuditLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TerritoryController extends Controller
{
    public function index()
    {
        $territories = Territory::with('country')->orderBy('name')->get();
        return view('admin.territories.index', compact('territories'));
    }

    public function create()
    {
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        return view('admin.territories.create', compact('countries'));
    }

    public function createMultiple()
    {
        return view('admin.bulk-form', [
            'title' => 'Tambah Banyak Territory',
            'action' => route('territories.store-multiple'),
            'backUrl' => route('territories.index'),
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
                $territory = Territory::create($row);
                AuditLogService::log('create_territory', 'Territory', $territory->id, ['name' => $territory->name]);
            }
        });

        return redirect()->route('territories.index')->with('success', 'Territory berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'country_id' => 'nullable|exists:countries,id',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $territory = Territory::create($data);
        AuditLogService::log('create_territory', 'Territory', $territory->id, ['name' => $territory->name]);

        return redirect()->route('territories.index')->with('success', __('admin.territory_created'));
    }

    public function edit(Territory $territory)
    {
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        return view('admin.territories.edit', compact('territory', 'countries'));
    }

    public function editMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) return redirect()->route('territories.index')->with('error', 'Pilih minimal satu data.');
        $rows = Territory::whereIn('id', $ids)->get()->sortBy(fn($row) => array_search($row->id, $ids))->values();

        return view('admin.bulk-form', [
            'title' => 'Edit Multiple Territory',
            'action' => route('territories.update-multiple'),
            'method' => 'PUT',
            'backUrl' => route('territories.index'),
            'mode' => 'edit',
            'fields' => $this->bulkFields(),
            'rows' => old('rows', $rows->toArray()),
        ]);
    }

    public function update(Request $request, Territory $territory)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'country_id' => 'nullable|exists:countries,id',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $territory->update($data);
        AuditLogService::log('update_territory', 'Territory', $territory->id, ['name' => $territory->name]);

        return redirect()->route('territories.index')->with('success', __('admin.territory_updated'));
    }

    public function destroy(Territory $territory)
    {
        AuditLogService::log('delete_territory', 'Territory', $territory->id, ['name' => $territory->name]);
        $territory->delete();

        return redirect()->route('territories.index')->with('success', __('admin.territory_deleted'));
    }

    public function updateMultiple(Request $request)
    {
        $rows = $this->validateBulkRows($request, true);
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $territory = Territory::findOrFail($row['id']);
                $territory->update([
                    'name' => $row['name'],
                    'country_id' => $row['country_id'] ?? null,
                    'is_active' => (bool) ($row['is_active'] ?? false),
                ]);
                AuditLogService::log('update_territory', 'Territory', $territory->id, ['name' => $territory->name]);
            }
        });

        return redirect()->route('territories.index')->with('success', 'Territory berhasil diperbarui.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $this->bulkIds($request);
        if (empty($ids)) return redirect()->route('territories.index')->with('error', 'Pilih minimal satu data.');

        try {
            DB::transaction(function () use ($ids) {
                Territory::whereIn('id', $ids)->get()->each(function (Territory $territory) {
                    AuditLogService::log('delete_territory', 'Territory', $territory->id, ['name' => $territory->name]);
                    $territory->delete();
                });
            });
        } catch (QueryException $e) {
            return redirect()->route('territories.index')->with('error', 'Sebagian data tidak dapat dihapus karena masih digunakan.');
        }

        return redirect()->route('territories.index')->with('success', count($ids) . ' data berhasil dihapus.');
    }

    private function bulkFields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.territory_name'), 'type' => 'text', 'required' => true, 'max' => 100],
            ['name' => 'country_id', 'label' => __('admin.country_label'), 'type' => 'select', 'options' => Country::where('is_active', true)->orderBy('name')->pluck('name', 'id')->all()],
            ['name' => 'is_active', 'label' => __('app.active'), 'type' => 'checkbox', 'default' => true],
        ];
    }

    private function validateBulkRows(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'rows' => ['required', 'array', 'min:1', 'max:50'],
            'rows.*.name' => ['required', 'string', 'max:100'],
            'rows.*.country_id' => ['nullable', 'exists:countries,id'],
            'rows.*.is_active' => ['boolean'],
        ];
        if ($isUpdate) $rules['rows.*.id'] = ['required', 'integer', 'exists:territories,id'];

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $isUpdate) {
            $seen = [];
            foreach ($request->input('rows', []) as $index => $row) {
                $name = trim((string) ($row['name'] ?? ''));
                $countryId = $row['country_id'] ?? '';
                if ($name === '') continue;
                $key = $countryId . '|' . mb_strtolower($name);
                if (isset($seen[$key])) $validator->errors()->add("rows.$index.name", 'Nama duplikat dengan baris lain.');
                $seen[$key] = true;
                $query = Territory::where('name', $name)->where('country_id', $countryId ?: null);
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
