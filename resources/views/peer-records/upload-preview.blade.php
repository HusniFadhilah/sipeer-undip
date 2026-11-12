<x-app-layout :title="__('peer.preview_upload') . ' ' . __('peer.' . $peerType . '_peer')">
    <style>
        .prev-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .prev-kpi {
            background: #fff;
            border-radius: 12px;
            padding: 18px 20px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .07);
        }

        .prev-kpi .val {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
        }

        .prev-kpi .lbl {
            font-size: .75rem;
            color: #64748b;
            margin-top: 4px;
            font-weight: 500;
        }

        .tag-valid {
            background: #dcfce7;
            color: #15803d;
            padding: 2px 10px;
            border-radius: 99px;
            font-size: .7rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .tag-invalid {
            background: #fee2e2;
            color: #b91c1c;
            padding: 2px 10px;
            border-radius: 99px;
            font-size: .7rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .tag-warn {
            background: #fef9c3;
            color: #92400e;
            padding: 2px 10px;
            border-radius: 99px;
            font-size: .7rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .import-row-checkbox,
        .import-select-all {
            width: 16px;
            height: 16px;
            accent-color: #f97316;
            cursor: pointer;
            vertical-align: middle;
        }

        .import-selection-count {
            color: #64748b;
            font-size: .8rem;
            font-weight: 600;
        }

        .js-preview-import:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        /* Row colors beat DataTables .odd/.even striping */
        table.dataTable tbody tr.row-valid,
        table.dataTable tbody tr.row-valid.odd,
        table.dataTable tbody tr.row-valid.even {
            background-color: #f0fdf4 !important;
        }

        table.dataTable tbody tr.row-invalid,
        table.dataTable tbody tr.row-invalid.odd,
        table.dataTable tbody tr.row-invalid.even {
            background-color: #fef2f2 !important;
        }

        table.dataTable tbody tr.row-warn,
        table.dataTable tbody tr.row-warn.odd,
        table.dataTable tbody tr.row-warn.even {
            background-color: #fffbeb !important;
        }

        table.dataTable tbody tr.row-valid:hover td {
            background-color: #dcfce7 !important;
        }

        table.dataTable tbody tr.row-invalid:hover td {
            background-color: #fee2e2 !important;
        }

        table.dataTable tbody tr.row-warn:hover td {
            background-color: #fef9c3 !important;
        }

        .err-item {
            display: flex;
            align-items: flex-start;
            gap: 5px;
            font-size: .73rem;
            color: #b91c1c;
            line-height: 1.45;
            margin-top: 3px;
        }

        .warn-item {
            display: flex;
            align-items: flex-start;
            gap: 5px;
            font-size: .73rem;
            color: #92400e;
            line-height: 1.45;
            margin-top: 3px;
        }

        .err-bullet {
            flex-shrink: 0;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #fee2e2;
            color: #b91c1c;
            font-size: .6rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }

        .warn-bullet {
            flex-shrink: 0;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #fef9c3;
            color: #92400e;
            font-size: .6rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }

        /* Preview-specific button styles (explicit to avoid Tailwind/DT conflicts) */
        .prev-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: .82rem;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
            white-space: nowrap;
            line-height: 1;
        }

        .prev-btn-success {
            background: #16a34a;
            color: #fff !important;
            box-shadow: 0 2px 6px rgba(22, 163, 74, .3);
        }

        .prev-btn-success:hover {
            background: #15803d;
        }

        .prev-btn-secondary {
            background: #f1f5f9;
            color: #475569 !important;
            border: 1px solid #e2e8f0;
        }

        .prev-btn-secondary:hover {
            background: #e2e8f0;
        }

        .prev-btn-dark {
            background: #1e293b;
            color: #fff !important;
        }

        .prev-btn-dark:hover {
            background: #0f172a;
        }

        .prev-btn-ghost {
            background: transparent;
            color: #64748b !important;
            border: 1px solid #e2e8f0;
        }

        .prev-btn-ghost:hover {
            background: #f8fafc;
            color: #1e293b !important;
        }

        .prev-btn-sm {
            padding: 6px 12px;
            font-size: .75rem;
            border-radius: 6px;
        }
    </style>

    {{-- ── KPI Summary ──────────────────────────────────── --}}
    <div class="prev-summary">
        <div class="prev-kpi" style="border-top:4px solid #64748b;">
            <div class="val" style="color:#1e293b;">{{ $batch->total_rows }}</div>
            <div class="lbl">{{ __('peer.preview_total_rows') }}</div>
        </div>
        <div class="prev-kpi" style="border-top:4px solid #16a34a;">
            <div class="val" style="color:#15803d;">{{ $batch->valid_rows }}</div>
            <div class="lbl">{{ __('peer.preview_valid_rows') }}</div>
        </div>
        <div class="prev-kpi" style="border-top:4px solid #dc2626;">
            <div class="val" style="color:#b91c1c;">{{ $batch->invalid_rows }}</div>
            <div class="lbl">{{ __('peer.preview_invalid_rows') }}</div>
        </div>
    </div>

    {{-- ── Action Bar ───────────────────────────────────── --}}
    <div class="sp-card" style="margin-bottom:20px;">
        <div
            style="padding:16px 18px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">

            {{-- Primary actions --}}
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                @if ($batch->valid_rows > 0)
                    <form id="peer-import-form-{{ $batch->id }}" method="POST"
                        action="{{ route('peer-records.upload.import', $peerType) }}" style="display:contents;">
                        @csrf
                        <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                        <input type="hidden" name="use_selected_rows" value="1">
                        @foreach ($rows as $row)
                            @if ($row['valid'])
                                <input type="hidden" name="selected_rows[]" value="{{ $row['row'] }}"
                                    data-selected-import-row="{{ $row['row'] }}">
                            @endif
                        @endforeach
                        <button type="button" class="prev-btn prev-btn-success js-preview-import"
                            data-confirm-title="{{ __('peer.confirm_import') }}"
                            data-confirm-text="{{ __('peer.import_selected_confirm', ['count' => '__COUNT__']) }}"
                            data-confirm-button="{{ __('app.btn_import') }}" data-confirm-color="#16a34a">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="js-import-button-label">{{ __('peer.preview_import_selected_btn', ['count' => $batch->valid_rows]) }}</span>
                        </button>
                    </form>
                    <span class="import-selection-count js-import-selection-count"
                        data-selected-template="{{ __('peer.preview_selected_count', ['selected' => '__SELECTED__', 'total' => '__TOTAL__']) }}"
                        data-valid-count="{{ $batch->valid_rows }}">{{ __('peer.preview_selected_count', ['selected' => $batch->valid_rows, 'total' => $batch->valid_rows]) }}</span>
                @else
                    <span
                        style="display:inline-flex; align-items:center; gap:7px; padding:9px 16px; background:#fee2e2; color:#b91c1c; border-radius:8px; font-size:.82rem; font-weight:600;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ __('peer.preview_no_valid') }}
                    </span>
                @endif

                <a href="{{ route('peer-records.upload', $peerType) }}" class="prev-btn prev-btn-secondary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    {{ __('peer.preview_upload_other') }}
                </a>
            </div>

            {{-- Secondary actions --}}
            <div style="display:flex; align-items:center; gap:8px;">
                <a href="{{ route('peer-records.template', $peerType) }}" class="prev-btn prev-btn-dark prev-btn-sm">
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                    </svg>
                    {{ __('app.btn_download_template') }}
                </a>
                <a href="{{ route('peer-records.index', $peerType) }}" class="prev-btn prev-btn-ghost prev-btn-sm">
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    {{ __('app.btn_back') }}
                </a>
            </div>
        </div>

        @if ($batch->invalid_rows > 0)
            <div
                style="padding:12px 18px; background:#fffbeb; border-bottom:1px solid #fde68a; display:flex; align-items:flex-start; gap:10px; font-size:.8rem; color:#92400e;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    style="flex-shrink:0; margin-top:1px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><strong>{{ $batch->valid_rows > 0 ? __('peer.preview_attention') : __('peer.preview_errors') }}:</strong>
                    @if ($batch->valid_rows > 0)
                        {{ __('peer.preview_partial_fix_hint', ['count' => $batch->valid_rows]) }}
                    @else
                        {{ __('peer.preview_fix_hint') }}
                    @endif
                </span>
            </div>
        @endif
    </div>

    {{-- ── Validation Table ─────────────────────────────── --}}
    <div class="sp-card">
        <div class="sp-card-head">
            <span class="sp-card-title">
                {{ __('peer.preview_validation_result') }}
                <span
                    style="color:#64748b; font-weight:400; font-size:.78rem; margin-left:6px;">{{ $batch->original_filename }}</span>
            </span>
            <div style="display:flex; gap:8px;">
                <span class="tag-valid">{{ $batch->valid_rows }} {{ __('peer.preview_valid') }}</span>
                @if ($batch->invalid_rows > 0)
                    <span class="tag-invalid">{{ $batch->invalid_rows }} {{ __('peer.preview_invalid') }}</span>
                @endif
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="data-table js-data-table" data-dt-page-length="25" data-dt-filters="false"
                style="width:100%;">
                <thead>
                    <tr>
                        <th style="width:42px; text-align:center;" data-dt-searchable="false" data-dt-orderable="false">
                            <input type="checkbox" class="import-select-all js-import-select-all"
                                aria-label="{{ __('peer.select_all_valid_rows') }}" checked>
                        </th>
                        <th style="width:50px; text-align:center;" data-dt-searchable="false">
                            {{ __('peer.preview_row') }}</th>
                        <th style="width:96px; text-align:center;" data-dt-searchable="false">{{ __('peer.status') }}
                        </th>
                        <th style="width:90px;">{{ __('peer.faculty') }}</th>
                        <th style="width:60px; text-align:center;">{{ __('peer.year') }}</th>
                        <th style="width:65px;">{{ __('peer.title') }}</th>
                        <th style="width:130px;">{{ __('peer.first_name') }}</th>
                        <th style="width:120px;">{{ __('peer.last_name') }}</th>
                        @if ($peerType === 'employer')
                            <th style="width:160px;">{{ __('peer.position') }}</th>
                            <th style="width:140px;">{{ __('peer.industry') }}</th>
                            <th style="width:160px;">{{ __('peer.company') }}</th>
                            <th style="width:100px;">{{ __('peer.country') }}</th>
                            <th style="width:140px;">{{ __('peer.email') }}</th>
                        @else
                            <th style="width:170px;">{{ __('peer.job_title') }}</th>
                            <th style="width:160px;">{{ __('peer.institution') }}</th>
                            <th style="width:100px;">{{ __('peer.country') }}</th>
                            <th style="width:140px;">{{ __('peer.email') }}</th>
                            <th style="width:160px;">{{ __('peer.broad_subject') }}</th>
                            <th style="width:160px;">{{ __('peer.specific_subject') }}</th>
                        @endif
                        <th style="width:130px;">{{ __('peer.faculty_contact_person') }}</th>
                        <th style="min-width:220px;" data-dt-orderable="false" data-dt-searchable="false">
                            {{ __('peer.preview_errors') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        @php
                            $hasWarning = !empty($row['warnings']);
                            $rowClass = !$row['valid'] ? 'row-invalid' : ($hasWarning ? 'row-warn' : 'row-valid');
                            $facId = $row['data']['faculty_id'] ?? null;
                            $facName = $facId ? $facultyNames[$facId] ?? null : null;
                            $bsId = $row['data']['broad_subject_id'] ?? null;
                            $ssId = $row['data']['specific_subject_id'] ?? null;
                            $bsName = $bsId
                                ? $broadSubjectNames[$bsId] ?? null
                                : $row['data']['broad_subject_other'] ?? null;
                            $ssName = $ssId
                                ? $specificSubjectNames[$ssId] ?? null
                                : $row['data']['specific_subject_other'] ?? null;
                            $bsIsOther = !$bsId && !empty($row['data']['broad_subject_other']);
                            $ssIsOther = !$ssId && !empty($row['data']['specific_subject_other']);
                        @endphp
                        <tr class="{{ $rowClass }}">
                            <td style="text-align:center;">
                                @if ($row['valid'])
                                    <input type="checkbox" class="import-row-checkbox js-import-row-checkbox"
                                        value="{{ $row['row'] }}" data-import-row="{{ $row['row'] }}" checked
                                        aria-label="{{ __('peer.select_import_row', ['row' => $row['row']]) }}">
                                @endif
                            </td>
                            <td
                                style="text-align:center; font-weight:700; font-size:.72rem; color:#64748b; font-family:monospace;">
                                {{ $row['row'] }}
                            </td>

                            <td style="text-align:center;">
                                @if ($row['valid'])
                                    @if ($hasWarning)
                                        <span class="tag-warn">⚠ Peringatan</span>
                                    @else
                                        <span class="tag-valid">✓ {{ __('peer.preview_valid') }}</span>
                                    @endif
                                @else
                                    <span class="tag-invalid">✗ {{ __('peer.preview_invalid') }}</span>
                                @endif
                            </td>

                            {{-- Faculty --}}
                            <td>
                                @if ($facName)
                                    <span
                                        style="display:inline-block; background:#f1f5f9; color:#475569; font-size:.7rem; font-weight:600; padding:2px 7px; border-radius:99px; white-space:nowrap;">
                                        {{ Str::limit($facName, 20) }}
                                    </span>
                                @else
                                    <span style="color:#f97316; font-size:.72rem; font-weight:600;">–</span>
                                @endif
                            </td>

                            {{-- Year --}}
                            <td style="text-align:center; font-weight:600; color:#374151; font-size:.78rem;">
                                {{ $row['data']['year'] ?: '–' }}
                            </td>

                            {{-- Title --}}
                            <td style="font-size:.78rem; color:#374151; white-space:nowrap;">
                                {{ $row['data']['title'] ?: '–' }}
                            </td>

                            {{-- First Name --}}
                            <td style="font-weight:600; color:#1e293b; font-size:.8rem; white-space:nowrap; max-width:125px; overflow:hidden; text-overflow:ellipsis;"
                                title="{{ $row['data']['first_name'] ?? '' }}">
                                {{ $row['data']['first_name'] ?: __('peer.preview_empty') }}
                            </td>

                            {{-- Last Name --}}
                            <td style="color:#374151; font-size:.78rem; white-space:nowrap; max-width:115px; overflow:hidden; text-overflow:ellipsis;"
                                title="{{ $row['data']['last_name'] ?? '' }}">
                                {{ $row['data']['last_name'] ?: '–' }}
                            </td>

                            @if ($peerType === 'employer')
                                {{-- Position --}}
                                <td style="font-size:.78rem; max-width:155px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                    title="{{ $row['data']['position'] ?? ($row['data']['position_other'] ?? '') }}">
                                    @if ($row['data']['position_other'] ?? null)
                                        <span style="font-weight:600; color:#9333ea;">{{ __('peer.other_prefix') }}
                                            {{ $row['data']['position_other'] }}</span>
                                    @else
                                        <span style="color:#374151;">{{ $row['data']['position'] ?: '–' }}</span>
                                    @endif
                                </td>

                                {{-- Industry --}}
                                <td style="font-size:.78rem; max-width:135px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                    title="{{ $row['data']['industry'] ?? ($row['data']['industry_other'] ?? '') }}">
                                    @if ($row['data']['industry_other'] ?? null)
                                        <span style="font-weight:600; color:#9333ea;">{{ __('peer.other_prefix') }}
                                            {{ $row['data']['industry_other'] }}</span>
                                    @else
                                        <span style="color:#374151;">{{ $row['data']['industry'] ?: '–' }}</span>
                                    @endif
                                </td>

                                {{-- Company --}}
                                <td style="color:#374151; font-size:.78rem; max-width:155px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                    title="{{ $row['data']['company'] ?? '' }}">
                                    {{ $row['data']['company'] ?: '–' }}
                                </td>

                                {{-- Country --}}
                                <td style="color:#64748b; font-size:.75rem; white-space:nowrap;">
                                    {{ $row['data']['country'] ?: '–' }}
                                </td>

                                {{-- Email --}}
                                <td style="color:#64748b; font-size:.75rem; max-width:135px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                    title="{{ $row['data']['email'] ?? '' }}">
                                    {{ $row['data']['email'] ?: '–' }}
                                </td>
                            @else
                                {{-- Job Title --}}
                                <td style="font-size:.78rem; max-width:165px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                    title="{{ $row['data']['job_title'] ?? ($row['data']['job_title_other'] ?? '') }}">
                                    @if ($row['data']['job_title_other'] ?? null)
                                        <span style="font-weight:600; color:#9333ea;">{{ __('peer.other_prefix') }}
                                            {{ $row['data']['job_title_other'] }}</span>
                                    @else
                                        <span style="color:#374151;">{{ $row['data']['job_title'] ?: '–' }}</span>
                                    @endif
                                </td>

                                {{-- Institution --}}
                                <td style="color:#374151; font-size:.78rem; max-width:155px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                    title="{{ $row['data']['institution'] ?? '' }}">
                                    {{ $row['data']['institution'] ?: '–' }}
                                </td>

                                {{-- Country --}}
                                <td style="color:#64748b; font-size:.75rem; white-space:nowrap;">
                                    {{ $row['data']['country'] ?: '–' }}
                                </td>

                                {{-- Email --}}
                                <td style="color:#64748b; font-size:.75rem; max-width:135px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                    title="{{ $row['data']['email'] ?? '' }}">
                                    {{ $row['data']['email'] ?: '–' }}
                                </td>

                                {{-- Broad Subject --}}
                                <td style="font-size:.75rem;">
                                    @if ($bsName)
                                        <span
                                            style="font-weight:600; color:{{ $bsIsOther ? '#9333ea' : '#3b82f6' }};">
                                            {{ $bsIsOther ? __('peer.other_prefix') . ' ' : '' }}{{ $bsName }}
                                        </span>
                                    @else
                                        <span style="color:#9ca3af; font-style:italic;">–</span>
                                    @endif
                                </td>

                                {{-- Specific Subject --}}
                                <td style="font-size:.75rem; color:{{ $ssIsOther ? '#9333ea' : '#64748b' }};">
                                    @if ($ssIsOther)
                                        {{ __('peer.other_prefix') }}
                                    @endif{{ $ssName ?? '–' }}
                                </td>
                            @endif

                            {{-- Faculty Contact Person --}}
                            <td style="color:#64748b; font-size:.75rem; max-width:125px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                title="{{ $row['data']['faculty_contact_person'] ?? '' }}">
                                {{ $row['data']['faculty_contact_person'] ?: '–' }}
                            </td>

                            {{-- Errors + warnings --}}
                            <td>
                                @foreach ($row['errors'] as $err)
                                    <div class="err-item">
                                        <span class="err-bullet">✗</span>
                                        <span>{{ $err }}</span>
                                    </div>
                                @endforeach
                                @foreach ($row['warnings'] as $warn)
                                    <div class="warn-item">
                                        <span class="warn-bullet">⚠</span>
                                        <span>{{ $warn }}</span>
                                    </div>
                                @endforeach
                                @if (empty($row['errors']) && empty($row['warnings']))
                                    <span
                                        style="color:#16a34a; font-size:.73rem; font-weight:600;">{{ __('peer.preview_ready') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        (function() {
            var form = document.getElementById('peer-import-form-{{ $batch->id }}');
            var table = document.querySelector('.js-data-table');
            if (!form || !table) return;

            var selectedInputs = Array.from(form.querySelectorAll('[data-selected-import-row]'));
            var selectedRows = new Set(selectedInputs.map(function(input) { return String(input.value); }));
            var validCount = Number(document.querySelector('.js-import-selection-count')?.dataset.validCount || 0);
            var selectAll = document.querySelector('.js-import-select-all');
            var countLabel = document.querySelector('.js-import-selection-count');
            var importButton = form.querySelector('.js-preview-import');
            var buttonLabel = form.querySelector('.js-import-button-label');
            var confirmTemplate = importButton ? importButton.dataset.confirmText : '';

            function syncSelection() {
                var selectedCount = selectedRows.size;
                selectedInputs.forEach(function(input) {
                    input.disabled = !selectedRows.has(String(input.value));
                });
                table.querySelectorAll('.js-import-row-checkbox').forEach(function(checkbox) {
                    checkbox.checked = selectedRows.has(String(checkbox.value));
                });
                if (selectAll) {
                    selectAll.checked = validCount > 0 && selectedCount === validCount;
                    selectAll.indeterminate = selectedCount > 0 && selectedCount < validCount;
                }
                if (countLabel) {
                    countLabel.textContent = countLabel.dataset.selectedTemplate
                        .replace('__SELECTED__', selectedCount)
                        .replace('__TOTAL__', validCount);
                }
                if (buttonLabel) {
                    buttonLabel.textContent = @json(__('peer.preview_import_selected_btn', ['count' => '__COUNT__']))
                        .replace('__COUNT__', selectedCount);
                }
                if (importButton) {
                    importButton.disabled = selectedCount === 0;
                    importButton.dataset.confirmText = confirmTemplate.replace('__COUNT__', selectedCount);
                }
            }

            table.addEventListener('change', function(event) {
                var checkbox = event.target.closest('.js-import-row-checkbox');
                if (!checkbox) return;

                if (checkbox.checked) selectedRows.add(String(checkbox.value));
                else selectedRows.delete(String(checkbox.value));
                syncSelection();
            });

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    if (selectAll.checked) selectedInputs.forEach(function(input) { selectedRows.add(String(input.value)); });
                    else selectedRows.clear();
                    syncSelection();
                });
            }

            if (window.MutationObserver) {
                new MutationObserver(syncSelection).observe(table.querySelector('tbody'), { childList: true, subtree: true });
            }

            syncSelection();
        })();

        document.addEventListener('click', function(event) {
            var button = event.target.closest('.js-preview-import');

            if (!button) {
                return;
            }

            swalConfirm(
                button.closest('form'),
                button.dataset.confirmTitle,
                button.dataset.confirmText,
                button.dataset.confirmButton,
                button.dataset.confirmColor
            );
        });
    </script>
</x-app-layout>
