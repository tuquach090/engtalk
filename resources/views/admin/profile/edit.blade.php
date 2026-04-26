@extends('layouts.admin')

@section('title', 'Trang Cá Nhân')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-black text-gray-800">Trang Cá Nhân</h2>
    <p class="text-gray-500 text-sm mt-1">Cập nhật thông tin tài khoản và mật khẩu của bạn.</p>
</div>

<div class="max-w-4xl bg-white rounded-[2rem] shadow-sm border border-gray-100 p-8">
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="flex flex-col md:flex-row gap-8 mb-8">
            <!-- Avatar Section -->
            <div class="flex flex-col items-center gap-4 shrink-0">
                <div class="relative group cursor-pointer">
                    <img id="avatarPreview" src="{{ $admin->avatar_url }}" 
                         alt="Avatar" class="w-32 h-32 rounded-full object-cover shadow-md border-4 border-white group-hover:opacity-75 transition">
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <span class="bg-black/50 text-white px-3 py-1 text-xs rounded-full"><i class="fa-solid fa-camera mr-1"></i> Đổi</span>
                    </div>
                    <input type="file" name="avatar" id="avatarInput" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" onchange="previewImage(this)">
                </div>
                <p class="text-xs text-gray-400 text-center">Định dạng hỗ trợ: JPG, PNG, WEBP.<br>Tối đa 2MB.</p>
                @error('avatar')
                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                @enderror
            </div>

            <!-- Info Section -->
            <div class="flex-1 space-y-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
                    @error('name')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
                    @error('email')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone & Address -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone', $admin->adminProfile->phone ?? '') }}" placeholder="0xxx xxx xxx" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                        @error('phone')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ</label>
                        <input type="text" name="address" value="{{ old('address', $admin->adminProfile->address ?? '') }}" placeholder="TP. Hồ Chí Minh" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                        @error('address')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Bio -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Giới thiệu bản thân</label>
                    <textarea name="bio" rows="3" placeholder="Viết vài dòng giới thiệu về bạn..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none">{{ old('bio', $admin->adminProfile->bio ?? '') }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-8 mt-8 space-y-6">
            <h3 class="text-lg font-bold text-gray-800">Đổi Mật Khẩu (Tùy chọn)</h3>
            <p class="text-xs text-gray-500">Chỉ điền nếu bạn muốn thay đổi mật khẩu hiện tại. Bỏ trống nếu không muốn đổi.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu mới</label>
                    <input type="password" name="password" placeholder="Tối thiểu 8 ký tự" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                    @error('password')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nhập lại mật khẩu mới</label>
                    <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                </div>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-8 mt-8 flex justify-end gap-3">
            <button type="reset" class="px-6 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition text-sm">Hủy bỏ</button>
            <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 text-sm">Lưu thay đổi</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
