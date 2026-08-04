<x-app-layout :title="__('admin.add_territory')">
    <div class="max-w-lg">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">{{ __('admin.add_territory') }}</h2>
                <a href="{{ route('territories.index') }}"
                    class="text-sm text-gray-500 hover:text-gray-700">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('territories.store') }}" class="px-6 pb-5 pt-3 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.territory_name') }} <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="100"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error('name') border-red-400 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.country_label') }}</label>
                    <select name="country_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">— {{ __('admin.select_country') }} —</option>
                        @foreach ($countries as $c)
                            <option value="{{ $c->id }}" {{ old('country_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('country_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        {{ old('is_active', '1') ? 'checked' : '' }}
                        class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                    <label for="is_active" class="text-sm text-gray-700">{{ __('app.active') }}</label>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-sipeer">{{ __('app.btn_save') }}</button>
                    <a href="{{ route('territories.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
