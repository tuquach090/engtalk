@php
    // Chia lịch theo Session nhờ Accessor trong Model Schedule
    $morning = $schedules->where('session', 'morning');
    $afternoon = $schedules->where('session', 'afternoon');
    $evening = $schedules->where('session', 'evening');
@endphp

<div class="flex-1 bg-gray-50/50 rounded-3xl p-6 border border-gray-50">
    <div class="flex items-center justify-between mb-6">
        <h4 class="font-bold text-gray-900 flex items-center gap-2">
            <i class="fa-solid fa-calendar-day text-blue-500"></i>
            Khung giờ sẵn có
        </h4>
        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Múi giờ: (GMT+7)</span>
    </div>

    @if ($schedules->isEmpty())
        <div class="text-center py-8">
            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-300">
                <i class="fa-regular fa-calendar-xmark text-xl"></i>
            </div>
            <p class="text-sm font-medium text-gray-500">Giáo viên chưa mở lịch trong ngày này.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

            @if ($morning->isNotEmpty())
                <div class="space-y-3">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-sun text-orange-400"></i> Sáng
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @include('client.booking.partials.time_slots', ['slots' => $morning])
                    </div>
                </div>
            @endif

            @if ($afternoon->isNotEmpty())
                <div class="space-y-3">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-cloud-sun text-blue-400"></i> Chiều
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @include('client.booking.partials.time_slots', ['slots' => $afternoon])
                    </div>
                </div>
            @endif

            @if ($evening->isNotEmpty())
                <div class="space-y-3">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-moon text-indigo-400"></i> Tối
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @include('client.booking.partials.time_slots', ['slots' => $evening])
                    </div>
                </div>
            @endif

        </div>
    @endif
</div>
