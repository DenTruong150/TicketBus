@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-center bg-danger text-white">
                <h4>Thông tin đặt vé</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h5>Chuyến xe: **{{ $chuyen_xe->diem_di }} -> {{ $chuyen_xe->diem_den }}**</h5>
                <p>Thời gian khởi hành: {{ date('H:i, d/m/Y', strtotime($chuyen_xe->thoi_gian_khoi_hanh)) }}</p>
                <p>Giá vé: {{ number_format($chuyen_xe->gia_ve) }} VNĐ</p>
                <p>Số ghế còn lại: <span class="badge bg-success">{{ $chuyen_xe->so_ghe_trong }}</span></p>

                <hr>

                <form action="{{ route('chuyenxe.book') }}" method="POST">
                    @csrf
                    <input type="hidden" name="chuyen_xe_id" value="{{ $chuyen_xe->id }}">

                    <div class="mb-3">
                        <label for="ten_khach_hang" class="form-label">Tên của bạn</label>
                        <input type="text" class="form-control" name="ten_khach_hang" required>
                    </div>
                    <div class="mb-3">
                        <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" name="so_dien_thoai" required>
                    </div>
                    <div class="mb-3">
                        <label for="so_luong_ve" class="form-label">Số lượng vé</label>
                        <input type="number" class="form-control" name="so_luong_ve" value="1" min="1" max="{{ $chuyen_xe->so_ghe_trong }}" required>
                    </div>

                    <button type="submit" class="btn btn-danger w-100">Xác nhận đặt vé</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
