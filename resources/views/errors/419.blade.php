@extends('errors.layout')

@section('title', 'Phiên làm việc hết hạn')
@section('code', '419')

@section('icon')
    <i class="fa-solid fa-hourglass-end"></i>
@endsection

@section('message')
    Trang này đã hết hạn do không thao tác trong thời gian dài. <br>
    Vui lòng tải lại trang để tiếp tục.
    
    <div class="mt-6 mb-8">
        {{-- Nút Reload trang quan trọng hơn nút Home ở lỗi này --}}
        <button onclick="window.location.reload()" class="px-6 py-2.5 rounded-lg bg-green-600 text-white hover:bg-green-700 transition shadow-lg shadow-green-500/30 font-bold">
            <i class="fa-solid fa-rotate-right mr-2"></i> Tải lại trang
        </button>
    </div>
@endsection