<x-app-layout :title="'Tambah Data ' . ucfirst($peerType) . ' Peer'">
<style>
/* Ensure Select2 dropdowns have a minimum width */
.select2-dropdown { min-width: 220px !important; }
.select2-container--default .select2-selection--single {
    height: 38px !important;
    border-color: #d1d5db !important;
    border-radius: 0.5rem !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px !important;
    padding-left: 12px !important;
    font-size: 0.875rem !important;
    color: #374151 !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
}
.select2-container--default .select2-selection--single .select2-selection__clear {
    margin-right: 20px;
    font-size: 1rem;
    color: #9ca3af;
}
.select2-container--focus .select2-selection--single,
.select2-container--open .select2-selection--single {
    border-color: #fb923c !important;
    outline: none !important;
    box-shadow: none !important;
}
</style>

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">Tambah Data {{ ucfirst($peerType) }} Peer</h2>
            <a href="{{ route('peer-records.index', $peerType) }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
        </div>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3">
            <p class="text-sm font-medium text-red-700 mb-1">Terdapat kesalahan:</p>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('peer-records.store-multiple', $peerType) }}" id="multi-form">
            @csrf
            <input type="hidden" name="peer_type" value="{{ $peerType }}">

            <!-- Row count control -->
            <div class="bg-white rounded-xl border border-gray-200 px-5 py-3 mb-4 flex items-center justify-between flex-wrap gap-3">
                <span class="text-sm font-semibold text-gray-700">Data Peer
                    <span class="text-xs font-normal text-gray-400 ml-2">Klik <strong>salin↓</strong> di samping label untuk menyalin nilai ke semua baris</span>
                </span>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600 whitespace-nowrap">Jumlah baris:</label>
                    <button type="button" id="btn-dec"
                            class="w-7 h-7 flex items-center justify-center rounded border border-gray-300 text-gray-600 hover:bg-gray-100">−</button>
                    <input type="number" id="row-count" value="1" min="1" max="50"
                           class="w-14 text-center border border-gray-300 rounded px-1 py-1 text-sm focus:outline-none focus:border-orange-400">
                    <button type="button" id="btn-inc"
                            class="w-7 h-7 flex items-center justify-center rounded border border-gray-300 text-gray-600 hover:bg-gray-100">+</button>
                    <span class="text-xs text-gray-400">Maks. 50</span>
                </div>
            </div>

            <!-- Row cards container -->
            <div id="rows-container" class="space-y-3 mb-4"></div>

            <div class="flex gap-3">
                <button type="submit" class="btn-sipeer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Data
                </button>
                <a href="{{ route('peer-records.index', $peerType) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>

    <script>
    (() => {
        const broadSubjects   = @json($broadSubjects->map(fn($b) => ['id' => $b->id, 'name' => $b->name]));
        const specificSubjects = @json($specificSubjects->map(fn($s) => ['id' => $s->id, 'broad_subject_id' => $s->broad_subject_id, 'name' => $s->name])->values());
        const faculties       = @json($faculties->map(fn($f) => ['id' => $f->id, 'name' => $f->name]));
        const isAdmin         = @json($user->isAdmin());
        const facultyName     = @json($user->faculty?->name ?? '');
        const defaultYear     = {{ date('Y') }};

        let rowIndex = 0;
        const container  = document.getElementById('rows-container');
        const countInput = document.getElementById('row-count');

        const ic  = 'w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400'; // input class
        const lc  = 'block text-xs font-medium text-gray-600 mb-1';  // label class

        /* ── Select2 helpers ────────────────────────── */
        function s2Opts(placeholder) {
            return { allowClear: true, placeholder, width: '100%', dropdownAutoWidth: false };
        }

        function s2AjaxOpts(url, placeholder, extraData) {
            return {
                allowClear: true, tags: true, placeholder,
                width: '100%', dropdownAutoWidth: false,
                ajax: {
                    url, delay: 200,
                    data: (params) => ({ q: params.term || '', ...extraData() }),
                    processResults: (data) => ({ results: data.map((r) => ({ id: r.name, text: r.name })) }),
                    cache: true,
                },
                minimumInputLength: 0,
            };
        }

        function initRowSelect2(el) {
            $(el).find('select:not([data-ajax-type])').each(function () {
                const $s = $(this);
                if ($s.hasClass('select2-hidden-accessible')) return;
                const ph = $s.find('option[value=""]').first().text() || 'Pilih';
                $s.select2(s2Opts(ph));
            });
        }

        function initCountryTerritorySelects(idx) {
            const $country   = $(`[name="rows[${idx}][country]"]`);
            const $territory = $(`[name="rows[${idx}][territory]"]`);
            if (!$country.length) return;
            $country.select2(s2AjaxOpts('/api/countries', 'Ketik atau pilih negara', () => ({})));
            $territory.select2(s2AjaxOpts('/api/territories', 'Ketik atau pilih territory',
                () => ({ country: $country.val() || '' })));
            $country.on('change', () => { $territory.val(null).trigger('change.select2'); });
        }

        function reinitSelect2($el, placeholder) {
            if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
            $el.select2(s2Opts(placeholder));
        }

        /* ── Option builders ────────────────────────── */
        function opts(items, empty) {
            return `<option value="">${empty}</option>` +
                items.map(i => `<option value="${i.id}">${i.name}</option>`).join('');
        }

        /* ── Copy-to-all button ─────────────────────── */
        function copyBtn(idx, field, label) {
            return `<button type="button" data-copy-from="${idx}" data-copy-field="${field}"
                            class="copy-btn ml-1 text-xs text-gray-400 hover:text-orange-500 font-normal"
                            title="Salin ke semua baris">salin↓</button>`;
        }

        /* ── Add row ────────────────────────────────── */
        window.addRow = function () {
            const idx = rowIndex++;
            const div = document.createElement('div');
            div.id = `row-${idx}`;
            div.className = 'bg-white rounded-xl border border-gray-200 overflow-hidden';

            const facultyField = isAdmin
                ? `<div>
                       <label class="${lc}">Fakultas <span class="text-red-500">*</span> ${copyBtn(idx,'faculty_id','Fakultas')}</label>
                       <select name="rows[${idx}][faculty_id]" data-copy-field="faculty_id" required class="${ic}">
                           ${opts(faculties, 'Pilih Fakultas')}
                       </select>
                   </div>`
                : `<div>
                       <label class="${lc}">Fakultas</label>
                       <input type="text" value="${facultyName}" disabled
                              class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500">
                   </div>`;

            div.innerHTML = `
                <div class="flex items-center justify-between px-4 py-2 bg-gray-50 border-b border-gray-100">
                    <span class="text-sm font-semibold text-gray-500">Baris <span class="row-num"></span></span>
                    <button type="button" onclick="removeRow(${idx})"
                            class="text-xs text-red-400 hover:text-red-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus
                    </button>
                </div>
                <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div>
                        <label class="${lc}">Tahun <span class="text-red-500">*</span> ${copyBtn(idx,'year','Tahun')}</label>
                        <input type="number" name="rows[${idx}][year]" data-copy-field="year"
                               value="${defaultYear}" required min="2000" max="2099" class="${ic}">
                    </div>
                    ${facultyField}
                    <div>
                        <label class="${lc}">Source / Asal Data <span class="text-red-500">*</span> ${copyBtn(idx,'source_faculty_id','Source')}</label>
                        <select name="rows[${idx}][source_faculty_id]" data-copy-field="source_faculty_id" required class="${ic}">
                            ${opts(faculties, 'Pilih Asal Data')}
                        </select>
                    </div>
                    <div>
                        <label class="${lc}">Title</label>
                        <input type="text" name="rows[${idx}][title]" placeholder="Prof., Dr., Mr." class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">First Name <span class="text-red-500">*</span></label>
                        <input type="text" name="rows[${idx}][first_name]" required class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">Last Name</label>
                        <input type="text" name="rows[${idx}][last_name]" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">Job Title <span class="text-red-500">*</span></label>
                        <input type="text" name="rows[${idx}][job_title]" required class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">Department</label>
                        <input type="text" name="rows[${idx}][department]" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">Institution <span class="text-red-500">*</span></label>
                        <input type="text" name="rows[${idx}][institution]" required class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">Country</label>
                        <select name="rows[${idx}][country]" data-ajax-type="country" class="${ic}"></select>
                    </div>
                    <div>
                        <label class="${lc}">Territory</label>
                        <select name="rows[${idx}][territory]" data-ajax-type="territory" class="${ic}"></select>
                    </div>
                    <div>
                        <label class="${lc}">Email</label>
                        <input type="email" name="rows[${idx}][email]" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">Phone</label>
                        <input type="text" name="rows[${idx}][phone]" class="${ic}">
                    </div>
                    <div>
                        <label class="${lc}">Broad Subject <span class="text-red-500">*</span></label>
                        <select name="rows[${idx}][broad_subject_id]" id="broad-${idx}" required class="${ic}">
                            ${opts(broadSubjects, 'Pilih Broad Subject')}
                        </select>
                    </div>
                    <div>
                        <label class="${lc}">Specific Subject <span class="text-red-500">*</span></label>
                        <select name="rows[${idx}][specific_subject_id]" id="specific-${idx}" required class="${ic}">
                            <option value="">Pilih broad dulu</option>
                        </select>
                    </div>
                </div>`;

            container.appendChild(div);

            // Initialize Select2 on all selects in this new row
            initRowSelect2(div);
            initCountryTerritorySelects(idx);

            // Broad → Specific chain via jQuery (Select2 fires change through jQuery)
            $(`#broad-${idx}`).on('change', function () { loadSpecific(idx); });

            renumberRows();
            syncCount();
        };

        /* ── Remove row ─────────────────────────────── */
        window.removeRow = function (idx) {
            if (container.children.length <= 1) return;
            const row = document.getElementById(`row-${idx}`);
            if (!row) return;
            $(row).find('select').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) $(this).select2('destroy');
            });
            row.remove();
            renumberRows();
            syncCount();
        };

        /* ── Load specific subjects ─────────────────── */
        window.loadSpecific = function (idx) {
            const broadId   = $(`#broad-${idx}`).val();
            const $specific = $(`#specific-${idx}`);

            // Always destroy before replacing HTML
            if ($specific.hasClass('select2-hidden-accessible')) $specific.select2('destroy');

            if (!broadId) {
                $specific.html('<option value="">Pilih broad dulu</option>');
                $specific.select2(s2Opts('Pilih broad dulu'));
                return;
            }

            $specific.html('<option value="">Memuat…</option>');
            $specific.select2(s2Opts('Memuat…'));

            const subjects = specificSubjects.filter((subject) => String(subject.broad_subject_id) === String(broadId));
            if ($specific.hasClass('select2-hidden-accessible')) $specific.select2('destroy');
            $specific.html(
                '<option value="">Pilih Specific Subject</option>' +
                subjects.map((subject) => `<option value="${subject.id}">${subject.name}</option>`).join('')
            );
            $specific.select2(s2Opts('Pilih Specific Subject'));
        };

        /* ── Copy-to-all ────────────────────────────── */
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.copy-btn');
            if (!btn) return;

            const fromIdx = btn.dataset.copyFrom;
            const field   = btn.dataset.copyField;
            const source  = document.querySelector(`#row-${fromIdx} [data-copy-field="${field}"]`);
            if (!source) return;

            const value = source.value;

            document.querySelectorAll(`[data-copy-field="${field}"]`).forEach(el => {
                if (el.tagName === 'SELECT') {
                    $(el).val(value).trigger('change');
                } else {
                    el.value = value;
                }
            });

            // Brief feedback
            const orig = btn.textContent;
            btn.textContent = '✓';
            btn.classList.add('text-green-500');
            setTimeout(() => { btn.textContent = orig; btn.classList.remove('text-green-500'); }, 1200);
        });

        /* ── Helpers ────────────────────────────────── */
        function renumberRows() {
            Array.from(container.children).forEach((el, i) => {
                const span = el.querySelector('.row-num');
                if (span) span.textContent = i + 1;
            });
        }

        function syncCount() { countInput.value = container.children.length; }

        function setRowCount(target) {
            target = Math.max(1, Math.min(50, parseInt(target, 10) || 1));
            const current = container.children.length;
            if (target > current) {
                for (let i = current; i < target; i++) addRow();
            } else {
                const rows = Array.from(container.children);
                for (let i = rows.length - 1; i >= target; i--) {
                    const rid = rows[i].id.replace('row-', '');
                    removeRow(parseInt(rid, 10));
                }
            }
            countInput.value = target;
        }

        document.getElementById('btn-inc').addEventListener('click', () => setRowCount(container.children.length + 1));
        document.getElementById('btn-dec').addEventListener('click', () => setRowCount(container.children.length - 1));
        countInput.addEventListener('change', function () { setRowCount(this.value); });
        countInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); setRowCount(this.value); }
        });

        // Default 1 baris
        addRow();
    })();
    </script>
</x-app-layout>
