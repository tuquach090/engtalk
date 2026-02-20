   {{-- Chuẩn bị dữ liệu cho AlpineJS --}}
   @php
       $savedSocials = $teacher->profile->socials ?? [];
       $allSocials = $SocialMedia::socials();

       // Map dữ liệu để tạo mảng object cho JS
       $socialsJs = $allSocials
           ->map(function ($item) use ($savedSocials) {
               $hasValue = isset($savedSocials[$item->id]) && !empty($savedSocials[$item->id]);
               return [
                   'id' => $item->id,
                   'name' => $item->name,
                   'icon' => $item->icon,
                   'color' => $item->color,
                   'placeholder' => $item->placeholder,
                   'value' => $savedSocials[$item->id] ?? '',
                   'visible' => $hasValue,
               ];
           })
           ->values();

   @endphp

   <section id="socials" class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8 scroll-mt-32"
       x-data="socialMediaHandler({{ $socialsJs }})">

       <div class="p-8">

           <header class="mb-8 border-b border-gray-50 pb-6">
               <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                   <i class="fa-solid fa-share-nodes text-blue-600"></i>
                   {{ __('teacher.profile.socials.title') }}
               </h2>
               <p class="mt-1 text-sm text-gray-500">
                   {{ __('teacher.profile.socials.subtitle') }}
               </p>
           </header>
           <div class="bg-blue-50/50 rounded-2xl p-6 border border-blue-100 border-dashed">
               <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                   <i class="fa-solid fa-plus-circle text-blue-600"></i>
                   {{ __('teacher.profile.socials.add_profile') }}
               </h3>

               <div class="flex flex-col sm:flex-row gap-3">
                   <div class="relative flex-1">
                       <select x-model="selectedToAdd"
                           class="w-full px-5 py-3 bg-white border border-gray-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 appearance-none cursor-pointer">
                           <option value="" disabled selected>{{ __('teacher.profile.socials.select_platform') }}</option>

                           <template x-for="item in items">
                               <option :value="item.id" x-show="!item.visible" x-text="item.name"></option>
                           </template>
                       </select>
                       <i
                           class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                   </div>

                   <button type="button" @click="addSocial()" :disabled="!selectedToAdd"
                       :class="!selectedToAdd ? 'opacity-50 cursor-not-allowed bg-gray-300' :
                           'bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200'"
                       class="px-6 py-3 text-white font-bold rounded-xl transition-all active:scale-95 flex items-center justify-center gap-2">
                       {{ __('teacher.profile.socials.add_btn') }} <i class="fa-solid fa-plus"></i>
                   </button>
               </div>

               <p x-show="items.every(i => i.visible)" class="text-xs text-green-600 mt-3 font-medium">
                   <i class="fa-solid fa-check-double mr-1"></i> {{ __('teacher.profile.socials.all_added') }}
               </p>
           </div>

           <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

               <template x-for="(item, index) in items" :key="item.id">
                   <div x-show="item.visible" x-transition.duration.300ms>

                       <div class="flex justify-between items-center mb-2">
                           <label class="flex items-center gap-2 text-sm font-bold text-gray-700">
                               <i :class="item.icon + ' text-lg'" :style="'color: ' + item.color"></i>
                               <span x-text="item.name"></span>
                           </label>

                           <button type="button" @click="removeSocial(index)"
                               class="text-xs text-red-400 hover:text-red-600 font-medium hover:underline transition">
                               {{ __('teacher.profile.socials.remove') }}
                           </button>
                       </div>

                       <div class="relative group">
                           <input type="url" :name="'socials[' + item.id + ']'" x-model="item.value"
                               :placeholder="item.placeholder"
                               class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all placeholder-gray-400">

                           <div class="absolute right-4 top-1/2 -translate-y-1/2 text-green-500"
                               x-show="item.value.length > 5">
                               <i class="fa-solid fa-circle-check"></i>
                           </div>
                       </div>
                   </div>
               </template>

           </div>



       </div>
   </section>
