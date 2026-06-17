<x-app-layout :title="__('admin.add_file') . ' — ' . $faculty->name">
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">{{ __('admin.add_file') }} — {{ $faculty->code }}</h2>
                <a href="{{ route('faculty-downloads.index', $faculty) }}" class="text-sm text-gray-500">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('faculty-downloads.store', $faculty) }}" enctype="multipart/form-data" class="px-6 py-5">
                @csrf

                @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
                    <strong>Terdapat kesalahan:</strong>
                    <ul class="mt-1 list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <div id="file-rows" class="space-y-4">
                    {{-- Initial row --}}
                    <div class="file-row border border-gray-200 rounded-xl p-4 relative" data-index="0">
                        <button type="button" onclick="removeRow(this)"
                            class="remove-row-btn absolute top-3 right-3 text-gray-300 hover:text-red-400 text-lg font-bold leading-none hidden"
                            title="Hapus baris">×</button>

                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ __('admin.file_title') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="files[0][title]" value="{{ old('files.0.title') }}" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.file_description') }}</label>
                                <textarea name="files[0][description]" rows="2"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">{{ old('files.0.description') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">File <span class="text-red-500">*</span></label>
                                <input type="file" name="files[0][file]" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400
                                           file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-sipeer hover:file:bg-orange-100"
                                    onchange="autoFillTitle(this, 0)">
                                <p class="text-xs text-gray-400 mt-1">{{ __('admin.max_file_size') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.sort_order') }}</label>
                                <input type="number" name="files[0][sort_order]" value="{{ old('files.0.sort_order', 0) }}" min="0" max="9999"
                                    class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                                <span class="text-xs text-gray-400 ml-1">Angka kecil tampil lebih atas</span>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-row-btn"
                    class="mt-3 w-full border-2 border-dashed border-gray-300 hover:border-orange-400 text-gray-400 hover:text-orange-500 rounded-xl py-3 text-sm font-medium transition-colors">
                    + Tambah File Lain
                </button>

                <div class="flex gap-3 pt-4 mt-2 border-t border-gray-100">
                    <button type="submit" class="btn-sipeer">{{ __('app.btn_submit') }}</button>
                    <a href="{{ route('faculty-downloads.index', $faculty) }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                </div>
            </form>
        </div>
    </div>

<script>
let rowCount = 1;

function rowTemplate(index) {
    return `<div class="file-row border border-gray-200 rounded-xl p-4 relative" data-index="${index}">
        <button type="button" onclick="removeRow(this)"
            class="remove-row-btn absolute top-3 right-3 text-gray-300 hover:text-red-400 text-lg font-bold leading-none"
            title="Hapus baris">×</button>
        <div class="grid grid-cols-2 gap-3 mb-3">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul File <span class="text-red-500">*</span></label>
                <input type="text" name="files[${index}][title]" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="files[${index}][description]" rows="2"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">File <span class="text-red-500">*</span></label>
                <input type="file" name="files[${index}][file]" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400
                           file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-sipeer hover:file:bg-orange-100"
                    onchange="autoFillTitle(this, ${index})">
                <p class="text-xs text-gray-400 mt-1">Maks. 50 MB</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                <input type="number" name="files[${index}][sort_order]" value="0" min="0" max="9999"
                    class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
            </div>
        </div>
    </div>`;
}

document.getElementById('add-row-btn').addEventListener('click', function () {
    const container = document.getElementById('file-rows');
    const div = document.createElement('div');
    div.innerHTML = rowTemplate(rowCount++);
    container.appendChild(div.firstElementChild);
    updateRemoveButtons();
});

function removeRow(btn) {
    btn.closest('.file-row').remove();
    updateRemoveButtons();
}

function updateRemoveButtons() {
    const rows = document.querySelectorAll('.file-row');
    rows.forEach(row => {
        const btn = row.querySelector('.remove-row-btn');
        if (btn) btn.style.display = rows.length > 1 ? '' : 'none';
    });
}

function autoFillTitle(input, index) {
    if (!input.files[0]) return;
    const titleInput = input.closest('.file-row').querySelector(`input[name="files[${index}][title]"]`);
    if (titleInput && !titleInput.value) {
        // Strip extension from filename as default title
        const filename = input.files[0].name;
        titleInput.value = filename.replace(/\.[^/.]+$/, '').replace(/[-_]/g, ' ');
    }
}
</script>
</x-app-layout>
