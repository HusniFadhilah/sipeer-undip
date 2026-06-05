<x-app-layout :title="'Preview Upload ' . ucfirst($peerType) . ' Peer'">
<style>
.prev-summary { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; margin-bottom:20px; }
.prev-kpi { background:#fff; border-radius:12px; padding:18px 20px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,.07); }
.prev-kpi .val { font-size:2rem; font-weight:800; line-height:1; }
.prev-kpi .lbl { font-size:.75rem; color:#64748b; margin-top:4px; font-weight:500; }

.row-valid   { background:#f0fdf4; }
.row-invalid { background:#fef2f2; }
.row-warn    { background:#fffbeb; }

.tag-valid   { background:#dcfce7; color:#15803d; padding:2px 10px; border-radius:99px; font-size:.7rem; font-weight:700; white-space:nowrap; }
.tag-invalid { background:#fee2e2; color:#b91c1c; padding:2px 10px; border-radius:99px; font-size:.7rem; font-weight:700; white-space:nowrap; }
.tag-warn    { background:#fef9c3; color:#92400e; padding:2px 10px; border-radius:99px; font-size:.7rem; font-weight:700; white-space:nowrap; }

.err-item { display:flex; align-items:flex-start; gap:6px; font-size:.75rem; color:#b91c1c; line-height:1.45; margin-top:3px; }
.warn-item{ display:flex; align-items:flex-start; gap:6px; font-size:.75rem; color:#92400e; line-height:1.45; margin-top:3px; }
.err-bullet  { width:16px; height:16px; border-radius:50%; background:#fee2e2; color:#b91c1c; font-size:.65rem; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:1px; }
.warn-bullet { width:16px; height:16px; border-radius:50%; background:#fef9c3; color:#92400e; font-size:.65rem; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:1px; }

.import-actions { display:flex; align-items:center; gap:12px; padding:16px 0; }
</style>

{{-- ── Summary ─────────────────────────────────────── --}}
<div class="prev-summary">
    <div class="prev-kpi" style="border-top:4px solid #64748b;">
        <div class="val" style="color:#1e293b;">{{ $batch->total_rows }}</div>
        <div class="lbl">Total Baris</div>
    </div>
    <div class="prev-kpi" style="border-top:4px solid #16a34a;">
        <div class="val" style="color:#15803d;">{{ $batch->valid_rows }}</div>
        <div class="lbl">Baris Valid – siap import</div>
    </div>
    <div class="prev-kpi" style="border-top:4px solid #dc2626;">
        <div class="val" style="color:#b91c1c;">{{ $batch->invalid_rows }}</div>
        <div class="lbl">Baris Invalid – perlu diperbaiki</div>
    </div>
</div>

{{-- ── Action bar ──────────────────────────────────── --}}
<div class="sp-card" style="margin-bottom:20px;">
    <div class="sp-card-body">
        <div class="import-actions" style="flex-wrap:wrap;">
            @if($batch->valid_rows > 0)
            <form method="POST" action="{{ route('peer-records.upload.import', $peerType) }}">
                @csrf
                <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                <button type="submit"
                    class="btn btn-success"
                    onclick="return confirm('Import {{ $batch->valid_rows }} baris valid?\n\nBaris invalid akan diabaikan.')">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Import {{ $batch->valid_rows }} Baris Valid
                </button>
            </form>
            @else
            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:10px 14px; font-size:.83rem; color:#b91c1c;">
                ⚠ Tidak ada baris yang valid untuk diimport. Perbaiki file Excel dan upload ulang.
            </div>
            @endif

            <a href="{{ route('peer-records.upload', $peerType) }}" class="btn btn-secondary">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                Upload File Lain
            </a>

            <a href="{{ route('peer-records.template', $peerType) }}" class="btn btn-dark btn-sm" style="margin-left:auto;">
                <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                Download Template Baru
            </a>
        </div>

        @if($batch->invalid_rows > 0)
        <div style="margin-top:10px; padding:10px 14px; background:#fffbeb; border:1px solid #fde68a; border-radius:8px; font-size:.8rem; color:#92400e;">
            <strong>💡 Petunjuk perbaikan:</strong>
            Buka kembali file Excel Anda, perbaiki baris yang bermasalah sesuai keterangan di bawah, lalu upload ulang.
            Pastikan kolom yang wajib diisi mengikuti template terbaru dan kolom dropdown dipilih dari daftar yang tersedia di template.
        </div>
        @endif
    </div>
</div>

{{-- ── Data table ───────────────────────────────────── --}}
<div class="sp-card">
    <div class="sp-card-head">
        <span class="sp-card-title">
            Hasil Validasi: <span style="color:#64748b; font-weight:400; font-size:.8rem;">{{ $batch->original_filename }}</span>
        </span>
        <div style="display:flex; gap:8px; font-size:.75rem;">
            <span class="tag-valid">{{ $batch->valid_rows }} valid</span>
            @if($batch->invalid_rows > 0)
            <span class="tag-invalid">{{ $batch->invalid_rows }} invalid</span>
            @endif
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table class="js-data-table" data-dt-page-length="25" style="width:100%; border-collapse:collapse; font-size:.8rem;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:2px solid #e5e9f0;">
                    <th style="padding:10px 12px; text-align:center; font-weight:700; font-size:.7rem; color:#64748b; text-transform:uppercase; width:60px;">Baris</th>
                    <th style="padding:10px 12px; text-align:center; font-weight:700; font-size:.7rem; color:#64748b; text-transform:uppercase; width:90px;">Status</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:700; font-size:.7rem; color:#64748b; text-transform:uppercase;">Nama / Institusi</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:700; font-size:.7rem; color:#64748b; text-transform:uppercase;">Job Title</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:700; font-size:.7rem; color:#64748b; text-transform:uppercase; min-width:180px;">Subject</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:700; font-size:.7rem; color:#64748b; text-transform:uppercase; min-width:260px;" data-dt-orderable="false">Keterangan Error / Warning</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                @php
                    $hasWarning = !empty($row['warnings']);
                    $rowClass   = !$row['valid'] ? 'row-invalid' : ($hasWarning ? 'row-warn' : 'row-valid');
                    $fullName   = trim(($row['data']['title'] ?? '') . ' ' . ($row['data']['first_name'] ?? '') . ' ' . ($row['data']['last_name'] ?? ''));
                @endphp
                <tr class="{{ $rowClass }}" style="border-bottom:1px solid #e5e9f0;">
                    {{-- Row number --}}
                    <td style="padding:10px 12px; text-align:center; font-weight:700; font-size:.75rem; color:#64748b; font-family:monospace;">
                        {{ $row['row'] }}
                    </td>

                    {{-- Status badge --}}
                    <td style="padding:10px 12px; text-align:center;">
                        @if($row['valid'])
                            @if($hasWarning)
                                <span class="tag-warn">⚠ Peringatan</span>
                            @else
                                <span class="tag-valid">✓ Valid</span>
                            @endif
                        @else
                            <span class="tag-invalid">✗ Invalid</span>
                        @endif
                    </td>

                    {{-- Name + institution --}}
                    <td style="padding:10px 12px;">
                        <div style="font-weight:600; color:#1e293b;">
                            {{ $fullName ?: '(nama kosong)' }}
                        </div>
                        <div style="color:#64748b; font-size:.73rem; margin-top:2px;">
                            {{ $row['data']['institution'] ?? '–' }}
                        </div>
                    </td>

                    {{-- Job title --}}
                    <td style="padding:10px 12px; color:#374151; max-width:180px;">
                        <div style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:180px;" title="{{ $row['data']['job_title'] ?? '' }}">
                            {{ $row['data']['job_title'] ?? '–' }}
                        </div>
                        @if(!empty($row['data']['country']))
                        <div style="color:#94a3b8; font-size:.7rem;">{{ $row['data']['country'] }}</div>
                        @endif
                    </td>

                    {{-- Subject --}}
                    <td style="padding:10px 12px; font-size:.73rem; color:#374151;">
                        @php
                            $bsId = $row['data']['broad_subject_id'] ?? null;
                            $ssId = $row['data']['specific_subject_id'] ?? null;
                            $bsName = $bsId ? \App\Models\BroadSubject::find($bsId)?->name : null;
                            $ssName = $ssId ? \App\Models\SpecificSubject::find($ssId)?->name : null;
                        @endphp
                        @if($bsName)
                            <div style="font-weight:600; color:#3b82f6;">{{ $bsName }}</div>
                            <div style="color:#64748b; margin-top:1px;">{{ $ssName ?? '–' }}</div>
                        @else
                            <span style="color:#9ca3af; font-style:italic;">–</span>
                        @endif
                    </td>

                    {{-- Errors + warnings --}}
                    <td style="padding:10px 12px;">
                        @foreach($row['errors'] as $err)
                        <div class="err-item">
                            <span class="err-bullet">✗</span>
                            <span>{{ $err }}</span>
                        </div>
                        @endforeach
                        @foreach($row['warnings'] as $warn)
                        <div class="warn-item">
                            <span class="warn-bullet">⚠</span>
                            <span>{{ $warn }}</span>
                        </div>
                        @endforeach
                        @if(empty($row['errors']) && empty($row['warnings']))
                            <span style="color:#16a34a; font-size:.73rem; font-weight:600;">Siap diimport</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
