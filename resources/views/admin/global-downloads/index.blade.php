<x-app-layout :title="__('admin.global_downloads')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500">{{ __('admin.global_download_note') }}</p>
            <a href="{{ route('global-downloads.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_file') }}</a>
        </div>

        @if(session('success'))
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 14px;border-radius:8px;font-size:.83rem;">
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center gap-2">
                <svg class="w-4 h-4 text-sipeer" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span class="font-semibold text-gray-700 text-sm">{{ __('admin.global_downloads') }}</span>
                <span class="ml-auto text-xs text-gray-400">{{ $downloads->count() }} file</span>
            </div>

            @if($downloads->isEmpty())
            <div class="px-5 py-10 text-center text-sm text-gray-400">{{ __('app.no_data') }}</div>
            @else
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.file_title') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.file_description') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 w-20">{{ __('admin.file_size') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 w-24">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 w-28">{{ __('app.date') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 w-48" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($downloads as $dl)
                    <tr class="hover:bg-gray-50 {{ !$dl->is_active ? 'opacity-50' : '' }}">
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $dl->title }}</div>
                            <div class="text-xs text-gray-400 mt-0.5 font-mono">{{ $dl->original_filename }}</div>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs max-w-xs">{{ $dl->description ?? '—' }}</td>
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
                                <a href="{{ route('global-downloads.download', $dl) }}"
                                   class="inline-flex items-center gap-1 text-sipeer hover:text-orange-700 text-xs font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    {{ __('admin.downloads') }}
                                </a>
                                <form method="POST" action="{{ route('global-downloads.toggle', $dl) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs font-medium {{ $dl->is_active ? 'text-orange-500 hover:text-orange-700' : 'text-green-600 hover:text-green-800' }}">
                                        {{ $dl->is_active ? __('app.btn_deactivate') : __('app.btn_activate') }}
                                    </button>
                                </form>
                                <a href="{{ route('global-downloads.edit', $dl) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">{{ __('app.btn_edit') }}</a>
                                <form method="POST" action="{{ route('global-downloads.destroy', $dl) }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                        onclick="swalDelete(this.closest('form'), @json(__('admin.download_delete_confirm')))"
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
</x-app-layout>
