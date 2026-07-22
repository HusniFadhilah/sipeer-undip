<x-app-layout title="Dashboard">
    <style>
        .adb-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .adb-title h2 {
            font-size: 1.35rem;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 5px;
        }

        .adb-title p {
            font-size: .86rem;
            color: #64748b;
            margin: 0;
        }

        .adb-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .adb-year-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .adb-year-label {
            font-size: .8rem;
            font-weight: 700;
            color: #475569;
        }

        .adb-year-select {
            min-width: 96px;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: .82rem;
            color: #1e293b;
            background: #fff;
            outline: none;
            cursor: pointer;
        }

        .adb-year-select:focus {
            border-color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .12);
        }

        .adb-export {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 38px;
            padding: 8px 14px;
            border-radius: 8px;
            background: #F37021;
            color: #fff;
            font-size: .82rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(243, 112, 33, .25);
            transition: background .15s, transform .15s;
        }

        .adb-export:hover {
            background: #d45f10;
            transform: translateY(-1px);
        }

        .adb-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 38px;
            padding: 8px 14px;
            border-radius: 8px;
            background: #1e293b;
            color: #fff;
            font-size: .82rem;
            font-weight: 700;
            text-decoration: none;
            transition: background .15s;
        }

        .adb-btn:hover {
            background: #334155;
        }

        .adb-btn-sec {
            background: #fff;
            color: #374151;
            border: 1px solid #dbe3ef;
        }

        .adb-btn-sec:hover {
            background: #f8fafc;
        }

        .adb-kpi-main {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .adb-kpi-mini {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .adb-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            padding: 22px;
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 8px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .08);
        }

        .adb-kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .18);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: auto;
        }

        .adb-kpi-icon svg {
            width: 24px;
            height: 24px;
        }

        .adb-kpi-bg-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 104px;
            height: 104px;
            color: rgba(255, 255, 255, .18);
            pointer-events: none;
        }

        .adb-kpi-value {
            position: relative;
            z-index: 1;
            font-size: 2.25rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }

        .adb-kpi-label {
            position: relative;
            z-index: 1;
            font-size: .78rem;
            color: rgba(255, 255, 255, .82);
            font-weight: 700;
            line-height: 1.35;
        }

        .adb-mini-card {
            position: relative;
            overflow: hidden;
            background: #fff;
            border-radius: 8px;
            padding: 18px 20px;
            min-height: 96px;
            border: 1px solid #e5e9f0;
            border-top: 3px solid transparent;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .07);
        }

        .adb-mini-value {
            position: relative;
            z-index: 1;
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1;
        }

        .adb-mini-label {
            position: relative;
            z-index: 1;
            font-size: .74rem;
            color: #64748b;
            font-weight: 700;
            margin-top: 7px;
        }

        .adb-mini-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 54px;
            height: 54px;
            opacity: .09;
        }

        .adb-chart-row {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(300px, .9fr);
            gap: 16px;
            margin-bottom: 18px;
        }

        .adb-panel {
            background: #fff;
            border: 1px solid #e5e9f0;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .06);
            overflow: hidden;
        }

        .adb-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 18px;
            border-bottom: 1px solid #eef2f7;
        }

        .adb-panel-title {
            font-size: .95rem;
            font-weight: 800;
            color: #1e293b;
        }

        .adb-panel-body {
            padding: 18px;
        }

        .adb-legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            font-size: .78rem;
            font-weight: 700;
            color: #475569;
        }

        .adb-legend span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .adb-swatch {
            width: 11px;
            height: 11px;
            border-radius: 3px;
            display: inline-block;
        }

        .adb-table-wrap {
            padding: 0 18px 18px;
            overflow-x: auto;
        }

        .dt-container {
            color: #334155;
            font-size: .8rem;
        }

        .dt-container .dt-layout-row {
            margin: 12px 0;
        }

        .dt-container .dt-search input,
        .dt-container .dt-length select {
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            padding: 7px 10px;
            font-size: .78rem;
            color: #1e293b;
            background: #fff;
            outline: none;
        }

        .dt-container .dt-search input:focus,
        .dt-container .dt-length select:focus {
            border-color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .1);
        }

        table.dataTable.adb-table>thead>tr>th {
            background: #f8fafc;
            color: #64748b;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            border-bottom: 1px solid #e5e9f0;
        }

        table.dataTable.adb-table>tbody>tr:hover>* {
            background: #fff9f5;
        }

        @media (max-width:1100px) {

            .adb-kpi-main,
            .adb-kpi-mini {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .adb-chart-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width:640px) {

            .adb-kpi-main,
            .adb-kpi-mini {
                grid-template-columns: 1fr;
            }

            .adb-actions {
                width: 100%;
            }
        }

    </style>

    {{-- ── Header ── --}}
    <div class="adb-header">
        <div class="adb-title">
            <h2>{{ __('app.hello') }} {{ Str::words(Auth::user()->name, 2, '') }}</h2>
            <p>{{ Auth::user()->faculty?->name ?? 'SIPEER' }} — {{ __('app.data_for_year') }} <strong>{{ $year }}</strong></p>
        </div>
        <div class="adb-actions">
            <form method="GET" action="{{ route('dashboard') }}" class="adb-year-form">
                <label for="db-year" class="adb-year-label">{{ __('app.year') }}</label>
                <select id="db-year" name="year" class="adb-year-select" onchange="this.form.submit()" data-select2="false">
                    @foreach($years as $y)
                    <option value="{{ $y }}" @selected((int)$y===$year)>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
            @if(\App\Services\ImportSettingService::isEnabled('internal_academic_manual'))
            <a href="{{ route('peer-records.create', 'academic') }}" class="adb-btn">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14" /></svg>
                {{ __('app.add_peer') }}
            </a>
            @endif
            @if(\App\Services\ImportSettingService::isEnabled('internal_academic_excel'))
            <a href="{{ route('peer-records.upload', 'academic') }}" class="adb-btn adb-btn-sec">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.9A5 5 0 0115.9 6M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                {{ __('peer.upload_excel') }}
            </a>
            @endif
            <a href="{{ route('reports.export', request()->query() + ['year' => $year]) }}" class="adb-export">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" /></svg>
                {{ __('app.btn_export_excel') }}
            </a>
        </div>
    </div>

    {{-- ── 4 Gradient KPI Cards ── --}}
    <div class="adb-kpi-main">
        <div class="adb-kpi-card" style="background:linear-gradient(135deg,#1e3a8a,#3b82f6);">
            <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg></div>
            <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            <div class="adb-kpi-value">{{ $stats['academic_total'] }}</div>
            <div class="adb-kpi-label">Academic Peer</div>
        </div>
        <div class="adb-kpi-card" style="background:linear-gradient(135deg,#7c2d12,#F37021);">
            <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg></div>
            <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            <div class="adb-kpi-value">{{ $stats['employer_total'] }}</div>
            <div class="adb-kpi-label">Employer Peer</div>
        </div>
        <div class="adb-kpi-card" style="background:linear-gradient(135deg,#14532d,#16a34a);">
            <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
            <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <div class="adb-kpi-value">{{ $stats['validated'] + $stats['locked'] }}</div>
            <div class="adb-kpi-label">Validated / Locked</div>
        </div>
        <div class="adb-kpi-card" style="background:linear-gradient(135deg,#92400e,#f59e0b);">
            <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" /></svg></div>
            <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" /></svg>
            <div class="adb-kpi-value">{{ $stats['draft'] + $stats['need_revision'] }}</div>
            <div class="adb-kpi-label">Draft / Need Revision</div>
        </div>
    </div>

    {{-- ── 5 Mini KPI Cards ── --}}
    <div class="adb-kpi-mini">
        @php
        $miniCards = [
        ['value' => $stats['draft'], 'label' => __('app.status_draft'), 'color' => '#64748b', 'border' => '#94a3b8'],
        ['value' => $stats['submitted'], 'label' => __('app.status_submitted'), 'color' => '#1d4ed8', 'border' => '#3b82f6'],
        ['value' => $stats['need_revision'], 'label' => __('app.status_need_revision'), 'color' => '#92400e', 'border' => '#f59e0b'],
        ['value' => $stats['validated'], 'label' => __('app.status_validated'), 'color' => '#15803d', 'border' => '#16a34a'],
        ['value' => $stats['locked'], 'label' => __('app.status_locked'), 'color' => '#6d28d9', 'border' => '#7c3aed'],
        ];
        @endphp
        @foreach($miniCards as $card)
        <div class="adb-mini-card" style="border-top-color:{{ $card['border'] }};">
            <svg class="adb-mini-icon" style="color:{{ $card['border'] }};" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            <div class="adb-mini-value" style="color:{{ $card['color'] }};">{{ $card['value'] }}</div>
            <div class="adb-mini-label">{{ $card['label'] }}</div>
        </div>
        @endforeach
    </div>

    @if($stats['academic_target_total'] || $stats['employer_target_total'])
    {{-- ── Target Pengumpulan ── --}}
    <div class="adb-panel" style="margin-bottom:18px;">
        <div class="adb-panel-head">
            <span class="adb-panel-title">{{ __('admin.collection_target') }}{{ $year ? ' - '.$year : '' }}</span>
        </div>
        <div class="adb-panel-body" style="display:flex; flex-direction:column; gap:14px;">
            @if($stats['academic_target_total'])
            @php $academicPct = min(100, round($stats['academic_total'] / $stats['academic_target_total'] * 100)); @endphp
            <div>
                <div style="display:flex; justify-content:space-between; align-items:baseline; margin-bottom:4px;">
                    <span style="font-size:.82rem; font-weight:700; color:#1e3a8a;">{{ __('peer.academic_peer') }}</span>
                    <span style="font-size:.78rem; color:#64748b;">
                        {{ $stats['academic_total'] }} / {{ number_format($stats['academic_target_total']) }}{{ $stats['academic_target_is_specific'] ? '' : ' ('.__('admin.target_global_fallback').')' }}
                        <strong style="color:{{ $academicPct >= 100 ? '#16a34a' : '#3b82f6' }};">{{ $academicPct }}%</strong>
                    </span>
                </div>
                <div style="background:#f1f5f9; height:8px; border-radius:99px; overflow:hidden;">
                    <div style="height:100%; border-radius:99px; width:{{ $academicPct }}%; background:{{ $academicPct >= 100 ? '#16a34a' : '#3b82f6' }};"></div>
                </div>
            </div>
            @endif
            @if($stats['employer_target_total'])
            @php $employerPct = min(100, round($stats['employer_total'] / $stats['employer_target_total'] * 100)); @endphp
            <div>
                <div style="display:flex; justify-content:space-between; align-items:baseline; margin-bottom:4px;">
                    <span style="font-size:.82rem; font-weight:700; color:#7c2d12;">{{ __('peer.employer_peer') }}</span>
                    <span style="font-size:.78rem; color:#64748b;">
                        {{ $stats['employer_total'] }} / {{ number_format($stats['employer_target_total']) }}{{ $stats['employer_target_is_specific'] ? '' : ' ('.__('admin.target_global_fallback').')' }}
                        <strong style="color:{{ $employerPct >= 100 ? '#16a34a' : '#F37021' }};">{{ $employerPct }}%</strong>
                    </span>
                </div>
                <div style="background:#f1f5f9; height:8px; border-radius:99px; overflow:hidden;">
                    <div style="height:100%; border-radius:99px; width:{{ $employerPct }}%; background:{{ $employerPct >= 100 ? '#16a34a' : '#F37021' }};"></div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- ── Charts Row ── --}}
    <div class="adb-chart-row">
        <div class="adb-panel">
            <div class="adb-panel-head">
                <span class="adb-panel-title">{{ __('app.status_by_type') }} — {{ $year }}</span>
            </div>
            <div class="adb-panel-body">
                <canvas id="statusChart" height="90"></canvas>
            </div>
        </div>
        <div class="adb-panel">
            <div class="adb-panel-head">
                <span class="adb-panel-title">{{ __('app.peer_composition') }}</span>
            </div>
            <div class="adb-panel-body" style="display:flex; flex-direction:column; align-items:center; gap:16px;">
                <canvas id="typeChart" width="170" height="170"></canvas>
                <div class="adb-legend">
                    <span><i class="adb-swatch" style="background:#3b82f6;"></i>Academic</span>
                    <span><i class="adb-swatch" style="background:#F37021;"></i>Employer</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent Records Table ── --}}
    <div class="adb-panel">
        <div class="adb-panel-head">
            <span class="adb-panel-title">{{ __('admin.recent_records') }} — {{ $year }}</span>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('peer-records.index', 'academic') }}" class="adb-btn adb-btn-sec" style="font-size:.75rem; min-height:32px; padding:6px 12px;">Academic</a>
                <a href="{{ route('peer-records.index', 'employer') }}" class="adb-btn adb-btn-sec" style="font-size:.75rem; min-height:32px; padding:6px 12px;">Employer</a>
            </div>
        </div>
        <div class="adb-table-wrap">
            <table class="w-full text-sm adb-table">
                <thead>
                    <tr>
                        <th class="text-left px-3 py-3">{{ __('app.col_name') }}</th>
                        <th class="text-left px-3 py-3">{{ __('app.col_type') }}</th>
                        <th class="text-left px-3 py-3">{{ __('app.col_institution') }}</th>
                        <th class="text-left px-3 py-3">{{ __('app.nav_country') }}</th>
                        <th class="text-left px-3 py-3">{{ __('app.nav_broad_subject') }}</th>
                        <th class="text-center px-3 py-3">{{ __('app.col_status') }}</th>
                        <th class="text-center px-3 py-3" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentRecords as $rec)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2.5 font-medium text-gray-800">{{ $rec->full_name ?? ($rec->first_name.' '.($rec->last_name ?? '')) }}</td>
                        <td class="px-3 py-2.5">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $rec->peer_type === 'academic' ? 'bg-blue-50 text-blue-700' : 'bg-orange-50 text-orange-700' }}">
                                {{ ucfirst($rec->peer_type) }}
                            </span>
                        </td>
                        <td class="px-3 py-2.5 text-gray-600">{{ Str::limit($rec->institution, 32) }}</td>
                        <td class="px-3 py-2.5 text-gray-500">{{ $rec->country ?? '—' }}</td>
                        <td class="px-3 py-2.5 text-gray-500 text-xs">{{ Str::limit($rec->broadSubject?->name ?? $rec->broad_subject_other, 28) ?? '—' }}</td>
                        <td class="px-3 py-2.5 text-center"><span class="badge badge-{{ $rec->status }}">{{ __('app.status_' . $rec->status) }}</span></td>
                        <td class="px-3 py-2.5 text-center">
                            <a href="{{ route('peer-records.show', [$rec->peer_type, $rec]) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">{{ __('app.btn_view') }}</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 py-6 text-center text-gray-400 text-sm">{{ __('app.no_data_year', ['year' => $year]) }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @php
    $statLabels = [
    __('app.status_draft'),
    __('app.status_submitted'),
    __('app.status_need_revision'),
    __('app.status_validated'),
    __('app.status_locked'),
    ];
    $peerTypeTotals = [
        (int) $stats['academic_total'],
        (int) $stats['employer_total'],
    ];
    @endphp
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
    <script>
        const statusBreakdown = @json($statusBreakdown);
        const statLabels = @json($statLabels);
        const statKeys = ['draft', 'submitted', 'need_revision', 'validated', 'locked'];
        const statColors = ['#94a3b8', '#3b82f6', '#f59e0b', '#16a34a', '#7c3aed'];

        // Status per type chart
        new Chart(document.getElementById('statusChart'), {
            type: 'bar'
            , data: {
                labels: statLabels
                , datasets: [{
                        label: 'Academic'
                        , data: statKeys.map(k => statusBreakdown[k].academic)
                        , backgroundColor: '#3b82f6'
                        , borderRadius: 4
                        , borderSkipped: false
                    , }
                    , {
                        label: 'Employer'
                        , data: statKeys.map(k => statusBreakdown[k].employer)
                        , backgroundColor: '#F37021'
                        , borderRadius: 4
                        , borderSkipped: false
                    , }
                , ]
            , }
            , options: {
                responsive: true
                , maintainAspectRatio: true
                , layout: {
                    padding: {
                        top: 10
                    }
                }
                , plugins: {
                    legend: {
                        position: 'top'
                        , labels: {
                            font: {
                                family: 'Montserrat'
                                , size: 11
                                , weight: 600
                            }
                            , boxWidth: 10
                        }
                    }
                , }
                , scales: {
                    x: {
                        grid: {
                            display: false
                        }
                        , ticks: {
                            font: {
                                family: 'Montserrat'
                                , size: 10
                            }
                        }
                    }
                    , y: {
                        beginAtZero: true
                        , grid: {
                            color: '#eef2f7'
                        }
                        , ticks: {
                            font: {
                                family: 'Montserrat'
                                , size: 10
                            }
                            , precision: 0
                        }
                    }
                , }
            , }
        , });

        // Peer type composition
        new Chart(document.getElementById('typeChart'), {
            type: 'doughnut'
            , data: {
                labels: ['Academic', 'Employer']
                , datasets: [{
                    data: @json($peerTypeTotals)
                    , backgroundColor: ['#3b82f6', '#F37021']
                    , borderWidth: 0
                , }]
            , }
            , options: {
                responsive: false
                , cutout: '66%'
                , plugins: {
                    legend: {
                        display: false
                    }
                    , tooltip: {
                        callbacks: {
                            label(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? Math.round(ctx.parsed / total * 100) : 0;
                                return `${ctx.label}: ${ctx.parsed} (${pct}%)`;
                            }
                        }
                    }
                , }
            , }
        , });

    </script>
</x-app-layout>
