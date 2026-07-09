<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    public function datatable(Request $request)
    {
        $draw   = (int) $request->input('draw', 1);
        $start  = max((int) $request->input('start', 0), 0);
        $length = (int) $request->input('length', 10);
        $length = $length > 0 ? min($length, 100) : 10;
        $search = trim((string) $request->input('search.value', ''));
        $orderCol = (int) $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';

        $total = User::count();
        $query = User::query();

        if ($search !== '') {
            $query->where(fn($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('role', 'like', "%{$search}%")
                ->orWhereHas('faculty', fn($f) => $f->where('code', 'like', "%{$search}%")));
        }

        foreach ($request->input('columns', []) as $i => $col) {
            $v = trim((string) data_get($col, 'search.value', ''));
            if ($v === '') continue;
            if ($i === 0) $query->where('name', 'like', "%{$v}%");
            elseif ($i === 1) $query->where('username', 'like', "%{$v}%");
            elseif ($i === 2) $query->where('email', 'like', "%{$v}%");
            elseif ($i === 3) $query->where('role', 'like', "%{$v}%");
            elseif ($i === 4) $query->whereHas('faculty', fn($f) => $f->where('code', 'like', "%{$v}%"));
            elseif ($i === 5) {
                $lo = strtolower($v);
                if (str_contains($lo, 'aktif') || str_contains($lo, 'active')) $query->where('is_active', true);
                elseif (str_contains($lo, 'tidak') || str_contains($lo, 'inact')) $query->where('is_active', false);
            }
        }

        $filtered = $query->count();

        $colMap = ['name', 'username', 'email', 'role', null, 'is_active', 'last_login_at'];
        if ($orderCol === 4) {
            $query->orderBy(
                Faculty::select('code')->whereColumn('faculties.id', 'users.faculty_id'),
                $orderDir
            );
        } elseif (isset($colMap[$orderCol]) && $colMap[$orderCol]) {
            $query->orderBy($colMap[$orderCol], $orderDir);
        } else {
            $query->orderBy('name');
        }

        $records = $query->with('faculty')->skip($start)->take($length)->get();
        $active   = __('app.active');
        $inactive = __('app.inactive');
        $edit     = __('app.btn_edit');
        $delete   = __('app.btn_delete');

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data' => $records->map(function ($u) use ($active, $inactive, $edit, $delete) {
                return [
                    '<span class="font-medium">'.e($u->name).'</span>',
                    '<span class="font-mono text-gray-500">'.e($u->username).'</span>',
                    e($u->email),
                    '<span class="badge-submitted">'.e(ucfirst(str_replace('_', ' ', $u->role))).'</span>',
                    e($u->faculty?->code),
                    $u->is_active
                        ? '<span class="badge-validated">'.$active.'</span>'
                        : '<span class="badge-need_revision">'.$inactive.'</span>',
                    '<span class="text-gray-400 text-xs">'.e($u->last_login_at?->format('d/m/Y H:i') ?? '-').'</span>',
                    '<div class="flex items-center justify-center gap-2">'
                        .'<a href="'.route('users.edit', $u).'" class="text-blue-500 hover:text-blue-700 text-xs font-medium">'.$edit.'</a>'
                        .'<form method="POST" action="'.route('users.destroy', $u).'">'.csrf_field()
                        .'<input type="hidden" name="_method" value="DELETE">'
                        .'<button type="button" onclick="swalDelete(this.closest(\'form\'), '.e(json_encode(__('admin.user_delete_confirm'))).')" '
                        .'class="text-red-500 hover:text-red-700 text-xs font-medium">'.$delete.'</button>'
                        .'</form></div>',
                ];
            })->all(),
        ]);
    }

    public function create()
    {
        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:50|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:super_admin,admin,faculty',
            'faculty_id' => 'required_if:role,faculty|nullable|exists:faculties,id',
            'is_active' => 'boolean',
            'password_update_prompt_enabled' => 'boolean',
        ]);

        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }
        $data['password_update_prompt_enabled'] = $request->boolean('password_update_prompt_enabled', true);
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        AuditLogService::log('create_user', 'User', $user->id, ['email' => $user->email]);

        return redirect()->route('users.index')->with('success', __('admin.user_created'));
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $faculties = Faculty::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'faculties'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();
        if (!$currentUser->isSuperAdmin() && $user->role === 'super_admin') {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:50|unique:users,username,'.$user->id,
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:super_admin,admin,faculty',
            'faculty_id' => 'required_if:role,faculty|nullable|exists:faculties,id',
            'is_active' => 'boolean',
            'password_update_prompt_enabled' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        if ($currentUser->isSuperAdmin()) {
            $data['password_update_prompt_enabled'] = $request->boolean('password_update_prompt_enabled');
            $data['password_update_prompt_dismissed_at'] = $data['password_update_prompt_enabled']
                ? null
                : $user->password_update_prompt_dismissed_at;
        } else {
            unset($data['password_update_prompt_enabled']);
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
            $data['password_changed_at'] = now();
        } else {
            unset($data['password']);
        }

        $user->update($data);
        AuditLogService::log('update_user', 'User', $user->id, ['email' => $user->email]);

        return redirect()->route('users.index')->with('success', __('admin.user_updated'));
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', __('admin.user_cannot_delete_self'));
        }

        AuditLogService::log('delete_user', 'User', $user->id, ['email' => $user->email]);
        $user->delete();

        return redirect()->route('users.index')->with('success', __('admin.user_deleted'));
    }
}
