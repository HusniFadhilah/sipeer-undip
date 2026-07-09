<div class="bg-white rounded-xl border border-gray-200 overflow-hidden" data-bulk-row>
    <div class="flex items-center justify-between px-4 py-2 bg-gray-50 border-b border-gray-100">
        <span class="text-sm font-semibold text-gray-500">{{ __('app.row_label') }} <span data-row-number>{{ (int) $index + 1 }}</span></span>
        @if(($mode ?? 'create') === 'create')
            <button type="button" data-remove-row class="text-xs text-red-500 hover:text-red-700 font-medium">{{ __('app.btn_delete') }}</button>
        @endif
    </div>
    <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
        @if(($mode ?? 'create') === 'edit')
            <input type="hidden" name="rows[{{ $index }}][id]" value="{{ data_get($row, 'id') }}">
        @endif
        @foreach($fields as $field)
            @php
                $name = $field['name'];
                $inputName = "rows[$index][$name]";
                $inputId = "rows_{$index}_{$name}";
                $value = old("rows.$index.$name", data_get($row, $name, $field['default'] ?? ''));
                $errorKey = "rows.$index.$name";
                $required = !empty($field['required']);
            @endphp
            <div>
                @if(($field['type'] ?? 'text') === 'checkbox')
                    <input type="hidden" name="{{ $inputName }}" value="0">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 mt-7">
                        <input type="checkbox" name="{{ $inputName }}" id="{{ $inputId }}" value="1" {{ $value ? 'checked' : '' }}
                               class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                        {{ $field['label'] }}
                    </label>
                @else
                    <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700 mb-1">
                        {{ $field['label'] }} @if($required)<span class="text-red-500">*</span>@endif
                    </label>
                    @if(($field['type'] ?? 'text') === 'select')
                        <select name="{{ $inputName }}" id="{{ $inputId }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error($errorKey) border-red-400 @enderror" {{ $required ? 'required' : '' }}>
                            <option value="">{{ __('app.select_placeholder') }}</option>
                            @foreach($field['options'] as $optionValue => $optionLabel)
                                <option value="{{ $optionValue }}" {{ (string) $value === (string) $optionValue ? 'selected' : '' }}>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="{{ $field['type'] ?? 'text' }}" name="{{ $inputName }}" id="{{ $inputId }}" value="{{ $value }}"
                               @if(isset($field['max'])) maxlength="{{ $field['max'] }}" @endif
                               @if(isset($field['min'])) min="{{ $field['min'] }}" @endif
                               @if(isset($field['maxValue'])) max="{{ $field['maxValue'] }}" @endif
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400 @error($errorKey) border-red-400 @enderror" {{ $required ? 'required' : '' }}>
                    @endif
                @endif
                @error($errorKey)<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>
</div>
