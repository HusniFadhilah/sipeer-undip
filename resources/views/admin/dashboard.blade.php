<x-app-layout title="Dashboard Admin">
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
        <a href="{{ route('reports.export', ['year' => $year]) }}" class="adb-export">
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
</script>
</x-app-layout>
