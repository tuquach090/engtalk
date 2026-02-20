<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\BankHelper;
use App\Helpers\SocialMedia;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::query()
            ->pluck('setting_value', 'setting_key')
            ->all();
        $menus = Menu::all();
        $supportedSocials = SocialMedia::socials();
        $currentSocialLinks = isset($settings['social_links']) ? json_decode($settings['social_links'], true) : [];
        $banks = BankHelper::banks();
        return view('admin.settings.index', compact('settings', 'menus', 'supportedSocials', 'currentSocialLinks', 'banks'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach ($request->all() as $key => $value) {
            if (in_array($key, ['social_links', 'bank'])) {
                $rules[$key] = 'nullable|array';
                $rules[$key . '.*'] = 'nullable|string|max:255';
            } elseif (in_array($key, ['_token', '_method', 'submit_btn'])) {
                continue;
            } else {
                $rules[$key] = 'nullable|string|max:65535';
            }
        }

        $request->validate($rules);

        $data = $request->except(['_token', '_method', 'submit_btn']);


        if (!$request->has('maintenance_mode')) {
            $data['maintenance_mode'] = null;
        }

        foreach ($data as $key => $value) {
            $valueToStore = $value;
            if (in_array($key, ['social_links', 'bank'])) {
                if (is_array($value)) {
                    $cleanLinks = array_filter($value, function ($v) {
                        return !empty($v);
                    });
                    $valueToStore = json_encode($cleanLinks);
                } else {
                    $valueToStore = null;
                }
            }

            if ($key !== 'social_links' && is_null($valueToStore)) {
                $valueToStore = '';
            }
            Setting::updateOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => $valueToStore,
                    'updated_by'    => Auth::id()
                ]
            );
        }
        Cache::forget('site_global_data_all');
        return back()->with('success', 'Đã cập nhật tất cả cấu hình!');
    }
}
