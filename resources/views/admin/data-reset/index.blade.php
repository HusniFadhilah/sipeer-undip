<x-app-layout :title="__('admin.data_reset_title')">
    <div class="max-w-2xl space-y-5">

        {{-- Current data counts --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">{{ __('admin.data_stats_title') }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ __('admin.active_records_in_db') }}</p>
            </div>
            <div class="grid grid-cols-3 divide-x divide-gray-100">
                <div class="px-5 py-4 text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ number_format($counts['academic']) }}</div>
                    <div class="text-xs font-semibold text-gray-500 mt-1">{{ __('admin.total_academic') }}</div>
                </div>
                <div class="px-5 py-4 text-center">
                    <div class="text-2xl font-bold text-orange-500">{{ number_format($counts['employer']) }}</div>
                    <div class="text-xs font-semibold text-gray-500 mt-1">{{ __('admin.total_employer') }}</div>
                </div>
                <div class="px-5 py-4 text-center">
                    <div class="text-2xl font-bold text-gray-500">{{ number_format($counts['batches']) }}</div>
                    <div class="text-xs font-semibold text-gray-500 mt-1">{{ __('admin.delete_upload_history') }}</div>
                </div>
            </div>
        </div>

        {{-- Warning banner --}}
        <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-4 flex gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
            </svg>
            <div>
                <p class="text-sm font-bold text-red-700">{{ __('admin.action_irreversible') }}</p>
                <p class="text-xs text-red-600 mt-1">
                    {{ __('admin.delete_permanent') }}
                </p>
            </div>
        </div>

        {{-- Reset form --}}
        <div class="bg-white rounded-xl border border-red-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-red-100 bg-red-50">
                <h2 class="font-semibold text-red-800">{{ __('admin.data_reset_title') }}</h2>
            </div>

            <form method="POST" action="{{ route('data-reset.destroy') }}" id="reset-form"
                class="px-5 py-5 space-y-5">
                @csrf
                @method('DELETE')

                {{-- Peer type selection --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        {{ __('admin.peer_types_to_delete') }} <span class="text-red-500">*</span>
                    </label>
                    <div class="space-y-2">
                        <label
                            class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-orange-300 cursor-pointer has-[:checked]:border-orange-400 has-[:checked]:bg-orange-50">
                            <input type="checkbox" name="peer_types[]" value="academic" id="type_academic"
                                class="rounded border-gray-300 text-orange-500 focus:ring-orange-400"
                                {{ old('peer_types') && in_array('academic', old('peer_types')) ? 'checked' : '' }}>
                            <div>
                                <div class="text-sm font-semibold text-gray-800">Academic Peer</div>
                                <div class="text-xs text-gray-500">{{ number_format($counts['academic']) }} record
                                </div>
                            </div>
                        </label>
                        <label
                            class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-orange-300 cursor-pointer has-[:checked]:border-orange-400 has-[:checked]:bg-orange-50">
                            <input type="checkbox" name="peer_types[]" value="employer" id="type_employer"
                                class="rounded border-gray-300 text-orange-500 focus:ring-orange-400"
                                {{ old('peer_types') && in_array('employer', old('peer_types')) ? 'checked' : '' }}>
                            <div>
                                <div class="text-sm font-semibold text-gray-800">Employer Peer</div>
                                <div class="text-xs text-gray-500">{{ number_format($counts['employer']) }} record
                                </div>
                            </div>
                        </label>
                    </div>
                    @error('peer_types')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Upload batch option --}}
                <div class="border-t border-gray-100 pt-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="hidden" name="reset_batches" value="0">
                        <input type="checkbox" name="reset_batches" value="1" id="reset_batches"
                            class="rounded border-gray-300 text-red-500 focus:ring-red-400 mt-0.5"
                            {{ old('reset_batches') ? 'checked' : '' }}>
                        <div>
                            <div class="text-sm font-semibold text-gray-700">{{ __('admin.delete_upload_history') }}
                            </div>
                            <div class="text-xs text-gray-400">{{ number_format($counts['batches']) }} batch —
                                {{ __('admin.batches_note') }}</div>
                        </div>
                    </label>
                </div>

                {{-- Confirmation input --}}
                <div class="border-t border-gray-100 pt-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        {{ __('admin.reset_confirm_label') }} <span class="text-red-500">*</span>
                    </label>
                    <p class="text-xs text-gray-500 mb-2">{{ __('admin.reset_confirm_in') }} <strong
                            class="font-mono text-red-600">RESET</strong>.</p>
                    <input type="text" name="confirmation" id="confirmation" value="{{ old('confirmation') }}"
                        autocomplete="off" placeholder="RESET"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:border-red-400 @error('confirmation') border-red-400 @enderror">
                    @error('confirmation')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <button type="button" id="btn-reset"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        {{ __('admin.delete_permanent') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const form = document.getElementById('reset-form');
            const btn = document.getElementById('btn-reset');
            const confirmation = document.getElementById('confirmation');
            const checkboxes = document.querySelectorAll('input[name="peer_types[]"]');

            const validate = () => {
                const anyChecked = Array.from(checkboxes).some(c => c.checked);
                const confirmed = confirmation.value === 'RESET';
                btn.disabled = !(anyChecked && confirmed);
            };

            confirmation.addEventListener('input', validate);
            checkboxes.forEach(c => c.addEventListener('change', validate));
            validate();

            btn.addEventListener('click', () => {
                const academic = document.getElementById('type_academic').checked;
                const employer = document.getElementById('type_employer').checked;
                const both = academic && employer;
                const label = both ? 'Academic & Employer' : (academic ? 'Academic' : 'Employer');

                const _confirmHtml = @json(__('admin.confirm_delete_html', ['type' => ':type']));
                Swal.fire({
                    title: @json(__('admin.confirm_final_title')),
                    html: _confirmHtml.replace(':type', label),
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: @json(__('admin.btn_yes_delete_permanent')),
                    cancelButtonText: @json(__('app.btn_cancel')),
                    reverseButtons: true
                }).then(r => {
                    if (r.isConfirmed) form.submit();
                });
            });
        })();
    </script>
</x-app-layout>
