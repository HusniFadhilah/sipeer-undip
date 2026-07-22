<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ __('admin.export_pdf_title') }}</title>
    <style>
        @page {
            margin: 16pt 16pt 18pt 16pt;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            color: #111;
            background: #fff;
        }

        /* ── Header / Kop Surat ─────────────── */
        .kop {
            display: table;
            width: 100%;
            border-bottom: 2.5pt solid #F37021;
            padding-bottom: 6pt;
            margin-bottom: 6pt;
        }
        .kop-logo {
            display: table-cell;
            width: 60pt;
            vertical-align: middle;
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

        /* ── Filter Info ─────────────────────── */
        .filter-bar {
            background: #fff7f0;
            border: 0.5pt solid #ffd4a8;
            border-radius: 3pt;
            padding: 4pt 8pt;
            margin-bottom: 6pt;
            font-size: 7.5pt;
            color: #555;
        }
        .filter-bar span {
            margin-right: 14pt;
        }
        .filter-label { font-weight: bold; color: #333; }

        /* ── Table ───────────────────────────── */
        table.data {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.data thead tr {
            background: #F37021;
            color: #fff;
        }
        table.data thead th {
            padding: 4pt 3pt;
            text-align: center;
            font-size: 7.5pt;
            font-weight: bold;
            border: 0.5pt solid #C25010;
            vertical-align: middle;
            word-wrap: break-word;
        }
        table.data tbody tr:nth-child(even) { background: #fff9f5; }
        table.data tbody tr:nth-child(odd)  { background: #ffffff; }
        table.data tbody td {
            padding: 3pt 3pt;
            font-size: 7pt;
            border: 0.5pt solid #e0e0e0;
            vertical-align: top;
            word-wrap: break-word;
        }
        table.data tbody tr:last-child td {
            border-bottom: 1pt solid #ccc;
        }
        .no-col  { width: 2%; text-align: center; }
        .sm-col  { width: 4%; }
        .md-col  { width: 7%; }
        .lg-col  { width: 10%; }
        .xl-col  { width: 12%; }
        .text-center { text-align: center; }
        .text-right  { text-align: right; }

        /* Status badges */
        .badge {
            display: inline-block;
            padding: 1pt 4pt;
            border-radius: 2pt;
            font-size: 6.5pt;
            font-weight: bold;
            white-space: nowrap;
        }
        .badge-draft       { background: #f3f4f6; color: #6b7280; }
        .badge-submitted   { background: #eff6ff; color: #2563eb; }
        .badge-need_revision { background: #fff7ed; color: #ea580c; }
        .badge-validated   { background: #f0fdf4; color: #16a34a; }
        .badge-locked      { background: #faf5ff; color: #7c3aed; }

        /* ── Footer ──────────────────────────── */
        .footer {
            margin-top: 8pt;
            display: table;
            width: 100%;
            font-size: 7pt;
            color: #777;
            border-top: 0.5pt solid #ddd;
            padding-top: 4pt;
        }
        .footer-left  { display: table-cell; }
        .footer-right { display: table-cell; text-align: right; }

        /* ── Summary strip ───────────────────── */
        .summary {
            margin-bottom: 6pt;
            display: table;
            width: 100%;
        }
        .summary-box {
            display: table-cell;
            text-align: center;
            padding: 4pt 6pt;
            background: #fff7f0;
            border: 0.5pt solid #ffd4a8;
            border-radius: 2pt;
        }
        .summary-box + .summary-box { margin-left: 4pt; }
        .summary-num  { font-size: 12pt; font-weight: bold; color: #F37021; }
        .summary-lbl  { font-size: 7pt; color: #666; margin-top: 1pt; }
    </style>
</head>
<body>

    <!-- ══ KOP SURAT ══════════════════════════════════════════════ -->
    <div class="kop">
        <div class="kop-logo">
            <img src="{{ $logoBase64 }}" alt="Logo UNDIP">
        </div>
        <div class="kop-text">
            <div class="kop-title">Universitas Diponegoro</div>
            <div class="kop-sub">{{ __('admin.pdf_system_name') }}</div>
            <div class="kop-doc">{{ $docTitle }}</div>
        </div>
        <div class="kop-right">
            {{ __('admin.pdf_print_date') }}: {{ now()->format('d/m/Y H:i') }}<br>
            {{ __('admin.pdf_printed_by') }}: {{ auth()->user()->name }}
        </div>
    </div>

    <!-- ══ FILTER INFO ════════════════════════════════════════════ -->
    <div class="filter-bar">
        <span><span class="filter-label">{{ __('admin.pdf_year_label') }}:</span> {{ $filterYear }}</span>
        <span><span class="filter-label">Peer Type:</span> {{ $filterPeerType }}</span>
        @if($filterFaculty !== __('admin.label_all'))<span><span class="filter-label">{{ __('app.nav_faculty') }}:</span> {{ $filterFaculty }}</span>@endif
        @if($filterStatus !== __('admin.label_all'))<span><span class="filter-label">{{ __('app.status') }}:</span> {{ $filterStatus }}</span>@endif
        @if($filterBroadSubject !== __('admin.label_all'))<span><span class="filter-label">{{ __('peer.broad_subject') }}:</span> {{ $filterBroadSubject }}</span>@endif
    </div>

    <!-- ══ SUMMARY ════════════════════════════════════════════════ -->
    <div class="summary">
        <div class="summary-box">
            <div class="summary-num">{{ $records->count() }}</div>
            <div class="summary-lbl">{{ __('admin.total_data') }}</div>
        </div>
        <div class="summary-box">
            <div class="summary-num">{{ $records->where('peer_type', 'academic')->count() }}</div>
            <div class="summary-lbl">Academic</div>
        </div>
        <div class="summary-box">
            <div class="summary-num">{{ $records->where('peer_type', 'employer')->count() }}</div>
            <div class="summary-lbl">Employer</div>
        </div>
        <div class="summary-box">
            <div class="summary-num">{{ $records->pluck('faculty_id')->unique()->count() }}</div>
            <div class="summary-lbl">{{ __('app.nav_faculty') }}</div>
        </div>
        <div class="summary-box">
            <div class="summary-num">{{ $records->where('status', 'validated')->count() }}</div>
            <div class="summary-lbl">{{ __('app.status_validated') }}</div>
        </div>
    </div>

    <!-- ══ TABLE ══════════════════════════════════════════════════ -->
@php
    $isEmployerOnly = $filterPeerType === 'Employer';
    $isAcademicOnly = $filterPeerType === 'Academic';
    $isMixed        = !$isEmployerOnly && !$isAcademicOnly;
    $academicRecords = $isMixed ? $records->where('peer_type', 'academic') : collect();
    $employerRecords = $isMixed ? $records->where('peer_type', 'employer') : collect();
@endphp

@if($isEmployerOnly)
    <table class="data">
        <thead>
            <tr>
                <th style="width:2%; text-align:center;">#</th>
                <th style="width:4%;">{{ __('peer.year') }}</th>
                <th style="width:7%;">{{ __('app.nav_faculty') }}</th>
                <th style="width:4%;">{{ __('peer.title') }}</th>
                <th style="width:10%;">{{ __('peer.first_name') }}</th>
                <th style="width:10%;">{{ __('peer.last_name') }}</th>
                <th style="width:12%;">{{ __('peer.position') }}</th>
                <th style="width:10%;">{{ __('peer.industry') }}</th>
                <th style="width:10%;">{{ __('peer.company') }}</th>
                <th style="width:6%;">{{ __('peer.country') }}</th>
                <th style="width:9%;">{{ __('peer.email') }}</th>
                <th style="width:6%;">{{ __('peer.phone') }}</th>
                <th style="width:7%;">{{ __('peer.faculty_contact_person') }}</th>
                <th style="width:3%;">{{ __('peer.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $i => $r)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $r->year }}</td>
                <td>{{ $r->faculty?->code }}</td>
                <td class="text-center">{{ $r->title }}</td>
                <td>{{ $r->first_name }}</td>
                <td>{{ $r->last_name }}</td>
                <td>{{ $r->position ?? $r->position_other }}</td>
                <td>{{ $r->industry ?? $r->industry_other }}</td>
                <td>{{ $r->company }}</td>
                <td class="text-center">{{ $r->country }}</td>
                <td>{{ $r->email }}</td>
                <td class="text-center">{{ $r->phone }}</td>
                <td>{{ $r->faculty_contact_person }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $r->status }}">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="14" class="text-center" style="padding:12pt; color:#999;">
                    {{ __('admin.no_data_found') }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

@elseif($isAcademicOnly)
    <table class="data">
        <thead>
            <tr>
                <th style="width:2%; text-align:center;">#</th>
                <th style="width:4%;">{{ __('peer.year') }}</th>
                <th style="width:6%;">{{ __('app.nav_faculty') }}</th>
                <th style="width:4%;">{{ __('peer.title') }}</th>
                <th style="width:9%;">{{ __('peer.first_name') }}</th>
                <th style="width:9%;">{{ __('peer.last_name') }}</th>
                <th style="width:10%;">{{ __('peer.job_title') }}</th>
                <th style="width:10%;">{{ __('peer.institution') }}</th>
                <th style="width:6%;">{{ __('peer.country') }}</th>
                <th style="width:8%;">{{ __('peer.email') }}</th>
                <th style="width:8%;">{{ __('peer.broad_subject') }}</th>
                <th style="width:8%;">Specific Subject</th>
                <th style="width:10%;">{{ __('peer.faculty_contact_person') }}</th>
                <th style="width:6%;">{{ __('peer.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $i => $r)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $r->year }}</td>
                <td>{{ $r->faculty?->code }}</td>
                <td class="text-center">{{ $r->title }}</td>
                <td>{{ $r->first_name }}</td>
                <td>{{ $r->last_name }}</td>
                <td>{{ $r->job_title ?? $r->job_title_other }}</td>
                <td>{{ $r->institution }}</td>
                <td class="text-center">{{ $r->country }}</td>
                <td>{{ $r->email }}</td>
                <td>{{ $r->broadSubject?->name ?? ($r->broad_subject_other ? __('peer.other_prefix').' '.$r->broad_subject_other : '–') }}</td>
                <td>{{ $r->specificSubject?->name ?? ($r->specific_subject_other ? __('peer.other_prefix').' '.$r->specific_subject_other : '–') }}</td>
                <td>{{ $r->faculty_contact_person }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $r->status }}">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="14" class="text-center" style="padding:12pt; color:#999;">
                    {{ __('admin.no_data_found') }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

@else
    {{-- Mixed: academic section --}}
    @if($academicRecords->isNotEmpty())
    <div style="font-size:8pt; font-weight:bold; color:#002060; margin-bottom:3pt; margin-top:2pt;">
        Academic Peer ({{ $academicRecords->count() }} data)
    </div>
    <table class="data" style="margin-bottom:8pt;">
        <thead>
            <tr>
                <th style="width:2%; text-align:center;">#</th>
                <th style="width:4%;">{{ __('peer.year') }}</th>
                <th style="width:6%;">{{ __('app.nav_faculty') }}</th>
                <th style="width:4%;">{{ __('peer.title') }}</th>
                <th style="width:9%;">{{ __('peer.first_name') }}</th>
                <th style="width:9%;">{{ __('peer.last_name') }}</th>
                <th style="width:10%;">{{ __('peer.job_title') }}</th>
                <th style="width:10%;">{{ __('peer.institution') }}</th>
                <th style="width:6%;">{{ __('peer.country') }}</th>
                <th style="width:8%;">{{ __('peer.email') }}</th>
                <th style="width:8%;">{{ __('peer.broad_subject') }}</th>
                <th style="width:8%;">Specific Subject</th>
                <th style="width:10%;">{{ __('peer.faculty_contact_person') }}</th>
                <th style="width:6%;">{{ __('peer.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($academicRecords->values() as $i => $r)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $r->year }}</td>
                <td>{{ $r->faculty?->code }}</td>
                <td class="text-center">{{ $r->title }}</td>
                <td>{{ $r->first_name }}</td>
                <td>{{ $r->last_name }}</td>
                <td>{{ $r->job_title ?? $r->job_title_other }}</td>
                <td>{{ $r->institution }}</td>
                <td class="text-center">{{ $r->country }}</td>
                <td>{{ $r->email }}</td>
                <td>{{ $r->broadSubject?->name ?? ($r->broad_subject_other ? __('peer.other_prefix').' '.$r->broad_subject_other : '–') }}</td>
                <td>{{ $r->specificSubject?->name ?? ($r->specific_subject_other ? __('peer.other_prefix').' '.$r->specific_subject_other : '–') }}</td>
                <td>{{ $r->faculty_contact_person }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $r->status }}">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="14" class="text-center" style="padding:8pt; color:#999;">{{ __('app.no_data') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    @endif

    {{-- Mixed: employer section --}}
    @if($employerRecords->isNotEmpty())
    <div style="font-size:8pt; font-weight:bold; color:#002060; margin-bottom:3pt;">
        Employer Peer ({{ $employerRecords->count() }} data)
    </div>
    <table class="data">
        <thead>
            <tr>
                <th style="width:2%; text-align:center;">#</th>
                <th style="width:4%;">{{ __('peer.year') }}</th>
                <th style="width:7%;">{{ __('app.nav_faculty') }}</th>
                <th style="width:4%;">{{ __('peer.title') }}</th>
                <th style="width:10%;">{{ __('peer.first_name') }}</th>
                <th style="width:10%;">{{ __('peer.last_name') }}</th>
                <th style="width:11%;">{{ __('peer.position') }}</th>
                <th style="width:9%;">{{ __('peer.industry') }}</th>
                <th style="width:11%;">{{ __('peer.company') }}</th>
                <th style="width:6%;">{{ __('peer.country') }}</th>
                <th style="width:9%;">{{ __('peer.email') }}</th>
                <th style="width:6%;">{{ __('peer.phone') }}</th>
                <th style="width:8%;">{{ __('peer.faculty_contact_person') }}</th>
                <th style="width:3%;">{{ __('peer.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employerRecords->values() as $i => $r)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ $r->year }}</td>
                <td>{{ $r->faculty?->code }}</td>
                <td class="text-center">{{ $r->title }}</td>
                <td>{{ $r->first_name }}</td>
                <td>{{ $r->last_name }}</td>
                <td>{{ $r->position ?? $r->position_other }}</td>
                <td>{{ $r->industry ?? $r->industry_other }}</td>
                <td>{{ $r->company }}</td>
                <td class="text-center">{{ $r->country }}</td>
                <td>{{ $r->email }}</td>
                <td class="text-center">{{ $r->phone }}</td>
                <td>{{ $r->faculty_contact_person }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $r->status }}">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="14" class="text-center" style="padding:8pt; color:#999;">{{ __('app.no_data') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    @endif

    @if($records->isEmpty())
    <table class="data">
        <tbody>
            <tr>
                <td class="text-center" style="padding:12pt; color:#999;">{{ __('admin.no_data_found') }}</td>
            </tr>
        </tbody>
    </table>
    @endif
@endif

    <!-- ══ FOOTER ═════════════════════════════════════════════════ -->
    <div class="footer">
        <div class="footer-left">
            {{ __('admin.pdf_system_name') }} Universitas Diponegoro &nbsp;|&nbsp;
            {{ __('admin.pdf_auto_generated') }} — {{ now()->format('d F Y') }}
        </div>
        <div class="footer-right">
            {{ __('admin.pdf_col_total') }}: {{ $records->count() }} data
        </div>
    </div>

</body>
</html>
