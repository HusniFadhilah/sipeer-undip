<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class DuplicateSettingController extends Controller
{
    public function edit()
    {
        $yearGap = AppSetting::get('duplicate_email_year_gap');

        return view('admin.duplicate-settings.edit', compact('yearGap'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'year_gap' => 'nullable|integer|min:0',
        ]);

        $value = $data['year_gap'] ?? null;
        AppSetting::set('duplicate_email_year_gap', $value !== null ? (string) $value : null);

        AuditLogService::log('update_duplicate_settings', 'AppSetting', null, ['duplicate_email_year_gap' => $value]);

        return redirect()->route('duplicate-settings.edit')
            ->with('success', __('admin.duplicate_settings_updated'));
    }
}
