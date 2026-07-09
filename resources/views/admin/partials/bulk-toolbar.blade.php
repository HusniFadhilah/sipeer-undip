<div class="bulk-action-bar hidden bg-orange-50 border border-orange-200 rounded-lg px-4 py-3 items-center justify-between flex-wrap gap-3"
     data-edit-url="{{ $editUrl }}"
     data-delete-url="{{ $deleteUrl }}">
    <div class="text-sm font-semibold text-orange-700">
        <span data-selected-count>0</span> {{ __('app.items_selected_suffix') }}
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" data-bulk-edit class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit Terpilih
        </button>
        <form method="POST" data-bulk-delete-form action="{{ $deleteUrl }}">
            @csrf
            @method('DELETE')
            <input type="hidden" name="ids" data-bulk-delete-ids>
            <button type="button" data-bulk-delete class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-red-600 text-white text-sm font-semibold hover:bg-red-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Hapus Terpilih
            </button>
        </form>
        <button type="button" data-bulk-clear class="inline-flex items-center px-3 py-1.5 rounded-md border border-orange-200 text-orange-700 text-sm font-semibold hover:bg-orange-100">
            {{ __('app.btn_cancel_selection') }}
        </button>
    </div>
</div>
