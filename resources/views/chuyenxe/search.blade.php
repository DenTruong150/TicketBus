@extends('layouts.app')

@section('content')
    <div class="container">

        <!-- Carousel -->
        <div id="carouselExample" class="carousel slide mt-5">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://timo.vn/wp-content/uploads/cach-dat-ve-xe-khach-online-1.png"  class="d-block w-100"
                        alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Trước</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Tiếp</span>
            </button>
        </div>

        <!-- Tìm chuyến xe -->
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header text-center bg-danger text-white">
                            <h4>Tìm Chuyến Xe</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('chuyenxe.search') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="diem_di" class="form-label">Điểm đi</label>
                                    <input type="text" class="form-control" id="diem_di" name="diem_di" required>
                                </div>
                                <div class="mb-3">
                                    <label for="diem_den" class="form-label">Điểm đến</label>
                                    <input type="text" class="form-control" id="diem_den" name="diem_den" required>
                                </div>
                                <button type="submit" class="btn btn-danger w-100">Tìm kiếm</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dịch vụ -->
        <div class="container my-4">
            <div class="card p-4 shadow">
                <h3 class="text-center mb-4">DỊCH VỤ TẠI TICKETBUS</h3>
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-ticket fa-3x text-danger mb-2"></i>
                        <p>
                            <strong>Đặt vé nhanh chóng</strong><br>
                            <span class="text-muted">Chọn chỗ trực tuyến, không phải chờ đợi, thao tác đơn giản.</span>
                        </p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-bus fa-3x text-success mb-2"></i>
                        <p>
                            <strong>Tuyến xe đa dạng</strong><br>
                            <span class="text-muted">Phủ khắp các tỉnh thành, nhiều chuyến trong ngày.</span>
                        </p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-clock fa-3x text-warning mb-2"></i>
                        <p>
                            <strong>Lịch trình linh hoạt</strong><br>
                            <span class="text-muted">Nhiều khung giờ khởi hành, phù hợp nhu cầu của bạn.</span>
                        </p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <i class="fa fa-money-bill fa-3x text-primary mb-2"></i>
                        <p>
                            <strong>Giá vé hợp lý</strong><br>
                            <span class="text-muted">Ưu đãi thường xuyên, đặt càng sớm càng rẻ.</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
