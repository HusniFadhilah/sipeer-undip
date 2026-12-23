<x-app-layout :title="__('app.newsletter_title')">
<style>
.ec-card { background:#fff; border-radius:12px; border:1px solid #e2e8f0; }
.ec-label { display:block; font-size:.72rem; font-weight:700; color:#64748b; letter-spacing:.6px; text-transform:uppercase; margin-bottom:6px; }
.ec-input { width:100%; border:1.5px solid #e2e8f0; border-radius:8px; padding:9px 13px; font-size:.85rem; color:#1e293b; outline:none; transition:border-color .15s,box-shadow .15s; font-family:inherit; background:#fff; }
.ec-input:focus { border-color:#F37021; box-shadow:0 0 0 3px rgba(243,112,33,.1); }
.ec-quick-btn { display:inline-flex; align-items:center; gap:4px; padding:4px 12px; border-radius:999px; font-size:.72rem; font-weight:700; cursor:pointer; border:none; transition:all .13s; }
.ec-var-chip { display:inline-flex; align-items:center; padding:2px 8px; border-radius:5px; font-size:.72rem; font-family:monospace; font-weight:600; background:#f1f5f9; border:1px solid #e2e8f0; color:#475569; cursor:pointer; transition:background .1s; user-select:none; }
.ec-var-chip:hover { background:#e2e8f0; }
#email-editor-toolbar.ql-toolbar.ql-snow { border:1px solid #e2e8f0; border-radius:8px 8px 0 0; background:#f8fafc; }
#email-editor-toolbar.ql-toolbar.ql-snow:not(.hidden) {
    display:flex; flex-wrap:wrap; align-items:center; gap:6px 10px;
    padding:8px 10px; overflow:visible; position:relative; z-index:20; font-family:inherit;
}
#email-editor-toolbar .ql-formats { display:inline-flex; flex:0 0 auto; align-items:center; gap:3px; margin:0; vertical-align:middle; white-space:nowrap; }
#email-editor-toolbar .ql-picker { float:none; flex:0 0 auto; height:34px; }
#email-editor-toolbar .ql-picker.ql-header { width:106px; }
#email-editor-toolbar .ql-picker.ql-font { width:140px; }
#email-editor-toolbar .ql-picker.ql-size { width:72px; }
#email-editor-toolbar .ql-picker-label { display:inline-flex; align-items:center; border:1px solid #dbe3ef; border-radius:7px; height:34px; line-height:32px; padding:0 20px 0 9px; }
#email-editor-toolbar .ql-picker.ql-color .ql-picker-label { padding:2px 4px; }
#email-editor-toolbar .ql-picker-label svg { right:3px; }
#email-editor-toolbar .ql-picker.ql-color .ql-picker-label svg { right:4px; }
#email-editor-toolbar.ql-toolbar button { display:inline-flex; float:none; align-items:center; justify-content:center; width:32px; height:32px; padding:6px; border-radius:6px; }
#email-editor-toolbar.ql-toolbar button:hover { background:#fff7ed; }
#email-editor-toolbar .ql-picker-options {
    z-index:100; max-height:260px; overflow:auto; border:1px solid #dbe3ef !important;
    border-radius:8px; background:#fff; box-shadow:0 10px 24px rgba(15,23,42,.16);
}
#email-editor-toolbar .ql-picker.ql-color .ql-picker-options { left:auto; right:0; width:152px; }
#email-editor-toolbar .ql-picker.ql-expanded .ql-picker-label { border-color:#F37021; color:#334155; background:#fff; }
#email-editor-toolbar .ql-picker.ql-expanded .ql-picker-options { z-index:100; }
#email-body-editor.ql-container.ql-snow { border:1px solid #e2e8f0; border-top:0; border-radius:0 0 8px 8px; font-family:inherit; font-size:.9rem; }
#email-body-editor .ql-editor { min-height:340px; max-height:600px; overflow-y:auto; line-height:1.65; }
#email-body-editor .ql-editor img { max-width:100%; height:auto; }
#email-body-editor .ql-editor.ql-blank::before { color:#94a3b8; font-style:normal; }
@media (max-width:640px) {
    #email-editor-toolbar.ql-toolbar.ql-snow:not(.hidden) { gap:6px; padding:8px; }
    #email-editor-toolbar .ql-picker.ql-font { width:128px; }
    #email-editor-toolbar .ql-picker.ql-header { width:98px; }
}
.ec-editor-invalid .ql-editor { border-color:#ef4444 !important; box-shadow:0 0 0 3px rgba(239,68,68,.1) !important; }
.ec-editor-status { min-height:1rem; color:#64748b; font-size:.72rem; }
.recip-badge { display:inline-flex; align-items:center; gap:4px; padding:2px 9px; border-radius:999px; font-size:.72rem; font-weight:700; }
.recip-badge-ac { background:#dbeafe; color:#1d4ed8; }
.recip-badge-em { background:#fff7ed; color:#c2410c; }
.ec-preview-ph { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:12px; height:460px; color:#cbd5e1; }
.ec-spinner { width:20px;height:20px;border:2.5px solid #fed7aa;border-top-color:#F37021;border-radius:50%;animation:spin .65s linear infinite; }
@keyframes spin { to { transform:rotate(360deg); } }
.ec-mode-switch { display:inline-flex; padding:3px; border-radius:10px; background:#f1f5f9; border:1px solid #e2e8f0; gap:2px; }
.ec-mode-switch button { padding:6px 14px; border-radius:8px; font-size:.78rem; font-weight:700; color:#475569; border:none; background:transparent; cursor:pointer; }
.ec-mode-switch button[aria-pressed="true"] { background:#fff; color:#c2410c; box-shadow:0 1px 3px rgba(15,23,42,.12); }
.ec-mode-switch button:focus-visible, .ec-btn-secondary:focus-visible, .ec-btn-danger:focus-visible, .ec-icon-btn:focus-visible, .ec-block-toggle:focus-visible { outline:2px solid #F37021; outline-offset:2px; }
.ec-btn-secondary, .ec-btn-danger { display:inline-flex; align-items:center; gap:4px; padding:8px 12px; border-radius:8px; font-size:.78rem; font-weight:700; border:1px solid #e2e8f0; background:#fff; color:#334155; cursor:pointer; white-space:nowrap; }
.ec-btn-secondary:hover { background:#fff7ed; border-color:#fed7aa; }
.ec-btn-danger { color:#b91c1c; }
.ec-btn-danger:hover:not(:disabled) { background:#fef2f2; border-color:#fecaca; }
.ec-btn-secondary:disabled, .ec-btn-danger:disabled, .ec-icon-btn:disabled { opacity:.45; cursor:not-allowed; }
.ec-block-card { border:1px solid #e2e8f0; border-radius:10px; background:#fff; }
.ec-block-head { display:flex; align-items:center; gap:6px; padding:6px 8px; }
.ec-block-toggle { flex:1; min-width:0; display:flex; align-items:center; gap:8px; text-align:left; padding:6px; border:none; background:transparent; border-radius:6px; cursor:pointer; font-size:.82rem; font-weight:700; color:#1e293b; }
.ec-block-toggle .ec-block-summary { font-weight:400; color:#94a3b8; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.ec-block-toggle .ec-chevron { transition:transform .15s; color:#94a3b8; }
.ec-block-toggle[aria-expanded="true"] .ec-chevron { transform:rotate(90deg); }
.ec-icon-btn { width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center; border-radius:6px; border:1px solid #e2e8f0; background:#fff; color:#475569; cursor:pointer; font-size:.9rem; flex-shrink:0; }
.ec-icon-btn:hover:not(:disabled) { background:#f8fafc; }
.ec-icon-btn.ec-danger:hover:not(:disabled) { color:#b91c1c; background:#fef2f2; }
.ec-block-body { border-top:1px solid #f1f5f9; padding:12px; }
.ec-subcard { border:1px dashed #e2e8f0; border-radius:8px; padding:10px; background:#f8fafc; }
.ec-color { width:44px; height:38px; padding:2px; border:1.5px solid #e2e8f0; border-radius:8px; background:#fff; cursor:pointer; }
.result-sent { background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:14px 18px; }
.result-fail { background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:14px 18px; }
</style>

    @php
        $oldCsvIds = collect(explode(',', (string) old('recipient_ids_csv', '')))->filter()->map(fn ($id) => (int) $id);
        $preselectedIds = $oldCsvIds->isNotEmpty()
            ? $oldCsvIds->all()
            : collect(old('recipient_ids', $selectedIds ?? []))->map(fn ($id) => (int) $id)->all();
        // Block builder state: old input (after a failed send) wins over the reused campaign layout.
        $layoutMode = old('layout_mode', $initialLayout ? 'blocks' : 'rich') === 'blocks' ? 'blocks' : 'rich';
        $initialBlocksJson = (string) old('blocks_json', $initialLayout ? json_encode($initialLayout['layout_blocks']['blocks'] ?? []) : '');
        $initialStyleJson = (string) old('style_json', $initialLayout ? json_encode($initialLayout['layout_blocks']['style'] ?? []) : '');
        $initialTemplateId = (string) old('newsletter_template_id', $initialLayout['newsletter_template_id'] ?? '');
        $isBlocksMode = $layoutMode === 'blocks';
    @endphp
    <div class="space-y-4">

        {{-- Header --}}
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#fff4ed;">
                    <svg class="w-5 h-5" fill="none" stroke="#F37021" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">{{ __('app.newsletter_compose_title') }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ __('app.newsletter_sender_by_type') }}</p>
                </div>
            </div>
            <a href="{{ route('emails.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ __('app.newsletter_history') }}
            </a>
        </div>

        {{-- Result: sent --}}
        @if(session('email_sent') && count(session('email_sent')) > 0)
        <div class="result-sent">
            <div class="flex items-center gap-2 text-green-700 font-semibold text-sm mb-1">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ __('app.newsletter_sent_count', ['count' => count(session('email_sent'))]) }}
            </div>
            <p class="text-xs text-green-600 leading-relaxed">{{ implode(', ', session('email_sent')) }}</p>
        </div>
        @endif

        {{-- Result: failed --}}
        @if(session('email_failed') && count(session('email_failed')) > 0)
        <div class="result-fail">
            <div class="flex items-center gap-2 text-red-700 font-semibold text-sm mb-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ __('app.newsletter_failed_count', ['count' => count(session('email_failed'))]) }}
            </div>
            <div class="space-y-1.5">
                @foreach(session('email_failed') as $f)
                <div class="bg-red-100 rounded-lg px-3 py-2 text-xs">
                    <span class="font-semibold text-red-800">{{ $f['email'] }}</span>
                    @if($f['name'])<span class="text-red-400"> ({{ $f['name'] }})</span>@endif
                    <span class="block text-red-500 font-mono mt-0.5">{{ $f['error'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <script type="application/json" id="newsletter-templates-data">{!! json_encode(['templates' => $newsletterTemplates, 'initial' => $initialLayout], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

        <form method="POST" action="{{ route('emails.send') }}" id="email-form" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 items-start">

                {{-- LEFT: Compose --}}
                <div class="lg:col-span-3 space-y-4">

                    {{-- Recipients --}}
                    <div class="ec-card p-5">
                        <div class="flex items-start justify-between mb-3 gap-2 flex-wrap">
                            <div>
                                <span class="ec-label">{{ __('app.newsletter_recipient_email') }}</span>
                                <div class="flex items-center gap-2 mt-1 flex-wrap" id="recip-badges">
                                    <span class="text-xs text-gray-400" id="recip-count-text">{{ __('app.newsletter_no_recipient_selected') }}</span>
                                    <span id="sel-badge-ac" class="recip-badge recip-badge-ac hidden">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13M7.5 5C5.754 5 4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"/></svg>
                                        <span id="cnt-ac">0</span> Academic
                                    </span>
                                    <span id="sel-badge-em" class="recip-badge recip-badge-em hidden">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m4-14h1m4 0h1m-6 4h1m4 0h1"/></svg>
                                        <span id="cnt-em">0</span> Employer
                                    </span>
                                    <span id="sel-badge-custom" class="recip-badge bg-gray-100 text-gray-600 hidden">
                                        <span id="cnt-custom">0</span> {{ __('app.newsletter_manual_badge') }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <button type="button" id="btn-select-academic" class="ec-quick-btn bg-blue-50 text-blue-700 hover:bg-blue-100">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    {{ __('app.newsletter_select_all_academic') }}
                                </button>
                                <button type="button" id="btn-select-employer" class="ec-quick-btn bg-orange-50 text-orange-600 hover:bg-orange-100">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    {{ __('app.newsletter_select_all_employer') }}
                                </button>
                                <button type="button" id="btn-clear-all" class="ec-quick-btn bg-gray-100 text-gray-500 hover:bg-gray-200">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    {{ __('app.newsletter_clear') }}
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="recipient_ids_csv" id="recipient-ids-csv" value="">
                        <select name="recipient_ids[]" id="recipient-select" multiple data-filter-multiple
                            class="w-full border border-gray-300 rounded-lg text-sm"
                            data-placeholder="{{ __('app.newsletter_recipient_placeholder') }}">
                            <optgroup label="Academic Peer ({{ $academicEmails->count() }})">
                                @foreach($academicEmails as $r)
                                <option value="{{ $r->id }}" data-type="academic" data-email="{{ $r->email }}"
                                    {{ in_array($r->id, $preselectedIds, true) ? 'selected' : '' }}>
                                    {{ $r->full_name ?: trim($r->first_name.' '.$r->last_name) ?: $r->email }} — {{ $r->email }}{{ $r->institution ? ' ('.$r->institution.')' : '' }}{{ $r->faculty ? ' ['.$r->faculty->code.']' : '' }}
                                </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Employer Peer ({{ $employerEmails->count() }})">
                                @foreach($employerEmails as $r)
                                <option value="{{ $r->id }}" data-type="employer" data-email="{{ $r->email }}"
                                    {{ in_array($r->id, $preselectedIds, true) ? 'selected' : '' }}>
                                    {{ $r->full_name ?: trim($r->first_name.' '.$r->last_name) ?: $r->email }} — {{ $r->email }}{{ $r->company ? ' ('.$r->company.')' : '' }}{{ $r->faculty ? ' ['.$r->faculty->code.']' : '' }}
                                </option>
                                @endforeach
                            </optgroup>
                        </select>
                        @error('recipient_ids')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                        <div class="mt-4">
                            <label for="custom-recipient-emails" class="ec-label">{{ __('app.newsletter_custom_emails') }}</label>
                            <textarea name="custom_emails" id="custom-recipient-emails" rows="3" maxlength="50000"
                                class="ec-input" placeholder="{{ __('app.newsletter_custom_emails_placeholder') }}">{{ old('custom_emails') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">{{ __('app.newsletter_custom_emails_hint') }}</p>
                            @error('custom_emails')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Subject + Body --}}
                    <div class="ec-card p-5 space-y-4">

                        <div>
                            <label class="ec-label" for="sender-account">{{ __('sender.account') }}</label>
                            <div class="flex items-stretch gap-2">
                                <select name="sender_account_id" id="sender-account" class="ec-input min-w-0 flex-1">
                                    <option value="">{{ __('sender.automatic') }}</option>
                                    @foreach($senderAccounts as $savedSender)
                                        <option value="{{ $savedSender->id }}" data-from-name="{{ $savedSender->from_name }}"
                                            @selected((string) old('sender_account_id', $template?->sender_account_id) === (string) $savedSender->id)>
                                            {{ $savedSender->label }} — {{ $savedSender->from_address }}
                                        </option>
                                    @endforeach
                                </select>
                                @if(Auth::user()->isSuperAdmin())
                                    <a href="{{ route('newsletter-senders.index') }}"
                                        class="inline-flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-lg text-white transition hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-orange-300 px-2"
                                        style="background-color:#F37021"
                                        aria-label="{{ __('sender.manage') }}" title="{{ __('sender.manage') }}">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.651-1.651a2.1 2.1 0 013 2.97L9.823 17.496a4.2 4.2 0 01-1.772 1.05l-3.734 1.185 1.185-3.734a4.2 4.2 0 011.05-1.772L16.862 4.487z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            <p id="custom-sender-required" class="hidden text-xs text-orange-700 bg-orange-50 rounded-lg px-3 py-2 mb-2">{{ __('app.newsletter_custom_sender_required') }}</p>
                            @error('sender_account_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            <label class="ec-label mt-3" for="email-from-name">{{ __('app.newsletter_from_name') }}</label>
                            <input type="text" name="from_name" id="email-from-name" maxlength="255"
                                value="{{ old('from_name', $template?->from_name ?: config('newsletter.default_from_name', 'Universitas Diponegoro')) }}"
                                class="ec-input" required>
                            @error('from_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            <p class="text-xs text-gray-500 mt-2">{{ __('app.newsletter_sender_by_type') }}</p>
                            @foreach($senderAddresses as $type => $address)
                                <p class="text-xs text-gray-500">{{ ucfirst($type) }} Peer: <span class="font-mono">{{ $address }}</span></p>
                            @endforeach
                            @error('sender')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-4">
                            <label class="ec-label" for="email-language">{{ __('app.newsletter_email_language') }}</label>
                            <select id="email-language" name="email_language" class="ec-input">
                                <option value="id" @selected($emailLanguage === 'id')>{{ __('app.newsletter_language_id') }}</option>
                                <option value="en" @selected($emailLanguage === 'en')>{{ __('app.newsletter_language_en') }}</option>
                            </select>
                            <p class="mt-2 text-xs text-gray-500">{{ __('app.newsletter_translation_hint') }}</p>
                            <p id="email-translation-status" class="mt-2 text-xs text-blue-700" role="status" aria-live="polite"></p>
                        </div>

                        <div>
                            <label class="ec-label" for="recipient-name-fallback">{{ __('app.newsletter_recipient_name_fallback') }}</label>
                            <input type="text" name="recipient_name_fallback" id="recipient-name-fallback" maxlength="255"
                                value="{{ $recipientNameFallback }}" class="ec-input" required>
                            <p class="text-xs text-gray-500 mt-1">{{ __('app.newsletter_recipient_name_fallback_hint') }}</p>
                            @error('recipient_name_fallback')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Subject --}}
                        <div>
                            <label class="ec-label" for="email-subject-prefix">{{ __('app.newsletter_subject_prefix') }}</label>
                            <input type="text" name="subject_prefix" id="email-subject-prefix" maxlength="100"
                                value="{{ $templateSubjectPrefix }}"
                                placeholder="{{ __('app.newsletter_subject_prefix_placeholder') }}"
                                class="ec-input">
                            <p class="text-xs text-gray-500 mt-1">{{ __('app.newsletter_subject_prefix_hint') }}</p>
                            @error('subject_prefix')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="ec-label" for="email-subject">{{ __('app.newsletter_subject_email') }}</label>
                            <input type="text" name="subject" id="email-subject"
                                value="{{ $templateSubject }}"
                                placeholder="{{ __('app.newsletter_subject_placeholder') }}"
                                class="ec-input" required>
                            @error('subject')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Body: free text (Quill) or block builder --}}
                        <div>
                            <input type="hidden" name="layout_mode" id="layout-mode" value="{{ $layoutMode }}">
                            <input type="hidden" name="blocks_json" id="blocks-json" value="{{ $initialBlocksJson }}" @disabled(! $isBlocksMode)>
                            <input type="hidden" name="style_json" id="style-json" value="{{ $initialStyleJson }}" @disabled(! $isBlocksMode)>
                            <input type="hidden" name="newsletter_template_id" id="newsletter-template-id" value="{{ $initialTemplateId }}" @disabled(! $isBlocksMode)>
                            <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                                <span class="ec-label mb-0" id="layout-mode-label">{{ __('newsletter_blocks.mode_label') }}</span>
                                <div class="ec-mode-switch" role="group" aria-labelledby="layout-mode-label">
                                    <button type="button" id="layout-mode-rich" data-mode="rich" aria-pressed="{{ $isBlocksMode ? 'false' : 'true' }}">{{ __('newsletter_blocks.mode_rich') }}</button>
                                    <button type="button" id="layout-mode-blocks" data-mode="blocks" aria-pressed="{{ $isBlocksMode ? 'true' : 'false' }}">{{ __('newsletter_blocks.mode_blocks') }}</button>
                                </div>
                            </div>
                            @error('blocks_json')<p class="text-xs text-red-500 mb-2">{{ $message }}</p>@enderror
                            @error('newsletter_template_id')<p class="text-xs text-red-500 mb-2">{{ $message }}</p>@enderror

                            {{-- Block builder --}}
                            <div id="block-builder-section" class="space-y-4 {{ $isBlocksMode ? '' : 'hidden' }}">
                                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 space-y-2">
                                    <label class="ec-label" for="block-template-select">{{ __('newsletter_blocks.template_label') }}</label>
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <select id="block-template-select" class="ec-input sm:flex-1 min-w-0" data-select2="false" aria-describedby="block-template-hint">
                                            <option value="">{{ __('newsletter_blocks.template_placeholder') }}</option>
                                            @foreach($newsletterTemplates as $newsletterTemplate)
                                            <option value="{{ $newsletterTemplate->id }}" data-system="{{ $newsletterTemplate->is_system ? '1' : '0' }}">{{ $newsletterTemplate->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="flex gap-2 flex-wrap">
                                            <button type="button" id="btn-save-block-template" class="ec-btn-secondary">{{ __('newsletter_blocks.save_template') }}</button>
                                            <button type="button" id="btn-delete-block-template" class="ec-btn-danger" disabled>{{ __('newsletter_blocks.delete_template') }}</button>
                                        </div>
                                    </div>
                                    <p id="block-template-hint" class="text-xs text-gray-500">{{ __('newsletter_blocks.template_hint') }}</p>
                                    <p id="block-template-status" class="ec-editor-status" role="status" aria-live="polite"></p>
                                </div>
                                <div id="block-builder" role="region" aria-label="{{ __('newsletter_blocks.builder_label') }}"
                                    data-upload-url="{{ route('emails.editor-images.store') }}"
                                    data-template-store-url="{{ route('emails.templates.store') }}"
                                    data-template-destroy-url="{{ route('emails.templates.destroy', ['newsletterTemplate' => '__ID__']) }}"></div>
                                <p id="block-builder-error" class="hidden text-xs text-red-500" role="alert">{{ __('newsletter_blocks.blocks_required') }}</p>
                                <script type="application/json" id="newsletter-blocks-text">{!! json_encode(__('newsletter_blocks'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
                            </div>

                            {{-- Free text (Quill) --}}
                            <div id="rich-editor-section" class="{{ $isBlocksMode ? 'hidden' : '' }}">
                            <div class="flex items-center justify-between mb-1.5 flex-wrap gap-2">
                                <label class="ec-label mb-0">{{ __('app.newsletter_body') }}</label>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs text-gray-400">{{ __('app.newsletter_variables') }}</span>
                                    <button type="button" class="ec-var-chip" data-var="{name}" title="{{ __('app.newsletter_var_name_title') }}">{name}</button>
                                    <button type="button" class="ec-var-chip" data-var="{type}" title="{{ __('app.newsletter_var_type_title') }}">{type}</button>
                                </div>
                            </div>
                            <div id="email-editor-toolbar" class="ql-toolbar ql-snow hidden" role="toolbar" aria-label="{{ __('app.newsletter_editor_toolbar') }}">
                                <span class="ql-formats">
                                    <select class="ql-font" aria-label="{{ __('newsletter_template.font_family') }}">
                                        <option value="Arial" selected>Arial</option><option value="Georgia">Georgia</option><option value="Times New Roman">Times New Roman</option><option value="Tahoma">Tahoma</option><option value="Verdana">Verdana</option>
                                    </select>
                                    <select class="ql-size" aria-label="{{ __('newsletter_template.font_size') }}">
                                        <option value="10px">10</option><option value="12px">12</option><option value="14px" selected>14</option><option value="16px">16</option><option value="18px">18</option><option value="20px">20</option><option value="24px">24</option><option value="28px">28</option><option value="32px">32</option>
                                    </select>
                                </span>
                                <span class="ql-formats">
                                    <select class="ql-header" aria-label="{{ __('app.newsletter_editor_heading') }}">
                                        <option selected></option>
                                        <option value="1">{{ __('app.newsletter_editor_heading') }} 1</option>
                                        <option value="2">{{ __('app.newsletter_editor_heading') }} 2</option>
                                        <option value="3">{{ __('app.newsletter_editor_heading') }} 3</option>
                                    </select>
                                </span>
                                <span class="ql-formats">
                                    <button type="button" class="ql-bold" aria-label="{{ __('app.newsletter_editor_bold') }}"></button>
                                    <button type="button" class="ql-italic" aria-label="{{ __('app.newsletter_editor_italic') }}"></button>
                                    <button type="button" class="ql-underline" aria-label="{{ __('app.newsletter_editor_underline') }}"></button>
                                    <button type="button" class="ql-strike" aria-label="{{ __('app.newsletter_editor_strike') }}"></button>
                                    <select class="ql-color" aria-label="Warna teks"><option selected></option><option value="#0f172a"></option><option value="#334155"></option><option value="#f37021"></option><option value="#2563eb"></option><option value="#15803d"></option><option value="#dc2626"></option></select>
                                </span>
                                <span class="ql-formats">
                                    <button type="button" class="ql-list" value="ordered" aria-label="{{ __('app.newsletter_editor_numbered') }}"></button>
                                    <button type="button" class="ql-list" value="bullet" aria-label="{{ __('app.newsletter_editor_bullets') }}"></button>
                                    <button type="button" class="ql-blockquote" aria-label="{{ __('app.newsletter_editor_quote') }}"></button>
                                </span>
                                <span class="ql-formats">
                                    <button type="button" class="ql-link" aria-label="{{ __('app.newsletter_editor_link') }}"></button>
                                    <button type="button" class="ql-image" aria-label="{{ __('app.newsletter_editor_image') }}"></button>
                                    <button type="button" class="ql-clean" aria-label="{{ __('app.newsletter_editor_clear') }}"></button>
                                </span>
                            </div>
                            <div id="email-body-editor" class="hidden" role="textbox" aria-multiline="true" aria-label="{{ __('app.newsletter_body') }}"
                                data-placeholder="{{ __('app.newsletter_body_placeholder') }}"
                                data-upload-url="{{ route('emails.editor-images.store') }}"
                                data-image-uploading="{{ __('app.newsletter_editor_uploading_image') }}"
                                data-image-error="{{ __('app.newsletter_editor_image_error') }}"
                                data-image-alt-prompt="{{ __('app.newsletter_editor_image_alt_prompt') }}"></div>
                            <input type="file" id="email-editor-image-upload" class="hidden" accept="image/jpeg,image/png,image/gif,image/webp">
                            <p id="email-editor-image-status" class="ec-editor-status" role="status" aria-live="polite"></p>
                            <textarea name="body" id="email-body" rows="14"
                                placeholder="{{ __('app.newsletter_body_placeholder') }}"
                                class="ec-input resize-y" aria-label="{{ __('app.newsletter_body') }}" @required(! $isBlocksMode) @disabled($isBlocksMode)>{{ old('body', $initialBody) }}</textarea>
                            <p id="email-editor-empty-error" class="hidden text-xs text-red-500 mt-1">{{ __('app.newsletter_body_required') }}</p>
                            @error('body')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                            </div>
                        </div>

                        {{-- Open tracking and custom recipient responses --}}
                        <div class="border-t border-gray-100 pt-4 space-y-4">
                            <label class="flex items-start gap-2 text-sm font-semibold text-gray-700">
                                <input type="hidden" name="open_tracking_enabled" value="0">
                                <input type="checkbox" name="open_tracking_enabled" value="1" @checked($openTrackingEnabled)
                                    class="mt-0.5 rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                                <span>
                                    {{ __('app.newsletter_track_opens') }}
                                    <span class="block mt-1 text-xs font-normal text-gray-500">{{ __('app.newsletter_track_opens_hint') }}</span>
                                </span>
                            </label>

                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 space-y-3">
                                <h3 class="text-sm font-bold text-gray-700">{{ __('app.newsletter_response_settings') }}</h3>
                                <div>
                                    <label class="ec-label" for="response-type">{{ __('app.newsletter_response_type') }}</label>
                                    <select id="response-type" name="response_type" class="ec-input">
                                        <option value="none" @selected($responseType === 'none')>{{ __('app.newsletter_response_none') }}</option>
                                        <option value="yes_no" @selected($responseType === 'yes_no')>{{ __('app.newsletter_response_yes_no_type') }}</option>
                                        <option value="options" @selected($responseType === 'options')>{{ __('app.newsletter_response_options_type') }}</option>
                                        <option value="message" @selected($responseType === 'message')>{{ __('app.newsletter_response_message_type') }}</option>
                                    </select>
                                </div>
                                <div id="response-question-wrap" class="{{ $responseType === 'none' ? 'hidden' : '' }}">
                                    <label class="ec-label" for="response-question">{{ __('app.newsletter_response_question') }}</label>
                                    <input id="response-question" name="response_question" value="{{ $responseQuestion }}"
                                        placeholder="{{ __('app.newsletter_response_question_hint') }}" class="ec-input" maxlength="500">
                                    @error('response_question')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div id="response-options-wrap" class="{{ $responseType === 'options' ? '' : 'hidden' }}">
                                    <label class="ec-label" for="response-options">{{ __('app.newsletter_response_options') }}</label>
                                    <textarea id="response-options" name="response_options" rows="4" class="ec-input resize-y"
                                        placeholder="{{ __('app.newsletter_response_option_example') }}" @disabled($responseType !== 'options')>{{ $responseOptionsText }}</textarea>
                                    <p class="mt-1 text-xs text-gray-500">{{ __('app.newsletter_response_options_hint') }}</p>
                                    @error('response_options')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2.5 pt-2 border-t border-gray-100 flex-wrap">
                            <button type="submit" id="btn-send"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-bold text-white shadow-sm transition-all"
                                style="background:#F37021;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                {{ __('app.newsletter_send_email') }}
                            </button>
                            <button type="button" id="btn-preview"
                                class="inline-flex items-center gap-2 bg-slate-100 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-semibold hover:bg-slate-200 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                {{ __('app.newsletter_preview_modal') }}
                            </button>
                            <button type="button" id="btn-refresh-preview-side"
                                class="inline-flex items-center gap-2 bg-gray-100 text-gray-600 px-3 py-2.5 rounded-lg text-sm font-semibold hover:bg-gray-200 transition-all">
                                ↻ {{ __('app.newsletter_update_preview') }}
                            </button>
                        </div>
                    </div>

                    {{-- Attachments --}}
                    <div class="ec-card p-5">
                        <div class="flex items-center justify-between mb-2 flex-wrap gap-2">
                            <span class="ec-label mb-0">{{ __('app.newsletter_attachments') }}</span>
                            <span class="text-xs text-gray-400">{{ __('app.newsletter_attachments_hint', ['count' => \App\Http\Controllers\EmailController::MAX_ATTACHMENTS, 'size' => \App\Http\Controllers\EmailController::MAX_ATTACHMENT_KB / 1024, 'types' => \App\Http\Controllers\EmailController::ALLOWED_ATTACHMENT_MIMES]) }}</span>
                        </div>

                        @if($templateAttachments->isNotEmpty())
                        <div class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-3">
                            {{ __('app.newsletter_attachment_from_template') }}
                            <span class="font-medium">{{ $templateAttachments->pluck('original_filename')->implode(', ') }}</span>
                        </div>
                        @endif

                        <div id="attachment-rows" class="space-y-2"></div>

                        <button type="button" id="add-attachment-btn"
                            class="mt-3 w-full border-2 border-dashed border-gray-300 hover:border-orange-400 text-gray-400 hover:text-orange-500 rounded-xl py-2.5 text-sm font-medium transition-colors">
                            + {{ __('app.newsletter_attachment_add') }}
                        </button>
                        @error('attachments')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- RIGHT: Preview panel --}}
                <div class="lg:col-span-2">
                    <div class="ec-card overflow-hidden sticky top-20">
                        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between" style="background:#f8fafc;">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span class="text-sm font-semibold text-gray-700">{{ __('app.newsletter_preview_email') }}</span>
                            </div>
                            <button type="button" id="btn-refresh-preview"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition-all">
                                ↻ {{ __('app.btn_refresh') }}
                            </button>
                        </div>

                        {{-- Placeholder --}}
                        <div id="preview-placeholder" class="ec-preview-ph">
                            <svg class="w-14 h-14 opacity-[0.12]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <div class="text-center">
                                <p class="text-sm font-semibold text-gray-400">{{ __('app.newsletter_no_preview') }}</p>
                                <p class="text-xs text-gray-300 mt-1">{{ __('app.newsletter_preview_hint', ['refresh' => '↻ ' . __('app.btn_refresh'), 'update' => __('app.newsletter_update_preview')]) }}</p>
                            </div>
                        </div>

                        {{-- Loading --}}
                        <div id="preview-loading" class="hidden" style="height:460px;display:none;align-items:center;justify-content:center;gap:10px;color:#94a3b8;font-size:.82rem;">
                            <div class="ec-spinner"></div>
                            {{ __('app.newsletter_loading_preview') }}
                        </div>

                        <iframe id="preview-frame" class="w-full border-0 hidden" style="height:460px;"></iframe>
                    </div>
                </div>

            </div>
        </form>
    </div>

    {{-- Preview Modal --}}
    <div id="preview-modal" class="fixed inset-0 z-50 hidden" style="background:rgba(15,23,42,.6);backdrop-filter:blur(2px);">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col" style="max-height:90vh;">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 flex-shrink-0">
                    <div>
                        <p class="font-bold text-gray-800 text-sm">{{ __('app.newsletter_preview_email') }}</p>
                        <p class="text-xs text-gray-400 mt-0.5" id="modal-preview-subject"></p>
                    </div>
                    <button type="button" id="close-preview-modal" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-hidden" style="min-height:480px;">
                    <iframe id="modal-preview-frame" class="w-full border-0" style="height:540px;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
    (() => {
        const newsletterText = {
            recipientPlaceholder: @json(__('app.newsletter_recipient_placeholder')),
            noRecipientSelected: @json(__('app.newsletter_no_recipient_selected')),
            recipientSelected: @json(__('app.newsletter_recipient_selected', ['count' => ':count'])),
            manualBreakdown: @json(__('app.newsletter_manual_breakdown', ['count' => ':count'])),
            withoutSubject: @json(__('app.newsletter_without_subject')),
            confirmTitle: @json(__('app.newsletter_send_confirm_title')),
            confirmHtml: @json(__('app.newsletter_send_confirm_html', ['count' => ':count', 'breakdown' => ':breakdown'])),
            confirmButton: @json(__('app.newsletter_send_confirm_button')),
            cancelButton: @json(__('app.btn_cancel')),
            sendingButton: @json(__('app.newsletter_sending_button')),
            translationLoading: @json(__('app.newsletter_translation_loading')),
            translationDone: @json(__('app.newsletter_translation_done')),
            translationFailed: @json(__('app.newsletter_translation_failed')),
            languageEnglish: @json(__('app.newsletter_language_en')),
            languageIndonesian: @json(__('app.newsletter_language_id')),
        };
        const initialBodyHtml = @json($initialBodyHtml);
        window.SIPEER_NEWSLETTER_INITIAL_BODY_HTML = initialBodyHtml;

        // app.js is a deferred module, so jQuery/select2 do not exist yet while this inline
        // script is parsed. Wait for app.js' ready event before touching them.
        const recipientSelect = document.getElementById('recipient-select');
        function initRecipientSelect() {
            const $ = window.jQuery;
            if (!$ || !$.fn || !$.fn.select2) return;
            const $select = $(recipientSelect);
            if ($select.data('select2')) $select.select2('destroy');
            $select.select2({
                placeholder: newsletterText.recipientPlaceholder,
                allowClear: true,
                closeOnSelect: false,
                width: '100%',
            });
            $select.off('change.newsletter').on('change.newsletter', updateCount);
            updateCount();
        }
        if (window.jQuery?.fn?.select2) initRecipientSelect();
        else window.addEventListener('sipeer:ready', initRecipientSelect, { once: true });

        function selectRecipientsByType(type) {
            Array.from(recipientSelect.options).forEach(option => {
                if (option.dataset.type === type) option.selected = true;
            });
            // One change event after all options are marked: select2 re-renders once.
            if (window.jQuery) window.jQuery(recipientSelect).trigger('change');
            else recipientSelect.dispatchEvent(new Event('change', { bubbles: true }));
            updateCount();
        }

        function manualEmails() {
            const field = document.getElementById('custom-recipient-emails');
            const selected = new Set(Array.from(document.getElementById('recipient-select').selectedOptions)
                .map(option => (option.dataset.email || '').trim().toLowerCase()));
            const unique = new Map();
            (field.value.match(/[^,;\s]+/g) || []).forEach(value => {
                const email = value.trim();
                const key = email.toLowerCase();
                if (email && !selected.has(key) && !unique.has(key)) unique.set(key, email);
            });
            return Array.from(unique.values());
        }

        function updateCount() {
            const sel = document.getElementById('recipient-select');
            const opts = Array.from(sel.selectedOptions);
            const manualCount = manualEmails().length;
            const total = opts.length + manualCount;
            const ac = opts.filter(o => o.dataset.type === 'academic').length;
            const em = opts.filter(o => o.dataset.type === 'employer').length;

            document.getElementById('recip-count-text').textContent = total > 0
                ? newsletterText.recipientSelected.replace(':count', total)
                : newsletterText.noRecipientSelected;

            const badgeAc = document.getElementById('sel-badge-ac');
            const badgeEm = document.getElementById('sel-badge-em');
            // Always write the count: the badges stay visible even with the hidden class,
            // so a stale number would otherwise remain after Hapus / deselect.
            document.getElementById('cnt-ac').textContent = ac;
            badgeAc.classList.toggle('hidden', ac === 0);
            document.getElementById('cnt-em').textContent = em;
            badgeEm.classList.toggle('hidden', em === 0);
            const badgeCustom = document.getElementById('sel-badge-custom');
            document.getElementById('cnt-custom').textContent = manualCount;
            badgeCustom.classList.toggle('hidden', manualCount === 0);
            document.getElementById('custom-sender-required').classList.toggle('hidden', manualCount === 0 || document.getElementById('sender-account').value !== '');
        }

        document.getElementById('custom-recipient-emails').addEventListener('input', updateCount);
        document.getElementById('sender-account').addEventListener('change', updateCount);

        // Quick-select buttons
        document.getElementById('btn-select-academic').addEventListener('click', () => selectRecipientsByType('academic'));
        document.getElementById('btn-select-employer').addEventListener('click', () => selectRecipientsByType('employer'));
        document.getElementById('btn-clear-all').addEventListener('click', () => {
            Array.from(recipientSelect.options).forEach(option => { option.selected = false; });
            if (window.jQuery) window.jQuery(recipientSelect).trigger('change');
            document.getElementById('custom-recipient-emails').value = '';
            updateCount();
        });

        // Quill is loaded only on this page; the textarea stays as a safe fallback.
        const editorContainer = document.getElementById('email-body-editor');
        const bodyField = document.getElementById('email-body');
        const editorToolbar = document.getElementById('email-editor-toolbar');
        const emptyBodyError = document.getElementById('email-editor-empty-error');
        let quill = null;

        // Block builder (newsletter-block-builder.js) owns the mode switch and writes these hidden fields.
        const layoutModeField = document.getElementById('layout-mode');
        const blocksJsonField = document.getElementById('blocks-json');
        const styleJsonField = document.getElementById('style-json');
        const blockBuilderError = document.getElementById('block-builder-error');
        const isBlocksMode = () => layoutModeField.value === 'blocks';
        function blockCount() {
            try {
                const blocks = JSON.parse(blocksJsonField.value || '[]');
                return Array.isArray(blocks) ? blocks.length : 0;
            } catch (error) {
                return 0;
            }
        }

        function syncBodyField() {
            if (!quill) return;
            const html = quill.getSemanticHTML();
            const hasText = quill.getText().trim().length > 0;
            const hasImage = Boolean(quill.root.querySelector('img'));
            bodyField.value = hasText || hasImage ? html : '';
            if (bodyField.value) emptyBodyError.classList.add('hidden');
        }

        window.addEventListener('newsletter-editor:ready', event => {
            quill = event.detail.quill;
            editorContainer.classList.remove('hidden');
            editorToolbar.classList.remove('hidden');
            bodyField.classList.add('hidden');
            bodyField.removeAttribute('required');
            quill.root.addEventListener('blur', () => {
                syncBodyField();
                if (!document.getElementById('preview-frame').classList.contains('hidden')) loadPreview('preview-frame');
            });
            syncBodyField();
        });
        window.addEventListener('newsletter-editor:change', syncBodyField);

        // Variable chips insert at the active editor/textarea caret.
        document.querySelectorAll('.ec-var-chip').forEach(chip => {
            chip.addEventListener('mousedown', event => event.preventDefault());
            chip.addEventListener('click', () => {
                const val = chip.dataset.var;
                if (quill) {
                    const range = quill.getSelection(true);
                    const index = range?.index ?? Math.max(0, quill.getLength() - 1);
                    quill.insertText(index, val, 'user');
                    quill.setSelection(index + val.length, 0, 'silent');
                    syncBodyField();
                    return;
                }
                const start = bodyField.selectionStart;
                const end = bodyField.selectionEnd;
                bodyField.value = bodyField.value.slice(0, start) + val + bodyField.value.slice(end);
                bodyField.selectionStart = bodyField.selectionEnd = start + val.length;
                bodyField.focus();
            });
        });

        const responseTypeField = document.getElementById('response-type');
        const responseQuestionWrap = document.getElementById('response-question-wrap');
        const responseQuestionField = document.getElementById('response-question');
        const responseOptionsWrap = document.getElementById('response-options-wrap');
        const responseOptionsField = document.getElementById('response-options');
        function updateResponseFields() {
            const type = responseTypeField.value;
            const enabled = type !== 'none';
            const customOptions = type === 'options';
            responseQuestionWrap.classList.toggle('hidden', !enabled);
            responseQuestionField.required = enabled;
            responseOptionsWrap.classList.toggle('hidden', !customOptions);
            responseOptionsField.disabled = !customOptions;
            responseOptionsField.required = customOptions;
        }
        responseTypeField.addEventListener('change', updateResponseFields);
        updateResponseFields();

        // Selecting a different email language translates the current draft and caches both versions.
        const emailLanguageField = document.getElementById('email-language');
        const translationStatus = document.getElementById('email-translation-status');
        const languageDrafts = new Map();
        let activeLanguage = emailLanguageField.value;
        let applyingLanguageDraft = false;
        let translationPending = false;

        function readEmailDraft() {
            syncBodyField();
            return {
                subject_prefix: document.getElementById('email-subject-prefix').value,
                subject: document.getElementById('email-subject').value,
                recipient_name_fallback: document.getElementById('recipient-name-fallback').value,
                body: bodyField.value,
                response_question: responseQuestionField.value,
                response_options: responseOptionsField.value,
            };
        }

        function saveActiveEmailDraft() {
            if (!applyingLanguageDraft) languageDrafts.set(activeLanguage, readEmailDraft());
        }

        function applyEmailDraft(draft) {
            applyingLanguageDraft = true;
            document.getElementById('email-subject-prefix').value = draft.subject_prefix ?? '';
            document.getElementById('email-subject').value = draft.subject ?? '';
            document.getElementById('recipient-name-fallback').value = draft.recipient_name_fallback ?? '';
            // Blocks mode never translates the free-text body, so leave the editor untouched.
            if (!isBlocksMode()) {
                bodyField.value = draft.body ?? '';
                if (quill) {
                    quill.clipboard.dangerouslyPasteHTML(bodyField.value, 'api');
                    syncBodyField();
                }
            }
            responseQuestionField.value = draft.response_question ?? '';
            responseOptionsField.value = draft.response_options ?? '';
            applyingLanguageDraft = false;
        }

        languageDrafts.set(activeLanguage, readEmailDraft());
        [
            document.getElementById('email-subject-prefix'),
            document.getElementById('email-subject'),
            document.getElementById('recipient-name-fallback'),
            responseQuestionField,
            responseOptionsField,
            bodyField,
        ].forEach(field => field.addEventListener('input', saveActiveEmailDraft));
        window.addEventListener('newsletter-editor:change', saveActiveEmailDraft);

        emailLanguageField.addEventListener('change', async () => {
            const targetLanguage = emailLanguageField.value;
            const sourceLanguage = activeLanguage;
            const sourceDraft = readEmailDraft();
            languageDrafts.set(sourceLanguage, sourceDraft);

            if (languageDrafts.has(targetLanguage)) {
                applyEmailDraft(languageDrafts.get(targetLanguage));
                activeLanguage = targetLanguage;
                saveActiveEmailDraft();
                translationStatus.textContent = '';
                return;
            }

            const formats = { subject_prefix: 'text', subject: 'text', recipient_name_fallback: 'text', body: 'html', response_question: 'text', response_options: 'text' };
            const items = Object.entries(sourceDraft)
                .filter(([key]) => !(key === 'body' && isBlocksMode()))
                .filter(([, text]) => text.trim() !== '')
                .map(([key, text]) => ({ key, text, format: formats[key] }));

            if (items.length === 0) {
                activeLanguage = targetLanguage;
                languageDrafts.set(targetLanguage, sourceDraft);
                translationStatus.textContent = '';
                return;
            }

            translationPending = true;
            emailLanguageField.disabled = true;
            translationStatus.textContent = newsletterText.translationLoading;

            try {
                const response = await fetch('{{ route('emails.translate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('#email-form input[name="_token"]')?.value || '',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ source: sourceLanguage, target: targetLanguage, items }),
                });
                const result = await response.json();
                if (!response.ok || !result.translations) throw new Error(result.error || 'Translation failed');

                const translatedDraft = { ...sourceDraft, ...result.translations };
                applyEmailDraft(translatedDraft);
                activeLanguage = targetLanguage;
                languageDrafts.set(targetLanguage, translatedDraft);
                const languageName = targetLanguage === 'en' ? newsletterText.languageEnglish : newsletterText.languageIndonesian;
                translationStatus.textContent = newsletterText.translationDone.replace(':language', languageName);
                if (!document.getElementById('preview-frame').classList.contains('hidden')) loadPreview('preview-frame');
                if (!document.getElementById('preview-modal').classList.contains('hidden')) loadPreview('modal-preview-frame');
            } catch (error) {
                emailLanguageField.value = sourceLanguage;
                applyEmailDraft(sourceDraft);
                translationStatus.textContent = newsletterText.translationFailed;
            } finally {
                translationPending = false;
                emailLanguageField.disabled = false;
            }
        });

        // Preview loader
        let previewDebounce;
        const previewControllers = {};
        function composedSubjectText() {
            const prefix = document.getElementById('email-subject-prefix').value.trim();
            const subject = document.getElementById('email-subject').value.trim() || newsletterText.withoutSubject;
            return prefix ? `${prefix} ${subject}` : subject;
        }

        function loadPreview(frameId, showSidePanel = false) {
            const subject = document.getElementById('email-subject').value || newsletterText.withoutSubject;
            const subject_prefix = document.getElementById('email-subject-prefix').value;
            const body = document.getElementById('email-body').value || '';
            const from_name = document.getElementById('email-from-name').value;
            const recipient_name_fallback = document.getElementById('recipient-name-fallback').value;
            const sender_account_id = document.getElementById('sender-account').value;
            const type = document.querySelector('#recipient-select option:checked')?.dataset.type || 'academic';
            const response_type = responseTypeField.value;
            const response_question = responseQuestionField.value;
            const response_options = responseOptionsField.value;
            const url = '{{ route('emails.preview.post') }}';
            const csrfToken = document.querySelector('#email-form input[name="_token"]')?.value || '';

            if (showSidePanel) {
                document.getElementById('preview-placeholder').style.display = 'none';
                document.getElementById('preview-frame').classList.add('hidden');
                const loading = document.getElementById('preview-loading');
                loading.style.display = 'flex';
                loading.classList.remove('hidden');
            }

            // A newer request for the same frame cancels the older one, so a slow
            // earlier response can never overwrite a newer preview.
            previewControllers[frameId]?.abort();
            const controller = new AbortController();
            previewControllers[frameId] = controller;

            fetch(url, {
                method: 'POST',
                signal: controller.signal,
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new URLSearchParams({
                    subject, subject_prefix, body, from_name, recipient_name_fallback, sender_account_id, type,
                    response_type, response_question, response_options, email_language: emailLanguageField.value,
                    layout_mode: isBlocksMode() ? 'blocks' : 'rich',
                    blocks_json: isBlocksMode() ? blocksJsonField.value : '',
                    style_json: isBlocksMode() ? styleJsonField.value : '',
                }),
            })
                .then(r => {
                    if (!r.ok) throw new Error('Preview request failed');
                    return r.text();
                })
                .then(html => {
                    if (previewControllers[frameId] !== controller) return;
                    const frame = document.getElementById(frameId);
                    frame.srcdoc = html;
                    if (frameId === 'preview-frame') {
                        document.getElementById('preview-loading').style.display = 'none';
                        document.getElementById('preview-placeholder').style.display = 'none';
                        frame.classList.remove('hidden');
                    }
                })
                .catch(() => {
                    // An aborted (superseded) request leaves the UI to the newer one.
                    if (controller.signal.aborted) return;
                    if (showSidePanel) document.getElementById('preview-loading').style.display = 'none';
                });
        }

        // Auto-refresh preview when using the textarea fallback.
        bodyField.addEventListener('blur', () => {
            syncBodyField();
            if (!quill && !document.getElementById('preview-frame').classList.contains('hidden')) {
                loadPreview('preview-frame');
            }
        });

        // Block builder edits refresh the preview after a short pause (400 ms debounce).
        function refreshOpenPreviews() {
            loadPreview('preview-frame');
            if (!document.getElementById('preview-modal').classList.contains('hidden')) loadPreview('modal-preview-frame');
        }
        window.addEventListener('newsletter-blocks:change', () => {
            if (!isBlocksMode()) return;
            if (blockCount() > 0) blockBuilderError.classList.add('hidden');
            clearTimeout(previewDebounce);
            previewDebounce = setTimeout(refreshOpenPreviews, 400);
        });
        window.addEventListener('newsletter-blocks:mode', () => {
            clearTimeout(previewDebounce);
            emptyBodyError.classList.add('hidden');
            blockBuilderError.classList.add('hidden');
            editorContainer.classList.remove('ec-editor-invalid');
            if (isBlocksMode() || !document.getElementById('preview-frame').classList.contains('hidden')) {
                syncBodyField();
                refreshOpenPreviews();
            }
        });

        document.getElementById('btn-refresh-preview').addEventListener('click', () => loadPreview('preview-frame', true));
        document.getElementById('btn-refresh-preview-side').addEventListener('click', () => loadPreview('preview-frame', true));

        // Preview modal
        document.getElementById('btn-preview').addEventListener('click', () => {
            const subject = composedSubjectText();
            document.getElementById('modal-preview-subject').textContent = subject;
            loadPreview('modal-preview-frame');
            document.getElementById('preview-modal').classList.remove('hidden');
        });
        document.getElementById('close-preview-modal').addEventListener('click', () => {
            document.getElementById('preview-modal').classList.add('hidden');
        });
        document.getElementById('preview-modal').addEventListener('click', function(e) {
            if (e.target === this) this.classList.add('hidden');
        });

        // Confirm before send
        document.getElementById('email-form').addEventListener('submit', function(e) {
            if (translationPending) {
                e.preventDefault();
                return;
            }
            if (isBlocksMode()) {
                // Blocks mode: the body comes from the blocks, so require at least one block instead.
                if (blockCount() === 0) {
                    e.preventDefault();
                    blockBuilderError.classList.remove('hidden');
                    blockBuilderError.scrollIntoView({ block: 'center', behavior: 'smooth' });
                    return;
                }
                blockBuilderError.classList.add('hidden');
            } else {
                syncBodyField();
                if (!bodyField.value.trim()) {
                    e.preventDefault();
                    emptyBodyError.classList.remove('hidden');
                    if (quill) { editorContainer.classList.add('ec-editor-invalid'); quill.focus(); }
                    return;
                }
                editorContainer.classList.remove('ec-editor-invalid');
            }
            const sel = document.getElementById('recipient-select');
            const opts = Array.from(sel.selectedOptions);
            const manualCount = manualEmails().length;
            const total = opts.length + manualCount;
            if (total === 0) { e.preventDefault(); return; }

            const senderAccount = document.getElementById('sender-account');
            if (manualCount > 0 && senderAccount.value === '') {
                e.preventDefault();
                document.getElementById('custom-sender-required').classList.remove('hidden');
                senderAccount.focus();
                return;
            }

            e.preventDefault();
            const form = this;
            const ac = opts.filter(o => o.dataset.type === 'academic').length;
            const em = opts.filter(o => o.dataset.type === 'employer').length;
            const breakdown = [ac ? `${ac} Academic` : '', em ? `${em} Employer` : '', manualCount ? newsletterText.manualBreakdown.replace(':count', manualCount) : ''].filter(Boolean).join(', ');

            Swal.fire({
                title: newsletterText.confirmTitle,
                html: newsletterText.confirmHtml.replace(':count', total).replace(':breakdown', breakdown),
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#F37021',
                cancelButtonColor: '#6b7280',
                confirmButtonText: newsletterText.confirmButton,
                cancelButtonText: newsletterText.cancelButton,
                reverseButtons: true
            }).then(r => {
                if (r.isConfirmed) {
                    // Thousands of recipient_ids[] exceed PHP max_input_vars and get truncated,
                    // so send the selection as one comma separated field instead.
                    document.getElementById('recipient-ids-csv').value = opts.map(o => o.value).join(',');
                    recipientSelect.disabled = true;
                    document.getElementById('btn-send').disabled = true;
                    document.getElementById('btn-send').innerHTML = '<div class="ec-spinner" style="border-color:#fff3;border-top-color:#fff;"></div> ' + newsletterText.sendingButton;
                    form.submit();
                }
            });
        });

        updateCount();

        // ── Attachment rows (add/remove, capped) ─────────────────────
        const maxAttachments = {{ \App\Http\Controllers\EmailController::MAX_ATTACHMENTS }};
        const attachmentRows = document.getElementById('attachment-rows');
        const addAttachmentBtn = document.getElementById('add-attachment-btn');
        let attachmentCount = 0;

        function addAttachmentRow() {
            if (attachmentCount >= maxAttachments) return;
            attachmentCount++;

            const row = document.createElement('div');
            row.className = 'flex items-center gap-2';
            row.innerHTML = `
                <input type="file" name="attachments[]"
                    class="flex-1 border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-orange-400 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100">
                <button type="button" class="remove-attachment-btn text-gray-300 hover:text-red-400 text-lg font-bold leading-none px-1" title="{{ __('app.btn_delete') }}">×</button>
            `;
            row.querySelector('.remove-attachment-btn').addEventListener('click', () => {
                row.remove();
                attachmentCount--;
                syncAddButton();
            });
            attachmentRows.appendChild(row);
            syncAddButton();
        }

        function syncAddButton() {
            addAttachmentBtn.classList.toggle('hidden', attachmentCount >= maxAttachments);
        }

        addAttachmentBtn.addEventListener('click', addAttachmentRow);
        addAttachmentRow();
        const senderAccountSelect = document.getElementById('sender-account');
        const defaultSenderName = document.getElementById('email-from-name').value;
        senderAccountSelect.addEventListener('change', () => {
            document.getElementById('email-from-name').value = senderAccountSelect.selectedOptions[0]?.dataset.fromName || defaultSenderName;
        });
    })();
    </script>
</x-app-layout>
