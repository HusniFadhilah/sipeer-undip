<x-app-layout title="User Management">
    <div class="space-y-4">
        <div class="flex items-center gap-3 flex-wrap">
            <form method="GET" action="{{ route('users.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin.search_user') }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                <select name="role" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    <option value="">{{ __('admin.all_roles') }}</option>
                    <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="faculty" {{ request('role') == 'faculty' ? 'selected' : '' }}>Faculty</option>
                </select>
                <button type="submit" class="btn-sipeer text-sm">{{ __('app.btn_filter') }}</button>
            </form>
            <div class="ml-auto">
                <a href="{{ route('users.create') }}" class="btn-sipeer text-sm">+ {{ __('admin.add_user') }}</a>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_name') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_username') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_email') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_role') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">{{ __('admin.user_faculty') }}</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">{{ __('app.status') }}</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Login Terakhir</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600" data-dt-orderable="false" data-dt-searchable="false">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $u)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
                        <td class="px-4 py-3 font-mono text-gray-500">{{ $u->username }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $u->email }}</td>
                        <td class="px-4 py-3"><span class="badge-submitted">{{ ucfirst(str_replace('_', ' ', $u->role)) }}</span></td>
                        <td class="px-4 py-3">{{ $u->faculty?->code }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="{{ $u->is_active ? 'badge-validated' : 'badge-need_revision' }}">{{ $u->is_active ? __('app.active') : __('app.inactive') }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $u->last_login_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('users.edit', $u) }}" class="text-blue-500 hover:text-blue-700 text-xs font-medium">{{ __('app.btn_edit') }}</a>
                                <form method="POST" action="{{ route('users.destroy', $u) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="swalDelete(this.closest('form'), 'User ini akan dihapus permanen.')" class="text-red-500 hover:text-red-700 text-xs font-medium">{{ __('app.btn_delete') }}</button>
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
