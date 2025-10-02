@extends('layouts.app')

@section('content')
<div class="row justify-content-center" style="min-height: 100vh; background: linear-gradient(135deg, #fdfbfb, #ebedee);">
    <div class="col-md-6 d-flex align-items-center flex-column">
        {{-- Hình minh họa --}}
        <img src="https://png.pngtree.com/png-clipart/20190618/original/pngtree-blue-big-car-illustration-cartoon-shuttle-blue-bus-gray-glass-png-image_3903780.jpg" alt="Login" class="mb-3" style="width:150px; height:auto;">

        <div class="card shadow-lg border-0 rounded-4 w-100">
            <div class="card-header text-center text-white"
                 style="background: linear-gradient(90deg, #dc3545, #ff4b5c); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                <h4 class="mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Đăng Nhập</h4>
            </div>
            <div class="card-body p-4">
                @if (session('success'))
                    <div class="alert alert-success text-center">{{ session('success') }}</div>
                @endif

                @error('email')
                    <div class="alert alert-danger text-center">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" required autofocus placeholder="Nhập email của bạn">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="Nhập mật khẩu">
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold">
                        <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
                    </button>
                </form>


            </div>
        </div>
    </div>
</div>
@endsection
