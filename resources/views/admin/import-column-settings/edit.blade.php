<x-app-layout title="Pengaturan Kolom Import">
    <div class="max-w-3xl space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">{{ __('admin.import_required_columns') }}</h2>
                <p class="text-xs text-gray-500 mt-1">Centang kolom yang wajib diisi saat preview/import Excel. Default sistem: semua wajib kecuali Phone.</p>
            </div>

            <form method="POST" action="{{ route('import-column-settings.update') }}">
                @csrf
                @method('PUT')

                <div class="divide-y divide-gray-100">
                    @foreach($settings as $setting)
                    <label class="flex items-center justify-between gap-4 px-5 py-3 hover:bg-gray-50">
                        <div>
                            <div class="text-sm font-semibold text-gray-800">{{ $setting->label }}</div>
                            <div class="text-xs text-gray-400">{{ $setting->column_key }}</div>
                        </div>
                        <input
                            type="checkbox"
                            name="required[{{ $setting->column_key }}]"
                            value="1"
                            class="rounded border-gray-300 text-orange-600 focus:ring-orange-500"
                            {{ $setting->is_required ? 'checked' : '' }}
                        >
                    </label>
                    @endforeach
                </div>

                <div class="px-5 py-4 border-t border-gray-200 flex items-center justify-end gap-3">
                    <button type="submit" class="btn-sipeer">{{ __('admin.save_settings') }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
