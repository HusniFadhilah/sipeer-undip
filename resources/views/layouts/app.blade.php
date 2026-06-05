<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SIPEER' }} - SIPEER UNDIP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
        .sidebar-brand { background-color: #F37021; padding: 0.875rem 1rem; display: flex; align-items: center; gap: 0.75rem; min-height: 5.25rem; }
        .sidebar-brand-logo { width: 46px; height: 46px; object-fit: contain; flex-shrink: 0; }
        .sidebar-brand-text { min-width: 0; color: #fff; line-height: 1.15; }
        .sidebar-brand-title { font-size: 1rem; font-weight: 800; letter-spacing: 0; margin-bottom: 0.2rem; }
        .sidebar-brand-subtitle { font-size: 0.72rem; font-weight: 500; color: rgba(255,255,255,.86); line-height: 1.25; }
        .badge-draft { background: #e5e7eb; color: #374151; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        .badge-submitted { background: #dbeafe; color: #1d4ed8; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        .badge-need_revision { background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        .badge-validated { background: #dcfce7; color: #15803d; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
        .badge-locked { background: #f3e8ff; color: #7e22ce; padding: 2px 8px; border-radius: 9999px; font-size: 0.75rem; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="sticky top-0 h-screen w-64 bg-white border-r border-gray-200 flex flex-col flex-shrink-0">
        <!-- Logo -->
        <div class="sidebar-brand">
            <img src="/images/logo-undip.png" alt="UNDIP" class="sidebar-brand-logo">
            <div class="sidebar-brand-text">
                <div class="sidebar-brand-title">SIPEER</div>
                <div class="sidebar-brand-subtitle">Sistem Informasi<br>Academic &amp; Employer Peer</div>
            </div>
        </div>

        <!-- User Info -->
        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
            <div class="text-xs text-gray-500">Login sebagai</div>
            <div class="font-semibold text-sm text-gray-800 truncate">{{ Auth::user()->name }}</div>
            <div class="text-xs text-sipeer">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}{{ Auth::user()->faculty ? ' - '.\Auth::user()->faculty->code : '' }}</div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <div class="pt-2 pb-1">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-2">Data Peer</div>
            </div>
            <a href="{{ route('peer-records.index', 'academic') }}" class="sidebar-link {{ request()->is('peer-records/academic*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Academic Peer
            </a>
            <a href="{{ route('peer-records.index', 'employer') }}" class="sidebar-link {{ request()->is('peer-records/employer*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Employer Peer
            </a>

            <div class="pt-2 pb-1">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-2">Laporan</div>
            </div>
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Reporting & Export
            </a>

            @if(Auth::user()->isAdmin())
            <div class="pt-2 pb-1">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-2">Master Data</div>
            </div>
            <a href="{{ route('faculties.index') }}" class="sidebar-link {{ request()->routeIs('faculties.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                Fakultas
            </a>
            <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Users
            </a>
            <a href="{{ route('broad-subjects.index') }}" class="sidebar-link {{ request()->routeIs('broad-subjects.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Broad Subject
            </a>
            <a href="{{ route('specific-subjects.index') }}" class="sidebar-link {{ request()->routeIs('specific-subjects.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Specific Subject
            </a>
            <a href="{{ route('audit-logs.index') }}" class="sidebar-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Audit Log
            </a>
            @if(Auth::user()->isSuperAdmin())
            <a href="{{ route('import-column-settings.edit') }}" class="sidebar-link {{ request()->routeIs('import-column-settings.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.607 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan Import
            </a>
            @endif
            @endif
        </nav>

        <!-- Logout -->
        <div class="px-3 py-3 border-t border-gray-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left text-red-500 hover:bg-red-50 hover:text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="min-h-screen flex-1 flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="sticky top-0 z-20 bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between">
            <h1 class="text-lg font-bold text-gray-800">{{ $title ?? 'Dashboard' }}</h1>
            <div class="text-sm text-gray-500">{{ now()->format('d M Y') }}</div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 px-6 py-2 text-center text-xs text-gray-500">
            &copy; 2026 SIPEER Universitas Diponegoro - Direktorat Reputasi, Kemitraan, dan Konektivitas Global (DRKKG)
        </footer>
    </div>
</div>
</body>
</html>
