  <div data-aos="fade-right" data-aos-duration="800" data-aos-delay="300"
      class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 mt-6">

      {{-- Header --}}
      <div class="flex items-center justify-between mb-4">
          <h4 class="font-bold text-gray-900 flex items-center gap-2">
              <i class="fa-solid fa-file-invoice-dollar text-blue-600"></i> Đơn hàng gần đây
          </h4>
      </div>
      <div class="space-y-5">
          @forelse ($orders as $order)
              @php
                  // 1. Lấy màu từ Model (yellow, green, red, gray...)
                  $color = $order->status_color;

                  // 2. Xác định Icon dựa trên status (Logic giao diện nên để ở View hoặc Helper)
                  $icon = match ($order->status) {
                      'pending' => 'fa-clock',
                      'paid' => 'fa-check-circle',
                      'failed' => 'fa-circle-exclamation',
                      'cancelled' => 'fa-xmark',
                      'refunded' => 'fa-rotate-left',
                      'processing' => 'fa-clock-rotate-left',
                      default => 'fa-circle-question',
                  };

                  // 3. Biến kiểm tra nhanh
                  $isPending = $order->status === 'pending';
                  $isCancelled = $order->status === 'cancelled';
              @endphp

              <div
                  class="group relative p-3 -mx-3 rounded-xl transition border border-transparent hover:bg-{{ $color }}-50/50 hover:border-{{ $color }}-100 {{ $isCancelled ? 'opacity-60 hover:opacity-100' : '' }}">
                  <div class="flex justify-between items-start mb-2">
                      <div class="flex items-center gap-3">

                          {{-- Icon trạng thái: Dùng màu từ Model --}}
                          <div
                              class="w-10 h-10 rounded-lg bg-{{ $color }}-100 text-{{ $color }}-600 flex items-center justify-center shrink-0 {{ $isPending ? 'animate-pulse' : '' }}">
                              <i class="fa-solid {{ $icon }} text-sm"></i>
                          </div>

                          <div>
                              {{-- Mã đơn hàng --}}
                              <a href="{{ route('orders.detail', ['order_code' => $order->order_code]) }}"
                                  class="text-sm font-bold text-gray-900 leading-tight group-hover:text-blue-600 transition flex items-center gap-1">
                                  #{{ $order->order_code }}

                                  @if ($isPending)
                                      <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-gray-400"></i>
                                  @endif
                              </a>

                              {{-- Badge trạng thái: Dùng Label và Color từ Model --}}
                              <span
                                  class="text-[10px] font-bold bg-{{ $color }}-100 text-{{ $color }}-700 px-1.5 py-0.5 rounded inline-block mt-1">
                                  {{ $order->status_label }}
                              </span>
                          </div>
                      </div>

                      {{-- Số tiền & Phương thức --}}
                      <div class="text-right">
                          <p
                              class="text-sm font-black {{ $isCancelled ? 'text-gray-400 line-through' : 'text-blue-600' }}">
                              {{ number_format($order->total_amount, 0, ',', '.') }}<span
                                  class="text-xs align-top">đ</span>
                          </p>
                          <p class="text-[10px] text-gray-500 font-bold uppercase">
                              {{ $order->payment_method_label ?? 'Unknown' }}
                          </p>
                      </div>
                  </div>

                  {{-- Thông tin phụ: Ngày & Nút hành động --}}
                  <div class="flex items-center justify-between text-xs mt-2">
                      <span class="text-gray-500 flex items-center gap-1">
                          <i class="fa-regular fa-calendar"></i>
                          {{ $order->created_at->format('d/m/Y') }}
                      </span>

                      {{-- Nút Thanh toán ngay (Chỉ hiện khi Pending) --}}
                      @if ($isPending)
                          @php
                              $payUrl = $order->payment_url ?? route('payment.index', ['order' => $order->order_code]);
                          @endphp
                          <a href="{{ $payUrl }}"
                              class="bg-yellow-500 text-white px-3 py-1 rounded-lg font-bold hover:bg-yellow-600 transition shadow-sm shadow-yellow-200">
                              Thanh toán ngay
                          </a>
                      @endif
                  </div>
              </div>

              {{-- Đường kẻ phân cách --}}
              @if (!$loop->last)
                  <div class="border-t border-gray-50"></div>
              @endif



          @empty
              <div class="text-center py-8 text-gray-400">
                  <i class="fa-solid fa-box-open text-4xl mb-3 opacity-50"></i>
                  <p class="text-sm">Bạn chưa có đơn hàng nào.</p>
              </div>
          @endforelse

          <div class="flex justify-end">
              {{ $orders->links('vendor.pagination.client-small') }}
          </div>
      </div>
  </div>
