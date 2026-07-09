<x-app-layout :title="$title">
    <div class="space-y-4">
        <div class="flex justify-end">
            <a href="{{ $backUrl }}" class="text-sm text-gray-500 hover:text-gray-700">{{ __('app.lbl_back') }}</a>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3">
                <p class="text-sm font-medium text-red-700 mb-1">{{ __('app.errors_title') }}</p>
                <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $action }}" id="bulk-master-form" class="space-y-4">
            @csrf
            @if(($method ?? 'POST') !== 'POST')
                @method($method)
            @endif
            @foreach(($hidden ?? []) as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach

            @if(($mode ?? 'create') === 'create')
                <div class="bg-white rounded-xl border border-gray-200 px-5 py-3 flex items-center justify-between flex-wrap gap-3">
                    <span class="text-sm font-semibold text-gray-700">{{ $title }}</span>
                    <button type="button" id="bulk-add-row" class="btn-sipeer text-sm">+ {{ __('app.btn_add') }}</button>
                </div>
            @endif

            <div id="bulk-rows" class="space-y-3">
                @foreach($rows as $index => $row)
                    @include('admin.bulk-row', ['index' => $index, 'row' => $row, 'fields' => $fields, 'mode' => $mode ?? 'create'])
                @endforeach
            </div>

            <div class="flex flex-wrap gap-3 items-center pt-1">
                <button type="submit" class="btn-sipeer">{{ __('app.btn_save_data') }}</button>
                <a href="{{ $backUrl }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
            </div>
        </form>
    </div>

    @if(($mode ?? 'create') === 'create')
        <template id="bulk-row-template">
            @include('admin.bulk-row', ['index' => '__INDEX__', 'row' => [], 'fields' => $fields, 'mode' => 'create'])
        </template>
    @endif

    <script>
        (() => {
            const rows = document.getElementById('bulk-rows');
            const template = document.getElementById('bulk-row-template');
            let nextIndex = {{ count($rows) }};

            function renumber() {
                rows.querySelectorAll('[data-row-number]').forEach((node, index) => {
                    node.textContent = index + 1;
                });
                rows.querySelectorAll('[data-remove-row]').forEach((button) => {
                    button.disabled = rows.children.length <= 1;
                    button.classList.toggle('opacity-40', rows.children.length <= 1);
                });
            }

            document.getElementById('bulk-add-row')?.addEventListener('click', () => {
                const wrapper = document.createElement('div');
                wrapper.innerHTML = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
                rows.appendChild(wrapper.firstElementChild);
                renumber();
            });

            rows.addEventListener('click', (event) => {
                const button = event.target.closest('[data-remove-row]');
                if (!button || rows.children.length <= 1) return;
                button.closest('[data-bulk-row]')?.remove();
                renumber();
            });

            renumber();
        })();
    </script>
</x-app-layout>
