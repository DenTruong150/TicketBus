@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card">
        <img src="{{ $article->image }}" class="card-img-top" alt="{{ $article->title }}">
        <div class="card-body">
            <h1 class="card-title">{{ $article->title }}</h1>
            <hr>
            <div class="card-text">
                <p>{!! nl2br(e($article->content)) !!}</p>
            </div>
            <a href="{{ route('news.index') }}" class="btn btn-secondary mt-4">Quay lại danh sách</a>
        </div>
    </div>
</div>
@endsection
