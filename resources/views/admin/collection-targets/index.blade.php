<x-app-layout :title="__('admin.collection_target_settings')">
    <div class="max-w-3xl space-y-6">

        <div class="flex gap-2">
            <a href="{{ route('collection-targets.index', ['type' => 'academic']) }}"
                class="px-4 py-2 rounded-lg text-sm font-semibold {{ $peerType === 'academic' ? 'text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}"
                style="{{ $peerType === 'academic' ? 'background-color: #F37021;' : '' }}">{{ __('peer.academic_peer') }}</a>
            <a href="{{ route('collection-targets.index', ['type' => 'employer']) }}"
                class="px-4 py-2 rounded-lg text-sm font-semibold {{ $peerType === 'employer' ? 'text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}"
                style="{{ $peerType === 'employer' ? 'background-color: #F37021;' : '' }}">{{ __('peer.employer_peer') }}</a>
        </div>

        @if (session('success'))
            <div
                style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 14px;border-radius:8px;font-size:.83rem;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:10px 14px;border-radius:8px;font-size:.83rem;">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form tambah / edit --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">
                    {{ $editTarget ? __('admin.edit_collection_target') : __('admin.add_collection_target') }}
                </h2>
                @if ($editTarget)
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ __('admin.target_year') }}: <strong>{{ $editTarget->year }}</strong>
                    </p>
                @endif
            </div>
            <div class="px-5 py-4">
                @if ($editTarget)
                    <form method="POST" action="{{ route('collection-targets.update', $editTarget) }}"
                        class="flex flex-wrap items-end gap-3">
                        @csrf @method('PUT')
                    @else
                        <form method="POST" action="{{ route('collection-targets.store') }}"
                            class="flex flex-wrap items-end gap-3">
                            @csrf
                            <input type="hidden" name="peer_type" value="{{ $peerType }}">
                @endif
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">{{ __('admin.target_year') }}</label>
                    <input type="number" name="year" min="2000" max="2100"
                        value="{{ old('year', $editTarget?->year ?? $facultyYear) }}"
                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-28"
                        {{ $editTarget ? 'readonly' : '' }}>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">{{ __('admin.target_total') }}</label>
                    <input type="number" name="target_total" min="1"
                        value="{{ old('target_total', $editTarget?->target_total) }}" placeholder="e.g. 100"
                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-36">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">Status</label>
                    <label class="flex items-center gap-2 text-sm h-[34px]">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $editTarget?->is_active ?? false) ? 'checked' : '' }} class="rounded">
                        <span>{{ __('admin.target_active') }}</span>
                    </label>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn-sipeer text-sm">
                        {{ $editTarget ? __('app.btn_save') : '+ ' . __('admin.add_collection_target') }}
                    </button>
                    @if ($editTarget)
                        <a href="{{ route('collection-targets.index', ['type' => $peerType, 'faculty_year' => $facultyYear]) }}"
                            class="text-sm px-3 py-1.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                            {{ __('app.btn_cancel') }}
                        </a>
                    @endif
                </div>
                </form>
            </div>
        </div>

        {{-- Unified: global target + per-faculty override, both for the same selected year --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-4 border-b border-gray-200 flex items-center justify-between flex-wrap gap-3">
                <h2 class="font-semibold text-gray-800">{{ __('admin.collection_targets') }} — {{ $facultyYear }}
                </h2>
                <form method="GET" action="{{ route('collection-targets.index') }}" class="flex items-center gap-2">
                    <input type="hidden" name="type" value="{{ $peerType }}">
                    <label
                        class="text-xs text-gray-500 font-medium">{{ __('admin.target_faculty_select_year') }}</label>
                    <input type="number" name="faculty_year" min="2000" max="2100" value="{{ $facultyYear }}"
                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-24">
                    <button type="submit"
                        class="text-xs px-3 py-1.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                        {{ __('app.btn_view') }}
                    </button>
                </form>
            </div>

            <div class="px-5 py-4">
                @if ($targets->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-1.5 mb-4 text-xs">
                        <span class="text-gray-400">{{ __('admin.target_other_years') }}:</span>
                        @foreach ($targets as $t)
                            <a href="{{ route('collection-targets.index', ['type' => $peerType, 'faculty_year' => $t->year]) }}"
                                class="px-2 py-0.5 rounded-full border {{ (int) $t->year === (int) $facultyYear ? 'border-orange-300 bg-orange-50 text-orange-700 font-semibold' : 'border-gray-200 text-gray-500 hover:bg-gray-50' }}">
                                {{ $t->year }}
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Global target for the selected year --}}
                @if ($globalTargetForYear)
                    <div
                        class="flex items-center justify-between gap-3 mb-4 px-4 py-3 rounded-lg {{ $globalTargetForYear->is_active ? 'bg-green-50 border border-green-200' : 'bg-gray-50 border border-gray-200' }}">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="text-sm font-semibold text-gray-800">{{ __('admin.target_total') }}:
                                    {{ number_format($globalTargetForYear->target_total) }}</span>
                                @if ($globalTargetForYear->is_active)
                                    <span class="badge badge-validated text-xs">{{ __('admin.target_active') }}</span>
                                @else
                                    <span
                                        class="badge badge-need_revision text-xs">{{ __('admin.target_inactive') }}</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ __('app.updated_at') }}:
                                {{ $globalTargetForYear->updated_at->format('d M Y H:i') }}
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a href="{{ route('collection-targets.index', ['type' => $peerType, 'edit_id' => $globalTargetForYear->id, 'faculty_year' => $facultyYear]) }}"
                                class="text-xs px-3 py-1.5 rounded-lg border border-blue-200 text-blue-600 hover:bg-blue-50">
                                {{ __('app.btn_edit') }}
                            </a>
                            <form method="POST"
                                action="{{ route('collection-targets.toggle', $globalTargetForYear) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="text-xs px-3 py-1.5 rounded-lg border {{ $globalTargetForYear->is_active ? 'border-orange-300 text-orange-600 hover:bg-orange-50' : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                                    {{ $globalTargetForYear->is_active ? __('app.btn_deactivate') : __('app.btn_activate') }}
                                </button>
                            </form>
                            <form method="POST"
                                action="{{ route('collection-targets.destroy', $globalTargetForYear) }}"
                                onsubmit='return confirm(@json(__('admin.target_delete_confirm')))'>
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                                    {{ __('app.btn_delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div
                        style="background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:8px 14px;border-radius:8px;font-size:.8rem;margin-bottom:12px;">
                        {{ __('admin.target_faculty_no_global') }}
                    </div>
                @endif

                <p class="text-xs text-gray-500 mb-3">{{ __('admin.target_per_faculty_note') }}</p>

                <form method="POST" action="{{ route('collection-targets.faculty.store') }}">
                    @csrf
                    <input type="hidden" name="year" value="{{ $facultyYear }}">
                    <input type="hidden" name="peer_type" value="{{ $peerType }}">
                    <div class="overflow-x-auto border border-gray-100 rounded-lg">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100">
                                    <th class="text-left font-medium text-gray-500 text-xs px-4 py-2">#</th>
                                    <th class="text-left font-medium text-gray-500 text-xs px-4 py-2">
                                        {{ __('admin.faculty_name') }}</th>
                                    <th class="text-right font-medium text-gray-500 text-xs px-4 py-2">
                                        {{ __('admin.target_col_global') }}</th>
                                    <th class="text-left font-medium text-gray-500 text-xs px-4 py-2">
                                        {{ __('admin.target_col_specific') }}</th>
                                    <th class="text-right font-medium text-gray-500 text-xs px-4 py-2">
                                        {{ __('admin.target_col_effective') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($faculties as $i => $faculty)
                                    @php
                                        $facTarget = $facultyTargetMap->get($faculty->id);
                                        $effective = $facTarget?->target_total ?? $globalTargetForYear?->target_total;
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-2.5 text-xs text-gray-400">{{ $i + 1 }}</td>
                                        <td class="px-4 py-2.5">
                                            <span
                                                class="text-sm font-medium text-gray-700">{{ $faculty->name }}</span>
                                            <span class="text-xs text-gray-400 ml-1">{{ $faculty->code }}</span>
                                        </td>
                                        <td class="px-4 py-2.5 text-right text-sm text-gray-500">
                                            {{ $globalTargetForYear ? number_format($globalTargetForYear->target_total) : '—' }}
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <input type="number" name="targets[{{ $faculty->id }}]" min="1"
                                                value="{{ old('targets.' . $faculty->id, $facTarget?->target_total) }}"
                                                placeholder="{{ __('admin.target_faculty_placeholder') }}"
                                                class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-44">
                                        </td>
                                        <td class="px-4 py-2.5 text-right">
                                            <span
                                                class="text-sm font-semibold text-gray-800">{{ $effective ? number_format($effective) : '—' }}</span>
                                            @if ($facTarget)
                                                <span
                                                    class="badge badge-validated text-xs ml-1">{{ __('admin.target_faculty_specific_badge') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <button type="submit"
                            class="btn-sipeer text-sm">{{ __('admin.target_faculty_save_all') }}</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('collection-targets.faculty.reset') }}" class="mt-3"
                    onsubmit='return confirm(@json(__('admin.target_faculty_reset_confirm')))'>
                    @csrf
                    <input type="hidden" name="year" value="{{ $facultyYear }}">
                    <input type="hidden" name="peer_type" value="{{ $peerType }}">
                    <button type="submit"
                        class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                        {{ __('admin.target_faculty_reset_all') }}
                    </button>
                </form>
            </div>
        </div>

        <p class="text-xs text-gray-400 px-1">{{ __('admin.target_note') }}</p>
    </div>
</x-app-layout>
