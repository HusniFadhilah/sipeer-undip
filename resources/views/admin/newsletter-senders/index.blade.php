<x-app-layout :title="__('sender.title')">
    <div class="space-y-5 max-w-6xl">
        <div>
            <a href="{{ route('admin.dashboard') }}"
                class="mb-4 inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">
                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7M8 12h13" />
                </svg>
                {{ __('app.lbl_back') }}
            </a>
            <h2 class="text-xl font-bold">{{ __('sender.title') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('sender.description') }}</p>
        </div>
        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>
        @endif
        <div id="sender-bulk-actions" class="hidden items-center justify-between gap-3 rounded-xl border border-orange-200 bg-orange-50 p-3">
            <span class="text-sm font-semibold text-orange-800"><span id="sender-selected-count">0</span> {{ __('sender.selected') }}</span>
            <div class="flex flex-wrap items-center gap-2">
                <form id="sender-bulk-edit-form" method="GET" action="{{ route('newsletter-senders.bulk-edit') }}">
                    <div data-sender-ids></div>
                    <button type="button" id="sender-bulk-edit" class="rounded-lg border border-orange-200 bg-white px-3 py-2 text-sm font-semibold text-orange-700 hover:bg-orange-100">{{ __('sender.bulk_edit') }}</button>
                </form>
                <form id="sender-bulk-delete-form" method="POST" action="{{ route('newsletter-senders.bulk-destroy') }}" data-confirm="{{ __('sender.confirm_bulk_delete') }}">
                    @csrf
                    @method('DELETE')
                    <div data-sender-ids></div>
                    <button type="button" id="sender-bulk-delete" class="rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">{{ __('sender.bulk_delete') }}</button>
                </form>
            </div>
        </div>
        <div class="bg-white rounded-xl border p-4 overflow-x-auto">
            <table id="sender-accounts-table" class="w-full text-sm">
                <thead><tr class="text-left border-b">
                    <th class="p-2 text-center"><input id="sender-select-all" type="checkbox" aria-label="{{ __('sender.select_all') }}" class="rounded border-gray-300 text-orange-500 focus:ring-orange-400"></th>
                    <th class="p-2">{{ __('sender.account') }}</th><th class="p-2">{{ __('sender.fields.from_address') }}</th><th class="p-2">{{ __('sender.default') }}</th><th class="p-2 text-right">{{ __('app.actions') }}</th>
                </tr></thead>
                <tbody>
                @forelse($accounts as $saved)
                    <tr class="border-b">
                        <td class="p-2 text-center"><input type="checkbox" value="{{ $saved->id }}" class="sender-row-select rounded border-gray-300 text-orange-500 focus:ring-orange-400" aria-label="{{ __('sender.select_account', ['account' => $saved->label]) }}"></td>
                        <td class="p-2">{{ $saved->label }}<span class="block text-xs text-gray-500">{{ $saved->is_active ? __('sender.active') : __('sender.inactive') }}</span></td>
                        <td class="p-2">{{ $saved->from_name }} &lt;{{ $saved->from_address }}&gt;</td>
                        <td class="p-2">@foreach($defaults as $type => $id) @if((int) $id === $saved->id) <span class="block">{{ ucfirst($type) }} Peer</span> @endif @endforeach</td>
                        <td class="p-2"><div class="flex items-center justify-end gap-3">
                            <a class="text-orange-600 hover:underline" href="{{ route('newsletter-senders.edit', $saved) }}">{{ __('sender.edit') }}</a>
                            <form method="POST" action="{{ route('newsletter-senders.destroy', $saved) }}" data-confirm="{{ __('sender.confirm_delete', ['account' => $saved->label]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">{{ __('sender.delete') }}</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-4 text-gray-500">{{ __('sender.empty') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-xl border p-5">
            <div class="flex justify-between mb-4"><h3 class="font-bold">{{ $account ? __('sender.edit') : __('sender.add') }}</h3>
                @if($account)<a class="text-orange-600" href="{{ route('newsletter-senders.index') }}">{{ __('sender.add') }}</a>@endif
            </div>
            <form method="POST" action="{{ $account ? route('newsletter-senders.update', $account) : route('newsletter-senders.store') }}" class="space-y-4">
                @csrf
                @if($account) @method('PUT') @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach(['label', 'from_address', 'from_name', 'host', 'port', 'username'] as $field)
                        <div>
                            <label for="sender-{{ $field }}" class="block text-sm font-medium mb-1">{{ __('sender.fields.' . $field) }}</label>
                            <input id="sender-{{ $field }}" name="{{ $field }}" type="{{ $field === 'from_address' ? 'email' : ($field === 'port' ? 'number' : 'text') }}"
                                value="{{ old($field, $account?->$field ?? ($field === 'port' ? 587 : '')) }}" required
                                @if($field === 'port') min="1" max="65535" @else maxlength="255" @endif
                                class="w-full border rounded-lg px-3 py-2 text-sm">
                            @error($field)<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                    <div>
                        <label for="sender-encryption" class="block text-sm font-medium mb-1">{{ __('sender.fields.encryption') }}</label>
                        <select id="sender-encryption" name="encryption" class="w-full border rounded-lg px-3 py-2">
                            <option value="starttls" @selected(old('encryption', $account?->encryption ?? 'starttls') === 'starttls')>STARTTLS (587)</option>
                            <option value="smtps" @selected(old('encryption', $account?->encryption) === 'smtps')>SSL/TLS (465)</option>
                        </select>
                        @error('encryption')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="sender-password" class="block text-sm font-medium mb-1">{{ __('sender.fields.password') }}</label>
                        <input id="sender-password" type="password" name="password" autocomplete="new-password" maxlength="4096" @required(!$account) class="w-full border rounded-lg px-3 py-2">
                        @error('password')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>
                </div>
                <p class="text-xs text-gray-500">{{ __('sender.password_hint') }}</p>
                @foreach(['is_active' => 'active', 'default_academic' => 'default_academic', 'default_employer' => 'default_employer'] as $field => $label)
                    <input type="hidden" name="{{ $field }}" value="0">
                    <label class="flex gap-2 items-center text-sm">
                        <input type="checkbox" name="{{ $field }}" value="1"
                            @checked(old($field, $field === 'is_active' ? ($account?->is_active ?? true) : ($account && (int) $defaults[str_replace('default_', '', $field)] === $account->id)))>
                        {{ __('sender.' . $label) }}
                    </label>
                @endforeach
                @error('is_active')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-500">{{ __('sender.permission') }}</p>
                <button class="btn-sipeer" type="submit">{{ __('sender.save') }}</button>
            </form>
        </div>
    </div>
    <script>
        (() => {
            const table = document.getElementById('sender-accounts-table');
            const toolbar = document.getElementById('sender-bulk-actions');
            const selectAll = document.getElementById('sender-select-all');
            const selectedCount = document.getElementById('sender-selected-count');
            if (!table || !toolbar || !selectAll) return;

            const rowChecks = () => Array.from(table.querySelectorAll('.sender-row-select'));
            const selectedIds = () => rowChecks().filter((input) => input.checked).map((input) => input.value);
            const update = () => {
                const checks = rowChecks();
                const selected = checks.filter((input) => input.checked).length;
                toolbar.classList.toggle('hidden', selected === 0);
                toolbar.classList.toggle('flex', selected > 0);
                selectedCount.textContent = String(selected);
                selectAll.checked = checks.length > 0 && selected === checks.length;
                selectAll.indeterminate = selected > 0 && selected < checks.length;
            };
            const fillForm = (form) => {
                const holder = form.querySelector('[data-sender-ids]');
                holder.replaceChildren();
                selectedIds().forEach((id) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'account_ids[]';
                    input.value = id;
                    holder.appendChild(input);
                });
            };

            table.addEventListener('change', (event) => {
                if (event.target.matches('.sender-row-select')) update();
            });
            selectAll.addEventListener('change', () => {
                rowChecks().forEach((input) => { input.checked = selectAll.checked; });
                update();
            });
            document.getElementById('sender-bulk-edit').addEventListener('click', () => {
                const form = document.getElementById('sender-bulk-edit-form');
                fillForm(form);
                form.submit();
            });
            document.getElementById('sender-bulk-delete').addEventListener('click', () => {
                if (!window.confirm(document.getElementById('sender-bulk-delete-form').dataset.confirm)) return;
                const form = document.getElementById('sender-bulk-delete-form');
                fillForm(form);
                form.submit();
            });
            document.querySelectorAll('form[data-confirm]').forEach((form) => {
                if (form.id === 'sender-bulk-delete-form') return;
                form.addEventListener('submit', (event) => {
                    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
                });
            });
        })();
    </script>
</x-app-layout>
