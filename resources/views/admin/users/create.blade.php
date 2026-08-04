<x-app-layout :title="__('admin.add_user')">
    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="font-semibold text-gray-800">{{ __('admin.add_user') }}</h2>
                <a href="{{ route('users.index') }}" class="text-sm text-gray-500">{{ __('app.lbl_back') }}</a>
            </div>
            <form method="POST" action="{{ route('users.store') }}" class="px-6 pb-5 pt-3 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.user_name') }} <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.user_username') }}</label>
                    <input type="text" name="username" value="{{ old('username') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.user_email') }} <span
                            class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.user_password') }} <span
                            class="text-red-500">*</span></label>
                    <input type="password" name="password" required minlength="8"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.user_role') }} <span
                            class="text-red-500">*</span></label>
                    <select name="role" id="role" required onchange="toggleFaculty(this.value)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="faculty" {{ old('role') == 'faculty' ? 'selected' : '' }}>Faculty</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>Super Admin
                        </option>
                    </select>
                </div>
                <div id="faculty_field">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.user_faculty') }} <span
                            class="text-red-500">*</span></label>
                    <select name="faculty_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">{{ __('admin.user_faculty') }}</option>
                        @foreach ($faculties as $f)
                            <option value="{{ $f->id }}" {{ old('faculty_id') == $f->id ? 'selected' : '' }}>
                                {{ $f->name }}</option>
                        @endforeach
                    </select>
                    @error('faculty_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                        class="rounded border-gray-300">
                    <label for="is_active" class="text-sm text-gray-700">{{ __('app.active') }}</label>
                </div>
                <div class="flex items-start gap-2">
                    <input type="checkbox" name="password_update_prompt_enabled" id="password_update_prompt_enabled"
                        value="1" {{ old('password_update_prompt_enabled', '1') ? 'checked' : '' }}
                        class="rounded border-gray-300 mt-1">
                    <label for="password_update_prompt_enabled" class="text-sm text-gray-700">
                        {{ __('admin.password_prompt_enabled') }}
                        <span class="block text-xs text-gray-400">{{ __('admin.password_prompt_enabled_desc') }}</span>
                    </label>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-sipeer">{{ __('app.btn_save') }}</button>
                    <a href="{{ route('users.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">{{ __('app.btn_cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
    <script>
        function toggleFaculty(role) {
            document.getElementById('faculty_field').style.display = role === 'faculty' ? 'block' : 'none';
        }
        toggleFaculty(document.getElementById('role').value);
    </script>
</x-app-layout>
