<x-app-layout :title="__('sender.bulk_edit_title')">
    <div class="mx-auto max-w-6xl space-y-5">
        <div>
            <a href="{{ route('newsletter-senders.index') }}" class="mb-4 inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700">
                <span aria-hidden="true">&larr;</span>{{ __('app.lbl_back') }}
            </a>
            <h2 class="text-xl font-bold">{{ __('sender.bulk_edit_title') }}</h2>
            <p class="mt-1 text-sm text-gray-500">{{ __('sender.bulk_edit_description', ['count' => $accounts->count()]) }}</p>
        </div>

        @if($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('newsletter-senders.bulk-update') }}" class="space-y-5">
            @csrf
            @method('PUT')
            @foreach($accounts as $account)
                @php($id = $account->id)
                <input type="hidden" name="account_ids[]" value="{{ $id }}">
                <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="font-semibold text-slate-800">{{ $account->label }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $account->from_address }}</p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach(['label', 'from_address', 'from_name', 'host', 'port', 'username'] as $field)
                            <div>
                                <label for="account-{{ $id }}-{{ $field }}" class="mb-1 block text-sm font-medium text-slate-700">{{ __('sender.fields.' . $field) }}</label>
                                <input id="account-{{ $id }}-{{ $field }}" name="accounts[{{ $id }}][{{ $field }}]"
                                    type="{{ $field === 'from_address' ? 'email' : ($field === 'port' ? 'number' : 'text') }}"
                                    value="{{ old('accounts.' . $id . '.' . $field, $account->$field) }}" required
                                    @if($field === 'port') min="1" max="65535" @else maxlength="255" @endif
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                                @error('accounts.' . $id . '.' . $field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                        <div>
                            <label for="account-{{ $id }}-encryption" class="mb-1 block text-sm font-medium text-slate-700">{{ __('sender.fields.encryption') }}</label>
                            <select id="account-{{ $id }}-encryption" name="accounts[{{ $id }}][encryption]" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                                <option value="starttls" @selected(old('accounts.' . $id . '.encryption', $account->encryption) === 'starttls')>STARTTLS (587)</option>
                                <option value="smtps" @selected(old('accounts.' . $id . '.encryption', $account->encryption) === 'smtps')>SSL/TLS (465)</option>
                            </select>
                            @error('accounts.' . $id . '.encryption')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="account-{{ $id }}-password" class="mb-1 block text-sm font-medium text-slate-700">{{ __('sender.fields.password') }}</label>
                            <input id="account-{{ $id }}-password" type="password" name="accounts[{{ $id }}][password]" autocomplete="new-password" maxlength="4096" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            <p class="mt-1 text-xs text-slate-500">{{ __('sender.bulk_password_hint') }}</p>
                            @error('accounts.' . $id . '.password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-x-6 gap-y-3 border-t border-gray-100 pt-3">
                        @foreach(['is_active' => 'active', 'default_academic' => 'default_academic', 'default_employer' => 'default_employer'] as $field => $label)
                            <div>
                                <input type="hidden" name="accounts[{{ $id }}][{{ $field }}]" value="0">
                                <label class="flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" name="accounts[{{ $id }}][{{ $field }}]" value="1"
                                        @checked(old('accounts.' . $id . '.' . $field, $field === 'is_active' ? $account->is_active : ((int) $defaults[str_replace('default_', '', $field)] === $id)))
                                        class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                                    {{ __('sender.' . $label) }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('newsletter-senders.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                <button type="submit" class="btn-sipeer">{{ __('sender.bulk_save') }}</button>
            </div>
        </form>
    </div>
</x-app-layout>
