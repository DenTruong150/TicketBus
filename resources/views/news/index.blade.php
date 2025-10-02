@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="text-center mb-4">Tin Tức & Sự Kiện</h1>
    @if ($articles->isEmpty())
        <div class="alert alert-info text-center">Không có bài viết nào.</div>
    @else
        <div class="row">
            @foreach ($articles as $article)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <img src="{{ $article->image }}" class="card-img-top" alt="{{ $article->title }}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-text">{{ Str::limit($article->content, 150) }}</p>
                            <a href="{{ route('news.show', $article->slug) }}" class="btn btn-primary mt-auto">Đọc tiếp</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
