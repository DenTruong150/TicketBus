@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="text-center mb-4">
        <h4>Kết Quả Tìm Kiếm</h4>
        <a href="{{ route('chuyenxe.search_form') }}" class="btn btn-secondary mt-2">Tìm chuyến khác</a>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if($chuyen_xes->isEmpty())
    <div class="alert alert-info text-center" role="alert">
        Không tìm thấy chuyến xe nào phù hợp.
    </div>
    @else
    <div class="row">
        @foreach ($chuyen_xes as $chuyen_xe)
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                @if($chuyen_xe->img)
                <img src="{{ $chuyen_xe->img }}" class="card-img-top" alt="Ảnh xe {{ $chuyen_xe->diem_di }} đi {{ $chuyen_xe->diem_den }}">
                @else
                <img src="https://via.placeholder.com/600x400.png?text=No+Image" class="card-img-top" alt="Không có ảnh">
                @endif

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $chuyen_xe->diem_di }} -> {{ $chuyen_xe->diem_den }}</h5>
                    <p class="card-text">
                        <strong>Quãng đường:</strong> {{ $chuyen_xe->quang_duong ?? 'Đang cập nhật' }}
                        <br>
                        <strong>Thời gian khởi hành:</strong> {{ date('H:i, d/m/Y', strtotime($chuyen_xe->thoi_gian_khoi_hanh)) }}
                        <br>
                        <strong>Giá vé:</strong> <span class="text-danger fw-bold">{{ number_format($chuyen_xe->gia_ve) }} VNĐ</span>
                        <br>
                        <strong>Số ghế còn lại:</strong> <span class="badge bg-success">{{ $chuyen_xe->so_ghe_trong }}</span>
                    </p>

                    <a href="{{ route('chuyenxe.show_booking_form', $chuyen_xe->id) }}" class="btn btn-success mt-auto">Đặt vé ngay</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
