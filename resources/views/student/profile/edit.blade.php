@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="{{ asset('css/index/custom-toastify.css') }}">
@endsection
@section('content')
    <div class="min-h-screen bg-[#f8fafc] pt-10 pb-12" x-data="handleActiveSidebarProfile()" @scroll.window="onScroll()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-10">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">Cài đặt tài khoản</h1>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs font-bold rounded-full uppercase">
                        Học viên
                    </span>
                    <span class="text-gray-400 text-sm">Quản lý bảo mật và thông tin cá nhân của bạn</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <div class="lg:col-span-4">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden sticky top-28">
                        <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                            <div class="flex items-center gap-4">
                                <img src="{{ $user->avatar_url }}"
                                    class="w-14 h-14 rounded-2xl object-cover border-2 border-white shadow-md">
                                <div>
                                    <p class="font-bold text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                        </div>

                        <nav class="p-4 space-y-1">
                            <a href="#info" @click.prevent="scrollTo('info')"
                                :class="activeSection === 'info'
                                    ?
                                    'bg-blue-50 text-blue-600 shadow-sm ring-1 ring-blue-100' :
                                    'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200">
                                <i class="fa-solid fa-address-card w-5 text-center"></i>
                                <span>Thông tin cá nhân</span>
                            </a>

                            <a href="#password" @click.prevent="scrollTo('password')"
                                :class="activeSection === 'password'
                                    ?
                                    'bg-blue-50 text-blue-600 shadow-sm ring-1 ring-blue-100' :
                                    'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200">
                                <i class="fa-solid fa-key w-5 text-center"></i>
                                <span>Đổi mật khẩu</span>
                            </a>

                            <a href="#danger" @click.prevent="scrollTo('danger')"
                                :class="activeSection === 'danger'
                                    ?
                                    'bg-red-50 text-red-600 shadow-sm ring-1 ring-red-100' :
                                    'text-red-500 hover:bg-red-50'"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200">
                                <i class="fa-solid fa-circle-exclamation w-5 text-center"></i>
                                <span>Xóa tài khoản</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-8">

                    <div id="info"
                        class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-32 transition-all duration-500"
                        :class="activeSection === 'info' ? 'ring-2 ring-blue-500/20' : ''">
                        <div class="p-8">
                            <div class="max-w-xl">
                                @include('student.profile.partials.update-profile-information-form')
                            </div>
                        </div>
                    </div>

                    <div id="password"
                        class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-32 transition-all duration-500"
                        :class="activeSection === 'password' ? 'ring-2 ring-blue-500/20' : ''">
                        <div class="p-8">
                            <div class="max-w-xl">
                                @include('student.profile.partials.update-password-form')
                            </div>
                        </div>
                    </div>

                    <div id="danger"
                        class="bg-white rounded-3xl shadow-sm border border-red-50 overflow-hidden scroll-mt-32 transition-all duration-500"
                        :class="activeSection === 'danger' ? 'ring-2 ring-red-500/20' : ''">
                        <div class="p-8">
                            <div class="max-w-xl">
                                @include('student.profile.partials.delete-user-form')
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    @include('vendor.partials.toastify')
    <script>
        function handleUploadAvatar() {
            return {
                avatarPreview: '{{ $user->avatar_url }}',
                updatePreview(event) {
                    const file = event.target.files[0];

                    if (!file) return;

                    const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/jpg'];
                    if (!validTypes.includes(file.type)) {
                        Swal.fire({
                            icon: "error",
                            title: "Lỗi upload",
                            text: "Vui lòng chỉ chọn file hình ảnh (JPG, PNG, WEBP)!",
                        });
                        event.target.value = ''; // Reset input để chọn lại
                        return;
                    }
                    const maxSize = 2 * 1024 * 1024; // 2MB
                    if (file.size > maxSize) {
                        Swal.fire({
                            icon: "error",
                            title: "Lỗi upload",
                            text: "File quá lớn! Vui lòng chọn ảnh dưới 2MB.",
                        });
                        event.target.value = '';
                        return;
                    }
                    this.avatarPreview = URL.createObjectURL(file);
                }
            }
        }


        function handleActiveSidebarProfile() {
            return {
                activeSection: 'info',
                scrollTo(id) {
                    this.activeSection = id;
                    document.getElementById(id).scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                },
                onScroll() {
                    const sections = ['info', 'password', 'danger'];
                    for (const id of sections) {
                        const element = document.getElementById(id);
                        if (element) {
                            const rect = element.getBoundingClientRect();
                            if (rect.top < 200 && rect.bottom > 100) {
                                this.activeSection = id;
                                break;
                            }
                        }
                    }
                }
            }
        }
    </script>
@endsection
