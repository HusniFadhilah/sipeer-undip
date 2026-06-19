<x-app-layout title="Newsletter Email">
    <div class="space-y-4">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-base font-bold text-gray-800">Riwayat Pengiriman Newsletter</h2>
                <p class="text-sm text-gray-400">Lacak email yang sudah dikirim ke Academic dan Employer Peer.</p>
            </div>
            <a href="{{ route('emails.compose') }}" class="btn-sipeer text-sm">+ Buat Newsletter</a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Subjek</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Status</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Penerima</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Terkirim</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Gagal</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($campaigns as $campaign)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-semibold text-gray-800">{{ $campaign->subject }}</div>
                            <div class="text-xs text-gray-400">Oleh {{ $campaign->creator?->name ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="badge-{{ $campaign->failed_count ? 'need_revision' : 'validated' }}">{{ str_replace('_', ' ', strtoupper($campaign->status)) }}</span>
                        </td>
                        <td class="px-4 py-3 text-center font-mono">{{ $campaign->recipient_count }}</td>
                        <td class="px-4 py-3 text-center font-mono text-green-700">{{ $campaign->sent_count }}</td>
                        <td class="px-4 py-3 text-center font-mono text-red-600">{{ $campaign->failed_count }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $campaign->sent_at?->format('d M Y H:i') ?? $campaign->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('emails.show', $campaign) }}" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">Detail</a>
                                <a href="{{ route('emails.compose', ['campaign_id' => $campaign->id]) }}" class="text-orange-500 hover:text-orange-700 text-xs font-semibold">Pakai Ulang</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada riwayat pengiriman email.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $campaigns->links() }}
    </div>
</x-app-layout>
