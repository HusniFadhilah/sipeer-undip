<x-app-layout :title="__('survey.links_page_title')">
<div class="max-w-3xl space-y-6">

    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 14px;border-radius:8px;font-size:.83rem;">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:10px 14px;border-radius:8px;font-size:.83rem;">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Academic Links --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-gray-800">{{ __('survey.links_academic_title') }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ __('survey.links_academic_desc') }}</p>
            </div>
            @if(\App\Services\ImportSettingService::isEnabled('survey_academic_nomination') || \App\Services\ImportSettingService::isEnabled('survey_academic_self'))
            <form method="POST" action="{{ route('survey-links.store') }}" class="flex flex-wrap justify-end gap-2">
                @csrf
                <input type="hidden" name="peer_type" value="academic">
                <input type="text" name="label" value="{{ old('peer_type') === 'academic' ? old('label') : '' }}" placeholder="{{ __('survey.links_label_placeholder') }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-44">
                <input type="text" name="survey_title" value="{{ old('peer_type') === 'academic' ? old('survey_title') : '' }}" placeholder="{{ __('survey.links_survey_title_placeholder') }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-52">
                <select name="form_type" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                    @if(\App\Services\ImportSettingService::isEnabled('survey_academic_nomination'))
                    <option value="nominate" {{ (old('peer_type') === 'academic' && old('form_type') === 'nominate') ? 'selected' : '' }}>{{ __('survey.links_form_type_nominate') }}</option>
                    @endif
                    @if(\App\Services\ImportSettingService::isEnabled('survey_academic_self'))
                    <option value="self"     {{ (old('peer_type') === 'academic' && old('form_type') === 'self')     ? 'selected' : '' }}>{{ __('survey.links_form_type_self') }}</option>
                    @endif
                </select>
                <input type="text" name="custom_token" value="{{ old('peer_type') === 'academic' ? old('custom_token') : '' }}" placeholder="{{ __('survey.links_slug_placeholder') }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-44">
                <button type="submit" class="btn-sipeer text-sm">+ {{ __('survey.links_generate') }}</button>
            </form>
            @else
            <span class="text-xs text-red-400 italic">{{ __('survey.mode_disabled') }}</span>
            @endif
        </div>

        @php $academicLinks = $links->where('peer_type', 'academic'); @endphp
        @if($academicLinks->isEmpty())
        <div class="px-5 py-6 text-center text-sm text-gray-400">{{ __('survey.links_empty_academic') }}</div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($academicLinks as $link)
            <div class="px-5 py-3 flex items-center gap-3 {{ $link->is_active ? '' : 'opacity-50' }}">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        @if($link->survey_title)
                        <span class="text-xs font-semibold text-gray-700">{{ $link->survey_title }}</span>
                        @elseif($link->label)
                        <span class="text-xs font-semibold text-gray-500">{{ $link->label }}</span>
                        @endif
                        <span class="text-xs px-1.5 py-0.5 rounded font-semibold {{ $link->form_type === 'self' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $link->form_type === 'self' ? __('survey.links_form_type_self') : __('survey.links_form_type_nominate') }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <code class="text-xs text-blue-700 bg-blue-50 px-2 py-1 rounded break-all select-all" id="link-{{ $link->id }}">{{ url('/qs/' . $link->token) }}</code>
                        <button type="button" onclick="copyLink('{{ $link->id }}')"
                            class="flex-shrink-0 text-xs text-gray-500 hover:text-gray-800 border border-gray-300 rounded px-2 py-1">
                            {{ __('survey.links_copy') }}
                        </button>
                    </div>
                    <div class="text-xs text-gray-400 mt-1">
                        {{ __('survey.links_created_at') }}: {{ $link->created_at->format('d M Y H:i') }}
                        @if(!$link->is_active)<span class="ml-2 text-red-500 font-semibold">{{ __('survey.links_inactive_badge') }}</span>@endif
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('survey-links.toggle', $link) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border {{ $link->is_active ? 'border-orange-300 text-orange-600 hover:bg-orange-50' : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                            {{ $link->is_active ? __('survey.links_deactivate') : __('survey.links_activate') }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('survey-links.destroy', $link) }}"
                        onsubmit='return confirm(@json(__('survey.links_delete_confirm')))'>
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                            {{ __('app.btn_delete') }}
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Employer Links --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-gray-800">{{ __('survey.links_employer_title') }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ __('survey.links_employer_desc') }}</p>
            </div>
            @if(\App\Services\ImportSettingService::isEnabled('survey_employer_nomination') || \App\Services\ImportSettingService::isEnabled('survey_employer_self'))
            <form method="POST" action="{{ route('survey-links.store') }}" class="flex flex-wrap justify-end gap-2">
                @csrf
                <input type="hidden" name="peer_type" value="employer">
                <input type="text" name="label" value="{{ old('peer_type') === 'employer' ? old('label') : '' }}" placeholder="{{ __('survey.links_label_placeholder') }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-44">
                <input type="text" name="survey_title" value="{{ old('peer_type') === 'employer' ? old('survey_title') : '' }}" placeholder="{{ __('survey.links_survey_title_placeholder') }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-52">
                <select name="form_type" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                    @if(\App\Services\ImportSettingService::isEnabled('survey_employer_nomination'))
                    <option value="nominate" {{ (old('peer_type') === 'employer' && old('form_type') === 'nominate') ? 'selected' : '' }}>{{ __('survey.links_form_type_nominate') }}</option>
                    @endif
                    @if(\App\Services\ImportSettingService::isEnabled('survey_employer_self'))
                    <option value="self"     {{ (old('peer_type') === 'employer' && old('form_type') === 'self')     ? 'selected' : '' }}>{{ __('survey.links_form_type_self') }}</option>
                    @endif
                </select>
                <input type="text" name="custom_token" value="{{ old('peer_type') === 'employer' ? old('custom_token') : '' }}" placeholder="{{ __('survey.links_slug_placeholder') }}" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-44">
                <button type="submit" class="btn-sipeer text-sm">+ {{ __('survey.links_generate') }}</button>
            </form>
            @else
            <span class="text-xs text-red-400 italic">{{ __('survey.mode_disabled') }}</span>
            @endif
        </div>

        @php $employerLinks = $links->where('peer_type', 'employer'); @endphp
        @if($employerLinks->isEmpty())
        <div class="px-5 py-6 text-center text-sm text-gray-400">{{ __('survey.links_empty_employer') }}</div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($employerLinks as $link)
            <div class="px-5 py-3 flex items-center gap-3 {{ $link->is_active ? '' : 'opacity-50' }}">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        @if($link->survey_title)
                        <span class="text-xs font-semibold text-gray-700">{{ $link->survey_title }}</span>
                        @elseif($link->label)
                        <span class="text-xs font-semibold text-gray-500">{{ $link->label }}</span>
                        @endif
                        <span class="text-xs px-1.5 py-0.5 rounded font-semibold {{ $link->form_type === 'self' ? 'bg-purple-100 text-purple-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $link->form_type === 'self' ? __('survey.links_form_type_self') : __('survey.links_form_type_nominate') }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <code class="text-xs text-orange-700 bg-orange-50 px-2 py-1 rounded break-all select-all" id="link-{{ $link->id }}">{{ url('/qs/' . $link->token) }}</code>
                        <button type="button" onclick="copyLink('{{ $link->id }}')"
                            class="flex-shrink-0 text-xs text-gray-500 hover:text-gray-800 border border-gray-300 rounded px-2 py-1">
                            {{ __('survey.links_copy') }}
                        </button>
                    </div>
                    <div class="text-xs text-gray-400 mt-1">
                        {{ __('survey.links_created_at') }}: {{ $link->created_at->format('d M Y H:i') }}
                        @if(!$link->is_active)<span class="ml-2 text-red-500 font-semibold">{{ __('survey.links_inactive_badge') }}</span>@endif
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('survey-links.toggle', $link) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border {{ $link->is_active ? 'border-orange-300 text-orange-600 hover:bg-orange-50' : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                            {{ $link->is_active ? __('survey.links_deactivate') : __('survey.links_activate') }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('survey-links.destroy', $link) }}"
                        onsubmit='return confirm(@json(__('survey.links_delete_confirm')))'>
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                            {{ __('app.btn_delete') }}
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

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
</script>
</x-app-layout>
