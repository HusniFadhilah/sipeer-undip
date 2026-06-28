<x-app-layout :title="__('app.btn_add') . ' ' . __('peer.' . $peerType . '_peer')">
    <div class="max-w-4xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">{{ __('app.btn_add') }} {{ __('peer.' . $peerType . '_peer') }}</h2>
                <a href="{{ route('peer-records.index', $peerType) }}" class="text-sm text-gray-500 hover:text-gray-700">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('peer-records.store', $peerType) }}" class="px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf
                <input type="hidden" name="peer_type" value="{{ $peerType }}">

                @if($user->isAdmin())
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.lbl_faculty') }} <span class="text-red-500">*</span></label>
                    <select name="faculty_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">{{ __('peer.select_faculty') }}</option>
                        @foreach($faculties as $f)
                            <option value="{{ $f->id }}" {{ old('faculty_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                        @endforeach
                    </select>
                    @error('faculty_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.lbl_faculty') }}</label>
                    <input type="text" value="{{ $user->faculty?->name }}" disabled class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500">
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.year') }} <span class="text-red-500">*</span></label>
                    <input type="number" name="year" value="{{ old('year', date('Y')) }}" required min="2000" max="2099" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('year')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.title') }}</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="{{ __('peer.placeholder_title') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.first_name') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.last_name') }}</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>

                @if($peerType === 'employer')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.position') }} <span class="text-red-500">*</span></label>
                    <select name="position" id="position-select" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"
                            onchange="toggleOther(this,'position-other-wrap')">
                        <option value="">-- Pilih Position --</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->name }}" {{ old('position') === $pos->name ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                        <option value="Other" {{ old('position') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('position')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="position-other-wrap" class="{{ old('position') === 'Other' ? '' : 'hidden' }} mt-2">
                        <input type="text" name="position_other" value="{{ old('position_other') }}"
                               placeholder="Specify position..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('position_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.industry') }} <span class="text-red-500">*</span></label>
                    <select name="industry" id="industry-select" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"
                            onchange="toggleOther(this,'industry-other-wrap')">
                        <option value="">-- Pilih Industry --</option>
                        @foreach($industries as $ind)
                            <option value="{{ $ind->name }}" {{ old('industry') === $ind->name ? 'selected' : '' }}>{{ $ind->name }}</option>
                        @endforeach
                        <option value="Other" {{ old('industry') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('industry')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="industry-other-wrap" class="{{ old('industry') === 'Other' ? '' : 'hidden' }} mt-2">
                        <input type="text" name="industry_other" value="{{ old('industry_other') }}"
                               placeholder="Specify industry..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('industry_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.company') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="company" value="{{ old('company') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('company')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.country') }}</label>
                    <select name="country" id="country-select" data-select2="false"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @if(old('country'))
                            <option value="{{ old('country') }}" selected>{{ old('country') }}</option>
                        @endif
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.phone') }}</label>
                    <div class="grid grid-cols-[minmax(132px,0.55fr)_minmax(0,1fr)] gap-2">
                        <select id="phone-code-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"></select>
                        <input type="text" name="phone" id="phone-input" value="{{ old('phone') }}" placeholder="{{ __('peer.placeholder_phone') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    </div>
                </div>
                @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.job_title') }} <span class="text-red-500">*</span></label>
                    <select name="job_title" id="job-title-select" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"
                            onchange="toggleOther(this,'job-title-other-wrap')">
                        <option value="">-- Pilih Job Title --</option>
                        @foreach($jobTitles as $jt)
                            <option value="{{ $jt->name }}" {{ old('job_title') === $jt->name ? 'selected' : '' }}>{{ $jt->name }}</option>
                        @endforeach
                    </select>
                    @error('job_title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="job-title-other-wrap" class="{{ old('job_title') === 'Other' ? '' : 'hidden' }} mt-2">
                        <input type="text" name="job_title_other" value="{{ old('job_title_other') }}"
                               placeholder="Specify job title..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('job_title_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.department') }}</label>
                    <input type="text" name="department" value="{{ old('department') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.institution') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="institution" value="{{ old('institution') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('institution')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.country') }}</label>
                    <select name="country" id="country-select" data-select2="false"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @if(old('country'))
                            <option value="{{ old('country') }}" selected>{{ old('country') }}</option>
                        @endif
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.phone') }}</label>
                    <div class="grid grid-cols-[minmax(132px,0.55fr)_minmax(0,1fr)] gap-2">
                        <select id="phone-code-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"></select>
                        <input type="text" name="phone" id="phone-input" value="{{ old('phone') }}" placeholder="{{ __('peer.placeholder_phone') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.broad_subject') }} <span class="text-red-500">*</span></label>
                    <select name="broad_subject_id" id="broad_subject_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">{{ __('peer.select_broad_subject') }}</option>
                        @foreach($broadSubjects as $bs)
                            <option value="{{ $bs->id }}" {{ old('broad_subject_id') == $bs->id ? 'selected' : '' }}>{{ $bs->name }}</option>
                        @endforeach
                        <option value="__other" {{ old('broad_subject_id') === '__other' ? 'selected' : '' }}>{{ __('peer.other') }}</option>
                    </select>
                    @error('broad_subject_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="broad_subject_other_wrap" class="mt-2 {{ old('broad_subject_id') === '__other' ? '' : 'hidden' }}">
                        <input type="text" name="broad_subject_other" id="broad_subject_other" value="{{ old('broad_subject_other') }}" placeholder="{{ __('peer.placeholder_broad_other') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('broad_subject_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.specific_subject') }} <span class="text-red-500">*</span></label>
                    <select name="specific_subject_id" id="specific_subject_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">{{ __('peer.select_specific_subject') }}</option>
                        @if(old('specific_subject_id') === '__other')
                            <option value="__other" selected>{{ __('peer.other') }}</option>
                        @endif
                    </select>
                    @error('specific_subject_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="specific_subject_other_wrap" class="mt-2 hidden">
                        <input type="text" name="specific_subject_other" id="specific_subject_other" value="{{ old('specific_subject_other') }}" placeholder="{{ __('peer.placeholder_specific_other') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('specific_subject_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                @endif

                @if($user->isAdmin())
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.status') }}</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @foreach(['draft', 'submitted', 'need_revision', 'validated', 'locked'] as $s)
                            <option value="{{ $s }}" {{ old('status', 'draft') == $s ? 'selected' : '' }}>{{ __('app.status_' . $s) }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.notes') }}</label>
                    <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">{{ old('notes') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.faculty_contact_person') }} <span class="text-gray-400 text-xs">(opsional)</span></label>
                    <input type="text" name="faculty_contact_person" value="{{ old('faculty_contact_person') }}" placeholder="Nama kontak person yang menginput data" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>

                @if($user->isAdmin())
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.revision_note_from_admin') }}</label>
                    <textarea name="revision_note" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">{{ old('revision_note') }}</textarea>
                </div>
                @endif

                <div class="md:col-span-2 flex gap-3 pt-2">
                    <button type="submit" class="btn-sipeer">{{ __('app.btn_save_data') }}</button>
                    <a href="{{ route('peer-records.index', $peerType) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                </div>
            </form>
        </div>
    </div>

    @if($peerType === 'academic')
    @php
        $createSpecificSubjects = $specificSubjects->map(fn($s) => ['id' => $s->id, 'broad_subject_id' => $s->broad_subject_id, 'name' => $s->name])->values();
    @endphp
    <script>
    (() => {
        const broadSelect = document.getElementById('broad_subject_id');
        const specificSelect = document.getElementById('specific_subject_id');
        const broadOtherWrap = document.getElementById('broad_subject_other_wrap');
        const specificOtherWrap = document.getElementById('specific_subject_other_wrap');
        const oldSpecificId = @json(old('specific_subject_id'));
        const specificSubjects = @json($createSpecificSubjects);

        const refreshSelect2 = (element, placeholder) => {
            if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.select2) return;
            const $element = window.jQuery(element);
            if (!$element.length) return;
            if ($element.hasClass('select2-hidden-accessible')) {
                $element.select2('destroy');
            }

            $element.select2({
                allowClear: true,
                dropdownAutoWidth: false,
                placeholder,
                width: '100%',
            });
        };
        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[char]);
        const otherOption = '<option value="__other">' + @json(__('peer.other')) + '</option>';

        const toggleOtherInputs = () => {
            broadOtherWrap.classList.toggle('hidden', broadSelect.value !== '__other');
            specificOtherWrap.classList.toggle('hidden', specificSelect.value !== '__other');
        };

        const setSpecificOptions = (html, selected = '') => {
            specificSelect.innerHTML = html;
            if (selected) {
                specificSelect.value = selected;
            }
            toggleOtherInputs();
            refreshSelect2(specificSelect, @json(__('peer.select_specific_subject')));
        };

        const loadSpecificSubjects = (selected = '') => {
            const broadId = broadSelect.value;
            toggleOtherInputs();

            if (!broadId) {
                setSpecificOptions(`<option value="">${@json(__('peer.select_specific_subject'))}</option>`);
                return;
            }

            if (broadId === '__other') {
                setSpecificOptions(`<option value="">${@json(__('peer.select_specific_subject'))}</option>${otherOption}`, '__other');
                return;
            }

            const subjects = specificSubjects.filter((subject) => String(subject.broad_subject_id) === String(broadId));
            const options = subjects.map((subject) => `<option value="${escapeHtml(subject.id)}">${escapeHtml(subject.name)}</option>`).join('');
            setSpecificOptions(`<option value="">${@json(__('peer.select_specific_subject'))}</option>${options}${otherOption}`, selected);
        };

        let subjectFieldsInitialized = false;
        const initSubjectFields = () => {
            if (subjectFieldsInitialized) return;
            subjectFieldsInitialized = true;

            refreshSelect2(broadSelect, @json(__('peer.select_broad_subject')));

            if (window.jQuery) {
                window.jQuery(broadSelect).off('change.peerSubject').on('change.peerSubject', () => loadSpecificSubjects());
                window.jQuery(specificSelect).off('change.peerSubject').on('change.peerSubject', toggleOtherInputs);
            } else {
                broadSelect.addEventListener('change', () => loadSpecificSubjects());
                specificSelect.addEventListener('change', toggleOtherInputs);
            }

            loadSpecificSubjects(oldSpecificId);
        };

        if (window.jQuery?.fn?.select2) {
            initSubjectFields();
        } else {
            window.addEventListener('sipeer:ready', initSubjectFields, { once: true });
            document.addEventListener('DOMContentLoaded', () => {
                if (window.jQuery?.fn?.select2) initSubjectFields();
            }, { once: true });
        }
    })();
    </script>
    @endif

    <script>
    function toggleOther(select, wrapId) {
        document.getElementById(wrapId).classList.toggle('hidden', select.value !== 'Other');
    }
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.select2) return;

        function select2Opts(url, placeholder, getExtraData) {
            return {
                placeholder: placeholder,
                allowClear: true,
                tags: true,
                width: '100%',
                ajax: {
                    url: url,
                    delay: 200,
                    data: function(params) {
                        var extra = getExtraData ? getExtraData() : {};
                        extra.q = params.term || '';
                        return extra;
                    },
                    processResults: function(data) {
                        return { results: data.map(function(r) { return { id: r.name, text: r.name }; }) };
                    },
                    cache: true,
                },
                minimumInputLength: 0,
            };
        }

        $('#country-select').select2(select2Opts('/api/countries', @json(__('app.select_country')), null));
    });
    </script>
    @include('peer-records.partials.institutional-email-client-validation')

    @php
    $dialCodes = \App\Support\DialCodes::map();
    $phoneCountriesJson = $countries->map(fn($c) => [
        'name' => $c->name,
        'dial_code' => $dialCodes[strtoupper((string) $c->code)] ?? null,
    ])->filter(fn($c) => $c['dial_code'])->values();
    @endphp
    <script>
    (() => {
        const phoneCountries = @json($phoneCountriesJson);
        const phoneCodeSelect = document.getElementById('phone-code-select');
        const phoneInput = document.getElementById('phone-input');

        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

        function detectDialCode(phone) {
            const val = String(phone || '').trim();
            return phoneCountries.map(c => c.dial_code).filter(Boolean)
                .sort((a, b) => b.length - a.length)
                .find(code => val.startsWith(code)) || '+62';
        }

        function buildOptions(selected) {
            const fallback = phoneCountries.some(c => c.dial_code === selected) ? selected : '+62';
            return `<option value="">${esc(@json(__('peer.select_phone_code')))}</option>` +
                phoneCountries.map(c =>
                    `<option value="${esc(c.dial_code)}"${c.dial_code === fallback ? ' selected' : ''}>${esc(c.name)} (${esc(c.dial_code)})</option>`
                ).join('');
        }

        function applyDialCode(code) {
            if (!code || !phoneInput) return;
            const cur = phoneInput.value.trim();
            if (!cur) { phoneInput.value = code + ' '; return; }
            const known = phoneCountries.map(c => c.dial_code).filter(Boolean)
                .sort((a, b) => b.length - a.length)
                .find(c => cur.startsWith(c));
            if (known && known !== code) {
                phoneInput.value = code + ' ' + cur.slice(known.length).trimStart();
            } else if (!known && !cur.startsWith('+')) {
                phoneInput.value = code + ' ' + cur;
            }
        }

        function init() {
            if (!phoneCodeSelect || !phoneInput) return;
            phoneCodeSelect.innerHTML = buildOptions(detectDialCode(phoneInput.value));
            phoneCodeSelect.addEventListener('change', () => applyDialCode(phoneCodeSelect.value));

            const lookup = {};
            phoneCountries.forEach(c => { if (c.name && c.dial_code) lookup[c.name] = c.dial_code; });

            const syncFromCountry = name => {
                const code = lookup[name];
                if (!code) return;
                phoneCodeSelect.value = code;
                applyDialCode(code);
            };

            const countrySelect = document.getElementById('country-select');
            if (countrySelect) {
                if (window.jQuery) {
                    window.jQuery(countrySelect).on('change', function () { syncFromCountry(this.value); });
                } else {
                    countrySelect.addEventListener('change', function () { syncFromCountry(this.value); });
                }
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
    </script>
</x-app-layout>
