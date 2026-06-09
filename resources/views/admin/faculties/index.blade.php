<x-app-layout title="Master Fakultas">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div></div>
            <a href="{{ route('faculties.create') }}" class="btn-sipeer text-sm">+ Tambah Fakultas</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Kode</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Nama Fakultas</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">PIC</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Email PIC</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Status</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($faculties as $f)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono font-semibold text-sipeer">{{ $f->code }}</td>
                        <td class="px-4 py-3 font-medium">{{ $f->name }}</td>
                        <td class="px-4 py-3">{{ $f->pic_name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $f->pic_email }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="{{ $f->is_active ? 'badge-validated' : 'badge-need_revision' }}">{{ $f->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('faculties.edit', $f) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">Edit</a>
                                <form method="POST" action="{{ route('faculties.destroy', $f) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="swalDelete(this.closest('form'), 'Fakultas ini akan dihapus permanen.')" class="text-red-500 hover:text-red-700 text-xs font-medium">Hapus</button>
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
