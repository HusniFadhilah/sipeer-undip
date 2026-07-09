<x-app-layout title="Specific Subject">
    @php $type = request('type', 'academic'); @endphp
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex gap-2">
                <a href="{{ route('specific-subjects.index', ['type' => 'academic']) }}"
                   class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $type === 'academic' ? 'bg-orange-100 text-orange-700' : 'text-gray-500 hover:bg-gray-100' }}">{{ __('peer.academic_peer') }}</a>
                <a href="{{ route('specific-subjects.index', ['type' => 'employer']) }}"
                   class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $type === 'employer' ? 'bg-orange-100 text-orange-700' : 'text-gray-500 hover:bg-gray-100' }}">{{ __('peer.employer_peer') }}</a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('specific-subjects.create-multiple', ['type' => $type]) }}" class="inline-flex items-center px-3 py-2 rounded-md bg-gray-800 text-white text-sm font-semibold hover:bg-gray-900">+ Tambah Banyak</a>
                <a href="{{ route('specific-subjects.create', ['type' => $type]) }}" class="btn-sipeer text-sm">+ {{ __('admin.add_specific_subject') }}</a>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('specific-subjects.index') }}">
                <input type="hidden" name="type" value="{{ $type }}">
                <select name="broad_subject_id" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    <option value="">{{ __('admin.all_broad_subjects') }}</option>
                    @foreach($broadSubjects as $bs)
                        <option value="{{ $bs->id }}" {{ request('broad_subject_id') == $bs->id ? 'selected' : '' }}>{{ $bs->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        @include('admin.partials.bulk-toolbar', ['editUrl' => route('specific-subjects.edit-multiple'), 'deleteUrl' => route('specific-subjects.destroy-multiple')])
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table"
                   data-bulk-table="true"
                   data-dt-server-side="true"
                   data-dt-ajax="{{ route('specific-subjects.datatable', array_filter(['broad_subject_id' => request('broad_subject_id'), 'type' => $type])) }}">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">
                            <input type="checkbox" class="bulk-select-all rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                        </th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Broad Subject</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Specific Subject</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('admin.sort_order') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
</x-app-layout>
