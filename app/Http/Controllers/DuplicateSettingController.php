<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Services\AuditLogService;
use App\Services\PeerDuplicateChecker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DuplicateSettingController extends Controller
{
    public function edit()
    {
        $yearGap = AppSetting::get('duplicate_email_year_gap');
        $enabled = app(PeerDuplicateChecker::class)->isEnabled();

        return view('admin.duplicate-settings.edit', compact('yearGap', 'enabled'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'enabled' => 'required|boolean',
            'year_gap' => 'exclude_unless:enabled,1|required|integer|min:1',
        ]);

        $enabled = $request->boolean('enabled');
        DB::transaction(function () use ($enabled, $data) {
            AppSetting::set('duplicate_email_enabled', $enabled ? '1' : '0');
            if ($enabled) {
                AppSetting::set('duplicate_email_year_gap', (string) $data['year_gap']);
            }
        });

        AuditLogService::log('update_duplicate_settings', 'AppSetting', null, [
            'duplicate_email_enabled' => $enabled,
            'duplicate_email_year_gap' => AppSetting::get('duplicate_email_year_gap'),
        ]);

        return redirect()->route('duplicate-settings.edit')
            ->with('success', __('admin.duplicate_settings_updated'));
    }
}
