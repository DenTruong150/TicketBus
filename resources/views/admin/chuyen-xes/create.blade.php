@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2>Thêm Chuyến Xe Mới</h2>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.chuyen-xes.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="diem_di" class="form-label">Điểm đi</label>
                    <input type="text" class="form-control" id="diem_di" name="diem_di" required>
                </div>
                <div class="mb-3">
                    <label for="diem_den" class="form-label">Điểm đến</label>
                    <input type="text" class="form-control" id="diem_den" name="diem_den" required>
                </div>
                 <div class="mb-3">
                    <label for="img" class="form-label">URL Hình ảnh</label>
                    <input type="text" class="form-control" id="img" name="img">
                </div>
                 <div class="mb-3">
                    <label for="quang_duong" class="form-label">Quãng đường</label>
                    <input type="text" class="form-control" id="quang_duong" name="quang_duong">
                </div>
                <div class="mb-3">
                    <label for="thoi_gian_khoi_hanh" class="form-label">Thời gian khởi hành</label>
                    <input type="datetime-local" class="form-control" id="thoi_gian_khoi_hanh" name="thoi_gian_khoi_hanh" required>
                </div>
                <div class="mb-3">
                    <label for="gia_ve" class="form-label">Giá vé</label>
                    <input type="number" class="form-control" id="gia_ve" name="gia_ve" required>
                </div>
                <div class="mb-3">
                    <label for="so_ghe_trong" class="form-label">Số ghế còn lại</label>
                    <input type="number" class="form-control" id="so_ghe_trong" name="so_ghe_trong" required>
                </div>
                <button type="submit" class="btn btn-primary">Thêm chuyến xe</button>
            </form>
        </div>
    </div>
</div>
@endsection
