<x-app-layout title="Dashboard Admin">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
.adb-header {
    display:flex; align-items:flex-start; justify-content:space-between;
    gap:16px; flex-wrap:wrap; margin-bottom:20px;
}
.adb-title h2 { font-size:1.35rem; font-weight:800; color:#1e293b; margin:0 0 5px; }
.adb-title p { font-size:.86rem; color:#64748b; margin:0; }
.adb-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
.adb-year-form { display:flex; align-items:center; gap:8px; }
.adb-year-label { font-size:.8rem; font-weight:700; color:#475569; }
.adb-year-select {
    min-width:96px; border:1px solid #dbe3ef; border-radius:8px;
    padding:8px 12px; font-size:.82rem; color:#1e293b; background:#fff;
    outline:none; cursor:pointer;
}
.adb-year-select:focus { border-color:#F37021; box-shadow:0 0 0 3px rgba(243,112,33,.12); }
.adb-export {
    display:inline-flex; align-items:center; gap:8px; min-height:38px;
    padding:8px 14px; border-radius:8px; background:#F37021; color:#fff;
    font-size:.82rem; font-weight:700; text-decoration:none;
    box-shadow:0 2px 8px rgba(243,112,33,.25); transition:background .15s, transform .15s;
}
.adb-export:hover { background:#d45f10; transform:translateY(-1px); }
.adb-kpi-main { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:16px; }
.adb-kpi-mini { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:14px; margin-bottom:18px; }
.adb-kpi-card {
    position:relative; overflow:hidden; border-radius:8px; padding:22px;
    min-height:150px; display:flex; flex-direction:column; justify-content:flex-end; gap:8px;
    box-shadow:0 8px 20px rgba(15,23,42,.08);
}
.adb-kpi-icon {
    width:48px; height:48px; border-radius:10px; background:rgba(255,255,255,.18);
    display:flex; align-items:center; justify-content:center; margin-bottom:auto;
}
.adb-kpi-icon svg { width:24px; height:24px; }
.adb-kpi-bg-icon {
    position:absolute; right:16px; top:50%; transform:translateY(-50%);
    width:104px; height:104px; color:rgba(255,255,255,.18); pointer-events:none;
}
.adb-kpi-value { position:relative; z-index:1; font-size:2.25rem; font-weight:800; color:#fff; line-height:1; }
.adb-kpi-label { position:relative; z-index:1; font-size:.78rem; color:rgba(255,255,255,.82); font-weight:700; line-height:1.35; }
.adb-mini-card {
    position:relative; overflow:hidden; background:#fff; border-radius:8px; padding:18px 20px;
    min-height:96px; border:1px solid #e5e9f0; border-top:3px solid transparent;
    box-shadow:0 1px 3px rgba(15,23,42,.07);
}
.adb-mini-value { position:relative; z-index:1; font-size:1.8rem; font-weight:800; line-height:1; }
.adb-mini-label { position:relative; z-index:1; font-size:.74rem; color:#64748b; font-weight:700; margin-top:7px; }
.adb-mini-icon {
    position:absolute; right:14px; top:50%; transform:translateY(-50%);
    width:54px; height:54px; opacity:.09;
}
.adb-chart-row { display:grid; grid-template-columns:minmax(0,2fr) minmax(300px,.9fr); gap:16px; margin-bottom:18px; }
.adb-panel {
    background:#fff; border:1px solid #e5e9f0; border-radius:8px;
    box-shadow:0 1px 3px rgba(15,23,42,.06); overflow:hidden;
}
.adb-panel-head {
    display:flex; align-items:center; justify-content:space-between; gap:12px;
    padding:14px 18px; border-bottom:1px solid #eef2f7;
}
.adb-panel-title { font-size:.95rem; font-weight:800; color:#1e293b; }
.adb-panel-body { padding:18px; }
.adb-chart-head { align-items:flex-start; }
.adb-chart-controls { display:flex; align-items:center; justify-content:flex-end; gap:8px; flex-wrap:wrap; }
.adb-chart-control { display:flex; align-items:center; gap:6px; }
.adb-chart-control label { font-size:.68rem; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:.04em; }
.adb-chart-select {
    min-width:112px; border:1px solid #dbe3ef; border-radius:8px;
    background:#fff; color:#1e293b; font-size:.76rem; font-weight:600;
    padding:6px 28px 6px 9px; outline:none;
}
.adb-chart-select:focus { border-color:#F37021; box-shadow:0 0 0 3px rgba(243,112,33,.1); }
.adb-legend { display:flex; justify-content:center; gap:20px; font-size:.78rem; font-weight:700; color:#475569; }
.adb-legend span { display:flex; align-items:center; gap:6px; }
.adb-swatch { width:11px; height:11px; border-radius:3px; display:inline-block; }
.adb-table-wrap { padding:0 18px 18px; overflow-x:auto; }
.fac-name { display:flex; align-items:center; gap:10px; min-width:240px; }
.fac-chip {
    width:36px; height:36px; border-radius:8px; background:#fff4ec;
    display:flex; align-items:center; justify-content:center;
    font-size:.64rem; font-weight:800; color:#F37021; flex-shrink:0;
}
.fac-text { display:flex; flex-direction:column; gap:2px; }
.fac-title { font-weight:700; font-size:.82rem; color:#1e293b; line-height:1.25; }
.fac-code { font-size:.68rem; color:#94a3b8; font-weight:700; }
.metric-cell { text-align:center; font-weight:800; }
.progress-cell { min-width:150px; }
.progress-meta { display:flex; justify-content:space-between; gap:8px; margin-bottom:6px; font-size:.7rem; color:#64748b; font-weight:700; }
.progress-track { height:7px; border-radius:99px; background:#f1f5f9; overflow:hidden; }
.progress-fill { height:100%; border-radius:99px; background:#16a34a; }
.adb-table .badge { padding:4px 10px; font-size:.7rem; }
.adb-table .btn { white-space:nowrap; }
.dt-container { color:#334155; font-size:.8rem; }
.dt-container .dt-layout-row { margin:12px 0; }
.dt-container .dt-search input,
.dt-container .dt-length select,
.dt-column-filter {
    border:1px solid #dbe3ef; border-radius:8px; padding:7px 10px;
    font-size:.78rem; color:#1e293b; background:#fff; outline:none;
}
.dt-container .dt-search input:focus,
.dt-container .dt-length select:focus,
.dt-column-filter:focus { border-color:#F37021; box-shadow:0 0 0 3px rgba(243,112,33,.1); }
table.dataTable.adb-table > thead > tr > th {
    background:#f8fafc; color:#64748b; font-size:.72rem;
    text-transform:uppercase; letter-spacing:.04em; border-bottom:1px solid #e5e9f0;
}
table.dataTable.adb-table > tbody > tr:hover > * { background:#fff9f5; }
@media (max-width:1200px) {
    .adb-kpi-main, .adb-kpi-mini { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .adb-chart-row { grid-template-columns:1fr; }
}
@media (max-width:640px) {
    .adb-actions, .adb-actions .adb-export, .adb-year-form { width:100%; }
    .adb-year-select, .adb-export { justify-content:center; width:100%; }
    .adb-kpi-main, .adb-kpi-mini { grid-template-columns:1fr; }
    .adb-panel-head { align-items:flex-start; flex-direction:column; }
    .adb-chart-controls, .adb-chart-control, .adb-chart-select { width:100%; }
}
/* ── Distribution tabs ── */
.dist-tabs { display:flex; gap:0; border-bottom:1px solid #eef2f7; padding:0 18px; overflow-x:auto; }
.dist-tab {
    padding:11px 18px; font-size:.8rem; font-weight:700; color:#64748b;
    background:none; border:none; border-bottom:3px solid transparent;
    cursor:pointer; transition:color .15s, border-color .15s;
    margin-bottom:-1px; white-space:nowrap; flex-shrink:0;
}
.dist-tab.active { color:#F37021; border-bottom-color:#F37021; }
.dist-tab:hover:not(.active) { color:#1e293b; }
.dist-chart-wrap { position:relative; height:380px; }
.dist-map-wrap { height:380px; border-radius:8px; overflow:hidden; position:relative; }
.dist-map-wrap .leaflet-container { height:100%; border-radius:8px; font-family:'Montserrat',sans-serif !important; }
.dist-map-legend {
    position:absolute; bottom:12px; left:12px; z-index:500;
    background:rgba(255,255,255,.92); backdrop-filter:blur(6px);
    border:1px solid #e5e9f0; border-radius:8px; padding:10px 14px;
    font-size:.72rem; font-weight:700; color:#475569;
    display:flex; flex-direction:column; gap:5px; pointer-events:none;
    box-shadow:0 2px 8px rgba(15,23,42,.08);
}
.dist-map-legend span { display:flex; align-items:center; gap:6px; }
.dist-map-legend i { width:10px; height:10px; border-radius:50%; display:inline-block; }
.dist-map-unknown {
    position:absolute; top:12px; right:12px; z-index:500;
    background:rgba(255,255,255,.88); border:1px solid #e5e9f0;
    border-radius:8px; padding:8px 12px; font-size:.72rem; color:#94a3b8; font-weight:600;
    pointer-events:none;
}
.dist-map-tooltip {
    background:#1e293b !important; border:none !important; color:#fff !important;
    font-family:'Montserrat',sans-serif !important; font-size:.72rem !important;
    font-weight:700 !important; padding:4px 8px !important; border-radius:6px !important;
    box-shadow:0 2px 8px rgba(15,23,42,.2) !important;
}
.dist-map-tooltip::before { border-top-color:#1e293b !important; }
@media (max-width:640px) { .dist-chart-wrap, .dist-map-wrap { height:280px; } }
</style>

<div class="adb-header">
    <div class="adb-title">
        <h2>Dashboard DRKKG / Admin</h2>
        <p>Ringkasan pengumpulan data seluruh fakultas tahun <strong>{{ $year }}</strong></p>
    </div>

    <div class="adb-actions">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="adb-year-form">
            <label for="dashboard-year" class="adb-year-label">Tahun</label>
            <select id="dashboard-year" name="year" class="adb-year-select" onchange="this.form.submit()" data-select2="false">
                @foreach(range(now()->year, 2020) as $y)
                    <option value="{{ $y }}" @selected((int) $y === (int) $year)>{{ $y }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('reports.export', request()->query() + ['year' => $year]) }}" class="adb-export">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
            Export Excel
        </a>
    </div>
</div>

<div class="adb-kpi-main">
    <div class="adb-kpi-card" style="background:linear-gradient(135deg,#001848,#002878);">
        <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg></div>
        <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
        <div class="adb-kpi-value">{{ $stats['total_faculties'] }}</div>
        <div class="adb-kpi-label">Total Fakultas</div>
    </div>
    <div class="adb-kpi-card" style="background:linear-gradient(135deg,#14532d,#16a34a);">
        <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="adb-kpi-value">{{ $stats['faculties_with_data'] }}</div>
        <div class="adb-kpi-label">Sudah Upload {{ $year }}</div>
    </div>
    <div class="adb-kpi-card" style="background:linear-gradient(135deg,#7f1d1d,#dc2626);">
        <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg></div>
        <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        <div class="adb-kpi-value">{{ $stats['faculties_without_data'] }}</div>
        <div class="adb-kpi-label">Belum Upload</div>
    </div>
    <div class="adb-kpi-card" style="background:linear-gradient(135deg,#7c2d12,#F37021);">
        <div class="adb-kpi-icon"><svg fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg></div>
        <svg class="adb-kpi-bg-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
        <div class="adb-kpi-value">{{ $stats['total'] }}</div>
        <div class="adb-kpi-label">Total Peer {{ $year }}</div>
    </div>
</div>

<div class="adb-kpi-mini">
    @php
        $miniCards = [
            ['value' => $stats['academic_total'], 'label' => 'Academic', 'color' => '#1d4ed8', 'border' => '#3b82f6'],
            ['value' => $stats['employer_total'], 'label' => 'Employer', 'color' => '#c2410c', 'border' => '#F37021'],
            ['value' => $stats['validated'], 'label' => 'Validated', 'color' => '#15803d', 'border' => '#16a34a'],
            ['value' => $stats['locked'], 'label' => 'Locked', 'color' => '#6d28d9', 'border' => '#7c3aed'],
            ['value' => $stats['need_revision'], 'label' => 'Need Revision', 'color' => '#92400e', 'border' => '#f59e0b'],
        ];
    @endphp
    @foreach($miniCards as $card)
        <div class="adb-mini-card" style="border-top-color:{{ $card['border'] }};">
            <svg class="adb-mini-icon" style="color:{{ $card['border'] }};" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <div class="adb-mini-value" style="color:{{ $card['color'] }};">{{ $card['value'] }}</div>
            <div class="adb-mini-label">{{ $card['label'] }}</div>
        </div>
    @endforeach
</div>

<div class="adb-chart-row">
    <div class="adb-panel">
        <div class="adb-panel-head adb-chart-head">
            <span class="adb-panel-title">Data Per Fakultas - {{ $year }}</span>
            <div class="adb-chart-controls">
                <div class="adb-chart-control">
                    <label for="facultyChartType">Tipe</label>
                    <select id="facultyChartType" class="adb-chart-select" data-select2="false">
                        <option value="bar">Bar</option>
                        <option value="line">Line</option>
                    </select>
                </div>
                <div class="adb-chart-control">
                    <label for="facultyChartSeries">Data</label>
                    <select id="facultyChartSeries" class="adb-chart-select" data-select2="false">
                        <option value="all">Semua</option>
                        <option value="academic">Academic</option>
                        <option value="employer">Employer</option>
                    </select>
                </div>
                <div class="adb-chart-control">
                    <label for="facultyChartSort">Urut</label>
                    <select id="facultyChartSort" class="adb-chart-select" data-select2="false">
                        <option value="alpha">Default</option>
                        <option value="desc">Menurun</option>
                        <option value="asc">Menaik</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="adb-panel-body">
            <canvas id="facChart" height="95"></canvas>
        </div>
    </div>

    <div class="adb-panel">
        <div class="adb-panel-head adb-chart-head">
            <span class="adb-panel-title">Komposisi Peer Type</span>
            <div class="adb-chart-controls">
                <div class="adb-chart-control">
                    <label for="typeChartType">Tipe</label>
                    <select id="typeChartType" class="adb-chart-select" data-select2="false">
                        <option value="doughnut">Doughnut</option>
                        <option value="pie">Pie</option>
                        <option value="polarArea">Polar</option>
                    </select>
                </div>
                <div class="adb-chart-control">
                    <label for="typeChartSeries">Data</label>
                    <select id="typeChartSeries" class="adb-chart-select" data-select2="false">
                        <option value="all">Semua</option>
                        <option value="academic">Academic</option>
                        <option value="employer">Employer</option>
                    </select>
                </div>
            </div>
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

<div class="adb-panel" style="margin-bottom:18px;">
    <div class="adb-panel-head adb-chart-head">
        <span class="adb-panel-title">Distribusi Peer - {{ $year }}</span>
        <div class="adb-chart-controls">
            <div class="adb-chart-control">
                <label for="distChartSeries">Data</label>
                <select id="distChartSeries" class="adb-chart-select" data-select2="false">
                    <option value="all">Semua</option>
                    <option value="academic">Academic</option>
                    <option value="employer">Employer</option>
                </select>
            </div>
        </div>
    </div>
    <div class="dist-tabs">
        <button class="dist-tab" data-tab="department">Departemen</button>
        <button class="dist-tab" data-tab="institution">Institusi</button>
        <button class="dist-tab active" data-tab="country">Negara</button>
        <button class="dist-tab" data-tab="territory">Wilayah</button>
    </div>
    <div class="adb-panel-body">
        <div id="distEmpty" style="display:none; text-align:center; padding:48px 0; color:#94a3b8; font-size:.85rem; font-weight:600;">
            <svg width="40" height="40" fill="none" stroke="#cbd5e1" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 10px; display:block;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Belum ada data untuk kategori ini.
        </div>
        <div class="dist-chart-wrap" id="distChartWrap">
            <canvas id="distChart"></canvas>
        </div>
        <div id="distMapWrap" style="display:none; position:relative;">
            <div class="dist-map-wrap" id="distMap"></div>
            <div class="dist-map-legend" id="distMapLegend">
                <span><i style="background:#3b82f6;"></i>Academic</span>
                <span><i style="background:#F37021;"></i>Employer</span>
                <span><i style="background:#8b5cf6;"></i>Campuran</span>
            </div>
            <div class="dist-map-unknown" id="distMapUnknown" style="display:none;"></div>
        </div>
    </div>
</div>

<div class="adb-panel">
    <div class="adb-panel-head">
        <span class="adb-panel-title">Status Pengumpulan Per Fakultas - {{ $year }}</span>
        <a href="{{ route('faculties.index') }}" class="btn btn-secondary btn-sm">Kelola Fakultas</a>
    </div>
    <div class="adb-table-wrap">
        @php $maxFacultyTotal = max(1, collect($facultyStats)->max('total')); @endphp
        <table class="data-table js-data-table adb-table" data-dt-page-length="10">
            <thead>
                <tr>
                    <th>Fakultas</th>
                    <th style="text-align:center;">Academic</th>
                    <th style="text-align:center;">Employer</th>
                    <th style="text-align:center;">Total</th>
                    <th>Progress</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;" data-dt-orderable="false" data-dt-searchable="false">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($facultyStats as $fs)
                    @php
                        $progress = min(100, round($fs['total'] / $maxFacultyTotal * 100));
                    @endphp
                    <tr>
                        <td>
                            <div class="fac-name">
                                <div class="fac-chip">{{ $fs['faculty']->code }}</div>
                                <div class="fac-text">
                                    <span class="fac-title">{{ $fs['faculty']->name }}</span>
                                    <span class="fac-code">{{ $fs['faculty']->code }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="metric-cell" style="color:#1d4ed8;">{{ $fs['academic'] }}</td>
                        <td class="metric-cell" style="color:#c2410c;">{{ $fs['employer'] }}</td>
                        <td class="metric-cell" style="color:#1e293b;">{{ $fs['total'] }}</td>
                        <td class="progress-cell" data-order="{{ $progress }}">
                            <div class="progress-meta">
                                <span>{{ $fs['total'] }} data</span>
                                <span>{{ $progress }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width:{{ $progress }}%;"></div>
                            </div>
                        </td>
                        <td style="text-align:center;">
                            @if($fs['total'] > 0)
                                <span class="badge badge-validated">Sudah</span>
                            @else
                                <span class="badge badge-need_revision">Belum</span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            <a href="{{ route('peer-records.index', 'academic') }}?faculty_id={{ $fs['faculty']->id }}" class="btn btn-secondary btn-sm">Lihat Data</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@php
    $chartFacultyRows = collect($facultyStats)->map(function ($fs) {
        return [
            'code' => $fs['faculty']->code,
            'name' => $fs['faculty']->name,
            'academic' => $fs['academic'],
            'employer' => $fs['employer'],
            'total' => $fs['total'],
        ];
    })->values();
@endphp

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/topojson-client@3.1.0/dist/topojson-client.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const facultyRows = @json($chartFacultyRows);

const chartColors = {
    academic: '#3b82f6',
    employer: '#F37021',
};

const formatPercent = (value, total) => total > 0 ? `${Math.round((value / total) * 100)}%` : '0%';

const percentLabelPlugin = {
    id: 'percentLabelPlugin',
    afterDatasetsDraw(chart) {
        const { ctx, chartArea } = chart;
        const chartType = chart.config.type;
        const visibleTotal = chart.data.datasets.reduce((sum, dataset, datasetIndex) => {
            if (!chart.isDatasetVisible(datasetIndex)) {
                return sum;
            }

            return sum + dataset.data.reduce((dataSum, value) => dataSum + Number(value || 0), 0);
        }, 0);

        ctx.save();
        ctx.font = '700 10px Montserrat, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        chart.data.datasets.forEach((dataset, datasetIndex) => {
            if (!chart.isDatasetVisible(datasetIndex)) {
                return;
            }

            const meta = chart.getDatasetMeta(datasetIndex);

            meta.data.forEach((element, index) => {
                const value = Number(dataset.data[index] || 0);
                if (value <= 0) {
                    return;
                }

                const label = `${value} (${formatPercent(value, visibleTotal)})`;

                if (['doughnut', 'pie', 'polarArea'].includes(chartType)) {
                    const position = element.tooltipPosition();
                    ctx.fillStyle = '#fff';
                    ctx.fillText(label, position.x, position.y);
                    return;
                }

                const position = element.tooltipPosition();
                ctx.fillStyle = '#334155';
                const y = Math.max(chartArea.top + 10, position.y - 12);
                ctx.fillText(label, position.x, y);
            });
        });

        ctx.restore();
    }
};

Chart.register(percentLabelPlugin);

let facultyChart;
let typeChart;

const getFacultyRows = () => {
    const sortMode = document.getElementById('facultyChartSort').value;
    const seriesMode = document.getElementById('facultyChartSeries').value;

    return [...facultyRows].sort((a, b) => {
        if (sortMode === 'alpha') {
            return a.code.localeCompare(b.code);
        }

        const aValue = seriesMode === 'all' ? a.total : a[seriesMode];
        const bValue = seriesMode === 'all' ? b.total : b[seriesMode];

        return sortMode === 'asc' ? aValue - bValue : bValue - aValue;
    });
};

const buildFacultyDatasets = (rows) => {
    const chartType = document.getElementById('facultyChartType').value;
    const seriesMode = document.getElementById('facultyChartSeries').value;
    const lineOptions = chartType === 'line'
        ? { fill: false, tension: .32, pointRadius: 4, pointHoverRadius: 5 }
        : { borderRadius: 5, borderSkipped: false };

    const datasetFor = (key, label) => ({
        label,
        data: rows.map((row) => row[key]),
        backgroundColor: chartType === 'line' ? `${chartColors[key]}22` : chartColors[key],
        borderColor: chartColors[key],
        borderWidth: chartType === 'line' ? 2 : 0,
        ...lineOptions,
    });

    if (seriesMode === 'academic') {
        return [datasetFor('academic', 'Academic')];
    }

    if (seriesMode === 'employer') {
        return [datasetFor('employer', 'Employer')];
    }

    return [datasetFor('academic', 'Academic'), datasetFor('employer', 'Employer')];
};

const renderFacultyChart = () => {
    const chartType = document.getElementById('facultyChartType').value;
    const rows = getFacultyRows();

    if (facultyChart) {
        facultyChart.destroy();
    }

    facultyChart = new Chart(document.getElementById('facChart'), {
        type: chartType,
        data: {
            labels: rows.map((row) => row.code),
            datasets: buildFacultyDatasets(rows),
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            layout: { padding: { top: 20 } },
            plugins: {
                legend: { position: 'top', labels: { font: { family: 'Montserrat', size: 11, weight: 600 }, boxWidth: 10 } },
                tooltip: {
                    callbacks: {
                        afterLabel(context) {
                            const total = context.chart.data.datasets.reduce((sum, dataset, datasetIndex) => {
                                if (!context.chart.isDatasetVisible(datasetIndex)) {
                                    return sum;
                                }

                                return sum + dataset.data.reduce((dataSum, value) => dataSum + Number(value || 0), 0);
                            }, 0);

                            return `Persentase: ${formatPercent(context.parsed.y, total)}`;
                        }
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Montserrat', size: 10 } } },
                y: { beginAtZero: true, grid: { color: '#eef2f7' }, ticks: { font: { family: 'Montserrat', size: 10 }, precision: 0 } }
            }
        }
    });
};

const getTypeChartData = () => {
    const seriesMode = document.getElementById('typeChartSeries').value;

    if (seriesMode === 'academic') {
        return {
            labels: ['Academic'],
            data: [{{ $stats['academic_total'] }}],
            colors: [chartColors.academic],
        };
    }

    if (seriesMode === 'employer') {
        return {
            labels: ['Employer'],
            data: [{{ $stats['employer_total'] }}],
            colors: [chartColors.employer],
        };
    }

    return {
        labels: ['Academic', 'Employer'],
        data: [{{ $stats['academic_total'] }}, {{ $stats['employer_total'] }}],
        colors: [chartColors.academic, chartColors.employer],
    };
};

const renderTypeChart = () => {
    const chartType = document.getElementById('typeChartType').value;
    const chartData = getTypeChartData();

    if (typeChart) {
        typeChart.destroy();
    }

    typeChart = new Chart(document.getElementById('typeChart'), {
        type: chartType,
        data: {
            labels: chartData.labels,
            datasets: [{ data: chartData.data, backgroundColor: chartData.colors, borderWidth: 0 }]
        },
        options: {
            responsive: false,
            cutout: chartType === 'doughnut' ? '66%' : 0,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label(context) {
                            const total = context.dataset.data.reduce((sum, value) => sum + Number(value || 0), 0);
                            return `${context.label}: ${context.parsed} (${formatPercent(context.parsed, total)})`;
                        }
                    }
                }
            }
        }
    });
};

['facultyChartType', 'facultyChartSeries', 'facultyChartSort'].forEach((id) => {
    document.getElementById(id).addEventListener('change', renderFacultyChart);
});

['typeChartType', 'typeChartSeries'].forEach((id) => {
    document.getElementById(id).addEventListener('change', renderTypeChart);
});

renderFacultyChart();
renderTypeChart();

// ── Distribution chart / map ──────────────────────────
const distData = {
    department:  @json($topDepartments),
    institution: @json($topInstitutions),
    country:     @json($topCountries),
    territory:   @json($topTerritories),
};

let distChart;
let activeDistTab = 'country';
let distLeafletMap = null;
let mapMarkerLayer = null;
let worldGeoLayer  = null;

const truncate = (str, n = 38) => str && str.length > n ? str.slice(0, n) + '…' : (str || '—');

// Country name → ISO 3166-1 numeric (for choropleth matching world-atlas)
const countryNameToISO = {
    'Afghanistan':4,'Albania':8,'Algeria':12,'Angola':24,'Argentina':32,'Armenia':51,
    'Australia':36,'Austria':40,'Azerbaijan':31,'Bahrain':48,'Bangladesh':50,'Belgium':56,
    'Bolivia':68,'Bosnia and Herzegovina':70,'Brazil':76,'Bulgaria':100,'Cambodia':116,
    'Canada':124,'Chile':152,'China':156,'Colombia':170,'Croatia':191,'Cuba':192,
    'Czech Republic':203,'Denmark':208,'Ecuador':218,'Egypt':818,'Ethiopia':231,
    'Finland':246,'France':250,'Germany':276,'Ghana':288,'Greece':300,'Hong Kong':344,
    'Hungary':348,'India':356,'Indonesia':360,'Iran':364,'Iraq':368,'Ireland':372,
    'Israel':376,'Italy':380,'Japan':392,'Jordan':400,'Kazakhstan':398,'Kenya':404,
    'Kuwait':414,'Lebanon':422,'Libya':434,'Malaysia':458,'Mexico':484,'Morocco':504,
    'Myanmar':104,'Nepal':524,'Netherlands':528,'New Zealand':554,'Nigeria':566,
    'North Korea':408,'Norway':578,'Oman':512,'Pakistan':586,'Peru':604,
    'Philippines':608,'Poland':616,'Portugal':620,'Qatar':634,'Romania':642,
    'Russia':643,'Saudi Arabia':682,'Serbia':688,'Singapore':702,'South Africa':710,
    'South Korea':410,'Spain':724,'Sri Lanka':144,'Sudan':736,'Sweden':752,
    'Switzerland':756,'Syria':760,'Taiwan':158,'Thailand':764,'Tunisia':788,
    'Turkey':792,'Ukraine':804,'United Arab Emirates':784,'United Kingdom':826,
    'United States':840,'Vietnam':704,'Yemen':887,'Zimbabwe':716,
};

// City / territory coordinates (lat, lng)
const territoryCoords = {
    // Indonesia
    'Jakarta':[-6.2088,106.8456],'Bandung':[-6.9175,107.6191],'Semarang':[-6.9932,110.4203],
    'Surabaya':[-7.2575,112.7521],'Yogyakarta':[-7.7972,110.3688],'Medan':[3.5952,98.6722],
    'Makassar':[-5.1477,119.4327],'Bali':[-8.3405,115.0920],'Cilegon':[-6.0174,106.0580],
    'Malang':[-7.9666,112.6326],'Batam':[1.1301,104.0529],'Padang':[-0.9471,100.4172],
    // USA
    'Massachusetts':[42.4072,-71.3824],'California':[36.7783,-119.4179],
    'New York':[40.7128,-74.0060],'Texas':[31.9686,-99.9018],
    'Washington D.C.':[38.9072,-77.0369],'Illinois':[40.6331,-89.3985],
    'Florida':[27.6648,-81.5158],'Ohio':[40.4173,-82.9071],
    // Japan
    'Tokyo':[35.6762,139.6503],'Osaka':[34.6937,135.5023],'Kyoto':[35.0116,135.7681],
    'Yokohama':[35.4437,139.6380],'Sapporo':[43.0618,141.3545],
    // UK
    'London':[51.5074,-0.1278],'Oxford':[51.7520,-1.2577],'Cambridge':[52.2053,0.1218],
    'Edinburgh':[55.9533,-3.1883],'Manchester':[53.4808,-2.2426],
    // China
    'Beijing':[39.9042,116.4074],'Shanghai':[31.2304,121.4737],'Hangzhou':[30.2741,120.1551],
    'Guangzhou':[23.1291,113.2644],'Shenzhen':[22.5431,114.0579],'Wuhan':[30.5928,114.3055],
    // Malaysia
    'Kuala Lumpur':[3.1390,101.6869],'Penang':[5.4141,100.3288],'Johor':[1.4927,103.7414],
    'Bangi':[2.9617,101.7765],'Cyberjaya':[2.9213,101.6559],
    // Singapore
    'Singapore':[1.3521,103.8198],
    // India
    'Delhi':[28.6139,77.2090],'Mumbai':[19.0760,72.8777],'Bangalore':[12.9716,77.5946],
    'Chennai':[13.0827,80.2707],'Hyderabad':[17.3850,78.4867],'Pune':[18.5204,73.8567],
    // Europe
    'Paris':[48.8566,2.3522],'Berlin':[52.5200,13.4050],'Munich':[48.1351,11.5820],
    'Aachen':[50.7753,6.0839],'Stuttgart':[48.7758,9.1829],'Frankfurt':[50.1109,8.6821],
    'Amsterdam':[52.3676,4.9041],'The Hague':[52.0705,4.3007],'Wageningen':[51.9692,5.6636],
    'Warsaw':[52.2297,21.0122],'Lyngby':[55.7704,12.5237],'Copenhagen':[55.6761,12.5683],
    'Brussels':[50.8503,4.3517],'Vienna':[48.2082,16.3738],'Zurich':[47.3769,8.5417],
    'Stockholm':[59.3293,18.0686],'Oslo':[59.9139,10.7522],'Helsinki':[60.1699,24.9384],
    'Rome':[41.9028,12.4964],'Milan':[45.4654,9.1859],'Madrid':[40.4168,-3.7038],
    'Lisbon':[38.7223,-9.1393],'Prague':[50.0755,14.4378],'Budapest':[47.4979,19.0402],
    'Bucharest':[44.4268,26.1025],'Athens':[37.9838,23.7275],
    // South Korea
    'Seoul':[37.5665,126.9780],'Busan':[35.1796,129.0756],'Suwon':[37.2636,127.0286],
    // Australia
    'Sydney':[-33.8688,151.2093],'Melbourne':[-37.8136,144.9631],'Brisbane':[-27.4698,153.0251],
    'Victoria':[-37.8136,144.9631],'Queensland':[-27.4698,153.0251],'Perth':[-31.9505,115.8605],
    // Middle East
    'Dubai':[25.2048,55.2708],'Abu Dhabi':[24.4539,54.3773],'Riyadh':[24.7136,46.6753],
    'Dhahran':[26.2172,50.1971],'Doha':[25.2854,51.5310],'Beirut':[33.8938,35.5018],
    'Amman':[31.9539,35.9106],'Tel Aviv':[32.0853,34.7818],
    // East Asia
    'Taipei':[25.0330,121.5654],'Keelung':[25.1276,121.7392],'Hong Kong':[22.3193,114.1694],
    'Hanoi':[21.0285,105.8542],'Ho Chi Minh City':[10.8231,106.6297],'Can Tho':[10.0341,105.7878],
    'Bangkok':[13.7563,100.5018],'Manila':[14.5995,120.9842],
    // South Asia / Africa / Americas
    'Dhaka':[23.8103,90.4125],'Karachi':[24.8607,67.0011],
    'São Paulo':[-23.5505,-46.6333],'Buenos Aires':[-34.6037,-58.3816],
    'Lagos':[6.5244,3.3792],'Nairobi':[-1.2921,36.8219],'Cairo':[30.0444,31.2357],
    'Johannesburg':[-26.2041,28.0473],'Cape Town':[-33.9249,18.4241],
};

// ── Map popup helper ────────────────────────────────
const popupHtml = (r) => `
    <div style="font-family:Montserrat,sans-serif;font-size:.8rem;min-width:140px;line-height:1.7;">
        <strong style="display:block;margin-bottom:4px;font-size:.88rem;">${r.label ?? r.name ?? ''}</strong>
        <span style="color:#3b82f6;">● Academic: <b>${r.academic}</b></span><br>
        <span style="color:#F37021;">● Employer: <b>${r.employer}</b></span><br>
        <span style="color:#475569;">Total: <b>${r.total}</b></span>
    </div>`;

// ── Lazy-init base map ──────────────────────────────
const ensureMap = () => {
    if (distLeafletMap) return;
    distLeafletMap = L.map('distMap', { scrollWheelZoom: false, zoomControl: true }).setView([20, 10], 2);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> &copy; <a href="https://carto.com/">CARTO</a>',
        subdomains: 'abcd', maxZoom: 19,
    }).addTo(distLeafletMap);
    mapMarkerLayer = L.layerGroup().addTo(distLeafletMap);
};

// ── Preload world TopoJSON in background ────────────
let worldTopoPromise = fetch('https://cdn.jsdelivr.net/npm/world-atlas@2.0.2/countries-110m.json')
    .then(r => r.json()).catch(() => null);

// ── Choropleth for Country tab ──────────────────────
const renderChoropleth = async (rows, series) => {
    const topo = await worldTopoPromise;
    if (!topo || typeof topojson === 'undefined') return false;

    const geoData = topojson.feature(topo, topo.objects.countries);

    // Build ISO → row data map
    const isoMap = {};
    rows.forEach(r => {
        const iso = countryNameToISO[r.label];
        if (iso != null) isoMap[String(iso)] = r;
    });

    const vals = rows.map(r => {
        const v = series === 'academic' ? Number(r.academic) : series === 'employer' ? Number(r.employer) : Number(r.total);
        return v;
    });
    const maxVal = Math.max(1, ...vals);

    const acClr = (alpha) => `rgba(59,130,246,${alpha})`;
    const emClr = (alpha) => `rgba(243,112,33,${alpha})`;
    const mixClr = (alpha) => `rgba(139,92,246,${alpha})`;
    const getClr = (series, alpha) => series === 'academic' ? acClr(alpha) : series === 'employer' ? emClr(alpha) : mixClr(alpha);

    if (worldGeoLayer) { distLeafletMap.removeLayer(worldGeoLayer); worldGeoLayer = null; }
    if (mapMarkerLayer) mapMarkerLayer.clearLayers();

    worldGeoLayer = L.geoJSON(geoData, {
        style: (feature) => {
            const row = isoMap[String(feature.id)];
            if (!row) return { fillColor: '#f1f5f9', color: '#e2e8f0', weight: 0.5, fillOpacity: 0.6 };
            const val = series === 'academic' ? Number(row.academic) : series === 'employer' ? Number(row.employer) : Number(row.total);
            if (!val) return { fillColor: '#f1f5f9', color: '#e2e8f0', weight: 0.5, fillOpacity: 0.6 };
            const alpha = 0.18 + (val / maxVal) * 0.72;
            let fillColor;
            if (series === 'academic')      { fillColor = acClr(alpha); }
            else if (series === 'employer') { fillColor = emClr(alpha); }
            else {
                const acad = Number(row.academic), empl = Number(row.employer);
                if (acad > 0 && empl === 0)  fillColor = acClr(alpha);
                else if (empl > 0 && acad === 0) fillColor = emClr(alpha);
                else fillColor = mixClr(alpha);
            }
            return { fillColor, color: '#fff', weight: 1, fillOpacity: 0.9 };
        },
        onEachFeature: (feature, layer) => {
            const row = isoMap[String(feature.id)];
            if (!row) return;
            layer.bindPopup(popupHtml(row));
            layer.on('mouseover', function () {
                this.setStyle({ weight: 2.5, color: '#F37021', fillOpacity: 1 });
                this.bringToFront();
            });
            layer.on('mouseout', function () { worldGeoLayer.resetStyle(this); });
        }
    }).addTo(distLeafletMap);

    // Update legend
    const legend = document.getElementById('distMapLegend');
    if (series === 'academic')      legend.innerHTML = '<span><i style="background:#3b82f6;"></i>Academic saja</span><span><i style="background:#dbeafe;"></i>Lebih sedikit</span>';
    else if (series === 'employer') legend.innerHTML = '<span><i style="background:#F37021;"></i>Employer saja</span><span><i style="background:#fed7aa;"></i>Lebih sedikit</span>';
    else legend.innerHTML = '<span><i style="background:#3b82f6;"></i>Academic saja</span><span><i style="background:#F37021;"></i>Employer saja</span><span><i style="background:#8b5cf6;"></i>Keduanya</span>';

    document.getElementById('distMapUnknown').style.display = 'none';
    return true;
};

// ── Bubble markers for Territory tab ───────────────
const renderBubbles = (rows, series) => {
    if (worldGeoLayer) { distLeafletMap.removeLayer(worldGeoLayer); worldGeoLayer = null; }
    mapMarkerLayer.clearLayers();

    const maxVal = Math.max(1, ...rows.map(r => Number(r.total)));
    const missing = [];

    rows.forEach(r => {
        const latlng = territoryCoords[r.label];
        if (!latlng) { missing.push(r.label); return; }

        let val, clr;
        if (series === 'academic')      { val = Number(r.academic); clr = '#3b82f6'; }
        else if (series === 'employer') { val = Number(r.employer); clr = '#F37021'; }
        else {
            val = Number(r.total);
            const ratio = val > 0 ? Number(r.academic) / val : 0.5;
            clr = ratio > 0.65 ? '#3b82f6' : (ratio < 0.35 ? '#F37021' : '#8b5cf6');
        }
        if (val <= 0) return;

        // sqrt scale — max 13px keeps bubbles from overlapping
        const radius = Math.max(5, Math.min(13, 5 + Math.sqrt(val / maxVal) * 8));

        L.circleMarker(latlng, {
            radius, fillColor: clr, color: '#fff', weight: 1.5, opacity: 1, fillOpacity: 0.82,
        }).bindTooltip(r.label, { permanent: false, direction: 'top', className: 'dist-map-tooltip' })
          .bindPopup(popupHtml(r))
          .addTo(mapMarkerLayer);
    });

    // Update legend
    const legend = document.getElementById('distMapLegend');
    if (series === 'academic')      legend.innerHTML = '<span><i style="background:#3b82f6;"></i>Academic</span>';
    else if (series === 'employer') legend.innerHTML = '<span><i style="background:#F37021;"></i>Employer</span>';
    else legend.innerHTML = '<span><i style="background:#3b82f6;"></i>Academic</span><span><i style="background:#F37021;"></i>Employer</span><span><i style="background:#8b5cf6;"></i>Campuran</span>';

    const unknownEl = document.getElementById('distMapUnknown');
    if (missing.length) { unknownEl.style.display = 'block'; unknownEl.textContent = `Tidak dipetakan: ${missing.join(', ')}`; }
    else unknownEl.style.display = 'none';
};

// ── Render chart (department / institution) ─────────
const renderDistChart = () => {
    document.getElementById('distChartWrap').style.display = 'block';
    document.getElementById('distMapWrap').style.display  = 'none';

    const rows = distData[activeDistTab] ?? [];
    const series = document.getElementById('distChartSeries').value;
    const empty = document.getElementById('distEmpty');

    if (!rows.length) {
        empty.style.display = 'block';
        document.getElementById('distChartWrap').style.display = 'none';
        if (distChart) { distChart.destroy(); distChart = null; }
        return;
    }
    empty.style.display = 'none';

    const labels = rows.map(r => truncate(r.label));
    let datasets;
    if (series === 'academic') {
        datasets = [{ label: 'Academic', data: rows.map(r => Number(r.academic)), backgroundColor: '#3b82f6', borderRadius: 4, borderSkipped: false }];
    } else if (series === 'employer') {
        datasets = [{ label: 'Employer', data: rows.map(r => Number(r.employer)), backgroundColor: '#F37021', borderRadius: 4, borderSkipped: false }];
    } else {
        datasets = [
            { label: 'Academic', data: rows.map(r => Number(r.academic)), backgroundColor: '#3b82f6', borderRadius: 4, borderSkipped: false },
            { label: 'Employer', data: rows.map(r => Number(r.employer)), backgroundColor: '#F37021', borderRadius: 4, borderSkipped: false },
        ];
    }

    if (distChart) distChart.destroy();
    distChart = new Chart(document.getElementById('distChart'), {
        type: 'bar',
        data: { labels, datasets },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { right: 16 } },
            plugins: {
                legend: { position: 'top', labels: { font: { family: 'Montserrat', size: 11, weight: 600 }, boxWidth: 10 } },
                tooltip: {
                    callbacks: {
                        title: (items) => rows[items[0].dataIndex]?.label ?? '',
                        afterBody: (items) => { const r = rows[items[0].dataIndex]; return r ? [`Total: ${r.total}`] : []; }
                    }
                }
            },
            scales: {
                x: { beginAtZero: true, grid: { color: '#eef2f7' }, ticks: { font: { family: 'Montserrat', size: 10 }, precision: 0 } },
                y: { grid: { display: false }, ticks: { font: { family: 'Montserrat', size: 10 } } }
            }
        }
    });
};

// ── Render map (country / territory) ───────────────
const renderDistMap = async () => {
    document.getElementById('distChartWrap').style.display = 'none';
    document.getElementById('distMapWrap').style.display  = 'block';

    const rows   = distData[activeDistTab] ?? [];
    const series = document.getElementById('distChartSeries').value;
    const empty  = document.getElementById('distEmpty');

    if (!rows.length) {
        empty.style.display = 'block';
        document.getElementById('distMapWrap').style.display = 'none';
        return;
    }
    empty.style.display = 'none';

    ensureMap();
    setTimeout(() => distLeafletMap.invalidateSize(), 60);

    if (activeDistTab === 'country') {
        await renderChoropleth(rows, series);
    } else {
        renderBubbles(rows, series);
    }
};

const isMapTab = (tab) => tab === 'country' || tab === 'territory';
const renderDist = () => { if (isMapTab(activeDistTab)) renderDistMap(); else renderDistChart(); };

document.querySelectorAll('.dist-tab').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.dist-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        activeDistTab = btn.dataset.tab;
        renderDist();
    });
});

document.getElementById('distChartSeries').addEventListener('change', renderDist);
renderDist();
</script>
</x-app-layout>
