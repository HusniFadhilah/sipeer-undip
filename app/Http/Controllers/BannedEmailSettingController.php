<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Rules\BannedEmailKeyword;
use App\Rules\InstitutionalEmail;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BannedEmailSettingController extends Controller
{
    public function edit()
    {
        $settings = [];
        foreach (['academic', 'employer'] as $type) {
            $settings[$type] = [
                'require_institutional' => InstitutionalEmail::isRequiredFor($type),
                'keywords' => BannedEmailKeyword::keywordString($type),
            ];
        }

        return view('admin.banned-email-settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (['academic', 'employer'] as $type) {
            $rules[$type . '.require_institutional'] = ['required', 'boolean'];
            $rules[$type . '.keywords'] = ['nullable', 'string', 'max:1000'];
        }
        $data = $request->validate($rules);

        DB::transaction(function () use ($data) {
            $saved = [];
            foreach (['academic', 'employer'] as $type) {
                $keywords = collect(explode(',', $data[$type]['keywords'] ?? ''))
                    ->map(fn ($word) => mb_strtolower(trim($word)))
                    ->filter(fn ($word) => $word !== '')
                    ->unique()
                    ->values()
                    ->implode(',');

                $required = (bool) $data[$type]['require_institutional'];
                AppSetting::set('institutional_email_required_' . $type, $required ? '1' : '0');
                AppSetting::set(BannedEmailKeyword::SETTING_KEY . '_' . $type, $keywords);
                $saved[$type] = ['require_institutional' => $required, 'keywords' => $keywords];
            }

            AuditLogService::log('update_banned_email_settings', 'AppSetting', null, $saved);
        });

        return redirect()->route('banned-email-settings.edit')
            ->with('success', __('admin.banned_email_settings_updated'));
    }
}
