@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Quản lý Chuyến xe</h2>
            <a href="{{ route('admin.chuyen-xes.create') }}" class="btn btn-primary">Thêm chuyến xe mới</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Điểm đi</th>
                        <th>Điểm đến</th>
                        <th>Thời gian khởi hành</th>
                        <th>Giá vé</th>
                        <th>Ghế còn lại</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($chuyen_xes as $chuyen_xe)
                        <tr>
                            <td>{{ $chuyen_xe->id }}</td>
                            <td>{{ $chuyen_xe->diem_di }}</td>
                            <td>{{ $chuyen_xe->diem_den }}</td>
                            <td>{{ $chuyen_xe->thoi_gian_khoi_hanh }}</td>
                            <td>{{ number_format($chuyen_xe->gia_ve) }} VNĐ</td>
                            <td>{{ $chuyen_xe->so_ghe_trong }}</td>
                            <td>
                                <a href="{{ route('admin.chuyen-xes.edit', $chuyen_xe->id) }}"
                                    class="btn btn-sm btn-warning">Sửa</a>
                                <form action="{{ route('admin.chuyen-xes.destroy', $chuyen_xe->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
