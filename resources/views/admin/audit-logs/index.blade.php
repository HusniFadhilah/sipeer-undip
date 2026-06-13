<x-app-layout :title="__('admin.audit_log')">
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-200">
                <h3 class="font-semibold text-gray-800">{{ __('admin.audit_log') }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm js-data-table" data-dt-page-length="25">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Waktu</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">User</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('app.actions') }}</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Entity</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-xs text-gray-500">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="px-4 py-2">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-2 font-mono text-xs text-sipeer">{{ $log->action }}</td>
                            <td class="px-4 py-2 text-xs text-gray-500">{{ $log->entity_type }}#{{ $log->entity_id }}</td>
                            <td class="px-4 py-2 text-xs font-mono text-gray-400">{{ $log->ip_address }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
