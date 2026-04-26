@foreach ($slots as $slot)
    @php
        $time = $slot->formatted_time;
        $teacherName = $slot->teacher->name ?? 'Giáo viên';
        $teacherId = $slot->teacher_id;
    @endphp

    @if ($slot->status === $statusAvailable && !$slot->is_past_booking_time)
        <button @click="openConfirmModal('{{ $time }}', '{{ $teacherName }}', '{{ $teacherId }}')"
            class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-blue-600 hover:text-white transition-all duration-300 hover:-translate-y-0.5 shadow-sm">
            {{ $time }}
        </button>
    @elseif ($slot->status === $statusAvailable && $slot->is_past_booking_time)
        <button disabled title="Đã qua thời gian cho phép đặt lịch"
            class="px-4 py-2 bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl text-xs font-medium text-slate-400 cursor-not-allowed relative overflow-hidden group">
            <span class="group-hover:invisible transition-all">{{ $time }}</span>
            <div
                class="absolute inset-0 flex items-center justify-center bg-slate-100/80 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <i class="fa-solid fa-clock-rotate-left text-slate-500 text-sm"></i>
            </div>
        </button>
    @elseif ($slot->status === $statusBooked)
        <button disabled title="Đã có học viên đặt ca này"
            class="px-4 py-2 bg-red-50 border border-red-100 rounded-xl text-xs font-bold text-red-400 cursor-not-allowed opacity-80 relative overflow-hidden group">
            {{ $time }}
            <div
                class="absolute inset-0 flex items-center justify-center bg-red-50 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                <i class="fa-solid fa-lock text-red-300"></i>
            </div>
        </button>
    @else
        <button disabled title="Ca này không khả dụng"
            class="px-4 py-2 bg-transparent border border-gray-100 rounded-xl text-xs font-medium text-gray-300 line-through cursor-not-allowed">
            {{ $time }}
        </button>
    @endif
@endforeach
