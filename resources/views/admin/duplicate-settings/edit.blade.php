<x-app-layout :title="__('admin.duplicate_settings_title')">
    <style>[x-cloak] { display: none !important; }</style>
    <div class="max-w-xl space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">{{ __('admin.duplicate_settings_title') }}</h2>
                <p class="text-xs text-gray-500 mt-1">{{ __('admin.duplicate_settings_desc') }}</p>
            </div>

            <form method="POST" action="{{ route('duplicate-settings.update') }}" class="px-5 py-5 space-y-4"
                x-data="{ enabled: {{ old('enabled', $enabled) ? 'true' : 'false' }} }">
                @csrf
                @method('PUT')

                <div>
                    <input type="hidden" name="enabled" value="0">
                    <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                        <input type="checkbox" name="enabled" value="1" x-model="enabled"
                            @checked(old('enabled', $enabled)) class="rounded border-gray-300 text-orange-500">
                        {{ __('admin.duplicate_enabled_label') }}
                    </label>
                    <p class="text-xs text-gray-500 mt-1">{{ __('admin.duplicate_enabled_hint') }}</p>
                    @error('enabled')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="enabled" x-cloak>
                    <label
                        class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.duplicate_year_gap_label') }}</label>
                    <input type="number" name="year_gap" min="1" value="{{ old('year_gap', $yearGap) }}"
                        :disabled="!enabled" :required="enabled"
                        placeholder="{{ __('admin.duplicate_year_gap_placeholder') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('year_gap')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-400 mt-1">{{ __('admin.duplicate_year_gap_hint') }}</p>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-sipeer">{{ __('admin.save_settings') }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
