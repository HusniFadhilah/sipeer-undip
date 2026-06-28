<x-app-layout :title="__('admin.edit_file') . ' — ' . __('admin.global_download_label')">
    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-gray-800">{{ __('admin.edit_file') }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ __('admin.global_download_label') }}</p>
                </div>
                <a href="{{ route('global-downloads.index') }}" class="text-sm text-gray-500">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('global-downloads.update', $download) }}" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                @csrf @method('PUT')

                @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.file_title') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $download->title) }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.file_description') }}</label>
                    <textarea name="description" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">{{ old('description', $download->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.change_file') }}</label>
                    <input type="file" name="file"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-sipeer hover:file:bg-orange-100">
                    <p class="text-xs text-gray-400 mt-1">
                        {{ __('app.current_file') }}: <span class="font-mono">{{ $download->original_filename }}</span> ({{ $download->formatted_size }})
                    </p>
                </div>
                <div class="flex gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.sort_order') }}</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $download->sort_order) }}" min="0" max="9999"
                            class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <label class="flex items-center gap-2 cursor-pointer mt-2">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $download->is_active) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-orange-600 focus:ring-orange-500 w-4 h-4">
                            <span class="text-sm text-gray-700">{{ __('app.active') }}</span>
                        </label>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-sipeer">{{ __('app.btn_save') }}</button>
                    <a href="{{ route('global-downloads.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
