                @php
                    $req ??= fn(string $key): bool => $reqMap[$key] ?? true;
                    $multi ??= fn(string $key): bool => $multiMap[$key] ?? false;
                    $broadMultiple = $multi('broad_subject');
                    $specificMultiple = $multi('specific_subject');
                    $broadSelected = array_map('strval', (array) ($broadMultiple ? $broadSelectVals : [$broadSelectVal]));
                    $specificSelected = array_map('strval', (array) ($specificMultiple ? $specificSelectVals : [$specificSelectVal]));
                @endphp
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.broad_subject') }} @if($req('broad_subject'))<span class="text-red-500">*</span>@endif</label>
                    <select name="{{ $broadMultiple ? 'broad_subject_ids[]' : 'broad_subject_id' }}" id="broad_subject_id" @if($broadMultiple) multiple @endif @if($req('broad_subject')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @unless($broadMultiple)<option value="">{{ __('peer.select_broad_subject') }}</option>@endunless
                        @foreach($broadSubjects as $bs)
                            <option value="{{ $bs->id }}" {{ in_array((string) $bs->id, $broadSelected, true) ? 'selected' : '' }}>{{ $bs->name }}</option>
                        @endforeach
                        <option value="__other" {{ in_array('__other', $broadSelected, true) ? 'selected' : '' }}>{{ __('peer.other') }}</option>
                    </select>
                    @error('broad_subject_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    @error('broad_subject_ids')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="broad_subject_other_wrap" class="mt-2 {{ in_array('__other', $broadSelected, true) ? '' : 'hidden' }}">
                        <input type="text" name="broad_subject_other" id="broad_subject_other" value="{{ old('broad_subject_other', $peerRecord->broad_subject_other) }}" placeholder="{{ __('peer.placeholder_broad_other') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('broad_subject_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.specific_subject') }} @if($req('specific_subject'))<span class="text-red-500">*</span>@endif</label>
                    <select name="{{ $specificMultiple ? 'specific_subject_ids[]' : 'specific_subject_id' }}" id="specific_subject_id" @if($specificMultiple) multiple @endif @if($req('specific_subject')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @unless($specificMultiple)<option value="">{{ __('peer.select_specific_subject') }}</option>@endunless
                        @foreach($specificSubjects as $ss)
                            <option value="{{ $ss->id }}" {{ in_array((string) $ss->id, $specificSelected, true) ? 'selected' : '' }}>{{ $ss->name }}</option>
                        @endforeach
                        <option value="__other" {{ in_array('__other', $specificSelected, true) ? 'selected' : '' }}>{{ __('peer.other') }}</option>
                    </select>
                    @error('specific_subject_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    @error('specific_subject_ids')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="specific_subject_other_wrap" class="mt-2 {{ in_array('__other', $specificSelected, true) ? '' : 'hidden' }}">
                        <input type="text" name="specific_subject_other" id="specific_subject_other" value="{{ old('specific_subject_other', $peerRecord->specific_subject_other) }}" placeholder="{{ __('peer.placeholder_specific_other') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('specific_subject_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
