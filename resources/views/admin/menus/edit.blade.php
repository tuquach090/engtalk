@extends('layouts.admin')

@section('title', 'Chỉnh sửa Menu: ' . $menu->name)

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <style>
        /* Select2 Customization */
        .select2-container {
            z-index: 100000 !important;
            width: 100% !important;
        }

        .select2-selection {
            height: 48px !important;
            display: flex !important;
            align-items: center !important;
            border-radius: 0.75rem !important;
            border-color: #f3f4f6 !important;
            background-color: #f9fafb !important;
        }

        .select2-selection__arrow {
            top: 50% !important;
            transform: translateY(-50%) !important;
            right: 10px !important;
        }

        .select2-results__option {
            padding: 8px 12px !important;
            font-size: 14px;
        }

        .select2-dropdown {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Sortable Ghost Class */
        .sortable-ghost {
            opacity: 0.4;
            background-color: #eff6ff;
            border: 1px dashed #3b82f6;
        }
    </style>
@endsection

@section('content')

    <div class="w-full mx-auto" x-data="menuManager('{{ array_key_first($routes) }}')">

        {{-- UPDATE ROUTE & PUT METHOD --}}
        <form id="menu-form" action="{{ route('admin.menus.update', $menu->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-xl font-black text-gray-900">Chỉnh Sửa Menu</h1>
                    <p class="text-xs text-gray-500 mt-1">Cập nhật thông tin và cấu trúc liên kết.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.menus') }}"
                        class="px-4 py-2 bg-gray-100 text-gray-600 text-sm font-bold rounded-xl hover:bg-gray-200 transition">Hủy</a>

                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all">
                        <i class="fa-solid fa-save mr-2"></i> Cập Nhật Menu
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-1 space-y-5">
                    <div class="bg-white p-5 rounded-[1.25rem] border border-gray-100 shadow-sm">
                        <h3 class="font-bold text-base text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-gear text-blue-600"></i> Cấu hình chung
                        </h3>

                        <div>
                            <label class="block mb-1.5 text-sm font-bold text-gray-700">Tên Menu <span
                                    class="text-red-500">*</span></label>
                            {{-- Pre-fill Value --}}
                            <input type="text" name="name" id="menu-name" value="{{ old('name', $menu->name) }}"
                                class="w-full px-3 py-2 text-sm rounded-xl focus:ring-2 transition-all font-medium border
                   @error('name') 
                       border-red-500 bg-red-50 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-100
                   @else 
                       bg-gray-50 border-gray-100 focus:bg-white focus:border-blue-500 focus:ring-blue-50 
                   @enderror"
                                placeholder="VD: Main menu">

                            @error('name')
                                <p class="text-red-500 text-[11px] mt-1 font-medium flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <label class="block mb-1.5 text-sm font-bold text-gray-700">Mô tả menu</label>
                            {{-- Pre-fill Value --}}
                            <input type="text" name="description" id="menu-desc"
                                value="{{ old('description', $menu->description) }}"
                                class="w-full px-3 py-2 text-sm rounded-xl focus:ring-2 transition-all font-medium border
                   @error('description') 
                       border-red-500 bg-red-50 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red-100
                   @else 
                       bg-gray-50 border-gray-100 focus:bg-white focus:border-blue-500 focus:ring-blue-50 
                   @enderror"
                                placeholder="VD: Menu hiển thị ở đầu trang">

                            @error('description')
                                <p class="text-red-500 text-[11px] mt-1 font-medium flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div
                        class="bg-white p-5 rounded-[1.25rem] border border-gray-100 shadow-sm min-h-[500px] flex flex-col">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-base text-gray-900 flex items-center gap-2">
                                <i class="fa-solid fa-sitemap text-blue-600"></i> Cấu trúc Menu
                            </h3>
                            <button type="button" @click="isModalOpen = true;" id="btn-open-modal"
                                class="px-3 py-1.5 bg-blue-50 text-blue-600 text-xs font-bold rounded-lg hover:bg-blue-100 transition flex items-center gap-2">
                                <i class="fa-solid fa-plus"></i> Thêm liên kết
                            </button>
                        </div>

                        <div id="menu-items-container" class="space-y-2 flex-1">
                            @php
                                // Logic: Ưu tiên dữ liệu OLD (khi validate fail), nếu không có thì lấy từ DB
                                $currentItems = [];
                                if (old('menu_items')) {
                                    $currentItems = $menuHelper::formatMenuItems(old('menu_items'));
                                } else {
                                    $currentItems = $menu->items;
                                }
                            @endphp

                            @if (count($currentItems) > 0)
                                @foreach ($currentItems as $item)
                                    @php
                                        if (is_array($item)) {
                                            $iName = $item['name'];
                                            $iType = $item['type'];
                                            $iParams = $item['params'];
                                            $iRouteName = $item['route_name'] ?? '';
                                            $iTarget = $item['target'] ?? '_self';
                                        } else {
                                            $iName = $item->name;
                                            $iType = $item->type;
                                            $iRouteName = $item->route_name;
                                            $iParams = $item->params;
                                            $iTarget = $item->target;
                                        }
                                    @endphp

                                    <div
                                        class="menu-item group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:border-blue-300 transition cursor-move select-none">
                                        <div class="flex items-center gap-4">
                                            <div class="text-gray-400 cursor-move">
                                                <i class="fa-solid fa-grip-vertical text-lg"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-800 text-sm">{{ $iName }}</h4>
                                                <p class="text-xs text-gray-500">
                                                    <span
                                                        class="uppercase font-bold text-[10px] bg-gray-200 px-1 rounded truncate max-w-[200px] inline-block align-middle">
                                                        {{ $iParams }}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex gap-2">
                                            <button type="button" onclick="instance.removeMenuItem(this)"
                                                class="w-8 h-8 rounded-lg bg-white border border-gray-200 text-red-500 hover:bg-red-50">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </div>

                                        {{-- Hidden Inputs --}}
                                        <input type="hidden" name="menu_items[route_name][]" value="{{ $iRouteName }}">
                                        <input type="hidden" name="menu_items[name][]" value="{{ $iName }}">
                                        <input type="hidden" name="menu_items[type][]" value="{{ $iType }}">
                                        <input type="hidden" name="menu_items[params][]"
                                            value="{{ htmlspecialchars($iParams, ENT_QUOTES, 'UTF-8') }}">
                                        <input type="hidden" name="menu_items[target][]" value="{{ $iTarget }}">
                                    </div>
                                @endforeach
                            @else
                                {{-- Empty State --}}
                                <div id="empty-state"
                                    class="h-36 border-2 border-dashed border-gray-200 rounded-xl flex flex-col items-center justify-center text-gray-400">
                                    <i class="fa-solid fa-arrow-pointer text-xl mb-2"></i>
                                    <span class="text-xs">Chưa có liên kết nào. Nhấn "Thêm liên kết" để bắt đầu.</span>
                                </div>
                            @endif
                        </div>

                        @error('menu_items')
                            <p class="text-red-500 text-[11px] mt-1 font-medium flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>
        </form>

        @include('admin.menus.partials.modal')

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    <script refer src="{{ asset('js/admin/common.js') }}"></script>
    <script refer src="{{ asset('js/index/sweetalert.js') }}"></script>
    <script>
        const instance = commonManager();

        $(document).ready(function() {
            $(".select2").select2();
            $("#menu-items-container").sortable({
                items: ".menu-item",
                placeholder: "ui-state-highlight"
            });
        });


        function menuManager(activeTab = 'system') {
            instance.activeTab = activeTab;

            instance.submitLinkMenu = function() {
                if (this.activeTab == 'custom') {
                    this.submitCustomLinkMenu();
                } else {
                    this.submitSystemMenu();
                }

            }

            instance.addMenuItem = function(name, slug, routeName, type, target) {
                let content = `<div 
                                class="menu-item group flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-xl hover:border-blue-300 transition cursor-move select-none">
                                <div class="flex items-center gap-4">
                                    <div class="text-gray-400 cursor-move"><i class="fa-solid fa-grip-vertical text-lg"></i>
                                        
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 text-sm">${name}</h4>
                                        <p class="text-xs text-gray-500"><span
                                                class="uppercase font-bold text-[10px] bg-gray-200 px-1 rounded">${slug}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" onclick="instance.removeMenuItem(this)"
                                        class="w-8 h-8 rounded-lg bg-white border border-gray-200 text-red-500 hover:bg-red-50"><i
                                            class="fa-solid fa-trash text-xs"></i></button>
                                </div>

                                <input type="hidden" name="menu_items[route_name][]" value="${routeName}">
                                <input type="hidden" name="menu_items[name][]" value="${name}">
                                <input type="hidden" name="menu_items[type][]" value="${type}">
                                <input type="hidden" name="menu_items[params][]" value="${slug}">
                                <input type="hidden" name="menu_items[target][]" value="${target}">
                            </div>`;
                $('#menu-items-container').append(content);
                this.checkEmptyState();
                this.closeModal();
                this.resetMenuForm();
            }
            instance.checkEmptyState = function() {
                let itemCount = $('#menu-items-container .menu-item').length;
                if (itemCount === 0) {
                    $('#empty-state').show();
                } else {
                    $('#empty-state').hide();
                }
            }

            instance.submitSystemMenu = function() {
                const $selectedRadio = $('input[name="temp_selection"]:checked');
                const $nameInput = $('input[name="menu_title_input"]');
                const $targetCheckbox = $('#custom_link_target');

                let slug = $selectedRadio.val();
                let defaultName = $selectedRadio.data('name');
                let type = $selectedRadio.data('type');
                let routeName = $selectedRadio.data('route_name');
                let target = $targetCheckbox.is(':checked') ? '_blank' : '_self';

                if (slug && slug.startsWith('select_item_')) {
                    const $dropdown = $('#' + slug);
                    slug = $dropdown.val();
                    defaultName = $dropdown.find('option:selected').data('name');
                    type = $dropdown.data('type');
                    routeName = $dropdown.find('option:selected').data('route_name');

                }

                if (!slug) {
                    sweetAlert('error', 'Vui lòng chọn một mục hoặc liên kết để thêm!');
                    return;
                }

                const customName = $nameInput.val().trim();
                const finalName = customName || defaultName || slug;

                this.addMenuItem(finalName, slug, routeName, type, target);
            }
            instance.submitCustomLinkMenu = function() {
                const $urlInput = $('#custom_url_input');
                const $nameInput = $('#menu_title_input');
                const $targetCheckbox = $('#custom_link_target');

                let url = $urlInput.val().trim();
                let name = $nameInput.val().trim();
                let target = $targetCheckbox.is(':checked') ? '_blank' : '_self';

                if (!url) {
                    if (typeof sweetAlert !== 'undefined') {
                        sweetAlert('error', 'Vui lòng nhập đường dẫn (URL)!');
                    } else {
                        alert('Vui lòng nhập đường dẫn (URL)!');
                    }
                    $urlInput.focus();
                    return;
                }

                if (!name) {
                    if (typeof sweetAlert !== 'undefined') {
                        sweetAlert('error', 'Vui lòng nhập tên hiển thị cho menu!');
                    } else {
                        alert('Vui lòng nhập tên hiển thị cho menu!');
                    }
                    $nameInput.focus();
                    return;
                }

                this.addMenuItem(name, url, 'custom', 'custom', target);

                $urlInput.val('');
                $targetCheckbox.prop('checked', false);
            }

            instance.resetMenuForm = function() {
                $('#menu_title_input').val('');
                $('input[name="temp_selection"]').prop('checked', false);
                $('#submit-link-menu select').val('').trigger('change');
            }

            instance.removeMenuItem = function(element) {
                $(element).parents('.menu-item').remove();
                this.checkEmptyState();
            }

            return instance;
        }
    </script>
@endpush
