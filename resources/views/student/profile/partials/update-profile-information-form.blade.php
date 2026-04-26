<section>
    <header class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Thông tin cá nhân</h2>
        <p class="mt-1 text-sm text-gray-500">Cập nhật thông tin định danh và hồ sơ cá nhân của bạn.</p>
    </header>

    {{-- Form chính --}}
    <form method="post" action="{{ route('student.profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="flex items-center gap-6 p-4 bg-blue-50/50 rounded-3xl border border-blue-100" x-data="handleUploadAvatar()">
            <div class="relative group shrink-0">
                <img id="avatar-preview" :src="avatarPreview"
                    class="w-20 h-20 rounded-2xl object-cover border-4 border-white shadow-md transition group-hover:scale-105">

                <label for="avatar"
                    class="absolute inset-0 flex items-center justify-center bg-black/30 text-white opacity-0 group-hover:opacity-100 transition rounded-2xl cursor-pointer backdrop-blur-[1px]">
                    <i class="fa-solid fa-camera text-xl"></i>
                </label>
                <input id="avatar" name="avatar" type="file" class="hidden"
                    accept="image/jpeg, image/png, image/webp, image/gif" @change="updatePreview($event)">
            </div>
            <div>
                <h3 class="font-bold text-gray-900 text-sm">Ảnh đại diện</h3>
                <p class="text-xs text-gray-500 mt-1">Hỗ trợ PNG, JPG (Tối đa 2MB).</p>
            </div>
            @error('avatar')
                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Họ và tên</label>
                <input name="name" type="text" value="{{ old('name', $user->name) }}" required
                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all font-bold text-gray-800">
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div x-data="{
                countdown: 0,
                startTimer() {
                    this.countdown = 60;
                    let interval = setInterval(() => {
                        this.countdown--;
                        if (this.countdown <= 0) clearInterval(interval);
                    }, 1000);
                }
            }" x-init="@if(session('status') === 'verification-link-sent')
            startTimer()
            @endif">

                <label class="block mb-2 text-sm font-bold text-gray-700">
                    Địa chỉ Email
                    @if ($user->hasVerifiedEmail())
                        <span
                            class="ml-2 text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold uppercase tracking-wide">
                            <i class="fa-solid fa-circle-check"></i> Đã xác thực
                        </span>
                    @else
                        <span
                            class="ml-2 text-[10px] bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full font-bold animate-pulse uppercase tracking-wide">
                            <i class="fa-solid fa-triangle-exclamation"></i> Chưa xác thực
                        </span>
                    @endif
                </label>

                <div class="relative">
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required
                        @if ($user->hasVerifiedEmail()) readonly @endif
                        class="w-full px-5 py-3.5 border rounded-2xl transition-all font-medium
                        {{ $user->hasVerifiedEmail()
                            ? 'bg-gray-100 border-gray-200 text-gray-500 cursor-not-allowed focus:ring-0 select-none'
                            : 'bg-gray-50 border-gray-100 text-gray-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50' }}">

                    <div class="absolute right-5 top-1/2 -translate-y-1/2">
                        @if ($user->hasVerifiedEmail())
                            <i class="fa-solid fa-lock text-gray-400" title="Email đã xác thực không thể thay đổi"></i>
                        @else
                            <i class="fa-solid fa-pen text-gray-400"></i>
                        @endif
                    </div>
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Số điện thoại</label>
                <input name="phone" type="text" value="{{ old('phone', $user->studentProfile->phone ?? '') }}"
                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all text-gray-800 font-medium"
                    placeholder="0912...">
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Ngày sinh</label>
                <input name="date_of_birth" type="date"
                    value="{{ old('date_of_birth', $user->studentProfile->date_of_birth?->format('Y-m-d') ?? '') }}"
                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all text-gray-800 font-medium">
                <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
            </div>

            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Giới tính</label>
                <div class="relative">
                    <select name="gender"
                        class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all appearance-none text-gray-800 font-medium cursor-pointer">
                        <option value="">-- Chọn --</option>
                        <option value="male"
                            {{ old('gender', $user->studentProfile->gender ?? '') == 'male' ? 'selected' : '' }}>Nam
                        </option>
                        <option value="female"
                            {{ old('gender', $user->studentProfile->gender ?? '') == 'female' ? 'selected' : '' }}>Nữ
                        </option>
                        <option value="other"
                            {{ old('gender', $user->studentProfile->gender ?? '') == 'other' ? 'selected' : '' }}>
                            Khác</option>
                    </select>
                    <i
                        class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('gender')" />
            </div>
        </div>

        <div>
            <label class="block mb-2 text-sm font-bold text-gray-700">Địa chỉ liên hệ</label>
            <input name="address" type="text" value="{{ old('address', $user->studentProfile->address ?? '') }}"
                class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all text-gray-800 font-medium"
                placeholder="Số nhà, tên đường, phường/xã...">
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
            <button type="submit"
                class="px-8 py-3.5 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-100 hover:bg-blue-700 active:scale-95 transition-all">
                Lưu thay đổi
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-bold text-green-600 flex items-center gap-2 bg-green-50 px-4 py-2 rounded-xl border border-green-100">
                    <i class="fa-solid fa-circle-check"></i> Đã cập nhật hồ sơ thành công!
                </p>
            @endif
        </div>
    </form>
</section>
