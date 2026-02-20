<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MenuHelper;
use App\Helpers\RouteHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('items')->latest()->paginate(10);
        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        $routes = RouteHelper::getSystemRoutes();
        $menuHelper = MenuHelper::class;
        return view('admin.menus.create', compact('routes', 'menuHelper'));
    }

    public function store(StoreMenuRequest $request)
    {
        $menuData = $request->only(['name', 'description']);
        $menu = Menu::create($menuData);
        $menu_items = $request->input('menu_items', []);
        $dataMenuItems = MenuHelper::formatMenuItems($menu_items);
        $menu->items()->createMany($dataMenuItems);
        return redirect()->route('admin.menus')->with('success', 'Tạo menu thành công.');
    }

    public function edit(Menu $menu)
    {
        $routes = RouteHelper::getSystemRoutes();
        return view('admin.menus.edit', compact('routes', 'menu'));
    }
    public function update(StoreMenuRequest $request, Menu $menu)
    {
        $menuData = $request->only(['name', 'description']);
        $menu->update($menuData);
        $menu_items = $request->input('menu_items', []);
        $dataMenuItems = MenuHelper::formatMenuItems($menu_items);
        $menu->items()->delete();
        if (!empty($dataMenuItems)) {
            $menu->items()->createMany($dataMenuItems);
        }

        $checkMenuOnSetting = Setting::whereIn('setting_key', [
            'menu_header_desktop',
            'menu_header_mobile',
            'menu_footer_1',
            'menu_footer_2',
        ])->where('setting_value', $menu->id)->count();
        if ($checkMenuOnSetting > 0) {
            Cache::forget('site_global_data_all');
        }

        return redirect()->route('admin.menus')->with('success', 'Cập nhật menu thành công.');
    }

    public function destroy(Menu $menu)
    {
        $locationsToCheck = [
            'menu_header_desktop' => 'Header Desktop',
            'menu_header_mobile'  => 'Header Mobile',
            'menu_footer_1'       => 'Footer Cột 1',
            'menu_footer_2'       => 'Footer Cột 2',
        ];

        $activeUsages = Setting::whereIn('setting_key', array_keys($locationsToCheck))
            ->where('setting_value', $menu->id)
            ->get();

        // Nếu tìm thấy kết quả -> CHẶN XÓA
        if ($activeUsages->count() > 0) {
            // Lấy ra tên các vị trí đang sử dụng để thông báo cho user biết
            $locationNames = $activeUsages->map(function ($setting) use ($locationsToCheck) {
                return $locationsToCheck[$setting->setting_key] ?? $setting->setting_key;
            })->implode(', ');

            return redirect()->back()->with('error', "Không thể xóa! Menu này đang được sử dụng tại vị trí: <strong>{$locationNames}</strong>. Vui lòng gỡ bỏ hoặc thay thế trong phần Cấu hình trước khi xóa.");
        }

        $menu->items()->delete();
        $menu->delete();
        return redirect()->route('admin.menus')->with('success', 'Xóa menu thành công.');
    }
}
