@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2>Thêm Bài Viết Mới</h2>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.news.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Tiêu đề</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">URL Ảnh</label>
                    <input type="text" class="form-control" id="image" name="image">
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Nội dung</label>
                    <textarea class="form-control" id="content" name="content" rows="10" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Thêm bài viết</button>
            </form>
        </div>
    </div>
</div>
@endsection
