<x-app-layout :title="__('admin.files_downloads_title')">
    <div class="space-y-4">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="font-semibold text-gray-800 text-lg">{{ __('admin.files_downloads_title') }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ __('admin.files_downloads_desc') }}</p>
            </div>
            <a href="{{ route('downloads.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_file') }}</a>
        </div>

        @if(session('success'))
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 14px;border-radius:8px;font-size:.83rem;">
            {{ session('success') }}
        </div>
        @endif

        <div class="flex gap-2 flex-wrap">
            <a href="{{ route('downloads.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('scope') ? 'bg-sipeer text-white' : 'bg-white border border-gray-300 text-gray-600' }}" style="{{ !request('scope') ? 'background-color:#F37021;' : '' }}">{{ __('admin.filter_all_scope') }}</a>
            <a href="{{ route('downloads.index', ['scope' => 'global']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('scope') === 'global' ? 'bg-sipeer text-white' : 'bg-white border border-gray-300 text-gray-600' }}" style="{{ request('scope') === 'global' ? 'background-color:#F37021;' : '' }}">{{ __('admin.scope_global') }}</a>
            <a href="{{ route('downloads.index', ['scope' => 'faculty']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('scope') === 'faculty' ? 'bg-sipeer text-white' : 'bg-white border border-gray-300 text-gray-600' }}" style="{{ request('scope') === 'faculty' ? 'background-color:#F37021;' : '' }}">{{ __('admin.scope_faculty') }}</a>

            @if(request('scope') === 'faculty')
            <form method="GET" class="inline-flex">
                <input type="hidden" name="scope" value="faculty">
                <select name="faculty_id" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-1.5 text-xs">
                    <option value="">{{ __('admin.all_faculties') }}</option>
                    @foreach($faculties as $f)
                    <option value="{{ $f->id }}" {{ (string) request('faculty_id') === (string) $f->id ? 'selected' : '' }}>{{ $f->code }} — {{ $f->name }}</option>
                    @endforeach
                </select>
            </form>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            @if($downloads->isEmpty())
            <div class="px-5 py-10 text-center text-sm text-gray-400">{{ __('app.no_data') }}</div>
            @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 w-24">{{ __('admin.file_thumbnail') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.file_title') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.scope_label') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 w-20">{{ __('admin.file_size') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 w-24">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 w-28">{{ __('app.date') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 w-48">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($downloads as $dl)
                    <tr class="hover:bg-gray-50 {{ !$dl->is_active ? 'opacity-50' : '' }}">
                        <td class="px-4 py-3">
                            @if($dl->has_thumbnail)
                                <img src="{{ route('downloads.thumbnail', $dl) }}" alt="{{ $dl->title }}" class="w-16 h-12 object-cover rounded border border-gray-200">
                            @else
                                <div class="w-16 h-12 rounded border border-dashed border-gray-200 bg-gray-50 text-gray-300 text-[10px] flex items-center justify-center">No image</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $dl->title }}</div>
                            <div class="text-xs text-gray-400 mt-0.5 font-mono">{{ $dl->original_filename }}</div>
                            @if($dl->show_as_popup)
                                <div class="text-[10px] text-orange-600 bg-orange-50 inline-flex px-1.5 py-0.5 rounded mt-1">{{ __('admin.file_popup_badge') }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($dl->is_global)
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium bg-blue-50 text-blue-600">{{ __('admin.scope_badge_global') }}</span>
                            @else
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium bg-orange-50 text-orange-600">{{ __('admin.scope_badge_faculty') }}</span>
                            <div class="text-xs text-gray-500 mt-1">{{ $dl->faculties->pluck('code')->implode(', ') }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-gray-500 text-xs">{{ $dl->formatted_size }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($dl->is_active)
                                <span class="badge badge-validated">{{ __('app.active') }}</span>
                            @else
                                <span class="badge badge-need_revision">{{ __('app.inactive') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-gray-500 text-xs">{{ $dl->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ route('downloads.download', $dl) }}" class="text-sipeer hover:text-orange-700 text-xs font-medium">{{ __('admin.downloads') }}</a>
                                <form method="POST" action="{{ route('downloads.toggle', $dl) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs font-medium {{ $dl->is_active ? 'text-orange-500 hover:text-orange-700' : 'text-green-600 hover:text-green-800' }}">
                                        {{ $dl->is_active ? __('app.btn_deactivate') : __('app.btn_activate') }}
                                    </button>
                                </form>
                                <a href="{{ route('downloads.edit', $dl) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">{{ __('app.btn_edit') }}</a>
                                <form method="POST" action="{{ route('downloads.destroy', $dl) }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                        data-download-delete
                                        data-confirm-message="{{ __('admin.download_delete_confirm') }}"
                                        class="text-red-500 hover:text-red-700 text-xs font-medium">{{ __('app.btn_delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    <script>
    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-download-delete]');
        if (!button) return;

        swalDelete(button.closest('form'), button.dataset.confirmMessage);
    });
    </script>
</x-app-layout>
