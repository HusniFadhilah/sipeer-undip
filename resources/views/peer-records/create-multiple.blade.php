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

        .peer-bulk-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .peer-bulk-action {
            border-radius: 8px;
            box-sizing: border-box;
            font-size: .875rem;
            font-weight: 600;
            height: 40px;
            justify-content: center;
            line-height: 1.25rem;
            padding: 8px 12px;
            width: 132px;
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

            <div class="peer-bulk-actions">
                <button type="submit" name="action" value="draft" class="peer-bulk-action btn-sipeer" style="background:#475569;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                    {{ __('app.btn_draft') }}
                </button>
                <button type="submit" name="action" value="submit" class="peer-bulk-action inline-flex items-center gap-1.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ __('app.btn_submit') }}
                </button>
                <a href="{{ route('peer-records.index', $peerType) }}" class="peer-bulk-action inline-flex items-center border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
            </div>
        </form>
    </div>

    @php
    $dialCodes = \App\Support\DialCodes::map();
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
    'reqMap' => $reqMap,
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
            const reqMap          = @json($jsData['reqMap']);
            const cm              = @json($cm);
            const peerType        = @json($peerType);
            const isEmployer      = peerType === 'employer';

            // Mirrors ImportColumnSetting::requiredMap() semantics: unset key defaults to required.
            function isReq(key) {
                return reqMap[key] !== false;
            }
            function reqStar(key) {
                return isReq(key) ? ' <span class="text-red-500">*</span>' : '';
            }
            function reqAttr(key) {
                return isReq(key) ? 'required' : '';
            }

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

            // Strips a detected dial code (and any separator right after it) from a
            // stored phone value, so the number field only ever displays the local
            // digits — the code itself lives in the locked prefix, never typed here.
            function stripPhoneCode(phone, code) {
                const value = String(phone || '').trim();
                if (!code || !value.startsWith(code)) return value;
                return value.slice(code.length).replace(/^[\s-]+/, '');
            }

            function phoneInputGroup(idx, initialData = {}) {
                const phoneValue = fieldValue(initialData, 'phone');
                const selectedCode = detectPhoneCode(phoneValue);
                const localNumber = stripPhoneCode(phoneValue, selectedCode);

                return `
                    <div>
                        <label class="${lc}">${escapeHtml(cm.phoneLabel)}${reqStar('phone')}</label>
                        <div class="grid grid-cols-[minmax(132px,0.55fr)_minmax(0,1fr)] gap-2">
                            <select data-phone-code="${idx}" class="${ic}">
                                ${phoneCodeOpts(selectedCode)}
                            </select>
                            <div class="flex items-stretch border border-gray-300 rounded-lg overflow-hidden focus-within:border-orange-400">
                                <span id="phone-prefix-${idx}" class="flex items-center px-3 bg-gray-50 text-gray-600 text-sm font-medium border-r border-gray-300 select-none whitespace-nowrap">${escapeHtml(selectedCode)}</span>
                                <input type="text" name="rows[${idx}][phone]" id="phone-${idx}"
                                       value="${escapeHtml(localNumber)}" placeholder="${escapeHtml(cm.phPhone)}" inputmode="numeric" ${reqAttr('phone')} class="w-full border-0 px-3 py-2 text-sm focus:outline-none focus:ring-0">
                            </div>
                        </div>
                    </div>`;
            }

            function updatePhonePrefix(idx, dialCode) {
                const prefix = document.getElementById(`phone-prefix-${idx}`);
                if (prefix) prefix.textContent = dialCode || '+62';
            }

            function bindPhoneCode(idx) {
                const $phoneCode = $(`[data-phone-code="${idx}"]`);
                const $country = $(`#country-${idx}`);

                // Dial code is only ever chosen via the dropdown — the number field
                // holds local digits only, so the locked prefix just mirrors whatever
                // the dropdown's current value is.
                $phoneCode.off('change.phoneCode').on('change.phoneCode', function() {
                    updatePhonePrefix(idx, this.value);
                });

                $country.off('change.phoneCountry').on('change.phoneCountry', function() {
                    const dialCode = this.selectedOptions?.[0]?.dataset?.dialCode;
                    if (!dialCode) return;

                    $phoneCode.val(dialCode).trigger('change.select2');
                    updatePhonePrefix(idx, dialCode);
                });

                // The dial code lives only in the dropdown/prefix — this field never
                // accepts anything but digits (typed or pasted).
                const phoneField = document.getElementById(`phone-${idx}`);
                if (phoneField) {
                    phoneField.addEventListener('input', () => {
                        const digits = phoneField.value.replace(/\D+/g, '');
                        if (digits !== phoneField.value) phoneField.value = digits;
                    });
                }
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
                        <label class="${lc}">${escapeHtml(cm.positionLabel)}${reqStar('position')}</label>
                        <select name="rows[${idx}][position]" ${reqAttr('position')} class="${ic}"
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
                        <label class="${lc}">${escapeHtml(cm.industryLabel)}${reqStar('industry')}</label>
                        <select name="rows[${idx}][industry]" ${reqAttr('industry')} class="${ic}"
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
                        <label class="${lc}">${escapeHtml(cm.companyLabel)}${reqStar('company')}</label>
                        <input type="text" name="rows[${idx}][company]" value="${escapeHtml(fieldValue(initialData, 'company'))}" ${reqAttr('company')} class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.countryLabel)}${reqStar('country')}</label>
                        <select name="rows[${idx}][country]" id="country-${idx}" ${reqAttr('country')} class="${ic}">
                            ${nameOpts(countries, cm.selectCountry)}
                        </select>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.emailLabel)}${reqStar('email')}</label>
                        <input type="email" name="rows[${idx}][email]" value="${escapeHtml(fieldValue(initialData, 'email'))}" ${reqAttr('email')} class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.broadSubjectLabel)}${reqStar('broad_subject')}</label>
                        <select name="rows[${idx}][broad_subject_id]" id="broad-${idx}" ${reqAttr('broad_subject')} class="${ic}" onchange="window.loadSpecific(${idx})">
                            ${opts(broadSubjects, cm.selectBroadSubject)}
                            <option value="__other">${escapeHtml(cm.otherLabel)}</option>
                        </select>
                        <div id="broad-other-wrap-${idx}" class="mt-1 hidden">
                            <input type="text" name="rows[${idx}][broad_subject_other]" id="broad-other-${idx}"
                                   value="${escapeHtml(fieldValue(initialData, 'broad_subject_other'))}" placeholder="${escapeHtml(cm.phBroadOther)}" class="${ic}">
                        </div>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.specificSubjectLabel)}${reqStar('specific_subject')}</label>
                        <select name="rows[${idx}][specific_subject_id]" id="specific-${idx}" ${reqAttr('specific_subject')} class="${ic}">
                            <option value="">${escapeHtml(cm.selectBroadFirst)}</option>
                        </select>
                        <div id="specific-other-wrap-${idx}" class="mt-1 hidden">
                            <input type="text" name="rows[${idx}][specific_subject_other]" id="specific-other-${idx}"
                                   value="${escapeHtml(fieldValue(initialData, 'specific_subject_other'))}" placeholder="${escapeHtml(cm.phSpecificOther)}" class="${ic}">
                        </div>
                    </div>
                    ${phoneInputGroup(idx, initialData)}
                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="${lc}">${escapeHtml(cm.facultyContactLabel)}${reqStar('faculty_contact_person')}</label>
                        <input type="text" name="rows[${idx}][faculty_contact_person]" value="${escapeHtml(fieldValue(initialData, 'faculty_contact_person'))}" placeholder="${escapeHtml(cm.phFacultyContact)}" ${reqAttr('faculty_contact_person')} class="${ic}">
                    </div>
                ` : `
                    <div>
                        <label class="${lc}">${escapeHtml(cm.jobTitleLabel)}${reqStar('job_title')}</label>
                        <select name="rows[${idx}][job_title]" ${reqAttr('job_title')} class="${ic}"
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
                        <label class="${lc}">${escapeHtml(cm.departmentLabel)}${reqStar('department')}</label>
                        <input type="text" name="rows[${idx}][department]" value="${escapeHtml(fieldValue(initialData, 'department'))}" placeholder="${escapeHtml(cm.phDepartment)}" ${reqAttr('department')} class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.institutionLabel)}${reqStar('institution')}</label>
                        <input type="text" name="rows[${idx}][institution]" value="${escapeHtml(fieldValue(initialData, 'institution'))}" ${reqAttr('institution')} placeholder="${escapeHtml(cm.phInstitution)}" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.countryLabel)}${reqStar('country')}</label>
                        <select name="rows[${idx}][country]" id="country-${idx}" ${reqAttr('country')} class="${ic}">
                            ${nameOpts(countries, cm.selectCountry)}
                        </select>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.emailLabel)}${reqStar('email')}</label>
                        <input type="email" name="rows[${idx}][email]" value="${escapeHtml(fieldValue(initialData, 'email'))}" placeholder="nama@institusi.edu" ${reqAttr('email')} class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.broadSubjectLabel)}${reqStar('broad_subject')}</label>
                        <select name="rows[${idx}][broad_subject_id]" id="broad-${idx}" ${reqAttr('broad_subject')} class="${ic}" onchange="window.loadSpecific(${idx})">
                            ${opts(broadSubjects, cm.selectBroadSubject)}
                            <option value="__other">${escapeHtml(cm.otherLabel)}</option>
                        </select>
                        <div id="broad-other-wrap-${idx}" class="mt-1 hidden">
                            <input type="text" name="rows[${idx}][broad_subject_other]" id="broad-other-${idx}"
                                   value="${escapeHtml(fieldValue(initialData, 'broad_subject_other'))}" placeholder="${escapeHtml(cm.phBroadOther)}" class="${ic}">
                        </div>
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.specificSubjectLabel)}${reqStar('specific_subject')}</label>
                        <select name="rows[${idx}][specific_subject_id]" id="specific-${idx}" ${reqAttr('specific_subject')} class="${ic}">
                            <option value="">${escapeHtml(cm.selectBroadFirst)}</option>
                        </select>
                        <div id="specific-other-wrap-${idx}" class="mt-1 hidden">
                            <input type="text" name="rows[${idx}][specific_subject_other]" id="specific-other-${idx}"
                                   value="${escapeHtml(fieldValue(initialData, 'specific_subject_other'))}" placeholder="${escapeHtml(cm.phSpecificOther)}" class="${ic}">
                        </div>
                    </div>
                    ${phoneInputGroup(idx, initialData)}
                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="${lc}">${escapeHtml(cm.facultyContactLabel)}${reqStar('faculty_contact_person')}</label>
                        <input type="text" name="rows[${idx}][faculty_contact_person]" value="${escapeHtml(fieldValue(initialData, 'faculty_contact_person'))}" placeholder="${escapeHtml(cm.phFacultyContact)}" ${reqAttr('faculty_contact_person')} class="${ic}">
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
                        <label class="${lc}">${escapeHtml(cm.titleLabel)}${reqStar('title')}</label>
                        <input type="text" name="rows[${idx}][title]" value="${escapeHtml(fieldValue(initialData, 'title'))}" placeholder="${escapeHtml(cm.phTitle)}" ${reqAttr('title')} class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.firstNameLabel)}${reqStar('first_name')}</label>
                        <input type="text" name="rows[${idx}][first_name]" value="${escapeHtml(fieldValue(initialData, 'first_name'))}" ${reqAttr('first_name')} placeholder="${escapeHtml(cm.phFirstName)}" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">${escapeHtml(cm.lastNameLabel)}${reqStar('last_name')}</label>
                        <input type="text" name="rows[${idx}][last_name]" value="${escapeHtml(fieldValue(initialData, 'last_name'))}" placeholder="${escapeHtml(cm.phLastName)}" ${reqAttr('last_name')} class="${ic}">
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

                if (broadSubjectId) {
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

            // Re-combine each row's locked code + local number into a single value
            // only at submit time, so the server keeps receiving the full phone format.
            document.getElementById('multi-form')?.addEventListener('submit', () => {
                document.querySelectorAll('[data-phone-code]').forEach((select) => {
                    const idx = select.dataset.phoneCode;
                    const input = document.getElementById(`phone-${idx}`);
                    if (!input) return;
                    const local = input.value.trim();
                    input.value = local ? select.value + local : '';
                });
            });
        })();

    </script>
    @include('peer-records.partials.institutional-email-client-validation')
</x-app-layout>
