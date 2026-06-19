<x-app-layout title="Detail Newsletter">
<style>
.stat-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px 20px; }
.stat-val { font-size:1.6rem; font-weight:800; line-height:1; }
.stat-lbl { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:#94a3b8; margin-top:4px; }
.peer-badge-ac { display:inline-flex;align-items:center;padding:1px 8px;border-radius:999px;font-size:.68rem;font-weight:700;background:#dbeafe;color:#1d4ed8; }
.peer-badge-em { display:inline-flex;align-items:center;padding:1px 8px;border-radius:999px;font-size:.68rem;font-weight:700;background:#fff7ed;color:#c2410c; }
.status-sent { display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:999px;font-size:.68rem;font-weight:700;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0; }
.status-failed { display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:999px;font-size:.68rem;font-weight:700;background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.status-pending { display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:999px;font-size:.68rem;font-weight:700;background:#f8fafc;color:#64748b;border:1px solid #e2e8f0; }
.ratio-bar { height:6px;border-radius:999px;background:#e2e8f0;overflow:hidden; }
.ratio-fill { height:100%;border-radius:999px;transition:width .4s; }
.preview-spinner { width:18px;height:18px;border:2.5px solid #fed7aa;border-top-color:#F37021;border-radius:50%;animation:spin .65s linear infinite; }
@keyframes spin { to { transform:rotate(360deg); } }
</style>

    <div class="space-y-4">

        {{-- Header --}}
        <div class="flex items-start justify-between flex-wrap gap-3">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5" style="background:#fff4ed;">
                    <svg class="w-5 h-5" fill="none" stroke="#F37021" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">{{ $emailCampaign->subject }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Oleh {{ $emailCampaign->creator?->name ?? '—' }} &bull;
                        {{ ($emailCampaign->sent_at ?? $emailCampaign->created_at)->format('d M Y, H:i') }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('emails.compose', ['campaign_id' => $emailCampaign->id]) }}" class="btn-sipeer text-sm">
                    <svg class="w-4 h-4 inline -mt-0.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Kirim Ulang
                </a>
                <a href="{{ route('emails.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </div>
        </div>

        {{-- Flash result --}}
        @if(session('email_sent') || session('email_failed'))
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3 flex items-center gap-3 text-sm">
            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Pengiriman selesai:
            <strong class="text-green-700">{{ count(session('email_sent', [])) }} terkirim</strong>
            <span class="text-gray-300">|</span>
            <strong class="text-red-600">{{ count(session('email_failed', [])) }} gagal</strong>
        </div>
        @endif

        {{-- Stats cards --}}
        @php
            $total = $emailCampaign->recipient_count;
            $sent  = $emailCampaign->sent_count;
            $failed = $emailCampaign->failed_count;
            $sentPct = $total > 0 ? round($sent / $total * 100) : 0;
        @endphp
        <div class="grid grid-cols-3 gap-3">
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#f1f5f9;">
                    <svg class="w-4.5 h-4.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
                </div>
                <div>
                    <div class="stat-val text-gray-800">{{ $total }}</div>
                    <div class="stat-lbl">Penerima</div>
                </div>
            </div>
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#f0fdf4;">
                    <svg class="w-4.5 h-4.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="stat-val text-green-700">{{ $sent }}</div>
                    <div class="stat-lbl">Terkirim ({{ $sentPct }}%)</div>
                </div>
            </div>
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#fef2f2;">
                    <svg class="w-4.5 h-4.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="stat-val text-red-600">{{ $failed }}</div>
                    <div class="stat-lbl">Gagal</div>
                </div>
            </div>
        </div>

        {{-- Progress bar --}}
        @if($total > 0)
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                <span>Tingkat Keberhasilan</span>
                <span class="font-semibold {{ $sentPct === 100 ? 'text-green-700' : ($sentPct >= 50 ? 'text-amber-600' : 'text-red-600') }}">{{ $sentPct }}%</span>
            </div>
            <div class="ratio-bar">
                <div class="ratio-fill" style="width:{{ $sentPct }}%;background:{{ $sentPct === 100 ? '#16a34a' : ($sentPct >= 50 ? '#d97706' : '#dc2626') }};"></div>
            </div>
        </div>
        @endif

        {{-- Body + Recipients --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 items-start">

            {{-- Email Preview --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden sticky top-20">
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between" style="background:#f8fafc;">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="text-sm font-semibold text-gray-700">Isi Email</span>
                        </div>
                    </div>
                    <div id="email-preview-loading" class="flex items-center justify-center gap-2" style="height:420px;color:#94a3b8;font-size:.82rem;">
                        <div class="preview-spinner"></div> Memuat...
                    </div>
                    <iframe id="email-preview-frame" class="w-full border-0 hidden" style="height:420px;"></iframe>
                </div>
            </div>

            {{-- Recipients Table --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between" style="background:#f8fafc;">
                        <span class="text-sm font-semibold text-gray-700">Daftar Penerima</span>
                        <span class="text-xs text-gray-400">{{ $recipients->total() }} penerima</span>
                    </div>
                    <table class="w-full text-sm">
                        <thead>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <th class="text-left px-4 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">Penerima</th>
                                <th class="text-center px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">Tipe</th>
                                <th class="text-center px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">Status</th>
                                <th class="text-left px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($recipients as $recipient)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-800 text-xs">{{ $recipient->recipient_name ?: '—' }}</div>
                                    <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $recipient->recipient_email }}</div>
                                    @if($recipient->error_message)
                                    <div class="text-xs text-red-500 mt-1 leading-tight">{{ Str::limit($recipient->error_message, 60) }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center">
                                    @if($recipient->peer_type === 'academic')
                                        <span class="peer-badge-ac">Academic</span>
                                    @elseif($recipient->peer_type === 'employer')
                                        <span class="peer-badge-em">Employer</span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center">
                                    @if($recipient->status === 'sent')
                                        <span class="status-sent">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            Terkirim
                                        </span>
                                    @elseif($recipient->status === 'failed')
                                        <span class="status-failed">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Gagal
                                        </span>
                                    @else
                                        <span class="status-pending">Pending</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-400 whitespace-nowrap">
                                    {{ $recipient->sent_at?->format('d M, H:i') ?? '—' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="px-4 py-3 border-t border-gray-100">
                        {{ $recipients->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
    (() => {
        const subject = @json($emailCampaign->subject);
        const body    = @json($emailCampaign->body);
        const url = '{{ route('emails.preview') }}?' + new URLSearchParams({ subject, body });

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.text())
            .then(html => {
                const frame = document.getElementById('email-preview-frame');
                frame.srcdoc = html;
                document.getElementById('email-preview-loading').style.display = 'none';
                frame.classList.remove('hidden');
            })
            .catch(() => {
                document.getElementById('email-preview-loading').innerHTML =
                    '<span style="color:#94a3b8;font-size:.8rem;">Preview tidak tersedia</span>';
            });
    })();
    </script>
</x-app-layout>
