<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $surveyTitle ?? __('survey.page_title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/bootstrap5.scss', 'resources/css/app.css', 'resources/js/app.js'])
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: #f0f4f8;
            min-height: 100vh;
        }

        .pub-header {
            background: linear-gradient(135deg, #001040 0%, #002878 60%, #0040c8 100%);
            color: #fff;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .25);
        }

        .pub-header img {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }

        .pub-header-brand {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .pub-header-sub {
            font-size: .75rem;
            color: rgba(255, 255, 255, .7);
            margin-top: 3px;
        }

        .pub-header-badge {
            margin-left: auto;
            background: #F37021;
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 4px 12px;
            border-radius: 99px;
        }

        .pub-header-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Language switcher in pub header */
        .pub-lang-switcher {
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .pub-lang-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            border-radius: 5px;
            font-size: .72rem;
            font-weight: 700;
            text-decoration: none;
            border: 1.5px solid rgba(255, 255, 255, .35);
            color: rgba(255, 255, 255, .75);
            background: transparent;
            transition: all .15s;
        }

        .pub-lang-btn:hover {
            border-color: #fff;
            color: #fff;
            background: rgba(255, 255, 255, .12);
        }

        .pub-lang-btn.active {
            background: #F37021;
            color: #fff;
            border-color: #F37021;
        }

        .pub-wrap {
            max-width: 780px;
            margin: 32px auto;
            padding: 0 16px 48px;
        }

        .pub-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
        }

        .pub-card-head {
            padding: 14px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pub-card-head-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #F37021;
            color: #fff;
            font-size: .75rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .pub-card-head-title {
            font-size: .9rem;
            font-weight: 700;
            color: #1e293b;
        }

        .pub-card-body {
            padding: 20px;
        }

        .pub-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 600px) {
            .pub-grid {
                grid-template-columns: 1fr;
            }
        }

        .pub-full {
            grid-column: 1 / -1;
        }

        label.pub-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }

        label.pub-label span.req {
            color: #ef4444;
            margin-left: 2px;
        }

        input.pub-input,
        select.pub-select,
        textarea.pub-textarea {
            width: 100%;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: .83rem;
            color: #1e293b;
            background: #fff;
            font-family: 'Montserrat', sans-serif;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        input.pub-input:focus,
        select.pub-select:focus,
        textarea.pub-textarea:focus {
            border-color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .12);
        }

        .pub-phone-group {
            display: flex;
            align-items: stretch;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            background: #fff;
            overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
        }

        .pub-phone-group:focus-within {
            border-color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .12);
        }

        .pub-phone-prefix {
            display: flex;
            align-items: center;
            padding: 0 10px;
            background: #f3f4f6;
            color: #374151;
            font-size: .83rem;
            font-weight: 600;
            border-right: 1.5px solid #d1d5db;
            white-space: nowrap;
            user-select: none;
        }

        .pub-phone-group input.pub-input {
            border: none;
            border-radius: 0;
            box-shadow: none !important;
        }

        .pub-err {
            color: #dc2626;
            font-size: .73rem;
            margin-top: 4px;
        }

        .consent-box {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
            font-size: .82rem;
            color: #374151;
            line-height: 1.7;
        }

        .consent-check-wrap {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 14px;
        }

        .consent-check-wrap input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            flex-shrink: 0;
            accent-color: #F37021;
            cursor: pointer;
        }

        .consent-check-wrap label {
            font-size: .82rem;
            color: #1e293b;
            font-weight: 500;
            cursor: pointer;
        }

        .pub-submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #F37021;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 28px;
            font-size: .9rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: background .15s, box-shadow .15s;
            box-shadow: 0 3px 10px rgba(243, 112, 33, .35);
        }

        .pub-submit-btn:hover {
            background: #d45f10;
            box-shadow: 0 4px 14px rgba(243, 112, 33, .45);
        }

        .pub-submit-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .pub-info-banner {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: .78rem;
            color: #1d4ed8;
            margin-bottom: 20px;
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .other-wrap {
            margin-top: 8px;
            display: none;
        }

        .other-wrap.visible {
            display: block;
        }
    </style>
</head>

<body>

    <header class="pub-header">
        <img src="/images/logo-undip.png" alt="UNDIP" onerror="this.style.display='none'">
        <div>
            <div class="pub-header-brand">SIPEER</div>
            <div class="pub-header-sub">{{ __('survey.header_sub') }}</div>
        </div>
        <div class="pub-header-right">
            <span class="pub-header-badge">{{ $surveyTitle ?? __('survey.header_badge') }}</span>
            <div class="pub-lang-switcher">
                <a href="{{ route('locale.switch', 'id') }}"
                    class="pub-lang-btn {{ app()->getLocale() === 'id' ? 'active' : '' }}">ID</a>
                <a href="{{ route('locale.switch', 'en') }}"
                    class="pub-lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
            </div>
        </div>
    </header>

    <div class="pub-wrap">

        <div class="pub-info-banner">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                style="flex-shrink:0;margin-top:1px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ $formType === 'self' ? __('survey.info_banner_self') : __('survey.info_banner') }}</span>
        </div>

        @if ($errors->any())
            <div
                style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:12px 16px;border-radius:8px;font-size:.82rem;margin-bottom:16px;">
                <strong>{{ __('survey.error_heading') }}</strong>
                <ul style="margin:6px 0 0 0;padding-left:18px;list-style:disc;">
                    @foreach ($errors->all() as $err)
                        <li style="margin-bottom:2px;">{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction ?? route('public.survey.store', $token) }}">
            @csrf
            @php
                $sectionNum = 1;
                $req = fn(string $key) => $reqMap[$key] ?? true;
            @endphp

            {{-- SECTION 1: Consent --}}
            <div class="pub-card">
                <div class="pub-card-head">
                    <div class="pub-card-head-num">{{ $sectionNum }}</div>
                    <div class="pub-card-head-title">{{ __('survey.section_consent_title') }}</div>
                </div>
                <div class="pub-card-body">
                    <div class="consent-box">
                        <p style="margin:0 0 10px;font-weight:600;color:#1e293b;">
                            {{ $consentHeading ?? __('survey.consent_heading') }}</p>
                        <p style="margin:0 0 8px;">{{ $consentIntro ?? __('survey.consent_intro') }}</p>
                        <ol style="margin:0;padding-left:20px;">
                            @foreach (!empty($consentItems) ? $consentItems : [__('survey.consent_item_1'), __('survey.consent_item_2'), __('survey.consent_item_3'), __('survey.consent_item_4')] as $consentItem)
                                <li>{{ $consentItem }}</li>
                            @endforeach
                        </ol>
                        <div class="consent-check-wrap">
                            <input type="checkbox" name="consent" id="consent" value="1"
                                {{ old('consent') ? 'checked' : '' }}>
                            <label for="consent">{{ __('survey.consent_checkbox') }} <span
                                    style="color:#ef4444">*</span></label>
                        </div>
                        @error('consent')
                            <p class="pub-err">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            @if ($formType === 'nominate')
                @php $sectionNum++; @endphp
                {{-- SECTION 2: Submitter (only for nominate mode) --}}
                <div class="pub-card">
                    <div class="pub-card-head">
                        <div class="pub-card-head-num">{{ $sectionNum }}</div>
                        <div class="pub-card-head-title">{{ __('survey.section_submitter_title') }}</div>
                    </div>
                    <div class="pub-card-body">
                        <div class="pub-grid">
                            <div>
                                <label class="pub-label" for="submitter_first_name">{{ __('survey.first_name') }} <span
                                        class="req">*</span></label>
                                <input type="text" id="submitter_first_name" name="submitter_first_name"
                                    value="{{ old('submitter_first_name') }}" class="pub-input" required>
                                @error('submitter_first_name')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="pub-label" for="submitter_last_name">{{ __('survey.last_name') }} <span
                                        class="req">*</span></label>
                                <input type="text" id="submitter_last_name" name="submitter_last_name"
                                    value="{{ old('submitter_last_name') }}" class="pub-input" required>
                                @error('submitter_last_name')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="pub-full">
                                <label class="pub-label" for="submitter_email">{{ __('survey.submitter_email') }} <span
                                        class="req">*</span></label>
                                <input type="email" id="submitter_email" name="submitter_email"
                                    value="{{ old('submitter_email') }}" class="pub-input"
                                    placeholder="email@institusi.ac.id" required>
                                @error('submitter_email')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @php $sectionNum++; @endphp
            {{-- SECTION: Peer info (or self info) --}}
            <div class="pub-card">
                <div class="pub-card-head">
                    <div class="pub-card-head-num">{{ $sectionNum }}</div>
                    <div class="pub-card-head-title">
                        @if ($formType === 'self')
                            {{ $peerType === 'employer' ? __('survey.section_self_title_employer') : __('survey.section_self_title') }}
                        @elseif($peerType === 'employer')
                            {{ __('survey.section_peer_title_employer') }}
                        @else
                            {{ __('survey.section_peer_title') }}
                        @endif
                    </div>
                </div>
                <div class="pub-card-body">
                    <div class="pub-grid">

                        {{-- Common: Fakultas --}}
                        <div>
                            <label class="pub-label" for="faculty_id">{{ __('survey.faculty_undip') }} <span
                                    class="req">*</span></label>
                            <select name="faculty_id" id="faculty_id" class="pub-select" required>
                                <option value="">{{ __('survey.select_faculty') }}</option>
                                @foreach ($faculties as $f)
                                    <option value="{{ $f->id }}"
                                        {{ old('faculty_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('faculty_id')
                                <p class="pub-err">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Common: Title --}}
                        <div>
                            <label class="pub-label" for="title">{{ __('survey.title_field') }} @if ($req('title'))
                                    <span class="req">*</span>
                                @endif
                            </label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="255"
                                class="pub-input" @if ($req('title')) required @endif>
                            @error('title')
                                <p class="pub-err">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Common: First Name --}}
                        <div>
                            <label class="pub-label" for="first_name">{{ __('survey.first_name') }} @if ($req('first_name'))
                                    <span class="req">*</span>
                                @endif
                            </label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
                                class="pub-input" @if ($req('first_name')) required @endif>
                            @error('first_name')
                                <p class="pub-err">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Common: Last Name --}}
                        <div>
                            <label class="pub-label" for="last_name">{{ __('survey.last_name') }} @if ($req('last_name'))
                                    <span class="req">*</span>
                                @endif
                            </label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                                class="pub-input" @if ($req('last_name')) required @endif>
                            @error('last_name')
                                <p class="pub-err">{{ $message }}</p>
                            @enderror
                        </div>

                        @if ($peerType === 'employer')
                            {{-- Employer: Position --}}
                            <div>
                                <label class="pub-label" for="position">{{ __('survey.position') }} @if ($req('position'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <select id="position" name="position"
                                    @if ($req('position')) required @endif class="pub-select"
                                    onchange="document.getElementById('position-other-wrap').classList.toggle('hidden', this.value !== 'Other')">
                                    <option value="">-- {{ __('survey.position_placeholder') }} --</option>
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->name }}"
                                            {{ old('position') === $pos->name ? 'selected' : '' }}>{{ $pos->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('position')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                                <div id="position-other-wrap"
                                    class="{{ old('position') === 'Other' ? '' : 'hidden' }} mt-2">
                                    <input type="text" name="position_other" value="{{ old('position_other') }}"
                                        class="pub-input" placeholder="Specify position...">
                                    @error('position_other')
                                        <p class="pub-err">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Employer: Industry --}}
                            <div>
                                <label class="pub-label" for="industry">{{ __('survey.industry') }} @if ($req('industry'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <select id="industry" name="industry"
                                    @if ($req('industry')) required @endif class="pub-select"
                                    onchange="document.getElementById('industry-other-wrap').classList.toggle('hidden', this.value !== 'Other')">
                                    <option value="">-- {{ __('survey.industry_placeholder') }} --</option>
                                    @foreach ($industries as $ind)
                                        <option value="{{ $ind->name }}"
                                            {{ old('industry') === $ind->name ? 'selected' : '' }}>{{ $ind->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('industry')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                                <div id="industry-other-wrap"
                                    class="{{ old('industry') === 'Other' ? '' : 'hidden' }} mt-2">
                                    <input type="text" name="industry_other" value="{{ old('industry_other') }}"
                                        class="pub-input" placeholder="Specify industry...">
                                    @error('industry_other')
                                        <p class="pub-err">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Employer: Company --}}
                            <div class="pub-full">
                                <label class="pub-label" for="company">{{ __('survey.company') }} @if ($req('company'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <input type="text" id="company" name="company" value="{{ old('company') }}"
                                    class="pub-input" placeholder="{{ __('survey.company_placeholder') }}"
                                    @if ($req('company')) required @endif>
                                @error('company')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Employer: Country --}}
                            <div>
                                <label class="pub-label" for="country-select">{{ __('survey.country') }} @if ($req('country'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <select name="country" id="country-select" class="pub-select"
                                    @if ($req('country')) required @endif>
                                    <option value="">{{ __('app.select_country') }}</option>
                                    @foreach ($countries as $c)
                                        <option value="{{ $c->name }}"
                                            {{ old('country') === $c->name ? 'selected' : '' }}>{{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('country')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Employer: Email --}}
                            <div>
                                <label class="pub-label" for="email">{{ __('survey.peer_email_employer') }}
                                    @if ($req('email'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    class="pub-input" placeholder="email@company.com"
                                    @if ($req('email')) required @endif>
                                @error('email')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Employer: Phone --}}
                            <div>
                                <label class="pub-label" for="phone-input">{{ __('survey.phone') }} @if ($req('phone'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <div class="grid grid-cols-[minmax(132px,0.55fr)_minmax(0,1fr)] gap-2">
                                    <select id="phone-code-select" class="pub-select"></select>
                                    <div class="pub-phone-group">
                                        <span id="phone-prefix" class="pub-phone-prefix">+62</span>
                                        <input type="text" id="phone-input" name="phone"
                                            value="{{ old('phone') }}" class="pub-input" inputmode="numeric"
                                            placeholder="{{ __('peer.placeholder_phone') }}"
                                            @if ($req('phone')) required @endif>
                                    </div>
                                </div>
                                @error('phone')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>
                        @else
                            {{-- Academic: Job Title --}}
                            <div>
                                <label class="pub-label" for="job_title">{{ __('survey.job_title') }} @if ($req('job_title'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <select id="job_title" name="job_title"
                                    @if ($req('job_title')) required @endif class="pub-select"
                                    onchange="document.getElementById('job-title-other-wrap').classList.toggle('hidden', this.value !== 'Other')">
                                    <option value="">-- {{ __('survey.job_title_placeholder') }} --</option>
                                    @foreach ($jobTitles as $jt)
                                        <option value="{{ $jt->name }}"
                                            {{ old('job_title') === $jt->name ? 'selected' : '' }}>{{ $jt->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('job_title')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                                <div id="job-title-other-wrap"
                                    class="{{ old('job_title') === 'Other' ? '' : 'hidden' }} mt-2">
                                    <input type="text" name="job_title_other"
                                        value="{{ old('job_title_other') }}" class="pub-input"
                                        placeholder="Specify job title...">
                                    @error('job_title_other')
                                        <p class="pub-err">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Academic: Department --}}
                            <div>
                                <label class="pub-label" for="department">{{ __('survey.department') }} @if ($req('department'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <input type="text" id="department" name="department"
                                    value="{{ old('department') }}" class="pub-input"
                                    placeholder="{{ __('survey.department_placeholder') }}"
                                    @if ($req('department')) required @endif>
                                @error('department')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Academic: Institution --}}
                            <div class="pub-full">
                                <label class="pub-label" for="institution">{{ __('survey.institution') }}
                                    @if ($req('institution'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <input type="text" id="institution" name="institution"
                                    value="{{ old('institution') }}" class="pub-input"
                                    placeholder="{{ __('survey.institution_placeholder') }}"
                                    @if ($req('institution')) required @endif>
                                @error('institution')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Academic: Country --}}
                            <div>
                                <label class="pub-label" for="country-select">{{ __('survey.country') }}
                                    @if ($req('country'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <select name="country" id="country-select" class="pub-select"
                                    @if ($req('country')) required @endif>
                                    <option value="">{{ __('app.select_country') }}</option>
                                    @foreach ($countries as $c)
                                        <option value="{{ $c->name }}"
                                            {{ old('country') === $c->name ? 'selected' : '' }}>{{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('country')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Academic: Email --}}
                            <div>
                                <label class="pub-label" for="email">{{ __('survey.peer_email') }} @if ($req('email'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    class="pub-input" placeholder="email@university.edu"
                                    @if ($req('email')) required @endif>
                                @error('email')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Academic: Broad Subject --}}
                            <div>
                                <label class="pub-label" for="broad_subject_id">{{ __('survey.broad_subject') }}
                                    @if ($req('broad_subject'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <select name="broad_subject_id" id="broad_subject_id" class="pub-select"
                                    @if ($req('broad_subject')) required @endif>
                                    <option value="">{{ __('survey.select_broad_subject') }}</option>
                                    @foreach ($broadSubjects as $bs)
                                        <option value="{{ $bs->id }}"
                                            {{ old('broad_subject_id') == $bs->id ? 'selected' : '' }}>
                                            {{ $bs->name }}</option>
                                    @endforeach
                                    <option value="__other"
                                        {{ old('broad_subject_id') === '__other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('broad_subject_id')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                                <div class="other-wrap {{ old('broad_subject_id') === '__other' ? 'visible' : '' }}"
                                    id="broad_other_wrap">
                                    <input type="text" name="broad_subject_other"
                                        value="{{ old('broad_subject_other') }}" class="pub-input"
                                        placeholder="{{ __('survey.broad_other_placeholder') }}">
                                    @error('broad_subject_other')
                                        <p class="pub-err">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Academic: Specific Subject --}}
                            <div>
                                <label class="pub-label"
                                    for="specific_subject_id">{{ __('survey.specific_subject') }} @if ($req('specific_subject'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <select name="specific_subject_id" id="specific_subject_id" class="pub-select"
                                    @if ($req('specific_subject')) required @endif>
                                    <option value="">{{ __('survey.select_specific_subject') }}</option>
                                    @if (old('specific_subject_id') === '__other')
                                        <option value="__other" selected>Other</option>
                                    @endif
                                </select>
                                @error('specific_subject_id')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                                <div class="other-wrap {{ old('specific_subject_id') === '__other' ? 'visible' : '' }}"
                                    id="specific_other_wrap">
                                    <input type="text" name="specific_subject_other"
                                        value="{{ old('specific_subject_other') }}" class="pub-input"
                                        placeholder="{{ __('survey.specific_other_placeholder') }}">
                                    @error('specific_subject_other')
                                        <p class="pub-err">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Academic: Phone --}}
                            <div>
                                <label class="pub-label" for="phone-input">{{ __('survey.phone') }} @if ($req('phone'))
                                        <span class="req">*</span>
                                    @endif
                                </label>
                                <div class="grid grid-cols-[minmax(132px,0.55fr)_minmax(0,1fr)] gap-2">
                                    <select id="phone-code-select" class="pub-select"></select>
                                    <div class="pub-phone-group">
                                        <span id="phone-prefix" class="pub-phone-prefix">+62</span>
                                        <input type="text" id="phone-input" name="phone"
                                            value="{{ old('phone') }}" class="pub-input" inputmode="numeric"
                                            placeholder="{{ __('peer.placeholder_phone') }}"
                                            @if ($req('phone')) required @endif>
                                    </div>
                                </div>
                                @error('phone')
                                    <p class="pub-err">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <p style="font-size:.75rem;color:#94a3b8;margin:0;">
                    {!! $formType === 'self' ? __('survey.submit_note_self') : __('survey.submit_note') !!}
                </p>
                <button type="submit" class="pub-submit-btn">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    {{ $formType === 'self' ? __('survey.btn_submit_self') : __('survey.btn_submit') }}
                </button>
            </div>
        </form>

        <p style="text-align:center;color:#94a3b8;font-size:.7rem;margin-top:32px;">
            {{ __('survey.footer', ['year' => date('Y')]) }}
        </p>
    </div>

    @if ($peerType === 'academic')
        @php
            $pubSpecificSubjects = $specificSubjects
                ->map(fn($s) => ['id' => $s->id, 'broad_subject_id' => $s->broad_subject_id, 'name' => $s->name])
                ->values();
            $selectSpecificPlaceholder = __('survey.select_specific_subject');
        @endphp
    @endif
    <script>
        @if ($peerType === 'academic')
            (() => {
                const broadSelect = document.getElementById('broad_subject_id');
                const specificSelect = document.getElementById('specific_subject_id');
                const broadOtherWrap = document.getElementById('broad_other_wrap');
                const specificOtherWrap = document.getElementById('specific_other_wrap');
                const oldSpecificId = @json(old('specific_subject_id'));
                const allSpecific = @json($pubSpecificSubjects);
                const selectPlaceholder = @json($selectSpecificPlaceholder);

                const esc = (v) => String(v ?? '').replace(/[&<>"']/g, c =>
                    ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    })[c]);
                const otherOpt = '<option value="__other">Other</option>';

                const toggleOthers = () => {
                    broadOtherWrap.classList.toggle('visible', broadSelect.value === '__other');
                    specificOtherWrap.classList.toggle('visible', specificSelect.value === '__other');
                };

                const refreshSpecific = () => {
                    if (!window.jQuery?.fn?.select2) return;
                    const $s = window.jQuery(specificSelect);
                    if ($s.hasClass('select2-hidden-accessible')) $s.select2('destroy');
                    $s.select2({
                        allowClear: true,
                        placeholder: selectPlaceholder,
                        width: '100%'
                    });
                    $s.off('change.pubSurvey').on('change.pubSurvey', toggleOthers);
                };

                const setSpecificOptions = (html, selected = '') => {
                    specificSelect.innerHTML = html;
                    if (selected) specificSelect.value = selected;
                    refreshSpecific();
                    toggleOthers();
                };

                const loadSpecificSubjects = (selected = '') => {
                    const broadId = broadSelect.value;
                    toggleOthers();
                    if (!broadId) {
                        setSpecificOptions(`<option value="">${esc(selectPlaceholder)}</option>`);
                        return;
                    }
                    if (broadId === '__other') {
                        setSpecificOptions(`<option value="">${esc(selectPlaceholder)}</option>${otherOpt}`,
                            '__other');
                        return;
                    }
                    const subs = allSpecific.filter(s => String(s.broad_subject_id) === String(broadId));
                    const opts = subs.map(s => `<option value="${esc(s.id)}">${esc(s.name)}</option>`).join('');
                    setSpecificOptions(`<option value="">${esc(selectPlaceholder)}</option>${opts}${otherOpt}`,
                        selected);
                };

                let inited = false;
                const init = () => {
                    if (inited) return;
                    inited = true;

                    if (window.jQuery?.fn?.select2) {
                        window.jQuery(broadSelect).off('change.pubSurvey').on('change.pubSurvey', () =>
                            loadSpecificSubjects());
                        window.jQuery(specificSelect).off('change.pubSurvey').on('change.pubSurvey', toggleOthers);
                    } else {
                        broadSelect.addEventListener('change', () => loadSpecificSubjects());
                        specificSelect.addEventListener('change', toggleOthers);
                    }

                    loadSpecificSubjects(oldSpecificId);
                };

                window.addEventListener('sipeer:ready', init, {
                    once: true
                });
                document.addEventListener('DOMContentLoaded', () => setTimeout(init, 0));
            })();
        @endif

        // Country select — always needed
        window.addEventListener('sipeer:ready', function() {
            if (!window.jQuery?.fn?.select2) return;
            const $ = window.jQuery;
            const i18n = window.SIPEER_I18N || {};
            const countryPh = i18n.selectCountry || @json(__('app.select_country'));

            $('#country-select').select2({
                placeholder: countryPh,
                allowClear: true,
                width: '100%',
            });
        });
    </script>
    @include('peer-records.partials.institutional-email-client-validation')

    @php
        $dialCodes = \App\Support\DialCodes::map();
        $phoneCountriesJson = $countries
            ->map(
                fn($c) => [
                    'name' => $c->name,
                    'dial_code' => $dialCodes[strtoupper((string) $c->code)] ?? null,
                ],
            )
            ->filter(fn($c) => $c['dial_code'])
            ->values();
    @endphp
    <script>
        (() => {
            const phoneCountries = @json($phoneCountriesJson);
            const phoneCodeSelect = document.getElementById('phone-code-select');
            const phoneInput = document.getElementById('phone-input');
            const phonePrefix = document.getElementById('phone-prefix');

            const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));

            function detectDialCode(phone) {
                const val = String(phone || '').trim();
                return phoneCountries.map(c => c.dial_code).filter(Boolean)
                    .sort((a, b) => b.length - a.length)
                    .find(code => val.startsWith(code)) || '+62';
            }

            // Strips a detected dial code (and any separator right after it) from a
            // stored phone value, so the number field only ever displays the local
            // digits — the code itself lives in the locked prefix, never typed here.
            function stripDialCode(phone, code) {
                const val = String(phone || '').trim();
                if (!code || !val.startsWith(code)) return val;
                return val.slice(code.length).replace(/^[\s-]+/, '');
            }

            function buildOptions(selected) {
                const fallback = phoneCountries.some(c => c.dial_code === selected) ? selected : '+62';
                return `<option value="">${esc(@json(__('peer.select_phone_code')))}</option>` +
                    phoneCountries.map(c =>
                        `<option value="${esc(c.dial_code)}"${c.dial_code === fallback ? ' selected' : ''}>${esc(c.name)} (${esc(c.dial_code)})</option>`
                    ).join('');
            }

            function updatePrefix(code) {
                if (phonePrefix) phonePrefix.textContent = code || '+62';
            }

            // #phone-code-select is picked up by the app-wide select2 initializer
            // before it has real options (it starts empty in the markup). Re-init
            // select2 here now that buildOptions() has populated it, so the visible
            // dropdown label always matches the underlying select's real value.
            function refreshSelect2() {
                if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.select2) return;
                const $el = window.jQuery(phoneCodeSelect);
                if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
                $el.select2({
                    allowClear: false,
                    dropdownAutoWidth: false,
                    width: '100%'
                });
            }

            function setDialCode(code) {
                if (!code) return;
                if (window.jQuery) {
                    window.jQuery(phoneCodeSelect).val(code).trigger('change');
                } else {
                    phoneCodeSelect.value = code;
                    updatePrefix(code);
                }
            }

            function init() {
                if (!phoneCodeSelect || !phoneInput) return;

                const detectedCode = detectDialCode(phoneInput.value);
                phoneCodeSelect.innerHTML = buildOptions(detectedCode);
                phoneInput.value = stripDialCode(phoneInput.value, detectedCode);
                updatePrefix(detectedCode);
                refreshSelect2();

                // The dial code lives only in the dropdown/prefix — this field never
                // accepts anything but digits (typed or pasted).
                phoneInput.addEventListener('input', () => {
                    const digits = phoneInput.value.replace(/\D+/g, '');
                    if (digits !== phoneInput.value) phoneInput.value = digits;
                });

                // The dial code is only ever chosen via the dropdown — the number
                // field holds local digits only, so the locked prefix just mirrors
                // whatever the dropdown's current value is.
                const onCodeChange = () => updatePrefix(phoneCodeSelect.value);
                if (window.jQuery) {
                    window.jQuery(phoneCodeSelect).on('change', onCodeChange);
                } else {
                    phoneCodeSelect.addEventListener('change', onCodeChange);
                }

                const lookup = {};
                phoneCountries.forEach(c => {
                    if (c.name && c.dial_code) lookup[c.name] = c.dial_code;
                });

                const countrySelect = document.getElementById('country-select');
                if (countrySelect) {
                    const syncFromCountry = name => setDialCode(lookup[name]);
                    if (window.jQuery) {
                        window.jQuery(countrySelect).on('change', function() {
                            syncFromCountry(this.value);
                        });
                    } else {
                        countrySelect.addEventListener('change', function() {
                            syncFromCountry(this.value);
                        });
                    }
                }

                // Re-combine code + local number into a single value only at submit
                // time, so the server keeps receiving the same full phone format.
                const form = phoneInput.closest('form');
                if (form) {
                    form.addEventListener('submit', () => {
                        const local = phoneInput.value.trim();
                        phoneInput.value = local ? phoneCodeSelect.value + local : '';
                    });
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>
</body>

</html>
