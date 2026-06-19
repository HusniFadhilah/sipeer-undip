<x-app-layout title="Detail Newsletter">
    <div class="space-y-4">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-base font-bold text-gray-800">{{ $emailCampaign->subject }}</h2>
                <p class="text-sm text-gray-400">
                    {{ $emailCampaign->recipient_count }} penerima,
                    {{ $emailCampaign->sent_count }} terkirim,
                    {{ $emailCampaign->failed_count }} gagal
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('emails.compose', ['campaign_id' => $emailCampaign->id]) }}" class="btn-sipeer text-sm">Pakai Ulang</a>
                <a href="{{ route('emails.index') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Kembali</a>
            </div>
        </div>

        @if(session('email_sent') || session('email_failed'))
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-sm text-gray-600">
            Pengiriman selesai: <strong class="text-green-700">{{ count(session('email_sent', [])) }}</strong> terkirim,
            <strong class="text-red-600">{{ count(session('email_failed', [])) }}</strong> gagal.
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="lg:col-span-1 bg-white rounded-xl border border-gray-200 p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Isi Email</h3>
                <div class="text-sm text-gray-600 whitespace-pre-wrap leading-relaxed">{{ $emailCampaign->body }}</div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Penerima</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Tipe</th>
                            <th class="text-center px-4 py-3 font-semibold text-gray-600">Status</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recipients as $recipient)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-800">{{ $recipient->recipient_name ?: '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $recipient->recipient_email }}</div>
                                @if($recipient->error_message)
                                <div class="text-xs text-red-500 mt-1">{{ $recipient->error_message }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ ucfirst($recipient->peer_type ?? '-') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="{{ $recipient->status === 'sent' ? 'badge-validated' : 'badge-need_revision' }}">{{ strtoupper($recipient->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $recipient->sent_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $recipients->links() }}
    </div>
</x-app-layout>
