<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\NewsletterSenderAccount;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NewsletterSenderController extends Controller
{
    public function index()
    {
        return $this->page();
    }

    public function edit(NewsletterSenderAccount $newsletterSender)
    {
        return $this->page($newsletterSender);
    }

    private function page(?NewsletterSenderAccount $account = null)
    {
        $accounts = NewsletterSenderAccount::orderBy('label')->get();
        $defaults = collect(['academic', 'employer'])->mapWithKeys(
            fn ($type) => [$type => AppSetting::get('newsletter_sender_' . $type . '_id')]
        )->all();

        return view('admin.newsletter-senders.index', compact('accounts', 'account', 'defaults'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new NewsletterSenderAccount());
    }

    public function update(Request $request, NewsletterSenderAccount $newsletterSender)
    {
        return $this->save($request, $newsletterSender);
    }

    private function save(Request $request, NewsletterSenderAccount $account)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'from_address' => ['required', 'email', 'max:255'],
            'from_name' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'host' => ['required', 'string', 'max:255', 'regex:/\A[a-zA-Z0-9.\-:]+\z/'],
            'port' => ['required', 'integer', 'between:1,65535'],
            'encryption' => ['required', Rule::in(['starttls', 'smtps'])],
            'username' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'password' => [$account->exists ? 'nullable' : 'required', 'string', 'max:4096'],
            'is_active' => ['required', 'boolean'],
            'default_academic' => ['nullable', 'boolean'],
            'default_employer' => ['nullable', 'boolean'],
        ]);
        if (!$request->boolean('is_active') && ($request->boolean('default_academic') || $request->boolean('default_employer'))) {
            throw ValidationException::withMessages(['is_active' => __('sender.inactive_default')]);
        }
        if (($data['password'] ?? '') === '' || ($data['password'] ?? null) === null) {
            unset($data['password']);
        }
        DB::transaction(function () use ($account, $data, $request) {
            $account->fill(collect($data)->except(['default_academic', 'default_employer'])->all())->save();
            foreach (['academic', 'employer'] as $type) {
                $key = 'newsletter_sender_' . $type . '_id';
                if ($request->boolean('default_' . $type)) {
                    AppSetting::set($key, (string) $account->id);
                } elseif ((int) AppSetting::get($key) === $account->id) {
                    AppSetting::set($key, null);
                }
            }
            AuditLogService::log('save_newsletter_sender', 'NewsletterSenderAccount', $account->id, [
                'label' => $account->label, 'from_address' => $account->from_address, 'is_active' => $account->is_active,
            ]);
        });

        return redirect()->route('newsletter-senders.index')->with('success', __('sender.saved'));
    }
}
