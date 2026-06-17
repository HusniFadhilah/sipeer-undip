<x-app-layout :title="__('admin.employer_positions')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div></div>
            <a href="{{ route('employer-positions.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_employer_position') }}</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.position_name') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.position_category') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('admin.sort_order') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($positions as $position)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $position->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $position->category ?? '-' }}</td>
                        <td class="px-4 py-3 text-center font-mono text-gray-500">{{ $position->sort_order }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="{{ $position->is_active ? 'badge-validated' : 'badge-need_revision' }}">{{ $position->is_active ? __('app.active') : __('app.inactive') }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('employer-positions.edit', $position) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">{{ __('app.btn_edit') }}</a>
                                <form method="POST" action="{{ route('employer-positions.destroy', $position) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="swalDelete(this.closest('form'), 'Employer position ini akan dihapus permanen.')" class="text-red-500 hover:text-red-700 text-xs font-medium">{{ __('app.btn_delete') }}</button>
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
