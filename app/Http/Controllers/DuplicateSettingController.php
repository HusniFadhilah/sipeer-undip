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
        $checker = app(PeerDuplicateChecker::class);
        $policy = $checker->policy();
        $scope = $checker->scope();

        return view('admin.duplicate-settings.edit', compact('yearGap', 'policy', 'scope'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'policy' => 'required|in:allow,strict,year_gap',
            'scope' => 'exclude_if:policy,allow|required|in:same_type,all_types',
            'year_gap' => 'exclude_unless:policy,year_gap|required|integer|min:1|max:1000',
        ]);

        $policy = $data['policy'];
        DB::transaction(function () use ($policy, $data) {
            AppSetting::set('duplicate_email_policy', $policy);
            AppSetting::set('duplicate_email_enabled', $policy === 'allow' ? '0' : '1');
            if ($policy !== 'allow') {
                AppSetting::set('duplicate_email_scope', $data['scope']);
            }
            if ($policy === 'year_gap') {
                AppSetting::set('duplicate_email_year_gap', (string) $data['year_gap']);
            }
        });

        AuditLogService::log('update_duplicate_settings', 'AppSetting', null, [
            'duplicate_email_policy' => $policy,
            'duplicate_email_scope' => AppSetting::get('duplicate_email_scope', 'same_type'),
            'duplicate_email_enabled' => $policy !== 'allow',
            'duplicate_email_year_gap' => AppSetting::get('duplicate_email_year_gap'),
        ]);

        return redirect()->route('duplicate-settings.edit')
            ->with('success', __('admin.duplicate_settings_updated'));
    }
}
