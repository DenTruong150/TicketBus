@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="text-center mb-4">
        <h1>Trang Quản Trị</h1>
        <p class="lead">Chào mừng, {{ Auth::user()->name }}!</p>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Tổng số người dùng</h5>
                    <p class="card-text fs-1 fw-bold">{{ $userCount }}</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light mt-auto">Quản lý người dùng</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Tổng số chuyến xe</h5>
                    <p class="card-text fs-1 fw-bold">{{ $chuyenXeCount }}</p>
                    <a href="{{ route('admin.chuyen-xes.index') }}" class="btn btn-light mt-auto">Quản lý chuyến xe</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Tổng số tin tức</h5>
                    <p class="card-text fs-1 fw-bold">{{ $newsCount }}</p>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-light mt-auto">Quản lý tin tức</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
