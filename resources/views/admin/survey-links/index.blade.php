<x-app-layout title="Survey Links">
<div class="max-w-3xl space-y-6">

    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 14px;border-radius:8px;font-size:.83rem;">
        {{ session('success') }}
    </div>
    @endif

    {{-- ── Academic Links ────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-gray-800">Link Survey Academic Peer</h2>
                <p class="text-xs text-gray-500 mt-0.5">Bagikan link ini kepada calon academic peer reviewer.</p>
            </div>
            <form method="POST" action="{{ route('survey-links.store') }}">
                @csrf
                <input type="hidden" name="peer_type" value="academic">
                <input type="text" name="label" placeholder="Label (opsional)" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm mr-2 w-44">
                <button type="submit" class="btn-sipeer text-sm">+ Generate Link</button>
            </form>
        </div>

        @php $academicLinks = $links->where('peer_type', 'academic'); @endphp
        @if($academicLinks->isEmpty())
        <div class="px-5 py-6 text-center text-sm text-gray-400">Belum ada link academic. Klik "Generate Link" untuk membuat.</div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($academicLinks as $link)
            <div class="px-5 py-3 flex items-center gap-3 {{ $link->is_active ? '' : 'opacity-50' }}">
                <div class="flex-1 min-w-0">
                    @if($link->label)
                    <div class="text-xs font-semibold text-gray-500 mb-0.5">{{ $link->label }}</div>
                    @endif
                    <div class="flex items-center gap-2">
                        <code class="text-xs text-blue-700 bg-blue-50 px-2 py-1 rounded break-all select-all" id="link-{{ $link->id }}">{{ url('/qs/' . $link->token) }}</code>
                        <button type="button" onclick="copyLink('{{ $link->id }}')"
                            class="flex-shrink-0 text-xs text-gray-500 hover:text-gray-800 border border-gray-300 rounded px-2 py-1">
                            Salin
                        </button>
                    </div>
                    <div class="text-xs text-gray-400 mt-1">
                        Dibuat: {{ $link->created_at->format('d M Y H:i') }}
                        @if(!$link->is_active)<span class="ml-2 text-red-500 font-semibold">NONAKTIF</span>@endif
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('survey-links.toggle', $link) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border {{ $link->is_active ? 'border-orange-300 text-orange-600 hover:bg-orange-50' : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                            {{ $link->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('survey-links.destroy', $link) }}"
                        onsubmit="return confirm('Hapus link ini? Link yang sudah dibagikan tidak akan bisa diakses.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- ── Employer Links ────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-gray-800">Link Survey Employer Peer</h2>
                <p class="text-xs text-gray-500 mt-0.5">Bagikan link ini kepada calon employer peer reviewer.</p>
            </div>
            <form method="POST" action="{{ route('survey-links.store') }}">
                @csrf
                <input type="hidden" name="peer_type" value="employer">
                <input type="text" name="label" placeholder="Label (opsional)" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm mr-2 w-44">
                <button type="submit" class="btn-sipeer text-sm">+ Generate Link</button>
            </form>
        </div>

        @php $employerLinks = $links->where('peer_type', 'employer'); @endphp
        @if($employerLinks->isEmpty())
        <div class="px-5 py-6 text-center text-sm text-gray-400">Belum ada link employer. Klik "Generate Link" untuk membuat.</div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($employerLinks as $link)
            <div class="px-5 py-3 flex items-center gap-3 {{ $link->is_active ? '' : 'opacity-50' }}">
                <div class="flex-1 min-w-0">
                    @if($link->label)
                    <div class="text-xs font-semibold text-gray-500 mb-0.5">{{ $link->label }}</div>
                    @endif
                    <div class="flex items-center gap-2">
                        <code class="text-xs text-orange-700 bg-orange-50 px-2 py-1 rounded break-all select-all" id="link-{{ $link->id }}">{{ url('/qs/' . $link->token) }}</code>
                        <button type="button" onclick="copyLink('{{ $link->id }}')"
                            class="flex-shrink-0 text-xs text-gray-500 hover:text-gray-800 border border-gray-300 rounded px-2 py-1">
                            Salin
                        </button>
                    </div>
                    <div class="text-xs text-gray-400 mt-1">
                        Dibuat: {{ $link->created_at->format('d M Y H:i') }}
                        @if(!$link->is_active)<span class="ml-2 text-red-500 font-semibold">NONAKTIF</span>@endif
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('survey-links.toggle', $link) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border {{ $link->is_active ? 'border-orange-300 text-orange-600 hover:bg-orange-50' : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                            {{ $link->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('survey-links.destroy', $link) }}"
                        onsubmit="return confirm('Hapus link ini? Link yang sudah dibagikan tidak akan bisa diakses.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <p class="text-xs text-gray-400 px-1">
        Link aktif dapat diakses siapa saja tanpa login. Link nonaktif akan menampilkan halaman 404 jika diakses.
    </p>
</div>

<script>
function copyLink(id) {
    const el = document.getElementById('link-' + id);
    if (!el) return;
    navigator.clipboard.writeText(el.textContent.trim()).then(() => {
        const orig = el.previousElementSibling?.nextElementSibling || el.nextElementSibling;
        // find the button sibling
        const btn = el.parentElement.querySelector('button');
        if (btn) { const t = btn.textContent; btn.textContent = '✓ Disalin'; setTimeout(() => btn.textContent = t, 1500); }
    });
}
</script>
</x-app-layout>
