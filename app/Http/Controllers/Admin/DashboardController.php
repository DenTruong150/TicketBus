<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ChuyenXe;
use App\Models\News;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a dashboard overview.
     */
    public function index()
    {
        $userCount = User::count();
        $chuyenXeCount = ChuyenXe::count();
        $newsCount = News::count();

        return view('admin.dashboard', compact('userCount', 'chuyenXeCount', 'newsCount'));
    }
}
