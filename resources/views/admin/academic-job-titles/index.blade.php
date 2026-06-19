<x-app-layout :title="__('admin.academic_job_titles')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div></div>
            <a href="{{ route('academic-job-titles.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_academic_job_title') }}</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.academic_job_title_name') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('admin.sort_order') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($titles as $title)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $title->name }}</td>
                        <td class="px-4 py-3 text-center font-mono text-gray-500">{{ $title->sort_order }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="{{ $title->is_active ? 'badge-validated' : 'badge-need_revision' }}">{{ $title->is_active ? __('app.active') : __('app.inactive') }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('academic-job-titles.edit', $title) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">{{ __('app.btn_edit') }}</a>
                                <form method="POST" action="{{ route('academic-job-titles.destroy', $title) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="swalDelete(this.closest('form'), @json(__('admin.academic_job_title_delete_confirm')))" class="text-red-500 hover:text-red-700 text-xs font-medium">{{ __('app.btn_delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
