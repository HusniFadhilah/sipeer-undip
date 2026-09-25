<?php

namespace App\Http\Controllers;

use App\Models\ImportColumnSetting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class ImportColumnSettingController extends Controller
{
    public function edit()
    {
        $contexts = ImportColumnSetting::CONTEXTS;
        $settingsByContext = ImportColumnSetting::groupedByContext();

        return view('admin.import-column-settings.edit', compact('contexts', 'settingsByContext'));
    }

    public function update(Request $request)
    {
        $required = $request->input('required', []);
        $multiple = $request->input('multiple', []);
        $settings = ImportColumnSetting::ordered();

        foreach ($settings as $setting) {
            $setting->update([
                'is_required' => isset($required[$setting->context])
                    && array_key_exists($setting->column_key, $required[$setting->context]),
                'allows_multiple' => ImportColumnSetting::canAllowMultiple($setting->column_key, $setting->context)
                    && isset($multiple[$setting->context])
                    && array_key_exists($setting->column_key, $multiple[$setting->context]),
            ]);
        }

        AuditLogService::log('update_import_column_settings', 'ImportColumnSetting', null, [
            'required' => $required,
            'multiple' => $multiple,
        ]);

        return redirect()->route('import-column-settings.edit')
            ->with('success', __('admin.import_settings_updated'));
    }
}
