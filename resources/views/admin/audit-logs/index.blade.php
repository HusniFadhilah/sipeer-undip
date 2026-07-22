<x-app-layout :title="__('admin.audit_log')">
    <div class="space-y-4">
        @if(Auth::user()->isSuperAdmin())
        <div id="bulk-action-bar" class="hidden bg-orange-50 border border-orange-200 rounded-xl px-5 py-3 flex items-center justify-between flex-wrap gap-3">
            <span class="text-sm font-medium text-orange-700"><span id="selected-count">0</span> {{ __('app.items_selected_suffix') }}</span>
            <div class="flex items-center gap-2 flex-wrap">
                <form id="bulk-delete-form" method="POST" action="{{ route('audit-logs.bulk-delete') }}">
                    @csrf
                    <div id="bulk-ids-delete"></div>
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:bg-red-700">
                        {{ __('app.btn_delete') }}
                    </button>
                </form>
                <button type="button" id="clear-selection" class="text-sm text-gray-500 hover:text-gray-700 px-2 py-1.5 border border-gray-300 rounded-lg">{{ __('app.btn_cancel_selection') }}</button>
            </div>
        </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-200">
                <h3 class="font-semibold text-gray-800">{{ __('admin.audit_log') }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm js-data-table" data-dt-page-length="25">
                    <thead class="bg-gray-50">
                        <tr>
                            @if(Auth::user()->isSuperAdmin())
                            <th class="px-4 py-3 w-8" data-dt-orderable="false" data-dt-searchable="false">
                                <input type="checkbox" id="select-all" class="rounded border-gray-300 cursor-pointer">
                            </th>
                            @endif
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Waktu</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">User</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('app.actions') }}</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Entity</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">IP</th>
                            @if(Auth::user()->isSuperAdmin())
                            <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($logs as $log)
                        <tr class="hover:bg-gray-50">
                            @if(Auth::user()->isSuperAdmin())
                            <td class="px-4 py-2">
                                <input type="checkbox" class="row-checkbox rounded border-gray-300 cursor-pointer" data-id="{{ $log->id }}">
                            </td>
                            @endif
                            <td class="px-4 py-2 text-xs text-gray-500">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="px-4 py-2">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-2 font-mono text-xs text-sipeer">{{ $log->action }}</td>
                            <td class="px-4 py-2 text-xs text-gray-500">{{ $log->entity_type }}#{{ $log->entity_id }}</td>
                            <td class="px-4 py-2 text-xs font-mono text-gray-400">{{ $log->ip_address }}</td>
                            @if(Auth::user()->isSuperAdmin())
                            <td class="px-4 py-2">
                                <div class="flex items-center justify-center">
                                    <form method="POST" action="{{ route('audit-logs.destroy', $log) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="swalDelete(this.closest('form'), 'Log aktivitas ini akan dihapus permanen.')" class="text-red-500 hover:text-red-700 p-1" title="{{ __('app.btn_delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(Auth::user()->isSuperAdmin())
    <script>
    (() => {
        const selectedIds = new Set();
        const bar = document.getElementById('bulk-action-bar');
        const countEl = document.getElementById('selected-count');
        const selectAllCb = document.getElementById('select-all');
        const table = document.querySelector('table.js-data-table');
        if (!bar || !table) return;

        function updateBar() {
            countEl.textContent = selectedIds.size;
            bar.classList.toggle('hidden', selectedIds.size === 0);
        }

        function syncVisibleCheckboxes() {
            const checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(cb => cb.checked = selectedIds.has(cb.dataset.id));
            selectAllCb.checked = checkboxes.length > 0 && Array.from(checkboxes).every(cb => cb.checked);
        }

        function populateIds(containerId) {
            const container = document.getElementById(containerId);
            container.innerHTML = '';
            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                container.appendChild(input);
            });
        }

        document.getElementById('clear-selection').addEventListener('click', () => {
            selectedIds.clear();
            syncVisibleCheckboxes();
            updateBar();
        });

        selectAllCb.addEventListener('change', function () {
            document.querySelectorAll('.row-checkbox').forEach(cb => {
                cb.checked = this.checked;
                this.checked ? selectedIds.add(cb.dataset.id) : selectedIds.delete(cb.dataset.id);
            });
            updateBar();
        });

        table.addEventListener('change', function (e) {
            if (!e.target.classList.contains('row-checkbox')) return;
            e.target.checked ? selectedIds.add(e.target.dataset.id) : selectedIds.delete(e.target.dataset.id);
            syncVisibleCheckboxes();
            updateBar();
        });

        table.addEventListener('sipeer:datatable-draw', syncVisibleCheckboxes);

        document.getElementById('bulk-delete-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const form = this;
            const _i18n = window.SIPEER_I18N || {};
            Swal.fire({
                title: _i18n.confirmBulkDeleteTitle || @json(__('app.confirm_bulk_delete_title')),
                text: `${@json(__('app.btn_delete'))} ${selectedIds.size} ${_i18n.data || @json(__('app.data'))}? ${_i18n.actionIrreversible || ''}`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: _i18n.btnYesDeleteAll || @json(__('app.btn_yes_delete_all')),
                cancelButtonText: _i18n.btnCancel || @json(__('app.btn_cancel')),
                reverseButtons: true
            }).then(r => {
                if (r.isConfirmed) {
                    populateIds('bulk-ids-delete');
                    form.submit();
                }
            });
        });
    })();
    </script>
    @endif
</x-app-layout>
