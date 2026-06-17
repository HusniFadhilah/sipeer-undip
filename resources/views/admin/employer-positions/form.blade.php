<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.position_name') }} <span class="text-red-500">*</span></label>
    <input type="text" name="name" value="{{ old('name', $position?->name) }}" required maxlength="150"
           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error('name') border-red-400 @enderror">
    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.position_category') }}</label>
    <input type="text" name="category" value="{{ old('category', $position?->category) }}" maxlength="100" placeholder="Human Resources"
           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error('category') border-red-400 @enderror">
    @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.sort_order') }}</label>
    <input type="number" name="sort_order" value="{{ old('sort_order', $position?->sort_order ?? 0) }}" min="0" max="65535"
           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error('sort_order') border-red-400 @enderror">
    @error('sort_order')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>
<div class="flex items-center gap-2">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $position?->is_active ?? true) ? 'checked' : '' }}
           class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
    <label for="is_active" class="text-sm text-gray-700">{{ __('app.active') }}</label>
</div>
