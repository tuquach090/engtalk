@extends('errors.layout')

@section('title', 'Thao tác quá nhanh')
@section('code', '429')

@section('icon')
    <i class="fa-solid fa-hand"></i>
@endsection

@section('message')
    Bạn đang gửi quá nhiều yêu cầu trong thời gian ngắn. <br>
    Vui lòng đợi vài phút rồi thử lại nhé.
@endsection