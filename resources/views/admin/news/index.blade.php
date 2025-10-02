@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Quản lý Tin tức</h2>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">Thêm bài viết mới</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tiêu đề</th>
                    <th>Ảnh</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->title }}</td>
                    <td>
                        @if($article->image)
                            <img src="{{ $article->image }}" alt="{{ $article->title }}" style="width: 100px;">
                        @else
                            Không có ảnh
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.news.edit', $article->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('admin.news.destroy', $article->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
