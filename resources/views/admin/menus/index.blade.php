@extends('layouts.admin')

@section('title', 'Quản lý Menu')

@section('content')
    <div x-data="{
        showLinksModal: false,
        modalTitle: '',
        modalLinks: [],
        openLinksModal(name, links) {
            this.modalTitle = name;
            this.modalLinks = links;
            this.showLinksModal = true;
        }
    }">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6" data-aos="fade-down">
            <div>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">Quản lý Menu</h1>
                <p class="text-sm text-gray-500 mt-1">Quản lý các vị trí menu và cấu trúc liên kết trên website.</p>
            </div>

            @can('menus.create')
                <a href="{{ route('admin.menus.create') }}"
                    class="group flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300">
                    <i class="fa-solid fa-plus transition-transform group-hover:rotate-90"></i>
                    <span>Thêm Menu</span>
                </a>
            @endcan
        </div>

        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6">
            <form action="" method="GET" class="relative w-full">
                <input type="text" name="keyword" placeholder="Tìm kiếm tên menu..." value="{{ request('keyword') }}"
                    class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm font-medium focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition-all outline-none">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($menus as $menu)
                <div
                    class="bg-white rounded-[1.25rem] border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col h-full group">
                    <div class="p-6 pb-4">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                                    <i class="fa-solid fa-compass"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-base line-clamp-1">{{ $menu->name }}</h4>
                                    <span class="text-xs text-gray-400">{{ $menu->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>

                        </div>

                        <p class="text-sm text-gray-500 line-clamp-2 mb-4 h-10">
                            {{ $menu->description }}
                        </p>

                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100/50">
                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-2 flex items-center gap-1">
                                <i class="fa-solid fa-link"></i> Cấu trúc liên kết
                            </p>

                            <ul class="space-y-2">
                                @foreach ($menu->items->take(3) as $item)
                                    <li class="flex items-center gap-2 text-sm text-gray-700">
                                        <i class="fa-solid fa-angle-right text-xs text-gray-300"></i>
                                        {{ $item->name }}
                                    </li>
                                @endforeach
                                @if ($menu->items->count() - 3 > 0)
                                    <li class="text-xs text-blue-600 font-bold pl-4 pt-1">
                                        + {{ $menu->items->count() - 3 }} liên kết khác...
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <div
                        class="mt-auto border-t border-gray-100 p-4 flex items-center justify-between bg-gray-50/30 rounded-b-[1.25rem]">
                        <div class="text-xs font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded">
                            ID: #{{ $menu->id }}
                        </div>
                        @include('admin.menus.partials.actions', ['menu' => $menu])
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex justify-center">
            {{ $menus->links() }}
        </div>


        <div x-show="showLinksModal" style="display: none;"
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-gray-900/50 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden"
                @click.away="showLinksModal = false" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-sitemap text-blue-600"></i>
                        <span x-text="modalTitle"></span>
                    </h3>
                    <button @click="showLinksModal = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <div class="p-6 max-h-[60vh] overflow-y-auto custom-scrollbar">
                    <div class="mb-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Danh sách liên kết</div>
                    <ul class="space-y-3">
                        <template x-for="(link, index) in modalLinks" :key="index">
                            <li
                                class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition">
                                <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold"
                                    x-text="index + 1"></div>
                                <span class="text-sm font-medium text-gray-700" x-text="link"></span>
                            </li>
                        </template>
                    </ul>

                    <div x-show="modalLinks.length === 0" class="text-center py-8 text-gray-400">
                        <i class="fa-solid fa-link-slash text-3xl mb-2"></i>
                        <p class="text-sm">Chưa có liên kết nào</p>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
                    <button @click="showLinksModal = false"
                        class="px-4 py-2 bg-white border border-gray-200 text-gray-600 text-sm font-bold rounded-lg hover:bg-gray-50 transition">
                        Đóng
                    </button>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
@endpush
