<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('app.dashboard') }} - SIPEER UNDIP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/bootstrap5.scss', 'resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Montserrat', sans-serif; }
        .bg-sipeer { background-color: #F37021; }
        .text-sipeer { color: #F37021; }
        .border-sipeer { border-color: #F37021; }
        .hover\:bg-sipeer-dark:hover { background-color: #d45f10; }
        .btn-sipeer { background-color: #F37021; color: white; padding: 0.5rem 1rem; border-radius: 0.375rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.375rem; }
        .btn-sipeer:hover { background-color: #d45f10; }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.5rem 0.75rem; border-radius: 0.375rem; color: #374151; font-size: 0.875rem; font-weight: 500; text-decoration: none; transition: all 0.15s; }
        .sidebar-link:hover, .sidebar-link.active { background-color: #fff7f0; color: #F37021; }
        .sidebar-link.active { font-weight: 600; }
        .sidebar-dropdown { margin: 0; }
        .sidebar-dropdown summary { list-style:none; cursor:pointer; }
        .sidebar-dropdown summary::-webkit-details-marker { display:none; }
        .sidebar-dropdown-toggle { justify-content:space-between; width:100%; }
        .sidebar-dropdown-label { display:flex; align-items:center; gap:.75rem; min-width:0; }
        .sidebar-dropdown-chevron { width:14px; height:14px; flex-shrink:0; color:#94a3b8; transition:transform .15s; }
        .sidebar-dropdown[open] .sidebar-dropdown-chevron { transform:rotate(180deg); }
        .sidebar-dropdown[open] > summary .sidebar-link,
        .sidebar-dropdown.active > summary .sidebar-link { background:#fff7f0; color:#F37021; font-weight:600; }
        .sidebar-dropdown-menu { display:grid; gap:1px; margin:0.15rem 0 0.55rem 2rem; padding-left:.65rem; border-left:1px solid #e5e7eb; }
        .sidebar-sublink { display:flex; align-items:center; gap:.5rem; padding:.45rem .6rem; border-radius:.375rem; color:#6b7280; font-size:.8rem; font-weight:500; text-decoration:none; transition:all .15s; }
        .sidebar-sublink::before { content:''; width:5px; height:5px; border-radius:9999px; background:#d1d5db; flex-shrink:0; }
        .sidebar-sublink:hover, .sidebar-sublink.active { background:#fff7f0; color:#F37021; }
        .sidebar-sublink.active { font-weight:700; }
        .sidebar-sublink.active::before { background:#F37021; }
        .sidebar-sublink.danger { color:#dc2626; }
        .sidebar-sublink.danger:hover, .sidebar-sublink.danger.active { background:#fef2f2; color:#dc2626; }
        .sidebar-sublink.danger.active::before { background:#dc2626; }
        .sidebar-brand { background-color: #F37021; padding: 0.875rem 1rem; display: flex; align-items: center; gap: 0.75rem; min-height: 5.25rem; transition: all 0.25s; }
        .sidebar-brand-logo { width: 46px; height: 46px; object-fit: contain; flex-shrink: 0; }
        .sidebar-brand-text { min-width: 0; color: #fff; line-height: 1.15; overflow: hidden; flex: 1; transition: opacity 0.15s, width 0.25s; }
        .sidebar-brand-title { font-size: 1rem; font-weight: 800; letter-spacing: 0; margin-bottom: 0.2rem; white-space: nowrap; }
        .sidebar-brand-subtitle { font-size: 0.72rem; font-weight: 500; color: rgba(255,255,255,.86); line-height: 1.25; white-space: pre-line; overflow-wrap: anywhere; }
        .badge-draft { background: #e5e7eb; color: #374151; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        .badge-submitted { background: #dbeafe; color: #1d4ed8; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        .badge-need_revision { background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        .badge-validated { background: #dcfce7; color: #15803d; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        .badge-locked { background: #f3e8ff; color: #7e22ce; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        /* ── Sidebar logout ── */
        .sidebar-link-logout { display:flex; align-items:center; gap:.75rem; padding:.5rem .75rem; border-radius:.375rem; font-size:.875rem; font-weight:600; color:#ef4444; background:none; border:none; cursor:pointer; width:100%; transition:all .15s; }
        .sidebar-link-logout:hover { background:#fef2f2; color:#dc2626; }
        /* ── Nav user dropdown ── */
        .nav-user-btn { display:flex; align-items:center; gap:10px; background:none; border:none; cursor:pointer; padding:5px 10px 5px 5px; border-radius:10px; transition:background .15s; }
        .nav-user-btn:hover { background:#f8fafc; }
        .nav-user-avatar { width:36px; height:36px; border-radius:50%; background:#F37021; color:#fff; font-size:.82rem; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0; letter-spacing:0; }
        .nav-user-info { text-align:left; line-height:1.25; }
        .nav-user-name { font-size:.85rem; font-weight:700; color:#1e293b; white-space:nowrap; max-width:180px; overflow:hidden; text-overflow:ellipsis; }
        .nav-user-role { font-size:.7rem; color:#64748b; white-space:nowrap; }
        .nav-dropdown-wrap { position:relative; }
        .nav-dropdown-menu {
            position:absolute; right:0; top:calc(100% + 6px); width:224px;
            background:#fff; border:1px solid #e5e9f0; border-radius:12px;
            box-shadow:0 8px 24px rgba(15,23,42,.13); overflow:hidden; z-index:200;
            opacity:0; transform:translateY(-6px) scale(.97);
            transition:opacity .15s, transform .15s; pointer-events:none;
        }
        .nav-dropdown-menu.open { opacity:1; transform:translateY(0) scale(1); pointer-events:auto; }
        .nav-dropdown-hd { padding:12px 16px; border-bottom:1px solid #f1f5f9; }
        .nav-dropdown-hd-name { font-size:.85rem; font-weight:700; color:#1e293b; }
        .nav-dropdown-hd-role { font-size:.72rem; color:#F37021; font-weight:600; margin-top:2px; }
        .nav-dd-item { display:flex; align-items:center; gap:10px; padding:10px 16px; font-size:.83rem; font-weight:600; color:#374151; text-decoration:none; transition:background .12s; width:100%; background:none; border:none; cursor:pointer; text-align:left; }
        .nav-dd-item:hover { background:#f8fafc; color:#1e293b; }
        .nav-dd-item svg { width:15px; height:15px; flex-shrink:0; color:#94a3b8; }
        .nav-dd-item:hover svg { color:#F37021; }
        .nav-dd-div { height:1px; background:#f1f5f9; margin:3px 0; }
        .nav-dd-item.danger { color:#ef4444; }
        .nav-dd-item.danger svg { color:#fca5a5; }
        .nav-dd-item.danger:hover { background:#fef2f2; color:#dc2626; }
        .nav-dd-item.danger:hover svg { color:#ef4444; }

        /* ── Sidebar collapse toggle button ── */
        .sidebar-toggle-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 30px; height: 30px; border: 1px solid #e5e9f0; border-radius: 7px;
            background: #fff; color: #64748b; cursor: pointer; flex-shrink: 0;
            transition: all .15s;
        }
        .sidebar-toggle-btn:hover { border-color: #F37021; color: #F37021; background: #fff9f5; }
        .sidebar-toggle-btn svg { width: 16px; height: 16px; transition: transform .25s; }

        /* ── Language switcher dropdown ── */
        .lang-dd { position:relative; }
        .lang-toggle {
            display:inline-flex; align-items:center; gap:5px;
            padding:4px 10px; border-radius:6px; font-size:.73rem; font-weight:700;
            border:1.5px solid #e5e9f0; color:#64748b; background:#f8fafc;
            cursor:pointer; transition:all .15s; line-height:1;
        }
        .lang-toggle:hover, .lang-dd.open .lang-toggle {
            border-color:#F37021; color:#F37021; background:#fff9f5;
        }
        .lang-menu {
            position:absolute; right:0; top:calc(100% + 5px);
            background:#fff; border:1.5px solid #e5e9f0; border-radius:8px;
            box-shadow:0 6px 20px rgba(0,0,0,.1); min-width:165px;
            display:none; z-index:9999; overflow:hidden;
        }
        .lang-dd.open .lang-menu { display:block; }
        .lang-menu a {
            display:flex; align-items:center; gap:9px;
            padding:9px 13px; font-size:.78rem; color:#374151;
            text-decoration:none; transition:background .1s;
        }
        .lang-menu a:hover { background:#fff9f5; color:#F37021; }
        .lang-menu a.active { color:#F37021; font-weight:700; background:#fff4ed; }

        /* ── Sidebar collapsed state ── */
        #sidebarAside { transition: width 0.25s ease, transform 0.25s ease; overflow: hidden; }
        #sidebarAside.sidebar-collapsed { width: 64px !important; }
        .sidebar-mobile-backdrop { display: none; }

        /* Hide text labels */
        #sidebarAside.sidebar-collapsed .sl-txt { display: none; }
        /* Hide section group labels */
        #sidebarAside.sidebar-collapsed .sidebar-section-label { display: none; }
        /* Hide dropdown arrow */
        #sidebarAside.sidebar-collapsed .sidebar-dropdown-chevron { display: none; }
        /* Collapse dropdown menus */
        #sidebarAside.sidebar-collapsed details.sidebar-dropdown[open] > .sidebar-dropdown-menu { display: none; }
        /* Center icons in links */
        #sidebarAside.sidebar-collapsed .sidebar-link { justify-content: center; padding: 0.5rem; gap: 0; }
        #sidebarAside.sidebar-collapsed .sidebar-link-logout { justify-content: center; padding: 0.5rem; gap: 0; }
        #sidebarAside.sidebar-collapsed .sidebar-dropdown-label { justify-content: center; gap: 0; }
        /* Brand area: hide text, center logo */
        #sidebarAside.sidebar-collapsed .sidebar-brand { justify-content: center; gap: 0; padding: 0.875rem 0; }
        #sidebarAside.sidebar-collapsed .sidebar-brand-text { display: none; }
        /* Tooltip on hover when collapsed */
        #sidebarAside.sidebar-collapsed .sidebar-link[data-tip],
        #sidebarAside.sidebar-collapsed .sidebar-dropdown > summary[data-tip] { position: relative; }
        #sidebarAside.sidebar-collapsed .sidebar-link[data-tip]:hover::after,
        #sidebarAside.sidebar-collapsed .sidebar-dropdown > summary[data-tip]:hover::after {
            content: attr(data-tip);
            position: absolute; left: calc(100% + 8px); top: 50%; transform: translateY(-50%);
            background: #1e293b; color: #fff; font-size: .72rem; font-weight: 700;
            padding: 4px 10px; border-radius: 6px; white-space: nowrap; z-index: 999;
            pointer-events: none; box-shadow: 0 2px 8px rgba(0,0,0,.18);
        }

        @media (max-width: 767px) {
            body.sidebar-mobile-open { overflow: hidden; }
            #sidebarAside {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 50;
                width: min(17rem, 86vw) !important;
                max-width: 86vw;
                transform: translateX(-100%);
                box-shadow: 12px 0 30px rgba(15,23,42,.18);
            }
            #sidebarAside.sidebar-collapsed { width: min(17rem, 86vw) !important; }
            #sidebarAside.sidebar-collapsed .sl-txt,
            #sidebarAside.sidebar-collapsed .sidebar-section-label,
            #sidebarAside.sidebar-collapsed .sidebar-brand-text { display: block; }
            #sidebarAside.sidebar-collapsed .sidebar-dropdown-chevron { display: block; }
            #sidebarAside.sidebar-collapsed details.sidebar-dropdown[open] > .sidebar-dropdown-menu { display: grid; }
            #sidebarAside.sidebar-collapsed .sidebar-link,
            #sidebarAside.sidebar-collapsed .sidebar-link-logout { justify-content: flex-start; padding: 0.5rem 0.75rem; gap: 0.75rem; }
            #sidebarAside.sidebar-collapsed .sidebar-dropdown-label { justify-content: flex-start; gap: 0.75rem; }
            #sidebarAside.sidebar-collapsed .sidebar-brand { justify-content: flex-start; gap: 0.75rem; padding: 0.875rem 1rem; }
            body.sidebar-mobile-open #sidebarAside { transform: translateX(0); }
            .sidebar-mobile-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 40;
                background: rgba(15,23,42,.42);
                opacity: 0;
                pointer-events: none;
                transition: opacity .2s ease;
            }
            body.sidebar-mobile-open .sidebar-mobile-backdrop {
                opacity: 1;
                pointer-events: auto;
            }
            .nav-user-info { display: none; }
            .nav-user-btn { padding: 4px; gap: 6px; }
            .nav-dropdown-menu {
                position: fixed;
                top: 3.4rem;
                right: .75rem;
                width: min(17rem, calc(100vw - 1.5rem));
            }
        }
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
<body class="bg-gray-50 text-gray-800">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebarAside" class="sticky top-0 h-screen w-64 bg-white border-r border-gray-200 flex flex-col flex-shrink-0">
        <!-- Logo -->
        <div class="sidebar-brand">
            <img src="/images/logo-undip.png" alt="UNDIP" class="sidebar-brand-logo">
            <div class="sidebar-brand-text">
                <div class="sidebar-brand-title">SIPEER</div>
                <div class="sidebar-brand-subtitle">{{ __('app.sidebar_subtitle') }}</div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto overflow-x-hidden">
            <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               data-tip="{{ __('app.dashboard') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="sl-txt">{{ __('app.dashboard') }}</span>
            </a>

            <div class="pt-2 pb-1 sidebar-section-label">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-2">{{ __('app.section_data_peer') }}</div>
            </div>
            <a href="{{ route('peer-records.index', 'academic') }}"
               class="sidebar-link {{ request()->is('peer-records/academic*') ? 'active' : '' }}"
               data-tip="{{ __('app.nav_academic_peer') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span class="sl-txt">{{ __('app.nav_academic_peer') }}</span>
            </a>
            <a href="{{ route('peer-records.index', 'employer') }}"
               class="sidebar-link {{ request()->is('peer-records/employer*') ? 'active' : '' }}"
               data-tip="{{ __('app.nav_employer_peer') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span class="sl-txt">{{ __('app.nav_employer_peer') }}</span>
            </a>

            @if(Auth::user()->isFaculty() && Auth::user()->faculty_id)
            <div class="pt-2 pb-1 sidebar-section-label">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-2">{{ __('app.section_downloads') }}</div>
            </div>
            <a href="{{ route('faculty-downloads.index', Auth::user()->faculty_id) }}"
               class="sidebar-link {{ request()->routeIs('faculty-downloads.*') ? 'active' : '' }}"
               data-tip="{{ __('app.nav_download_area') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span class="sl-txt">{{ __('app.nav_download_area') }}</span>
            </a>
            @if(\App\Models\SurveyLink::visibleToFaculty((int) Auth::user()->faculty_id)->exists())
            <a href="{{ route('faculty-survey-links.index') }}"
               class="sidebar-link {{ request()->routeIs('faculty-survey-links.*') ? 'active' : '' }}"
               data-tip="{{ __('app.nav_survey_links') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 010 5.656l-2 2a4 4 0 01-5.656-5.656l1-1m8.656 2.656l1-1a4 4 0 00-5.656-5.656l-2 2a4 4 0 000 5.656"/>
                </svg>
                <span class="sl-txt">{{ __('app.nav_survey_links') }}</span>
            </a>
            @endif
            @endif

            <div class="pt-2 pb-1 sidebar-section-label">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-2">{{ __('app.section_reports') }}</div>
            </div>
            <a href="{{ route('reports.index') }}"
               class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
               data-tip="{{ __('app.nav_reporting') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span class="sl-txt">{{ __('app.nav_reporting') }}</span>
            </a>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('emails.index') }}"
               class="sidebar-link {{ request()->routeIs('emails.*') ? 'active' : '' }}"
               data-tip="{{ __('app.nav_newsletter') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span class="sl-txt">{{ __('app.nav_newsletter') }}</span>
            </a>
            @endif

            @if(Auth::user()->isAdmin())
            <div class="pt-2 pb-1 sidebar-section-label">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-2">{{ __('app.section_master_data') }}</div>
            </div>
            <a href="{{ route('faculties.index') }}"
               class="sidebar-link {{ request()->routeIs('faculties.*') ? 'active' : '' }}"
               data-tip="{{ __('app.nav_faculty') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                <span class="sl-txt">{{ __('app.nav_faculty') }}</span>
            </a>
            <a href="{{ route('users.index') }}"
               class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
               data-tip="{{ __('app.nav_users') }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span class="sl-txt">{{ __('app.nav_users') }}</span>
            </a>

            <details class="sidebar-dropdown {{ request()->routeIs('broad-subjects.*') || request()->routeIs('specific-subjects.*') ? 'active' : '' }}" {{ request()->routeIs('broad-subjects.*') || request()->routeIs('specific-subjects.*') ? 'open' : '' }}>
                <summary data-tip="{{ __('app.nav_subject') }}">
                    <span class="sidebar-link sidebar-dropdown-toggle">
                        <span class="sidebar-dropdown-label">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <span class="sl-txt">{{ __('app.nav_subject') }}</span>
                        </span>
                        <svg class="sidebar-dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </summary>
                <div class="sidebar-dropdown-menu">
                    <a href="{{ route('broad-subjects.index') }}" class="sidebar-sublink {{ request()->routeIs('broad-subjects.*') ? 'active' : '' }}">{{ __('app.nav_broad_subject') }}</a>
                    <a href="{{ route('specific-subjects.index') }}" class="sidebar-sublink {{ request()->routeIs('specific-subjects.*') ? 'active' : '' }}">{{ __('app.nav_specific_subject') }}</a>
                </div>
            </details>

            <details class="sidebar-dropdown {{ request()->routeIs('academic-job-titles.*') || request()->routeIs('employer-industries.*') || request()->routeIs('employer-positions.*') ? 'active' : '' }}" {{ request()->routeIs('academic-job-titles.*') || request()->routeIs('employer-industries.*') || request()->routeIs('employer-positions.*') ? 'open' : '' }}>
                <summary data-tip="{{ __('app.nav_peer_reference') }}">
                    <span class="sidebar-link sidebar-dropdown-toggle">
                        <span class="sidebar-dropdown-label">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                            <span class="sl-txt">{{ __('app.nav_peer_reference') }}</span>
                        </span>
                        <svg class="sidebar-dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </summary>
                <div class="sidebar-dropdown-menu">
                    <a href="{{ route('academic-job-titles.index') }}" class="sidebar-sublink {{ request()->routeIs('academic-job-titles.*') ? 'active' : '' }}">{{ __('app.nav_academic_job_title') }}</a>
                    <a href="{{ route('employer-industries.index') }}" class="sidebar-sublink {{ request()->routeIs('employer-industries.*') ? 'active' : '' }}">{{ __('app.nav_employer_industry') }}</a>
                    <a href="{{ route('employer-positions.index') }}" class="sidebar-sublink {{ request()->routeIs('employer-positions.*') ? 'active' : '' }}">{{ __('app.nav_employer_position') }}</a>
                </div>
            </details>

            <details class="sidebar-dropdown {{ request()->routeIs('countries.*') || request()->routeIs('territories.*') ? 'active' : '' }}" {{ request()->routeIs('countries.*') || request()->routeIs('territories.*') ? 'open' : '' }}>
                <summary data-tip="{{ __('app.nav_region') }}">
                    <span class="sidebar-link sidebar-dropdown-toggle">
                        <span class="sidebar-dropdown-label">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-4.438 7-11a7 7 0 10-14 0c0 6.562 7 11 7 11z"/><circle cx="12" cy="10" r="2.5" stroke-width="2"/></svg>
                            <span class="sl-txt">{{ __('app.nav_region') }}</span>
                        </span>
                        <svg class="sidebar-dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </summary>
                <div class="sidebar-dropdown-menu">
                    <a href="{{ route('countries.index') }}" class="sidebar-sublink {{ request()->routeIs('countries.*') ? 'active' : '' }}">{{ __('app.nav_country') }}</a>
                    <a href="{{ route('territories.index') }}" class="sidebar-sublink {{ request()->routeIs('territories.*') ? 'active' : '' }}">{{ __('app.nav_territory') }}</a>
                </div>
            </details>

            <details class="sidebar-dropdown {{ request()->routeIs('audit-logs.*') || request()->routeIs('import-column-settings.*') || request()->routeIs('data-input-settings.*') || request()->routeIs('data-reset.*') || request()->routeIs('survey-links.*') || request()->routeIs('downloads.*') || request()->routeIs('collection-targets.*') || request()->routeIs('newsletter-senders.*') || request()->routeIs('newsletter-email-template.*') ? 'active' : '' }}" {{ request()->routeIs('audit-logs.*') || request()->routeIs('import-column-settings.*') || request()->routeIs('data-input-settings.*') || request()->routeIs('data-reset.*') || request()->routeIs('survey-links.*') || request()->routeIs('downloads.*') || request()->routeIs('collection-targets.*') || request()->routeIs('newsletter-senders.*') || request()->routeIs('newsletter-email-template.*') ? 'open' : '' }}>
                <summary data-tip="{{ __('app.nav_settings') }}">
                    <span class="sidebar-link sidebar-dropdown-toggle">
                        <span class="sidebar-dropdown-label">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.757.426 1.757 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.757-2.924 1.757-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.757-.426-1.757-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="sl-txt">{{ __('app.nav_settings') }}</span>
                        </span>
                        <svg class="sidebar-dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </summary>
                <div class="sidebar-dropdown-menu">
                    <a href="{{ route('audit-logs.index') }}" class="sidebar-sublink {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">{{ __('app.nav_audit_log') }}</a>
                    @if(Auth::user()->isSuperAdmin())
                    <a href="{{ route('newsletter-senders.index') }}" class="sidebar-sublink {{ request()->routeIs('newsletter-senders.*') ? 'active' : '' }}">{{ __('sender.title') }}</a>
                    <a href="{{ route('newsletter-email-template.edit') }}" class="sidebar-sublink {{ request()->routeIs('newsletter-email-template.*') ? 'active' : '' }}">{{ __('newsletter_template.title') }}</a>
                    <a href="{{ route('import-column-settings.edit') }}" class="sidebar-sublink {{ request()->routeIs('import-column-settings.*') ? 'active' : '' }}">{{ __('app.nav_import_settings') }}</a>
                    <a href="{{ route('data-input-settings.edit') }}" class="sidebar-sublink {{ request()->routeIs('data-input-settings.*') ? 'active' : '' }}">{{ __('app.nav_data_input_settings') }}</a>
                    <a href="{{ route('duplicate-settings.edit') }}" class="sidebar-sublink {{ request()->routeIs('duplicate-settings.*') ? 'active' : '' }}">{{ __('app.nav_duplicate_settings') }}</a>
                    <a href="{{ route('banned-email-settings.edit') }}" class="sidebar-sublink {{ request()->routeIs('banned-email-settings.*') ? 'active' : '' }}">{{ __('app.nav_banned_email_settings') }}</a>
                    <a href="{{ route('survey-links.index') }}" class="sidebar-sublink {{ request()->routeIs('survey-links.*') ? 'active' : '' }}">{{ __('app.nav_survey_links') }}</a>
                    <a href="{{ route('downloads.index') }}" class="sidebar-sublink {{ request()->routeIs('downloads.*') ? 'active' : '' }}">{{ __('app.nav_files_downloads') }}</a>
                    <a href="{{ route('collection-targets.index') }}" class="sidebar-sublink {{ request()->routeIs('collection-targets.*') ? 'active' : '' }}">{{ __('app.nav_collection_targets') }}</a>
                    <a href="{{ route('data-reset.index') }}" class="sidebar-sublink danger {{ request()->routeIs('data-reset.*') ? 'active' : '' }}">{{ __('app.nav_reset_data') }}</a>
                    @endif
                </div>
            </details>
            @endif
        </nav>

        <!-- Logout -->
        <div class="px-3 py-3 border-t border-gray-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link-logout" data-tip="{{ __('app.logout') }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width:16px;height:16px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="sl-txt">{{ __('app.logout') }}</span>
                </button>
            </form>
        </div>
    </aside>
    <button type="button" id="sidebarMobileBackdrop" class="sidebar-mobile-backdrop" onclick="closeMobileSidebar()" aria-label="Close sidebar"></button>

    <!-- Main Content -->
    <div class="min-h-screen flex-1 flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="sticky top-0 z-20 bg-white border-b border-gray-200 px-3 sm:px-4 py-2 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <button type="button" id="sidebarToggleBtn" class="sidebar-toggle-btn" onclick="toggleSidebar()" title="Toggle sidebar">
                    <svg id="sidebarToggleIcon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                </button>
                <h1 class="text-base sm:text-lg font-bold text-gray-800 truncate">{{ $title ?? __('app.dashboard') }}</h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                {{-- Language switcher dropdown --}}
                @php
                    $__lp = trim(request()->path(), '/');
                    $__lqs = request()->getQueryString() ? '?' . request()->getQueryString() : '';
                    $__idUrl = $__lp ? "/id/{$__lp}{$__lqs}" : "/id{$__lqs}";
                    $__enUrl = $__lp ? "/en/{$__lp}{$__lqs}" : "/en{$__lqs}";
                @endphp
                <div class="lang-dd" id="langDd">
                    <button class="lang-toggle" type="button" onclick="document.getElementById('langDd').classList.toggle('open')">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                        {{ strtoupper(app()->getLocale()) }}
                        <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="lang-menu">
                        <a href="{{ $__idUrl }}" class="{{ app()->getLocale() === 'id' ? 'active' : '' }}">🇮🇩 Bahasa Indonesia</a>
                        <a href="{{ $__enUrl }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">🇬🇧 English</a>
                    </div>
                </div>

                {{-- User dropdown --}}
                <div class="nav-dropdown-wrap" id="navUserWrap">
                    <button class="nav-user-btn" onclick="navDropdownToggle()" type="button">
                        <div class="nav-user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <div class="nav-user-info">
                            <div class="nav-user-name">{{ Auth::user()->name }}</div>
                            <div class="nav-user-role">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}{{ Auth::user()->faculty ? ' · ' . Auth::user()->faculty->code : '' }}</div>
                        </div>
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="width:14px;height:14px;color:#94a3b8;flex-shrink:0;transition:transform .2s;" id="navChevron"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div class="nav-dropdown-menu" id="navDropdownMenu">
                        <div class="nav-dropdown-hd">
                            <div class="nav-dropdown-hd-name">{{ Auth::user()->name }}</div>
                            <div class="nav-dropdown-hd-role">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}{{ Auth::user()->faculty ? ' · ' . Auth::user()->faculty->code : '' }}</div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="nav-dd-item">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ __('app.my_profile') }}
                        </a>
                        <a href="{{ route('profile.edit') }}#update_password" class="nav-dd-item">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            {{ __('app.change_password') }}
                        </a>
                        <div class="nav-dd-div"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-dd-item danger">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                {{ __('app.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-4 sm:p-6 min-w-0">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 px-6 py-2 text-center text-xs text-gray-500">
            {{ __('app.footer_copyright', ['year' => date('Y')]) }}
        </footer>
    </div>
</div>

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

// ── Nav user dropdown ──────────────────────────────────
function navDropdownToggle() {
    var menu    = document.getElementById('navDropdownMenu');
    var chevron = document.getElementById('navChevron');
    var open    = menu.classList.toggle('open');
    chevron.style.transform = open ? 'rotate(180deg)' : '';
}
document.addEventListener('click', function(e) {
    var wrap = document.getElementById('navUserWrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('navDropdownMenu').classList.remove('open');
        document.getElementById('navChevron').style.transform = '';
    }
});

// ── Sidebar collapse ───────────────────────────────────
var SIDEBAR_KEY = 'sipeer_sidebar_collapsed';

function toggleSidebar() {
    var aside = document.getElementById('sidebarAside');
    var icon  = document.getElementById('sidebarToggleIcon');
    if (window.matchMedia('(max-width: 767px)').matches) {
        document.body.classList.toggle('sidebar-mobile-open');
        return;
    }
    var collapsed = aside.classList.toggle('sidebar-collapsed');
    localStorage.setItem(SIDEBAR_KEY, collapsed ? '1' : '0');
    icon.style.transform = collapsed ? 'scaleX(-1)' : '';
}

function closeMobileSidebar() {
    document.body.classList.remove('sidebar-mobile-open');
}

(function() {
    if (!window.matchMedia('(max-width: 767px)').matches && localStorage.getItem(SIDEBAR_KEY) === '1') {
        var aside = document.getElementById('sidebarAside');
        var icon  = document.getElementById('sidebarToggleIcon');
        aside.classList.add('sidebar-collapsed');
        if (icon) icon.style.transform = 'scaleX(-1)';
    }
})();

window.addEventListener('resize', function() {
    if (!window.matchMedia('(max-width: 767px)').matches) {
        closeMobileSidebar();
    }
});

document.addEventListener('click', function(e) {
    var dd = document.getElementById('langDd');
    if (dd && !dd.contains(e.target)) dd.classList.remove('open');
});
</script>
</body>
</html>
