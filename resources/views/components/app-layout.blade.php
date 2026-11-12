@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title . ' – ' : '' }}SIPEER UNDIP</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon"             type="image/x-icon"  href="/favicon/favicon.ico">
<link rel="icon"             type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
<link rel="icon"             type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180"       href="/favicon/apple-touch-icon.png">
@vite(['resources/css/bootstrap5.scss', 'resources/css/app.css', 'resources/js/app.js'])
<style>
/* ── Reset & base ─────────────────────────────── */
html, body { margin:0; padding:0; height:100%; background:#f0f4f8; }
*, *::before, *::after { box-sizing:border-box; font-family:'Montserrat',sans-serif; }

/* ── Sidebar (fixed 256 px) ───────────────────── */
#sp-sidebar {
    position:fixed; top:0; left:0; bottom:0; width:256px;
    background:#002060;
    display:flex; flex-direction:column;
    z-index:50;
    box-shadow:4px 0 20px rgba(0,0,0,.22);
    overflow:hidden;
}
.sp-brand {
    flex-shrink:0;
    padding:14px 16px;
    background:rgba(0,0,0,.25);
    display:flex; align-items:center; gap:12px;
    border-bottom:1px solid rgba(255,255,255,.08);
}
.sp-brand img { width:46px; height:46px; object-fit:contain; flex-shrink:0; }
.sp-brand .sp-brand-name { color:#fff; font-size:1rem; font-weight:800; line-height:1.15; }
.sp-brand .sp-brand-sub  { color:rgba(255,255,255,.78); font-size:.72rem; line-height:1.25; margin-top:3px; white-space:pre-line; overflow-wrap:anywhere; }

.sp-user {
    flex-shrink:0;
    padding:10px 16px;
    display:flex; align-items:center; gap:10px;
    border-bottom:1px solid rgba(255,255,255,.07);
    background:rgba(0,0,0,.12);
}
.sp-avatar {
    width:32px; height:32px; border-radius:50%; flex-shrink:0;
    background:linear-gradient(135deg,#F37021,#c2400a);
    display:flex; align-items:center; justify-content:center;
    font-size:.75rem; font-weight:800; color:#fff;
}
.sp-user-name { color:#e2e8f0; font-size:.78rem; font-weight:600; line-height:1.25; }
.sp-user-role { color:rgba(255,255,255,.4); font-size:.65rem; }

.sp-nav { flex:1; overflow-y:auto; padding:8px; scrollbar-width:thin; scrollbar-color:rgba(255,255,255,.1) transparent; }
.sp-section { font-size:.58rem; font-weight:700; color:rgba(255,255,255,.28); text-transform:uppercase; letter-spacing:1.3px; padding:12px 10px 4px; }
.sp-link {
    display:flex; align-items:center; gap:10px;
    padding:8px 10px; border-radius:8px;
    color:rgba(255,255,255,.6); font-size:.8rem; font-weight:500;
    text-decoration:none; transition:all .15s; margin-bottom:1px;
}
.sp-link:hover  { background:rgba(255,255,255,.08); color:#fff; }
.sp-link.active { background:#F37021; color:#fff; box-shadow:0 2px 8px rgba(243,112,33,.45); font-weight:600; }
.sp-link svg    { flex-shrink:0; opacity:.75; }
.sp-link.active svg { opacity:1; }
.sp-dropdown { margin-bottom:1px; }
.sp-dropdown summary { list-style:none; cursor:pointer; }
.sp-dropdown summary::-webkit-details-marker { display:none; }
.sp-dropdown-toggle {
    justify-content:space-between;
    width:100%;
}
.sp-dropdown-label {
    display:flex; align-items:center; gap:10px;
    min-width:0;
}
.sp-dropdown-chevron {
    width:14px; height:14px;
    transition:transform .15s;
    opacity:.65;
}
.sp-dropdown[open] .sp-dropdown-chevron { transform:rotate(180deg); }
.sp-dropdown[open] > summary .sp-link,
.sp-dropdown.active > summary .sp-link {
    background:rgba(255,255,255,.08);
    color:#fff;
}
.sp-dropdown-menu {
    display:grid;
    gap:1px;
    margin:2px 0 8px 28px;
    padding-left:10px;
    border-left:1px solid rgba(255,255,255,.12);
}
.sp-sublink {
    display:flex; align-items:center; gap:8px;
    padding:7px 10px;
    border-radius:7px;
    color:rgba(255,255,255,.56);
    font-size:.76rem; font-weight:500;
    text-decoration:none; transition:all .15s; margin-bottom:1px;
}
.sp-sublink::before {
    content:'';
    width:5px; height:5px; border-radius:50%;
    background:rgba(255,255,255,.25);
    flex-shrink:0;
}
.sp-sublink:hover { background:rgba(255,255,255,.08); color:#fff; }
.sp-sublink.active { background:rgba(243,112,33,.22); color:#fff; font-weight:700; }
.sp-sublink.active::before { background:#F37021; }
.sp-sublink.danger { color:rgba(252,129,129,.9); }
.sp-sublink.danger:hover { background:rgba(239,68,68,.12); color:#fca5a5; }
.sp-sublink.danger.active { background:rgba(239,68,68,.2); color:#fca5a5; }
.sp-sublink.danger.active::before { background:#ef4444; }
.sp-settings-group { margin:1px 0; }
.sp-settings-group > summary { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:6px 8px; border-radius:6px; cursor:pointer; list-style:none; }
.sp-settings-group > summary::-webkit-details-marker { display:none; }
.sp-settings-group-label { color:rgba(100,116,139,.92); font-size:.64rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; transition:color .15s; }
.sp-settings-group-chevron { width:12px; height:12px; flex-shrink:0; color:#a0a9b8; transition:transform .15s; }
.sp-settings-group[open] > summary .sp-settings-group-chevron { transform:rotate(180deg); }
.sp-settings-group > summary:hover .sp-settings-group-label,
.sp-settings-group.active > summary .sp-settings-group-label { color:#F37021; }
.sp-settings-group-menu { display:grid; gap:1px; margin:0 0 4px 4px; padding-left:6px; border-left:1px solid #e5e7eb; }
.sp-settings-group-menu .sp-sublink { padding:6px 8px; font-size:.73rem; }

.sp-footer { flex-shrink:0; padding:8px; border-top:1px solid rgba(255,255,255,.07); }
.sp-logout-btn {
    display:flex; align-items:center; gap:10px; width:100%;
    padding:8px 10px; border-radius:8px;
    background:rgba(239,68,68,.1); color:rgba(252,129,129,.9);
    border:none; cursor:pointer; font-size:.8rem; font-weight:500;
    font-family:'Montserrat',sans-serif; transition:all .15s;
}
.sp-logout-btn:hover { background:rgba(239,68,68,.2); color:#fca5a5; }

/* ── Main wrapper (offset sidebar) ───────────── */
#sp-main {
    margin-left:256px;
    min-height:100vh;
    display:flex; flex-direction:column;
    overflow-x:hidden;
}
#sp-topbar {
    position:sticky; top:0; z-index:10000;
    background:#fff; border-bottom:1px solid #e5e9f0;
    height:58px; padding:0 24px;
    display:flex; align-items:center; justify-content:space-between;
    box-shadow:0 1px 3px rgba(0,0,0,.06);
    flex-shrink:0;
}
.sp-topbar-title { font-size:.95rem; font-weight:700; color:#1e293b; }
.sp-topbar-date  { font-size:.75rem; color:#94a3b8; font-weight:500; }

#sp-content { flex:1; padding:20px 24px; overflow-x:hidden; }

.sp-alert-ok  { background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; padding:10px 14px; border-radius:8px; font-size:.83rem; margin-bottom:16px; }
.sp-alert-err { background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:10px 14px; border-radius:8px; font-size:.83rem; margin-bottom:16px; }
.sp-alert-err ul { margin:4px 0 0 0; padding-left:18px; }

#sp-footer { background:#fff; border-top:1px solid #e5e9f0; padding:10px 24px; text-align:center; font-size:.7rem; color:#94a3b8; flex-shrink:0; }

/* ── Global UI primitives ─────────────────────── */
.badge { display:inline-flex; align-items:center; padding:2px 8px; border-radius:99px; font-size:.68rem; font-weight:600; white-space:nowrap; }
.badge-draft         { background:#f1f5f9; color:#475569; }
.badge-submitted     { background:#dbeafe; color:#1d4ed8; }
.badge-need_revision { background:#fef9c3; color:#92400e; }
.badge-validated     { background:#dcfce7; color:#15803d; }
.badge-locked        { background:#ede9fe; color:#6d28d9; }

.sp-card { background:#fff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.07),0 1px 2px rgba(0,0,0,.05); overflow:hidden; }
.sp-card-head { padding:14px 18px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; }
.sp-card-title { font-size:.875rem; font-weight:700; color:#1e293b; }
.sp-card-body  { padding:18px; }

.btn { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:8px; font-size:.8rem; font-weight:600; font-family:'Montserrat',sans-serif; cursor:pointer; border:none; transition:all .15s; text-decoration:none; }
.btn-primary  { background:#F37021; color:#fff; box-shadow:0 2px 6px rgba(243,112,33,.3); }
.btn-primary:hover  { background:#d45f10; }
.btn-secondary{ background:#f1f5f9; color:#475569; }
.btn-secondary:hover{ background:#e2e8f0; color:#1e293b; }
.btn-dark     { background:#1e293b; color:#fff; }
.btn-dark:hover{ background:#0f172a; }
.btn-success  { background:#16a34a; color:#fff; }
.btn-success:hover{ background:#15803d; }
.btn-sm { padding:5px 10px; font-size:.75rem; border-radius:6px; }

.data-table { width:100%; border-collapse:collapse; font-size:.8rem; }
.data-table thead th { background:#f8fafc; padding:10px 14px; text-align:left; font-weight:700; font-size:.72rem; color:#64748b; text-transform:uppercase; letter-spacing:.4px; white-space:nowrap; border-bottom:1px solid #e5e9f0; }
.data-table tbody td { padding:9px 14px; border-top:1px solid #f1f5f9; color:#334155; vertical-align:middle; }
.data-table tbody tr:hover td { background:#f8fafc; }

.form-control { border:1.5px solid #e2e8f0; border-radius:8px; padding:7px 12px; font-size:.83rem; color:#1e293b; background:#fff; font-family:'Montserrat',sans-serif; outline:none; transition:border-color .2s,box-shadow .2s; }
.form-control:focus { border-color:#F37021; box-shadow:0 0 0 3px rgba(243,112,33,.1); }

/* ── Language switcher dropdown ── */
.sp-lang-dd { position:relative; }
.sp-lang-toggle {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 10px; border-radius:6px; font-size:.73rem; font-weight:700;
    border:1.5px solid #e5e9f0; color:#64748b; background:#f8fafc;
    cursor:pointer; transition:all .15s; line-height:1;
}
.sp-lang-toggle:hover, .sp-lang-dd.open .sp-lang-toggle {
    border-color:#F37021; color:#F37021; background:#fff9f5;
}
.sp-lang-menu {
    position:absolute; right:0; top:calc(100% + 5px);
    background:#fff; border:1.5px solid #e5e9f0; border-radius:8px;
    box-shadow:0 6px 20px rgba(0,0,0,.1); min-width:165px;
    display:none; z-index:9999; overflow:hidden;
}
.sp-lang-dd.open .sp-lang-menu { display:block; }
.sp-lang-menu a {
    display:flex; align-items:center; gap:9px;
    padding:9px 13px; font-size:.78rem; color:#374151;
    text-decoration:none; transition:background .1s;
}
.sp-lang-menu a:hover { background:#fff9f5; color:#F37021; }
.sp-lang-menu a.active { color:#F37021; font-weight:700; background:#fff4ed; }
</style>
<script>
window.SIPEER_I18N = {
    emptyTable:   @json(__('app.no_data')),
    info:         @json(__('app.showing') . ' _START_ – _END_ ' . __('app.of') . ' _TOTAL_ ' . __('app.data')),
    infoEmpty:    @json(__('app.showing') . ' 0 ' . __('app.data')),
    infoFiltered: @json('(' . __('app.showing') . ' _MAX_ ' . __('app.data') . ')'),
    lengthMenu:   @json(__('app.showing') . ' _MENU_ ' . __('app.data')),
    loadingRecords: @json(__('app.dt_loading')),
    paginate: {
        first:    @json(__('app.dt_paginate_first')),
        last:     @json(__('app.dt_paginate_last')),
        next:     @json(__('app.dt_paginate_next')),
        previous: @json(__('app.dt_paginate_previous')),
    },
    search:       @json(__('app.dt_search')),
    zeroRecords:  @json(__('app.dt_zero_records')),
    selectPlaceholder: @json(__('app.select_placeholder')),
    selectCountry:     @json(__('app.select_country')),
    selectTerritory:   @json(__('app.select_territory')),
    validationFailed:  @json(__('app.validation_failed')),
    confirmDeleteTitle:@json(__('app.confirm_delete_title')),
    confirmDeleteText: @json(__('app.confirm_delete_text')),
    confirmTitle:      @json(__('app.confirm_title')),
    confirmText:       @json(__('app.confirm_text')),
    btnYesDelete:      @json(__('app.btn_yes_delete')),
    btnYesContinue:    @json(__('app.btn_yes_continue')),
    btnCancel:         @json(__('app.btn_cancel')),
    confirmBulkDeleteTitle: @json(__('app.confirm_bulk_delete_title')),
    btnYesDeleteAll:   @json(__('app.btn_yes_delete_all')),
    actionIrreversible:@json(__('app.action_irreversible')),
    data:              @json(__('app.data')),
};
</script>
</head>
<body>

<!-- ── SIDEBAR ──────────────────────────────────── -->
<aside id="sp-sidebar">

    <div class="sp-brand">
        <img src="/images/logo-undip.png" alt="UNDIP">
        <div>
            <div class="sp-brand-name">SIPEER</div>
            <div class="sp-brand-sub">{{ __('app.sidebar_subtitle') }}</div>
        </div>
    </div>

    <div class="sp-user">
        <div class="sp-avatar">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
        <div>
            <div class="sp-user-name">{{ Str::limit(Auth::user()->name,24) }}</div>
            <div class="sp-user-role">{{ ucfirst(str_replace('_',' ',Auth::user()->role)) }}{{ Auth::user()->faculty ? ' - '.Auth::user()->faculty->code : '' }}</div>
        </div>
    </div>

    <nav class="sp-nav">
        <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="sp-link {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="2"/></svg>
            {{ __('app.dashboard') }}
        </a>

        <div class="sp-section">{{ __('app.section_data_peer') }}</div>
        <a href="{{ route('peer-records.index','academic') }}" class="sp-link {{ request()->is('peer-records/academic*') ? 'active' : '' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            {{ __('app.nav_academic_peer') }}
        </a>
        <a href="{{ route('peer-records.index','employer') }}" class="sp-link {{ request()->is('peer-records/employer*') ? 'active' : '' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            {{ __('app.nav_employer_peer') }}
        </a>

        <div class="sp-section">{{ __('app.section_reports') }}</div>
        <a href="{{ route('reports.index') }}" class="sp-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            {{ __('app.nav_reporting') }}
        </a>
        @if(Auth::user()->isFaculty() && Auth::user()->faculty_id && \App\Models\SurveyLink::visibleToFaculty((int) Auth::user()->faculty_id)->exists())
        <a href="{{ route('faculty-survey-links.index') }}" class="sp-link {{ request()->routeIs('faculty-survey-links.*') ? 'active' : '' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 010 5.656l-2 2a4 4 0 01-5.656-5.656l1-1m8.656 2.656l1-1a4 4 0 00-5.656-5.656l-2 2a4 4 0 000 5.656"/></svg>
            {{ __('app.nav_survey_links') }}
        </a>
        @endif
        @if(Auth::user()->isAdmin())
        <a href="{{ route('emails.index') }}" class="sp-link {{ request()->routeIs('emails.*') ? 'active' : '' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            {{ __('app.nav_newsletter') }}
        </a>
        @endif

        @if(Auth::user()->isAdmin())
        <div class="sp-section">{{ __('app.section_master_data') }}</div>
        <a href="{{ route('faculties.index') }}" class="sp-link {{ request()->routeIs('faculties.*') ? 'active' : '' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
            {{ __('app.nav_faculty') }}
        </a>
        <a href="{{ route('users.index') }}" class="sp-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            {{ __('app.nav_users') }}
        </a>

        <details class="sp-dropdown {{ request()->routeIs('broad-subjects.*') || request()->routeIs('specific-subjects.*') ? 'active' : '' }}" {{ request()->routeIs('broad-subjects.*') || request()->routeIs('specific-subjects.*') ? 'open' : '' }}>
            <summary>
                <span class="sp-link sp-dropdown-toggle">
                    <span class="sp-dropdown-label">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        {{ __('app.nav_subject') }}
                    </span>
                    <svg class="sp-dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </span>
            </summary>
            <div class="sp-dropdown-menu">
                <a href="{{ route('broad-subjects.index') }}" class="sp-sublink {{ request()->routeIs('broad-subjects.*') ? 'active' : '' }}">{{ __('app.nav_broad_subject') }}</a>
                <a href="{{ route('specific-subjects.index') }}" class="sp-sublink {{ request()->routeIs('specific-subjects.*') ? 'active' : '' }}">{{ __('app.nav_specific_subject') }}</a>
            </div>
        </details>

        <details class="sp-dropdown {{ request()->routeIs('academic-job-titles.*') || request()->routeIs('employer-industries.*') || request()->routeIs('employer-positions.*') ? 'active' : '' }}" {{ request()->routeIs('academic-job-titles.*') || request()->routeIs('employer-industries.*') || request()->routeIs('employer-positions.*') ? 'open' : '' }}>
            <summary>
                <span class="sp-link sp-dropdown-toggle">
                    <span class="sp-dropdown-label">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        {{ __('app.nav_peer_reference') }}
                    </span>
                    <svg class="sp-dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </span>
            </summary>
            <div class="sp-dropdown-menu">
                <a href="{{ route('academic-job-titles.index') }}" class="sp-sublink {{ request()->routeIs('academic-job-titles.*') ? 'active' : '' }}">{{ __('app.nav_academic_job_title') }}</a>
                <a href="{{ route('employer-industries.index') }}" class="sp-sublink {{ request()->routeIs('employer-industries.*') ? 'active' : '' }}">{{ __('app.nav_employer_industry') }}</a>
                <a href="{{ route('employer-positions.index') }}" class="sp-sublink {{ request()->routeIs('employer-positions.*') ? 'active' : '' }}">{{ __('app.nav_employer_position') }}</a>
            </div>
        </details>

        <details class="sp-dropdown {{ request()->routeIs('countries.*') || request()->routeIs('territories.*') ? 'active' : '' }}" {{ request()->routeIs('countries.*') || request()->routeIs('territories.*') ? 'open' : '' }}>
            <summary>
                <span class="sp-link sp-dropdown-toggle">
                    <span class="sp-dropdown-label">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-4.438 7-11a7 7 0 10-14 0c0 6.562 7 11 7 11z"/><circle cx="12" cy="10" r="2.5" stroke-width="2"/></svg>
                        {{ __('app.nav_region') }}
                    </span>
                    <svg class="sp-dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </span>
            </summary>
            <div class="sp-dropdown-menu">
                <a href="{{ route('countries.index') }}" class="sp-sublink {{ request()->routeIs('countries.*') ? 'active' : '' }}">{{ __('app.nav_country') }}</a>
                <a href="{{ route('territories.index') }}" class="sp-sublink {{ request()->routeIs('territories.*') ? 'active' : '' }}">{{ __('app.nav_territory') }}</a>
            </div>
        </details>

        @php
            $settingsActive = request()->routeIs(
                'audit-logs.*', 'import-column-settings.*', 'data-input-settings.*', 'duplicate-settings.*',
                'banned-email-settings.*', 'data-reset.*', 'survey-links.*', 'downloads.*',
                'collection-targets.*', 'newsletter-senders.*', 'newsletter-email-template.*'
            );
            $settingsAdminActive = request()->routeIs('audit-logs.*', 'data-reset.*');
            $settingsEmailActive = request()->routeIs('newsletter-senders.*', 'newsletter-email-template.*', 'duplicate-settings.*', 'banned-email-settings.*');
            $settingsDataActive = request()->routeIs('import-column-settings.*', 'data-input-settings.*', 'downloads.*');
            $settingsCollectionActive = request()->routeIs('survey-links.*', 'collection-targets.*');
        @endphp
        <details class="sp-dropdown {{ $settingsActive ? 'active' : '' }}" {{ $settingsActive ? 'open' : '' }}>
            <summary>
                <span class="sp-link sp-dropdown-toggle">
                    <span class="sp-dropdown-label">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.757.426 1.757 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.757-2.924 1.757-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.757-.426-1.757-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ __('app.nav_settings') }}
                    </span>
                    <svg class="sp-dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </span>
            </summary>
            <div class="sp-dropdown-menu">
                @if(Auth::user()->isSuperAdmin())
                    <details class="sp-settings-group {{ $settingsEmailActive ? 'active' : '' }}" {{ $settingsEmailActive ? 'open' : '' }}>
                        <summary>
                            <span class="sp-settings-group-label">{{ __('app.settings_group_email') }}</span>
                            <svg class="sp-settings-group-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="sp-settings-group-menu">
                            <a href="{{ route('newsletter-senders.index') }}" class="sp-sublink {{ request()->routeIs('newsletter-senders.*') ? 'active' : '' }}">{{ __('sender.title') }}</a>
                            <a href="{{ route('newsletter-email-template.edit') }}" class="sp-sublink {{ request()->routeIs('newsletter-email-template.*') ? 'active' : '' }}">{{ __('newsletter_template.title') }}</a>
                            <a href="{{ route('duplicate-settings.edit') }}" class="sp-sublink {{ request()->routeIs('duplicate-settings.*') ? 'active' : '' }}">{{ __('app.nav_duplicate_settings') }}</a>
                            <a href="{{ route('banned-email-settings.edit') }}" class="sp-sublink {{ request()->routeIs('banned-email-settings.*') ? 'active' : '' }}">{{ __('app.nav_banned_email_settings') }}</a>
                        </div>
                    </details>

                    <details class="sp-settings-group {{ $settingsDataActive ? 'active' : '' }}" {{ $settingsDataActive ? 'open' : '' }}>
                        <summary>
                            <span class="sp-settings-group-label">{{ __('app.settings_group_data') }}</span>
                            <svg class="sp-settings-group-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="sp-settings-group-menu">
                            <a href="{{ route('import-column-settings.edit') }}" class="sp-sublink {{ request()->routeIs('import-column-settings.*') ? 'active' : '' }}">{{ __('app.nav_import_settings') }}</a>
                            <a href="{{ route('data-input-settings.edit') }}" class="sp-sublink {{ request()->routeIs('data-input-settings.*') ? 'active' : '' }}">{{ __('app.nav_data_input_settings') }}</a>
                            <a href="{{ route('downloads.index') }}" class="sp-sublink {{ request()->routeIs('downloads.*') ? 'active' : '' }}">{{ __('app.nav_files_downloads') }}</a>
                        </div>
                    </details>

                    <details class="sp-settings-group {{ $settingsCollectionActive ? 'active' : '' }}" {{ $settingsCollectionActive ? 'open' : '' }}>
                        <summary>
                            <span class="sp-settings-group-label">{{ __('app.settings_group_collection') }}</span>
                            <svg class="sp-settings-group-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="sp-settings-group-menu">
                            <a href="{{ route('survey-links.index') }}" class="sp-sublink {{ request()->routeIs('survey-links.*') ? 'active' : '' }}">{{ __('app.nav_survey_links') }}</a>
                            <a href="{{ route('collection-targets.index') }}" class="sp-sublink {{ request()->routeIs('collection-targets.*') ? 'active' : '' }}">{{ __('app.nav_collection_targets') }}</a>
                        </div>
                    </details>
                @endif

                <details class="sp-settings-group {{ $settingsAdminActive ? 'active' : '' }}" {{ $settingsAdminActive ? 'open' : '' }}>
                    <summary>
                        <span class="sp-settings-group-label">{{ __('app.settings_group_admin') }}</span>
                        <svg class="sp-settings-group-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="sp-settings-group-menu">
                        <a href="{{ route('audit-logs.index') }}" class="sp-sublink {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">{{ __('app.nav_audit_log') }}</a>
                        @if(Auth::user()->isSuperAdmin())
                            <a href="{{ route('data-reset.index') }}" class="sp-sublink danger {{ request()->routeIs('data-reset.*') ? 'active' : '' }}">{{ __('app.nav_reset_data') }}</a>
                        @endif
                    </div>
                </details>
            </div>
        </details>
        @endif
    </nav>

    <div class="sp-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sp-logout-btn">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                {{ __('app.logout') }}
            </button>
        </form>
    </div>
</aside>

<!-- ── MAIN ─────────────────────────────────────── -->
<div id="sp-main">
    <header id="sp-topbar">
        <span class="sp-topbar-title">{{ $title ?? __('app.dashboard') }}</span>
        <div style="display:flex;align-items:center;gap:12px;">
            {{-- Language switcher dropdown --}}
            @php
                $__lp = trim(request()->path(), '/');
                $__lqs = request()->getQueryString() ? '?' . request()->getQueryString() : '';
                $__idUrl = $__lp ? "/id/{$__lp}{$__lqs}" : "/id{$__lqs}";
                $__enUrl = $__lp ? "/en/{$__lp}{$__lqs}" : "/en{$__lqs}";
            @endphp
            <div class="sp-lang-dd" id="spLangDd">
                <button class="sp-lang-toggle" type="button" onclick="document.getElementById('spLangDd').classList.toggle('open')">
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                    {{ strtoupper(app()->getLocale()) }}
                    <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="sp-lang-menu">
                    <a href="{{ $__idUrl }}" class="{{ app()->getLocale() === 'id' ? 'active' : '' }}">🇮🇩 Bahasa Indonesia</a>
                    <a href="{{ $__enUrl }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">🇬🇧 English</a>
                </div>
            </div>
            <span class="sp-topbar-date">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </header>

    <main id="sp-content">
        {{ $slot }}
    </main>

    <footer id="sp-footer">
        {{ __('app.footer_copyright', ['year' => date('Y')]) }}
    </footer>
</div>

@auth
    @php
        $downloadPopupItems = \App\Http\Controllers\DownloadController::unseenPopupDownloadsForUser(Auth::user());
        $downloadPopupPayload = $downloadPopupItems->map(fn($download) => [
            'id' => $download->id,
            'title' => $download->title,
            'description' => $download->description,
            'file' => $download->original_filename,
            'size' => $download->formatted_size,
            'thumbnail' => $download->has_thumbnail ? route('downloads.thumbnail', $download) : null,
            'download' => route('downloads.download', $download),
        ])->values();
    @endphp
@endauth

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
var _i18n = window.SIPEER_I18N || {};

function swalDelete(form, text) {
    Swal.fire({
        title: _i18n.confirmDeleteTitle || 'Konfirmasi Hapus',
        text: text || _i18n.confirmDeleteText || 'Item ini akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: _i18n.btnYesDelete || 'Ya, hapus',
        cancelButtonText: _i18n.btnCancel || 'Batal',
        reverseButtons: true
    }).then(r => { if (r.isConfirmed) form.submit(); });
}

function swalConfirm(form, title, text, btnText, btnColor) {
    Swal.fire({
        title: title || _i18n.confirmTitle || 'Konfirmasi',
        text: text || _i18n.confirmText || 'Apakah Anda yakin?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: btnColor || '#F37021',
        cancelButtonColor: '#6b7280',
        confirmButtonText: btnText || _i18n.btnYesContinue || 'Ya, lanjutkan',
        cancelButtonText: _i18n.btnCancel || 'Batal',
        reverseButtons: true
    }).then(r => { if (r.isConfirmed) form.submit(); });
}

@auth
@if(Auth::user()->shouldShowPasswordUpdatePrompt() && !request()->routeIs('profile.edit'))
(function () {
    var storageKey = 'sipeer_password_prompt_seen_{{ Auth::id() }}';
    if (sessionStorage.getItem(storageKey) === '1') return;

    var dontShowPromptAgain = false;

    function showPasswordPrompt() {
        sessionStorage.setItem(storageKey, '1');
        dontShowPromptAgain = false;
        Swal.fire({
            icon: 'info',
            title: @json(__('auth.password_prompt_title')),
            html: @json('<p>' . e(__('auth.password_prompt_text')) . '</p>') +
                '<label class="pw-prompt-checkbox-row">' +
                    '<input type="checkbox" id="pw-prompt-dontshow">' +
                    '<span>' + @json(__('auth.password_prompt_disable')) + '</span>' +
                '</label>',
            showCancelButton: true,
            confirmButtonColor: '#F37021',
            cancelButtonColor: 'transparent',
            confirmButtonText: @json(__('auth.password_prompt_update_now')),
            cancelButtonText: @json(__('auth.password_prompt_later')),
            reverseButtons: true,
            customClass: {
                confirmButton: 'pw-prompt-confirm-btn',
                cancelButton: 'pw-prompt-cancel-btn'
            },
            didOpen: function (popup) {
                popup.querySelector('#pw-prompt-dontshow')?.addEventListener('change', function (e) {
                    dontShowPromptAgain = e.target.checked;
                });
            }
        }).then(function (result) {
            if (dontShowPromptAgain) {
                fetch(@json(route('profile.password-prompt.dismiss')), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
            }
            if (result.isConfirmed) {
                window.location.href = @json(route('profile.edit') . '#update_password');
            }
        });
    }

    window.addEventListener('sipeer:ready', showPasswordPrompt, { once: true });
    setTimeout(showPasswordPrompt, 900);
})();
@endif
@endauth

@auth
@if(isset($downloadPopupPayload) && $downloadPopupPayload->isNotEmpty())
(function () {
    var items = @json($downloadPopupPayload);
    var storageKey = 'sipeer_download_popup_seen_' + items.map(function (item) { return item.id; }).join('_');
    if (sessionStorage.getItem(storageKey) === '1') return;

    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function (char) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[char];
        });
    }

    function renderItem(item) {
        var thumb = item.thumbnail
            ? '<img src="' + escapeHtml(item.thumbnail) + '" alt="" style="width:88px;height:66px;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb;flex:none;">'
            : '<div style="width:88px;height:66px;border-radius:8px;border:1px dashed #d1d5db;background:#f9fafb;color:#9ca3af;font-size:11px;display:flex;align-items:center;justify-content:center;flex:none;">File</div>';
        return '<div style="display:flex;gap:12px;text-align:left;padding:10px 0;border-bottom:1px solid #f1f5f9;">'
            + thumb
            + '<div style="min-width:0;flex:1;">'
            + '<div style="font-weight:700;color:#111827;font-size:14px;">' + escapeHtml(item.title) + '</div>'
            + '<div style="color:#64748b;font-size:12px;margin-top:2px;">' + escapeHtml(item.description || item.file) + '</div>'
            + '<div style="color:#94a3b8;font-size:11px;margin-top:5px;">' + escapeHtml(item.file) + ' · ' + escapeHtml(item.size) + '</div>'
            + '<a href="' + escapeHtml(item.download) + '" style="display:inline-flex;margin-top:8px;color:#F37021;font-size:12px;font-weight:700;">{{ __('admin.downloads') }}</a>'
            + '</div></div>';
    }

    function markSeen() {
        sessionStorage.setItem(storageKey, '1');
        fetch(@json(route('downloads.popup-seen')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token()),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ download_ids: items.map(function (item) { return item.id; }) })
        }).catch(function () {});
    }

    function showDownloadPopup() {
        Swal.fire({
            icon: 'info',
            title: @json(__('admin.download_popup_title')),
            html: '<div style="max-height:360px;overflow:auto;">' + items.map(renderItem).join('') + '</div>',
            confirmButtonColor: '#F37021',
            confirmButtonText: @json(__('admin.download_popup_confirm')),
            width: 680,
            willClose: markSeen
        });
    }

    window.addEventListener('sipeer:ready', showDownloadPopup, { once: true });
    setTimeout(showDownloadPopup, {{ Auth::user()->shouldShowPasswordUpdatePrompt() && !request()->routeIs('profile.edit') ? 2200 : 900 }});
})();
@endif
@endauth

@if(session('success') || session('error') || $errors->any())
(function () {
    var _flashFired = false;
    function _showFlash() {
        if (_flashFired) return;
        _flashFired = true;
        @if(session('success'))
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 3500, timerProgressBar: true });
        @endif
        @if(session('error'))
        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: @json(session('error')), showConfirmButton: false, timer: 4500, timerProgressBar: true });
        @endif
        @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: _i18n.validationFailed || 'Validasi Gagal',
            html: {!! json_encode('<ul class="swal-validation-list"><li>' . implode('</li><li>', $errors->all()) . '</li></ul>') !!},
            confirmButtonColor: '#F37021',
            customClass: {
                popup: 'swal-validation-popup',
                title: 'swal-validation-title',
                htmlContainer: 'swal-validation-html',
                confirmButton: 'swal-validation-button'
            }
        });
        @endif
    }
    window.addEventListener('sipeer:ready', _showFlash, { once: true });
    setTimeout(_showFlash, 800);
})();
@endif

// Close language dropdown on outside click
document.addEventListener('click', function(e) {
    var dd = document.getElementById('spLangDd');
    if (dd && !dd.contains(e.target)) dd.classList.remove('open');
});
</script>
</body>
</html>
