<section id="basic-info" class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8 scroll-mt-32">
    <div class="p-8">
        <header class="mb-8 border-b border-gray-50 pb-6">
            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-address-card text-blue-600"></i>
                {{ __('teacher.profile.basic.title') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                {{ __('teacher.profile.basic.subtitle') }}
            </p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

            <div x-data="handleUploadAvatar()"
                class="md:col-span-4 flex flex-col items-center border-r border-gray-50 pr-0 md:pr-8">

                <label for="avatar_upload" class="relative w-40 h-40 group cursor-pointer mb-4">
                    <img :src="avatarPreview"
                        class="w-full h-full rounded-full object-cover border-4 border-white shadow-xl shadow-blue-50 transition-all duration-300 group-hover:border-blue-200">

                    <div
                        class="absolute inset-0 rounded-full bg-black/40 hidden group-hover:flex flex-col items-center justify-center transition-all">
                        <i class="fa-solid fa-camera text-white text-3xl mb-1 drop-shadow-md"></i>
                        <span class="text-white text-xs font-bold uppercase tracking-wider">{{ __('teacher.profile.basic.change_avatar') }}</span>
                    </div>
                </label>

                <input type="file" id="avatar_upload" name="avatar"
                    accept="image/jpeg, image/png, image/webp, image/gif" class="hidden"
                    @change="updatePreview($event)">

                <p class="text-xs text-center text-gray-400">
                    {{ __('teacher.profile.basic.click_to_change') }}<br>
                    {{ __('teacher.profile.basic.avatar_note') }}
                </p>

                @error('avatar')
                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="md:col-span-8 space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">{{ __('teacher.profile.basic.full_name') }}</label>
                        <input type="text" name="name" value="{{ old('name', $teacher->name) }}"
                            class="w-full px-5 py-3.5 bg-gray-50 border rounded-2xl focus:bg-white focus:ring-4 transition-all placeholder-gray-400 
                            @error('name') border-red-500 focus:border-red-500 focus:ring-red-50 text-red-900 @else border-gray-100 focus:border-blue-600 focus:ring-blue-50 @enderror"
                            placeholder="{{ __('teacher.profile.basic.enter_name') }}">

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-700">{{ __('teacher.profile.basic.login_email') }}</label>
                        <div class="relative">
                            <input type="hidden" name="email" value="{{ $teacher->email }}">
                            <input value="{{ $teacher->email }}" disabled
                                class="w-full px-5 py-3.5 bg-gray-100 border border-gray-100 rounded-2xl text-gray-500 cursor-not-allowed">
                            <i class="fa-solid fa-lock absolute right-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">{{ __('teacher.profile.basic.country') }}</label>
                    <div class="relative">
                        <select name="country"
                            class="select2 w-full px-5 py-3.5 bg-gray-50 border rounded-2xl focus:bg-white focus:ring-4 transition-all appearance-none
                            @error('country') border-red-500 focus:border-red-500 focus:ring-red-50 @else border-gray-100 focus:border-blue-600 focus:ring-blue-50 @enderror">
                            @foreach ($countries as $county)
                                <option value="{{ $county->code }}" @selected(old('country', $teacher->profile->country) == $county->code)>
                                    {{ $county->name }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>

                    @error('country')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>
    </div>
</section>
