<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Territory;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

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

        return redirect()->route('territories.index')->with('success', 'Territory berhasil ditambahkan.');
    }

    public function edit(Territory $territory)
    {
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        return view('admin.territories.edit', compact('territory', 'countries'));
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

        return redirect()->route('territories.index')->with('success', 'Territory berhasil diperbarui.');
    }

    public function destroy(Territory $territory)
    {
        AuditLogService::log('delete_territory', 'Territory', $territory->id, ['name' => $territory->name]);
        $territory->delete();

        return redirect()->route('territories.index')->with('success', 'Territory berhasil dihapus.');
    }
}
