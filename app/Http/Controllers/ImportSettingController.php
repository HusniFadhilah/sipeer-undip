<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use App\Services\ImportSettingService;
use Illuminate\Http\Request;

class ImportSettingController extends Controller
{
    public function edit()
    {
        $settings = ImportSettingService::all();

        return view('admin.data-input-settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = [];
        foreach (ImportSettingService::KEYS as $key) {
            $enabled = $request->boolean($key);
            $data[$key] = $enabled;
            ImportSettingService::setEnabled($key, $enabled);
        }

        AuditLogService::log('update_import_settings', 'AppSetting', null, $data);

        return redirect()->route('data-input-settings.edit')
            ->with('success', __('admin.data_input_settings_updated'));
    }
}
