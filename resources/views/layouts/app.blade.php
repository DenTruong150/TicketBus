<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Vé Xe Khách</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a2e0e6ad65.js" crossorigin="anonymous"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">TicketBus</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('chuyenxe.list') }}">Tất cả chuyến xe</a>
                    </li>
                      <li class="nav-item">
                        <a class="nav-link text-white" href="/news">Tin tức</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-outline-light me-2" href="{{ route('login') }}">Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-warning" href="{{ route('register') }}">Đăng ký</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Tài khoản</a></li>
                                <li><a class="dropdown-item" href="#">Vé của tôi</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <footer class="text-white text-center" style="background-color: #000900;">
        <div class="container py-4">
            <section class="mb-4">
                <a class="btn btn-outline-light btn-floating m-1" href="https://facebook.com" role="button" target="_blank">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a class="btn btn-outline-light btn-floating m-1" href="https://twitter.com" role="button" target="_blank">
                    <i class="fab fa-twitter"></i>
                </a>
                <a class="btn btn-outline-light btn-floating m-1" href="https://instagram.com" role="button" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>
                <a class="btn btn-outline-light btn-floating m-1" href="https://linkedin.com" role="button" target="_blank">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </section>

            <section class="mb-4">
                <form>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="col-auto">
                            <p class="mb-0 fw-bold">Đăng ký nhận thông tin mới</p>
                        </div>
                        <div class="col-md-5 col-12">
                            <div class="form-outline form-white mb-3 mb-md-0">
                                <input type="email" class="form-control" placeholder="Nhập email của bạn" />
                            </div>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-outline-danger">Đăng ký</button>
                        </div>
                    </div>
                </form>
            </section>

            <section>
                <div class="row text-start">
                    <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                        <h5 class="text-uppercase fw-bold mb-3 text-light">TicketBus</h5>
                        <p>
                            Đặt vé xe khách nhanh chóng, tiện lợi với trải nghiệm tuyệt vời!
                        </p>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                        <h6 class="fw-bold mb-3 text-light">Điều hướng</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="{{ route('chuyenxe.search_form') }}" class="text-white text-decoration-none">Trang chủ</a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('chuyenxe.list') }}" class="text-white text-decoration-none">Tuyến xe</a>
                            </li>
                            <li class="mb-2">
                                <a href="#" class="text-white text-decoration-none">Tin tức</a>
                            </li>
                            <li>
                                <a href="#" class="text-white text-decoration-none">Khuyến mãi</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                        <h6 class="fw-bold mb-3 text-light">Hỗ trợ</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="#" class="text-white text-decoration-none">Liên hệ</a>
                            </li>
                            <li class="mb-2">
                                <a href="#" class="text-white text-decoration-none">Về chúng tôi</a>
                            </li>
                            <li>
                                <a href="#" class="text-white text-decoration-none">Chính sách bảo mật</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-5 col-md-6 mb-4 mb-md-0">
                        <h6 class="fw-bold mb-3 text-light">Thông tin công ty</h6>
                        <p>
                            CÔNG TY TNHH TicketBus<br>
                            Số ĐKKD: 0317891234<br>
                            Nơi cấp: Sở Kế hoạch và Đầu tư Tp. Hồ Chí Minh<br>
                            Ngày đăng ký: 15/06/2021<br>
                            Địa chỉ: 836 Nguyễn Hữu Thọ, P.22, Q. Thanh Khê, Tp. Đà Nẵng
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <div class="text-center p-3 bg-black">
            © 2025 TicketBus. All rights reserved.
        </div>
    </footer>
    </body>
</html>
