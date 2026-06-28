<x-app-layout title="User Management">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div></div>
            <a href="{{ route('users.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_user') }}</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table"
                   data-dt-server-side="true"
                   data-dt-ajax="{{ route('users.datatable') }}">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_name') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_username') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_email') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_role') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_faculty') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Login Terakhir</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
</x-app-layout>
