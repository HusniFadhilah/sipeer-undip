<x-app-layout title="Master Territory">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div></div>
            <div class="flex items-center gap-2">
                <a href="{{ route('territories.create-multiple') }}" class="inline-flex items-center px-3 py-2 rounded-md bg-gray-800 text-white text-sm font-semibold hover:bg-gray-900">+ Tambah Banyak</a>
                <a href="{{ route('territories.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_territory') }}</a>
            </div>
        </div>
        @include('admin.partials.bulk-toolbar', ['editUrl' => route('territories.edit-multiple'), 'deleteUrl' => route('territories.destroy-multiple')])
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table" data-bulk-table="true">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">
                            <input type="checkbox" class="bulk-select-all rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                        </th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.territory_name') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.country_label') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($territories as $t)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-center">
                            <input type="checkbox" class="bulk-row-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-400" value="{{ $t->id }}">
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $t->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $t->country?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="{{ $t->is_active ? 'badge-validated' : 'badge-need_revision' }}">{{ $t->is_active ? __('app.active') : __('app.inactive') }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('territories.edit', $t) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">{{ __('app.btn_edit') }}</a>
                                <form method="POST" action="{{ route('territories.destroy', $t) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="swalDelete(this.closest('form'), @json(__('admin.territory_delete_confirm')))" class="text-red-500 hover:text-red-700 text-xs font-medium">{{ __('app.btn_delete') }}</button>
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
