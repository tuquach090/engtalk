    <!-- MODAL CREATE / EDIT -->
    <div x-show="isModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center px-4" x-cloak>

        <!-- Backdrop -->
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="isModalOpen = false" x-show="isModalOpen"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

        <!-- Modal Content -->
        <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl relative z-10 flex flex-col max-h-[85vh] min-h-[600px] overflow-hidden"
            x-show="isModalOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4">

            <!-- Header -->
            <div
                class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-white sticky top-0 z-20">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Thêm vào Menu</h3>
                    <p class="text-sm text-gray-500 mt-1">Chọn loại liên kết bạn muốn thêm vào menu hiển thị.</p>
                </div>
                <button type="button" @click="isModalOpen = false"
                    class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 text-gray-500 hover:bg-red-50 hover:text-red-600 transition flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Body -->
            <form action="" id="submit-link-menu" @submit.prevent="submitLinkMenu">
                <div class="flex flex-1 overflow-hidden h-[500px]">
                    <div
                        class="w-1/4 bg-gray-50 border-r border-gray-200 overflow-y-auto p-2 space-y-1 custom-scrollbar">
                        @foreach ($routes as $key => $tab)
                            <button type="button" @click="activeTab = '{{ $key }}'"
                                :class="activeTab === '{{ $key }}'
                                    ?
                                    'bg-white text-blue-700 font-bold shadow-sm ring-1 ring-gray-200 border-l-4 border-blue-600' :
                                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900 border-l-4 border-transparent'"
                                class="w-full text-left px-4 py-3 rounded-r-lg text-sm transition-all duration-200 flex items-center justify-between group relative">

                                <span class="truncate pr-2">{{ $key }}</span>

                                <i class="fa-solid fa-chevron-right text-[10px] transition-transform duration-300"
                                    :class="activeTab === '{{ $key }}' ? 'translate-x-0 opacity-100 text-blue-500' :
                                        '-translate-x-2 opacity-0'"></i>
                            </button>
                        @endforeach
                        <button type="button" @click="activeTab = 'custom'"
                            :class="activeTab === 'custom'
                                ?
                                'bg-white text-blue-700 font-bold shadow-sm ring-1 ring-gray-200 border-l-4 border-blue-600' :
                                'text-gray-600 hover:bg-gray-100 hover:text-gray-900 border-l-4 border-transparent'"
                            class="w-full text-left px-4 py-3 rounded-r-lg text-sm transition-all duration-200 flex items-center justify-between group relative">

                            <span class="truncate pr-2">Custom Link</span>

                            <i class="fa-solid fa-chevron-right text-[10px] transition-transform duration-300"
                                :class="activeTab === 'custom' ? 'translate-x-0 opacity-100 text-blue-500' :
                                    '-translate-x-2 opacity-0'"></i>
                        </button>
                    </div>

                    <div class="w-3/4 bg-white overflow-y-auto custom-scrollbar relative">
                        @foreach ($routes as $key => $route)
                            <div x-show="activeTab === '{{ $key }}'"
                                x-transition:enter="transition ease-out duration-300 transform"
                                x-transition:enter-start="opacity-0 translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0" class="p-6 md:p-8 space-y-6">

                                <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                                    <div
                                        class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm">
                                        <i class="fa-solid fa-layer-group text-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-lg font-bold text-gray-800">{{ $key }}</h4>
                                        <p class="text-xs text-gray-500">Chọn liên kết để thêm vào menu.</p>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    @forelse ($route as $subKey => $item)
                                        @if ($subKey != 'list')
                                            <label
                                                class="relative flex items-start p-4 rounded-xl border border-gray-200 cursor-pointer hover:border-blue-400 hover:bg-blue-50/30 transition-all duration-200 group bg-white shadow-sm">
                                                <div class="flex items-center h-5 mt-0.5">
                                                    <input type="radio" name="temp_selection"
                                                        value="{{ $item['slug'] ?? '' }}"
                                                        data-name="{{ $item['name'] ?? '' }}" data-type="system"
                                                        data-route_name="{{ $item['route_name'] ?? '' }}"
                                                        class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500 focus:ring-2 cursor-pointer">
                                                </div>
                                                <div class="ml-4 flex-1">
                                                    <span
                                                        class="block text-sm font-bold text-gray-800 group-hover:text-blue-700 transition-colors">
                                                        {{ $item['name'] }}
                                                    </span>
                                                    <div
                                                        class="flex items-center gap-1 mt-1 text-xs text-gray-400 font-mono bg-gray-50 inline-block px-2 py-0.5 rounded border border-gray-100">
                                                        <i class="fa-solid fa-link text-[10px]"></i>
                                                        /{{ $item['slug'] != '/' ? $item['slug'] : '' }}
                                                    </div>
                                                </div>
                                            </label>
                                        @else
                                            <div
                                                class="mt-4 pt-4 border-t border-dashed border-gray-200 wp-select-item">

                                                <p
                                                    class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">
                                                    Tùy chọn nâng cao
                                                </p>

                                                <div
                                                    class="relative flex flex-col p-4 rounded-xl border border-gray-200 bg-gray-50 hover:border-blue-300 transition-all duration-200">
                                                    <div class="flex items-center mb-3">
                                                        <div class="flex items-center h-5">
                                                            <input type="radio" name="temp_selection"
                                                                value="select_item_{{ $key }}"
                                                                class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500 focus:ring-2 cursor-pointer pointer-events-none"
                                                                id="radio_select_{{ $key }}">
                                                        </div>
                                                        <label for="radio_select_{{ $key }}"
                                                            class="ml-4 text-sm font-bold text-gray-800 cursor-pointer">
                                                            Chọn nội dung cụ thể từ danh sách
                                                        </label>
                                                    </div>

                                                    <div class="ml-9 relative group">
                                                        <div class="relative">
                                                            <div
                                                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                                <i
                                                                    class="fa-solid fa-magnifying-glass text-gray-400 text-xs"></i>
                                                            </div>

                                                            <select id="select_item_{{ $key }}"
                                                                data-type="system"
                                                                class="select2 w-full pl-10 pr-10 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-shadow text-sm font-medium text-gray-700 appearance-none shadow-sm cursor-pointer hover:border-gray-400"
                                                                onchange="document.getElementById('radio_select_{{ $key }}').checked = true;">

                                                                <option value="">-- Tìm kiếm {{ $key }}
                                                                    --</option>

                                                                @foreach ($item as $modelItem)
                                                                    <option value="{{ $modelItem['slug'] }}"
                                                                        data-name="{{ $modelItem['name'] }}"
                                                                        data-route_name="{{ $modelItem['route_name'] ?? '' }}">
                                                                        {{ $modelItem['name'] }}
                                                                    </option>
                                                                @endforeach
                                                            </select>

                                                            <div
                                                                class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500 group-hover:text-blue-600 transition-colors">
                                                                <i class="fa-solid fa-chevron-down text-xs"></i>
                                                            </div>
                                                        </div>

                                                        <p
                                                            class="text-[11px] text-gray-400 mt-2 flex items-center gap-1.5">
                                                            <i class="fa-solid fa-circle-info text-blue-400"></i>
                                                            Click vào ô tìm kiếm để chọn bài viết/khóa học...
                                                        </p>
                                                    </div>

                                                </div>
                                            </div>
                                        @endif

                                    @empty
                                        <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                                            <div
                                                class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                                <i class="fa-solid fa-folder-open text-2xl text-gray-300"></i>
                                            </div>
                                            <p class="text-sm font-medium">Không tìm thấy dữ liệu phù hợp.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                        <div x-show="activeTab === 'custom'"
                            x-transition:enter="transition ease-out duration-300 transform"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" class="p-6 md:p-8 space-y-6">

                            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                                <div
                                    class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-600 shadow-sm">
                                    <i class="fa-solid fa-link text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-800">Liên kết tùy chỉnh</h4>
                                    <p class="text-xs text-gray-500">Nhập đường dẫn thủ công (VD: Link ngoài, Landing
                                        page...).</p>
                                </div>
                            </div>

                            <div class="space-y-5">

                                <div class="relative group">
                                    <label for="custom_url_input" class="block text-sm font-bold text-gray-700 mb-2">
                                        Đường dẫn (URL) <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i
                                                class="fa-solid fa-globe text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                                        </div>
                                        <input type="text" id="custom_url_input"
                                            placeholder="https://google.com hoặc /lien-he"
                                            class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all font-medium text-gray-700 placeholder-gray-400 shadow-sm">
                                    </div>

                                    <p class="text-[11px] text-gray-400 mt-2 flex items-start gap-1.5">
                                        <i class="fa-solid fa-circle-question text-orange-400 mt-0.5"></i>
                                        <span>
                                            Nhập <b>https://</b> nếu là liên kết ngoài website.<br>
                                            Nhập <b>/duong-dan</b> nếu là liên kết nội bộ.
                                        </span>
                                    </p>
                                </div>


                            </div>
                        </div>


                    </div>
                </div>


                <div class="p-6 bg-white border-t border-gray-100 shadow-[0_-8px_30px_rgba(0,0,0,0.04)] z-20 relative">

                    <div class="mb-6">

                        <label
                            class="group relative flex items-center justify-between w-full p-4 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition-all duration-200">

                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-white border border-gray-200 flex items-center justify-center text-gray-400 group-hover:text-blue-600 group-hover:border-blue-200 transition-colors shadow-sm">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </div>
                                <div>
                                    <h4
                                        class="text-sm font-bold text-gray-800 group-hover:text-blue-700 transition-colors">
                                        Mở trong tab mới</h4>
                                    <p class="text-[11px] text-gray-500 font-medium">Kích hoạt tùy chọn
                                        <code>target="_blank"</code></p>
                                </div>
                            </div>

                            <div class="relative">
                                <input type="checkbox" id="custom_link_target" name="target" value="_blank"
                                    class="sr-only peer">

                                <div
                                    class="w-12 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600 shadow-inner">
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="w-full">
                        <label for="menu_title_input"
                            class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 ml-1">
                            Tên hiển thị trên Menu <span class="text-red-500">*</span>
                        </label>

                        <div class="group relative transition-all duration-300">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i
                                    class="fa-solid fa-heading text-gray-400 group-focus-within:text-blue-600 transition-colors duration-300 text-lg"></i>
                            </div>
                            <input type="text" id="menu_title_input" name="menu_title_input"
                                placeholder="Ví dụ: Trang chủ, Giới thiệu..."
                                class="w-full pl-12 pr-4 py-3.5 bg-white border border-gray-300 text-gray-900 text-sm font-semibold rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 transition-all placeholder-gray-400 shadow-sm">
                        </div>

                        <div class="mt-2 ml-1 flex items-center gap-2 text-[11px] text-gray-400 font-medium">
                            <i class="fa-solid fa-circle-info text-blue-400"></i>
                            <span>Để trống hệ thống sẽ tự động lấy tên gốc của liên kết.</span>
                        </div>
                    </div>

                </div>


            </form>


            <!-- Footer -->
            <div class="px-6 py-5 border-t border-gray-100 flex justify-end gap-3 bg-gray-50 rounded-b-2xl">
                <button type="button" @click="isModalOpen = false"
                    class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:text-gray-900 transition shadow-sm">
                    Hủy bỏ
                </button>
                <button type="submit" form="submit-link-menu"
                    class="px-8 py-2.5 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 active:scale-95 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Thêm vào Menu
                </button>
            </div>
        </div>
    </div>
