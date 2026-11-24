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

    public function bulkEdit(Request $request)
    {
        $ids = $request->validate([
            'account_ids' => ['required', 'array', 'min:1', 'max:50'],
            'account_ids.*' => ['required', 'integer', 'distinct', Rule::exists('newsletter_sender_accounts', 'id')],
        ])['account_ids'];
        $ids = array_map('intval', $ids);
        $accounts = NewsletterSenderAccount::whereIn('id', $ids)->orderBy('label')->get();

        abort_if($accounts->count() !== count($ids), 404);

        $defaults = collect(['academic', 'employer'])->mapWithKeys(
            fn ($type) => [$type => AppSetting::get('newsletter_sender_' . $type . '_id')]
        )->all();

        return view('admin.newsletter-senders.bulk-edit', compact('accounts', 'defaults'));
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

    public function bulkUpdate(Request $request)
    {
        $data = $request->validate([
            'account_ids' => ['required', 'array', 'min:1', 'max:50'],
            'account_ids.*' => ['required', 'integer', 'distinct', Rule::exists('newsletter_sender_accounts', 'id')],
            'accounts' => ['required', 'array'],
            'accounts.*' => ['required', 'array'],
            'accounts.*.label' => ['required', 'string', 'max:255'],
            'accounts.*.from_address' => ['required', 'email', 'max:255'],
            'accounts.*.from_name' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'accounts.*.host' => ['required', 'string', 'max:255', 'regex:/\A[a-zA-Z0-9.\-:]+\z/'],
            'accounts.*.port' => ['required', 'integer', 'between:1,65535'],
            'accounts.*.encryption' => ['required', Rule::in(['starttls', 'smtps'])],
            'accounts.*.username' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'accounts.*.password' => ['nullable', 'string', 'max:4096'],
            'accounts.*.is_active' => ['required', 'boolean'],
            'accounts.*.default_academic' => ['required', 'boolean'],
            'accounts.*.default_employer' => ['required', 'boolean'],
        ]);

        $ids = array_map('intval', $data['account_ids']);
        foreach ($ids as $id) {
            if (! isset($data['accounts'][$id]) || ! is_array($data['accounts'][$id])) {
                throw ValidationException::withMessages(['accounts' => __('sender.bulk_edit_invalid')]);
            }
        }

        $selectedDefaults = [];
        foreach (['academic', 'employer'] as $type) {
            $selectedDefaults[$type] = array_values(array_filter(
                $ids,
                fn ($id) => (bool) $data['accounts'][$id]['default_' . $type]
            ));

            if (count($selectedDefaults[$type]) > 1) {
                throw ValidationException::withMessages([
                    'accounts' => __('sender.bulk_default_unique', ['type' => ucfirst($type)]),
                ]);
            }

            $defaultId = $selectedDefaults[$type][0] ?? null;
            if ($defaultId !== null && ! $data['accounts'][$defaultId]['is_active']) {
                throw ValidationException::withMessages([
                    'accounts' => __('sender.inactive_default'),
                ]);
            }
        }

        DB::transaction(function () use ($ids, $data, $selectedDefaults) {
            $accounts = NewsletterSenderAccount::whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            abort_if($accounts->count() !== count($ids), 404);

            foreach ($ids as $id) {
                $account = $accounts->get($id);
                $values = $data['accounts'][$id];
                $password = $values['password'] ?? null;
                unset($values['default_academic'], $values['default_employer']);
                if ($password === null || $password === '') {
                    unset($values['password']);
                }

                $account->fill($values)->save();

                AuditLogService::log('bulk_edit_newsletter_sender', 'NewsletterSenderAccount', $account->id, [
                    'label' => $account->label,
                    'from_address' => $account->from_address,
                    'is_active' => $account->is_active,
                    'bulk' => true,
                ]);
            }

            foreach (['academic', 'employer'] as $type) {
                $key = 'newsletter_sender_' . $type . '_id';
                $defaultId = $selectedDefaults[$type][0] ?? null;
                if ($defaultId !== null) {
                    AppSetting::set($key, (string) $defaultId);
                } elseif (in_array((int) AppSetting::get($key), $ids, true)) {
                    AppSetting::set($key, null);
                }
            }
        });

        return redirect()->route('newsletter-senders.index')
            ->with('success', __('sender.bulk_saved', ['count' => count($ids)]));
    }

    public function destroy(NewsletterSenderAccount $newsletterSender)
    {
        $this->removeAccounts([$newsletterSender->id]);

        return redirect()->route('newsletter-senders.index')->with('success', __('sender.deleted'));
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->validate([
            'account_ids' => ['required', 'array', 'min:1', 'max:50'],
            'account_ids.*' => ['required', 'integer', 'distinct', Rule::exists('newsletter_sender_accounts', 'id')],
        ])['account_ids'];

        $this->removeAccounts(array_map('intval', $ids));

        return redirect()->route('newsletter-senders.index')
            ->with('success', __('sender.bulk_deleted', ['count' => count($ids)]));
    }

    private function removeAccounts(array $ids): void
    {
        DB::transaction(function () use ($ids) {
            $accounts = NewsletterSenderAccount::whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            abort_if($accounts->count() !== count($ids), 404);

            $referencedCampaign = DB::table('email_campaigns')->whereIn('sender_account_id', $ids)->exists();
            $referencedRecipient = DB::table('email_campaign_recipients')->whereIn('sender_account_id', $ids)->exists();
            if ($referencedCampaign || $referencedRecipient) {
                throw ValidationException::withMessages([
                    'account_ids' => __('sender.delete_in_use', [
                        'accounts' => $accounts->pluck('label')->join(', '),
                    ]),
                ]);
            }

            foreach (['academic', 'employer'] as $type) {
                $key = 'newsletter_sender_' . $type . '_id';
                if (in_array((int) AppSetting::get($key), $ids, true)) {
                    AppSetting::set($key, null);
                }
            }

            foreach ($accounts as $account) {
                AuditLogService::log('delete_newsletter_sender', 'NewsletterSenderAccount', $account->id, [
                    'label' => $account->label,
                    'from_address' => $account->from_address,
                    'bulk' => count($ids) > 1,
                ]);
                $account->delete();
            }
        });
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
