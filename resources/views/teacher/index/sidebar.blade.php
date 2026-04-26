  <div class="lg:col-span-4 space-y-6">

      {{-- 6. PROFILE CARD --}}
      <div
          class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 text-center relative overflow-hidden group">
          {{-- Background trang trí phía trên với Gradient nhẹ --}}
          <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-b from-indigo-50/80 to-transparent"></div>

          <div class="relative z-10 mt-4">
              {{-- Avatar Container với chấm Online/Offline --}}
              <div class="relative inline-block mb-4">
                  <div class="p-1 bg-white rounded-full shadow-sm ring-1 ring-gray-100">
                      <img src="{{ $teacher->avatar_url }}"
                          class="w-24 h-24 rounded-full object-cover border-2 border-white">
                  </div>
                  {{-- Status Online gọn gàng --}}
                  <span
                      class="absolute bottom-1 right-2 w-5 h-5 bg-green-500 border-4 border-white rounded-full shadow-sm animate-pulse"
                      title="Online"></span>
              </div>

              {{-- Tên và Chức danh chính --}}
              <div class="mb-4">
                  <h3
                      class="text-xl font-black text-gray-900 leading-tight group-hover:text-indigo-600 transition-colors">
                      {{ $teacher->name }}</h3>
                  <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-[0.2em] mt-1">
                      {{ __('teacher.profile.role_label') }}
                  </p>
              </div>

              {{-- Danh sách bằng cấp / Job Titles --}}
              <div class="flex flex-wrap justify-center gap-2 px-2">
                  @foreach ($teacher->profile->job_titles as $job_title)
                      <span
                          class="px-3 py-1.5 bg-gray-50 text-gray-600 text-[10px] font-bold rounded-xl border border-gray-100 flex items-center gap-1.5 transition-all group-hover:bg-white group-hover:border-indigo-100 group-hover:shadow-sm">
                          <i class="fa-solid fa-graduation-cap text-indigo-400"></i> {{ $job_title }}
                      </span>
                  @endforeach
              </div>
          </div>

          {{-- Nút Chỉnh sửa ở góc - Style Glassmorphism --}}
          <div class="absolute top-4 right-4 z-20">
              <a href="{{ route('teacher.profile') }}"
                  class="w-9 h-9 flex items-center justify-center rounded-full bg-white/60 backdrop-blur-md text-gray-400 hover:text-indigo-600 hover:bg-white shadow-sm transition-all border border-transparent hover:border-indigo-100"
                  title="Chỉnh sửa hồ sơ">
                  <i class="fa-solid fa-user-gear text-xs"></i>
              </a>
          </div>
      </div>


      {{-- 7. RECENT FEEDBACK: Đánh giá gần đây từ học viên --}}
      <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
          <h4 class="font-bold text-gray-900 mb-4 flex items-center justify-between">
              <div class="flex items-center gap-2">
                  <i class="fa-solid fa-comment-dots text-pink-500"></i> Feedback mới nhất
              </div>
              {{-- Tận dụng luôn reviews_count từ Controller --}}
              <span class="text-[10px] bg-pink-50 text-pink-600 px-2 py-0.5 rounded-lg">
                  {{ $teacher->reviews_count }} nhận xét
              </span>
          </h4>

          <div class="space-y-4">
              @forelse ($recentReviews as $review)
                  <div
                      class="p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:bg-white hover:shadow-md hover:border-pink-100 transition-all duration-300">
                      <div class="flex items-center justify-between mb-3">
                          <div class="flex items-center gap-2">
                              {{-- Avatar học viên --}}
                              <img src="{{ $review->student->avatar_url }}"
                                  class="w-7 h-7 rounded-full border border-white shadow-sm">
                              <div class="flex flex-col">
                                  <span
                                      class="text-xs font-black text-gray-900 leading-none">{{ $review->student->name }}</span>
                                  <span
                                      class="text-[9px] text-gray-400 mt-0.5">{{ $review->created_at->diffForHumans() }}</span>
                              </div>
                          </div>

                          {{-- Render sao --}}
                          <div class="flex text-yellow-400 text-[9px] gap-0.5">
                              @for ($i = 1; $i <= 5; $i++)
                                  <i class="{{ $i <= $review->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                              @endfor
                          </div>
                      </div>

                      {{-- Nội dung feedback full (Đã gỡ line-clamp-2) --}}
                      <div
                          class="text-[11px] text-gray-600 italic leading-relaxed bg-white/50 p-3 rounded-xl border border-gray-100/50">
                          "{{ $review->content }}"
                      </div>
                  </div>
              @empty
                  <div class="text-center py-8">
                      <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                          <i class="fa-solid fa-comment-slash text-gray-300"></i>
                      </div>
                      <p class="text-xs text-gray-400 font-medium">Chưa có đánh giá nào từ học viên.</p>
                  </div>
              @endforelse
          </div>

          {{-- Hiển thị thanh phân trang của Laravel --}}
          @if ($recentReviews->hasPages())
              <div class="mt-6 border-t border-gray-50 pt-4">
                  {{ $recentReviews->appends(request()->except('reviews_page'))->links('vendor.pagination.client-small') }}
              </div>
          @endif

      </div>

      {{-- Card 2: Rating --}}
      <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-gray-100 flex items-center gap-4">
          <div
              class="w-14 h-14 rounded-2xl bg-yellow-50 text-yellow-500 flex items-center justify-center text-2xl shrink-0">
              <i class="fa-solid fa-star"></i>
          </div>
          <div>
              <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wider">Đánh giá TB</p>
              <h3 class="text-2xl font-black text-gray-900 mt-0.5">
                  {{ number_format($teacher->reviews_avg_rating ?? 0, 1) }}<span
                      class="text-sm text-gray-400 font-medium">/5.0</span>
              </h3>
          </div>
      </div>

  </div>
