<x-app-layout title="Broad Subject">
    <div class="space-y-4">
        <div class="flex justify-end">
            <a href="{{ route('broad-subjects.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_broad_subject') }}</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table"
                   data-dt-server-side="true"
                   data-dt-ajax="{{ route('broad-subjects.datatable') }}">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.sort_order') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.name') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Specific Subjects</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
</x-app-layout>
