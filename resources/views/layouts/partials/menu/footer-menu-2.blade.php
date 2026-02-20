  <div>
      @if (isset($globalData['menus']['footer2']) && $globalData['menus']['footer2'])
          <h4 class="font-bold text-lg mb-6">{{ $globalData['menus']['footer2']->name }}</h4>
          <ul class="space-y-3 text-gray-400 text-sm">

              @foreach ($globalData['menus']['footer2']->items as $item)
                  @php
                      $url =
                          $item->type === 'system'
                              ? (Route::has($item->route_name)
                                  ? url($item->params)
                                  : $item->params)
                              : $item->params;

                  @endphp
                  <li><a href="{{ $url }}" target="{{ $item->target ?? '_self' }}"
                          class="hover:text-blue-400 transition">{{ $item->name }}</a></li>
              @endforeach

          </ul>

      @endif
  </div>
