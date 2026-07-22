@php
$chartImages = $chartImages ?? [];
$specificSubjectStats = $specificSubjectStats ?? collect();
$academicTarget = $academicTarget ?? null;
$employerTarget = $employerTarget ?? null;
$hasAcademicTarget = $hasAcademicTarget ?? false;
$hasEmployerTarget = $hasEmployerTarget ?? false;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ __('admin.pdf_page_title') }}</title>
    <style>
        @page {
            margin: 18pt 16pt 20pt 16pt;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            color: #111;
            background: #fff;
            margin: 5px 30px;
        }

        /* ── Kop Surat ── */
        .kop {
            display: table;
            width: 100%;
            border-bottom: 2.5pt solid #F37021;
            padding-bottom: 6pt;
            margin-bottom: 8pt;
        }

        .kop-logo {
            display: table-cell;
            width: 60pt;
            vertical-align: middle;
            padding-top: 8pt;
            padding-bottom: 8pt;
        }

        .kop-logo img {
            width: 52pt;
            height: auto;
        }

        .kop-text {
            display: table-cell;
            vertical-align: middle;
            padding-left: 8pt;
        }

        .kop-title {
            font-size: 13pt;
            font-weight: bold;
            color: #002060;
            margin-bottom: 1pt;
        }

        .kop-sub {
            font-size: 9pt;
            font-weight: bold;
            color: #F37021;
        }

        .kop-doc {
            font-size: 8pt;
            color: #444;
            margin-top: 2pt;
        }

        .kop-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            font-size: 7.5pt;
            color: #555;
            white-space: nowrap;
        }

        /* ── Filter bar ── */
        .filter-bar {
            background: #fff7f0;
            border: 0.5pt solid #ffd4a8;
            border-radius: 3pt;
            padding: 4pt 8pt;
            margin-bottom: 8pt;
            font-size: 7.5pt;
            color: #555;
        }

        .filter-bar span {
            margin-right: 14pt;
        }

        .filter-label {
            font-weight: bold;
            color: #333;
        }

        /* ── KPI strip ── */
        .kpi-row {
            display: table;
            width: 100%;
            margin-bottom: 8pt;
        }

        .kpi-cell {
            display: table-cell;
            text-align: center;
            padding: 6pt 4pt;
            border-radius: 3pt;
            border: 0.5pt solid #e0e0e0;
        }

        .kpi-cell+.kpi-cell {
            border-left: none;
        }

        .kpi-num {
            font-size: 14pt;
            font-weight: bold;
            line-height: 1;
        }

        .kpi-lbl {
            font-size: 6.5pt;
            color: #666;
            margin-top: 2pt;
            font-weight: bold;
        }

        .kpi-blue {
            background: #eff6ff;
        }

        .kpi-green {
            background: #f0fdf4;
        }

        .kpi-red {
            background: #fef2f2;
        }

        .kpi-orange {
            background: #fff7ed;
        }

        .kpi-indigo {
            background: #eef2ff;
        }

        .kpi-purple {
            background: #faf5ff;
        }

        .kpi-amber {
            background: #fffbeb;
        }

        .kpi-num-blue {
            color: #1d4ed8;
        }

        .kpi-num-green {
            color: #15803d;
        }

        .kpi-num-red {
            color: #dc2626;
        }

        .kpi-num-orange {
            color: #F37021;
        }

        .kpi-num-indigo {
            color: #4338ca;
        }

        .kpi-num-purple {
            color: #7c3aed;
        }

        .kpi-num-amber {
            color: #d97706;
        }

        /* ── Section title ── */
        .section-title {
            font-size: 8.5pt;
            font-weight: bold;
            color: #1e293b;
            border-left: 3pt solid #F37021;
            padding-left: 5pt;
            margin-bottom: 5pt;
            margin-top: 10pt;
        }

        /* ── Tables ── */
        table.overview {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5pt;
        }

        table.overview thead tr {
            background: #F37021;
            color: #fff;
        }

        table.overview thead th {
            padding: 4pt 5pt;
            text-align: center;
            font-size: 7.5pt;
            font-weight: bold;
            border: 0.5pt solid #C25010;
        }

        table.overview tbody tr:nth-child(even) {
            background: #fff9f5;
        }

        table.overview tbody tr:nth-child(odd) {
            background: #fff;
        }

        table.overview tbody td {
            padding: 3.5pt 5pt;
            border: 0.5pt solid #e0e0e0;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .fw-bold {
            font-weight: bold;
        }

        .color-blue {
            color: #1d4ed8;
            font-weight: bold;
        }

        .color-orange {
            color: #c2410c;
            font-weight: bold;
        }

        .color-dark {
            color: #1e293b;
            font-weight: bold;
        }

        /* ── Two-column layout for bottom tables ── */
        .two-col {
            display: table;
            width: 100%;
            margin-top: 10pt;
        }

        .col-half {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .col-half+.col-half {
            padding-left: 8pt;
        }

        .chart-row {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-top: 8pt;
            margin-bottom: 8pt;
        }

        .chart-cell {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .chart-cell+.chart-cell {
            padding-left: 10pt;
        }

        .chart-cell-dist {
            width: 62%;
        }

        .chart-cell-map {
            width: 38%;
        }

        .chart-panel {
            border: 0.5pt solid #e2e8f0;
            border-radius: 4pt;
            padding: 6pt 7pt 7pt;
            background: #fff;
        }

        .chart-box {
            height: 142pt;
            text-align: center;
            overflow: hidden;
        }

        .chart-box img {
            display: block;
            max-width: 100%;
            max-height: 142pt;
            width: auto;
            height: auto;
            margin: 0 auto;
        }

        .chart-box-fac img {
            width: 100%;
            max-height: 132pt;
        }

        .chart-box-doughnut img {
            max-width: 92%;
            max-height: 132pt;
        }

        .chart-box-full {
            height: 150pt;
        }

        .chart-box-full img {
            max-height: 150pt;
        }

        .chart-box-map {
            height: 118pt;
        }

        .chart-box-map img {
            width: 100%;
            max-height: 118pt;
        }

        .chart-box-subject {
            height: 230pt;
        }

        .chart-box-subject img {
            width: 100%;
            max-height: 230pt;
        }

        .pdf-legend {
            margin-top: 5pt;
            font-size: 6.7pt;
            color: #475569;
            line-height: 1.45;
        }

        .pdf-legend-title {
            font-weight: bold;
            color: #1e293b;
            margin-right: 5pt;
        }

        .pdf-legend-item {
            display: inline-block;
            margin-right: 8pt;
            white-space: nowrap;
        }

        .pdf-legend-dot {
            display: inline-block;
            width: 7pt;
            height: 7pt;
            border-radius: 7pt;
            margin-right: 3pt;
            vertical-align: -1pt;
        }

        .pdf-legend-box {
            display: inline-block;
            width: 9pt;
            height: 6pt;
            border: 0.5pt solid rgba(0, 0, 0, .12);
            margin-right: 3pt;
            vertical-align: -0.5pt;
        }

        .pdf-note {
            margin-top: 3pt;
            font-size: 6.5pt;
            color: #64748b;
            line-height: 1.35;
        }

        /* ── Footer ── */
        .footer {
            margin-top: 10pt;
            display: table;
            width: 100%;
            font-size: 7pt;
            color: #777;
            border-top: 0.5pt solid #ddd;
            padding-top: 4pt;
        }

        .footer-left {
            display: table-cell;
        }

        .footer-right {
            display: table-cell;
            text-align: right;
        }

        /* ── Progress bar ── */
        .prog-wrap {
            background: #f1f5f9;
            height: 6pt;
            border-radius: 99pt;
            overflow: hidden;
            margin-top: 2pt;
        }

        .prog-fill {
            height: 100%;
            border-radius: 99pt;
            background: #16a34a;
        }

        /* ── Badge ── */
        .badge {
            display: inline-block;
            padding: 1pt 4pt;
            border-radius: 2pt;
            font-size: 6.5pt;
            font-weight: bold;
        }

        .badge-ok {
            background: #f0fdf4;
            color: #16a34a;
        }

        .badge-no {
            background: #fff9f0;
            color: #F37021;
        }

        /* ── Rank column ── */
        .rank {
            color: #94a3b8;
            font-size: 6.5pt;
        }

        /* ── Target banner ── */
        .target-banner {
            background: #fffbeb;
            border: 0.5pt solid #fde68a;
            color: #92400e;
            padding: 4pt 8pt;
            border-radius: 3pt;
            margin-bottom: 6pt;
            font-size: 7.5pt;
        }

        .prog-fill-target {
            background: #F37021;
        }

        .prog-fill-target.done {
            background: #16a34a;
        }

        /* ── Page breaks ── */
        .page-break {
            page-break-before: always;
        }

    </style>
</head>
<body>

    <!-- KOP -->
    <div class="kop">
        <div class="kop-logo">
            <img src="{{ $logoBase64 }}" alt="Logo UNDIP">
        </div>
        <div class="kop-text">
            <div class="kop-title">Universitas Diponegoro</div>
            <div class="kop-sub">{{ __('admin.pdf_system_name') }}</div>
            <div class="kop-doc">{{ __('admin.pdf_doc_subtitle') }}</div>
        </div>
        <div class="kop-right">
            {{ __('admin.pdf_print_date') }}: {{ now()->format('d/m/Y H:i') }}<br>
            {{ __('admin.pdf_printed_by') }}: {{ auth()->user()->name }}
        </div>
    </div>

    <!-- FILTER -->
    @php $peerType = $peerType ?? 'both'; @endphp
    <div class="filter-bar">
        <span><span class="filter-label">{{ __('admin.pdf_year_label') }}:</span> {{ $year }}</span>
        @if($selectedFaculty)
        <span><span class="filter-label">{{ __('admin.pdf_faculty_label') }}:</span> {{ $selectedFaculty->name }} ({{ $selectedFaculty->code }})</span>
        @else
        <span><span class="filter-label">{{ __('admin.pdf_faculty_label') }}:</span> {{ __('admin.all_faculties') }}</span>
        @endif
        <span><span class="filter-label">{{ __('admin.pdf_data_type') }}:</span>
            @if($peerType === 'academic') {{ __('admin.pdf_academic_only') }}
            @elseif($peerType === 'employer') {{ __('admin.pdf_employer_only') }}
            @else {{ __('admin.pdf_academic_and_employer') }}
            @endif
        </span>
    </div>

    <!-- KPI ROW 1 -->
    <div class="kpi-row">
        <div class="kpi-cell kpi-blue">
            <div class="kpi-num kpi-num-blue">{{ $stats['total_faculties'] }}</div>
            <div class="kpi-lbl">{{ $selectedFaculty ? __('admin.pdf_faculty_selected') : __('admin.total_faculties') }}</div>
        </div>
        <div class="kpi-cell kpi-green">
            <div class="kpi-num kpi-num-green">{{ $stats['faculties_with_data'] }}</div>
            <div class="kpi-lbl">{{ __('admin.pdf_uploaded_year', ['year' => $year]) }}</div>
        </div>
        <div class="kpi-cell kpi-red">
            <div class="kpi-num kpi-num-red">{{ $stats['faculties_without_data'] }}</div>
            <div class="kpi-lbl">{{ __('admin.pdf_not_uploaded') }}</div>
        </div>
        <div class="kpi-cell kpi-orange">
            <div class="kpi-num kpi-num-orange">{{ $stats['total'] }}</div>
            <div class="kpi-lbl">{{ __('admin.pdf_total_peer_year', ['year' => $year]) }}</div>
        </div>
    </div>

    <!-- KPI ROW 2 -->
    <div class="kpi-row">
        <div class="kpi-cell kpi-blue">
            <div class="kpi-num kpi-num-blue">{{ $stats['academic_total'] }}</div>
            <div class="kpi-lbl">Academic</div>
        </div>
        <div class="kpi-cell kpi-orange">
            <div class="kpi-num kpi-num-orange">{{ $stats['employer_total'] }}</div>
            <div class="kpi-lbl">Employer</div>
        </div>
        <div class="kpi-cell kpi-green">
            <div class="kpi-num kpi-num-green">{{ $stats['validated'] }}</div>
            <div class="kpi-lbl">{{ __('app.status_validated') }}</div>
        </div>
        <div class="kpi-cell kpi-purple">
            <div class="kpi-num kpi-num-purple">{{ $stats['locked'] }}</div>
            <div class="kpi-lbl">{{ __('app.status_locked') }}</div>
        </div>
        <div class="kpi-cell kpi-amber">
            <div class="kpi-num kpi-num-amber">{{ $stats['need_revision'] }}</div>
            <div class="kpi-lbl">{{ __('app.status_need_revision') }}</div>
        </div>
        <div class="kpi-cell kpi-indigo">
            <div class="kpi-num kpi-num-indigo">{{ $stats['submitted'] }}</div>
            <div class="kpi-lbl">{{ __('app.status_submitted') }}</div>
        </div>
        <div class="kpi-cell" style="background:#f8fafc;">
            <div class="kpi-num" style="color:#64748b;">{{ $stats['draft'] }}</div>
            <div class="kpi-lbl">{{ __('app.status_draft') }}</div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════
         PAGE 1 — Statistik per Fakultas & Subject, peta domestik/internasional, Top Countries
    ══════════════════════════════════════════════════════════════ --}}
    @if(!empty($chartImages['fac']) || !empty($chartImages['type']))
    <div class="chart-row">
        @if(!empty($chartImages['fac']))
        <div class="chart-cell">
            <div class="chart-panel">
                <div class="section-title" style="margin-top:0;">{{ __('admin.stats_by_faculty') }}</div>
                <div class="chart-box chart-box-fac">
                    <img src="{{ $chartImages['fac'] }}" alt="{{ __('admin.stats_by_faculty') }}">
                </div>
                <div class="pdf-legend">
                    <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
                </div>
            </div>
        </div>
        @endif
        @if(!empty($chartImages['type']))
        <div class="chart-cell">
            <div class="chart-panel">
                <div class="section-title" style="margin-top:0;">{{ __('admin.stats_by_subject') }}</div>
                <div class="chart-box chart-box-doughnut">
                    <img src="{{ $chartImages['type'] }}" alt="{{ __('admin.stats_by_subject') }}">
                </div>
                <div class="pdf-legend">
                    <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- ── CHARTS (Dual Distribution Maps) — below Statistik per Fakultas, still page 1 ── --}}
    @if(!empty($chartImages['map_domestic']) || !empty($chartImages['map_intl']))
    <div class="chart-row">
        @if(!empty($chartImages['map_domestic']))
        <div class="chart-cell">
            <div class="chart-panel">
                <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_map_domestic_title') }}</div>
                <div class="chart-box chart-box-map">
                    <img src="{{ $chartImages['map_domestic'] }}" alt="{{ __('admin.pdf_map_domestic_alt') }}">
                </div>
                <div class="pdf-legend">
                    <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-box" style="background:#10b981;"></span>{{ __('admin.pdf_legend_domestic') }}</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-box" style="background:#3b82f6;"></span>{{ __('admin.pdf_legend_intl') }}</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-box" style="background:#f1f5f9;"></span>{{ __('admin.pdf_legend_no_data') }}</span>
                </div>
            </div>
        </div>
        @endif
        @if(!empty($chartImages['map_intl']))
        <div class="chart-cell">
            <div class="chart-panel">
                <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_map_intl_title') }}</div>
                <div class="chart-box chart-box-map">
                    <img src="{{ $chartImages['map_intl'] }}" alt="{{ __('admin.pdf_map_intl_alt') }}">
                </div>
                <div class="pdf-legend">
                    <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-box" style="background:#3b82f6;"></span>Academic</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-box" style="background:#F37021;"></span>Employer</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-box" style="background:#8b5cf6;"></span>{{ __('admin.pdf_legend_both') }}</span>
                    <span class="pdf-legend-item"><span class="pdf-legend-box" style="background:#f1f5f9;"></span>{{ __('admin.pdf_legend_no_data') }}</span>
                </div>
            </div>
        </div>
        @endif
    </div>
    @elseif(!empty($chartImages['map']))
    {{-- Fallback: single map --}}
    <div class="chart-panel" style="margin-top:8pt;margin-bottom:8pt;">
        <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_distribution_map') }}</div>
        <div class="chart-box chart-box-map">
            <img src="{{ $chartImages['map'] }}" alt="{{ __('admin.pdf_distribution_map') }}">
        </div>
        <div class="pdf-legend">
            <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
            <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
            <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
            <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#8b5cf6;"></span>{{ __('admin.pdf_legend_mixed') }}</span>
        </div>
    </div>
    @endif

    {{-- Domestic vs International summary table — before Top Countries, still page 1 --}}
    <div class="section-title">{{ __('admin.pdf_domestic_intl_title') }}</div>
    <table class="overview">
        <thead>
            <tr>
                <th style="text-align:left;">{{ __('admin.country_label') }}</th>
                <th style="width:20%;">Academic</th>
                <th style="width:20%;">Employer</th>
                <th style="width:20%;">{{ __('admin.pdf_col_total') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="fw-bold" style="color:#10b981;">{{ __('admin.pdf_domestic_label') }}</td>
                <td class="text-center color-blue">{{ $domesticStats['academic'] }}</td>
                <td class="text-center color-orange">{{ $domesticStats['employer'] }}</td>
                <td class="text-center color-dark">{{ $domesticStats['total'] }}</td>
            </tr>
            <tr>
                <td class="fw-bold" style="color:#3b82f6;">{{ __('admin.pdf_international_label') }}</td>
                <td class="text-center color-blue">{{ $internationalStats['academic'] }}</td>
                <td class="text-center color-orange">{{ $internationalStats['employer'] }}</td>
                <td class="text-center color-dark">{{ $internationalStats['total'] }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Top Countries table — paired with the maps above, still page 1 --}}
    <div class="section-title">{{ __('admin.pdf_top_countries') }}</div>
    <table class="overview">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="text-align:left;">{{ __('admin.country_label') }}</th>
                <th style="width:15%;">Academic</th>
                <th style="width:15%;">Employer</th>
                <th style="width:15%;">{{ __('admin.pdf_col_total') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topCountries as $i => $row)
            <tr>
                <td class="text-center rank">{{ $i + 1 }}</td>
                <td>{{ $row->label }}</td>
                <td class="text-center color-blue">{{ $row->academic }}</td>
                <td class="text-center color-orange">{{ $row->employer }}</td>
                <td class="text-center color-dark">{{ $row->total }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══════════════════════════════════════════════════════════════
         PAGE 2 — Top 10: Department, Institution, Job Title, Position, Industry, Company
    ══════════════════════════════════════════════════════════════ --}}
    <div class="page-break">
        @if(!empty($chartImages['department']) || !empty($chartImages['institution']))
        <div class="chart-row">
            @if(!empty($chartImages['department']))
            <div class="chart-cell">
                <div class="chart-panel">
                    <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_top_departments') }}</div>
                    <div class="chart-box"><img src="{{ $chartImages['department'] }}" alt="{{ __('admin.pdf_top_departments') }}"></div>
                    <div class="pdf-legend">
                        <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                        <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
                    </div>
                </div>
            </div>
            @endif
            @if(!empty($chartImages['institution']))
            <div class="chart-cell">
                <div class="chart-panel">
                    <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_top_institutions') }}</div>
                    <div class="chart-box"><img src="{{ $chartImages['institution'] }}" alt="{{ __('admin.pdf_top_institutions') }}"></div>
                    <div class="pdf-legend">
                        <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                        <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

        @if(!empty($chartImages['job_title']) || !empty($chartImages['position']))
        <div class="chart-row">
            @if(!empty($chartImages['job_title']))
            <div class="chart-cell">
                <div class="chart-panel">
                    <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_top_job_titles') }}</div>
                    <div class="chart-box"><img src="{{ $chartImages['job_title'] }}" alt="{{ __('admin.pdf_top_job_titles') }}"></div>
                    <div class="pdf-legend">
                        <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                        <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
                    </div>
                </div>
            </div>
            @endif
            @if(!empty($chartImages['position']))
            <div class="chart-cell">
                <div class="chart-panel">
                    <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_top_positions') }}</div>
                    <div class="chart-box"><img src="{{ $chartImages['position'] }}" alt="{{ __('admin.pdf_top_positions') }}"></div>
                    <div class="pdf-legend">
                        <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                        <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

        @if(!empty($chartImages['industry']) || !empty($chartImages['company']))
        <div class="chart-row">
            @if(!empty($chartImages['industry']))
            <div class="chart-cell">
                <div class="chart-panel">
                    <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_top_industries') }}</div>
                    <div class="chart-box"><img src="{{ $chartImages['industry'] }}" alt="{{ __('admin.pdf_top_industries') }}"></div>
                    <div class="pdf-legend">
                        <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                        <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
                    </div>
                </div>
            </div>
            @endif
            @if(!empty($chartImages['company']))
            <div class="chart-cell">
                <div class="chart-panel">
                    <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_top_companies') }}</div>
                    <div class="chart-box"><img src="{{ $chartImages['company'] }}" alt="{{ __('admin.pdf_top_companies') }}"></div>
                    <div class="pdf-legend">
                        <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                        <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

        <!-- TOP DEPARTMENTS + TOP INSTITUTIONS -->
        <div class="two-col">
            <div class="col-half">
                <div class="section-title">{{ __('admin.pdf_top_departments') }}</div>
                <table class="overview">
                    <thead>
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="text-align:left;">{{ __('admin.pdf_department') }}</th>
                            <th style="width:15%;">Academic</th>
                            <th style="width:15%;">Employer</th>
                            <th style="width:15%;">{{ __('admin.pdf_col_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topDepartments as $i => $row)
                        <tr>
                            <td class="text-center rank">{{ $i + 1 }}</td>
                            <td>{{ $row->label }}</td>
                            <td class="text-center color-blue">{{ $row->academic }}</td>
                            <td class="text-center color-orange">{{ $row->employer }}</td>
                            <td class="text-center color-dark">{{ $row->total }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col-half">
                <div class="section-title">{{ __('admin.pdf_top_institutions') }}</div>
                <table class="overview">
                    <thead>
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="text-align:left;">{{ __('admin.pdf_institution') }}</th>
                            <th style="width:15%;">Academic</th>
                            <th style="width:15%;">Employer</th>
                            <th style="width:15%;">{{ __('admin.pdf_col_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topInstitutions as $i => $row)
                        <tr>
                            <td class="text-center rank">{{ $i + 1 }}</td>
                            <td>{{ $row->label }}</td>
                            <td class="text-center color-blue">{{ $row->academic }}</td>
                            <td class="text-center color-orange">{{ $row->employer }}</td>
                            <td class="text-center color-dark">{{ $row->total }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TOP JOB TITLES + TOP POSITIONS -->
        <div class="two-col">
            <div class="col-half">
                <div class="section-title">{{ __('admin.pdf_top_job_titles') }}</div>
                <table class="overview">
                    <thead>
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="text-align:left;">{{ __('peer.job_title') }}</th>
                            <th style="width:20%;">{{ __('admin.pdf_col_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topJobTitles as $i => $row)
                        <tr>
                            <td class="text-center rank">{{ $i + 1 }}</td>
                            <td>{{ $row->label }}</td>
                            <td class="text-center color-blue">{{ $row->academic }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col-half">
                <div class="section-title">{{ __('admin.pdf_top_positions') }}</div>
                <table class="overview">
                    <thead>
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="text-align:left;">{{ __('peer.position') }}</th>
                            <th style="width:20%;">{{ __('admin.pdf_col_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topPositions as $i => $row)
                        <tr>
                            <td class="text-center rank">{{ $i + 1 }}</td>
                            <td>{{ $row->label }}</td>
                            <td class="text-center color-orange">{{ $row->employer }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TOP INDUSTRIES + TOP COMPANIES -->
        <div class="two-col">
            <div class="col-half">
                <div class="section-title">{{ __('admin.pdf_top_industries') }}</div>
                <table class="overview">
                    <thead>
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="text-align:left;">{{ __('peer.industry') }}</th>
                            <th style="width:20%;">{{ __('admin.pdf_col_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topIndustries as $i => $row)
                        <tr>
                            <td class="text-center rank">{{ $i + 1 }}</td>
                            <td>{{ $row->label }}</td>
                            <td class="text-center color-orange">{{ $row->employer }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col-half">
                <div class="section-title">{{ __('admin.pdf_top_companies') }}</div>
                <table class="overview">
                    <thead>
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="text-align:left;">{{ __('peer.company') }}</th>
                            <th style="width:20%;">{{ __('admin.pdf_col_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topCompanies as $i => $row)
                        <tr>
                            <td class="text-center rank">{{ $i + 1 }}</td>
                            <td>{{ $row->label }}</td>
                            <td class="text-center color-orange">{{ $row->employer }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div> {{-- /page-break: end page 2 --}}

    {{-- ══════════════════════════════════════════════════════════════
         PAGE 3 — Distribusi Bidang Studi: Broad & Specific Subject
    ══════════════════════════════════════════════════════════════ --}}
    <div class="page-break">
        {{-- ── SUBJECT CHART ────────────────────────────────────────── --}}
        @if(!empty($chartImages['subject_broad']) || !empty($chartImages['subject_specific']))
        @if(!empty($chartImages['subject_broad']))
        <div class="chart-panel" style="margin-top:8pt;margin-bottom:8pt;">
            <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_subject_broad_title') }}</div>
            <div class="chart-box chart-box-subject">
                <img src="{{ $chartImages['subject_broad'] }}" alt="{{ __('admin.pdf_broad_subject_dist') }}">
            </div>
            <div class="pdf-legend">
                <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
                <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
            </div>
            <div class="pdf-note">{{ __('admin.pdf_note_broad_subject') }}</div>
        </div>
        @endif
        @if(!empty($chartImages['subject_specific']))
        <div class="chart-panel" style="margin-bottom:8pt;">
            <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_subject_specific_title') }}</div>
            <div class="chart-box chart-box-subject">
                <img src="{{ $chartImages['subject_specific'] }}" alt="{{ __('admin.pdf_subject_specific_section') }}">
            </div>
            <div class="pdf-legend">
                <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
                <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
            </div>
            <div class="pdf-note">{{ __('admin.pdf_note_specific_subject') }}</div>
        </div>
        @endif
        @elseif(!empty($chartImages['subject']))
        <div class="chart-panel" style="margin-bottom:8pt;">
            <div class="section-title" style="margin-top:0;">{{ __('admin.pdf_subject_title') }}</div>
            <div class="chart-box chart-box-subject">
                <img src="{{ $chartImages['subject'] }}" alt="{{ __('admin.pdf_subject_title') }}">
            </div>
            <div class="pdf-legend">
                <span class="pdf-legend-title">{{ __('admin.pdf_legend') }}</span>
                <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#3b82f6;"></span>Academic</span>
                <span class="pdf-legend-item"><span class="pdf-legend-dot" style="background:#F37021;"></span>Employer</span>
            </div>
        </div>
        @endif

        <!-- BROAD SUBJECT + SPECIFIC SUBJECT -->
        <div class="two-col">
            <div class="col-half">
                <div class="section-title">{{ __('admin.pdf_broad_subject_dist') }}</div>
                <table class="overview">
                    <thead>
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="text-align:left;">{{ __('peer.broad_subject') }}</th>
                            <th style="width:15%;">Academic</th>
                            <th style="width:15%;">Employer</th>
                            <th style="width:15%;">{{ __('admin.pdf_col_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($broadSubjectStats as $i => $row)
                        <tr>
                            <td class="text-center rank">{{ $i + 1 }}</td>
                            <td>{{ $row->label }}</td>
                            <td class="text-center color-blue">{{ $row->academic }}</td>
                            <td class="text-center color-orange">{{ $row->employer }}</td>
                            <td class="text-center color-dark">{{ $row->total }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col-half">
                <div class="section-title">{{ __('admin.pdf_subject_specific_section') }}</div>
                <table class="overview">
                    <thead>
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="text-align:left;">{{ __('peer.specific_subject') }}</th>
                            <th style="width:15%;">Academic</th>
                            <th style="width:15%;">Employer</th>
                            <th style="width:15%;">{{ __('admin.pdf_col_total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($specificSubjectStats->take(15) as $i => $row)
                        <tr>
                            <td class="text-center rank">{{ $i + 1 }}</td>
                            <td>{{ $row->label }}</td>
                            <td class="text-center color-blue">{{ $row->academic }}</td>
                            <td class="text-center color-orange">{{ $row->employer }}</td>
                            <td class="text-center color-dark">{{ $row->total }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center" style="color:#999; padding:6pt;">{{ __('app.no_data') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div> {{-- /page-break: end page 3 --}}

    {{-- ══════════════════════════════════════════════════════════════
         PAGE 4 — Status Pengumpulan Per Fakultas
    ══════════════════════════════════════════════════════════════ --}}
    <div class="page-break">
        <!-- FACULTY TABLE -->
        <div class="section-title">{{ __('admin.pdf_faculty_status_title', ['year' => $year]) }}</div>
        @if($academicTarget && $academicTarget->is_active && $academicTarget->target_total)
        <div class="target-banner">
            {{ __('admin.target_active') }} ({{ __('peer.academic_peer') }}): <span class="fw-bold">{{ $academicTarget->year }}</span>
            &nbsp;—&nbsp; {{ __('admin.target_total') }}: <span class="fw-bold">{{ number_format($academicTarget->target_total) }}</span>
        </div>
        @endif
        @if($employerTarget && $employerTarget->is_active && $employerTarget->target_total)
        <div class="target-banner">
            {{ __('admin.target_active') }} ({{ __('peer.employer_peer') }}): <span class="fw-bold">{{ $employerTarget->year }}</span>
            &nbsp;—&nbsp; {{ __('admin.target_total') }}: <span class="fw-bold">{{ number_format($employerTarget->target_total) }}</span>
        </div>
        @endif
        @php
        $grandTotal = max(1, collect($facultyStats)->sum('total'));
        $targetColCount = ($hasAcademicTarget ? 1 : 0) + ($hasEmployerTarget ? 1 : 0);
        $progressWidth = $targetColCount === 0 ? '22%' : ($targetColCount === 1 ? '14%' : '10%');
        $targetColWidth = $targetColCount === 1 ? '14%' : '11%';
        @endphp
        <table class="overview">
            <thead>
                <tr>
                    <th style="width:3%;">#</th>
                    <th style="text-align:left; width:8%;">{{ __('admin.code') }}</th>
                    <th style="text-align:left;">{{ __('admin.faculty_name') }}</th>
                    <th style="width:9%;">Academic</th>
                    <th style="width:9%;">Employer</th>
                    <th style="width:9%;">{{ __('admin.pdf_col_total') }}</th>
                    <th style="width:{{ $progressWidth }};">{{ __('admin.pdf_col_progress') }}</th>
                    @if($hasAcademicTarget)<th style="width:{{ $targetColWidth }};">{{ __('admin.progress_target') }} ({{ __('peer.academic_peer') }})</th>@endif
                    @if($hasEmployerTarget)<th style="width:{{ $targetColWidth }};">{{ __('admin.progress_target') }} ({{ __('peer.employer_peer') }})</th>@endif
                    <th style="width:8%;">{{ __('app.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($facultyStats as $i => $fs)
                @php
                $pct = min(100, round($fs['total'] / $grandTotal * 100));
                $pctAcademicTarget = ($hasAcademicTarget && !empty($fs['academic_target_total'])) ? min(100, round($fs['academic'] / $fs['academic_target_total'] * 100)) : 0;
                $pctEmployerTarget = ($hasEmployerTarget && !empty($fs['employer_target_total'])) ? min(100, round($fs['employer'] / $fs['employer_target_total'] * 100)) : 0;
                @endphp
                <tr>
                    <td class="text-center rank">{{ $i + 1 }}</td>
                    <td class="fw-bold" style="color:#F37021;">{{ $fs['faculty']->code }}</td>
                    <td>{{ $fs['faculty']->name }}</td>
                    <td class="text-center color-blue">{{ $fs['academic'] }}</td>
                    <td class="text-center color-orange">{{ $fs['employer'] }}</td>
                    <td class="text-center color-dark">{{ $fs['total'] }}</td>
                    <td>
                        <div style="font-size:6.5pt; color:#64748b; text-align:right; margin-bottom:1pt;">{{ $pct }}%</div>
                        <div class="prog-wrap">
                            <div class="prog-fill" style="width:{{ $pct }}%;"></div>
                        </div>
                    </td>
                    @if($hasAcademicTarget)
                    <td>
                        @if(!empty($fs['academic_target_total']))
                        <div style="font-size:6.5pt; color:#64748b; text-align:right; margin-bottom:1pt;">{{ $fs['academic'] }}/{{ number_format($fs['academic_target_total']) }} ({{ $pctAcademicTarget }}%)</div>
                        <div class="prog-wrap">
                            <div class="prog-fill prog-fill-target{{ $pctAcademicTarget >= 100 ? ' done' : '' }}" style="width:{{ $pctAcademicTarget }}%;"></div>
                        </div>
                        @else
                        <span style="color:#9ca3af;">—</span>
                        @endif
                    </td>
                    @endif
                    @if($hasEmployerTarget)
                    <td>
                        @if(!empty($fs['employer_target_total']))
                        <div style="font-size:6.5pt; color:#64748b; text-align:right; margin-bottom:1pt;">{{ $fs['employer'] }}/{{ number_format($fs['employer_target_total']) }} ({{ $pctEmployerTarget }}%)</div>
                        <div class="prog-wrap">
                            <div class="prog-fill prog-fill-target{{ $pctEmployerTarget >= 100 ? ' done' : '' }}" style="width:{{ $pctEmployerTarget }}%;"></div>
                        </div>
                        @else
                        <span style="color:#9ca3af;">—</span>
                        @endif
                    </td>
                    @endif
                    <td class="text-center">
                        @if($fs['total'] > 0)
                        <span class="badge badge-ok">{{ __('admin.pdf_uploaded_yes') }}</span>
                        @else
                        <span class="badge badge-no">{{ __('admin.pdf_not_yet') }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div> {{-- /page-break: end page 4 --}}

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-left">
            {{ __('admin.pdf_system_name') }} Universitas Diponegoro &nbsp;|&nbsp;
            {{ __('admin.pdf_auto_generated') }} — {{ now()->format('d F Y') }}
        </div>
        <div class="footer-right">
            {{ __('admin.pdf_year_label') }}: {{ $year }} &nbsp;|&nbsp; {{ __('admin.pdf_total_peer_footer') }}: {{ $stats['total'] }}
        </div>
    </div>

</body>
</html>
