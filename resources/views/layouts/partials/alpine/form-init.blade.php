formData = {
@foreach ($fields as $key => $value)
    @php
        $name = is_int($key) ? $value : $key;
        $default = is_int($key) ? '' : $value;
    @endphp

    '{{ $name }}': {{ json_encode(old($name, $default), JSON_HEX_APOS | JSON_HEX_QUOT) }},
@endforeach

'id': {{ json_encode(old('id'), JSON_HEX_APOS | JSON_HEX_QUOT) }}
};

@if ($errors->any())
    isModalOpen = true;

    @if (old('_method') === 'PUT')
        modalMode = 'edit';
        router = '{{ route($updateRoute, old('id')) }}';
    @else
        modalMode = 'create';
        router = '{{ route($storeRoute) }}';
    @endif
@endif
