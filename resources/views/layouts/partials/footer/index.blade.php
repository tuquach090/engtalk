   <footer class="bg-gray-900 text-white border-t border-gray-800 pt-16 pb-8">
       <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
           <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
               <div class="col-span-1 md:col-span-1">
                   <a href="{{ route('home') }}"
                       class="text-3xl font-black text-blue-500 tracking-tighter mb-4 block">EngTalk</a>
                   <p class="text-gray-400 text-sm leading-relaxed mb-6">
                       Nền tảng giáo dục công nghệ cao, kết nối người học và giáo viên toàn cầu.
                   </p>
                   <div class="flex space-x-4">
                       @if (isset($globalData['socials']) && $globalData['socials'])
                           @foreach ($globalData['socials'] as $social)
                               <a href="{{ $social['url'] }}" target="_blank"
                                   class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 transition"><i
                                       class="{{ $social['icon'] }}"></i></a>
                           @endforeach
                       @endif
                   </div>
               </div>

               @include('layouts.partials.menu.footer-menu-1')
               @include('layouts.partials.menu.footer-menu-2')

               <div>
                   <h4 class="font-bold text-lg mb-6">Liên hệ</h4>
                   <ul class="space-y-3 text-gray-400 text-sm">
                       <li class="flex items-start gap-3"><i class="fa-solid fa-location-dot mt-1 text-blue-500"></i>
                           {{ $globalData['settings']['address'] ?? '123 Đường ABC, Quận 1, TP.HCM' }}</li>
                       <li class="flex items-start gap-3"><i
                               class="fa-solid fa-phone mt-1 text-blue-500"></i>{{ $globalData['settings']['hotline'] ?? '1900 1234 5678' }}
                       </li>
                       <li class="flex items-start gap-3"><i class="fa-solid fa-envelope mt-1 text-blue-500"></i>
                           {{ $globalData['settings']['email'] ?? 'support@engtalk.vn' }} </li>
                   </ul>
               </div>
           </div>

           <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-xs">
               © 2025 EngTalk Education. All rights reserved. Designed with <i
                   class="fa-solid fa-heart text-red-500"></i> by TuQuach.
           </div>
       </div>
   </footer>
