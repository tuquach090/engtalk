<aside
    class="fixed inset-0 z-50 bg-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 lg:w-72 lg:border-r lg:border-gray-100 lg:shadow-xl flex flex-col"
    :class="sidebarOpen ? 'translate-x-0 w-full' : '-translate-x-full lg:w-72'" x-cloak>

    <div class="h-20 flex items-center justify-between px-6 lg:px-8 border-b border-gray-50 flex-shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <a href="{{ route('admin.index') }}" class="text-2xl font-extrabold text-blue-600 tracking-tighter">
                Eng<span class="text-gray-900">Talk</span>
            </a>
        </div>

        <button @click="sidebarOpen = false"
            class="lg:hidden w-10 h-10 rounded-full bg-gray-50 text-gray-500 hover:bg-gray-100 flex items-center justify-center transition">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">

        @canany(['index', 'calendar'])
            <p class="px-4 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mb-3 mt-2">Tổng quan</p>
        @endcanany

        @can('index')
            <a href="{{ route('admin.index') }}"
                class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-chart-pie text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Dashboard</span>
            </a>
        @endcan

        @can('calendar')
            <a href="{{ route('admin.calendar') }}"
                class="nav-link {{ request()->routeIs('admin.calendar') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i
                    class="fa-solid fa-calendar-days text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Lịch giảng dạy</span>
            </a>
        @endcan

        @canany(['teachers', 'students', 'courses'])
            <p class="px-4 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mt-8 mb-3">Đào tạo & Học vụ
            </p>
        @endcanany

        @can('teachers')
            <a href="{{ route('admin.teachers') }}"
                class="nav-link {{ request()->routeIs(['admin.teachers', 'admin.teachers.create', 'admin.teachers.edit']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i
                    class="fa-solid fa-chalkboard-user text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Quản lý Giáo viên</span>
            </a>
        @endcan

        @can('students')
            <a href="{{ route('admin.students') }}"
                class="nav-link {{ request()->routeIs(['admin.students', 'admin.students.edit']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-user-group text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Quản lý Học viên</span>
            </a>
        @endcan

        @can('courses')
            <a href="{{ route('admin.courses') }}"
                class="nav-link {{ request()->routeIs(['admin.courses', 'admin.courses.create', 'admin.courses.edit']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-book-open text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Khóa học & Lộ trình</span>
            </a>
        @endcan

        @canany(['orders', 'vouchers'])
            <p class="px-4 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mt-8 mb-3">Tài chính & Kinh
                doanh</p>
            @can('orders')
                <a href="{{ route('admin.orders') }}"
                    class="nav-link {{ request()->routeIs(['admin.orders', 'admin.orders.detail']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                    <i
                        class="fa-solid fa-file-invoice-dollar text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                    <span class="font-medium">Đơn hàng (Orders)</span>
                </a>
            @endcan

            @can('vouchers')
                <a href="{{ route('admin.vouchers') }}"
                    class="nav-link {{ request()->routeIs(['admin.vouchers', 'admin.vouchers.create', 'admin.vouchers.edit']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                    <i class="fa-solid fa-ticket text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                    <span class="font-medium">Mã giảm giá (Vochers)</span>
                </a>
            @endcan

            @can('transactions')
                <a href="{{ route('admin.transactions') }}"
                    class="nav-link {{ request()->routeIs(['admin.transactions', 'admin.transactions.detail']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                    <i
                        class="fa-solid fa-money-bill-transfer text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                    <span class="font-medium">Giao dịch (Transactions)</span>
                </a>
            @endcan
        @endcanany

        @canany(['categories', 'pages', 'blogs', 'media'])
            <p class="px-4 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mt-8 mb-3">Nội dung (CMS)</p>
        @endcanany

        @can('categories')
            <a href="{{ route('admin.categories') }}"
                class="nav-link {{ request()->routeIs('admin.categories') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-layer-group text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Danh mục hệ thống</span>
            </a>
        @endcan

        {{-- 2. Pages --}}
        @can('pages')
            <a href="{{ route('admin.pages') }}"
                class="nav-link {{ request()->routeIs(['admin.pages', 'admin.pages.create', 'admin.pages.edit']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-file-lines text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Trang tĩnh (Pages)</span>
            </a>
        @endcan

        {{-- 3. Blogs --}}
        @can('blogs')
            <a href="{{ route('admin.blogs') }}"
                class="nav-link {{ request()->routeIs(['admin.blogs', 'admin.blogs.create', 'admin.blogs.edit']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-newspaper text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Tin tức & Blog</span>
            </a>
        @endcan

        {{-- 4. Media --}}
        @can('media')
            <a href="{{ route('admin.media') }}"
                class="nav-link {{ request()->routeIs('admin.media') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-images text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Thư viện Media</span>
            </a>
        @endcan

        @canany(['administrators', 'roles', 'permissions'])
            <p class="px-4 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mt-8 mb-3">Phân
                quyền</p>
        @endcanany

        @can('administrators')
            <a href="{{ route('admin.administrators') }}"
                class="nav-link {{ request()->routeIs('admin.administrators') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-user-shield text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Nhân viên</span>
            </a>
        @endcan

        @can('roles')
            <a href="{{ route('admin.roles') }}"
                class="nav-link {{ request()->routeIs('admin.roles') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-user-tag text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Quản lý Vai trò (Roles)</span>
            </a>
        @endcan

        @can('permissions')
            <a href="{{ route('admin.permissions') }}"
                class="nav-link {{ request()->routeIs('admin.permissions') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-key text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Danh sách Quyền (Permissions)</span>
            </a>
        @endcan
        @canany(['roles', 'permissions', 'settings'])
            <p class="px-4 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mt-8 mb-3">Hệ thống</p>
        @endcanany
        @can('menus')
            <a href="{{ route('admin.menus') }}"
                class="nav-link {{ request()->routeIs(['admin.menus', 'admin.menus.create', 'admin.menus.edit']) ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-brands fa-elementor text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Danh sách menu</span>
            </a>
        @endcan
        @can('settings')
            <a href="{{ route('admin.settings') }}"
                class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors hover:bg-gray-50 text-gray-600 group">
                <i class="fa-solid fa-gear text-lg w-6 text-center group-hover:text-blue-600 transition-colors"></i>
                <span class="font-medium">Cài đặt chung</span>
            </a>
        @endcan

    </nav>

    <div class="p-4 border-t border-gray-50 flex-shrink-0">
        <div class="bg-gray-50 rounded-2xl p-4 flex items-center gap-3 cursor-pointer hover:bg-gray-100 transition">
            <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="w-10 h-10 rounded-full shadow-sm">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? 'admin@engtalk.edu' }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <input type="hidden" name="guard" value="admin">
                <button type="submit" title="Đăng xuất" class="text-gray-400 hover:text-red-500 transition">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
