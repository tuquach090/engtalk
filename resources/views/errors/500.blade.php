@extends('errors.layout')

@section('title', 'Lỗi hệ thống')
@section('code', '500')

@section('icon')
    <i class="fa-solid fa-triangle-exclamation"></i>
@endsection

@section('message')
    Hệ thống đang gặp sự cố kỹ thuật. <br>
    Chúng tôi đã ghi nhận lỗi và sẽ khắc phục sớm nhất.
@endsection