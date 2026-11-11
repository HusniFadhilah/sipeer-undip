<x-app-layout :title="__('admin.banned_email_settings_title')">
    <div class="max-w-4xl space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">{{ __('admin.banned_email_settings_title') }}</h2>
                <p class="text-xs text-gray-500 mt-1">{{ __('admin.banned_email_settings_desc') }}</p>
            </div>

            <form method="POST" action="{{ route('banned-email-settings.update') }}" class="px-5 py-5 space-y-5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach(['academic', 'employer'] as $type)
                    <fieldset class="rounded-xl border border-gray-200 p-4 space-y-4">
                        <legend class="px-2 font-semibold text-gray-800">{{ __('peer.' . $type . '_peer') }}</legend>
                        <div>
                            <input type="hidden" name="{{ $type }}[require_institutional]" value="0">
                            <label for="{{ $type }}-institutional" class="flex items-start gap-2 text-sm font-medium text-gray-700">
                                <input id="{{ $type }}-institutional" type="checkbox" name="{{ $type }}[require_institutional]" value="1"
                                    @checked((bool) old($type . '.require_institutional', $settings[$type]['require_institutional']))
                                    class="mt-0.5 rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                                <span>{{ __('admin.institutional_email_required_label') }}</span>
                            </label>
                            <p class="text-xs text-gray-500 mt-2">{{ __('admin.institutional_email_required_hint') }}</p>
                            @error($type . '.require_institutional')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="{{ $type }}-keywords" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.banned_email_keywords_label') }}</label>
                            <input id="{{ $type }}-keywords" type="text" name="{{ $type }}[keywords]" maxlength="1000"
                                value="{{ old($type . '.keywords', $settings[$type]['keywords']) }}"
                                placeholder="{{ __('admin.banned_email_keywords_placeholder') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                            @error($type . '.keywords')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            <p class="text-xs text-gray-500 mt-2">{{ __('admin.banned_email_keywords_hint') }}</p>
                        </div>
                    </fieldset>
                    @endforeach
                </div>
                <p class="text-xs text-gray-500">{{ __('admin.email_policy_independent_hint') }}</p>
                <button type="submit" class="btn-sipeer">{{ __('admin.save_settings') }}</button>
            </form>
        </div>
    </div>
</x-app-layout>
