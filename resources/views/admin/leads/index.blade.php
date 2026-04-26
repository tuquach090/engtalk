@extends('layouts.admin')

@section('title', 'Người dùng tiềm năng (Leads)')

@section('content')
    <div class="w-full mx-auto" x-data="leadsManager()">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-inbox text-gray-400"></i> Khách hàng tiềm năng (Leads)
                </h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý và theo dõi thông tin khách hàng để lại từ các trang Landing
                    Page.</p>
            </div>
        </div>

        {{-- BỘ LỌC --}}
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 mb-6">
            <form method="GET" action="{{ route('admin.leads') }}" class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">

                    {{-- Search Keyword --}}
                    <div class="sm:col-span-2 lg:col-span-4 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="keyword" placeholder="Tìm tên, số điện thoại..."
                            value="{{ request('keyword') }}"
                            class="w-full h-11 pl-10 pr-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-medium text-gray-700">
                    </div>

                    {{-- Status Filter --}}
                    <div class="lg:col-span-3">
                        <select name="status" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Đang hiển thị</option>
                            <option value="trash" @selected(request('status') == 'trash')>Thùng rác</option>
                        </select>
                    </div>

                    {{-- Slug Filter --}}
                    <div class="lg:col-span-3">
                        <select name="slug" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">-- Tất cả Nguồn --</option>
                            @foreach ($slugs as $slug)
                                <option value="{{ $slug }}" @selected(request('slug') == $slug)>
                                    {{ $slug }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Actions --}}
                    <div class="sm:col-span-2 lg:col-span-2 flex gap-2">
                        <button type="submit"
                            class="flex-1 h-11 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-filter"></i> Lọc
                        </button>
                        <a href="{{ route('admin.leads') }}"
                            class="h-11 px-4 bg-gray-100 text-gray-600 rounded-lg text-sm font-bold hover:bg-gray-200 transition flex items-center justify-center"
                            title="Xóa bộ lọc">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- BẢNG DỮ LIỆU --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead
                        class="bg-gray-50 text-[11px] uppercase text-gray-500 font-bold tracking-wider border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-4 w-12 text-center">ID</th>
                            <th class="px-5 py-4">Khách hàng</th>
                            <th class="px-5 py-4">Nguồn (Slug)</th>
                            <th class="px-5 py-4 text-center">Form Data</th>
                            <th class="px-5 py-4">Ngày gửi</th>
                            <th class="px-5 py-4 text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-slate-50 transition duration-150 group">
                                <td class="px-5 py-4 align-top text-center text-xs font-mono text-gray-400">
                                    #{{ $lead->id }}
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="font-bold text-gray-800">{{ $lead->name }}</div>
                                    <div class="text-[11px] text-gray-500 mt-1 flex items-center gap-1">
                                        <i class="fa-solid fa-phone text-gray-400"></i> {{ $lead->phone }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-blue-50 text-blue-600 border border-blue-100 text-[10px] uppercase font-bold tracking-wide">
                                        <i class="fa-solid fa-link"></i> {{ $lead->slug ?: 'Trang chủ' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 align-top text-center">
                                    @if ($lead->meta_data)
                                        <button type="button" @click="viewJsonData({{ json_encode($lead->meta_data) }})"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-white border border-gray-200 text-gray-600 outline-none text-[11px] font-bold hover:border-blue-300 hover:text-blue-600 transition shadow-sm">
                                            <i class="fa-solid fa-code"></i> Xem chi tiết
                                        </button>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Trống</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="font-bold text-gray-700">
                                        {{ $lead->created_at ? $lead->created_at->format('H:i') : 'N/A' }}</div>
                                    <div class="text-[10px] text-gray-400 mt-1">
                                        {{ $lead->created_at ? $lead->created_at->format('d/m/Y') : '' }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="flex items-center justify-center gap-2">
                                        @if ($lead->trashed())
                                            {{-- Khôi phục --}}
                                            @can('leads.restore')
                                                <button type="button"
                                                    @click="openConfirm({
                                                        action: '{{ route('admin.leads.restore', $lead->id) }}',
                                                        method: 'POST',
                                                        type: 'success',
                                                        title: 'Khôi phục Lead?',
                                                        message: 'Dữ liệu tiềm năng của <b>{{ $lead->name }}</b> sẽ được khôi phục về trạng thái hiển thị.',
                                                        buttonText: 'Khôi phục'
                                                    })"
                                                    class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-100 transition shadow-sm"
                                                    title="Khôi phục">
                                                    <i class="fa-solid fa-rotate-left text-xs"></i>
                                                </button>
                                            @endcan

                                            {{-- Xóa vĩnh viễn --}}
                                            @can('leads.force-delete')
                                                <button type="button"
                                                    @click="openConfirm({
                                                        action: '{{ route('admin.leads.force-delete', $lead->id) }}',
                                                        method: 'DELETE',
                                                        type: 'danger',
                                                        title: 'Xóa vĩnh viễn?',
                                                        message: 'Hành động này sẽ xóa vĩnh viễn Lead của <b>{{ $lead->name }}</b>. Dữ liệu sẽ không thể hoàn tác!',
                                                        buttonText: 'Xóa vĩnh viễn'
                                                    })"
                                                    class="w-8 h-8 rounded-full flex items-center justify-center bg-red-50 text-red-500 border border-red-100 hover:bg-red-100 transition shadow-sm"
                                                    title="Xóa vĩnh viễn">
                                                    <i class="fa-solid fa-fire text-xs"></i>
                                                </button>
                                            @endcan
                                        @else
                                            {{-- Xóa mềm (Thùng rác) --}}
                                            @can('leads.destroy')
                                                <button type="button"
                                                    @click="openConfirm({
                                                        action: '{{ route('admin.leads.destroy', $lead->id) }}',
                                                        method: 'DELETE',
                                                        type: 'danger',
                                                        title: 'Đưa vào Thùng Rác?',
                                                        message: 'Bạn muốn đưa thông tin Khách hàng <b>{{ $lead->name }}</b> vào mảng rác?',
                                                        buttonText: 'Xóa tạm'
                                                    })"
                                                    class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-600 transition border border-transparent hover:border-red-100"
                                                    title="Xóa vào thùng rác">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </button>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center text-gray-500">
                                    <div
                                        class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-gray-300">
                                        <i class="fa-solid fa-folder-open"></i>
                                    </div>
                                    <p class="font-bold text-gray-600">Không tìm thấy khách hàng tiềm năng nào.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($leads->hasPages())
                <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                    {{ $leads->withQueryString()->links() }}
                </div>
            @endif
        </div>

        {{-- ==================== MODAL XEM CHI TIẾT JSON (TELEPORT) ==================== --}}
        <template x-teleport="body">
            <div x-show="openModal" style="display: none;" class="fixed inset-0 z-[999] overflow-y-auto" role="dialog"
                aria-modal="true">
                <div x-show="openModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity" @click="openModal = false">
                </div>

                <div class="flex min-h-full items-center justify-center p-4">
                    <div x-show="openModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-4xl flex flex-col max-h-[85vh]">

                        <div
                            class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50 flex-shrink-0">
                            <h3 class="text-lg font-black text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-database text-blue-600"></i> Dữ liệu Payload (Request form)
                            </h3>
                            <button type="button" @click="openModal = false"
                                class="text-gray-400 hover:text-red-500 bg-white hover:bg-red-50 w-8 h-8 rounded-full flex items-center justify-center transition border border-gray-200 shadow-sm">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <div class="p-6 bg-gray-50 flex-1 overflow-y-auto">
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                                <table class="w-full text-left border-collapse">
                                    <tbody class="divide-y divide-gray-100">
                                        <template x-for="(value, key) in filterMetaData(selectedLead)"
                                            :key="key">
                                            <tr class="hover:bg-gray-50/50 transition duration-150">
                                                <td class="w-1/3 px-5 py-3.5 bg-gray-50/80 border-r border-gray-100 text-xs font-bold text-gray-500 uppercase tracking-wider align-top"
                                                    x-text="formatKey(key)"></td>
                                                <td
                                                    class="px-5 py-3.5 text-sm font-medium text-gray-800 break-words align-top">
                                                    <span x-show="value !== null && value !== ''" x-text="value"></span>
                                                    <span x-show="value === null || value === ''"
                                                        class="text-gray-400 italic">Trống</span>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="Object.keys(filterMetaData(selectedLead)).length === 0">
                                            <td colspan="2"
                                                class="px-5 py-8 text-center text-gray-400 italic font-medium">
                                                Không có dữ liệu hữu ích hoặc đã bị ẩn.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

@endsection

@push('scripts')
    <script>
        function leadsManager() {
            return {
                openModal: false,
                selectedLead: null,

                viewJsonData(metaData) {
                    this.selectedLead = metaData;
                    this.openModal = true;
                },

                filterMetaData(data) {
                    if (!data) return {};

                    // Các key rác khai báo đích danh
                    const exactIgnoredKeys = ['_token', 'valid_from', 'g-recaptcha-response', 'ip',
                        'user_agent'
                    ];

                    return Object.fromEntries(
                        Object.entries(data).filter(([key, value]) => {
                            // Bỏ qua nếu nằm trong danh sách cấm cứng
                            if (exactIgnoredKeys.includes(key)) return false;

                            // Bỏ qua nếu bẫy mật Honeypot (bot điền)
                            // Thường bắt đầu bằng "my_name_" hoặc "myName_" và đi kèm chuỗi linh tinh
                            if (key.match(/^(my_name|myname|my name)/i)) return false;

                            return true;
                        })
                    );
                },

                formatKey(key) {
                    return key.replace(/_/g, ' ');
                }
            };
        }
    </script>
@endpush
