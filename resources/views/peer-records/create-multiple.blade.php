<x-app-layout :title="'Tambah Multiple ' . ucfirst($peerType) . ' Peer'">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">Tambah Multiple {{ ucfirst($peerType) }} Peer</h2>
            <a href="{{ route('peer-records.index', $peerType) }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
        </div>

        <form method="POST" action="{{ route('peer-records.store-multiple', $peerType) }}" id="multi-form">
            @csrf
            <input type="hidden" name="peer_type" value="{{ $peerType }}">

            <!-- Global Settings -->
            <div class="bg-white rounded-xl border border-gray-200 p-5 mb-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Pengaturan Umum <span class="text-xs font-normal text-gray-500">(berlaku untuk semua baris)</span></h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                        <input type="number" name="year" value="{{ old('year', date('Y')) }}" required min="2000" max="2099"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error('year') border-red-400 @enderror">
                        @error('year')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    @if($user->isAdmin())
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fakultas <span class="text-red-500">*</span></label>
                        <select name="faculty_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error('faculty_id') border-red-400 @enderror">
                            <option value="">Pilih Fakultas</option>
                            @foreach($faculties as $f)
                                <option value="{{ $f->id }}" {{ old('faculty_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                            @endforeach
                        </select>
                        @error('faculty_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fakultas</label>
                        <input type="text" value="{{ $user->faculty?->name }}" disabled class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500">
                    </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Source / Asal Data <span class="text-red-500">*</span></label>
                        <select name="source_faculty_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error('source_faculty_id') border-red-400 @enderror">
                            <option value="">Pilih Asal Data</option>
                            @foreach($faculties as $f)
                                <option value="{{ $f->id }}" {{ old('source_faculty_id', $user->isFaculty() ? $user->faculty_id : '') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                            @endforeach
                        </select>
                        @error('source_faculty_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3 mb-4">
                <p class="text-sm font-medium text-red-700 mb-1">Terdapat kesalahan pada data:</p>
                <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Rows Table -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
                <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-700">Data Peer</span>
                    <span class="text-xs text-gray-500">Maksimal 50 baris</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="rows-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 w-8">#</th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Title</th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">First Name <span class="text-red-500">*</span></th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Last Name</th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Job Title <span class="text-red-500">*</span></th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Department</th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Institution <span class="text-red-500">*</span></th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Country</th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Territory</th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Email</th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Phone</th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Broad Subject <span class="text-red-500">*</span></th>
                                <th class="px-2 py-2 text-left text-xs font-semibold text-gray-600 whitespace-nowrap">Specific Subject <span class="text-red-500">*</span></th>
                                <th class="px-2 py-2 w-8"></th>
                            </tr>
                        </thead>
                        <tbody id="rows-body" class="divide-y divide-gray-100">
                        </tbody>
                    </table>
                </div>
                <div class="px-5 py-3 border-t border-gray-100">
                    <button type="button" onclick="addRow()" class="inline-flex items-center gap-1.5 text-sm text-blue-600 hover:text-blue-800 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Baris
                    </button>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-sipeer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Semua
                </button>
                <a href="{{ route('peer-records.index', $peerType) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>

    <script>
    (() => {
        const broadSubjects = @json($broadSubjects->map(fn($b) => ['id' => $b->id, 'name' => $b->name]));
        let rowIndex = 0;

        const inputCls = 'w-full border border-gray-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-orange-400';

        function getBroadOptions() {
            return '<option value="">Pilih</option>' +
                broadSubjects.map(b => `<option value="${b.id}">${b.name}</option>`).join('');
        }

        window.addRow = function () {
            const idx = rowIndex++;
            const tr = document.createElement('tr');
            tr.id = `row-${idx}`;
            tr.className = 'hover:bg-gray-50';
            tr.innerHTML = `
                <td class="px-3 py-2 text-xs text-gray-400 row-num"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][title]" placeholder="Prof." class="${inputCls}" style="min-width:70px"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][first_name]" required class="${inputCls}" style="min-width:120px"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][last_name]" class="${inputCls}" style="min-width:100px"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][job_title]" required class="${inputCls}" style="min-width:140px"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][department]" class="${inputCls}" style="min-width:110px"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][institution]" required class="${inputCls}" style="min-width:150px"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][country]" class="${inputCls}" style="min-width:90px"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][territory]" class="${inputCls}" style="min-width:90px"></td>
                <td class="px-2 py-2"><input type="email" name="rows[${idx}][email]" class="${inputCls}" style="min-width:150px"></td>
                <td class="px-2 py-2"><input type="text" name="rows[${idx}][phone]" class="${inputCls}" style="min-width:100px"></td>
                <td class="px-2 py-2">
                    <select name="rows[${idx}][broad_subject_id]" required
                            onchange="loadSpecific(${idx})"
                            class="${inputCls}" style="min-width:160px">
                        ${getBroadOptions()}
                    </select>
                </td>
                <td class="px-2 py-2">
                    <select name="rows[${idx}][specific_subject_id]" required
                            id="specific-${idx}"
                            class="${inputCls}" style="min-width:160px">
                        <option value="">Pilih broad dulu</option>
                    </select>
                </td>
                <td class="px-2 py-2">
                    <button type="button" onclick="removeRow(${idx})"
                            class="text-red-400 hover:text-red-600 p-1" title="Hapus baris">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </td>
            `;
            document.getElementById('rows-body').appendChild(tr);
            renumberRows();
        };

        window.removeRow = function (idx) {
            const tbody = document.getElementById('rows-body');
            if (tbody.rows.length <= 1) return;
            const row = document.getElementById(`row-${idx}`);
            if (row) row.remove();
            renumberRows();
        };

        window.loadSpecific = function (idx) {
            const broadSelect = document.querySelector(`[name="rows[${idx}][broad_subject_id]"]`);
            const specificSelect = document.getElementById(`specific-${idx}`);
            const broadId = broadSelect ? broadSelect.value : '';

            if (!broadId) {
                specificSelect.innerHTML = '<option value="">Pilih broad dulu</option>';
                return;
            }

            specificSelect.innerHTML = '<option value="">Memuat...</option>';
            fetch(`/api/specific-subjects?broad_subject_id=${encodeURIComponent(broadId)}`)
                .then(r => r.json())
                .then(subjects => {
                    specificSelect.innerHTML = '<option value="">Pilih Specific Subject</option>' +
                        subjects.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
                })
                .catch(() => {
                    specificSelect.innerHTML = '<option value="">Gagal memuat</option>';
                });
        };

        function renumberRows() {
            document.querySelectorAll('#rows-body .row-num').forEach((el, i) => {
                el.textContent = i + 1;
            });
        }

        // Start with 3 empty rows
        addRow();
        addRow();
        addRow();
    })();
    </script>
</x-app-layout>
