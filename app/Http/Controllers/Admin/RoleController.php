<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $permissions = Permission::get()->groupBy('group_name');
        $query = Role::query();
        $search = $request->input('keyword', '');

        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('desc', 'like', "%{$search}%");
            });
        }
        if ($request->status == 'deleted') {
            $query->onlyTrashed();
        }

        $roles = $query->orderByRaw("CASE WHEN name = 'SUPERADMIN' THEN 0 ELSE 1 END ASC")
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $pagination = $roles->links();

        return view('admin.roles.index', compact('roles', 'pagination', 'permissions', 'search'));
    }


    public function show(Role $role)
    {
        $role->load(['permissions', 'users']);
        $groupedPermissions = $role->permissions->groupBy('group_name')->sortKeys();
        return view('admin.roles.modals.modal-show', compact('role', 'groupedPermissions'));
    }

    public function store(Request $request)
    {
        Role::validation($request);

        $data = $request->only('name', 'desc');
        $role = Role::create($data);

        $role->permissions()->attach($request->input('permission_ids'));
        return redirect()
            ->route('admin.roles')
            ->with('success', 'Thêm vai trò ' . $role->name . ' thành công!');
    }


    public function update(Request $request, Role $role)
    {
        Role::validation($request, $role->id);

        $data = $request->only('name', 'desc');
        $role->update($data);

        $role->permissions()->sync($request->input('permission_ids'));
        return redirect()
            ->route('admin.roles')
            ->with('success', 'Cập nhật vai trò ' . $role->name . ' thành công!');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {

            $count = $role->users()->count();

            return back()->with(
                'error',
                "Không thể xóa vai trò {$role->name}! Hiện đang có {$count} tài khoản sử dụng vai trò này. Vui lòng gỡ bỏ vai trò khỏi các tài khoản đó trước khi xóa."
            );
        }

        $role->delete();

        return back()->with('success', "Đã xóa vai trò {$role->name} thành công!");
    }

    public function restore(Role $role)
    {
        $existsActive = Role::where('name', $role->name)->exists();

        if ($existsActive) {
            return back()->with('error', "Không thể khôi phục! Đã có vai trò tên {$role->name} đang hoạt động.");
        }

        $role->restore();

        return back()->with('success', "Đã khôi phục vai trò {$role->name} thành công!");
    }

    public function forceDelete(Role $role)
    {
        $role->permissions()->detach();
        $role->users()->detach();
        $role->forceDelete();

        return back()->with('success', "Đã xóa vĩnh viễn <b>{$role->name}</b> vai trò!");
    }

    public function createAddUser(Role $role)
    {
        $users = User::whereDoesntHave('roles', function ($q) use ($role) {
            $q->where('roles.id', $role->id);
        })->select('id', 'name', 'email')->where('type', 'admin')->latest()->get();

        return view('admin.roles.modals.modal-add-user', compact('role', 'users'));
    }

    public function storeUser(Request $request, Role $role)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        $role->users()->syncWithoutDetaching($request->user_ids);

        return back()
            ->with('success', "Đã thêm người dùng vào vai trò thành công!")
            ->with('reopen_role_id', $role->id);
    }

    public function revokeUser(Role $role, ?User $user = null)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        $currentUserId = $currentUser->id;
        $requiredPermissionSlug = 'roles.users.revoke';


        $hasBackupPermission = $currentUser->roles()
            ->where('roles.id', '!=', $role->id)
            ->with('permissions')
            ->get()
            ->contains(function ($r) use ($requiredPermissionSlug) {
                return $r->permissions->contains('slug', $requiredPermissionSlug);
            });

        $isSuperAdmin = $currentUser->hasRole('SUPERADMIN');
        $canRemoveSelf = false;

        if ($isSuperAdmin && $role->name === 'Super Admin') {
            $canRemoveSelf = false;
        } elseif ($isSuperAdmin || $hasBackupPermission) {
            $canRemoveSelf = true;
        }

        if ($user) {
            if ($user->id === $currentUserId && !$canRemoveSelf) {
                $errorMsg = ($isSuperAdmin && $role->name === 'Super Admin')
                    ? 'Super Admin không thể tự gỡ quyền quản trị cao nhất!'
                    : 'Bạn không thể tự gỡ role này vì sẽ mất quyền truy cập!';

                return back()->with('error', $errorMsg);
            }

            $msg = "<b>{$user->name}</b>";
            $role->users()->detach($user->id);
        } else {

            $query = $role->users();

            if ($canRemoveSelf) {
                $msg = 'tất cả người dùng (bao gồm cả bạn)';
            } else {
                $msg = 'tất cả người dùng (trừ bạn)';
                $query->where('users.id', '!=', $currentUserId);
            }

            $idsToRemove = $query->pluck('users.id');

            if ($idsToRemove->isNotEmpty()) {
                $role->users()->detach($idsToRemove);
            } else {
                return back()->with('error', 'Không thể thực hiện! Bạn là người duy nhất và bạn không thể tự gỡ quyền này.');
            }
        }

        return back()
            ->with('success', "Đã gỡ bỏ {$msg} khỏi vai trò <b>{$role->name}</b> thành công!")
            ->with('reopen_role_id', $role->id);
    }
}
