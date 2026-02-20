<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminRequest;
use App\Models\Admin;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdministratorController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::latest()->get();
        $query = Admin::query()->with('roles');

        $totalAdmin = $query->clone()->withTrashed()->count();
        $totalAdminActive = $query->clone()->active()->count();
        $totalSuperAdmin = $query->clone()
            ->whereHas('roles', function ($q) {
                $q->where('name', 'SUPERADMIN');
            })
            ->count();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }
        if ($request->filled('role')) {
            $roleId = $request->role;
            $query->whereHas('roles', function ($q) use ($roleId) {
                $q->where('roles.id', $roleId);
            });
        }

        if ($request->filled('status') && !empty($request->input('status'))) {
            if ($request->status == 'active') {
                $query->active();
            } elseif ($request->status == 'inactive') {
                $query->inactive();
            } elseif ($request->status == 'soft_delete') {
                $query->whereNotNull('deleted_at')->withTrashed();
            }
        }

        if ($request->filled('date_from') || $request->filled('date_to')) {

            // Lọc từ ngày
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            // Lọc đến ngày
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
        }


        $administrators = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $pagination = $administrators->links();

        return view('admin.administrators.index', compact('administrators', 'roles', 'pagination', 'totalAdmin', 'totalAdminActive', 'totalSuperAdmin'));
    }

    public function store(StoreAdminRequest $request)
    {
        $emailVerifiedAt = (int)$request->input('status') == 1 ? now() : null;

        $data = $request->only(['name', 'email']);
        $data['password'] = Hash::make($request->input('password'));
        $data['email_verified_at'] = $emailVerifiedAt;
        $data['type'] = 'admin';

        $admin = Admin::create($data);
        $admin->roles()->sync($request->input('role_ids', []));

        return back()->with('success', 'Đã thêm nhân viên mới thành công!');
    }

    // Sửa: Type Hint Admin
    public function update(StoreAdminRequest $request, Admin $admin)
    {

        $data = $request->only(['name', 'email', 'status']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ((int)$request->input('status') == 1) {
            // Nếu chọn Active: Chỉ set now() nếu tài khoản CHƯA verify
            // Nếu đã verify rồi thì không làm gì
            if (is_null($admin->email_verified_at)) {
                $data['email_verified_at'] = now();
            }
        } else {
            $data['email_verified_at'] = null;
        }

        $admin->update($data);

        $admin->roles()->sync($request->input('role_ids', []));

        return back()->with('success', "Cập nhật thông tin {$admin->name} thành công");
    }

    public function destroy(Admin $admin)
    {
        if ($admin->hasRole('SUPERADMIN')) return back()->with('error', 'Bạn không thể xóa người dùng có vài trò SUPERADMIN!');
        if (Auth::id() == $admin->id) return back()->with('error', 'Bạn không thể tự xóa chính mình khỏi hệ thống!');
        $admin->delete();
        return back()->with('success', "Đã xóa thành công người dùng {$admin->name} !");
    }


    public function restore(Admin $admin)
    {

        if (!$admin) {
            return back()->with('error', 'Không tìm thấy tài khoản cần khôi phục hoặc tài khoản chưa bị xóa.');
        }

        $conflictingUser = User::where('email', $admin->email)->where('id', '!=', $admin->id)->first();

        if ($conflictingUser) {
            $currentOwnerName = $conflictingUser->name;
            $currentOwnerRole = $conflictingUser->type;

            $errorMessage = "Không thể khôi phục! <br> Email [{$admin->email}] hiện đang được sử dụng bởi tài khoản {$currentOwnerRole}: \"{$currentOwnerName}\".";

            return back()->with('error', $errorMessage);
        }

        $admin->restore();

        return back()->with('success', "Đã khôi phục thành công tài khoản cho nhân viên: {$admin->name}");
    }

    public function forceDelete(Admin $admin)
    {
        if (!$admin) return back()->with('error', 'Không tìm thấy tài khoản.');

        $admin->roles()->detach();
        $admin->forceDelete();
        return back()->with('success', "Đã xóa vĩnh viễn <b>{$admin->name}</b> vai trò!");
    }
}
