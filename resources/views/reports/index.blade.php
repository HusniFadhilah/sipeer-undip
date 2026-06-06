<x-app-layout title="Reporting & Export">
    <div class="space-y-5">
        <!-- Filters -->
        <form method="GET" action="{{ route('reports.index') }}" class="bg-white rounded-xl border border-gray-200 p-4 grid grid-cols-2 md:grid-cols-4 gap-3">
            <select name="year" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                <option value="">Semua Tahun</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ request('year', $year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            @if(Auth::user()->isAdmin())
            <select name="faculty_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                <option value="">Semua Fakultas</option>
                @foreach($faculties as $f)
                    <option value="{{ $f->id }}" {{ request('faculty_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                @endforeach
            </select>
            @endif
            <select name="peer_type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                <option value="">Semua Peer Type</option>
                <option value="academic" {{ request('peer_type') == 'academic' ? 'selected' : '' }}>Academic</option>
                <option value="employer" {{ request('peer_type') == 'employer' ? 'selected' : '' }}>Employer</option>
            </select>
            <select name="broad_subject_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                <option value="">Broad Subject</option>
                @foreach($broadSubjects as $bs)
                    <option value="{{ $bs->id }}" {{ request('broad_subject_id') == $bs->id ? 'selected' : '' }}>{{ $bs->name }}</option>
                @endforeach
            </select>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                <option value="">Semua Status</option>
                @foreach(['draft', 'submitted', 'need_revision', 'validated', 'locked'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-sipeer justify-center">Filter</button>
            <a href="{{ route('reports.export', request()->query()) }}" class="inline-flex items-center justify-center gap-1.5 bg-green-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-green-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                Export Excel
            </a>
            <a href="{{ route('reports.export-pdf', request()->query()) }}" class="inline-flex items-center justify-center gap-1.5 bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Export PDF
            </a>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-600 hover:bg-gray-50">Reset</a>
        </form>

        <!-- Summary -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <div class="text-2xl font-bold text-sipeer">{{ $total }}</div>
                <div class="text-xs text-gray-500 mt-1">Total Data</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $academic }}</div>
                <div class="text-xs text-gray-500 mt-1">Academic Peer</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $employer }}</div>
                <div class="text-xs text-gray-500 mt-1">Employer Peer</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $byStatus->where('status', 'validated')->sum('total') + $byStatus->where('status', 'locked')->sum('total') }}</div>
                <div class="text-xs text-gray-500 mt-1">Validated + Locked</div>
            </div>
        </div>

        <!-- By Status -->
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-800 mb-3">Rekap Status Validasi</h3>
            <div class="space-y-2">
                @foreach($byStatus as $item)
                <div class="flex items-center justify-between">
                    <span class="badge-{{ $item->status }}">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</span>
                    <span class="font-semibold text-gray-800">{{ $item->total }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- By Broad Subject -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200">
                <h3 class="font-semibold text-gray-800">Rekap Per Broad Subject</h3>
            </div>
            <table class="w-full text-sm js-data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Broad Subject</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($byBroadSubject as $item)
                    <tr>
                        <td class="px-4 py-2">{{ $item->broadSubject?->name ?? 'Unknown' }}</td>
                        <td class="px-4 py-2 text-right font-semibold">{{ $item->total }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(Auth::user()->isAdmin() && $facultiesWithoutData->count() > 0)
        <!-- Fakultas Belum Upload -->
        <div class="bg-white rounded-xl border border-red-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-red-200 bg-red-50">
                <h3 class="font-semibold text-red-700">Fakultas Belum Upload Tahun {{ $year }}</h3>
            </div>
            <div class="p-4 flex flex-wrap gap-2">
                @foreach($facultiesWithoutData as $f)
                    <span class="badge-need_revision">{{ $f->name }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
