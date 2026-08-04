<x-app-layout :title="__('admin.add_specific_subject')">
    <div class="max-w-md">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">{{ __('admin.add_specific_subject') }}</h2>
                <a href="{{ route('specific-subjects.index') }}"
                    class="text-sm text-gray-500">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('specific-subjects.store') }}" class="px-6 pb-5 pt-3 space-y-4">
                @csrf
                <input type="hidden" name="type" value="{{ request('type', 'academic') }}">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.select_broad_subject') }}
                        <span class="text-red-500">*</span></label>
                    @if ($broadSubjects->isEmpty())
                        <p class="text-xs text-amber-600">{{ __('admin.no_broad_subjects_for_type') }}</p>
                    @endif
                    <select name="broad_subject_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">{{ __('admin.select_broad_subject') }}</option>
                        @foreach ($broadSubjects as $bs)
                            <option value="{{ $bs->id }}"
                                {{ old('broad_subject_id') == $bs->id ? 'selected' : '' }}>{{ $bs->name }}</option>
                        @endforeach
                    </select>
                    @error('broad_subject_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.name') }} <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.sort_order') }}</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300">
                    <label class="text-sm text-gray-700">{{ __('app.active') }}</label>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-sipeer">{{ __('app.btn_save') }}</button>
                    <a href="{{ route('specific-subjects.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
