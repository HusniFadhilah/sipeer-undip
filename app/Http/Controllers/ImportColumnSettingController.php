<?php

namespace App\Http\Controllers;

use App\Models\ImportColumnSetting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class ImportColumnSettingController extends Controller
{
    public function edit()
    {
        $settings = ImportColumnSetting::ordered();

        return view('admin.import-column-settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = ImportColumnSetting::ordered();
        $required = $request->input('required', []);

        foreach ($settings as $setting) {
            $setting->update([
                'is_required' => array_key_exists($setting->column_key, $required),
            ]);
        }

        AuditLogService::log('update_import_column_settings', 'ImportColumnSetting', null, [
            'required' => array_keys($required),
        ]);

        return redirect()->route('import-column-settings.edit')
            ->with('success', 'Pengaturan kolom import berhasil diperbarui.');
    }
}
