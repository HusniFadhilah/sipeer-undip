<x-app-layout :title="__('admin.edit_specific_subject') . ': ' . $specificSubject->name">
    <div class="max-w-md">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">{{ __('admin.edit_specific_subject') }}</h2>
                <a href="{{ route('specific-subjects.index') }}"
                    class="text-sm text-gray-500">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('specific-subjects.update', $specificSubject) }}"
                class="px-6 pb-5 pt-3 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.select_broad_subject') }}
                        <span class="text-red-500">*</span></label>
                    <select name="broad_subject_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @foreach ($broadSubjects as $bs)
                            <option value="{{ $bs->id }}"
                                {{ old('broad_subject_id', $specificSubject->broad_subject_id) == $bs->id ? 'selected' : '' }}>
                                {{ $bs->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.name') }} <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $specificSubject->name) }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.sort_order') }}</label>
                    <input type="number" name="sort_order"
                        value="{{ old('sort_order', $specificSubject->sort_order) }}" min="0"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1"
                        {{ $specificSubject->is_active ? 'checked' : '' }} class="rounded border-gray-300">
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
