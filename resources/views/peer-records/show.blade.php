<x-app-layout :title="$peerRecord->full_name">
    <div class="max-w-3xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <h2 class="font-semibold text-gray-800">{{ $peerRecord->full_name }}</h2>
                    <span class="badge-{{ $peerRecord->status }}">{{ ucfirst(str_replace('_', ' ', $peerRecord->status)) }}</span>
                </div>
                <a href="{{ route('peer-records.index', $peerType) }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
            </div>
            <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">Fakultas:</span> <span class="font-medium">{{ $peerRecord->faculty?->name }}</span></div>
                <div><span class="text-gray-500">Tahun:</span> <span class="font-medium">{{ $peerRecord->year }}</span></div>
                <div><span class="text-gray-500">Jenis Peer:</span> <span class="font-medium">{{ ucfirst($peerRecord->peer_type) }}</span></div>
                <div><span class="text-gray-500">Title:</span> <span class="font-medium">{{ $peerRecord->title }}</span></div>
                <div><span class="text-gray-500">First Name:</span> <span class="font-medium">{{ $peerRecord->first_name }}</span></div>
                <div><span class="text-gray-500">Last Name:</span> <span class="font-medium">{{ $peerRecord->last_name }}</span></div>
                <div><span class="text-gray-500">Job Title:</span> <span class="font-medium">{{ $peerRecord->job_title }}</span></div>
                <div><span class="text-gray-500">Department:</span> <span class="font-medium">{{ $peerRecord->department }}</span></div>
                <div><span class="text-gray-500">Institution:</span> <span class="font-medium">{{ $peerRecord->institution }}</span></div>
                <div><span class="text-gray-500">Country:</span> <span class="font-medium">{{ $peerRecord->country }}</span></div>
                <div><span class="text-gray-500">Territory:</span> <span class="font-medium">{{ $peerRecord->territory }}</span></div>
                <div><span class="text-gray-500">Email:</span> <span class="font-medium">{{ $peerRecord->email }}</span></div>
                <div><span class="text-gray-500">Phone:</span> <span class="font-medium">{{ $peerRecord->phone }}</span></div>
                <div><span class="text-gray-500">Broad Subject:</span> <span class="font-medium">{{ $peerRecord->broadSubject?->name ?? ($peerRecord->broad_subject_other ? 'Other: '.$peerRecord->broad_subject_other : '–') }}</span></div>
                <div><span class="text-gray-500">Specific Subject:</span> <span class="font-medium">{{ $peerRecord->specificSubject?->name ?? ($peerRecord->specific_subject_other ? 'Other: '.$peerRecord->specific_subject_other : '–') }}</span></div>
                <div class="md:col-span-2"><span class="text-gray-500">Notes:</span> <p class="mt-1 text-gray-800">{{ $peerRecord->notes ?: '-' }}</p></div>
                @if($peerRecord->revision_note)
                <div class="md:col-span-2 p-3 bg-yellow-50 rounded-lg">
                    <span class="text-yellow-700 font-medium">Revision Note dari Admin:</span>
                    <p class="mt-1 text-yellow-800">{{ $peerRecord->revision_note }}</p>
                </div>
                @endif
                @if($peerRecord->submitter_name)
                <div class="md:col-span-2 p-3 bg-blue-50 rounded-lg border border-blue-200">
                    <span class="text-blue-700 font-medium text-xs uppercase tracking-wide">Dikirim via Form Publik (QS Academic Survey)</span>
                    <p class="mt-1 text-blue-800 text-sm">
                        <strong>Pengirim:</strong> {{ $peerRecord->submitter_name }}
                        @if($peerRecord->submitter_email)
                            &lt;{{ $peerRecord->submitter_email }}&gt;
                        @endif
                    </p>
                </div>
                @endif
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex gap-2">
                @if(!Auth::user()->isFaculty() || $peerRecord->isEditableByFaculty())
                <a href="{{ route('peer-records.edit', [$peerType, $peerRecord]) }}" class="btn-sipeer text-sm">Edit</a>
                @endif
                <a href="{{ route('peer-records.index', $peerType) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>
