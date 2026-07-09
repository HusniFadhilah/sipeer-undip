<x-app-layout title="Master Fakultas">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div></div>
            <div class="flex items-center gap-2">
                <a href="{{ route('faculties.create-multiple') }}" class="inline-flex items-center px-3 py-2 rounded-md bg-gray-800 text-white text-sm font-semibold hover:bg-gray-900">+ Tambah Banyak</a>
                <a href="{{ route('faculties.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_faculty') }}</a>
            </div>
        </div>
        @include('admin.partials.bulk-toolbar', ['editUrl' => route('faculties.edit-multiple'), 'deleteUrl' => route('faculties.destroy-multiple')])
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table"
                   data-bulk-table="true"
                   data-dt-server-side="true"
                   data-dt-ajax="{{ route('faculties.datatable') }}">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">
                            <input type="checkbox" class="bulk-select-all rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                        </th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.faculty_code') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.faculty_name') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.faculty_pic_name') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.faculty_pic_email') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
</x-app-layout>
