@extends('layouts.admin')

@section('title', 'Quản lý Trang')

@section('content')

    {{-- 1. MOCK DATA --}}

    <div class="w-full">

        {{-- HEADER & BUTTON --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div>
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">Quản lý Trang</h2>
                <p class="text-gray-500 mt-1 text-sm">Quản lý nội dung và các trang chiến dịch.</p>
            </div>
            @can('pages.create')
                <a href="{{ route('admin.pages.create') }}"
                    class="flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-800 text-white font-bold rounded-xl shadow-lg shadow-blue-200 transition transform active:scale-95 whitespace-nowrap">
                    <i class="fa-solid fa-plus"></i> Tạo Trang Mới
                </a>
            @endcan
        </div>


        {{-- SEARCH & FILTER BAR --}}
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
            <form action="{{ route('admin.pages') }}" method="GET" class="flex flex-col 2xl:flex-row gap-6 justify-between">

                {{-- LEFT SIDE: TITLE --}}
                <div class="flex items-center gap-3 shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-pager text-lg"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-800 text-lg">Quản lý Trang</h2>
                        <p class="text-xs text-gray-500">Hệ thống landing page và system page</p>
                    </div>
                </div>

                {{-- RIGHT SIDE: FILTERS --}}
                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 2xl:flex 2xl:items-center gap-3 w-full 2xl:w-auto">

                    {{-- 1. DATE TYPE --}}
                    <div class="relative w-full 2xl:w-40">
                        <select name="date_type"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-medium text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none cursor-pointer appearance-none">
                            <option value="created_at" {{ request('date_type') == 'created_at' ? 'selected' : '' }}>Ngày tạo
                            </option>
                            <option value="updated_at" {{ request('date_type') == 'updated_at' ? 'selected' : '' }}>Ngày cập
                                nhật</option>
                        </select>
                        <i
                            class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                    </div>

                    {{-- 2. DATE FROM --}}
                    <div class="relative w-full 2xl:w-40">
                        <span
                            class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs font-bold pointer-events-none">Từ</span>
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                            class="w-full h-11 pl-10 pr-2 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none">
                    </div>

                    {{-- 3. DATE TO --}}
                    <div class="relative w-full 2xl:w-40">
                        <span
                            class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs font-bold pointer-events-none">Đến</span>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                            class="w-full h-11 pl-10 pr-2 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none">
                    </div>

                    <div class="relative w-full 2xl:w-40">
                        <i
                            class="fa-solid fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                        <select name="type" onchange="this.form.submit()"
                            class="w-full pl-9 pr-8 h-11 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 rounded-xl text-sm focus:ring-4 focus:ring-blue-100 outline-none transition-all font-bold text-gray-600 cursor-pointer appearance-none hover:bg-gray-100">
                            <option value="">Loại Page</option>
                            @foreach ($types as $keyType => $type)
                                <option value="{{ $type }}" @selected(request('type') == (string) $type)>
                                    {{ Str::replace('TYPE_', '', $keyType) }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                    </div>

                    {{-- 4. TEMPLATE --}}
                    <div class="relative w-full 2xl:w-40">
                        <i
                            class="fa-solid fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                        <select name="template" onchange="this.form.submit()"
                            class="w-full pl-9 pr-8 h-11 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 rounded-xl text-sm focus:ring-4 focus:ring-blue-100 outline-none transition-all font-bold text-gray-600 cursor-pointer appearance-none hover:bg-gray-100">
                            <option value="">Template</option>
                            @foreach ($templates as $keyTemplate => $template)
                                <option value="{{ $template }}" @selected(request('template') == (string) $template)>
                                    {{ Str::replace('TEMPLATE_', '', $keyTemplate) }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                    </div>

                    {{-- 5. STATUS --}}
                    <div class="relative w-full 2xl:w-40">
                        <i
                            class="fa-solid fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                        <select name="status" onchange="this.form.submit()"
                            class="w-full pl-9 pr-8 h-11 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 rounded-xl text-sm focus:ring-4 focus:ring-blue-100 outline-none transition-all font-bold text-gray-600 cursor-pointer appearance-none hover:bg-gray-100">
                            <option value="">Trạng thái</option>
                            @foreach ($status as $keyStt => $stt)
                                <option value="{{ $stt }}" @selected(request('status') == (string) $stt)>{{ $keyStt }}
                                </option>
                            @endforeach
                            <option value="deleted" @selected(request('status') == 'deleted')>Thùng rác</option>
                        </select>
                        <i
                            class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                    </div>

                    {{-- 6. SEARCH & SUBMIT (Chiếm full width trên mobile, col-span-2 trên tablet, auto trên desktop) --}}
                    <div class="flex gap-2 w-full md:col-span-2 lg:col-span-3 2xl:col-span-1 2xl:w-auto">
                        <div class="relative w-full 2xl:w-64">
                            <i
                                class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            <input type="text" name="search" placeholder="Tìm tên, mã..."
                                value="{{ request('search') }}"
                                class="w-full h-11 pl-10 pr-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 rounded-xl text-sm focus:ring-4 focus:ring-blue-100 outline-none transition-all font-medium">
                        </div>

                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl w-11 h-11 flex items-center justify-center transition-all shadow-md active:scale-95 shrink-0">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>

                </div>
            </form>
        </div>


        {{-- GRID CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mt-10">
            @forelse ($pages as $page)
                <div
                    class="bg-white rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-200 flex flex-col h-full group overflow-hidden">

                    {{-- 1. CARD BODY --}}
                    <div class="p-5 flex-1 flex flex-col">

                        <div class="flex justify-between items-start mb-4">
                            <span
                                class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-wider border {{ $roleBadges[$page->type] ?? 'bg-gray-50 text-gray-500 border-gray-200' }}">
                                {{ $page->type }}
                            </span>

                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-gray-400 font-bold flex items-center gap-1">
                                    <i class="fa-regular fa-eye"></i> {{ number_format($page->views) }}
                                </span>

                                @if ($page->status == $status['PUBLISH'])
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-[10px] font-bold bg-green-50 text-green-700 border border-green-100">
                                        <span class="relative flex h-1.5 w-1.5"><span
                                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span><span
                                                class="relative inline-flex rounded-full h-1.5 w-1.5 bg-green-500"></span></span>
                                        Public
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span> Draft
                                    </span>
                                @endif
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mb-2 leading-snug group-hover:text-blue-600 transition-colors line-clamp-2"
                            title="{{ $page->name }}">
                            {{ $page->name }}
                        </h3>

                        <div class="mb-4">
                            <a href="{{ route('pages', $page->slug) }}" target="_blank"
                                class="inline-flex items-center gap-1 text-xs font-mono text-gray-500 bg-gray-50 px-2 py-1.5 rounded-lg border border-gray-200 hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 transition max-w-full">
                                <i class="fa-solid fa-link text-[10px] opacity-50"></i>
                                <span class="truncate">/{{ Str::limit($page->slug, 28) }}</span>
                            </a>
                        </div>

                        <p class="text-sm text-gray-500 line-clamp-2 mb-5">
                            {{ $page->desc ?? '' }}
                        </p>

                        <div class="mt-auto bg-gray-50 rounded-xl p-3 border border-gray-100 text-[11px] space-y-2.5">

                            <div class="flex items-center justify-between text-gray-500">
                                <div class="flex items-center gap-1.5" title="Người tạo">
                                    <i class="fa-solid fa-plus-circle text-gray-400"></i>
                                    <span
                                        class="font-medium text-gray-600 truncate max-w-[80px]">{{ $page->author->name }}</span>
                                </div>
                                <span class="font-mono text-gray-400">{{ $page->created_at->format('d/m/Y') }}</span>
                            </div>

                            @if ($page->editor)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5" title="Người sửa cuối">
                                        <i class="fa-solid fa-pen-to-square text-blue-400"></i>
                                        <span
                                            class="font-bold text-gray-800 truncate max-w-[80px]">{{ $page->editor->name }}</span>
                                    </div>
                                    <span class="text-blue-600 font-bold" title="{{ $page->editor->name }}">
                                        @if ($page->updated_at > $page->created_at)
                                            {{ $page->updated_at->diffForHumans() }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>

                    </div>

                    {{-- 2. CARD FOOTER (ACTIONS) --}}
                    <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/30 flex items-center justify-between">
                        <span class="text-[10px] font-mono text-gray-400">ID: #{{ $page->id }}</span>
                        @include('admin.pages.partials.actions', ['pages' => $page])
                    </div>

                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-gray-500 font-medium">Chưa có trang nào được tạo.</p>
                </div>
            @endforelse
        </div>

    </div>
@endsection
