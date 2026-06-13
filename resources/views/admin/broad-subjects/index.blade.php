<x-app-layout title="Broad Subject">
    <div class="space-y-4">
        <div class="flex justify-end">
            <a href="{{ route('broad-subjects.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_broad_subject') }}</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.sort_order') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.name') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Specific Subjects</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($subjects as $s)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-400">{{ $s->sort_order }}</td>
                        <td class="px-4 py-3 font-medium">{{ $s->name }}</td>
                        <td class="px-4 py-3 text-center">{{ $s->specific_subjects_count }}</td>
                        <td class="px-4 py-3 text-center"><span class="{{ $s->is_active ? 'badge-validated' : 'badge-need_revision' }}">{{ $s->is_active ? __('app.active') : __('app.inactive') }}</span></td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('broad-subjects.edit', $s) }}" class="text-blue-500 text-xs font-medium">{{ __('app.btn_edit') }}</a>
                                <form method="POST" action="{{ route('broad-subjects.destroy', $s) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="swalDelete(this.closest('form'), 'Broad subject ini akan dihapus permanen.')" class="text-red-500 text-xs font-medium">{{ __('app.btn_delete') }}</button>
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
