<x-app-layout :title="__('admin.duplicate_settings_title')">
    <style>[x-cloak] { display: none !important; }</style>
    <div class="max-w-xl space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">{{ __('admin.duplicate_settings_title') }}</h2>
                <p class="text-xs text-gray-500 mt-1">{{ __('admin.duplicate_settings_desc') }}</p>
            </div>

            <form method="POST" action="{{ route('duplicate-settings.update') }}" class="px-5 py-5 space-y-4"
                x-data="{ policy: @js(old('policy', $policy)) }">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.duplicate_policy_label') }}</label>
                    <div class="space-y-2">
                        <label class="flex items-start gap-3 rounded-lg border border-gray-200 p-3 cursor-pointer">
                            <input type="radio" name="policy" value="strict" x-model="policy"
                                @checked(old('policy', $policy) === 'strict') class="mt-1 text-orange-500">
                            <span>
                                <span class="block text-sm font-medium text-gray-800">{{ __('admin.duplicate_policy_strict') }}</span>
                                <span class="block text-xs text-gray-500 mt-1">{{ __('admin.duplicate_policy_strict_hint') }}</span>
                            </span>
                        </label>
                        <label class="flex items-start gap-3 rounded-lg border border-gray-200 p-3 cursor-pointer">
                            <input type="radio" name="policy" value="year_gap" x-model="policy"
                                @checked(old('policy', $policy) === 'year_gap') class="mt-1 text-orange-500">
                            <span>
                                <span class="block text-sm font-medium text-gray-800">{{ __('admin.duplicate_policy_gap') }}</span>
                                <span class="block text-xs text-gray-500 mt-1">{{ __('admin.duplicate_policy_gap_hint') }}</span>
                            </span>
                        </label>
                        <label class="flex items-start gap-3 rounded-lg border border-gray-200 p-3 cursor-pointer">
                            <input type="radio" name="policy" value="allow" x-model="policy"
                                @checked(old('policy', $policy) === 'allow') class="mt-1 text-orange-500">
                            <span>
                                <span class="block text-sm font-medium text-gray-800">{{ __('admin.duplicate_policy_allow') }}</span>
                                <span class="block text-xs text-gray-500 mt-1">{{ __('admin.duplicate_policy_allow_hint') }}</span>
                            </span>
                        </label>
                    </div>
                    @error('policy')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="policy !== 'allow'" x-cloak>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.duplicate_scope_label') }}</label>
                    <select name="scope" :disabled="policy === 'allow'" :required="policy !== 'allow'"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="same_type" @selected(old('scope', $scope) === 'same_type')>{{ __('admin.duplicate_scope_same_type') }}</option>
                        <option value="all_types" @selected(old('scope', $scope) === 'all_types')>{{ __('admin.duplicate_scope_all_types') }}</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">{{ __('admin.duplicate_scope_hint') }}</p>
                    @error('scope')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="policy === 'year_gap'" x-cloak>
                    <label
                        class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.duplicate_year_gap_label') }}</label>
                    <input type="number" name="year_gap" min="1" value="{{ old('year_gap', $yearGap) }}"
                        :disabled="policy !== 'year_gap'" :required="policy === 'year_gap'"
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
