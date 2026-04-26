                {{-- BẢNG 1: LỊCH SỬ BOOKING --}}
                <div class="bg-white rounded-[1.5rem] border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                    <div
                        class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                                <i class="fa-regular fa-calendar-check"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-base">Lịch sử Đặt Lịch</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Tổng cộng <span
                                        class="font-bold text-blue-600">{{ $bookings->total() }}</span> ca học</p>
                            </div>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('admin.students.detail', $student->id) }}"
                        class="p-4 bg-gray-50/50 border-b border-gray-100 flex flex-wrap gap-3 items-center">
                        <label class="text-xs font-bold text-gray-500">Bộ lọc:</label>
                        <input type="date" name="b_date" value="{{ request('b_date') }}"
                            class="text-xs border-gray-200 rounded focus:ring-blue-500 py-1.5 px-3 w-32">
                        <input type="text" name="b_teacher" value="{{ request('b_teacher') }}"
                            placeholder="Tên Giáo viên..."
                            class="text-xs border-gray-200 rounded focus:ring-blue-500 py-1.5 px-3 w-40">
                        <input type="text" name="b_course" value="{{ request('b_course') }}"
                            placeholder="Khóa học..."
                            class="text-xs border-gray-200 rounded focus:ring-blue-500 py-1.5 px-3 w-40">
                        <select name="b_status"
                            class="text-xs border-gray-200 rounded focus:ring-blue-500 py-1.5 px-3 w-40">
                            <option value="">-- Trạng thái --</option>
                            @foreach ($bookingStatuses as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('b_status') == (string) $key ? 'selected' : '' }}>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold rounded text-xs py-1.5 px-4 shadow-sm transition">Lọc</button>
                        <a href="{{ route('admin.students.detail', $student->id) }}"
                            class="text-xs text-blue-600 hover:underline">Xóa lọc</a>
                    </form>

                    <div class="overflow-x-auto min-h-[300px]">
                        @if ($bookings->isEmpty())
                            <div class="p-8 text-center text-gray-500 bg-white">Chưa có lịch sử học tập khớp với tìm kiếm!
                            </div>
                        @else
                            <table class="w-full text-sm text-left whitespace-nowrap bg-white">
                                <thead class="bg-gray-50/80 border-b border-gray-100">
                                    <tr>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                            Ngày / Giờ</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                            Giáo viên</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                            Khóa học</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                            Ghi chú HV</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider text-center">
                                            Trạng thái</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider min-w-[150px]">
                                            Ghi chú Hủy</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider text-right">
                                            Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($bookings as $booking)
                                        <tr class="hover:bg-blue-50/10 transition">
                                            <td class="px-6 py-4">
                                                @if ($booking->schedule)
                                                    <div class="font-bold text-gray-900">
                                                        {{ $booking->schedule->formatted_date }}</div>
                                                    <div class="text-[11px] font-bold text-blue-500 mt-0.5"><i
                                                            class="fa-regular fa-clock mr-1"></i>{{ $booking->schedule->formatted_time }}
                                                        - {{ $booking->schedule->formatted_end_time }}</div>
                                                @else
                                                    <div class="text-xs text-red-500 italic">Không tìm thấy ca học</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @if ($booking->teacher)
                                                    <div class="flex items-center gap-2.5">
                                                        <img src="{{ $booking->teacher->avatar_url }}"
                                                            class="w-8 h-8 rounded-full border border-gray-100 shadow-sm object-cover">
                                                        <div>
                                                            <p class="font-bold text-gray-800 text-xs">
                                                                {{ $booking->teacher->name }}</p>
                                                            <p class="text-[10px] text-gray-400">Giáo viên</p>
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @if ($booking->enrollment && $booking->enrollment->course)
                                                    <span
                                                        class="text-xs font-bold text-gray-800 block truncate max-w-[200px]"
                                                        title="{{ $booking->enrollment->course->name }}">{{ $booking->enrollment->course->name }}</span>
                                                @endif
                                                @if ($booking->enrollment_id)
                                                    <span
                                                        class="text-[10px] text-gray-400 font-mono">#DH{{ $booking->enrollment_id }}</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @if ($booking->note)
                                                    <div class="text-[11px] text-gray-600 italic whitespace-pre-wrap max-w-[180px] line-clamp-2" title="{{ $booking->note }}">{{ $booking->note }}</div>
                                                @else
                                                    <span class="text-gray-300">-</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="relative inline-block text-left">
                                                    <div class="inline-flex rounded-lg shadow-sm relative">
                                                        <div
                                                            class="px-2.5 py-1 text-[11px] font-bold rounded-l-lg border border-r-0 {{ $booking->dropdown_bg_color }} flex items-center justify-center min-w-[75px]">
                                                            {{ $booking->ui_badge->text ?? 'Unknown' }}
                                                        </div>
                                                        <button type="button"
                                                            @click="toggleDropdown({{ $booking->id }})"
                                                            @click.away="if(activeDropdown === {{ $booking->id }}) activeDropdown = null"
                                                            class="px-1.5 py-1 text-[10px] rounded-r-lg border border-l border-white/50 {{ $booking->dropdown_caret_color }} focus:outline-none focus:ring-1 focus:ring-blue-500 shadow-sm flex items-center justify-center transition-colors">
                                                            <i class="fa-solid fa-chevron-down"></i>
                                                        </button>
                                                    </div>

                                                    <div x-show="activeDropdown === {{ $booking->id }}"
                                                        style="display: none;"
                                                        class="absolute right-0 z-50 {{ $loop->remaining < 2 && $bookings->count() > 2 ? 'bottom-full mb-1 origin-bottom-right' : 'mt-1 origin-top-right' }} w-44 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden">
                                                        <div class="py-1">
                                                            @if ($booking->status === $statusCompleted)
                                                                <a href="#"
                                                                    @click.prevent="openCancelModal('{{ route('admin.bookings.changeStatus', $booking->id) }}'); activeDropdown = null;"
                                                                    class="block px-4 py-2 text-[11px] text-red-600 hover:bg-red-50 font-bold transition"><i
                                                                        class="fa-solid fa-ban w-4 text-center mr-1"></i>Hủy
                                                                    ca học</a>
                                                                @if (!$booking->has_started)
                                                                    <a href="#"
                                                                        @click.prevent="openConfirm({
                                                                            action: '{{ route('admin.bookings.changeStatus', $booking->id) }}',
                                                                            method: 'PATCH',
                                                                            type: 'warning',
                                                                            title: 'Xác nhận thay đổi?',
                                                                            message: `Bạn có chắc chắn muốn chuyển trạng thái ca học này về <b>Đã đặt</b>?`,
                                                                            buttonText: 'Cập nhật',
                                                                            body: { status: '{{ $statusBooked }}' }
                                                                        }); activeDropdown = null;"
                                                                        class="block px-4 py-2 text-[11px] text-blue-600 hover:bg-blue-50 font-bold transition"><i
                                                                            class="fa-solid fa-rotate-left w-4 text-center mr-1"></i>Chuyển
                                                                        về Đã đặt</a>
                                                                @endif
                                                            @elseif ($booking->status === $statusCancelled)
                                                                <a href="#"
                                                                    @click.prevent="openConfirm({
                                                                        action: '{{ route('admin.bookings.changeStatus', $booking->id) }}',
                                                                        method: 'PATCH',
                                                                        type: 'success',
                                                                        title: 'Xác nhận hoàn thành?',
                                                                        message: `Bạn muốn xác nhận ca học này <b>Đã hoàn thành</b>? Hệ thống sẽ trừ đi 1 buổi học.`,
                                                                        buttonText: 'Xác nhận',
                                                                        body: { status: '{{ $statusCompleted }}' }
                                                                    }); activeDropdown = null;"
                                                                    class="block px-4 py-2 text-[11px] text-green-600 hover:bg-green-50 font-bold transition"><i
                                                                        class="fa-solid fa-check w-4 text-center mr-1"></i>Đã
                                                                    hoàn thành</a>
                                                                @if (!$booking->has_started)
                                                                    <a href="#"
                                                                        @click.prevent="openConfirm({
                                                                            action: '{{ route('admin.bookings.changeStatus', $booking->id) }}',
                                                                            method: 'PATCH',
                                                                            type: 'warning',
                                                                            title: 'Khôi phục ca học?',
                                                                            message: `Bạn có chắc chắn muốn khôi phục ca học này về trạng thái <b>Đã đặt</b>? Hệ thống sẽ tự động trừ đi 1 buổi học.`,
                                                                            buttonText: 'Khôi phục',
                                                                            body: { status: '{{ $statusBooked }}' }
                                                                        }); activeDropdown = null;"
                                                                        class="block px-4 py-2 text-[11px] text-blue-600 hover:bg-blue-50 font-bold transition"><i
                                                                            class="fa-solid fa-rotate-left w-4 text-center mr-1"></i>Chuyển
                                                                        về Đã đặt</a>
                                                                @endif
                                                            @else
                                                                <a href="#"
                                                                    @click.prevent="openConfirm({
                                                                        action: '{{ route('admin.bookings.changeStatus', $booking->id) }}',
                                                                        method: 'PATCH',
                                                                        type: 'success',
                                                                        title: 'Xác nhận hoàn thành?',
                                                                        message: `Bạn muốn xác nhận ca học này <b>Đã hoàn thành</b>?`,
                                                                        buttonText: 'Xác nhận',
                                                                        body: { status: '{{ $statusCompleted }}' }
                                                                    }); activeDropdown = null;"
                                                                    class="block px-4 py-2 text-[11px] text-green-600 hover:bg-green-50 font-bold transition"><i
                                                                        class="fa-solid fa-check w-4 text-center mr-1"></i>Đã
                                                                    hoàn thành</a>
                                                                <a href="#"
                                                                    @click.prevent="openCancelModal('{{ route('admin.bookings.changeStatus', $booking->id) }}'); activeDropdown = null;"
                                                                    class="block px-4 py-2 text-[11px] text-red-600 hover:bg-red-50 font-bold transition"><i
                                                                        class="fa-solid fa-ban w-4 text-center mr-1"></i>Hủy
                                                                    ca học</a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                @if ($booking->status === $statusCancelled)
                                                    <div>
                                                        <div class="text-[11px] font-bold text-red-600 mb-0.5">
                                                            <i
                                                                class="fa-solid fa-circle-exclamation mr-1"></i>{{ $cancelReasons[$booking->cancel_reason] ?? 'Không xác định' }}
                                                        </div>
                                                        @if ($booking->cancel_note)
                                                            <div class="text-[10px] text-gray-500 italic max-w-[180px] truncate"
                                                                title="{{ $booking->cancel_note }}">
                                                                "{{ $booking->cancel_note }}"
                                                            </div>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-gray-300">-</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <button type="button"
                                                    data-review="{{ $booking->review ? json_encode($booking->review) : 'null' }}"
                                                    data-evaluation="{{ $booking->evaluation ? json_encode($booking->evaluation) : 'null' }}"
                                                    @click="openReviewModal({{ $booking->id }}, JSON.parse($el.dataset.review), JSON.parse($el.dataset.evaluation))"
                                                    class="px-3 py-1.5 bg-blue-50 text-blue-600 font-bold rounded-lg hover:bg-blue-100 transition text-[10px] border border-blue-100 shadow-sm flex items-center gap-1.5 ml-auto">
                                                    <i class="fa-solid fa-star-half-stroke"></i> Xem đánh giá
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                    <div class="p-4 border-t border-gray-100 bg-white">
                        {{ $bookings->appends(request()->except('b_page'))->links() }}
                    </div>
                </div>
