<?php

use App\Models\SpecificSubject;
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
});
