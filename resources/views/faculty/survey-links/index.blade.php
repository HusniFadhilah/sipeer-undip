<x-app-layout :title="__('survey.faculty_links_page_title')">
<div class="max-w-4xl space-y-5">
    <div class="bg-white rounded-xl border border-gray-200 px-5 py-4">
        <h1 class="text-lg font-semibold text-gray-800">{{ __('survey.faculty_links_page_title') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('survey.faculty_links_desc') }}</p>
    </div>

    @if($links->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 px-5 py-8 text-center text-sm text-gray-400">
        {{ __('app.no_data') }}
    </div>
    @else
    @foreach(['academic' => __('survey.links_academic_title'), 'employer' => __('survey.links_employer_title')] as $peerType => $title)
        @php $peerLinks = $links->where('peer_type', $peerType); @endphp
        @if($peerLinks->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">{{ $title }}</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($peerLinks as $link)
                <div class="px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="text-sm font-semibold text-gray-800">{{ $link->survey_title ?: ($link->label ?: ucfirst($link->peer_type) . ' Survey') }}</span>
                        <span class="text-xs px-1.5 py-0.5 rounded font-semibold {{ $link->form_type === 'self' ? 'bg-purple-100 text-purple-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $link->form_type === 'self' ? __('survey.links_form_type_self') : __('survey.links_form_type_nominate') }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <code class="text-xs text-blue-700 bg-blue-50 px-2 py-1 rounded break-all select-all" id="faculty-link-{{ $link->id }}">{{ url('/qs/' . $link->token) }}</code>
                        <button type="button" onclick="copyFacultySurveyLink('{{ $link->id }}')" class="flex-shrink-0 text-xs text-gray-500 hover:text-gray-800 border border-gray-300 rounded px-2 py-1">
                            {{ __('survey.links_copy') }}
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @endforeach
    @endif
</div>

<script>
function copyFacultySurveyLink(id) {
    const el = document.getElementById('faculty-link-' + id);
    if (!el) return;
    navigator.clipboard.writeText(el.textContent.trim()).then(() => {
        const btn = el.parentElement.querySelector('button');
        if (btn) {
            const text = btn.textContent;
            btn.textContent = @json(__('survey.links_copied'));
            setTimeout(() => btn.textContent = text, 1500);
        }
    });
}
</script>
</x-app-layout>
