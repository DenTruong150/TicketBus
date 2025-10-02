@extends('layouts.app')

@section('content')
    <div class="text-center mb-4">
        <h4>Danh Sách Tất Cả Các Chuyến Xe</h4>
        <a href="{{ route('chuyenxe.search_form') }}" class="btn btn-danger mt-2">Trở lại trang chủ</a>
    </div>

    <div class="row">
        @if ($chuyen_xes->isEmpty())
            <div class="col-12">
                <div class="alert alert-info text-center" role="alert">
                    Hiện tại không có chuyến xe nào được liệt kê.
                </div>
            </div>
        @else
            <div class="row">
                @foreach ($chuyen_xes as $chuyen_xe)
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            @if ($chuyen_xe->img)
                                <img src="{{ $chuyen_xe->img }}" class="card-img-top object-fit-cover"
                                    style="height: 200px; width: 100%; object-fit: cover;"
                                    alt="Ảnh xe {{ $chuyen_xe->diem_di }} đi {{ $chuyen_xe->diem_den }}">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $chuyen_xe->diem_di }} -> {{ $chuyen_xe->diem_den }}</h5>
                                <p class="card-text">
                                    <strong>Quãng đường:</strong> {{ $chuyen_xe->quang_duong }}
                                    <br>
                                    <strong>Thời gian khởi hành:</strong>
                                    {{ date('H:i, d/m/Y', strtotime($chuyen_xe->thoi_gian_khoi_hanh)) }}
                                    <br>
                                    <strong>Giá vé:</strong> {{ number_format($chuyen_xe->gia_ve) }} VNĐ
                                    <br>
                                    <strong>Số ghế còn lại:</strong> <span
                                        class="badge bg-info">{{ $chuyen_xe->so_ghe_trong }}</span>
                                </p>
                                <a href="{{ route('chuyenxe.show_booking_form', ['id' => $chuyen_xe->id]) }}"
                                    class="btn btn-primary">Xem chi tiết & Đặt vé</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
