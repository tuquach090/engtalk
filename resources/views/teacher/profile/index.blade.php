@extends('layouts.app')
@section('title', __('teacher.profile.title'))
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="{{ asset('css/index/custom-toastify.css') }}">
    <link rel="stylesheet" href="{{ asset('css/index/custom-select2.css') }}">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection
@section('content')


    <div class="min-h-screen bg-[#f8fafc] pt-10 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">

                <div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">
                        {{ __('teacher.profile.title') }}
                    </h1>

                    <div class="flex items-center gap-3">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">
                            <i class="fa-solid fa-chalkboard-user mr-1.5"></i>
                            {{ __('teacher.profile.role_label') }}
                        </span>

                        <span class="text-gray-500 text-sm font-medium">
                            {{ __('teacher.profile.desc') }}
                        </span>
                    </div>
                </div>

                <div class="hidden md:block">
                    <button type="submit" form="main-profile-form"
                        class="group flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 hover:shadow-xl active:scale-95">

                        <i class="fa-solid fa-floppy-disk transition-transform group-hover:rotate-12"></i>
                        {{ __('teacher.profile.save_changes') }}
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <div class="lg:col-span-3">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden sticky top-28"
                        x-data="{ active: '#basic-info' }">

                        <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                            <div class="flex items-center gap-4">
                                <img src="{{ $teacher->avatar_url }}"
                                    class="w-14 h-14 rounded-2xl object-cover border-2 border-white shadow-md">
                                <div class="min-w-0">
                                    <p class="font-bold text-gray-900 truncate">{{ $teacher->name }}</p>

                                </div>
                            </div>
                        </div>

                        @include('teacher.profile.partials.sidebar-profile')
                    </div>
                </div>

                <div class="lg:col-span-9 space-y-8">

                    <form id="main-profile-form" action="{{ route('teacher.profile.update') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_active" value="{{ $teacher->email_verified_at !== null ? 1 : 0 }}">
                        @include('teacher.profile.partials.basic-info', [
                            'teacher' => $teacher,
                            'countries' => $countries,
                        ])

                        @include('teacher.profile.partials.socials', [
                            'teacher' => $teacher,
                            'SocialMedia' => $SocialMedia,
                        ])

                        <div class="md:hidden">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition">
                                {{ __('teacher.profile.save_profile') }}
                            </button>
                        </div>
                    </form>

                    <div id="password"
                        class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-32">

                        <div class="p-8">
                            <div class="max-w-xl">
                                @include('teacher.profile.partials.update-password-form')
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/sweetalert.js') }}"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    @include('vendor.partials.toastify')
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>


    <script>
        function handleUploadAvatar() {
            return {
                avatarPreview: '{{ $teacher->avatar_url }}',
                updatePreview(event) {
                    const file = event.target.files[0];

                    if (!file) return;

                    const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/jpg'];
                    if (!validTypes.includes(file.type)) {
                        Swal.fire({
                            icon: "error",
                            title: "{{ __('teacher.profile.upload_error.title') }}",
                            text: "{{ __('teacher.profile.upload_error.invalid_type') }}",
                        });
                        event.target.value = ''; // Reset input để chọn lại
                        return;
                    }
                    const maxSize = 2 * 1024 * 1024; // 2MB
                    if (file.size > maxSize) {
                        Swal.fire({
                            icon: "error",
                            title: "{{ __('teacher.profile.upload_error.title') }}",
                            text: "{{ __('teacher.profile.upload_error.too_large') }}",
                        });
                        event.target.value = '';
                        return;
                    }
                    this.avatarPreview = URL.createObjectURL(file);
                }
            }
        }

        function socialMediaHandler(initialData) {
            return {
                items: initialData,
                selectedToAdd: '',

                addSocial() {
                    if (!this.selectedToAdd) return;

                    const index = this.items.findIndex(i => i.id === this.selectedToAdd);
                    if (index !== -1) {
                        this.items[index].visible = true;
                        this.selectedToAdd = ''; // Reset dropdown
                    }
                },

                // Hàm xóa: Ẩn input và xóa giá trị
                removeSocial(index) {
                    const configAlert = {
                        icon: "warning",
                        title: '{{ __('teacher.profile.socials.remove_confirm_title') }}',
                        content: `{{ __('teacher.profile.socials.remove_confirm_text') }}`,
                        confirmButtonText: "{{ __('teacher.profile.socials.yes_remove') }}",
                        cancelButtonText: "{{ __('teacher.profile.socials.cancel') }}"
                    }
                    confirmSweetAlert(configAlert, () => {
                        this.items[index].visible = false;
                        this.items[index].value = '';
                        showToast("success", "{{ __('teacher.profile.socials.remove_success') }}")
                    });
                }
            }
        }
    </script>

@endsection
@section('content')


    <div class="min-h-screen bg-[#f8fafc] pt-10 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">

                <div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">
                        {{ __('Teacher Profile') }}
                    </h1>

                    <div class="flex items-center gap-3">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">
                            <i class="fa-solid fa-chalkboard-user mr-1.5"></i>
                            {{ __('Teacher') }}
                        </span>

                        <span class="text-gray-500 text-sm font-medium">
                            {{ __('Manage your public profile and personal settings.') }}
                        </span>
                    </div>
                </div>

                <div class="hidden md:block">
                    <button type="submit" form="main-profile-form"
                        class="group flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 hover:shadow-xl active:scale-95">

                        <i class="fa-solid fa-floppy-disk transition-transform group-hover:rotate-12"></i>
                        {{ __('Save Changes') }}
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <div class="lg:col-span-3">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden sticky top-28"
                        x-data="{ active: '#basic-info' }">

                        <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                            <div class="flex items-center gap-4">
                                <img src="{{ $teacher->avatar_url }}"
                                    class="w-14 h-14 rounded-2xl object-cover border-2 border-white shadow-md">
                                <div class="min-w-0">
                                    <p class="font-bold text-gray-900 truncate">{{ $teacher->name }}</p>

                                </div>
                            </div>
                        </div>

                        @include('teacher.profile.partials.sidebar-profile')
                    </div>
                </div>

                <div class="lg:col-span-9 space-y-8">

                    <form id="main-profile-form" action="{{ route('teacher.profile.update') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_active" value="{{ $teacher->email_verified_at !== null ? 1 : 0 }}">
                        @include('teacher.profile.partials.basic-info', [
                            'teacher' => $teacher,
                            'countries' => $countries,
                        ])

                        @include('teacher.profile.partials.socials', [
                            'teacher' => $teacher,
                            'SocialMedia' => $SocialMedia,
                        ])

                        <div class="md:hidden">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition">
                                Lưu hồ sơ
                            </button>
                        </div>
                    </form>

                    <div id="password"
                        class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-32">

                        <div class="p-8">
                            <div class="max-w-xl">
                                @include('teacher.profile.partials.update-password-form')
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    <script src="{{ asset('js/index/sweetalert.js') }}"></script>
    @include('vendor.partials.toastify')
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>


    <script>
        function handleUploadAvatar() {
            return {
                avatarPreview: '{{ $teacher->avatar_url }}',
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

        function socialMediaHandler(initialData) {
            return {
                items: initialData,
                selectedToAdd: '',

                addSocial() {
                    if (!this.selectedToAdd) return;

                    const index = this.items.findIndex(i => i.id === this.selectedToAdd);
                    if (index !== -1) {
                        this.items[index].visible = true;
                        this.selectedToAdd = ''; // Reset dropdown
                    }
                },

                // Hàm xóa: Ẩn input và xóa giá trị
                removeSocial(index) {
                    const configAlert = {
                        icon: "warning",
                        title: '{{ __('teacher.profile.socials.remove_confirm_title') }}',
                        content: `{{ __('teacher.profile.socials.remove_confirm_text') }}`,
                        confirmButtonText: "{{ __('teacher.profile.socials.yes_remove') }}",
                        cancelButtonText: "{{ __('teacher.profile.socials.cancel') }}"
                    }
                    confirmSweetAlert(configAlert, () => {
                        this.items[index].visible = false;
                        this.items[index].value = '';
                        showToast("success", "{{ __('teacher.profile.socials.remove_success') }}")
                    });
                }
            }
        }
    </script>

@endsection
