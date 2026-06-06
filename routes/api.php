<?php

use App\Models\Country;
use App\Models\SpecificSubject;
use App\Models\Territory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/specific-subjects', function (Request $request) {
        $subjects = SpecificSubject::where('is_active', true)
            ->when($request->broad_subject_id, fn($q) => $q->where('broad_subject_id', $request->broad_subject_id))
            ->orderBy('sort_order')
            ->get(['id', 'name']);

        return response()->json($subjects);
    });

    Route::get('/countries', function (Request $request) {
        $countries = Country::where('is_active', true)
            ->when($request->q, fn($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->orderBy('name')
            ->limit(50)
            ->get(['id', 'name', 'code']);

        return response()->json($countries);
    });

    Route::get('/territories', function (Request $request) {
        $territories = Territory::where('is_active', true)
            ->when($request->q, fn($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->country, function ($q) use ($request) {
                $country = Country::where('name', $request->country)->first();
                if ($country) {
                    $q->where('country_id', $country->id);
                }
            })
            ->orderBy('name')
            ->limit(50)
            ->get(['id', 'name']);

        return response()->json($territories);
    });
});
