<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Rules\BannedEmailKeyword;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class BannedEmailSettingController extends Controller
{
    public function edit()
    {
        $keywords = AppSetting::get(BannedEmailKeyword::SETTING_KEY, BannedEmailKeyword::DEFAULT_KEYWORDS);

        return view('admin.banned-email-settings.edit', compact('keywords'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'keywords' => 'nullable|string|max:1000',
        ]);

        $normalized = collect(explode(',', $data['keywords'] ?? ''))
            ->map(fn ($word) => mb_strtolower(trim($word)))
            ->filter(fn ($word) => $word !== '')
            ->unique()
            ->values()
            ->implode(',');

        AppSetting::set(BannedEmailKeyword::SETTING_KEY, $normalized);

        AuditLogService::log('update_banned_email_settings', 'AppSetting', null, ['banned_email_keywords' => $normalized]);

        return redirect()->route('banned-email-settings.edit')
            ->with('success', __('admin.banned_email_settings_updated'));
    }
}
