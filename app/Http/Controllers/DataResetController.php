<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\PeerRecord;
use App\Models\UploadBatch;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataResetController extends Controller
{
    public function index()
    {
        $counts = [
            'academic' => PeerRecord::where('peer_type', 'academic')->count(),
            'employer' => PeerRecord::where('peer_type', 'employer')->count(),
            'batches'  => UploadBatch::count(),
        ];

        return view('admin.data-reset.index', compact('counts'));
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'peer_types'    => 'required|array|min:1',
            'peer_types.*'  => 'in:academic,employer',
            'reset_batches' => 'nullable|boolean',
            'confirmation'  => 'required|in:RESET',
        ], [
            'peer_types.required'  => __('admin.reset_peer_types_required'),
            'confirmation.in'      => __('admin.reset_confirm_in'),
        ]);

        $peerTypes     = $request->peer_types;
        $resetBatches  = $request->boolean('reset_batches');

        DB::transaction(function () use ($peerTypes, $resetBatches) {
            $deleted = PeerRecord::whereIn('peer_type', $peerTypes)->count();
            PeerRecord::whereIn('peer_type', $peerTypes)->delete();

            if ($resetBatches) {
                UploadBatch::whereIn('peer_type', $peerTypes)->delete();
            }

            AuditLogService::log('data_reset', 'PeerRecord', null, [
                'peer_types'    => $peerTypes,
                'deleted_count' => $deleted,
                'reset_batches' => $resetBatches,
            ]);
        });

        $typeLabel = count($peerTypes) === 2
            ? 'Academic & Employer'
            : ucfirst($peerTypes[0]);

        return redirect()->route('data-reset.index')
            ->with('success', __('admin.data_reset_success', ['type' => $typeLabel]) . ($resetBatches ? __('admin.data_reset_with_batches') : ''));
    }
}
