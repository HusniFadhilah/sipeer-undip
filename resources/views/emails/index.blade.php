<x-app-layout :title="__('app.newsletter_title')">
<style>
.campaign-status-completed    { display:inline-flex;align-items:center;gap:4px;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;border-radius:999px;font-size:.7rem;font-weight:700;padding:2px 10px; }
.campaign-status-partial_failed { display:inline-flex;align-items:center;gap:4px;background:#fffbeb;color:#d97706;border:1px solid #fde68a;border-radius:999px;font-size:.7rem;font-weight:700;padding:2px 10px; }
.campaign-status-failed       { display:inline-flex;align-items:center;gap:4px;background:#fef2f2;color:#dc2626;border:1px solid #fecaca;border-radius:999px;font-size:.7rem;font-weight:700;padding:2px 10px; }
.campaign-status-sending      { display:inline-flex;align-items:center;gap:4px;background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;border-radius:999px;font-size:.7rem;font-weight:700;padding:2px 10px; }
.campaign-status-cancelled    { display:inline-flex;align-items:center;gap:4px;background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;border-radius:999px;font-size:.7rem;font-weight:700;padding:2px 10px; }
.campaign-status-default      { display:inline-flex;align-items:center;gap:4px;background:#f8fafc;color:#64748b;border:1px solid #e2e8f0;border-radius:999px;font-size:.7rem;font-weight:700;padding:2px 10px; }
.sent-bar { height:4px;border-radius:999px;background:#e2e8f0;overflow:hidden;width:56px; }
.sent-fill { height:100%;border-radius:999px;background:#16a34a; }
</style>

    <div class="space-y-4">

        {{-- Header --}}
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#fff4ed;">
                    <svg class="w-5 h-5" fill="none" stroke="#F37021" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">{{ __('app.newsletter_history_title') }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ __('app.newsletter_history_desc') }}</p>
                </div>
            </div>
            <a href="{{ route('emails.compose') }}" class="btn-sipeer text-sm">
                <svg class="w-4 h-4 inline -mt-0.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                {{ __('app.newsletter_create') }}
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        {{-- Filters --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 grid grid-cols-2 md:grid-cols-4 gap-3">
            <input type="text" id="filter-subject" placeholder="{{ __('app.newsletter_search_subject') }}"
                class="col-span-2 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
            <select id="filter-status" class="border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:border-orange-400">
                <option value="">{{ __('app.newsletter_all_statuses') }}</option>
                <option value="completed">{{ __('app.status_completed') }}</option>
                <option value="partial_failed">{{ __('app.status_partial_failed') }}</option>
                <option value="failed">{{ __('app.status_failed') }}</option>
                <option value="sending">{{ __('app.status_sending') }}</option>
                <option value="cancelled">{{ __('app.status_cancelled') }}</option>
            </select>
            <button type="button" id="filter-reset"
                class="inline-flex items-center justify-center text-sm text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg px-3 py-2">
                {{ __('app.newsletter_reset_filter') }}
            </button>
        </div>

        <div id="campaign-bulk-bar" class="hidden items-center justify-between flex-wrap gap-3 rounded-xl border border-orange-200 bg-orange-50 px-4 py-3">
            <span class="text-sm font-semibold text-orange-800"><span id="campaign-selected-count">0</span> {{ __('app.items_selected_suffix') }}</span>
            <div class="flex flex-wrap items-center gap-2">
                <form id="campaign-bulk-resend-form" method="POST" action="{{ route('emails.bulk-resend') }}">
                    @csrf
                    <div data-campaign-id-inputs></div>
                    <button type="button" id="campaign-bulk-resend" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ __('app.newsletter_bulk_resend_button') }}</button>
                </form>
                <form id="campaign-bulk-retry-form" method="POST" action="{{ route('emails.bulk-retry-failed') }}">
                    @csrf
                    <div data-campaign-id-inputs></div>
                    <button type="button" id="campaign-bulk-retry" class="rounded-lg bg-orange-500 px-3 py-2 text-sm font-semibold text-white hover:bg-orange-600">{{ __('app.newsletter_bulk_retry_button') }}</button>
                </form>
                <form id="campaign-bulk-delete-form" method="POST" action="{{ route('emails.bulk-destroy') }}">
                    @csrf
                    @method('DELETE')
                    <div data-campaign-id-inputs></div>
                    <button type="button" id="campaign-bulk-delete" class="rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">{{ __('app.newsletter_bulk_delete_button') }}</button>
                </form>
                <button type="button" id="campaign-selection-clear" class="rounded-lg border border-orange-200 px-3 py-2 text-sm font-semibold text-orange-800 hover:bg-orange-100">{{ __('app.btn_cancel_selection') }}</button>
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table id="campaigns-table" class="w-full text-sm js-data-table" data-dt-page-length="25" data-dt-order-column="10" data-dt-order-direction="desc">
                    <thead>
                        <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                            <th class="px-3 py-3 text-center" data-dt-orderable="false" data-dt-searchable="false"><input id="campaign-select-all" type="checkbox" aria-label="{{ __('app.select_all') }}" class="rounded border-gray-300 text-orange-500 focus:ring-orange-400"></th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_subject') }}</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_by') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.status') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_recipients') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_sent') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_failed') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_cancelled_count') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_opened') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_responded') }}</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">{{ __('app.newsletter_time') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($campaigns as $campaign)
                        @php
                            $statusKey = in_array($campaign->status, ['completed','partial_failed','failed','sending','cancelled']) ? $campaign->status : 'default';
                            $sentPct = $campaign->recipient_count > 0 ? ($campaign->sent_count / $campaign->recipient_count * 100) : 0;
                            $statusLabel = match($campaign->status) {
                                'completed'      => __('app.status_completed'),
                                'partial_failed' => __('app.status_partial_failed'),
                                'failed'         => __('app.status_failed'),
                                'sending'        => __('app.status_sending_dots'),
                                'cancelled'      => __('app.status_cancelled'),
                                default          => $campaign->status ?? '—',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-3 py-3 text-center"><input type="checkbox" class="campaign-row-select rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="{{ $campaign->id }}" aria-label="{{ __('app.newsletter_select_campaign', ['subject' => $campaign->subject]) }}"></td>
                            <td class="px-4 py-3 max-w-xs">
                                <div class="font-semibold text-gray-800 truncate">{{ $campaign->subject }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                                {{ $campaign->creator?->name ?? '—' }}
                            </td>
                            <td class="px-3 py-3 text-center" data-order="{{ $campaign->status }}" data-search="{{ $campaign->status }}">
                                <span class="campaign-status-{{ $statusKey }}">
                                    @if($campaign->status === 'completed')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    @elseif($campaign->status === 'failed')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                    @elseif($campaign->status === 'partial_failed')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v4m0 4h.01"/></svg>
                                    @endif
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-center font-mono font-semibold text-gray-700">{{ $campaign->recipient_count }}</td>
                            <td class="px-3 py-3 text-center" data-order="{{ $campaign->sent_count }}">
                                <div class="flex flex-col items-center gap-1">
                                    <span class="font-mono font-semibold {{ $campaign->sent_count > 0 ? 'text-green-700' : 'text-gray-400' }}">{{ $campaign->sent_count }}</span>
                                    @if($campaign->recipient_count > 0)
                                    <div class="sent-bar">
                                        <div class="sent-fill" style="width:{{ round($sentPct) }}%;{{ $campaign->failed_count > 0 ? 'background:#d97706;' : '' }}"></div>
                                    </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-3 py-3 text-center font-mono font-semibold {{ $campaign->failed_count > 0 ? 'text-red-600' : 'text-gray-300' }}">{{ $campaign->failed_count }}</td>
                            <td class="px-3 py-3 text-center font-mono font-semibold {{ $campaign->cancelled_count > 0 ? 'text-slate-600' : 'text-gray-300' }}">{{ $campaign->cancelled_count }}</td>
                            <td class="px-3 py-3 text-center whitespace-nowrap" data-order="{{ $campaign->opened_count }}">
                                @if($campaign->open_tracking_enabled)
                                    <span class="font-mono font-semibold text-blue-700">{{ $campaign->opened_count }}</span>
                                    <span class="text-xs text-gray-400">({{ $campaign->sent_count ? round($campaign->opened_count / $campaign->sent_count * 100) : 0 }}%)</span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-center whitespace-nowrap" data-order="{{ $campaign->responded_count }}">
                                <span class="font-mono font-semibold text-violet-700">{{ $campaign->responded_count }}</span>
                                <span class="text-xs text-gray-400">({{ $campaign->sent_count ? round($campaign->responded_count / $campaign->sent_count * 100) : 0 }}%)</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap" data-order="{{ ($campaign->sent_at ?? $campaign->created_at)->timestamp }}">
                                {{ ($campaign->sent_at ?? $campaign->created_at)->format('d M Y') }}<br>
                                <span class="text-gray-400">{{ ($campaign->sent_at ?? $campaign->created_at)->format('H:i') }}</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('emails.show', $campaign) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        {{ __('app.btn_detail') }}
                                    </a>
                                    <a href="{{ route('emails.compose', ['campaign_id' => $campaign->id]) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-orange-600 bg-orange-50 hover:bg-orange-100 transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        {{ __('app.newsletter_resend') }}
                                    </a>
                                    @if($campaign->status !== 'sending' && $campaign->processing_count === 0)
                                    <form method="POST" action="{{ route('emails.destroy', $campaign) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="swalDelete(this.closest('form'), @json(__('app.newsletter_delete_confirm')))"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 transition-colors">
                                            {{ __('app.newsletter_delete') }}
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    (() => {
        const subjectInput = document.getElementById('filter-subject');
        const statusSelect = document.getElementById('filter-status');
        const resetBtn     = document.getElementById('filter-reset');

        // app.js fires sipeer:ready AFTER initDataTables(), so the instance exists by then
        window.addEventListener('sipeer:ready', () => {
            const $ = window.jQuery;
            if (!$ || !$.fn || !$.fn.DataTable) return;

            const dt = $('#campaigns-table').DataTable(); // returns existing instance

            subjectInput.addEventListener('input', function () {
                dt.column(1).search(this.value).draw();
            });

            statusSelect.addEventListener('change', function () {
                // Status is column 3 because the first column contains selection checkboxes.
                dt.column(3).search(this.value).draw();
            });

            resetBtn.addEventListener('click', function () {
                subjectInput.value = '';
                statusSelect.value = '';
                dt.search('').columns().search('').draw();
            });
        }, { once: true });
    })();

    (() => {
        const table = document.getElementById('campaigns-table');
        const bar = document.getElementById('campaign-bulk-bar');
        const selectAll = document.getElementById('campaign-select-all');
        const selectedCount = document.getElementById('campaign-selected-count');
        const selected = new Set();
        if (!table || !bar || !selectAll) return;

        const visibleRows = () => Array.from(table.querySelectorAll('.campaign-row-select'));
        const update = () => {
            bar.classList.toggle('hidden', selected.size === 0);
            bar.classList.toggle('flex', selected.size > 0);
            selectedCount.textContent = String(selected.size);
            const rows = visibleRows();
            const checked = rows.filter((input) => input.checked).length;
            selectAll.checked = rows.length > 0 && checked === rows.length;
            selectAll.indeterminate = checked > 0 && checked < rows.length;
        };
        const syncVisibleRows = () => {
            visibleRows().forEach((input) => { input.checked = selected.has(input.value); });
            update();
        };
        const addIdsToForm = (form) => {
            const holder = form.querySelector('[data-campaign-id-inputs]');
            holder.replaceChildren();
            selected.forEach((id) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'campaign_ids[]';
                input.value = id;
                holder.appendChild(input);
            });
        };

        table.addEventListener('change', (event) => {
            if (event.target.matches('.campaign-row-select')) {
                event.target.checked ? selected.add(event.target.value) : selected.delete(event.target.value);
                update();
            }
        });
        selectAll.addEventListener('change', () => {
            visibleRows().forEach((input) => {
                input.checked = selectAll.checked;
                selectAll.checked ? selected.add(input.value) : selected.delete(input.value);
            });
            update();
        });
        table.addEventListener('sipeer:datatable-draw', syncVisibleRows);
        document.getElementById('campaign-selection-clear').addEventListener('click', () => {
            selected.clear();
            syncVisibleRows();
        });

        document.getElementById('campaign-bulk-retry').addEventListener('click', () => {
            if (!selected.size) return;
            const form = document.getElementById('campaign-bulk-retry-form');
            addIdsToForm(form);
            swalConfirm(form, @json(__('app.newsletter_bulk_retry_title')), @json(__('app.newsletter_bulk_retry_confirm')), @json(__('app.newsletter_bulk_retry_button')), '#F37021');
        });
        document.getElementById('campaign-bulk-resend').addEventListener('click', () => {
            if (!selected.size) return;
            const form = document.getElementById('campaign-bulk-resend-form');
            addIdsToForm(form);
            swalConfirm(form, @json(__('app.newsletter_bulk_resend_title')), @json(__('app.newsletter_bulk_resend_confirm')), @json(__('app.newsletter_bulk_resend_button')), '#2563eb');
        });
        document.getElementById('campaign-bulk-delete').addEventListener('click', () => {
            if (!selected.size) return;
            const form = document.getElementById('campaign-bulk-delete-form');
            addIdsToForm(form);
            swalConfirm(form, @json(__('app.newsletter_bulk_delete_title')), @json(__('app.newsletter_bulk_delete_confirm')), @json(__('app.newsletter_bulk_delete_button')), '#dc2626');
        });

        syncVisibleRows();
    })();
    </script>
</x-app-layout>
