<x-app-layout title="Specific Subject">
    <div class="space-y-4">
        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('specific-subjects.index') }}">
                <select name="broad_subject_id" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    <option value="">Semua Broad Subject</option>
                    @foreach($broadSubjects as $bs)
                        <option value="{{ $bs->id }}" {{ request('broad_subject_id') == $bs->id ? 'selected' : '' }}>{{ $bs->name }}</option>
                    @endforeach
                </select>
            </form>
            <div class="ml-auto">
                <a href="{{ route('specific-subjects.create') }}" class="btn-sipeer text-sm">+ Tambah</a>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Broad Subject</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Specific Subject</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Sort</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Status</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($subjects as $s)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-gray-500 text-xs">{{ $s->broadSubject?->name }}</td>
                        <td class="px-4 py-2 font-medium">{{ $s->name }}</td>
                        <td class="px-4 py-2 text-center text-gray-400">{{ $s->sort_order }}</td>
                        <td class="px-4 py-2 text-center"><span class="{{ $s->is_active ? 'badge-validated' : 'badge-need_revision' }}">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="px-4 py-2 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('specific-subjects.edit', $s) }}" class="text-blue-500 text-xs font-medium">Edit</a>
                                <form method="POST" action="{{ route('specific-subjects.destroy', $s) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="swalDelete(this.closest('form'), 'Specific subject ini akan dihapus permanen.')" class="text-red-500 text-xs font-medium">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
