                {{-- BẢNG 2: GÓI HỌC (ENROLLMENTS) --}}
                <div
                    class="bg-white rounded-[1.5rem] border border-gray-200 shadow-sm overflow-hidden flex flex-col mt-6">
                    <div
                        class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-base">Gói Học Đã Mua</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Tổng cộng <span
                                        class="font-bold text-green-600">{{ $enrollments->total() }}</span> gói học</p>
                            </div>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('admin.students.detail', $student->id) }}"
                        class="p-4 bg-gray-50/50 border-b border-gray-100 flex flex-wrap gap-3 items-center">
                        <label class="text-xs font-bold text-gray-500">Bộ lọc:</label>
                        <input type="text" name="e_course" value="{{ request('e_course') }}"
                            placeholder="Tên Khóa học..."
                            class="text-xs border-gray-200 rounded focus:ring-green-500 py-1.5 px-3 w-64">
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-bold rounded text-xs py-1.5 px-4 shadow-sm transition">Lọc</button>
                        <a href="{{ route('admin.students.detail', ['student' => $student->id]) }}"
                            class="text-xs text-green-600 hover:underline">Xóa lọc</a>
                    </form>

                    <div class="overflow-x-auto min-h-[300px]">
                        @if ($enrollments->isEmpty())
                            <div class="p-8 text-center text-gray-500 bg-white">Chưa có gói học nào khớp với tìm kiếm!
                            </div>
                        @else
                            <table class="w-full text-sm text-left whitespace-nowrap bg-white">
                                <thead class="bg-gray-50/80 border-b border-gray-100">
                                    <tr>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                            Khóa học</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider text-center">
                                            Buổi (Còn/Tổng)</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider text-center">
                                            Hạn dùng</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider text-center">
                                            Trạng thái</th>
                                        <th
                                            class="px-6 py-3.5 text-[11px] font-bold text-gray-500 uppercase tracking-wider text-right">
                                            Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($enrollments as $enrollment)
                                        <tr class="hover:bg-green-50/10 transition" x-data="enrollmentRow({{ $enrollment->remaining_sessions }}, {{ $enrollment->total_sessions }}, '{{ $enrollment->expired_at_ymd }}')">
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-gray-900">
                                                    {{ $enrollment->course->name ?? ($enrollment->course_name ?? 'Không rõ khóa học') }}
                                                </div>
                                                <div class="flex gap-2 mt-1">
                                                    <span
                                                        class="bg-blue-50 text-blue-600 border border-blue-100 px-1.5 py-0.5 rounded text-[10px] font-mono">#DH{{ $enrollment->id }}</span>
                                                    <span class="text-[10px] text-gray-400"><i
                                                            class="fa-solid fa-bolt text-yellow-500 mr-0.5"></i>{{ $enrollment->created_at_dmy }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <div x-show="!editing">
                                                    <div class="inline-flex items-center gap-2">
                                                        <span class="text-base font-black"
                                                            :class="remainingSessions > 0 ? 'text-blue-600' : 'text-gray-400'"
                                                            x-text="remainingSessions"></span>
                                                        <span class="text-xs font-bold text-gray-400">/ <span
                                                                x-text="totalSessions"></span></span>
                                                    </div>
                                                    <div class="w-24 mx-auto mt-1">
                                                        <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                                            <div class="h-full rounded-full transition-all"
                                                                :class="remainingSessions > 0 ? 'bg-blue-500' : 'bg-gray-400'"
                                                                :style="'width: ' + (totalSessions > 0 ? ((totalSessions -
                                                                    remainingSessions) / totalSessions * 100) : 0) + '%'">
                                                            </div>
                                                        </div>
                                                        <p class="text-[10px] text-gray-400 text-center mt-0.5"><span
                                                                x-text="totalSessions > 0 ? Math.round(((totalSessions - remainingSessions) / totalSessions * 100)) : 0"></span>%
                                                            đã dùng</p>
                                                    </div>
                                                </div>
                                                <div x-show="editing" class="flex items-center justify-center gap-1"
                                                    style="display: none;">
                                                    <input type="number" x-model.number="remainingSessions"
                                                        class="w-12 px-1 py-1 text-xs font-bold border border-gray-200 rounded text-center focus:ring-1 focus:ring-blue-500">
                                                    <span class="text-xs text-gray-400 font-bold">/ <span
                                                            x-text="totalSessions"
                                                            class="text-gray-600 font-black"></span></span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <div x-show="!editing">
                                                    <div class="font-bold text-gray-800 inline-block"
                                                        x-text="expiredAt ? new Date(expiredAt).toLocaleDateString('en-GB') : 'Không có hạn'">
                                                    </div>
                                                </div>
                                                <div x-show="editing" style="display: none;">
                                                    <input type="date" x-model="expiredAt"
                                                        class="text-xs font-bold text-gray-700 px-2 py-1 border border-gray-200 rounded focus:ring-1 focus:ring-blue-500 w-full max-w-[130px] mx-auto block cursor-pointer">
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if ($enrollment->status_label)
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-{{ $enrollment->status_label->color }}-50 text-{{ $enrollment->status_label->color }}-600 text-[11px] font-bold rounded-lg border border-{{ $enrollment->status_label->color }}-200 shadow-sm">{{ $enrollment->status_label->name }}</span>
                                                @else
                                                    <span class="text-gray-500 text-xs">Unknown</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                @can('enrollments.edit')
                                                    @if (!$enrollment->is_refunded)
                                                    <div x-show="!editing">
                                                        <button type="button" @click="editing = true"
                                                            class="w-8 h-8 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 border border-green-200 flex items-center justify-center transition ml-auto shadow-sm"><i
                                                                class="fa-solid fa-pen text-[10px]"></i></button>
                                                    </div>
                                                    <div x-show="editing" class="flex items-center gap-1.5 justify-end"
                                                        style="display: none;">
                                                        <button type="button" @click="openConfirm({
                                                            action: '{{ route('admin.enrollments.update', $enrollment->id) }}',
                                                            method: 'PATCH',
                                                            type: 'warning',
                                                            title: 'Xác nhận lưu thay đổi',
                                                            message: 'Bạn có chắc chắn muốn lưu lại các thông tin của gói học này không?',
                                                            buttonText: 'Lưu thay đổi',
                                                            body: { remaining_sessions: remainingSessions, expired_at: expiredAt }
                                                        })" title="Lưu"
                                                            class="w-8 h-8 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 border border-green-200 flex items-center justify-center transition shadow-sm active:scale-95"><i
                                                                class="fa-solid fa-check text-xs"></i></button>
                                                        <button type="button" @click="cancelEdit()" title="Hủy"
                                                            class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 flex items-center justify-center transition shadow-sm active:scale-95"><i
                                                                class="fa-solid fa-xmark text-xs"></i></button>
                                                    </div>
                                                @else
                                                        <div class="flex items-center justify-center h-8">
                                                            <span class="text-xs text-gray-400 font-bold">-</span>
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="flex items-center justify-center h-8">
                                                        <span class="text-xs text-gray-400 font-bold">-</span>
                                                    </div>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                    <div class="p-4 border-t border-gray-100 bg-white">
                        {{ $enrollments->appends(request()->except('e_page'))->links() }}
                    </div>
                </div>
