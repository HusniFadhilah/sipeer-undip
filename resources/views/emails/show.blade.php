<x-app-layout :title="__('app.newsletter_detail_title')">
<style>
.stat-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px 20px; }
.stat-val { font-size:1.6rem; font-weight:800; line-height:1; }
.stat-lbl { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:#94a3b8; margin-top:4px; }
.peer-badge-ac { display:inline-flex;align-items:center;padding:1px 8px;border-radius:999px;font-size:.68rem;font-weight:700;background:#dbeafe;color:#1d4ed8; }
.peer-badge-em { display:inline-flex;align-items:center;padding:1px 8px;border-radius:999px;font-size:.68rem;font-weight:700;background:#fff7ed;color:#c2410c; }
.status-sent { display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:999px;font-size:.68rem;font-weight:700;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0; }
.status-failed { display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:999px;font-size:.68rem;font-weight:700;background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.status-pending { display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:999px;font-size:.68rem;font-weight:700;background:#f8fafc;color:#64748b;border:1px solid #e2e8f0; }
.status-processing { display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:999px;font-size:.68rem;font-weight:700;background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe; }
.status-cancelled { display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:999px;font-size:.68rem;font-weight:700;background:#f1f5f9;color:#475569;border:1px solid #cbd5e1; }
.ratio-bar { height:8px;border-radius:999px;background:#e2e8f0;overflow:hidden; }
.ratio-fill { height:100%;border-radius:999px;transition:width .5s ease; }
.preview-spinner { width:18px;height:18px;border:2.5px solid #fed7aa;border-top-color:#F37021;border-radius:50%;animation:spin .65s linear infinite; }
.sending-pulse { width:8px;height:8px;border-radius:50%;background:#f59e0b;animation:pulse-dot 1s ease-in-out infinite; }
@keyframes spin { to { transform:rotate(360deg); } }
@keyframes pulse-dot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(.7)} }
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
                    <p class="text-xs text-gray-500 mt-0.5">{{ __('app.newsletter_from_name') }}: {{ $emailCampaign->from_name ?: config('mail.from.name') }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ __('app.newsletter_by') }} {{ $emailCampaign->creator?->name ?? '—' }} &bull;
                        {{ ($emailCampaign->sent_at ?? $emailCampaign->created_at)->format('d M Y, H:i') }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                @if($emailCampaign->status === 'sending')
                <form method="POST" action="{{ route('emails.cancel', $emailCampaign) }}" data-confirm-text="{{ __('app.newsletter_cancel_confirm') }}" onsubmit="return window.confirm(this.dataset.confirmText)">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium text-red-700 border border-red-200 bg-red-50 hover:bg-red-100 transition-colors">
                        {{ __('app.newsletter_cancel_button') }}
                    </button>
                </form>
                @endif
                {{-- Retry button: hanya tampil jika ada yang gagal dan tidak sedang sending --}}
                @if($emailCampaign->failed_count > 0 && $emailCampaign->status !== 'sending')
                <form id="retry-form" method="POST" action="{{ route('emails.retry', $emailCampaign) }}">
                    @csrf
                    <button type="submit" id="retry-btn"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium text-red-700 border border-red-200 bg-red-50 hover:bg-red-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        {{ __('app.newsletter_retry_failed', ['count' => $emailCampaign->failed_count]) }}
                    </button>
                </form>
                @endif
                <a href="{{ route('emails.compose', ['campaign_id' => $emailCampaign->id]) }}" class="btn-sipeer text-sm">
                    <svg class="w-4 h-4 inline -mt-0.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    {{ __('app.newsletter_new_campaign') }}
                </a>
                <a href="{{ route('emails.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    {{ __('app.newsletter_back') }}
                </a>
            </div>
        </div>

        {{-- Flash messages --}}
        @if(session('queued'))
        <div class="bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 flex items-center gap-3 text-sm text-blue-800">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{!! __('app.newsletter_queued', ['count' => '<strong>'.session('queued').'</strong>']) !!}</span>
        </div>
        @endif
        @if(session('retried'))
        <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 flex items-center gap-3 text-sm text-amber-800">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            <span>{!! __('app.newsletter_retried', ['count' => '<strong>'.session('retried').'</strong>']) !!}</span>
        </div>
        @endif
        @if(session('added_recipient'))
        <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3 flex items-center gap-3 text-sm text-green-800">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ __('app.newsletter_add_recipient_success', ['email' => session('added_recipient')]) }}</span>
        </div>
        @endif
        @if(session('deleted_recipient'))
        <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3 flex items-center gap-3 text-sm text-green-800">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ __('app.newsletter_delete_recipient_success', ['email' => session('deleted_recipient')]) }}</span>
        </div>
        @endif
        @if(session('recipient_delete_error'))
        <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-sm text-amber-800" role="alert">
            {{ session('recipient_delete_error') }}
        </div>
        @endif
        @if($emailCampaign->status === 'sending')
        <p class="text-xs text-slate-500">{{ __('app.newsletter_cancel_help') }}</p>
        @endif

        {{-- Stats cards --}}
        @php
            $total   = $emailCampaign->recipient_count;
            $sent    = $emailCampaign->sent_count;
            $failed  = $emailCampaign->failed_count;
            $pending = $pendingCount;
            $sentPct = $total > 0 ? round($sent / $total * 100) : 0;
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#f1f5f9;">
                    <svg class="w-4.5 h-4.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
                </div>
                <div>
                    <div id="stat-total" class="stat-val text-gray-800">{{ $total }}</div>
                    <div class="stat-lbl">{{ __('app.newsletter_recipients') }}</div>
                </div>
            </div>
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#f0fdf4;">
                    <svg class="w-4.5 h-4.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div id="stat-sent" class="stat-val text-green-700">{{ $sent }}</div>
                    <div id="stat-sent-pct" class="stat-lbl">{{ __('app.newsletter_sent') }} ({{ $sentPct }}%)</div>
                </div>
            </div>
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#fef2f2;">
                    <svg class="w-4.5 h-4.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div id="stat-failed" class="stat-val text-red-600">{{ $failed }}</div>
                    <div class="stat-lbl">{{ __('app.newsletter_failed') }}</div>
                </div>
            </div>
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#fffbeb;">
                    <svg class="w-4.5 h-4.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div id="stat-pending" class="stat-val text-amber-600">{{ $pending }}</div>
                    <div class="stat-lbl">{{ __('app.status_pending') }}</div>
                </div>
            </div>
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#f1f5f9;">
                    <svg class="w-4.5 h-4.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <div>
                    <div id="stat-cancelled" class="stat-val text-slate-600">{{ $cancelledCount }}</div>
                    <div class="stat-lbl">{{ __('app.newsletter_cancelled_count') }}</div>
                </div>
            </div>
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#eff6ff;">
                    <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                </div>
                <div>
                    <div id="stat-opened" class="stat-val text-blue-700">{{ $openedCount }}</div>
                    <div id="stat-open-rate" class="stat-lbl">
                        @if($emailCampaign->open_tracking_enabled)
                            {{ __('app.newsletter_opened') }} ({{ $openRate }}%)
                        @else
                            {{ __('app.newsletter_tracking_disabled') }}
                        @endif
                    </div>
                </div>
            </div>
            <div class="stat-card flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#f5f3ff;">
                    <svg class="w-4.5 h-4.5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h6m-9 8 3-3h11a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14z"/></svg>
                </div>
                <div>
                    <div id="stat-responded" class="stat-val text-violet-700">{{ $respondedCount }}</div>
                    <div id="stat-response-rate" class="stat-lbl">{{ __('app.newsletter_responded') }} ({{ $responseRate }}%)</div>
                </div>
            </div>
        </div>
        @if($emailCampaign->response_type !== 'none')
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">{{ __('app.newsletter_response_results') }}</div>
            <p class="text-sm font-semibold text-gray-700 mb-2">{{ $emailCampaign->response_question }}</p>
            @if($responseBreakdown->isNotEmpty())
                <div class="flex flex-wrap gap-2">
                    @foreach($responseBreakdown as $result)
                        @php
                            $responseLabel = $emailCampaign->response_type === 'yes_no'
                                ? ($result->response_value === 'yes' ? __('app.newsletter_response_yes') : __('app.newsletter_response_no'))
                                : ($result->response_value ?: __('app.newsletter_response_message'));
                        @endphp
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-50 px-3 py-1 text-xs text-violet-800">
                            {{ $responseLabel }}
                            <strong>{{ $result->total }}</strong>
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-gray-400">{{ __('app.newsletter_response_none_yet') }}</p>
            @endif
        </div>
        @endif
        @if($emailCampaign->open_tracking_enabled)
            <p class="-mt-2 text-xs text-gray-400">{{ __('app.newsletter_open_tracking_note') }}</p>
        @endif

        {{-- Progress bar + status --}}
        @if($total > 0)
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                <div class="flex items-center gap-2">
                    <div id="status-dot" class="{{ $emailCampaign->status === 'sending' ? 'sending-pulse' : 'hidden' }}"></div>
                    <span id="status-label">
                        @if($emailCampaign->status === 'sending') {{ __('app.status_sending_dots') }}
                        @elseif($emailCampaign->status === 'completed') {{ __('app.status_completed') }}
                        @elseif($emailCampaign->status === 'partial_failed') {{ __('app.newsletter_completed_with_failed') }}
                        @elseif($emailCampaign->status === 'failed') {{ __('app.newsletter_failed_all') }}
                        @elseif($emailCampaign->status === 'cancelled') {{ __('app.status_cancelled') }}
                        @else {{ $emailCampaign->status }}
                        @endif
                    </span>
                </div>
                <span id="pct-label" class="font-semibold {{ $sentPct === 100 ? 'text-green-700' : ($sentPct >= 50 ? 'text-amber-600' : 'text-red-600') }}">{{ $sentPct }}%</span>
            </div>
            <div class="ratio-bar">
                <div id="progress-fill" class="ratio-fill" style="width:{{ $sentPct }}%;background:{{ $sentPct === 100 ? '#16a34a' : ($sentPct >= 50 ? '#d97706' : '#dc2626') }};"></div>
            </div>
        </div>
        @endif

        {{-- Attachments --}}
        @if($emailCampaign->attachments->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">{{ __('app.newsletter_attachments_sent') }} ({{ $emailCampaign->attachments->count() }})</div>
            <div class="flex flex-wrap gap-2">
                @foreach($emailCampaign->attachments as $attachment)
                <a href="{{ route('emails.attachments.download', [$emailCampaign, $attachment]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-gray-100 text-xs text-gray-700 transition-colors">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H8a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ $attachment->original_filename }}
                    <span class="text-gray-400">({{ number_format($attachment->file_size / 1024, 0) }} KB)</span>
                </a>
                @endforeach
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
                            <span class="text-sm font-semibold text-gray-700">{{ __('app.newsletter_content') }}</span>
                        </div>
                    </div>
                    <div id="email-preview-loading" class="flex items-center justify-center gap-2" style="height:420px;color:#94a3b8;font-size:.82rem;">
                        <div class="preview-spinner"></div> {{ __('app.dt_loading') }}
                    </div>
                    <iframe id="email-preview-frame" class="w-full border-0 hidden" style="height:420px;"></iframe>
                </div>
            </div>

            {{-- Recipients Table --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between" style="background:#f8fafc;">
                        <span class="text-sm font-semibold text-gray-700">{{ __('app.newsletter_recipient_list') }}</span>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-400">{{ __('app.newsletter_total_recipients', ['count' => $recipients->total()]) }}</span>
                            @if($emailCampaign->status !== 'sending' && $pendingCount === 0 && $senderAccounts->isNotEmpty())
                            <button type="button" id="open-add-recipient-modal"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-orange-500 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/></svg>
                                {{ __('app.newsletter_add_recipient') }}
                            </button>
                            @endif
                            <button id="reload-table-btn" onclick="location.reload()"
                                class="hidden text-xs text-blue-600 hover:underline flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                {{ __('app.newsletter_reload_table') }}
                            </button>
                        </div>
                    </div>
                    <table class="w-full text-sm">
                        <thead>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <th class="text-left px-4 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">{{ __('app.newsletter_recipients') }}</th>
                                <th class="text-center px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">{{ __('app.newsletter_type') }}</th>
                                <th class="text-center px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">{{ __('app.status') }}</th>
                                <th class="text-center px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">{{ __('app.newsletter_opened') }}</th>
                                <th class="text-left px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">{{ __('app.newsletter_responded') }}</th>
                                <th class="text-left px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">{{ __('app.newsletter_time') }}</th>
                                <th class="text-center px-3 py-2.5 font-semibold text-gray-500 text-xs uppercase tracking-wide">{{ __('app.actions') }}</th>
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
                                        <span class="text-gray-500 text-xs">{{ __('app.newsletter_manual') }}</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center">
                                    @if($recipient->status === 'sent')
                                        <span class="status-sent">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            {{ __('app.status_sent') }}
                                        </span>
                                    @elseif($recipient->status === 'failed')
                                        <span class="status-failed">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                            {{ __('app.status_failed') }}
                                        </span>
                                    @elseif($recipient->status === 'processing')
                                        <span class="status-processing">{{ __('app.status_sending') }}</span>
                                    @elseif($recipient->status === 'cancelled')
                                        <span class="status-cancelled">{{ __('app.status_cancelled') }}</span>
                                    @else
                                        <span class="status-pending">{{ __('app.status_pending') }}</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center text-xs whitespace-nowrap">
                                    @if($recipient->opened_at)
                                        <span class="font-medium text-blue-700">{{ $recipient->opened_at->format('d M Y, H:i') }}</span>
                                    @elseif($emailCampaign->open_tracking_enabled)
                                        <span class="text-gray-400">{{ __('app.newsletter_not_opened') }}</span>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-xs min-w-48">
                                    @if($recipient->responded_at)
                                        @php
                                            $responseLabel = $emailCampaign->response_type === 'yes_no'
                                                ? ($recipient->response_value === 'yes' ? __('app.newsletter_response_yes') : __('app.newsletter_response_no'))
                                                : ($recipient->response_value ?: __('app.newsletter_response_message'));
                                        @endphp
                                        <div class="font-semibold text-violet-700">{{ $responseLabel }}</div>
                                        @if($recipient->response_message)
                                            <div class="mt-1 max-w-xs whitespace-pre-wrap text-gray-600">{{ Str::limit($recipient->response_message, 220) }}</div>
                                        @endif
                                        <div class="mt-1 text-gray-400">{{ $recipient->responded_at->format('d M Y, H:i') }}</div>
                                    @else
                                        <span class="text-gray-400">{{ __('app.newsletter_not_responded') }}</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-400 whitespace-nowrap">
                                    {{ $recipient->sent_at?->format('d M, H:i') ?? '—' }}
                                </td>
                                <td class="px-3 py-3 text-center">
                                    @if($emailCampaign->status !== 'sending' && $pendingCount === 0)
                                    <form method="POST" action="{{ route('emails.recipients.destroy', [$emailCampaign, $recipient]) }}"
                                        data-confirm-text="{{ __('app.newsletter_delete_recipient_confirm', ['email' => $recipient->recipient_email]) }}"
                                        onsubmit="return window.confirm(this.dataset.confirmText)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-red-200 p-2 text-red-600 transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300" aria-label="{{ __('app.newsletter_delete_recipient') }}" title="{{ __('app.newsletter_delete_recipient') }}">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-xs text-gray-300">—</span>
                                    @endif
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

    @if($senderAccounts->isEmpty())
    <p class="-mt-2 text-xs text-gray-400">{{ __('app.newsletter_add_recipient_sender_missing') }}</p>
    @endif

    {{-- Add one additional recipient to this existing campaign. --}}
    <div id="add-recipient-modal" class="fixed inset-0 z-[1000] hidden items-center justify-center overflow-y-auto bg-slate-900/50 p-4" style="z-index:1000;" aria-hidden="true">
        <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="add-recipient-modal-title">
            <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-5">
                <div>
                    <h3 id="add-recipient-modal-title" class="text-lg font-bold text-slate-800">{{ __('app.newsletter_add_recipient_title') }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ __('app.newsletter_add_recipient_help') }}</p>
                </div>
                <button type="button" data-close-add-recipient-modal aria-label="{{ __('app.newsletter_add_recipient_cancel') }}" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('emails.recipients.store', $emailCampaign) }}" class="space-y-4 px-6 py-5">
                @csrf
                @error('campaign')
                <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">{{ $message }}</div>
                @enderror
                <div>
                    <label for="recipient_name" class="mb-1.5 block text-sm font-medium text-slate-700">{{ __('app.newsletter_add_recipient_name') }}</label>
                    <input id="recipient_name" name="recipient_name" type="text" maxlength="255" value="{{ old('recipient_name') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 shadow-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                    @error('recipient_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="recipient_email" class="mb-1.5 block text-sm font-medium text-slate-700">{{ __('app.newsletter_add_recipient_email') }}</label>
                    <input id="recipient_email" name="recipient_email" type="email" maxlength="255" required value="{{ old('recipient_email') }}" autocomplete="email"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 shadow-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                    @error('recipient_email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email_language" class="mb-1.5 block text-sm font-medium text-slate-700">{{ __('app.newsletter_add_recipient_language') }}</label>
                    <select id="email_language" name="email_language" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 shadow-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                        <option value="id" @selected(old('email_language', $emailCampaign->footer_language ?? 'id') === 'id')>{{ __('app.newsletter_language_id') }}</option>
                        <option value="en" @selected(old('email_language', $emailCampaign->footer_language ?? 'id') === 'en')>{{ __('app.newsletter_language_en') }}</option>
                    </select>
                    <p class="mt-1 text-xs text-slate-500">{{ __('app.newsletter_add_recipient_language_help') }}</p>
                    @error('email_language')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="sender_account_id" class="mb-1.5 block text-sm font-medium text-slate-700">{{ __('app.newsletter_add_recipient_sender') }}</label>
                    <select id="sender_account_id" name="sender_account_id" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 shadow-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                        @foreach($senderAccounts as $senderAccount)
                        <option value="{{ $senderAccount->id }}" @selected((string) old('sender_account_id', $defaultSenderAccountId) === (string) $senderAccount->id)>
                            {{ $senderAccount->label }} &lt;{{ $senderAccount->from_address }}&gt;
                        </option>
                        @endforeach
                    </select>
                    @error('sender_account_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end gap-2 border-t border-gray-100 pt-4">
                    <button type="button" data-close-add-recipient-modal class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">{{ __('app.newsletter_add_recipient_cancel') }}</button>
                    <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">{{ __('app.newsletter_add_recipient_submit') }}</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    (() => {
        // ── Add recipient modal ──────────────────────────────────────
        const addRecipientModal = document.getElementById('add-recipient-modal');
        const addRecipientOpenButton = document.getElementById('open-add-recipient-modal');
        const closeAddRecipientModal = () => {
            if (!addRecipientModal) return;
            addRecipientModal.classList.add('hidden');
            addRecipientModal.classList.remove('flex');
            addRecipientModal.setAttribute('aria-hidden', 'true');
        };
        const openAddRecipientModal = () => {
            if (!addRecipientModal) return;
            addRecipientModal.classList.remove('hidden');
            addRecipientModal.classList.add('flex');
            addRecipientModal.setAttribute('aria-hidden', 'false');
            window.setTimeout(() => document.getElementById('recipient_email')?.focus(), 0);
        };
        addRecipientOpenButton?.addEventListener('click', openAddRecipientModal);
        addRecipientModal?.querySelectorAll('[data-close-add-recipient-modal]').forEach(button => {
            button.addEventListener('click', closeAddRecipientModal);
        });
        addRecipientModal?.addEventListener('click', event => {
            if (event.target === addRecipientModal) closeAddRecipientModal();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeAddRecipientModal();
        });
        @if($errors->has('campaign') || $errors->has('recipient_name') || $errors->has('recipient_email') || $errors->has('sender_account_id') || $errors->has('email_language'))
        openAddRecipientModal();
        @endif

        const newsletterText = {
            previewUnavailable: @json(__('app.newsletter_preview_unavailable')),
            sent: @json(__('app.newsletter_sent')),
            sending: @json(__('app.status_sending_dots')),
            completed: @json(__('app.status_completed')),
            partialFailed: @json(__('app.newsletter_completed_with_failed')),
            failedAll: @json(__('app.newsletter_failed_all')),
            opened: @json(__('app.newsletter_opened')),
            responded: @json(__('app.newsletter_responded')),
        };
        // ── Email preview ────────────────────────────────────────────
        const subject = @json($emailCampaign->subject);
        @php
            $previewBlocks = $emailCampaign->layout_mode === 'blocks' && is_array($emailCampaign->layout_blocks)
                ? [
                    'layout_mode' => 'blocks',
                    'blocks_json' => json_encode($emailCampaign->layout_blocks['blocks'] ?? []),
                    'style_json' => json_encode($emailCampaign->layout_blocks['style'] ?? []),
                ]
                : null;
        @endphp
        const body    = @json($previewBlocks ? '' : $emailCampaign->body);
        const recipient_name_fallback = @json($emailCampaign->recipient_name_fallback ?: __('app.newsletter_default_recipient_name', [], $emailCampaign->footer_language ?? 'id'));
        const from_name = @json($emailCampaign->from_name ?: config('mail.from.name'));
        const sender_account_id = @json($emailCampaign->sender_account_id ?? '');
        const type = @json($recipients->first()?->peer_type ?? 'academic');
        const response_type = @json($emailCampaign->response_type);
        const response_question = @json($emailCampaign->response_question);
        const response_options = @json(implode("\n", $emailCampaign->response_options ?? []));
        const previewUrl = '{{ route('emails.preview.post') }}';
        const csrfToken = '{{ csrf_token() }}';
        const previewParams = { subject, body, recipient_name_fallback, from_name, sender_account_id, type, response_type, response_question, response_options, email_language: @json($emailCampaign->footer_language ?? 'id') };
        @if($previewBlocks)
        // Blocks campaigns re-render from their stored blocks (the rich path would strip the tables).
        const previewLayout = @json($previewBlocks);
        Object.assign(previewParams, previewLayout);
        @endif

        fetch(previewUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams(previewParams),
        })
            .then(r => r.text())
            .then(html => {
                const frame = document.getElementById('email-preview-frame');
                frame.srcdoc = html;
                document.getElementById('email-preview-loading').style.display = 'none';
                frame.classList.remove('hidden');
            })
            .catch(() => {
                document.getElementById('email-preview-loading').innerHTML =
                    '<span style="color:#94a3b8;font-size:.8rem;">' + newsletterText.previewUnavailable + '</span>';
            });

        // ── Live progress polling ────────────────────────────────────
        const progressUrl = '{{ route('emails.progress', $emailCampaign) }}';
        const total       = {{ $emailCampaign->recipient_count }};
        let   isSending   = {{ $emailCampaign->status === 'sending' ? 'true' : 'false' }};
        let   pollTimer   = null;

        function updateUI(data) {
            const sent    = data.sent_count;
            const failed  = data.failed_count;
            const pending = Number(data.pending_count || 0) + Number(data.processing_count || 0);
            const pct     = total > 0 ? Math.round(sent / total * 100) : 0;

            document.getElementById('stat-sent').textContent    = sent;
            document.getElementById('stat-failed').textContent  = failed;
            document.getElementById('stat-pending').textContent = pending;
            document.getElementById('stat-cancelled').textContent = Number(data.cancelled_count || 0);
            document.getElementById('stat-sent-pct').textContent = `${newsletterText.sent} (${pct}%)`;
            const opened = Number(data.opened_count || 0);
            const responded = Number(data.responded_count || 0);
            const engagementBase = Number(data.sent_count || 0);
            document.getElementById('stat-opened').textContent = opened;
            document.getElementById('stat-responded').textContent = responded;
            if ({{ $emailCampaign->open_tracking_enabled ? 'true' : 'false' }}) {
                document.getElementById('stat-open-rate').textContent = `${newsletterText.opened} (${engagementBase ? Math.round(opened / engagementBase * 100) : 0}%)`;
            }
            document.getElementById('stat-response-rate').textContent = `${newsletterText.responded} (${engagementBase ? Math.round(responded / engagementBase * 100) : 0}%)`;

            const fill = document.getElementById('progress-fill');
            if (fill) {
                fill.style.width = pct + '%';
                fill.style.background = pct === 100 ? '#16a34a' : (pct >= 50 ? '#d97706' : '#dc2626');
            }

            const pctLabel = document.getElementById('pct-label');
            if (pctLabel) pctLabel.textContent = pct + '%';

            const dot   = document.getElementById('status-dot');
            const label = document.getElementById('status-label');
            const statusMap = {
                sending:        newsletterText.sending,
                completed:      newsletterText.completed,
                partial_failed: newsletterText.partialFailed,
                failed:         newsletterText.failedAll,
                cancelled:      @json(__('app.status_cancelled')),
            };
            if (label) label.textContent = statusMap[data.status] ?? data.status;
            if (dot) {
                dot.className = data.status === 'sending' ? 'sending-pulse' : 'hidden';
            }

            if (data.status !== 'sending') {
                const wasSending = isSending;
                stopPolling();
                document.getElementById('reload-table-btn')?.classList.remove('hidden');
                if (wasSending) {
                    window.setTimeout(() => window.location.reload(), 500);
                }
            }
        }

        function poll() {
            fetch(progressUrl, { cache: 'no-store', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.json())
                .then(data => {
                    updateUI(data);
                    if (data.status === 'sending') {
                        pollTimer = setTimeout(poll, 3000);
                    }
                })
                .catch(() => {
                    pollTimer = setTimeout(poll, 5000);
                });
        }

        function stopPolling() {
            if (pollTimer) { clearTimeout(pollTimer); pollTimer = null; }
            isSending = false;
        }

        if (isSending) {
            pollTimer = setTimeout(poll, 3000);
        }
    })();
    </script>
</x-app-layout>
