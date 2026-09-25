<x-app-layout :title="__('admin.import_column_settings_title')">
    <div class="max-w-5xl space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">{{ __('admin.import_required_columns') }}</h2>
                <p class="text-xs text-gray-500 mt-1">{{ __('admin.import_column_settings_desc') }}</p>
            </div>

            <form method="POST" action="{{ route('import-column-settings.update') }}">
                @csrf
                @method('PUT')

                <div class="p-5 space-y-5">
                    @foreach ($contexts as $context => $contextLabel)
                        @php($settings = $settingsByContext->get($context, collect()))
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <div
                                class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-800">{{ $contextLabel }}</h3>
                                    <p class="text-xs text-gray-400">{{ $context }}</p>
                                </div>
                                <span class="text-xs text-gray-500">{{ $settings->where('is_required', true)->count() }}
                                    wajib</span>
                            </div>

                            <div class="grid sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-gray-100">
                                @foreach ($settings->chunk((int) ceil(max($settings->count(), 1) / 2)) as $chunk)
                                    <div class="divide-y divide-gray-100">
                                        @foreach ($chunk as $setting)
                                            <label
                                                class="flex items-center justify-between gap-4 px-4 py-3 hover:bg-gray-50">
                                                <div>
                                                    <div class="text-sm font-semibold text-gray-800">
                                                        {{ $setting->label }}</div>
                                                    <div class="text-xs text-gray-400">{{ $setting->column_key }}</div>
                                                    @if (\App\Models\ImportColumnSetting::canAllowMultiple($setting->column_key, $context))
                                                        <label class="mt-2 inline-flex items-center gap-2 text-xs text-gray-500">
                                                            <input type="checkbox"
                                                                name="multiple[{{ $context }}][{{ $setting->column_key }}]"
                                                                value="1"
                                                                class="rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                                                                {{ $setting->allows_multiple ? 'checked' : '' }}>
                                                            {{ __('admin.allow_multiple_selection') }}
                                                        </label>
                                                    @endif
                                                </div>
                                                <input type="checkbox"
                                                    name="required[{{ $context }}][{{ $setting->column_key }}]"
                                                    value="1"
                                                    class="rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                                                    {{ $setting->is_required ? 'checked' : '' }}>
                                            </label>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="px-5 py-4 border-t border-gray-200 flex items-center justify-end gap-3">
                    <button type="submit" class="btn-sipeer">{{ __('admin.save_settings') }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
