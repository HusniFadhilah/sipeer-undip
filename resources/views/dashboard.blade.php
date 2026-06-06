<x-app-layout title="Dashboard">
<style>
.db-header { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:18px; }
.db-title h2 { font-size:1.25rem; font-weight:800; color:#1e293b; margin:0 0 4px; }
.db-title p { font-size:.82rem; color:#64748b; margin:0; }
.db-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.db-year-form { display:flex; align-items:center; gap:6px; }
.db-year-label { font-size:.78rem; font-weight:600; color:#475569; white-space:nowrap; }
.db-year-select { border:1.5px solid #e2e8f0; border-radius:8px; padding:6px 10px; font-size:.8rem; color:#1e293b; background:#fff; outline:none; cursor:pointer; }
.db-year-select:focus { border-color:#F37021; box-shadow:0 0 0 3px rgba(243,112,33,.1); }
.db-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:16px; }
.db-panels { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:16px; }
.db-shortcuts { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; }
.kpi-card { background:#fff; border-radius:8px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.07); border-top:4px solid transparent; display:flex; flex-direction:column; gap:8px; min-height:132px; }
.kpi-icon { width:38px; height:38px; border-radius:8px; display:flex; align-items:center; justify-content:center; }
.kpi-value { font-size:1.9rem; font-weight:800; line-height:1; color:#1e293b; }
.kpi-label { font-size:.74rem; color:#64748b; font-weight:600; line-height:1.35; }
.pipe-row { margin-bottom:12px; }
.pipe-row:last-child { margin-bottom:0; }
.pipe-head { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:5px; }
.pipe-label { font-size:.75rem; font-weight:600; color:#475569; }
.pipe-count { font-size:.75rem; font-weight:800; }
.pipe-track { height:8px; background:#f1f5f9; border-radius:99px; overflow:hidden; }
.pipe-fill { height:100%; border-radius:99px; }
.shortcut { display:flex; flex-direction:column; gap:5px; min-height:94px; padding:14px; border-radius:8px; text-decoration:none; border:1px solid #e5e9f0; background:#fff; transition:transform .15s, box-shadow .15s, border-color .15s; }
.shortcut:hover { transform:translateY(-2px); box-shadow:0 4px 14px rgba(15,23,42,.08); border-color:#cbd5e1; }
.shortcut svg { color:#F37021; }
.shortcut-title { font-size:.78rem; font-weight:800; color:#1e293b; line-height:1.25; }
.shortcut-desc { font-size:.68rem; color:#64748b; line-height:1.3; }
@media (max-width:1100px) {
    .db-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .db-panels { grid-template-columns:1fr; }
}
@media (max-width:640px) {
    .db-actions, .db-actions .btn, .db-year-form { width:100%; }
    .db-actions .btn, .db-year-select { justify-content:center; width:100%; }
    .db-kpis, .db-shortcuts { grid-template-columns:1fr; }
}
</style>

<div class="db-header">
    <div class="db-title">
        <h2>Halo, {{ Str::words(Auth::user()->name, 2, '') }}</h2>
        <p>{{ Auth::user()->faculty?->name ?? 'SIPEER' }} - data tahun <strong>{{ $year }}</strong></p>
    </div>

    <div class="db-actions">
        <form method="GET" action="{{ route('dashboard') }}" class="db-year-form">
            <span class="db-year-label">Tahun</span>
            <select name="year" class="db-year-select" onchange="this.form.submit()">
                @foreach(range(now()->year, 2020) as $y)
                    <option value="{{ $y }}" @selected((int) $y === (int) $year)>{{ $y }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('peer-records.create', 'academic') }}" class="btn btn-primary btn-sm">
            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"/></svg>
            Tambah Peer
        </a>
        <a href="{{ route('peer-records.upload', 'academic') }}" class="btn btn-dark btn-sm">
            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.9A5 5 0 0115.9 6M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            Upload Excel
        </a>
        <a href="{{ route('reports.export', request()->query() + ['year' => $year]) }}" class="btn btn-secondary btn-sm">
            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
            Export Excel
        </a>
    </div>
</div>

<div class="db-kpis">
    <div class="kpi-card" style="border-color:#3b82f6;">
        <div class="kpi-icon" style="background:#eff6ff;">
            <svg width="20" height="20" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div class="kpi-value" style="color:#1d4ed8;">{{ $stats['academic_total'] }}</div>
        <div class="kpi-label">Academic Peer</div>
    </div>

    <div class="kpi-card" style="border-color:#F37021;">
        <div class="kpi-icon" style="background:#fff4ec;">
            <svg width="20" height="20" fill="none" stroke="#F37021" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        </div>
        <div class="kpi-value" style="color:#c2410c;">{{ $stats['employer_total'] }}</div>
        <div class="kpi-label">Employer Peer</div>
    </div>

    <div class="kpi-card" style="border-color:#16a34a;">
        <div class="kpi-icon" style="background:#f0fdf4;">
            <svg width="20" height="20" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="kpi-value" style="color:#15803d;">{{ $stats['validated'] + $stats['locked'] }}</div>
        <div class="kpi-label">Validated / Locked</div>
    </div>

    <div class="kpi-card" style="border-color:#f59e0b;">
        <div class="kpi-icon" style="background:#fffbeb;">
            <svg width="20" height="20" fill="none" stroke="#f59e0b" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div class="kpi-value" style="color:#92400e;">{{ $stats['draft'] + $stats['need_revision'] }}</div>
        <div class="kpi-label">Draft / Need Revision</div>
    </div>
</div>

<div class="db-panels">
    <div class="sp-card">
        <div class="sp-card-head">
            <span class="sp-card-title">Pipeline Status - {{ $year }}</span>
        </div>
        <div class="sp-card-body">
            @php
                $total = max(1, $stats['total']);
                $pipes = [
                    ['key' => 'draft', 'label' => 'Draft', 'color' => '#94a3b8'],
                    ['key' => 'submitted', 'label' => 'Submitted', 'color' => '#3b82f6'],
                    ['key' => 'need_revision', 'label' => 'Need Revision', 'color' => '#f59e0b'],
                    ['key' => 'validated', 'label' => 'Validated', 'color' => '#16a34a'],
                    ['key' => 'locked', 'label' => 'Locked', 'color' => '#7c3aed'],
                ];
            @endphp

            @foreach($pipes as $pipe)
                @php
                    $count = $stats[$pipe['key']];
                    $percent = round($count / $total * 100);
                @endphp
                <div class="pipe-row">
                    <div class="pipe-head">
                        <span class="pipe-label">{{ $pipe['label'] }}</span>
                        <span class="pipe-count" style="color:{{ $pipe['color'] }};">{{ $count }}</span>
                    </div>
                    <div class="pipe-track">
                        <div class="pipe-fill" style="width:{{ $percent }}%; background:{{ $pipe['color'] }};"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="sp-card">
        <div class="sp-card-head">
            <span class="sp-card-title">Aksi Cepat</span>
        </div>
        <div class="sp-card-body">
            <div class="db-shortcuts">
                <a href="{{ route('peer-records.index', 'academic') }}" class="shortcut">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span class="shortcut-title">Academic Peer</span>
                    <span class="shortcut-desc">{{ $stats['academic_total'] }} data</span>
                </a>
                <a href="{{ route('peer-records.index', 'employer') }}" class="shortcut">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span class="shortcut-title">Employer Peer</span>
                    <span class="shortcut-desc">{{ $stats['employer_total'] }} data</span>
                </a>
                <a href="{{ route('peer-records.upload', 'academic') }}" class="shortcut">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.9A5 5 0 0115.9 6M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <span class="shortcut-title">Upload Excel</span>
                    <span class="shortcut-desc">Academic</span>
                </a>
                <a href="{{ route('peer-records.upload', 'employer') }}" class="shortcut">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.9A5 5 0 0115.9 6M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <span class="shortcut-title">Upload Excel</span>
                    <span class="shortcut-desc">Employer</span>
                </a>
                <a href="{{ route('peer-records.create', 'academic') }}" class="shortcut">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
                    <span class="shortcut-title">Input Manual</span>
                    <span class="shortcut-desc">Academic</span>
                </a>
                <a href="{{ route('reports.index') }}" class="shortcut">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="shortcut-title">Reporting</span>
                    <span class="shortcut-desc">Export data</span>
                </a>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
