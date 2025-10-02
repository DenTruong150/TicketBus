@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2>Sửa Bài Viết</h2>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.news.update', $news->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Tiêu đề</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $news->title }}" required>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">URL Ảnh</label>
                    <input type="text" class="form-control" id="image" name="image" value="{{ $news->image }}">
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Nội dung</label>
                    <textarea class="form-control" id="content" name="content" rows="10" required>{{ $news->content }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>
    </div>
</div>
@endsection
