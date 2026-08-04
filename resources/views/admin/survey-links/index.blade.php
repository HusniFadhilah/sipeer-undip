<x-app-layout :title="__('survey.links_page_title')">
    <div class="max-w-5xl space-y-6">

        @if (session('success'))
            <div
                style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 14px;border-radius:8px;font-size:.83rem;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:10px 14px;border-radius:8px;font-size:.83rem;">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $groups = [
                'academic' => [
                    'title' => __('survey.links_academic_title'),
                    'desc' => __('survey.links_academic_desc'),
                    'empty' => __('survey.links_empty_academic'),
                    'nomination_mode' => 'survey_academic_nomination',
                    'self_mode' => 'survey_academic_self',
                    'url_class' => 'text-blue-700 bg-blue-50',
                    'badge_class' => 'bg-blue-100 text-blue-700',
                ],
                'employer' => [
                    'title' => __('survey.links_employer_title'),
                    'desc' => __('survey.links_employer_desc'),
                    'empty' => __('survey.links_empty_employer'),
                    'nomination_mode' => 'survey_employer_nomination',
                    'self_mode' => 'survey_employer_self',
                    'url_class' => 'text-orange-700 bg-orange-50',
                    'badge_class' => 'bg-orange-100 text-orange-700',
                ],
            ];
        @endphp

        @foreach ($groups as $peerType => $meta)
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-4 border-b border-gray-200">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="font-semibold text-gray-800">{{ $meta['title'] }}</h2>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $meta['desc'] }}</p>
                        </div>
                    </div>

                    @if (
                        \App\Services\ImportSettingService::isEnabled($meta['nomination_mode']) ||
                            \App\Services\ImportSettingService::isEnabled($meta['self_mode']))
                        <form method="POST" action="{{ route('survey-links.store') }}" class="mt-4 grid gap-3">
                            @csrf
                            <input type="hidden" name="peer_type" value="{{ $peerType }}">
                            <div class="grid grid-cols-1 lg:grid-cols-5 gap-2">
                                <input type="text" name="label"
                                    value="{{ old('peer_type') === $peerType ? old('label') : '' }}"
                                    placeholder="{{ __('survey.links_label_placeholder') }}"
                                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                                <input type="text" name="survey_title"
                                    value="{{ old('peer_type') === $peerType ? old('survey_title') : '' }}"
                                    placeholder="{{ __('survey.links_survey_title_placeholder') }}"
                                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm lg:col-span-2">
                                <select name="form_type" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                                    @if (\App\Services\ImportSettingService::isEnabled($meta['nomination_mode']))
                                        <option value="nominate"
                                            {{ old('peer_type') === $peerType && old('form_type') === 'nominate' ? 'selected' : '' }}>
                                            {{ __('survey.links_form_type_nominate') }}</option>
                                    @endif
                                    @if (\App\Services\ImportSettingService::isEnabled($meta['self_mode']))
                                        <option value="self"
                                            {{ old('peer_type') === $peerType && old('form_type') === 'self' ? 'selected' : '' }}>
                                            {{ __('survey.links_form_type_self') }}</option>
                                    @endif
                                </select>
                                <input type="text" name="custom_token"
                                    value="{{ old('peer_type') === $peerType ? old('custom_token') : '' }}"
                                    placeholder="{{ __('survey.links_slug_placeholder') }}"
                                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                            </div>

                            <div class="rounded-lg border border-gray-100 bg-gray-50 p-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700">
                                        <input type="checkbox" name="show_in_faculty_menu" value="1"
                                            class="rounded border-gray-300 text-orange-600"
                                            {{ old('peer_type') === $peerType && old('show_in_faculty_menu') ? 'checked' : '' }}>
                                        {{ __('survey.links_show_in_faculty_menu') }}
                                    </label>
                                    <select name="visibility_scope"
                                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-xs"
                                        data-survey-scope="{{ $peerType }}-new">
                                        <option value="global"
                                            {{ old('peer_type') === $peerType && old('visibility_scope') === 'faculty' ? '' : 'selected' }}>
                                            {{ __('survey.links_visibility_global') }}</option>
                                        <option value="faculty"
                                            {{ old('peer_type') === $peerType && old('visibility_scope') === 'faculty' ? 'selected' : '' }}>
                                            {{ __('survey.links_visibility_faculty') }}</option>
                                    </select>
                                    <button type="submit" class="btn-sipeer text-sm">+
                                        {{ __('survey.links_generate') }}</button>
                                </div>
                                <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-2"
                                    data-survey-faculties="{{ $peerType }}-new">
                                    @foreach ($faculties as $faculty)
                                        <label class="inline-flex items-center gap-2 text-xs text-gray-600">
                                            <input type="checkbox" name="faculty_ids[]" value="{{ $faculty->id }}"
                                                class="rounded border-gray-300 text-orange-600"
                                                {{ old('peer_type') === $peerType && in_array($faculty->id, old('faculty_ids', [])) ? 'checked' : '' }}>
                                            {{ $faculty->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <details class="rounded-lg border border-gray-100 bg-gray-50 p-3">
                                <summary class="cursor-pointer text-xs font-semibold text-gray-700">
                                    {{ __('survey.links_consent_customize') }}</summary>
                                <p class="text-xs text-gray-400 mt-2 mb-2">
                                    {{ __('survey.links_consent_customize_hint') }}</p>
                                <div class="grid gap-2">
                                    <input type="text" name="consent_heading"
                                        value="{{ old('peer_type') === $peerType ? old('consent_heading') : '' }}"
                                        placeholder="{{ __('survey.consent_heading') }}"
                                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                                    <textarea name="consent_intro" rows="2" placeholder="{{ __('survey.consent_intro') }}"
                                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">{{ old('peer_type') === $peerType ? old('consent_intro') : '' }}</textarea>
                                    <textarea name="consent_items" rows="4" placeholder="{{ __('survey.links_consent_items_placeholder') }}"
                                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">{{ old('peer_type') === $peerType ? old('consent_items') : '' }}</textarea>
                                </div>
                            </details>
                        </form>
                    @else
                        <span
                            class="mt-3 inline-block text-xs text-red-400 italic">{{ __('survey.mode_disabled') }}</span>
                    @endif
                </div>

                @php $peerLinks = $links->where('peer_type', $peerType); @endphp
                @if ($peerLinks->isEmpty())
                    <div class="px-5 py-6 text-center text-sm text-gray-400">{{ $meta['empty'] }}</div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($peerLinks as $link)
                            @php $pickerKey = $peerType . '-' . $link->id; @endphp
                            <div class="px-5 py-4 {{ $link->is_active ? '' : 'opacity-60' }}">
                                <div class="flex flex-col sm:flex-row items-start gap-3">
                                    <div class="w-full flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 mb-1">
                                            <span
                                                class="text-sm font-semibold text-gray-800">{{ $link->survey_title ?: ($link->label ?: ucfirst($link->peer_type) . ' Survey') }}</span>
                                            <span
                                                class="text-xs px-1.5 py-0.5 rounded font-semibold {{ $link->form_type === 'self' ? 'bg-purple-100 text-purple-700' : $meta['badge_class'] }}">
                                                {{ $link->form_type === 'self' ? __('survey.links_form_type_self') : __('survey.links_form_type_nominate') }}
                                            </span>
                                            @if (!$link->is_active)
                                                <span
                                                    class="text-xs text-red-500 font-semibold">{{ __('survey.links_inactive_badge') }}</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-2 w-full min-w-0">
                                            <code
                                                class="block flex-1 min-w-0 text-xs {{ $meta['url_class'] }} px-2 py-1 rounded break-all select-all"
                                                id="link-{{ $link->id }}">{{ url('/qs/' . $link->token) }}</code>
                                            <button type="button" onclick="copyLink('{{ $link->id }}')"
                                                class="flex-shrink-0 text-xs text-gray-500 hover:text-gray-800 border border-gray-300 rounded px-2 py-1">
                                                {{ __('survey.links_copy') }}
                                            </button>
                                        </div>
                                        <div class="text-xs text-gray-400 mt-1">
                                            {{ __('survey.links_created_at') }}:
                                            {{ $link->created_at->format('d M Y H:i') }}
                                        </div>
                                    </div>
                                    <div class="flex w-full sm:w-auto items-center gap-2 flex-wrap sm:flex-shrink-0">
                                        <form method="POST" action="{{ route('survey-links.toggle', $link) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="text-xs px-3 py-1.5 rounded-lg border {{ $link->is_active ? 'border-orange-300 text-orange-600 hover:bg-orange-50' : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                                                {{ $link->is_active ? __('survey.links_deactivate') : __('survey.links_activate') }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('survey-links.destroy', $link) }}"
                                            onsubmit='return confirm(@json(__('survey.links_delete_confirm')))'>
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                                                {{ __('app.btn_delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('survey-links.visibility', $link) }}"
                                    class="mt-3 rounded-lg border border-gray-100 bg-gray-50 p-3">
                                    @csrf @method('PATCH')
                                    <div class="flex flex-wrap items-center gap-3">
                                        <label
                                            class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700">
                                            <input type="checkbox" name="show_in_faculty_menu" value="1"
                                                class="rounded border-gray-300 text-orange-600"
                                                {{ $link->show_in_faculty_menu ? 'checked' : '' }}>
                                            {{ __('survey.links_show_in_faculty_menu') }}
                                        </label>
                                        <select name="visibility_scope"
                                            class="border border-gray-300 rounded-lg px-3 py-1.5 text-xs"
                                            data-survey-scope="{{ $pickerKey }}">
                                            <option value="global"
                                                {{ $link->visibility_scope === 'global' ? 'selected' : '' }}>
                                                {{ __('survey.links_visibility_global') }}</option>
                                            <option value="faculty"
                                                {{ $link->visibility_scope === 'faculty' ? 'selected' : '' }}>
                                                {{ __('survey.links_visibility_faculty') }}</option>
                                        </select>
                                        <button type="submit"
                                            class="text-xs px-3 py-1.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-white">{{ __('app.btn_save') }}</button>
                                        <span class="text-xs text-gray-400">
                                            {{ $link->show_in_faculty_menu ? ($link->visibility_scope === 'global' ? __('survey.links_visible_all_faculties') : __('survey.links_visible_selected_faculties')) : __('survey.links_hidden_from_faculty_menu') }}
                                        </span>
                                    </div>
                                    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-2"
                                        data-survey-faculties="{{ $pickerKey }}">
                                        @foreach ($faculties as $faculty)
                                            <label class="inline-flex items-center gap-2 text-xs text-gray-600">
                                                <input type="checkbox" name="faculty_ids[]"
                                                    value="{{ $faculty->id }}"
                                                    class="rounded border-gray-300 text-orange-600"
                                                    {{ $link->faculties->contains($faculty->id) ? 'checked' : '' }}>
                                                {{ $faculty->name }}
                                            </label>
                                        @endforeach
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach

        <p class="text-xs text-gray-400 px-1">
            {{ __('survey.links_access_note') }}
        </p>
    </div>

    <script>
        function copyLink(id) {
            const el = document.getElementById('link-' + id);
            if (!el) return;
            navigator.clipboard.writeText(el.textContent.trim()).then(() => {
                const btn = el.parentElement.querySelector('button');
                if (btn) {
                    const t = btn.textContent;
                    btn.textContent = @json(__('survey.links_copied'));
                    setTimeout(() => btn.textContent = t, 1500);
                }
            });
        }

        function syncSurveyFacultyPickers() {
            document.querySelectorAll('[data-survey-scope]').forEach((select) => {
                const key = select.getAttribute('data-survey-scope');
                const picker = document.querySelector('[data-survey-faculties="' + key + '"]');
                if (!picker) return;
                picker.style.display = select.value === 'faculty' ? 'grid' : 'none';
                select.onchange = syncSurveyFacultyPickers;
            });
        }

        document.addEventListener('DOMContentLoaded', syncSurveyFacultyPickers);
    </script>
</x-app-layout>
