<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('name')->get();
        return view('admin.countries.index', compact('countries'));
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

        return redirect()->route('countries.index')->with('success', 'Negara berhasil ditambahkan.');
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

        return redirect()->route('countries.index')->with('success', 'Negara berhasil diperbarui.');
    }

    public function destroy(Country $country)
    {
        AuditLogService::log('delete_country', 'Country', $country->id, ['name' => $country->name]);
        $country->delete();

        return redirect()->route('countries.index')->with('success', 'Negara berhasil dihapus.');
    }
}
