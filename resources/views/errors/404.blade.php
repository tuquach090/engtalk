@extends('errors.layout')

@section('title', 'Không tìm thấy trang')
@section('code', '404')

@section('icon')
    <i class="fa-solid fa-ghost"></i>
@endsection

@section('message')
    Đường dẫn bạn đang truy cập không tồn tại hoặc đã bị xóa. <br>
    Hãy kiểm tra lại URL của bạn nhé.
@endsection