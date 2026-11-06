@php
    $dialCodes = \App\Support\DialCodes::map();
    $req = fn(string $key): bool => $reqMap[$key] ?? true;
    $multi = fn(string $key): bool => $multiMap[$key] ?? false;
@endphp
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.title') }} @if($req('title'))<span class="text-red-500">*</span>@endif</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="{{ __('peer.placeholder_title') }}" maxlength="255" @if($req('title')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.first_name') }} @if($req('first_name'))<span class="text-red-500">*</span>@endif</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" @if($req('first_name')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.last_name') }} @if($req('last_name'))<span class="text-red-500">*</span>@endif</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" @if($req('last_name')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                @if($peerType === 'employer')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.position') }} @if($req('position'))<span class="text-red-500">*</span>@endif</label>
                    <select name="position" id="position-select" @if($req('position')) required @endif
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.industry') }} @if($req('industry'))<span class="text-red-500">*</span>@endif</label>
                    <select name="industry" id="industry-select" @if($req('industry')) required @endif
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.company') }} @if($req('company'))<span class="text-red-500">*</span>@endif</label>
                    <input type="text" name="company" value="{{ old('company') }}" @if($req('company')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('company')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.country') }} @if($req('country'))<span class="text-red-500">*</span>@endif</label>
                    <select name="country" id="country-select" @if($req('country')) required @endif
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">{{ __('app.select_country') }}</option>
                        @foreach($countries as $c)
                            <option value="{{ $c->name }}" data-dial-code="{{ $dialCodes[strtoupper((string) $c->code)] ?? '' }}" {{ old('country') == $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('country')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.email') }} @if($req('email'))<span class="text-red-500">*</span>@endif</label>
                    <input type="email" name="email" value="{{ old('email') }}" @if($req('email')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.phone') }} @if($req('phone'))<span class="text-red-500">*</span>@endif</label>
                    <div class="grid grid-cols-[minmax(132px,0.55fr)_minmax(0,1fr)] gap-2">
                        <select id="phone-code-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"></select>
                        <div class="flex items-stretch border border-gray-300 rounded-lg overflow-hidden focus-within:border-orange-400">
                            <span id="phone-prefix" class="flex items-center px-3 bg-gray-50 text-gray-600 text-sm font-medium border-r border-gray-300 select-none whitespace-nowrap">+62</span>
                            <input type="text" name="phone" id="phone-input" value="{{ old('phone') }}" placeholder="{{ __('peer.placeholder_phone') }}" inputmode="numeric" @if($req('phone')) required @endif class="w-full border-0 px-3 py-2 text-sm focus:outline-none focus:ring-0">
                        </div>
                    </div>
                    @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                @include('peer-records.partials.subject-fields')
                @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.job_title') }} @if($req('job_title'))<span class="text-red-500">*</span>@endif</label>
                    <select name="job_title" id="job-title-select" @if($req('job_title')) required @endif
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.department') }} @if($req('department'))<span class="text-red-500">*</span>@endif</label>
                    <input type="text" name="department" value="{{ old('department') }}" @if($req('department')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('department')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.institution') }} @if($req('institution'))<span class="text-red-500">*</span>@endif</label>
                    <input type="text" name="institution" value="{{ old('institution') }}" @if($req('institution')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('institution')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.country') }} @if($req('country'))<span class="text-red-500">*</span>@endif</label>
                    <select name="country" id="country-select" @if($req('country')) required @endif
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">{{ __('app.select_country') }}</option>
                        @foreach($countries as $c)
                            <option value="{{ $c->name }}" data-dial-code="{{ $dialCodes[strtoupper((string) $c->code)] ?? '' }}" {{ old('country') == $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('country')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.email') }} @if($req('email'))<span class="text-red-500">*</span>@endif</label>
                    <input type="email" name="email" value="{{ old('email') }}" @if($req('email')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.phone') }} @if($req('phone'))<span class="text-red-500">*</span>@endif</label>
                    <div class="grid grid-cols-[minmax(132px,0.55fr)_minmax(0,1fr)] gap-2">
                        <select id="phone-code-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"></select>
                        <div class="flex items-stretch border border-gray-300 rounded-lg overflow-hidden focus-within:border-orange-400">
                            <span id="phone-prefix" class="flex items-center px-3 bg-gray-50 text-gray-600 text-sm font-medium border-r border-gray-300 select-none whitespace-nowrap">+62</span>
                            <input type="text" name="phone" id="phone-input" value="{{ old('phone') }}" placeholder="{{ __('peer.placeholder_phone') }}" inputmode="numeric" @if($req('phone')) required @endif class="w-full border-0 px-3 py-2 text-sm focus:outline-none focus:ring-0">
                        </div>
                    </div>
                    @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                @include('peer-records.partials.subject-fields')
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.notes') }} @if($req('notes'))<span class="text-red-500">*</span>@endif</label>
                    <textarea name="notes" rows="3" @if($req('notes')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">{{ old('notes') }}</textarea>
                    @error('notes')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.faculty_contact_person') }} @if($req('faculty_contact_person'))<span class="text-red-500">*</span>@else<span class="text-gray-400 text-xs">(opsional)</span>@endif</label>
                    <input type="text" name="faculty_contact_person" value="{{ old('faculty_contact_person') }}" placeholder="Nama kontak person yang menginput data" @if($req('faculty_contact_person')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('faculty_contact_person')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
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

    @if(in_array($peerType, ['academic', 'employer']))
    @php
        $createSpecificSubjects = $specificSubjects->map(fn($s) => ['id' => $s->id, 'broad_subject_id' => $s->broad_subject_id, 'name' => $s->name])->values();
    @endphp
    <script>
    (() => {
        const broadSelect = document.getElementById('broad_subject_id');
        const specificSelect = document.getElementById('specific_subject_id');
        const broadOtherWrap = document.getElementById('broad_subject_other_wrap');
        const specificOtherWrap = document.getElementById('specific_subject_other_wrap');
        const oldSpecificId = @json(old('specific_subject_ids', old('specific_subject_id')));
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

        const selectedValues = (select) => Array.from(select.selectedOptions || [])
            .map((option) => String(option.value))
            .filter(Boolean);
        const hasSelectedValue = (select, value) => selectedValues(select).includes(value);
        const setSelectedValues = (select, selected) => {
            const values = Array.isArray(selected) ? selected.map(String) : (selected ? [String(selected)] : []);
            Array.from(select.options).forEach((option) => {
                option.selected = values.includes(String(option.value));
            });
        };

        const toggleOtherInputs = () => {
            broadOtherWrap.classList.toggle('hidden', !hasSelectedValue(broadSelect, '__other'));
            specificOtherWrap.classList.toggle('hidden', !hasSelectedValue(specificSelect, '__other'));
        };

        const setSpecificOptions = (html, selected = []) => {
            specificSelect.innerHTML = html;
            setSelectedValues(specificSelect, selected);
            toggleOtherInputs();
            refreshSelect2(specificSelect, @json(__('peer.select_specific_subject')));
        };

        const loadSpecificSubjects = (selected = []) => {
            const broadIds = selectedValues(broadSelect).filter((value) => value !== '__other');
            const broadHasOther = hasSelectedValue(broadSelect, '__other');
            toggleOtherInputs();
            const placeholder = broadSelect.multiple ? '' : `<option value="">${@json(__('peer.select_specific_subject'))}</option>`;

            if (!broadIds.length && !broadHasOther) {
                setSpecificOptions(placeholder);
                return;
            }

            if (!broadIds.length && broadHasOther) {
                setSpecificOptions(`${placeholder}${otherOption}`, ['__other']);
                return;
            }

            const subjects = specificSubjects.filter((subject) => broadIds.includes(String(subject.broad_subject_id)));
            const options = subjects.map((subject) => `<option value="${escapeHtml(subject.id)}">${escapeHtml(subject.name)}</option>`).join('');
            setSpecificOptions(`${placeholder}${options}${otherOption}`, selected);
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
    @include('peer-records.partials.institutional-email-client-validation')

    @php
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
        const phonePrefix = document.getElementById('phone-prefix');

        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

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

        // #phone-code-select is picked up by the app-wide select2 initializer before
        // it has real options (it starts empty in the markup). Re-init select2 here
        // now that buildOptions() has populated it, so the visible dropdown label
        // always matches the underlying select's real value.
        function refreshSelect2() {
            if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.select2) return;
            const $el = window.jQuery(phoneCodeSelect);
            if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
            $el.select2({ allowClear: false, dropdownAutoWidth: false, width: '100%' });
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

            // Dial code is only ever chosen via the dropdown — the number field
            // holds local digits only, so the locked prefix just mirrors whatever
            // the dropdown's current value is.
            const onCodeChange = () => updatePrefix(phoneCodeSelect.value);
            if (window.jQuery) {
                window.jQuery(phoneCodeSelect).on('change', onCodeChange);
            } else {
                phoneCodeSelect.addEventListener('change', onCodeChange);
            }

            const lookup = {};
            phoneCountries.forEach(c => { if (c.name && c.dial_code) lookup[c.name] = c.dial_code; });

            const syncFromCountry = name => setDialCode(lookup[name]);

            const countrySelect = document.getElementById('country-select');
            if (countrySelect) {
                if (window.jQuery) {
                    window.jQuery(countrySelect).on('change', function () { syncFromCountry(this.value); });
                } else {
                    countrySelect.addEventListener('change', function () { syncFromCountry(this.value); });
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
</x-app-layout>
