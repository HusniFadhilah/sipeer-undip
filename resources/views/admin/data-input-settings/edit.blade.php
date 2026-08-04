<x-app-layout :title="__('admin.data_input_settings_title')">
    <div class="max-w-3xl space-y-4">
        @if (session('success'))
            <div
                style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 14px;border-radius:8px;font-size:.83rem;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('data-input-settings.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-4 border-b border-gray-200">
                    <h2 class="font-semibold text-gray-800">{{ __('admin.section_internal_input') }}</h2>
                    <p class="text-xs text-gray-500 mt-1">{{ __('admin.section_internal_input_desc') }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-100">
                    @foreach (['academic' => __('peer.academic_peer'), 'employer' => __('peer.employer_peer')] as $type => $label)
                        <div class="px-5 py-4 space-y-2">
                            <div class="text-sm font-semibold text-gray-700 mb-2">{{ $label }}</div>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="internal_{{ $type }}_excel" value="1"
                                    {{ $settings['internal_' . $type . '_excel'] ? 'checked' : '' }}>
                                {{ __('admin.toggle_excel_import') }}
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="internal_{{ $type }}_multiple" value="1"
                                    {{ $settings['internal_' . $type . '_multiple'] ? 'checked' : '' }}>
                                {{ __('admin.toggle_create_multiple') }}
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="internal_{{ $type }}_manual" value="1"
                                    {{ $settings['internal_' . $type . '_manual'] ? 'checked' : '' }}>
                                {{ __('admin.toggle_create_manual') }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-4 border-b border-gray-200">
                    <h2 class="font-semibold text-gray-800">{{ __('admin.section_survey_link') }}</h2>
                    <p class="text-xs text-gray-500 mt-1">{{ __('admin.section_survey_link_desc') }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-100">
                    @foreach (['academic' => __('peer.academic_peer'), 'employer' => __('peer.employer_peer')] as $type => $label)
                        <div class="px-5 py-4 space-y-2">
                            <div class="text-sm font-semibold text-gray-700 mb-2">{{ $label }}</div>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="survey_{{ $type }}_nomination" value="1"
                                    {{ $settings['survey_' . $type . '_nomination'] ? 'checked' : '' }}>
                                {{ __('admin.toggle_nomination_mode') }}
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="survey_{{ $type }}_self" value="1"
                                    {{ $settings['survey_' . $type . '_self'] ? 'checked' : '' }}>
                                {{ __('admin.toggle_self_mode') }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn-sipeer">{{ __('admin.save_settings') }}</button>
        </form>
    </div>
</x-app-layout>
