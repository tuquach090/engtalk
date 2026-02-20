@props(['source'])

@php
    $videoId = null;
    $isYoutube = false;

    if (!empty($source)) {
        if (str_contains($source, 'youtube.com') || str_contains($source, 'youtu.be')) {
            $pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i';
            if (preg_match($pattern, $source, $match)) {
                $videoId = $match[1];
                $isYoutube = true;
            }
        }
    }
@endphp

@if($isYoutube && $videoId)
    <iframe class="w-full h-full aspect-video rounded-lg shadow-md"
            src="https://www.youtube.com/embed/{{ $videoId }}"
            frameborder="0"
            allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
    </iframe>
@elseif(!empty($source))
    @php
        $uniqueId = 'video_' . uniqid();
    @endphp
    <div class="w-full h-full shadow-md rounded-lg overflow-hidden">
        <video
            id="{{ $uniqueId }}"
            class="video-js vjs-big-play-centered vjs-fluid"
            controls
            preload="metadata"
            data-setup="{}"
        >
            <source src="{{ $source }}" type="video/mp4">
            <p class="vjs-no-js">
                Trình duyệt của bạn không hỗ trợ thẻ video.
            </p>
        </video>
    </div>
@else
    <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg">
        <p>Chưa cập nhật video giới thiệu</p>
    </div>
@endif
