<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // Hiển thị danh sách tất cả các bài viết
    public function index()
    {
        $articles = News::orderBy('created_at', 'desc')->get();
        return view('news.index', compact('articles'));
    }

    // Hiển thị chi tiết một bài viết cụ thể
    public function show($slug)
    {
        $article = News::where('slug', $slug)->firstOrFail();
        return view('news.show', compact('article'));
    }
}
