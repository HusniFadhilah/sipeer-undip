<x-app-layout title="Master Territory">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div></div>
            <a href="{{ route('territories.create') }}" class="btn-sipeer text-sm">+ Tambah Territory</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Nama Territory</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Negara</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Status</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($territories as $t)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $t->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $t->country?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="{{ $t->is_active ? 'badge-validated' : 'badge-need_revision' }}">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('territories.edit', $t) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">Edit</a>
                                <form method="POST" action="{{ route('territories.destroy', $t) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="swalDelete(this.closest('form'), 'Territory ini akan dihapus permanen.')" class="text-red-500 hover:text-red-700 text-xs font-medium">Hapus</button>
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
