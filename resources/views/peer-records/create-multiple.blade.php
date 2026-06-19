<x-app-layout :title="__('peer.add_multiple') . ' ' . __('peer.' . $peerType . '_peer')">
    <style>
        /* Ensure Select2 dropdowns have a minimum width */
        .select2-dropdown {
            min-width: 220px !important;
        }

        .select2-container--default .select2-selection--single {
            height: 38px !important;
            border-color: #d1d5db !important;
            border-radius: 0.5rem !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px !important;
            padding-left: 12px !important;
            font-size: 0.875rem !important;
            color: #374151 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__clear {
            margin-left: 10px;
            margin-right: 0px;
            font-size: 1rem;
            color: #9ca3af;
        }

        .select2-container--focus .select2-selection--single,
        .select2-container--open .select2-selection--single {
            border-color: #fb923c !important;
            outline: none !important;
            box-shadow: none !important;
        }

    </style>

    <div class="space-y-4">
        <div class="flex justify-end">
            <a href="{{ route('peer-records.index', $peerType) }}" class="text-sm text-gray-500 hover:text-gray-700">{{ __('app.lbl_back') }}</a>
        </div>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3">
            <p class="text-sm font-medium text-red-700 mb-1">{{ __('app.errors_title') }}</p>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('peer-records.store-multiple', $peerType) }}" id="multi-form">
            @csrf
            <input type="hidden" name="peer_type" value="{{ $peerType }}">

            <!-- Row count control -->
            <div class="bg-white rounded-xl border border-gray-200 px-5 py-3 mb-4 flex items-center justify-between flex-wrap gap-3">
                <span class="text-sm font-semibold text-gray-700">{{ __('peer.add_multiple') }}
                    <span class="text-xs font-normal text-gray-400 ml-2">{{ __('app.copy_hint') }}</span>
                </span>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600 whitespace-nowrap">{{ __('app.row_count_label') }}</label>
                    <button type="button" id="btn-dec" class="w-7 h-7 flex items-center justify-center rounded border border-gray-300 text-gray-600 hover:bg-gray-100">−</button>
                    <input type="number" id="row-count" value="1" min="1" max="50" class="w-14 text-center border border-gray-300 rounded px-1 py-1 text-sm focus:outline-none focus:border-orange-400">
                    <button type="button" id="btn-inc" class="w-7 h-7 flex items-center justify-center rounded border border-gray-300 text-gray-600 hover:bg-gray-100">+</button>
                    <span class="text-xs text-gray-400">{{ __('app.max_50') }}</span>
                </div>
            </div>

            <!-- Row cards container -->
            <div id="rows-container" class="space-y-3 mb-4"></div>

            <div class="flex flex-wrap gap-3 items-center">
                <button type="submit" name="action" value="draft" class="btn-sipeer" style="background:#475569;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                    {{ __('app.btn_draft') }}
                </button>
                <button type="submit" name="action" value="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ __('app.btn_submit') }}
                </button>
                <a href="{{ route('peer-records.index', $peerType) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
            </div>
        </form>
    </div>

    @php
    $dialCodes = [
        'AF' => '+93', 'AL' => '+355', 'DZ' => '+213', 'AS' => '+1', 'AD' => '+376', 'AO' => '+244', 'AI' => '+1', 'AG' => '+1',
        'AR' => '+54', 'AM' => '+374', 'AW' => '+297', 'AU' => '+61', 'AT' => '+43', 'AZ' => '+994', 'BS' => '+1', 'BH' => '+973',
        'BD' => '+880', 'BB' => '+1', 'BY' => '+375', 'BE' => '+32', 'BZ' => '+501', 'BJ' => '+229', 'BM' => '+1', 'BT' => '+975',
        'BO' => '+591', 'BA' => '+387', 'BW' => '+267', 'BR' => '+55', 'BN' => '+673', 'BG' => '+359', 'BF' => '+226', 'BI' => '+257',
        'KH' => '+855', 'CM' => '+237', 'CA' => '+1', 'CV' => '+238', 'KY' => '+1', 'CF' => '+236', 'TD' => '+235', 'CL' => '+56',
        'CN' => '+86', 'CO' => '+57', 'KM' => '+269', 'CG' => '+242', 'CD' => '+243', 'CK' => '+682', 'CR' => '+506', 'CI' => '+225',
        'HR' => '+385', 'CU' => '+53', 'CY' => '+357', 'CZ' => '+420', 'DK' => '+45', 'DJ' => '+253', 'DM' => '+1', 'DO' => '+1',
        'EC' => '+593', 'EG' => '+20', 'SV' => '+503', 'GQ' => '+240', 'ER' => '+291', 'EE' => '+372', 'ET' => '+251', 'FJ' => '+679',
        'FI' => '+358', 'FR' => '+33', 'PF' => '+689', 'GA' => '+241', 'GM' => '+220', 'GE' => '+995', 'DE' => '+49', 'GH' => '+233',
        'GI' => '+350', 'GR' => '+30', 'GL' => '+299', 'GD' => '+1', 'GU' => '+1', 'GT' => '+502', 'GN' => '+224', 'GW' => '+245',
        'GY' => '+592', 'HT' => '+509', 'HN' => '+504', 'HK' => '+852', 'HU' => '+36', 'IS' => '+354', 'IN' => '+91', 'ID' => '+62',
        'IR' => '+98', 'IQ' => '+964', 'IE' => '+353', 'IL' => '+972', 'IT' => '+39', 'JM' => '+1', 'JP' => '+81', 'JO' => '+962',
        'KZ' => '+7', 'KE' => '+254', 'KI' => '+686', 'KR' => '+82', 'KW' => '+965', 'KG' => '+996', 'LA' => '+856', 'LV' => '+371',
        'LB' => '+961', 'LS' => '+266', 'LR' => '+231', 'LY' => '+218', 'LI' => '+423', 'LT' => '+370', 'LU' => '+352', 'MO' => '+853',
        'MK' => '+389', 'MG' => '+261', 'MW' => '+265', 'MY' => '+60', 'MV' => '+960', 'ML' => '+223', 'MT' => '+356', 'MH' => '+692',
        'MR' => '+222', 'MU' => '+230', 'MX' => '+52', 'FM' => '+691', 'MD' => '+373', 'MC' => '+377', 'MN' => '+976', 'ME' => '+382',
        'MA' => '+212', 'MZ' => '+258', 'MM' => '+95', 'NA' => '+264', 'NR' => '+674', 'NP' => '+977', 'NL' => '+31', 'NC' => '+687',
        'NZ' => '+64', 'NI' => '+505', 'NE' => '+227', 'NG' => '+234', 'NU' => '+683', 'NO' => '+47', 'OM' => '+968', 'PK' => '+92',
        'PW' => '+680', 'PS' => '+970', 'PA' => '+507', 'PG' => '+675', 'PY' => '+595', 'PE' => '+51', 'PH' => '+63', 'PL' => '+48',
        'PT' => '+351', 'PR' => '+1', 'QA' => '+974', 'RO' => '+40', 'RU' => '+7', 'RW' => '+250', 'WS' => '+685', 'SM' => '+378',
        'ST' => '+239', 'SA' => '+966', 'SN' => '+221', 'RS' => '+381', 'SC' => '+248', 'SL' => '+232', 'SG' => '+65', 'SK' => '+421',
        'SI' => '+386', 'SB' => '+677', 'SO' => '+252', 'ZA' => '+27', 'ES' => '+34', 'LK' => '+94', 'SD' => '+249', 'SR' => '+597',
        'SZ' => '+268', 'SE' => '+46', 'CH' => '+41', 'SY' => '+963', 'TW' => '+886', 'TJ' => '+992', 'TZ' => '+255', 'TH' => '+66',
        'TL' => '+670', 'TG' => '+228', 'TO' => '+676', 'TT' => '+1', 'TN' => '+216', 'TR' => '+90', 'TM' => '+993', 'TV' => '+688',
        'UG' => '+256', 'UA' => '+380', 'AE' => '+971', 'GB' => '+44', 'US' => '+1', 'UY' => '+598', 'UZ' => '+998', 'VU' => '+678',
        'VA' => '+379', 'VE' => '+58', 'VN' => '+84', 'YE' => '+967', 'ZM' => '+260', 'ZW' => '+263',
    ];
    $jsData = [
    'broadSubjects' => $broadSubjects->map(fn($b) => ['id' => $b->id, 'name' => $b->name])->values(),
    'specificSubjects'=> $specificSubjects->map(fn($s) => ['id' => $s->id, 'broad_subject_id' => $s->broad_subject_id, 'name' => $s->name])->values(),
    'positions' => $positions->map(fn($p) => ['id' => $p->name, 'name' => $p->name])->values(),
    'industries' => $industries->map(fn($i) => ['id' => $i->name, 'name' => $i->name])->values(),
    'jobTitles' => $jobTitles->map(fn($j) => ['id' => $j->name, 'name' => $j->name])->values(),
    'faculties' => $faculties->map(fn($f) => ['id' => $f->id, 'name' => $f->name])->values(),
    'countries' => $countries->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'code' => $c->code, 'dial_code' => $dialCodes[strtoupper((string) $c->code)] ?? null])->values(),
    'isAdmin' => $user->isAdmin(),
    'facultyName' => $user->faculty?->name ?? '',
    'defaultYear' => (int) date('Y'),
    'oldRows' => array_values(old('rows', [])),
    ];
    $cm = [
        'rowLabel'              => __('app.row_label'),
        'deleteRow'             => __('app.btn_delete'),
        'selectDefault'         => __('app.select_placeholder'),
        'selectFaculty'         => __('peer.select_faculty'),
        'selectCountry'         => __('peer.select_country_opt'),
        'selectPhoneCode'       => __('peer.select_phone_code'),
        'selectPosition'        => __('peer.select_position'),
        'selectIndustry'        => __('peer.select_industry'),
        'selectJobTitle'        => __('peer.select_job_title'),
        'selectBroadFirst'      => __('peer.select_broad_first'),
        'selectBroadSubject'    => __('peer.select_broad_subject'),
        'selectSpecificSubject' => __('peer.select_specific_subject'),
        'phFirstName'           => __('peer.placeholder_first_name'),
        'phLastName'            => __('peer.placeholder_last_name'),
        'phPhone'               => __('peer.placeholder_phone'),
        'phInstitution'         => __('peer.placeholder_institution'),
        'phBroadOther'          => __('peer.placeholder_broad_other'),
        'phSpecificOther'       => __('peer.placeholder_specific_other'),
        'phPositionOther'       => __('peer.placeholder_position_other'),
        'phIndustryOther'       => __('peer.placeholder_industry_other'),
        'phJobTitleOther'       => __('peer.placeholder_job_title_other'),
        'phFacultyContact'      => __('peer.placeholder_faculty_contact'),
        'copyTitle'             => __('app.copy_to_all_title'),
        'copyText'              => __('app.copy_text'),
        'facultyLabel'          => __('app.lbl_faculty'),
        'yearLabel'             => __('peer.year'),
        'titleLabel'            => __('peer.title'),
        'firstNameLabel'        => __('peer.first_name'),
        'lastNameLabel'         => __('peer.last_name'),
        'positionLabel'         => __('peer.position'),
        'industryLabel'         => __('peer.industry'),
        'companyLabel'          => __('peer.company'),
        'countryLabel'          => __('peer.country'),
        'emailLabel'            => __('peer.email'),
        'phoneLabel'            => __('peer.phone'),
        'jobTitleLabel'         => __('peer.job_title'),
        'departmentLabel'       => __('peer.department'),
        'institutionLabel'      => __('peer.institution'),
        'broadSubjectLabel'     => __('peer.broad_subject'),
        'specificSubjectLabel'  => __('peer.specific_subject'),
        'otherLabel'            => __('peer.other'),
        'phTitle'               => __('peer.placeholder_title'),
        'phJobTitle'            => __('peer.placeholder_job_title'),
        'phDepartment'          => __('peer.placeholder_department'),
        'phPosition'            => __('peer.placeholder_position'),
        'facultyContactLabel'   => __('peer.faculty_contact_person'),
    ];
    @endphp
    <script>
    function cmToggleOther(select, wrapId) {
        const wrap = document.getElementById(wrapId);
        if (wrap) wrap.classList.toggle('hidden', select.value !== 'Other');
    }
    </script>
    <script>
        (() => {
            const broadSubjects   = @json($jsData['broadSubjects']);
            const specificSubjects= @json($jsData['specificSubjects']);
            const positions       = @json($jsData['positions']);
            const industries      = @json($jsData['industries']);
            const jobTitles       = @json($jsData['jobTitles']);
            const faculties       = @json($jsData['faculties']);
            const countries       = @json($jsData['countries']);
            const phoneCountries  = countries.filter((country) => country.dial_code);
            const isAdmin         = @json($jsData['isAdmin']);
            const facultyName     = @json($jsData['facultyName']);
            const defaultYear     = @json($jsData['defaultYear']);
            const oldRows         = @json($jsData['oldRows']);
            const cm              = @json($cm);
            const peerType        = @json($peerType);
            const isEmployer      = peerType === 'employer';

            let rowIndex = 0;
            const container = document.getElementById('rows-container');
            const countInput = document.getElementById('row-count');

            const ic = 'w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400'; // input class
            const lc = 'block text-xs font-medium text-gray-600 mb-1'; // label class

            /* ── Select2 helpers ────────────────────────── */
            function s2Opts(placeholder, tags = false) {
                return {
                    allowClear: true
                    , placeholder
                    , width: '100%'
                    , dropdownAutoWidth: false
                    , tags
                };
            }

            function initRowSelect2(el) {
                $(el).find('select').each(function() {
                    const $s = $(this);
                    if ($s.hasClass('select2-hidden-accessible')) return;
                    const ph = $s.find('option[value=""]').first().text() || cm.selectDefault;
                    $s.select2(s2Opts(ph, $s.data('tags') === true || $s.data('tags') === 'true'));
                });
            }

            function reinitSelect2($el, placeholder) {
                if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
                $el.select2(s2Opts(placeholder));
            }

            /* ── Option builders ────────────────────────── */
            function escapeHtml(value) {
                return String(value != null ? value : '').replace(/[&<>"']/g, (char) => ({
                    '&': '&amp;'
                    , '<': '&lt;'
                    , '>': '&gt;'
                    , '"': '&quot;'
                    , "'": '&#39;'
                } [char]));
            }

            function opts(items, empty) {
                return `<option value="">${escapeHtml(empty)}</option>` +
                    items.map(i => `<option value="${escapeHtml(i.id)}">${escapeHtml(i.name)}</option>`).join('');
            }

            function nameOpts(items, empty) {
                return `<option value="">${escapeHtml(empty)}</option>` +
                    items.map(i => `<option value="${escapeHtml(i.name)}" data-dial-code="${escapeHtml(i.dial_code || '')}">${escapeHtml(i.name)}</option>`).join('');
            }

            function phoneCodeOpts(selectedValue = '+62') {
                const fallback = phoneCountries.some((country) => country.dial_code === selectedValue) ? selectedValue : '+62';
                return `<option value="">${escapeHtml(cm.selectPhoneCode)}</option>` +
                    phoneCountries.map((country) => {
                        const selected = country.dial_code === fallback ? ' selected' : '';
                        return `<option value="${escapeHtml(country.dial_code)}"${selected}>${escapeHtml(country.name)} (${escapeHtml(country.dial_code)})</option>`;
                    }).join('');
            }

            function detectPhoneCode(phone) {
                const value = String(phone || '').trim();
                const match = phoneCountries
                    .map((country) => country.dial_code)
                    .filter(Boolean)
                    .sort((a, b) => b.length - a.length)
                    .find((code) => value.startsWith(code));

                return match || '+62';
            }

            function phoneInputGroup(idx, initialData = {}) {
                const phoneValue = fieldValue(initialData, 'phone');
                const selectedCode = detectPhoneCode(phoneValue);

                return `
                    <div>
                        <label class="${lc}">${escapeHtml(cm.phoneLabel)}</label>
                        <div class="grid grid-cols-[minmax(132px,0.55fr)_minmax(0,1fr)] gap-2">
                            <select data-phone-code="${idx}" class="${ic}">
                                ${phoneCodeOpts(selectedCode)}
                            </select>
                            <input type="text" name="rows[${idx}][phone]" id="phone-${idx}"
                                   value="${escapeHtml(phoneValue)}" placeholder="${escapeHtml(cm.phPhone)}" class="${ic}">
                        </div>
                    </div>`;
            }

            function applyPhoneCode(idx, dialCode) {
                if (!dialCode) return;
                const input = document.getElementById(`phone-${idx}`);
                if (!input) return;

                const current = input.value.trim();
                if (!current) {
                    input.value = `${dialCode} `;
                    return;
                }

                const knownCode = phoneCountries
                    .map((country) => country.dial_code)
                    .filter(Boolean)
                    .sort((a, b) => b.length - a.length)
                    .find((code) => current.startsWith(code));

                if (knownCode && knownCode !== dialCode) {
                    input.value = `${dialCode} ${current.slice(knownCode.length).trimStart()}`;
                } else if (!knownCode && !current.startsWith('+')) {
                    input.value = `${dialCode} ${current}`;
                }
            }

            function bindPhoneCode(idx) {
                const $phoneCode = $(`[data-phone-code="${idx}"]`);
                const $country = $(`#country-${idx}`);

                $phoneCode.off('change.phoneCode').on('change.phoneCode', function() {
                    applyPhoneCode(idx, this.value);
                });

                $country.off('change.phoneCountry').on('change.phoneCountry', function() {
                    const dialCode = this.selectedOptions?.[0]?.dataset?.dialCode;
                    if (!dialCode) return;

                    $phoneCode.val(dialCode).trigger('change.select2');
                    applyPhoneCode(idx, dialCode);
                });
            }

            function fieldValue(row, field, fallback = '') {
                return row && row[field] != null ? row[field] : fallback;
            }

            /* ── Copy-to-all button ─────────────────────── */
            function copyBtn(idx, field, label) {
                return `<button type="button" data-copy-from="${idx}" data-copy-field="${field}"
                            class="copy-btn ml-1 text-xs text-gray-400 hover:text-orange-500 font-normal"
                            title="${escapeHtml(cm.copyTitle)}">${escapeHtml(cm.copyText)}</button>`;
            }

            /* ── Add row ────────────────────────────────── */
            window.addRow = function(initialData = {}) {
                const idx = rowIndex++;
                const div = document.createElement('div');
                div.id = `row-${idx}`;
                div.className = 'bg-white rounded-xl border border-gray-200 overflow-hidden';

                const yearValue = fieldValue(initialData, 'year', defaultYear);
                const facultyField = isAdmin ?
                    `<div>
                       <label class="${lc}">${escapeHtml(cm.facultyLabel)} <span class="text-red-500">*</span> ${copyBtn(idx,'faculty_id',cm.facultyLabel)}</label>
                       <select name="rows[${idx}][faculty_id]" data-copy-field="faculty_id" required class="${ic}">
                           ${opts(faculties, cm.selectFaculty)}
                       </select>
                   </div>` :
                    `<div>
                       <label class="${lc}">${escapeHtml(cm.facultyLabel)}</label>
                       <input type="text" value="${facultyName}" disabled
                              class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500">
                   </div>`;
                const peerSpecificFields = isEmployer ? `
                    <div>
                        <label class="${lc}">${escapeHtml(cm.positionLabel)} <span class="text-red-500">*</span></label>
                        <select name="rows[${idx}][position]" required class="${ic}"
                                onchange="cmToggleOther(this,'pos-other-${idx}')">
                            <option value="">${escapeHtml(cm.selectPosition)}</option>
                            ${positions.map(p => `<option value="${escapeHtml(p.name)}">${escapeHtml(p.name)}</option>`).join('')}
                            <option value="Other">${escapeHtml(cm.otherLabel)}</option>
                        </select>
                        <div id="pos-other-${idx}" class="hidden mt-1">
                            <input type="text" name="rows[${idx}][position_other]" placeholder="${escapeHtml(cm.phPositionOther)}" class="${ic}">
                        </div>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.industryLabel)} <span class="text-red-500">*</span></label>
                        <select name="rows[${idx}][industry]" required class="${ic}"
                                onchange="cmToggleOther(this,'ind-other-${idx}')">
                            <option value="">${escapeHtml(cm.selectIndustry)}</option>
                            ${industries.map(i => `<option value="${escapeHtml(i.name)}">${escapeHtml(i.name)}</option>`).join('')}
                            <option value="Other">${escapeHtml(cm.otherLabel)}</option>
                        </select>
                        <div id="ind-other-${idx}" class="hidden mt-1">
                            <input type="text" name="rows[${idx}][industry_other]" placeholder="${escapeHtml(cm.phIndustryOther)}" class="${ic}">
                        </div>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.companyLabel)} <span class="text-red-500">*</span></label>
                        <input type="text" name="rows[${idx}][company]" value="${escapeHtml(fieldValue(initialData, 'company'))}" required class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.countryLabel)}</label>
                        <select name="rows[${idx}][country]" id="country-${idx}" class="${ic}">
                            ${nameOpts(countries, cm.selectCountry)}
                        </select>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.emailLabel)}</label>
                        <input type="email" name="rows[${idx}][email]" value="${escapeHtml(fieldValue(initialData, 'email'))}" class="${ic}">
                    </div>
                    ${phoneInputGroup(idx, initialData)}
                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="${lc}">${escapeHtml(cm.facultyContactLabel)}</label>
                        <input type="text" name="rows[${idx}][faculty_contact_person]" value="${escapeHtml(fieldValue(initialData, 'faculty_contact_person'))}" placeholder="${escapeHtml(cm.phFacultyContact)}" class="${ic}">
                    </div>
                ` : `
                    <div>
                        <label class="${lc}">${escapeHtml(cm.jobTitleLabel)} <span class="text-red-500">*</span></label>
                        <select name="rows[${idx}][job_title]" required class="${ic}"
                                onchange="cmToggleOther(this,'jt-other-${idx}')">
                            <option value="">${escapeHtml(cm.selectJobTitle)}</option>
                            ${jobTitles.map(j => `<option value="${escapeHtml(j.name)}">${escapeHtml(j.name)}</option>`).join('')}
                            <option value="Other">${escapeHtml(cm.otherLabel)}</option>
                        </select>
                        <div id="jt-other-${idx}" class="hidden mt-1">
                            <input type="text" name="rows[${idx}][job_title_other]" placeholder="${escapeHtml(cm.phJobTitleOther)}" class="${ic}">
                        </div>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.departmentLabel)}</label>
                        <input type="text" name="rows[${idx}][department]" value="${escapeHtml(fieldValue(initialData, 'department'))}" placeholder="${escapeHtml(cm.phDepartment)}" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.institutionLabel)} <span class="text-red-500">*</span></label>
                        <input type="text" name="rows[${idx}][institution]" value="${escapeHtml(fieldValue(initialData, 'institution'))}" required placeholder="${escapeHtml(cm.phInstitution)}" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.countryLabel)}</label>
                        <select name="rows[${idx}][country]" id="country-${idx}" class="${ic}">
                            ${nameOpts(countries, cm.selectCountry)}
                        </select>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.emailLabel)}</label>
                        <input type="email" name="rows[${idx}][email]" value="${escapeHtml(fieldValue(initialData, 'email'))}" placeholder="nama@institusi.edu" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.broadSubjectLabel)} <span class="text-red-500">*</span></label>
                        <select name="rows[${idx}][broad_subject_id]" id="broad-${idx}" required class="${ic}" onchange="window.loadSpecific(${idx})">
                            ${opts(broadSubjects, cm.selectBroadSubject)}
                            <option value="__other">${escapeHtml(cm.otherLabel)}</option>
                        </select>
                        <div id="broad-other-wrap-${idx}" class="mt-1 hidden">
                            <input type="text" name="rows[${idx}][broad_subject_other]" id="broad-other-${idx}"
                                   value="${escapeHtml(fieldValue(initialData, 'broad_subject_other'))}" placeholder="${escapeHtml(cm.phBroadOther)}" class="${ic}">
                        </div>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.specificSubjectLabel)} <span class="text-red-500">*</span></label>
                        <select name="rows[${idx}][specific_subject_id]" id="specific-${idx}" required class="${ic}">
                            <option value="">${escapeHtml(cm.selectBroadFirst)}</option>
                        </select>
                        <div id="specific-other-wrap-${idx}" class="mt-1 hidden">
                            <input type="text" name="rows[${idx}][specific_subject_other]" id="specific-other-${idx}"
                                   value="${escapeHtml(fieldValue(initialData, 'specific_subject_other'))}" placeholder="${escapeHtml(cm.phSpecificOther)}" class="${ic}">
                        </div>
                    </div>
                    ${phoneInputGroup(idx, initialData)}
                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="${lc}">${escapeHtml(cm.facultyContactLabel)}</label>
                        <input type="text" name="rows[${idx}][faculty_contact_person]" value="${escapeHtml(fieldValue(initialData, 'faculty_contact_person'))}" placeholder="${escapeHtml(cm.phFacultyContact)}" class="${ic}">
                    </div>
                `;

                div.innerHTML = `
                <div class="flex items-center justify-between px-4 py-2 bg-gray-50 border-b border-gray-100">
                    <span class="text-sm font-semibold text-gray-500">${escapeHtml(cm.rowLabel)} <span class="row-num"></span></span>
                    <button type="button" onclick="removeRow(${idx})"
                            class="text-xs text-red-400 hover:text-red-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        ${escapeHtml(cm.deleteRow)}
                    </button>
                </div>
                <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div>
                        <label class="${lc}">${escapeHtml(cm.yearLabel)} <span class="text-red-500">*</span> ${copyBtn(idx,'year',cm.yearLabel)}</label>
                        <input type="number" name="rows[${idx}][year]" data-copy-field="year"
                               value="${escapeHtml(yearValue)}" required min="2000" max="2099" class="${ic}">
                    </div>
                    ${facultyField}
                    <div>
                        <label class="${lc}">${escapeHtml(cm.titleLabel)}</label>
                        <input type="text" name="rows[${idx}][title]" value="${escapeHtml(fieldValue(initialData, 'title'))}" placeholder="${escapeHtml(cm.phTitle)}" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.firstNameLabel)} <span class="text-red-500">*</span></label>
                        <input type="text" name="rows[${idx}][first_name]" value="${escapeHtml(fieldValue(initialData, 'first_name'))}" required placeholder="${escapeHtml(cm.phFirstName)}" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.lastNameLabel)}</label>
                        <input type="text" name="rows[${idx}][last_name]" value="${escapeHtml(fieldValue(initialData, 'last_name'))}" placeholder="${escapeHtml(cm.phLastName)}" class="${ic}">
                    </div>
                    ${peerSpecificFields}
                </div>`;

                container.appendChild(div);

                // Initialize Select2 + bind events (safe: waits until Select2 is available)
                initRowWhenSelect2Ready(idx, div, initialData);

                renumberRows();
                syncCount();
            };

            /* ── Remove row ─────────────────────────────── */
            window.removeRow = function(idx) {
                if (container.children.length <= 1) return;
                const row = document.getElementById(`row-${idx}`);
                if (!row) return;
                if (window.$ && window.$.fn && window.$.fn.select2) {
                    $(row).find('select').each(function() {
                        if ($(this).hasClass('select2-hidden-accessible')) $(this).select2('destroy');
                    });
                }
                row.remove();
                renumberRows();
                syncCount();
            };

            /* ── Load specific subjects ─────────────────── */
            window.loadSpecific = function(idx, selectedValue = '') {
                const broadId = $(`#broad-${idx}`).val();
                const $specific = $(`#specific-${idx}`);
                const $broadOtherWrap = $(`#broad-other-wrap-${idx}`);
                const $specificOtherWrap = $(`#specific-other-wrap-${idx}`);

                $broadOtherWrap.toggleClass('hidden', broadId !== '__other');

                if ($specific.hasClass('select2-hidden-accessible')) $specific.select2('destroy');

                if (!broadId) {
                    $specific.html(`<option value="">${escapeHtml(cm.selectBroadFirst)}</option>`);
                    $specific.select2(s2Opts(cm.selectBroadFirst));
                    $specificOtherWrap.addClass('hidden');
                    return;
                }

                if (broadId === '__other') {
                    $specific.html(`<option value="">${escapeHtml(cm.selectSpecificSubject)}</option><option value="__other" selected>${escapeHtml(cm.otherLabel)}</option>`);
                    $specific.select2(s2Opts(cm.selectSpecificSubject));
                    $specific.val('__other').trigger('change.select2');
                    $specificOtherWrap.removeClass('hidden');
                    return;
                }

                const subjects = specificSubjects.filter((subject) => String(subject.broad_subject_id) === String(broadId));
                if ($specific.hasClass('select2-hidden-accessible')) $specific.select2('destroy');
                $specific.html(
                    `<option value="">${escapeHtml(cm.selectSpecificSubject)}</option>` +
                    subjects.map((subject) => `<option value="${escapeHtml(subject.id)}">${escapeHtml(subject.name)}</option>`).join('') +
                    `<option value="__other">${escapeHtml(cm.otherLabel)}</option>`
                );
                $specific.select2(s2Opts(cm.selectSpecificSubject));
                if (selectedValue) {
                    $specific.val(String(selectedValue)).trigger('change.select2');
                }
                $specificOtherWrap.toggleClass('hidden', String($specific.val()) !== '__other');
            };


            /* ── Copy-to-all ────────────────────────────── */
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.copy-btn');
                if (!btn) return;

                const fromIdx = btn.dataset.copyFrom;
                const field = btn.dataset.copyField;
                const source = document.querySelector(`#row-${fromIdx} [data-copy-field="${field}"]`);
                if (!source) return;

                const value = source.value;

                document.querySelectorAll(`[data-copy-field="${field}"]`).forEach(el => {
                    if (el.tagName === 'SELECT') {
                        $(el).val(value).trigger('change');
                    } else {
                        el.value = value;
                    }
                });

                // Brief feedback
                const orig = btn.textContent;
                btn.textContent = '✓';
                btn.classList.add('text-green-500');
                setTimeout(() => {
                    btn.textContent = orig;
                    btn.classList.remove('text-green-500');
                }, 1200);
            });

            /* ── Helpers ────────────────────────────────── */
            function renumberRows() {
                Array.from(container.children).forEach((el, i) => {
                    const span = el.querySelector('.row-num');
                    if (span) span.textContent = i + 1;
                });
            }

            function syncCount() {
                countInput.value = container.children.length;
            }

            function setRowCount(target) {
                target = Math.max(1, Math.min(50, parseInt(target, 10) || 1));
                const current = container.children.length;
                if (target > current) {
                    for (let i = current; i < target; i++) addRow();
                } else {
                    const rows = Array.from(container.children);
                    for (let i = rows.length - 1; i >= target; i--) {
                        const rid = rows[i].id.replace('row-', '');
                        removeRow(parseInt(rid, 10));
                    }
                }
                countInput.value = target;
            }

            document.getElementById('btn-inc').addEventListener('click', () => setRowCount(container.children.length + 1));
            document.getElementById('btn-dec').addEventListener('click', () => setRowCount(container.children.length - 1));
            countInput.addEventListener('change', function() {
                setRowCount(this.value);
            });
            countInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    setRowCount(this.value);
                }
            });

            /* ── initRowAfterReady: runs when $ is guaranteed available ── */
            let _domReady = false;
            const _pendingRows = [];

            function bindRowEvents(idx) {
                if (isEmployer) return;
                $(`#broad-${idx}`).off('change.specific').on('change.specific', function() {
                    loadSpecific(idx);
                });
                $(`#specific-${idx}`).off('change.other').on('change.other', function() {
                    $(`#specific-other-wrap-${idx}`).toggleClass('hidden', $(this).val() !== '__other');
                });
            }

            function applyInitialRowValues(idx, initialData) {
                if (!initialData || Object.keys(initialData).length === 0) return;

                const facultyId = fieldValue(initialData, 'faculty_id');
                const position = fieldValue(initialData, 'position');
                const country = fieldValue(initialData, 'country');
                const broadSubjectId = fieldValue(initialData, 'broad_subject_id');
                const specificSubjectId = fieldValue(initialData, 'specific_subject_id');

                if (facultyId) {
                    $(`[name="rows[${idx}][faculty_id]"]`).val(String(facultyId)).trigger('change.select2');
                }

                if (position) {
                    const posSelect = document.querySelector(`[name="rows[${idx}][position]"]`);
                    if (posSelect) {
                        posSelect.value = position;
                        cmToggleOther(posSelect, `pos-other-${idx}`);
                    }
                }

                if (country) {
                    $(`#country-${idx}`).val(String(country)).trigger('change.select2');
                }

                if (!isEmployer && broadSubjectId) {
                    $(`#broad-${idx}`).val(String(broadSubjectId)).trigger('change.select2');
                    loadSpecific(idx, specificSubjectId);
                }
            }

            function initRowAfterReady(idx, el) {
                if (_domReady) {
                    // DOMContentLoaded already fired — $ is available, init immediately
                    initRowSelect2(el);
                    bindRowEvents(idx);
                    bindPhoneCode(idx);
                } else {
                    // Queue for DOMContentLoaded
                    _pendingRows.push({
                        idx
                        , el
                    });
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                _domReady = true;

                // Process rows queued before DOMContentLoaded
                _pendingRows.forEach(({
                    idx
                    , el
                }) => {
                    initRowSelect2(el);
                    bindRowEvents(idx);
                    bindPhoneCode(idx);
                });
                _pendingRows.length = 0;
            });

            function initRowWhenSelect2Ready(idx, el, initialData = {}, attempts = 0) {
                if (!window.$ || !window.$.fn || !window.$.fn.select2) {
                    if (attempts < 50) {
                        setTimeout(() => initRowWhenSelect2Ready(idx, el, initialData, attempts + 1), 50);
                    }
                    return;
                }

                initRowSelect2(el);
                bindRowEvents(idx);
                bindPhoneCode(idx);
                applyInitialRowValues(idx, initialData);
            }

            if (oldRows.length > 0) {
                oldRows.forEach((row) => addRow(row));
            } else {
                addRow();
            }
        })();

    </script>
    @include('peer-records.partials.institutional-email-client-validation')
</x-app-layout>
