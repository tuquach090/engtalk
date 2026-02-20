<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Str;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Permission::query();
        $search = $request->input('search', '');
        $groupFilter = $request->input('group_name', '');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('desc', 'like', "%{$search}%")
                    ->orWhere('group_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('group_name')) {
            $query->where('group_name', $request->group_name);
        }
        $groups = Permission::select('group_name')->distinct()->pluck('group_name');

        $rawData = $query->with('roles')
            ->orderBy('group_name', 'asc')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $pagination = $rawData->links();
        $permissions = [];

        foreach ($rawData as $item) {
            $permissions[] = [
                'data' => $item,
                'json_data' => json_encode([
                    'id' => $item->id,
                    'name' => $item->name,
                    'desc' => $item->desc,
                    'slug' => $item->slug,
                    'group_name' => $item->group_name
                ]),
                'edit_router' => route('admin.permissions.update', ['permission' => $item->id]),
                'delete_router' => route('admin.permissions.destroy', ['permission' => $item->id]),
            ];
        }

        return view('admin.permissions.index', compact('permissions', 'pagination', 'search', 'groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Permission::validation($request);

        $data = $request->only(['name', 'desc', 'slug', 'group_name']);
        $data['group_name'] = Str::lower($request->input('group_name'));
        Permission::create($data);

        return back()->with('success', 'Tạo mới Permission thành công!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        Permission::validation($request, $permission->id);

        $data = $request->only(['name', 'desc', 'slug', 'group_name']);
        $data['group_name'] = Str::lower($request->input('group_name'));
        $permission->update($data);

        return back()->with('success', "Cập nhật permission {$permission->name} thành công!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        // Kiểm tra nếu có role đang sử dụng
        if ($permission->roles()->exists()) {
            $roleNames = $permission->roles->pluck('name')->implode(', ');

            return back()->with('error', "Không thể xóa quyền {$permission->name} vì nó đang được sử dụng bởi các vai trò: <b>{$roleNames}</b>. Vui lòng gỡ quyền này khỏi các Vai trò trước!");
        }

        $permission->delete();

        return back()->with('success', 'Đã xóa quyền ' . $permission->name . ' thành công!');
    }

    public function updateGroupName()
    {
        $permissions = Permission::all();
        foreach ($permissions as $p) {
            $p->group_name = Str::lower($p->group_name);
            $p->update();
        }
    }
}
