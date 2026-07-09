<x-app-layout :title="__('admin.edit_file')">
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">{{ __('admin.edit_file') }}</h2>
                <a href="{{ route('downloads.index') }}" class="text-sm text-gray-500">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('downloads.update', $download) }}" enctype="multipart/form-data" class="px-6 py-5">
                @csrf
                @method('PUT')

                @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
                    <strong>{{ __('app.validation_failed') }}:</strong>
                    <ul class="mt-1 list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.scope_label') }}</label>
                    <div class="flex gap-4">
                        <label class="inline-flex items-center gap-1.5 text-sm">
                            <input type="radio" name="scope" value="global" onchange="toggleFacultyPicker()" {{ old('scope', $download->is_global ? 'global' : 'faculty') === 'global' ? 'checked' : '' }}>
                            {{ __('admin.scope_global') }}
                        </label>
                        <label class="inline-flex items-center gap-1.5 text-sm">
                            <input type="radio" name="scope" value="faculty" onchange="toggleFacultyPicker()" {{ old('scope', $download->is_global ? 'global' : 'faculty') === 'faculty' ? 'checked' : '' }}>
                            {{ __('admin.scope_faculty') }}
                        </label>
                    </div>
                </div>

                @php $selectedFacultyIds = old('faculty_ids', $download->faculties->pluck('id')->all()); @endphp
                <div id="faculty-picker" class="mb-5" style="display:none">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.select_faculties') }}</label>
                    <div class="border border-gray-300 rounded-lg p-3 max-h-48 overflow-y-auto grid grid-cols-2 gap-1">
                        @foreach($faculties as $f)
                        <label class="inline-flex items-center gap-1.5 text-xs">
                            <input type="checkbox" name="faculty_ids[]" value="{{ $f->id }}" {{ in_array($f->id, $selectedFacultyIds) ? 'checked' : '' }}>
                            {{ $f->code }} — {{ $f->name }}
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.file_title') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $download->title) }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.file_description') }}</label>
                    <textarea name="description" rows="2"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">{{ old('description', $download->description) }}</textarea>
                </div>
                <div class="mb-4">
                    <p class="text-xs text-gray-400 mb-1">{{ $download->original_filename }} ({{ $download->formatted_size }})</p>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.change_file') }}</label>
                    <input type="file" name="file"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-sipeer hover:file:bg-orange-100">
                    <p class="text-xs text-gray-400 mt-1">{{ __('admin.max_file_size') }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.file_thumbnail') }}</label>
                    @if($download->has_thumbnail)
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ route('downloads.thumbnail', $download) }}" alt="{{ $download->title }}" class="w-24 h-16 object-cover rounded border border-gray-200">
                            <label class="inline-flex items-center gap-1.5 text-xs text-red-500">
                                <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-gray-300">
                                {{ __('admin.remove_thumbnail') }}
                            </label>
                        </div>
                    @endif
                    <input type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-sipeer hover:file:bg-orange-100">
                    <p class="text-xs text-gray-400 mt-1">{{ __('admin.file_thumbnail_hint') }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.sort_order') }}</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $download->sort_order) }}" min="0" max="9999"
                        class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>
                <div class="mb-4">
                    <label class="inline-flex items-center gap-1.5 text-sm">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $download->is_active) ? 'checked' : '' }}>
                        {{ __('app.active') }}
                    </label>
                </div>
                <div class="mb-4">
                    <label class="inline-flex items-start gap-2 text-sm">
                        <input type="checkbox" name="show_as_popup" value="1" {{ old('show_as_popup', $download->show_as_popup) ? 'checked' : '' }} class="rounded border-gray-300 mt-1">
                        <span>
                            {{ __('admin.file_show_as_popup') }}
                            <span class="block text-xs text-gray-400">{{ __('admin.file_show_as_popup_hint') }}</span>
                        </span>
                    </label>
                </div>

                <div class="flex gap-3 pt-4 mt-2 border-t border-gray-100">
                    <button type="submit" class="btn-sipeer">{{ __('app.btn_submit') }}</button>
                    <a href="{{ route('downloads.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                </div>
            </form>
        </div>
    </div>

<script>
function toggleFacultyPicker() {
    const faculty = document.querySelector('input[name="scope"][value="faculty"]').checked;
    document.getElementById('faculty-picker').style.display = faculty ? '' : 'none';
}
toggleFacultyPicker();
</script>
</x-app-layout>
