    @extends($template)

    @section('title', $page->meta_title ?? $page->name)
    @section('meta_desc', $page->meta_desc ?? $page->desc)
    @section('content')
        {!! $content !!}
    @endsection
