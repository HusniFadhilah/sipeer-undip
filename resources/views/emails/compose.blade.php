<x-app-layout title="Newsletter Email">
    <div class="space-y-4">

        {{-- Header --}}
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-base font-bold text-gray-800">Kirim Newsletter Email</h2>
                <p class="text-sm text-gray-400">From: {{ config('mail.from.address') }}</p>
            </div>
            <a href="{{ route('emails.index') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Riwayat Pengiriman</a>
        </div>

        {{-- Result: sent --}}
        @if(session('email_sent') && count(session('email_sent')) > 0)
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm font-semibold text-green-700 mb-1">
                ✓ {{ count(session('email_sent')) }} email berhasil dikirim
            </p>
            <p class="text-xs text-green-600 leading-relaxed">{{ implode(', ', session('email_sent')) }}</p>
        </div>
        @endif

        {{-- Result: failed --}}
        @if(session('email_failed') && count(session('email_failed')) > 0)
        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
            <p class="text-sm font-semibold text-red-700 mb-2">
                ✗ {{ count(session('email_failed')) }} email gagal dikirim:
            </p>
            <div class="space-y-1.5">
                @foreach(session('email_failed') as $f)
                <div class="text-xs bg-red-100 rounded-lg px-3 py-2">
                    <span class="font-semibold text-red-800">{{ $f['email'] }}</span>
                    @if($f['name'])
                        <span class="text-red-400"> ({{ $f['name'] }})</span>
                    @endif
                    <br>
                    <span class="text-red-500 font-mono">{{ $f['error'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('emails.send') }}" id="email-form">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">

                {{-- Left: Form --}}
                <div class="lg:col-span-3 space-y-4">
                    <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">

                        {{-- Recipients --}}
                        <div>
                            <div class="flex items-center justify-between mb-1.5 flex-wrap gap-2">
                                <label class="text-sm font-semibold text-gray-700">Penerima Email</label>
                                <div class="flex gap-3 text-xs">
                                    <button type="button" id="btn-select-academic" class="text-blue-600 hover:text-blue-800 font-semibold">+ Semua Academic</button>
                                    <button type="button" id="btn-select-employer" class="text-orange-500 hover:text-orange-700 font-semibold">+ Semua Employer</button>
                                    <button type="button" id="btn-clear-all" class="text-gray-400 hover:text-gray-600">Clear</button>
                                </div>
                            </div>
                            <select name="recipient_ids[]" id="recipient-select" multiple
                                class="w-full border border-gray-300 rounded-lg text-sm"
                                data-placeholder="Pilih penerima email...">
                                <optgroup label="Academic Peer ({{ $academicEmails->count() }})">
                                    @foreach($academicEmails as $r)
                                    <option value="{{ $r->id }}"
                                        data-type="academic"
                                        {{ in_array($r->id, old('recipient_ids', $selectedIds ?? [])) ? 'selected' : '' }}>
                                        {{ $r->full_name ?: ($r->first_name . ' ' . $r->last_name) ?: $r->email }} — {{ $r->email }}{{ $r->institution ? ' (' . $r->institution . ')' : '' }}{{ $r->faculty ? ' [' . $r->faculty->code . ']' : '' }}
                                    </option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Employer Peer ({{ $employerEmails->count() }})">
                                    @foreach($employerEmails as $r)
                                    <option value="{{ $r->id }}"
                                        data-type="employer"
                                        {{ in_array($r->id, old('recipient_ids', $selectedIds ?? [])) ? 'selected' : '' }}>
                                        {{ $r->full_name ?: ($r->first_name . ' ' . $r->last_name) ?: $r->email }} — {{ $r->email }}{{ $r->company ? ' (' . $r->company . ')' : '' }}{{ $r->faculty ? ' [' . $r->faculty->code . ']' : '' }}
                                    </option>
                                    @endforeach
                                </optgroup>
                            </select>
                            @error('recipient_ids')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-400 mt-1" id="recipient-count">0 penerima dipilih</p>
                        </div>

                        {{-- Subject --}}
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-1.5">Subjek Email</label>
                            <input type="text" name="subject" id="email-subject"
                                value="{{ old('subject', $template?->subject) }}"
                                placeholder="Masukkan subjek email..."
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"
                                required>
                            @error('subject')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Body --}}
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-1.5">Isi Email</label>
                            <textarea name="body" id="email-body" rows="14"
                                placeholder="Tulis isi email di sini..."
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 resize-y font-mono"
                                required>{{ old('body', $template?->body) }}</textarea>
                            @error('body')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-3 pt-1">
                            <button type="submit" id="btn-send"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold text-white"
                                style="background-color:#F37021;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Kirim Email
                            </button>
                            <button type="button" id="btn-preview"
                                class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Preview Email
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Right: Preview Panel --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden sticky top-20">
                        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                            <span class="text-sm font-semibold text-gray-700">Preview Email</span>
                            <button type="button" id="btn-refresh-preview"
                                class="text-xs font-semibold px-2 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600">
                                ↻ Refresh
                            </button>
                        </div>
                        <div id="preview-placeholder" class="flex flex-col items-center justify-center gap-2 text-gray-400 text-sm" style="height:480px;">
                            <svg class="w-10 h-10 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <p class="text-center text-xs leading-relaxed">Klik "Preview Email"<br>atau "↻ Refresh"</p>
                        </div>
                        <iframe id="preview-frame" class="w-full border-0 hidden" style="height:480px;"></iframe>
                    </div>
                </div>

            </div>
        </form>
    </div>

    {{-- Preview Modal --}}
    <div id="preview-modal" class="fixed inset-0 z-50 hidden" style="background:rgba(0,0,0,0.55);">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl flex flex-col" style="max-height:90vh;">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 flex-shrink-0">
                    <div>
                        <span class="font-semibold text-gray-800">Preview Email</span>
                        <span class="ml-2 text-xs text-gray-400" id="modal-preview-subject"></span>
                    </div>
                    <button type="button" id="close-preview-modal" class="text-gray-400 hover:text-gray-600 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-hidden" style="min-height:500px;">
                    <iframe id="modal-preview-frame" class="w-full h-full border-0" style="min-height:500px;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
    (() => {
        const $ = window.jQuery;

        // Init select2
        if ($) {
            $('#recipient-select').select2({
                placeholder: 'Pilih penerima email...',
                allowClear: true,
                closeOnSelect: false,
                width: '100%',
            });

            $('#recipient-select').on('change', updateCount);
        }

        function updateCount() {
            const sel = document.getElementById('recipient-select');
            const count = Array.from(sel.selectedOptions).length;
            document.getElementById('recipient-count').textContent = count + ' penerima dipilih';
        }

        // Select all academic
        document.getElementById('btn-select-academic').addEventListener('click', () => {
            const sel = document.getElementById('recipient-select');
            const ids = Array.from(sel.options)
                .filter(o => o.dataset.type === 'academic')
                .map(o => o.value);
            if ($) {
                const cur = $('#recipient-select').val() || [];
                $('#recipient-select').val([...new Set([...cur, ...ids])]).trigger('change');
            }
        });

        // Select all employer
        document.getElementById('btn-select-employer').addEventListener('click', () => {
            const sel = document.getElementById('recipient-select');
            const ids = Array.from(sel.options)
                .filter(o => o.dataset.type === 'employer')
                .map(o => o.value);
            if ($) {
                const cur = $('#recipient-select').val() || [];
                $('#recipient-select').val([...new Set([...cur, ...ids])]).trigger('change');
            }
        });

        // Clear
        document.getElementById('btn-clear-all').addEventListener('click', () => {
            if ($) $('#recipient-select').val(null).trigger('change');
        });

        // Preview loader
        function loadPreview(frameId) {
            const subject = document.getElementById('email-subject').value || '(Tanpa Subjek)';
            const body = document.getElementById('email-body').value || '';
            const url = '{{ route('emails.preview') }}?' + new URLSearchParams({ subject, body });

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const frame = document.getElementById(frameId);
                    frame.srcdoc = html;
                    if (frameId === 'preview-frame') {
                        document.getElementById('preview-placeholder').style.display = 'none';
                        frame.classList.remove('hidden');
                    }
                })
                .catch(() => {});
        }

        // Preview button → modal
        document.getElementById('btn-preview').addEventListener('click', () => {
            const subject = document.getElementById('email-subject').value || '(Tanpa Subjek)';
            document.getElementById('modal-preview-subject').textContent = '— ' + subject;
            loadPreview('modal-preview-frame');
            document.getElementById('preview-modal').classList.remove('hidden');
        });

        // Refresh → side panel
        document.getElementById('btn-refresh-preview').addEventListener('click', () => {
            loadPreview('preview-frame');
        });

        // Close modal
        document.getElementById('close-preview-modal').addEventListener('click', () => {
            document.getElementById('preview-modal').classList.add('hidden');
        });
        document.getElementById('preview-modal').addEventListener('click', function(e) {
            if (e.target === this) this.classList.add('hidden');
        });

        // Confirm before send
        document.getElementById('email-form').addEventListener('submit', function(e) {
            const sel = document.getElementById('recipient-select');
            const count = Array.from(sel.selectedOptions).length;
            if (count === 0) { e.preventDefault(); return; }

            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Konfirmasi Kirim Email',
                text: `Kirim email ke ${count} penerima?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#F37021',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Kirim',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(r => { if (r.isConfirmed) form.submit(); });
        });

        // Initial count
        updateCount();
    })();
    </script>
</x-app-layout>
