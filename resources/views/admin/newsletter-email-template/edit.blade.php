<x-app-layout :title="__('newsletter_template.title')">
    <style>
        .nt-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:20px; }
        .nt-label { display:block; font-size:.82rem; font-weight:700; color:#334155; margin-bottom:6px; }
        .nt-input { width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:9px 11px; font-size:.9rem; color:#1e293b; background:#fff; }
        .nt-help { color:#64748b; font-size:.76rem; line-height:1.45; margin-top:6px; }
        .nt-toolbar.ql-toolbar.ql-snow { border:1px solid #e2e8f0; border-radius:8px 8px 0 0; background:#f8fafc; }
        .nt-toolbar .ql-formats { margin-right:8px; }
        .nt-toolbar .ql-picker.ql-font { width:132px; }
        .nt-toolbar .ql-picker.ql-size { width:76px; }
        .nt-editor.ql-container.ql-snow { border:1px solid #e2e8f0; border-top:0; border-radius:0 0 8px 8px; font-family:Arial, sans-serif; font-size:14px; }
        .nt-editor .ql-editor { min-height:150px; max-height:360px; overflow-y:auto; line-height:1.55; }
        .nt-editor .ql-editor.ql-blank::before { color:#94a3b8; font-style:normal; }
        .nt-editor .ql-editor img { max-width:100%; height:auto; }
        .nt-preview-strip { border-radius:8px; padding:12px 16px; margin-bottom:10px; color:#fff; }
        .nt-color { width:100%; height:40px; border:1px solid #cbd5e1; border-radius:8px; padding:4px; background:#fff; }
    </style>

    <div class="max-w-6xl space-y-5">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ __('newsletter_template.title') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('newsletter_template.description') }}</p>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">{{ $errors->first() }}</p>
            </div>
        @endif

        <form id="newsletter-template-form" method="POST" action="{{ route('newsletter-email-template.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <section class="nt-card space-y-4">
                <h3 class="font-bold text-slate-800">{{ __('newsletter_template.text_section') }}</h3>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="nt-label" for="badge-text">{{ __('newsletter_template.badge_text') }}</label>
                        <input id="badge-text" name="badge_text" class="nt-input" maxlength="100" value="{{ old('badge_text', $templateSettings['badge_text']) }}">
                        @error('badge_text')<p class="nt-help text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="nt-label" for="greeting-template">{{ __('newsletter_template.greeting_template') }}</label>
                        <input id="greeting-template" name="greeting_template" class="nt-input" maxlength="255" required value="{{ old('greeting_template', $templateSettings['greeting_template']) }}">
                        <p class="nt-help">{{ __('newsletter_template.greeting_hint') }}</p>
                        @error('greeting_template')<p class="nt-help text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="nt-card space-y-4">
                <div>
                    <h3 class="font-bold text-slate-800">{{ __('newsletter_template.header_section') }}</h3>
                    <p class="nt-help">{{ __('newsletter_template.header_hint') }}</p>
                </div>
                <div class="nt-preview-strip" style="background:{{ $templateSettings['header_background'] }};color:{{ $templateSettings['header_text_color'] }}">
                    <strong>Header email</strong>
                </div>
                <label class="nt-label" for="newsletter-header-editor">{{ __('newsletter_template.header_content') }}</label>
                <div id="newsletter-header-toolbar" class="nt-toolbar ql-toolbar ql-snow" role="toolbar" aria-label="{{ __('newsletter_template.editor_toolbar') }}">
                    <span class="ql-formats">
                        <select class="ql-font" aria-label="{{ __('newsletter_template.font_family') }}">
                            @foreach($fontFamilies as $font => $stack)<option value="{{ $font }}" @selected($font === 'Arial')>{{ $font }}</option>@endforeach
                        </select>
                        <select class="ql-size" aria-label="{{ __('newsletter_template.font_size') }}">
                            @foreach(['10px','12px','14px','16px','18px','20px','24px','28px','32px'] as $size)<option value="{{ $size }}" @selected($size === '18px')>{{ $size }}</option>@endforeach
                        </select>
                    </span>
                    <span class="ql-formats">
                        <button type="button" class="ql-bold" aria-label="Bold"></button>
                        <button type="button" class="ql-italic" aria-label="Italic"></button>
                        <button type="button" class="ql-underline" aria-label="Underline"></button>
                        <select class="ql-color" aria-label="Text color"><option selected></option><option value="#ffffff"></option><option value="#0f172a"></option><option value="#334155"></option><option value="#f37021"></option><option value="#2563eb"></option><option value="#15803d"></option></select>
                    </span>
                    <span class="ql-formats">
                        <select class="ql-header" aria-label="Heading"><option selected></option><option value="1">H1</option><option value="2">H2</option><option value="3">H3</option></select>
                        <select class="ql-align" aria-label="Text alignment"><option selected></option><option value="center"></option><option value="right"></option></select>
                        <button type="button" class="ql-link" aria-label="Link"></button>
                        <button type="button" class="ql-image" aria-label="Image"></button>
                        <button type="button" class="ql-clean" aria-label="Clear formatting"></button>
                    </span>
                </div>
                <div id="newsletter-header-editor" class="nt-editor" data-toolbar="#newsletter-header-toolbar" data-field="#newsletter-header-html" data-upload-url="{{ route('emails.editor-images.store') }}" data-image-uploading="{{ __('newsletter_template.uploading') }}" data-image-error="{{ __('newsletter_template.upload_error') }}" data-image-alt="{{ __('newsletter_template.image_alt') }}"></div>
                <textarea id="newsletter-header-html" name="header_html" class="hidden">{{ old('header_html', $templateSettings['header_html']) }}</textarea>
                @error('header_html')<p class="nt-help text-red-600">{{ $message }}</p>@enderror
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><label class="nt-label" for="header-background">{{ __('newsletter_template.header_background') }}</label><input class="nt-color" id="header-background" name="header_background" type="color" value="{{ old('header_background', $templateSettings['header_background']) }}"></div>
                    <div><label class="nt-label" for="header-text-color">{{ __('newsletter_template.header_text_color') }}</label><input class="nt-color" id="header-text-color" name="header_text_color" type="color" value="{{ old('header_text_color', $templateSettings['header_text_color']) }}"></div>
                </div>
            </section>

            <section class="nt-card space-y-4">
                <div>
                    <h3 class="font-bold text-slate-800">{{ __('newsletter_template.footer_section') }}</h3>
                    <p class="nt-help">{{ __('newsletter_template.footer_hint') }}</p>
                </div>
<<<<<<< HEAD
                <p class="nt-help">{{ __('newsletter_template.footer_language_hint') }}</p>
                @foreach(['id' => __('newsletter_template.footer_content_id'), 'en' => __('newsletter_template.footer_content_en')] as $footerLocale => $footerLabel)
                    <div class="space-y-2">
                        <label class="nt-label" for="newsletter-footer-{{ $footerLocale }}-editor">{{ $footerLabel }}</label>
                        <div id="newsletter-footer-{{ $footerLocale }}-toolbar" class="nt-toolbar ql-toolbar ql-snow" role="toolbar" aria-label="{{ __('newsletter_template.editor_toolbar') }}">
                            <span class="ql-formats">
                                <select class="ql-font" aria-label="{{ __('newsletter_template.font_family') }}">
                                    @foreach($fontFamilies as $font => $stack)<option value="{{ $font }}" @selected($font === 'Arial')>{{ $font }}</option>@endforeach
                                </select>
                                <select class="ql-size" aria-label="{{ __('newsletter_template.font_size') }}">
                                    @foreach(['10px','11px','12px','14px','16px','18px','20px','24px','28px','32px'] as $size)<option value="{{ $size }}" @selected($size === '11px')>{{ $size }}</option>@endforeach
                                </select>
                            </span>
                            <span class="ql-formats">
                                <button type="button" class="ql-bold" aria-label="Bold"></button>
                                <button type="button" class="ql-italic" aria-label="Italic"></button>
                                <button type="button" class="ql-underline" aria-label="Underline"></button>
                                <select class="ql-color" aria-label="Text color"><option selected></option><option value="#ffffff"></option><option value="#0f172a"></option><option value="#334155"></option><option value="#64748b"></option><option value="#f37021"></option><option value="#2563eb"></option></select>
                            </span>
                            <span class="ql-formats">
                                <select class="ql-align" aria-label="Text alignment"><option selected></option><option value="center"></option><option value="right"></option></select>
                                <button type="button" class="ql-link" aria-label="Link"></button>
                                <button type="button" class="ql-image" aria-label="Image"></button>
                                <button type="button" class="ql-clean" aria-label="Clear formatting"></button>
                            </span>
                        </div>
                        <div id="newsletter-footer-{{ $footerLocale }}-editor" class="nt-editor" data-toolbar="#newsletter-footer-{{ $footerLocale }}-toolbar" data-field="#newsletter-footer-{{ $footerLocale }}-html" data-upload-url="{{ route('emails.editor-images.store') }}" data-image-uploading="{{ __('newsletter_template.uploading') }}" data-image-error="{{ __('newsletter_template.upload_error') }}" data-image-alt="{{ __('newsletter_template.image_alt') }}"></div>
                        <textarea id="newsletter-footer-{{ $footerLocale }}-html" name="footer_html_{{ $footerLocale }}" class="hidden">{{ old('footer_html_' . $footerLocale, $templateSettings['footer_html_' . $footerLocale]) }}</textarea>
                        @if($errors->has('footer_html_' . $footerLocale))<p class="nt-help text-red-600">{{ $errors->first('footer_html_' . $footerLocale) }}</p>@endif
                    </div>
                @endforeach
=======
                <label class="nt-label" for="newsletter-footer-editor">{{ __('newsletter_template.footer_content') }}</label>
                <div id="newsletter-footer-toolbar" class="nt-toolbar ql-toolbar ql-snow" role="toolbar" aria-label="{{ __('newsletter_template.editor_toolbar') }}">
                    <span class="ql-formats">
                        <select class="ql-font" aria-label="{{ __('newsletter_template.font_family') }}">
                            @foreach($fontFamilies as $font => $stack)<option value="{{ $font }}" @selected($font === 'Arial')>{{ $font }}</option>@endforeach
                        </select>
                        <select class="ql-size" aria-label="{{ __('newsletter_template.font_size') }}">
                        @foreach(['10px','11px','12px','14px','16px','18px','20px','24px','28px','32px'] as $size)<option value="{{ $size }}" @selected($size === '11px')>{{ $size }}</option>@endforeach
                        </select>
                    </span>
                    <span class="ql-formats">
                        <button type="button" class="ql-bold" aria-label="Bold"></button>
                        <button type="button" class="ql-italic" aria-label="Italic"></button>
                        <button type="button" class="ql-underline" aria-label="Underline"></button>
                        <select class="ql-color" aria-label="Text color"><option selected></option><option value="#ffffff"></option><option value="#0f172a"></option><option value="#334155"></option><option value="#64748b"></option><option value="#f37021"></option><option value="#2563eb"></option></select>
                    </span>
                    <span class="ql-formats">
                        <select class="ql-align" aria-label="Text alignment"><option selected></option><option value="center"></option><option value="right"></option></select>
                        <button type="button" class="ql-link" aria-label="Link"></button>
                        <button type="button" class="ql-image" aria-label="Image"></button>
                        <button type="button" class="ql-clean" aria-label="Clear formatting"></button>
                    </span>
                </div>
                <div id="newsletter-footer-editor" class="nt-editor" data-toolbar="#newsletter-footer-toolbar" data-field="#newsletter-footer-html" data-upload-url="{{ route('emails.editor-images.store') }}" data-image-uploading="{{ __('newsletter_template.uploading') }}" data-image-error="{{ __('newsletter_template.upload_error') }}" data-image-alt="{{ __('newsletter_template.image_alt') }}"></div>
                <textarea id="newsletter-footer-html" name="footer_html" class="hidden">{{ old('footer_html', $templateSettings['footer_html']) }}</textarea>
                @error('footer_html')<p class="nt-help text-red-600">{{ $message }}</p>@enderror
>>>>>>> b5e25b3466008de0eb1a9315fb4da196b9d3a617
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div><label class="nt-label" for="footer-background">{{ __('newsletter_template.footer_background') }}</label><input class="nt-color" id="footer-background" name="footer_background" type="color" value="{{ old('footer_background', $templateSettings['footer_background']) }}"></div>
                    <div><label class="nt-label" for="footer-text-color">{{ __('newsletter_template.footer_text_color') }}</label><input class="nt-color" id="footer-text-color" name="footer_text_color" type="color" value="{{ old('footer_text_color', $templateSettings['footer_text_color']) }}"></div>
                    <div><label class="nt-label" for="footer-font-size">{{ __('newsletter_template.footer_font_size') }}</label><input class="nt-input" id="footer-font-size" name="footer_font_size" type="number" min="8" max="20" required value="{{ old('footer_font_size', $templateSettings['footer_font_size']) }}"></div>
                </div>
            </section>

            <section class="nt-card space-y-4">
                <h3 class="font-bold text-slate-800">{{ __('newsletter_template.typography_section') }}</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label class="nt-label" for="body-font-family">{{ __('newsletter_template.body_font_family') }}</label>
                        <select id="body-font-family" name="body_font_family" class="nt-input" required>
                            @foreach($fontFamilies as $font => $stack)<option value="{{ $font }}" @selected(old('body_font_family', $templateSettings['body_font_family']) === $font)>{{ $font }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="nt-label" for="body-font-size">{{ __('newsletter_template.body_font_size') }}</label><input class="nt-input" id="body-font-size" name="body_font_size" type="number" min="10" max="24" required value="{{ old('body_font_size', $templateSettings['body_font_size']) }}"></div>
                    <div><label class="nt-label" for="body-text-color">{{ __('newsletter_template.body_text_color') }}</label><input class="nt-color" id="body-text-color" name="body_text_color" type="color" value="{{ old('body_text_color', $templateSettings['body_text_color']) }}"></div>
                    <div><label class="nt-label" for="greeting-font-size">{{ __('newsletter_template.greeting_font_size') }}</label><input class="nt-input" id="greeting-font-size" name="greeting_font_size" type="number" min="10" max="28" required value="{{ old('greeting_font_size', $templateSettings['greeting_font_size']) }}"></div>
                    <div><label class="nt-label" for="accent-color">{{ __('newsletter_template.accent_color') }}</label><input class="nt-color" id="accent-color" name="accent_color" type="color" value="{{ old('accent_color', $templateSettings['accent_color']) }}"></div>
                </div>
            </section>

            <input type="file" id="newsletter-template-image-upload" class="hidden" accept="image/jpeg,image/png,image/gif,image/webp">
            <p id="newsletter-template-image-status" class="nt-help" role="status" aria-live="polite"></p>
            <p class="text-xs text-slate-500">{{ __('newsletter_template.editor_help') }}</p>
            <button type="submit" class="btn-sipeer">{{ __('newsletter_template.save') }}</button>
        </form>
    </div>
</x-app-layout>
