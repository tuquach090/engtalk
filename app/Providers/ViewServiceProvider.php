<?php

namespace App\Providers;

use App\Helpers\SocialMedia;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;
use App\Models\Menu;

class ViewServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        View::composer('*', function ($view) {
            $cacheKey = 'site_global_data_all';

            $globalData = Cache::rememberForever($cacheKey, function () {

                $settings = Setting::all()->pluck('setting_value', 'setting_key');

                $menus = [
                    'desktop' => [],
                    'mobile' => [],
                    'footer1' => [],
                    'footer2' => []
                ];

                $getMenu = function ($menuId) {
                    if (!$menuId) return [];
                    $menu = Menu::with(['items' => function ($q) {
                        $q->orderBy('order', 'asc');
                    }])->find($menuId);
                    return $menu ? $menu : [];
                };

                $menus['desktop'] = $getMenu($settings['menu_header_desktop'] ?? null);
                $menus['mobile']  = $getMenu($settings['menu_header_mobile'] ?? null);
                $menus['footer1'] = $getMenu($settings['menu_footer_1'] ?? null);
                $menus['footer2'] = $getMenu($settings['menu_footer_2'] ?? null);

                $socials = [];
                if (!empty($settings['social_links'])) {
                    $socialsData = json_decode($settings['social_links'], true);
                    if (is_array($socialsData)) {
                        foreach ($socialsData as $key => $social) {
                            $socials[] = [
                                'icon' => SocialMedia::get($key)->icon,
                                'url'  => $social,
                            ];
                        }
                    }
                }
                if (!empty($settings['bank'])) {
                    $settings['bank'] = json_decode($settings['bank'], true);
                }
                return [
                    'menus'    => $menus,
                    'socials'  => $socials,
                    'settings' => $settings,
                ];
            });

            $view->with('globalData', $globalData);
        });
    }
}
