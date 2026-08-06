                @php $req ??= fn(string $key): bool => $reqMap[$key] ?? true; @endphp
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.broad_subject') }} @if($req('broad_subject'))<span class="text-red-500">*</span>@endif</label>
                    <select name="broad_subject_id" id="broad_subject_id" @if($req('broad_subject')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <option value="">{{ __('peer.select_broad_subject') }}</option>
                        @foreach($broadSubjects as $bs)
                            <option value="{{ $bs->id }}" {{ $broadSelectVal == $bs->id ? 'selected' : '' }}>{{ $bs->name }}</option>
                        @endforeach
                        <option value="__other" {{ $broadSelectVal === '__other' ? 'selected' : '' }}>{{ __('peer.other') }}</option>
                    </select>
                    @error('broad_subject_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="broad_subject_other_wrap" class="mt-2 {{ $broadSelectVal === '__other' ? '' : 'hidden' }}">
                        <input type="text" name="broad_subject_other" id="broad_subject_other" value="{{ old('broad_subject_other', $peerRecord->broad_subject_other) }}" placeholder="{{ __('peer.placeholder_broad_other') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('broad_subject_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('peer.specific_subject') }} @if($req('specific_subject'))<span class="text-red-500">*</span>@endif</label>
                    <select name="specific_subject_id" id="specific_subject_id" @if($req('specific_subject')) required @endif class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @foreach($specificSubjects as $ss)
                            <option value="{{ $ss->id }}" {{ $specificSelectVal == $ss->id ? 'selected' : '' }}>{{ $ss->name }}</option>
                        @endforeach
                        <option value="__other" {{ $specificSelectVal === '__other' ? 'selected' : '' }}>{{ __('peer.other') }}</option>
                    </select>
                    @error('specific_subject_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <div id="specific_subject_other_wrap" class="mt-2 {{ $specificSelectVal === '__other' ? '' : 'hidden' }}">
                        <input type="text" name="specific_subject_other" id="specific_subject_other" value="{{ old('specific_subject_other', $peerRecord->specific_subject_other) }}" placeholder="{{ __('peer.placeholder_specific_other') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        @error('specific_subject_other')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
