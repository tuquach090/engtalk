     <div data-aos="fade-right" data-aos-duration="800" data-aos-delay="200"
         class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
         <div class="flex items-center justify-between mb-4">
             <h4 class="font-bold text-gray-900 flex items-center gap-2">
                 <i class="fa-solid fa-layer-group text-blue-600"></i> Gói học của tôi
             </h4>
         </div>
         <div class="space-y-5">
             @forelse ($enrollments as $enrollment)
                 @php
                     $statusEnrollment = $enrollment->status_label;
                 @endphp
                 <div class="{{ $statusEnrollment->classes }}">
                     <div class="flex justify-between items-start mb-2">
                         <div class="flex items-center gap-3">
                             <div
                                 class="w-8 h-8 rounded-lg bg-{{ $statusEnrollment->color }}-50 text-{{ $statusEnrollment->color }}-600 flex items-center justify-center shrink-0">
                                 <i class="fa-solid fa-box-open text-xs"></i>
                             </div>
                             <div>
                                 <p
                                     class="text-sm font-bold text-gray-900 leading-tight group-hover:text-{{ $statusEnrollment->color }}-600 transition">
                                     {{ $enrollment->course_name }}</p>

                                 <span
                                     class="text-[10px] font-bold bg-{{ $statusEnrollment->color }}-100 text-{{ $statusEnrollment->color }}-700 px-1.5 py-0.5 rounded">{{ $statusEnrollment->name }}</span>
                             </div>
                         </div>

                     </div>
                     <div class="w-full bg-gray-100 rounded-full h-1.5 mb-2">

                         <div class="bg-{{ $statusEnrollment->color }}-600 h-1.5 rounded-full"
                             style="width: {{ $enrollment->percent_remaining }}%"></div>
                     </div>
                     <div class="flex items-center justify-between">
                         <div class="flex items-center justify-between text-xs">
                             <span class="text-gray-500 flex items-center gap-1"><i class="fa-regular fa-clock"></i>
                                 Hết hạn: {{ $enrollment->expired_at->format('d/m/Y') }}</span>
                         </div>
                         <div class="flex items-center justify-between">
                             <p class="text-xs font-black text-gray-900 me-2">
                                 {{ $enrollment->remaining_sessions }}<span
                                     class="text-gray-400 text-xs font-medium">/{{ $enrollment->total_sessions }}</span>
                             </p>
                             <p class="text-[10px] text-gray-500 font-bold">buổi</p>
                         </div>
                     </div>
                 </div>
                 @if (!$loop->last)
                     <div class="border-t border-gray-50"></div>
                 @endif
             @empty
                 <div class="text-center py-8 text-gray-400">
                     <i class="fa-solid fa-box-open text-4xl mb-3 opacity-50"></i>
                     <p class="text-sm">Bạn chưa có gói học nào.</p>
                 </div>
             @endforelse

             <div class="flex justify-end">
                 {{ $enrollments->links('vendor.pagination.client-small') }}
             </div>
         </div>
     </div>
