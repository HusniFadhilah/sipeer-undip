<x-app-layout :title="'Upload Excel ' . ucfirst($peerType) . ' Peer'">
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">Upload Excel {{ ucfirst($peerType) }} Peer</h2>
                <div class="flex items-center gap-3">
                    <a href="{{ route('peer-records.template', $peerType) }}" class="text-sm text-sipeer hover:underline">Download Template</a>
                    <a href="{{ route('peer-records.index', $peerType) }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
                </div>
            </div>
            <div class="px-6 py-5">
                <div class="mb-5 p-4 bg-orange-50 border border-orange-200 rounded-lg text-sm text-orange-800">
                    <p class="font-semibold mb-2">Panduan Upload:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Format file: .xlsx, .xls</li>
                        <li>Ukuran maksimal: 5MB</li>
                        <li>Gunakan template resmi untuk memastikan format benar</li>
                        <li>Header kolom harus sesuai template (case-insensitive)</li>
                        <li>Kolom wajib saat ini: {{ $requiredColumns }}</li>
                    </ul>
                </div>

                <form method="POST" action="{{ route('peer-records.upload.preview', $peerType) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Data <span class="text-red-500">*</span></label>
                        <select name="year" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                            @for($y = date('Y'); $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">File Excel <span class="text-red-500">*</span></label>
                        <input type="file" name="file" required accept=".xlsx,.xls,.csv"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn-sipeer w-full justify-center py-2.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        Upload & Preview
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
