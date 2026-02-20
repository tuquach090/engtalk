@extends('layouts.admin')

@section('title', 'Cài đặt chung')

@section('content')
    <div x-data="{ activeTab: 'general' }">

        <div class="mb-8">
            <h2 class="text-2xl font-black text-gray-800">Cài đặt chung</h2>
            <p class="text-gray-500 text-sm mt-1">Quản lý liên hệ, mã theo dõi và chế độ bảo trì.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
                    <nav class="flex flex-col p-2 gap-1">
                        <button @click="activeTab = 'general'"
                            :class="activeTab === 'general' ? 'bg-blue-50 text-blue-600 font-bold' :
                                'text-gray-600 hover:bg-gray-50'"
                            class="text-left px-4 py-3 rounded-xl text-sm transition flex items-center gap-3">
                            <i class="fa-solid fa-address-card w-5 text-center"></i> Liên hệ & Tracking
                        </button>
                        <button @click="activeTab = 'bank'"
                            :class="activeTab === 'bank' ? 'bg-blue-50 text-blue-600 font-bold' :
                                'text-gray-600 hover:bg-gray-50'"
                            class="text-left px-4 py-3 rounded-xl text-sm transition flex items-center gap-3">
                            <i class="fa-solid fa-building-columns w-5 text-center"></i> Tài khoản ngân hàng
                        </button>
                        <button @click="activeTab = 'menus'"
                            :class="activeTab === 'menus' ? 'bg-blue-50 text-blue-600 font-bold' :
                                'text-gray-600 hover:bg-gray-50'"
                            class="text-left px-4 py-3 rounded-xl text-sm transition flex items-center gap-3">
                            <i class="fa-solid fa-bars w-5 text-center"></i> Quản lý Menu
                        </button>
                        <button @click="activeTab = 'social'"
                            :class="activeTab === 'social' ? 'bg-blue-50 text-blue-600 font-bold' :
                                'text-gray-600 hover:bg-gray-50'"
                            class="text-left px-4 py-3 rounded-xl text-sm transition flex items-center gap-3">
                            <i class="fa-solid fa-share-nodes w-5 text-center"></i> Mạng xã hội
                        </button>
                        <button @click="activeTab = 'seo'"
                            :class="activeTab === 'seo' ? 'bg-blue-50 text-blue-600 font-bold' :
                                'text-gray-600 hover:bg-gray-50'"
                            class="text-left px-4 py-3 rounded-xl text-sm transition flex items-center gap-3">
                            <i class="fa-brands fa-google w-5 text-center"></i> SEO Mặc định
                        </button>
                        <button @click="activeTab = 'maintenance'"
                            :class="activeTab === 'maintenance' ? 'bg-blue-50 text-blue-600 font-bold' :
                                'text-gray-600 hover:bg-gray-50'"
                            class="text-left px-4 py-3 rounded-xl text-sm transition flex items-center gap-3">
                            <i class="fa-solid fa-tools w-5 text-center"></i> Chế độ bảo trì
                        </button>
                    </nav>
                </div>
            </div>

            <div class="lg:col-span-3">
                {{-- Form submit về route update settings --}}
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf

                    <div x-show="activeTab === 'general'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2" class="space-y-6">

                        {{-- Phần 1: Thông tin liên hệ (Giữ lại) --}}
                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
                                <i class="fa-solid fa-address-book text-green-500"></i> Thông tin Liên hệ
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Hotline</label>
                                    <input type="text" name="hotline" value="{{ $settings['hotline'] ?? '' }}"
                                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-800 focus:ring-2 focus:ring-green-100 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Email hỗ trợ</label>
                                    <input type="email" name="email" value="{{ $settings['email'] ?? '' }}"
                                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-800 focus:ring-2 focus:ring-green-100 outline-none">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Địa chỉ văn phòng</label>
                                    <input type="text" name="address" value="{{ $settings['address'] ?? '' }}"
                                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-800 focus:ring-2 focus:ring-green-100 outline-none">
                                </div>
                            </div>
                        </div>

                        {{-- Phần 2: [NEW] Mã Tích hợp & Tracking (Thay cho Logo/Name) --}}
                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
                                <i class="fa-solid fa-code text-indigo-500"></i> Mã Tích hợp (Tracking Scripts)
                            </h3>
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Google Analytics ID
                                        (G-XXXXX)</label>
                                    <input type="text" name="google_analytics_id"
                                        value="{{ $settings['google_analytics_id'] ?? '' }}" placeholder="G-ABC123456"
                                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-mono text-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Facebook Pixel ID</label>
                                    <input type="text" name="facebook_pixel_id"
                                        value="{{ $settings['facebook_pixel_id'] ?? '' }}" placeholder="1234567890"
                                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-mono text-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Script Header tùy chỉnh
                                        (JS/CSS)</label>
                                    <textarea name="custom_header_script" rows="4" placeholder="<script>
                                        ...
                                    </script>"
                                        class="w-full px-4 py-3 bg-gray-900 border-none rounded-xl text-xs font-mono text-green-400 focus:ring-2 focus:ring-indigo-100 outline-none">{{ $settings['custom_header_script'] ?? '' }}</textarea>
                                    <p class="text-[10px] text-gray-400 mt-1">Mã sẽ được chèn vào trước thẻ &lt;/head&gt;.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="activeTab === 'bank'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2" class="space-y-6" x-cloak>

                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
                                <i class="fa-solid fa-building-columns text-blue-500"></i> Cấu hình Chuyển khoản
                            </h3>

                            @php
                                $bankData = isset($settings['bank']) ? json_decode($settings['bank'], true) : [];
                            @endphp

                            <div class="space-y-8">

                                {{-- SECTION 1: THÔNG TIN TÀI KHOẢN --}}
                                <div>
                                    <h4
                                        class="text-sm font-black text-gray-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-blue-500"></span> Thông tin Thụ hưởng
                                    </h4>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                        {{-- 1. CHỌN NGÂN HÀNG (BIN) --}}
                                        <div>
                                            <label
                                                class="block text-xs font-bold text-gray-500 mb-1 flex items-center gap-2">
                                                <i class="fa-solid fa-bank text-blue-600"></i> Ngân hàng
                                            </label>
                                            <div class="relative">
                                                <select name="bank[code]"
                                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-100 outline-none appearance-none cursor-pointer">
                                                    <option value="">-- Chọn Ngân hàng --</option>
                                                    {{-- Danh sách ngân hàng phổ biến (Có thể load từ Config hoặc DB) --}}
                                                    @foreach ($banks as $bank)
                                                        <option value="{{ $bank->code }}"
                                                            {{ ($bankData['code'] ?? '') == $bank->code ? 'selected' : '' }}>
                                                            {{ $bank->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <i
                                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                            </div>
                                        </div>

                                        {{-- 2. SỐ TÀI KHOẢN --}}
                                        <div>
                                            <label
                                                class="block text-xs font-bold text-gray-500 mb-1 flex items-center gap-2">
                                                <i class="fa-solid fa-credit-card text-purple-600"></i> Số tài khoản
                                            </label>
                                            <div class="relative">
                                                <input type="text" name="bank[account_no]"
                                                    value="{{ $bankData['account_no'] ?? '' }}"
                                                    placeholder="VD: 033333333"
                                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-purple-100 outline-none placeholder-gray-300">
                                            </div>
                                        </div>

                                        {{-- 3. TÊN CHỦ TÀI KHOẢN (Full width) --}}
                                        <div class="md:col-span-2">
                                            <label
                                                class="block text-xs font-bold text-gray-500 mb-1 flex items-center gap-2">
                                                <i class="fa-solid fa-user-tag text-green-600"></i> Tên chủ tài khoản (Viết
                                                hoa không dấu)
                                            </label>
                                            <div class="relative">
                                                <input type="text" name="bank[account_name]"
                                                    value="{{ $bankData['account_name'] ?? '' }}"
                                                    placeholder="VD: NGUYEN VAN A"
                                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-green-100 outline-none placeholder-gray-300 uppercase">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="border-t border-gray-100"></div>



                            </div>
                        </div>
                    </div>

                    <div x-show="activeTab === 'menus'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2" class="space-y-6" x-cloak>

                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
                                <i class="fa-solid fa-sitemap text-blue-500"></i> Cấu hình Vị trí Menu
                            </h3>

                            <div class="space-y-8">
                                <div>
                                    <h4
                                        class="text-sm font-black text-gray-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-blue-500"></span> Khu vực Header
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label
                                                class="block text-xs font-bold text-gray-500 mb-1 flex items-center gap-2">
                                                <i class="fa-solid fa-desktop text-blue-600"></i> Header Desktop
                                            </label>
                                            <div class="relative">
                                                <select name="menu_header_desktop"
                                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-100 outline-none appearance-none cursor-pointer">
                                                    <option value="">-- Chọn Menu --</option>
                                                    @foreach ($menus as $menu)
                                                        <option value="{{ $menu->id }}"
                                                            {{ ($settings['menu_header_desktop'] ?? '') == $menu->id ? 'selected' : '' }}>
                                                            {{ $menu->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <i
                                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-xs font-bold text-gray-500 mb-1 flex items-center gap-2">
                                                <i class="fa-solid fa-mobile-screen text-purple-600"></i> Header Mobile
                                            </label>
                                            <div class="relative">
                                                <select name="menu_header_mobile"
                                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-purple-100 outline-none appearance-none cursor-pointer">
                                                    <option value="">-- Chọn Menu --</option>
                                                    @foreach ($menus as $menu)
                                                        <option value="{{ $menu->id }}"
                                                            {{ ($settings['menu_header_mobile'] ?? '') == $menu->id ? 'selected' : '' }}>
                                                            {{ $menu->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <i
                                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-gray-100"></div>

                                <div>
                                    <h4
                                        class="text-sm font-black text-gray-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-orange-500"></span> Khu vực Footer
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label
                                                class="block text-xs font-bold text-gray-500 mb-1 flex items-center gap-2">
                                                <i class="fa-solid fa-list-ol text-orange-600"></i> Footer Menu - Cột 1
                                            </label>
                                            <div class="relative">
                                                <select name="menu_footer_1"
                                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-orange-100 outline-none appearance-none cursor-pointer">
                                                    <option value="">-- Chọn Menu --</option>
                                                    @foreach ($menus as $menu)
                                                        <option value="{{ $menu->id }}"
                                                            {{ ($settings['menu_footer_1'] ?? '') == $menu->id ? 'selected' : '' }}>
                                                            {{ $menu->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <i
                                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-xs font-bold text-gray-500 mb-1 flex items-center gap-2">
                                                <i class="fa-solid fa-list-ol text-green-600"></i> Footer Menu - Cột 2
                                            </label>
                                            <div class="relative">
                                                <select name="menu_footer_2"
                                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-green-100 outline-none appearance-none cursor-pointer">
                                                    <option value="">-- Chọn Menu --</option>
                                                    @foreach ($menus as $menu)
                                                        <option value="{{ $menu->id }}"
                                                            {{ ($settings['menu_footer_2'] ?? '') == $menu->id ? 'selected' : '' }}>
                                                            {{ $menu->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <i
                                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="activeTab === 'social'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2" class="space-y-6" x-cloak
                        x-data="{
                            // Danh sách các social platform được hỗ trợ (từ PHP helper)
                            supportedSocials: {{ json_encode($supportedSocials) }},
                        
                            // Danh sách các link hiện có (từ DB)
                            socialLinks: {{ json_encode($currentSocialLinks ?? []) }},
                        
                            // Platform đang được chọn trong dropdown
                            selectedPlatform: '',
                        
                            // Hàm thêm social link mới
                            addSocial() {
                                if (!this.selectedPlatform) return;
                        
                                // Kiểm tra xem đã tồn tại chưa
                                if (this.socialLinks.hasOwnProperty(this.selectedPlatform)) {
                                    alert('Mạng xã hội này đã được thêm!');
                                    return;
                                }
                        
                                // Thêm vào danh sách socialLinks (reactive)
                                // Cần tạo object mới để Alpine nhận diện thay đổi
                                this.socialLinks = { ...this.socialLinks, [this.selectedPlatform]: '' };
                        
                                // Reset dropdown
                                this.selectedPlatform = '';
                            },
                        
                            // Hàm xóa social link
                            removeSocial(key) {
                                let newLinks = { ...this.socialLinks };
                                delete newLinks[key];
                                this.socialLinks = newLinks;
                            },
                        
                            // Helper để lấy thông tin platform (icon, name, color...)
                            getPlatformInfo(key) {
                                return this.supportedSocials.find(p => p.id === key) || {};
                            }
                        }">

                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
                                <i class="fa-solid fa-globe text-purple-500"></i> Liên kết Mạng xã hội
                            </h3>

                            <div class="mb-8 p-4 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                <label class="block text-xs font-bold text-gray-500 mb-2">Thêm mạng xã hội mới</label>
                                <div class="flex gap-3">
                                    <div class="relative w-full">
                                        <select x-model="selectedPlatform"
                                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-100 outline-none appearance-none">
                                            <option value="">-- Chọn nền tảng --</option>

                                            <template x-for="platform in supportedSocials" :key="platform.id">
                                                <option :value="platform.id"
                                                    x-show="!socialLinks.hasOwnProperty(platform.id)"
                                                    x-text="platform.name">
                                                </option>
                                            </template>
                                        </select>
                                        <div
                                            class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                            <i class="fa-solid fa-chevron-down text-xs"></i>
                                        </div>
                                    </div>

                                    <button type="button" @click="addSocial()" :disabled="!selectedPlatform"
                                        class="px-5 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap">
                                        <i class="fa-solid fa-plus mr-2"></i> Thêm
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-5">
                                <template x-for="(value, key) in socialLinks" :key="key">
                                    <div class="group relative bg-white p-1 rounded-xl transition-all duration-200">

                                        <div class="flex items-end gap-3">
                                            <div class="w-full">
                                                <label
                                                    class="block text-xs font-bold text-gray-500 mb-1 flex items-center gap-2">
                                                    <i :class="getPlatformInfo(key).icon"
                                                        :style="'color: ' + getPlatformInfo(key).color"></i>
                                                    <span x-text="getPlatformInfo(key).name"></span>
                                                </label>

                                                <div class="relative">
                                                    <input type="url" :name="'social_links[' + key + ']'"
                                                        x-model="socialLinks[key]"
                                                        :placeholder="getPlatformInfo(key).placeholder"
                                                        class="w-full pl-4 pr-12 py-3 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:bg-white transition-all outline-none"
                                                        :class="'focus:ring-[' + getPlatformInfo(key).color + ']/20'">
                                                </div>
                                            </div>

                                            <button type="button" @click="removeSocial(key)"
                                                class="mb-[5px] p-2.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Xóa liên kết này">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <div x-show="Object.keys(socialLinks).length === 0"
                                    class="text-center py-8 text-gray-400 text-sm italic">
                                    Chưa có liên kết mạng xã hội nào được thêm.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="activeTab === 'seo'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2" class="space-y-6" x-cloak>
                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
                                <i class="fa-brands fa-google text-orange-500"></i> SEO Trang chủ
                            </h3>
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Meta Title</label>
                                    <input type="text" name="meta_title_home"
                                        value="{{ $settings['meta_title_home'] ?? '' }}"
                                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-orange-100 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Meta Description</label>
                                    <textarea name="meta_desc_home" rows="3"
                                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-orange-100 outline-none resize-none">{{ $settings['meta_desc_home'] ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Meta Keyword</label>
                                    <textarea name="meta_keyword_home" rows="3"
                                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-orange-100 outline-none resize-none">{{ $settings['meta_keyword_home'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="activeTab === 'maintenance'" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2" class="space-y-6" x-cloak>
                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
                                <i class="fa-solid fa-triangle-exclamation text-red-500"></i> Chế độ Bảo trì
                            </h3>

                            {{-- Checkbox Toggle --}}
                            <div class="flex items-center justify-between p-4 bg-red-50 rounded-2xl border border-red-100">
                                <div>
                                    <p class="font-bold text-red-800 text-sm">Bật chế độ bảo trì</p>
                                    <p class="text-xs text-red-600 mt-1">Khi bật, khách hàng truy cập sẽ bị chặn.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    {{-- Nếu DB trả về 'on' hoặc 1 thì checked --}}
                                    <input type="checkbox" name="maintenance_mode" class="sr-only peer"
                                        {{ ($settings['maintenance_mode'] ?? '') == 'on' ? 'checked' : '' }}>
                                    <div
                                        class="w-11 h-6 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600">
                                    </div>
                                </label>
                            </div>

                            <div class="mt-6">
                                <label class="block text-xs font-bold text-gray-500 mb-1">Thông báo hiển thị</label>
                                <textarea name="maintenance_message" rows="3"
                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-red-100 outline-none resize-none">{{ $settings['maintenance_message'] ?? 'Hệ thống đang bảo trì. Vui lòng quay lại sau.' }}</textarea>
                            </div>
                            {{-- [NEW] Cho phép Admin truy cập --}}
                            <div class="mt-4 p-4 bg-blue-50 rounded-xl border border-blue-100 flex items-start gap-3">
                                <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
                                <p class="text-xs text-blue-700"><strong>Lưu ý:</strong> Tài khoản Admin vẫn có thể truy
                                    cập website bình thường để kiểm tra khi đang bật chế độ này.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit"
                            class="px-8 py-3 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95 flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Lưu cấu hình
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
