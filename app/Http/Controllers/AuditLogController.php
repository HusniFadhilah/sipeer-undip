<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('draw')) {
            return $this->datatable($request);
        }

        return view('admin.audit-logs.index');
    }

    private function datatable(Request $request)
    {
        $isSuperAdmin = $request->user()?->isSuperAdmin() ?? false;
        $baseQuery = AuditLog::query()
            ->when($request->filled('action'), fn($query) => $query->where('action', $request->input('action')))
            ->when($request->filled('user_id'), fn($query) => $query->where('user_id', $request->input('user_id')));

        $recordsTotal = (clone $baseQuery)->count();
        $query = clone $baseQuery;
        $search = trim((string) $request->input('search.value', ''));

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('action', 'like', "%{$search}%")
                    ->orWhere('entity_type', 'like', "%{$search}%")
                    ->orWhere('entity_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('user', fn($userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
            });
        }

        $columnOffset = $isSuperAdmin ? 1 : 0;
        foreach ($request->input('columns', []) as $columnIndex => $column) {
            $columnSearch = trim((string) data_get($column, 'search.value', ''));
            if ($columnSearch === '') {
                continue;
            }

            switch ((int) $columnIndex - $columnOffset) {
                case 0:
                    $query->where('created_at', 'like', "%{$columnSearch}%");
                    break;
                case 1:
                    $query->whereHas('user', fn($userQuery) => $userQuery->where('name', 'like', "%{$columnSearch}%"));
                    break;
                case 2:
                    $query->where('action', 'like', "%{$columnSearch}%");
                    break;
                case 3:
                    $query->where(function ($entityQuery) use ($columnSearch) {
                        $entityQuery->where('entity_type', 'like', "%{$columnSearch}%")
                            ->orWhere('entity_id', 'like', "%{$columnSearch}%");
                    });
                    break;
                case 4:
                    $query->where('ip_address', 'like', "%{$columnSearch}%");
                    break;
            }
        }

        $recordsFiltered = (clone $query)->count();
        $orderColumn = (int) $request->input('order.0.column', $columnOffset);
        $orderDirection = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';
        $orderField = match ($orderColumn - $columnOffset) {
            0 => 'created_at',
            1 => 'user',
            2 => 'action',
            3 => 'entity_type',
            4 => 'ip_address',
            default => 'created_at',
        };

        if ($orderField === 'user') {
            $query->orderBy(User::query()->select('name')->whereColumn('users.id', 'audit_logs.user_id'), $orderDirection);
        } else {
            $query->orderBy($orderField, $orderDirection);
        }
        $query->orderByDesc('audit_logs.id');

        $start = max((int) $request->input('start', 0), 0);
        $length = (int) $request->input('length', 25);
        $length = $length > 0 ? min($length, 100) : 25;
        $logs = $query->with('user')->skip($start)->take($length)->get();
        $deleteConfirm = e(__('app.confirm_delete_text'));

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $logs->map(function (AuditLog $log) use ($isSuperAdmin, $deleteConfirm) {
                $row = [];

                if ($isSuperAdmin) {
                    $row[] = '<input type="checkbox" class="row-checkbox rounded border-gray-300 cursor-pointer" data-id="'.(int) $log->id.'">';
                }

                $row[] = '<span class="text-xs text-gray-500">'.e($log->created_at?->format('d/m/Y H:i:s') ?? '-').'</span>';
                $row[] = e($log->user?->name ?? 'System');
                $row[] = '<span class="font-mono text-xs text-sipeer">'.e($log->action).'</span>';
                $row[] = '<span class="text-xs text-gray-500">'.e($log->entity_type ?? '').'#'.e((string) ($log->entity_id ?? '')).'</span>';
                $row[] = '<span class="text-xs font-mono text-gray-400">'.e($log->ip_address ?? '').'</span>';

                if ($isSuperAdmin) {
                    $row[] = '<div class="flex items-center justify-center">'
                        .'<form method="POST" action="'.e(route('audit-logs.destroy', $log)).'" class="inline">'
                        .csrf_field().'<input type="hidden" name="_method" value="DELETE">'
                        .'<button type="button" class="js-audit-delete text-red-500 hover:text-red-700 p-1" title="'.e(__('app.btn_delete')).'" data-confirm-text="'.$deleteConfirm.'">'
                        .'<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>'
                        .'</button></form></div>';
                }

                return $row;
            })->all(),
        ]);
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
