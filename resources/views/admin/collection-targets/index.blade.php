<x-app-layout :title="__('admin.collection_target_settings')">
<div class="max-w-3xl space-y-6">

    <div class="flex gap-2">
        <a href="{{ route('collection-targets.index', ['type' => 'academic']) }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ $peerType === 'academic' ? 'text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}" style="{{ $peerType === 'academic' ? 'background-color: #F37021;' : '' }}">{{ __('peer.academic_peer') }}</a>
        <a href="{{ route('collection-targets.index', ['type' => 'employer']) }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ $peerType === 'employer' ? 'text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}" style="{{ $peerType === 'employer' ? 'background-color: #F37021;' : '' }}">{{ __('peer.employer_peer') }}</a>
    </div>

    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 14px;border-radius:8px;font-size:.83rem;">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:10px 14px;border-radius:8px;font-size:.83rem;">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Form tambah / edit --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">
                {{ $editTarget ? __('admin.edit_collection_target') : __('admin.add_collection_target') }}
            </h2>
            @if($editTarget)
            <p class="text-xs text-gray-500 mt-0.5">
                {{ __('admin.target_year') }}: <strong>{{ $editTarget->year }}</strong>
            </p>
            @endif
        </div>
        <div class="px-5 py-4">
            @if($editTarget)
            <form method="POST" action="{{ route('collection-targets.update', $editTarget) }}" class="flex flex-wrap items-end gap-3">
                @csrf @method('PUT')
            @else
            <form method="POST" action="{{ route('collection-targets.store') }}" class="flex flex-wrap items-end gap-3">
                @csrf
                <input type="hidden" name="peer_type" value="{{ $peerType }}">
            @endif
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">{{ __('admin.target_year') }}</label>
                    <input type="number" name="year" min="2000" max="2100"
                        value="{{ old('year', $editTarget?->year ?? now()->year) }}"
                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-28"
                        {{ $editTarget ? 'readonly' : '' }}>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">{{ __('admin.target_total') }}</label>
                    <input type="number" name="target_total" min="1"
                        value="{{ old('target_total', $editTarget?->target_total) }}"
                        placeholder="e.g. 100"
                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-36">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">Status</label>
                    <label class="flex items-center gap-2 text-sm h-[34px]">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $editTarget?->is_active ?? false) ? 'checked' : '' }}
                            class="rounded">
                        <span>{{ __('admin.target_active') }}</span>
                    </label>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn-sipeer text-sm">
                        {{ $editTarget ? __('app.btn_save') : '+ '.__('admin.add_collection_target') }}
                    </button>
                    @if($editTarget)
                    <a href="{{ route('collection-targets.index', ['type' => $peerType]) }}" class="text-sm px-3 py-1.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                        {{ __('app.btn_cancel') }}
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar target --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">{{ __('admin.collection_targets') }}</h2>
        </div>

        @if($targets->isEmpty())
        <div class="px-5 py-6 text-center text-sm text-gray-400">{{ __('admin.no_collection_targets') }}</div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($targets as $target)
            <div class="px-5 py-3 flex items-center gap-3 {{ $target->is_active ? '' : 'opacity-60' }}">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-sm font-semibold text-gray-800">{{ $target->year }}</span>
                        @if($target->is_active)
                        <span class="badge badge-validated text-xs">{{ __('admin.target_active') }}</span>
                        @else
                        <span class="badge badge-need_revision text-xs">{{ __('admin.target_inactive') }}</span>
                        @endif
                    </div>
                    <div class="text-xs text-gray-500">
                        {{ __('admin.target_total') }}: <strong>{{ number_format($target->target_total) }}</strong>
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5">
                        {{ __('app.updated_at') }}: {{ $target->updated_at->format('d M Y H:i') }}
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <a href="{{ route('collection-targets.index', ['type' => $peerType, 'edit_id' => $target->id]) }}"
                        class="text-xs px-3 py-1.5 rounded-lg border border-blue-200 text-blue-600 hover:bg-blue-50">
                        {{ __('app.btn_edit') }}
                    </a>
                    <form method="POST" action="{{ route('collection-targets.toggle', $target) }}">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="text-xs px-3 py-1.5 rounded-lg border {{ $target->is_active ? 'border-orange-300 text-orange-600 hover:bg-orange-50' : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                            {{ $target->is_active ? __('app.btn_deactivate') : __('app.btn_activate') }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('collection-targets.destroy', $target) }}"
                        onsubmit='return confirm(@json(__("admin.target_delete_confirm")))'>
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                            {{ __('app.btn_delete') }}
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <p class="text-xs text-gray-400 px-1">{{ __('admin.target_note') }}</p>

    {{-- Target per fakultas --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between flex-wrap gap-3">
            <h2 class="font-semibold text-gray-800">{{ __('admin.target_per_faculty_title') }}</h2>
            <form method="GET" action="{{ route('collection-targets.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="type" value="{{ $peerType }}">
                <label class="text-xs text-gray-500 font-medium">{{ __('admin.target_faculty_select_year') }}</label>
                <input type="number" name="faculty_year" min="2000" max="2100" value="{{ $facultyYear }}"
                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-24">
                <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                    {{ __('app.btn_view') }}
                </button>
            </form>
        </div>

        <div class="px-5 py-4">
            <p class="text-xs text-gray-500 mb-3">{{ __('admin.target_per_faculty_note') }}</p>

            @unless($globalTargetForYear)
            <div style="background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:8px 14px;border-radius:8px;font-size:.8rem;margin-bottom:12px;">
                {{ __('admin.target_faculty_no_global') }}
            </div>
            @else
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:8px 14px;border-radius:8px;font-size:.8rem;margin-bottom:12px;">
                {{ __('admin.target_active') }} {{ $facultyYear }}: <strong>{{ number_format($globalTargetForYear->target_total) }}</strong>
            </div>
            @endunless

            <form method="POST" action="{{ route('collection-targets.faculty.store') }}">
                @csrf
                <input type="hidden" name="year" value="{{ $facultyYear }}">
                <input type="hidden" name="peer_type" value="{{ $peerType }}">
                <div class="divide-y divide-gray-100 border border-gray-100 rounded-lg">
                    @foreach($faculties as $faculty)
                    @php $facTarget = $facultyTargetMap->get($faculty->id); @endphp
                    <div class="px-4 py-2.5 flex items-center gap-3">
                        <div class="flex-1 min-w-0 flex items-center gap-2">
                            <span class="text-sm font-medium text-gray-700">{{ $faculty->name }}</span>
                            <span class="text-xs text-gray-400">{{ $faculty->code }}</span>
                            @if($facTarget)
                            <span class="badge badge-validated text-xs">{{ __('admin.target_faculty_specific_badge') }}</span>
                            @endif
                        </div>
                        <input type="number" name="targets[{{ $faculty->id }}]" min="1"
                            value="{{ old('targets.'.$faculty->id, $facTarget?->target_total) }}"
                            placeholder="{{ __('admin.target_faculty_placeholder') }}"
                            class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-44">
                    </div>
                    @endforeach
                </div>
                <div class="flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn-sipeer text-sm">{{ __('admin.target_faculty_save_all') }}</button>
                </div>
            </form>

            <form method="POST" action="{{ route('collection-targets.faculty.reset') }}" class="mt-3"
                onsubmit='return confirm(@json(__("admin.target_faculty_reset_confirm")))'>
                @csrf
                <input type="hidden" name="year" value="{{ $facultyYear }}">
                <input type="hidden" name="peer_type" value="{{ $peerType }}">
                <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                    {{ __('admin.target_faculty_reset_all') }}
                </button>
            </form>
        </div>
    </div>
</div>
</x-app-layout>
