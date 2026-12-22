<x-app-layout :title="__('peer.peer_list', ['type' => __('peer.' . $peerType . '_peer')])">
    @php
        // Both peer types share these column positions; long descriptions get more room.
        $peerColumnWidths = [44, 112, 108, 104, 144, 144, 208, 192, 224, 120, 248, 208, 280, 152, 208, 120, 128, 216, 216, 224];
        $peerColumnWidthTotal = array_sum($peerColumnWidths);
    @endphp
    <style>
        #peer-records-table {
            table-layout: fixed;
            width: 100% !important;
            min-width: 170rem;
        }
        @foreach ($peerColumnWidths as $columnIndex => $columnWidth)
        #peer-records-table colgroup > col:nth-child({{ $columnIndex + 1 }}),
        #peer-records-table thead > tr:first-child > th:nth-child({{ $columnIndex + 1 }}) {
            width: {{ round($columnWidth / $peerColumnWidthTotal * 100, 4) }}% !important;
        }
        @endforeach
        #peer-records-table > thead > tr > th,
        #peer-records-table > tbody > tr > td {
            white-space: normal !important;
            overflow-wrap: anywhere;
            word-break: normal;
            vertical-align: top;
        }
        #peer-records-table > tbody > tr > td {
            line-height: 1.55;
        }
        #peer-records-table > thead > tr > th {
            overflow-wrap: normal;
        }
        #peer-records-table > tbody > tr > td .whitespace-nowrap,
        #peer-records-table > tbody > tr > td.truncate,
        #peer-records-table > tbody > tr > td .truncate {
            white-space: normal !important;
            max-width: none;
            overflow: visible;
            text-overflow: clip;
        }
        #peer-records-table > thead > tr:first-child > th:first-child,
        #peer-records-table > tbody > tr > td:first-child {
            padding-left: 0.4rem !important;
            padding-right: 0.4rem !important;
            text-align: center;
        }
        #peer-records-table > thead > tr:first-child > th:nth-child(2),
        #peer-records-table > tbody > tr > td:nth-child(2) {
            white-space: nowrap !important;
        }
        #peer-records-table > tbody > tr > td:last-child > div {
            flex-wrap: wrap;
            row-gap: 0.4rem;
        }
        #peer-records-table > tbody > tr > td:last-child select {
            max-width: 100%;
        }
        #peer-records-table .dt-column-filter {
            min-width: 0;
            box-sizing: border-box;
        }
    </style>
    <div class="space-y-4">
        <!-- Header Actions -->
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex gap-2">
                <a href="{{ route('peer-records.index', 'academic') }}"
                    class="px-4 py-2 rounded-lg text-sm font-semibold {{ $peerType === 'academic' ? 'bg-sipeer text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}"
                    style="{{ $peerType === 'academic' ? 'background-color: #F37021;' : '' }}">{{ __('peer.academic_peer') }}</a>
                <a href="{{ route('peer-records.index', 'employer') }}"
                    class="px-4 py-2 rounded-lg text-sm font-semibold {{ $peerType === 'employer' ? 'bg-sipeer text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}"
                    style="{{ $peerType === 'employer' ? 'background-color: #F37021;' : '' }}">{{ __('peer.employer_peer') }}</a>
            </div>
            <div class="flex gap-2 flex-wrap">
                @if (\App\Services\ImportSettingService::isEnabled("internal_{$peerType}_excel"))
                    <a href="{{ route('peer-records.upload', $peerType) }}"
                        class="inline-flex items-center gap-1.5 bg-gray-700 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-gray-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        {{ __('peer.upload_excel') }}
                    </a>
                @endif
                @if (\App\Services\ImportSettingService::isEnabled("internal_{$peerType}_multiple"))
                    <a href="{{ route('peer-records.create-multiple', $peerType) }}" class="btn-sipeer text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        {{ __('app.btn_add_data') }}
                    </a>
                @endif
                <a href="{{ route('reports.export', array_merge(request()->query(), ['peer_type' => $peerType])) }}"
                    data-export-table="#peer-records-table"
                    class="js-export-current inline-flex items-center gap-1.5 bg-green-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-green-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    {{ __('app.btn_export_excel') }}
                </a>
                <a href="{{ route('reports.export-pdf', array_merge(request()->query(), ['peer_type' => $peerType])) }}"
                    class="inline-flex items-center gap-1.5 bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    {{ __('app.btn_export_pdf') }}
                </a>
            </div>
        </div>

        <!-- Filters -->
        <form method="GET" action="{{ route('peer-records.index', $peerType) }}"
            class="bg-white rounded-xl border border-gray-200 p-4 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="{{ __('app.search_name_inst') }}"
                class="col-span-2 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
            <select name="year"
                class="border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:border-orange-400">
                <option value="">{{ __('admin.all_years') }}</option>
                @for ($y = date('Y'); $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                        {{ $y }}</option>
                @endfor
            </select>
            <select name="data_source"
                class="border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:border-orange-400">
                <option value="">{{ __('peer.all_data_sources') }}</option>
                @foreach (\App\Models\PeerRecord::DATA_SOURCES as $dataSource)
                    <option value="{{ $dataSource }}" {{ $selectedDataSource === $dataSource ? 'selected' : '' }}>
                        {{ __('peer.data_sources.' . $dataSource) }}</option>
                @endforeach
            </select>
            @if (Auth::user()->isAdmin())
                <select name="faculty_ids[]" multiple data-filter-multiple
                    data-placeholder="{{ __('admin.all_faculties') }}"
                    class="border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @foreach ($faculties as $f)
                        <option value="{{ $f->id }}"
                            {{ in_array((string) $f->id, array_map('strval', $selectedFacultyIds), true) ? 'selected' : '' }}>
                            {{ $f->code }}</option>
                    @endforeach
                </select>
            @endif
            <select name="broad_subject_ids[]" id="filter-broad-subjects" multiple data-filter-multiple
                data-placeholder="{{ __('peer.broad_subject') }}"
                class="border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:border-orange-400">
                @foreach ($broadSubjects as $bs)
                    <option value="{{ $bs->id }}"
                        {{ in_array((string) $bs->id, array_map('strval', $selectedBroadSubjectIds), true) ? 'selected' : '' }}>
                        {{ $bs->name }}</option>
                @endforeach
            </select>
            <select name="specific_subject_ids[]" id="filter-specific-subjects" multiple data-filter-multiple
                data-placeholder="{{ __('peer.specific_subject') }}"
                class="border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:border-orange-400">
                @foreach ($specificSubjects as $ss)
                    <option value="{{ $ss->id }}"
                        {{ in_array((string) $ss->id, array_map('strval', $selectedSpecificSubjectIds), true) ? 'selected' : '' }}>
                        {{ $ss->name }}</option>
                @endforeach
            </select>
            <select name="statuses[]" multiple data-filter-multiple data-placeholder="{{ __('admin.all_statuses') }}"
                class="border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:border-orange-400">
                @foreach (['draft', 'submitted', 'need_revision', 'validated', 'locked'] as $s)
                    <option value="{{ $s }}" {{ in_array($s, $selectedStatuses, true) ? 'selected' : '' }}>
                        {{ __('app.status_' . $s) }}</option>
                @endforeach
            </select>
            <select name="countries[]" id="filter-countries" multiple data-filter-multiple
                data-placeholder="{{ __('app.all_countries') }}"
                class="border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:border-orange-400">
                @foreach ($countries as $country)
                    <option value="{{ $country->name }}" data-country-id="{{ $country->id }}"
                        {{ in_array($country->name, $selectedCountries, true) ? 'selected' : '' }}>
                        {{ $country->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-sipeer text-sm justify-center">{{ __('app.btn_filter') }}</button>
            <a href="{{ route('peer-records.index', $peerType) }}"
                class="inline-flex items-center justify-center text-sm text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg px-3 py-2">{{ __('app.btn_reset') }}</a>
        </form>

        <!-- Bulk Action Bar -->
        <div id="bulk-action-bar"
            class="hidden bg-orange-50 border border-orange-200 rounded-xl px-5 py-3 flex items-center justify-between flex-wrap gap-3">
            <span class="text-sm font-medium text-orange-700"><span id="selected-count">0</span>
                {{ __('app.items_selected_suffix') }}</span>
            <div class="flex items-center gap-2 flex-wrap">
                <form id="bulk-status-form" method="POST" action="{{ route('peer-records.bulk-status', $peerType) }}"
                    class="flex items-center gap-2">
                    @csrf
                    <div id="bulk-ids-status"></div>
                    <select name="status"
                        class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:border-orange-400">
                        @if (Auth::user()->isFaculty())
                            <option value="submitted">{{ __('app.btn_submit') }}</option>
                        @else
                            @foreach (['validated', 'need_revision', 'locked', 'draft', 'submitted'] as $s)
                                <option value="{{ $s }}">{{ __('app.status_' . $s) }}</option>
                            @endforeach
                        @endif
                    </select>
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:bg-blue-700">
                        {{ __('app.btn_change_status') }}
                    </button>
                </form>
                @if (\App\Services\ImportSettingService::isEnabled("internal_{$peerType}_multiple"))
                    <form id="bulk-edit-form" method="GET"
                        action="{{ route('peer-records.edit-multiple', $peerType) }}">
                        <div id="bulk-ids-edit"></div>
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:bg-indigo-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            {{ __('peer.edit_multiple') }}
                        </button>
                    </form>
                @endif
                <form id="bulk-delete-form" method="POST"
                    action="{{ route('peer-records.bulk-delete', $peerType) }}">
                    @csrf
                    <div id="bulk-ids-delete"></div>
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:bg-red-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        {{ __('peer.bulk_delete') }}
                    </button>
                </form>
                @if (Auth::user()->isAdmin())
                    <form id="bulk-email-form" method="GET" action="{{ route('emails.compose') }}">
                        <div id="bulk-ids-email"></div>
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 bg-sipeer text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:bg-sipeer-dark">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Newsletter
                        </button>
                    </form>
                @endif
                <button type="button" id="clear-selection"
                    class="text-sm text-gray-500 hover:text-gray-700 px-2 py-1.5 border border-gray-300 rounded-lg">{{ __('app.btn_cancel_selection') }}</button>
            </div>
        </div>

        <!-- Table -->
        @php
            $dataTableQuery = request()->query();
            if (array_key_exists('search', $dataTableQuery)) {
                $dataTableQuery['filter_search'] = $dataTableQuery['search'];
                unset($dataTableQuery['search']);
            }
        @endphp
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between">
                <span class="text-sm text-gray-500">{{ $recordsCount }} {{ __('app.records_found') }}</span>
            </div>
            <div class="overflow-x-auto">
                <table id="peer-records-table" class="w-full text-sm js-data-table" data-dt-page-length="25" data-dt-length-menu="10,25,50,100,500,1000,5000"
                    data-dt-server-side="true"
                    data-dt-ajax="{{ route('peer-records.datatable', array_merge([$peerType], $dataTableQuery)) }}">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-3 w-8" data-dt-orderable="false" data-dt-searchable="false">
                                <input type="checkbox" id="select-all"
                                    class="rounded border-gray-300 cursor-pointer">
                            </th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                {{ __('peer.year') }}</th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                {{ __('app.lbl_faculty') }}</th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.title') }}</th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                {{ __('peer.first_name') }}</th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                {{ __('peer.last_name') }}</th>
                            @if ($peerType === 'employer')
                                <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                    {{ __('peer.position') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.industry') }}
                                </th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.company') }}
                                </th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.country') }}
                                </th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.email') }}
                                </th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                    {{ __('peer.broad_subject') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                    {{ __('peer.specific_subject') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.phone') }}
                                </th>
                            @else
                                <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                    {{ __('peer.job_title') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">
                                    {{ __('peer.department') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">
                                    {{ __('peer.institution') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                    {{ __('peer.country') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.email') }}
                                </th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                    {{ __('peer.broad_subject') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                    {{ __('peer.specific_subject') }}</th>
                                <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.phone') }}
                                </th>
                            @endif
                            <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                {{ __('peer.faculty_contact_person') }}</th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600">{{ __('peer.status') }}</th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap">
                                {{ __('peer.data_source') }}</th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap" data-dt-searchable="false">
                                {{ __('peer.created_by') }}</th>
                            <th class="text-left px-3 py-3 font-semibold text-gray-600 whitespace-nowrap" data-dt-searchable="false">
                                {{ __('peer.updated_by') }}</th>
                            <th class="text-center px-3 py-3 font-semibold text-gray-600" data-dt-orderable="false"
                                data-dt-searchable="false">{{ __('app.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($records as $record)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">
                                    <input type="checkbox" class="row-checkbox rounded border-gray-300 cursor-pointer"
                                        data-id="{{ $record->id }}">
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $record->year }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <span
                                        class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $record->faculty?->code }}</span>
                                </td>
                                <td class="px-3 py-2">{{ $record->title }}</td>
                                <td class="px-3 py-2 font-medium whitespace-nowrap">{{ $record->first_name }}</td>
                                <td class="px-3 py-2">{{ $record->last_name }}</td>
                                @if ($peerType === 'employer')
                                    <td class="px-3 py-2 whitespace-nowrap max-w-xs truncate">{{ $record->position }}
                                    </td>
                                    <td class="px-3 py-2 max-w-xs truncate">{{ $record->industry }}</td>
                                    <td class="px-3 py-2 max-w-xs truncate">{{ $record->company }}</td>
                                    <td class="px-3 py-2">{{ $record->country }}</td>
                                    <td class="px-3 py-2 max-w-xs truncate">{{ $record->email }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap text-xs">
                                        @if ($record->broadSubject)
                                            {{ $record->broadSubject->name }}
                                        @elseif($record->broad_subject_other)
                                            <span
                                                class="italic text-gray-500">{{ $record->broad_subject_other }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-xs">
                                        @if ($record->specificSubject)
                                            {{ $record->specificSubject->name }}
                                        @elseif($record->specific_subject_other)
                                            <span
                                                class="italic text-gray-500">{{ $record->specific_subject_other }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $record->phone }}</td>
                                @else
                                    <td class="px-3 py-2 whitespace-nowrap max-w-xs truncate">
                                        {{ $record->job_title }}</td>
                                    <td class="px-3 py-2 max-w-xs truncate">{{ $record->department }}</td>
                                    <td class="px-3 py-2 max-w-xs truncate">{{ $record->institution }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap">{{ $record->country }}</td>
                                    <td class="px-3 py-2 max-w-xs truncate">{{ $record->email }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap text-xs">
                                        @if ($record->broadSubject)
                                            {{ $record->broadSubject->name }}
                                        @elseif($record->broad_subject_other)
                                            <span
                                                class="italic text-gray-500">{{ $record->broad_subject_other }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-xs">
                                        @if ($record->specificSubject)
                                            {{ $record->specificSubject->name }}
                                        @elseif($record->specific_subject_other)
                                            <span
                                                class="italic text-gray-500">{{ $record->specific_subject_other }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $record->phone }}</td>
                                @endif
                                <td class="px-3 py-2 max-w-xs truncate text-xs text-gray-500"
                                    title="{{ $record->faculty_contact_person }}">
                                    {{ $record->faculty_contact_person ?: '–' }}</td>
                                <td class="px-3 py-2">
                                    <span
                                        class="badge-{{ $record->status }}">{{ __('app.status_' . $record->status) }}</span>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700">
                                        {{ $record->dataSourceLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="block whitespace-nowrap text-xs font-medium text-gray-700">{{ $record->createdByDisplayName() }}</span>
                                    <span class="block whitespace-nowrap text-[11px] text-gray-400">{{ $record->created_at?->format('d M Y H:i') ?: '–' }}</span>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="block whitespace-nowrap text-xs font-medium text-gray-700">{{ $record->hasBeenUpdated() ? $record->updatedByDisplayName() : '–' }}</span>
                                    <span class="block whitespace-nowrap text-[11px] text-gray-400">{{ $record->hasBeenUpdated() ? $record->updated_at?->format('d M Y H:i') : '–' }}</span>
                                </td>
                                <td class="px-3 py-2">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('peer-records.show', [$peerType, $record]) }}"
                                            class="text-gray-500 hover:text-gray-700 p-1"
                                            title="{{ __('peer.detail_record') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        @if (!Auth::user()->isFaculty() || $record->isEditableByFaculty())
                                            <a href="{{ route('peer-records.edit', [$peerType, $record]) }}"
                                                class="text-blue-500 hover:text-blue-700 p-1"
                                                title="{{ __('app.btn_edit') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        @endif
                                        @if (Auth::user()->isFaculty() && $record->status === 'draft')
                                            <form method="POST"
                                                action="{{ route('peer-records.status', [$peerType, $record]) }}"
                                                class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="submitted">
                                                <button type="submit" class="text-green-500 hover:text-green-700 p-1"
                                                    title="{{ __('app.btn_submit') }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                        @if (Auth::user()->isAdmin())
                                            <form method="POST"
                                                action="{{ route('peer-records.status', [$peerType, $record]) }}"
                                                class="inline">
                                                @csrf
                                                <select name="status" onchange="this.form.submit()"
                                                    class="text-xs border border-gray-300 rounded px-1 py-0.5 focus:outline-none">
                                                    <option value="">{{ __('peer.bulk_change_status') }}
                                                    </option>
                                                    @foreach (['validated', 'need_revision', 'locked', 'draft', 'submitted'] as $s)
                                                        <option value="{{ $s }}">
                                                            {{ __('app.status_' . $s) }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        @endif
                                        @if (!Auth::user()->isFaculty() || $record->isEditableByFaculty())
                                            <form method="POST"
                                                action="{{ route('peer-records.destroy', [$peerType, $record]) }}"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button type="button"
                                                    onclick="swalDelete(this.closest('form'), 'Data peer ini akan dihapus permanen.')"
                                                    class="text-red-500 hover:text-red-700 p-1"
                                                    title="{{ __('app.btn_delete') }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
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

    @php
        $filterSpecificSubjects = $allSpecificSubjects
            ->map(fn($s) => ['id' => $s->id, 'broad_subject_id' => $s->broad_subject_id, 'name' => $s->name])
            ->values();
    @endphp
    <script>
        (() => {
            const allSpecificSubjects = @json($filterSpecificSubjects);
            const selectedSpecificSubjects = @json(array_map('strval', $selectedSpecificSubjectIds));

            const broadSelect = document.getElementById('filter-broad-subjects');
            const specificSelect = document.getElementById('filter-specific-subjects');
            const countrySelect = document.getElementById('filter-countries');

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[char]);

            const selectedValues = (select) => Array.from(select?.selectedOptions ?? []).map((option) => String(
                option.value));

            const refreshSelect2 = (select) => {
                if (!select || !window.jQuery?.fn?.select2) return;
                const $select = window.jQuery(select);
                if ($select.hasClass('select2-hidden-accessible')) $select.select2('destroy');
                $select.select2({
                    allowClear: true,
                    closeOnSelect: false,
                    placeholder: select.dataset.placeholder || (window.SIPEER_I18N?.selectPlaceholder) ||
                        @json(__('app.select')),
                    width: '100%',
                });
            };

            const setOptions = (select, items, activeValues) => {
                const active = new Set(activeValues.map(String));
                select.innerHTML = items.map((item) => {
                    const value = String(item.value);
                    const selected = active.has(value) ? ' selected' : '';
                    return `<option value="${escapeHtml(value)}"${selected}>${escapeHtml(item.text)}</option>`;
                }).join('');
                refreshSelect2(select);
            };

            const syncSpecificSubjects = (initialValues = null) => {
                if (!broadSelect || !specificSelect) return;
                const broadIds = selectedValues(broadSelect);
                const currentValues = initialValues ?? selectedValues(specificSelect);
                const subjects = broadIds.length ?
                    allSpecificSubjects.filter((subject) => broadIds.includes(String(subject.broad_subject_id))) :
                    allSpecificSubjects;

                setOptions(
                    specificSelect, subjects.map((subject) => ({
                        value: subject.id,
                        text: subject.name
                    })), currentValues
                );
            };

            let filtersInitialized = false;
            const initFilters = () => {
                if (filtersInitialized) return;
                filtersInitialized = true;

                document.querySelectorAll('[data-filter-multiple]').forEach(refreshSelect2);
                syncSpecificSubjects(selectedSpecificSubjects);

                if (window.jQuery) {
                    window.jQuery(broadSelect).off('change.peerFilter').on('change.peerFilter', () =>
                        syncSpecificSubjects());
                } else {
                    broadSelect?.addEventListener('change', () => syncSpecificSubjects());
                }
            };

            if (window.jQuery?.fn?.select2) {
                initFilters();
            } else {
                window.addEventListener('sipeer:ready', initFilters, {
                    once: true
                });
                document.addEventListener('DOMContentLoaded', () => {
                    if (window.jQuery?.fn?.select2) initFilters();
                }, {
                    once: true
                });
            }
        })();

        (() => {
            const selectedIds = new Set();
            const bar = document.getElementById('bulk-action-bar');
            const countEl = document.getElementById('selected-count');
            const selectAllCb = document.getElementById('select-all');
            const table = document.querySelector('table.js-data-table');

            function updateBar() {
                countEl.textContent = selectedIds.size;
                bar.classList.toggle('hidden', selectedIds.size === 0);
            }

            function syncVisibleCheckboxes() {
                const checkboxes = document.querySelectorAll('.row-checkbox');
                checkboxes.forEach(cb => cb.checked = selectedIds.has(cb.dataset.id));
                selectAllCb.checked = checkboxes.length > 0 && Array.from(checkboxes).every(cb => cb.checked);
            }

            // One CSV field instead of one ids[] input per row: thousands of inputs
            // exceed PHP max_input_vars and are silently dropped.
            const MAX_GET_IDS = 1000;

            function populateIds(containerId, name = 'ids_csv', ids = Array.from(selectedIds)) {
                const container = document.getElementById(containerId);
                container.innerHTML = '';
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = ids.join(',');
                container.appendChild(input);
            }

            // GET hand-offs carry the ids in the URL: cap them, and ask before dropping any.
            function submitGetHandoff(form, containerId) {
                const ids = Array.from(selectedIds);
                const submit = () => {
                    populateIds(containerId, 'ids', ids.slice(0, MAX_GET_IDS));
                    form.submit();
                };
                if (ids.length <= MAX_GET_IDS) {
                    submit();
                    return;
                }
                const capText = @json(__('peer.bulk_selection_capped_text'));
                const capConfirm = @json(__('peer.bulk_selection_capped_confirm'));
                Swal.fire({
                    title: @json(__('peer.bulk_selection_capped_title')),
                    text: capText.replace(':count', ids.length).replace(':max', MAX_GET_IDS),
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#F37021',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: capConfirm.replace(':max', MAX_GET_IDS),
                    cancelButtonText: (window.SIPEER_I18N || {}).btnCancel || @json(__('app.btn_cancel')),
                    reverseButtons: true
                }).then(r => {
                    if (r.isConfirmed) submit();
                });
            }

            document.getElementById('clear-selection').addEventListener('click', () => {
                selectedIds.clear();
                syncVisibleCheckboxes();
                updateBar();
            });

            selectAllCb.addEventListener('change', function() {
                document.querySelectorAll('.row-checkbox').forEach(cb => {
                    cb.checked = this.checked;
                    this.checked ? selectedIds.add(cb.dataset.id) : selectedIds.delete(cb.dataset.id);
                });
                updateBar();
            });

            // Event delegation — works with DataTables pagination
            table.addEventListener('change', function(e) {
                if (!e.target.classList.contains('row-checkbox')) return;
                e.target.checked ? selectedIds.add(e.target.dataset.id) : selectedIds.delete(e.target.dataset
                    .id);
                syncVisibleCheckboxes();
                updateBar();
            });

            table.addEventListener('sipeer:datatable-draw', syncVisibleCheckboxes);

            document.getElementById('bulk-delete-form').addEventListener('submit', function(e) {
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

            document.getElementById('bulk-status-form').addEventListener('submit', function() {
                populateIds('bulk-ids-status');
            });

            document.getElementById('bulk-email-form')?.addEventListener('submit', function(e) {
                e.preventDefault();
                submitGetHandoff(this, 'bulk-ids-email');
            });

            document.getElementById('bulk-edit-form')?.addEventListener('submit', function(e) {
                e.preventDefault();
                submitGetHandoff(this, 'bulk-ids-edit');
            });
        })();
    </script>
</x-app-layout>
