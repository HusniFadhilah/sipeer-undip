<x-app-layout :title="$peerRecord->full_name">
    <style>
        .peer-show-header {
            align-items: start;
            display: grid;
            gap: 16px;
            grid-template-columns: minmax(0, 1fr) auto;
        }

        .peer-show-name {
            line-height: 1.4;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .peer-show-actions {
            align-items: flex-end;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .peer-show-back {
            align-items: center;
            display: inline-flex;
            line-height: 1.25;
            white-space: nowrap;
        }

        .peer-show-details>div {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        @media (max-width: 480px) {
            .peer-show-header,
            .peer-show-details,
            .peer-show-footer {
                padding-left: 16px;
                padding-right: 16px;
            }

            .peer-show-header {
                gap: 12px;
            }

            .peer-show-actions {
                min-width: max-content;
            }
        }
    </style>

    <div class="max-w-3xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="peer-show-header px-6 py-4 border-b border-gray-200">
                <h2 class="peer-show-name font-semibold text-gray-800">{{ $peerRecord->full_name }}</h2>
                <div class="peer-show-actions">
                    <span class="badge-{{ $peerRecord->status }}">{{ __('app.status_' . $peerRecord->status) }}</span>
                    <a href="{{ route('peer-records.index', $peerType) }}"
                        class="peer-show-back text-sm text-gray-500 hover:text-gray-700">{{ __('app.lbl_back') }}</a>
                </div>
            </div>
            <div class="peer-show-details px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">{{ __('peer.faculty') }}:</span> <span class="font-medium">{{ $peerRecord->faculty?->name }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.year') }}:</span> <span class="font-medium">{{ $peerRecord->year }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.peer_type') }}:</span> <span class="font-medium">{{ __('peer.' . $peerRecord->peer_type . '_peer') }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.title') }}:</span> <span class="font-medium">{{ $peerRecord->title }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.first_name') }}:</span> <span class="font-medium">{{ $peerRecord->first_name }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.last_name') }}:</span> <span class="font-medium">{{ $peerRecord->last_name }}</span></div>
                @if($peerRecord->peer_type === 'employer')
                <div><span class="text-gray-500">{{ __('peer.position') }}:</span> <span class="font-medium">{{ $peerRecord->position ?? $peerRecord->position_other }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.industry') }}:</span> <span class="font-medium">{{ $peerRecord->industry ?? $peerRecord->industry_other }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.company') }}:</span> <span class="font-medium">{{ $peerRecord->company }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.country') }}:</span> <span class="font-medium">{{ $peerRecord->country }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.email') }}:</span> <span class="font-medium">{{ $peerRecord->email }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.phone') }}:</span> <span class="font-medium">{{ $peerRecord->phone }}</span></div>
                @else
                <div><span class="text-gray-500">{{ __('peer.job_title') }}:</span> <span class="font-medium">{{ $peerRecord->job_title ?? $peerRecord->job_title_other }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.department') }}:</span> <span class="font-medium">{{ $peerRecord->department }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.institution') }}:</span> <span class="font-medium">{{ $peerRecord->institution }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.country') }}:</span> <span class="font-medium">{{ $peerRecord->country }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.email') }}:</span> <span class="font-medium">{{ $peerRecord->email }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.phone') }}:</span> <span class="font-medium">{{ $peerRecord->phone }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.broad_subject') }}:</span> <span class="font-medium">{{ $peerRecord->broadSubject?->name ?? ($peerRecord->broad_subject_other ? __('peer.other_prefix').' '.$peerRecord->broad_subject_other : '–') }}</span></div>
                <div><span class="text-gray-500">{{ __('peer.specific_subject') }}:</span> <span class="font-medium">{{ $peerRecord->specificSubject?->name ?? ($peerRecord->specific_subject_other ? __('peer.other_prefix').' '.$peerRecord->specific_subject_other : '–') }}</span></div>
                @endif
                <div class="md:col-span-2"><span class="text-gray-500">{{ __('peer.notes') }}:</span> <p class="mt-1 text-gray-800">{{ $peerRecord->notes ?: '-' }}</p></div>
                @if($peerRecord->faculty_contact_person)
                <div class="md:col-span-2"><span class="text-gray-500">{{ __('peer.faculty_contact_person') }}:</span> <span class="font-medium">{{ $peerRecord->faculty_contact_person }}</span></div>
                @endif
                @if($peerRecord->revision_note)
                <div class="md:col-span-2 p-3 bg-yellow-50 rounded-lg">
                    <span class="text-yellow-700 font-medium">{{ __('peer.revision_note_from_admin') }}</span>
                    <p class="mt-1 text-yellow-800">{{ $peerRecord->revision_note }}</p>
                </div>
                @endif
                @if($peerRecord->submitter_name)
                <div class="md:col-span-2 p-3 bg-blue-50 rounded-lg border border-blue-200">
                    <span class="text-blue-700 font-medium text-xs uppercase tracking-wide">{{ __('peer.submitted_via_public_form') }}</span>
                    <p class="mt-1 text-blue-800 text-sm">
                        <strong>{{ __('peer.submitter') }}</strong> {{ $peerRecord->submitter_name }}
                        @if($peerRecord->submitter_email)
                            &lt;{{ $peerRecord->submitter_email }}&gt;
                        @endif
                    </p>
                </div>
                @endif
            </div>
            <div class="peer-show-footer px-6 py-4 border-t border-gray-200 flex flex-wrap gap-2">
                @if(!Auth::user()->isFaculty() || $peerRecord->isEditableByFaculty())
                <a href="{{ route('peer-records.edit', [$peerType, $peerRecord]) }}" class="btn-sipeer text-sm">{{ __('app.btn_edit') }}</a>
                @endif
                <a href="{{ route('peer-records.index', $peerType) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_back') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>
