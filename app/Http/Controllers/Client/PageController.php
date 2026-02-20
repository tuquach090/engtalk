<?php

namespace App\Http\Controllers\Client;

use App\Helpers\ShortcodeHelper;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    public function index(string $slug)
    {
        $page = Page::publish()->where('slug', $slug)->firstOrFail();
        $content = ShortcodeHelper::parse($page->content, $page);
        $template = "layouts." . $page->template;
        $page->logView();
        return view('client.pages.index', compact('content', 'template', 'page'));
    }

    public function store(Request $request, string $slug)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                'numeric',
                'digits:10', // Bắt buộc phải 10 số
                'starts_with:0', // Bắt buộc bắt đầu bằng số 0
                'unique:leads,phone'
            ],
        ], [
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.unique' => 'Số điện thoại này đã được đăng ký.',
            'phone.digits' => 'Số điện thoại phải bao gồm 10 chữ số.',
            'phone.starts_with' => 'Số điện thoại phải bắt đầu bằng số 0.',
        ]);

        $metaData = $request->except(['_token', 'name', 'phone', 'slug']);
        Lead::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'slug' => $slug,
            'meta_data' => $metaData,
        ]);

        return back()->with('success', 'Đã gửi thông tin thành công!');
    }
}
