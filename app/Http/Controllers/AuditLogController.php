<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::with('user')
            ->when($request->action, fn($q) => $q->where('action', $request->action))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->orderByDesc('created_at')
            ->get();

        return view('admin.audit-logs.index', compact('logs'));
    }

    public function destroy(AuditLog $auditLog)
    {
        $auditLog->delete();

        return redirect()->route('audit-logs.index')->with('success', __('admin.audit_log_deleted'));
    }

    public function bulkDestroy(Request $request)
    {
        $ids = collect($request->input('ids', []))->filter()->map(fn($id) => (int) $id)->unique()->values();
        if ($ids->isEmpty()) {
            return redirect()->route('audit-logs.index')->with('error', __('admin.select_at_least_one'));
        }

        AuditLog::whereIn('id', $ids)->delete();

        return redirect()->route('audit-logs.index')->with('success', __('admin.audit_log_bulk_deleted', ['count' => $ids->count()]));
    }
}
