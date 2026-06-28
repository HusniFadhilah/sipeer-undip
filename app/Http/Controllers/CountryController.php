<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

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
            if ($i === 0) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 1) $query->where('code', 'like', "%{$v}%");
            elseif ($i === 2) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        if ($orderCol === 0) $query->orderBy('name', $orderDir);
        elseif ($orderCol === 1) $query->orderBy('code', $orderDir);
        elseif ($orderCol === 2) $query->orderBy('is_active', $orderDir);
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
                    e($c->name),
                    $c->code ? '<span class="font-mono text-gray-500">'.e($c->code).'</span>' : '—',
                    $c->is_active
                        ? '<span class="badge-validated">'.$active.'</span>'
                        : '<span class="badge-need_revision">'.$inactive.'</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        .'<a href="'.route('countries.edit', $c).'" class="text-blue-500 hover:text-blue-700 text-xs font-medium">'.$edit.'</a>'
                        .'<form method="POST" action="'.route('countries.destroy', $c).'">'.csrf_field()
                        .'<input type="hidden" name="_method" value="DELETE">'
                        .'<button type="button" onclick="swalDelete(this.closest(\'form\'), '.e(json_encode(__('admin.country_delete_confirm'))).')" '
                        .'class="text-red-500 hover:text-red-700 text-xs font-medium">'.$delete.'</button>'
                        .'</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create()
    {
        return view('admin.countries.create');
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

    public function update(Request $request, Country $country)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:countries,name,'.$country->id,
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
}
