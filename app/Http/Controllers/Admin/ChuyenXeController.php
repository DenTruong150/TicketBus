<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChuyenXe;
use Illuminate\Http\Request;

class ChuyenXeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chuyen_xes = ChuyenXe::orderBy('thoi_gian_khoi_hanh', 'desc')->get();
        return view('admin.chuyen-xes.index', compact('chuyen_xes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.chuyen-xes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'diem_di' => 'required|string|max:255',
            'diem_den' => 'required|string|max:255',
            'thoi_gian_khoi_hanh' => 'required|date',
            'gia_ve' => 'required|integer|min:0',
            'so_ghe_trong' => 'required|integer|min:0',
            'img' => 'nullable|string',
            'quang_duong' => 'nullable|string|max:255',
        ]);

        ChuyenXe::create($request->all());

        return redirect()->route('admin.chuyen-xes.index')->with('success', 'Thêm chuyến xe mới thành công!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ChuyenXe $chuyen_xe)
    {
        return view('admin.chuyen-xes.edit', compact('chuyen_xe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ChuyenXe $chuyen_xe)
    {
        $request->validate([
            'diem_di' => 'required|string|max:255',
            'diem_den' => 'required|string|max:255',
            'thoi_gian_khoi_hanh' => 'required|date',
            'gia_ve' => 'required|integer|min:0',
            'so_ghe_trong' => 'required|integer|min:0',
            'img' => 'nullable|string',
            'quang_duong' => 'nullable|string|max:255',
        ]);

        $chuyen_xe->update($request->all());

        return redirect()->route('admin.chuyen-xes.index')->with('success', 'Cập nhật chuyến xe thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChuyenXe $chuyen_xe)
    {
        $chuyen_xe->delete();
        return redirect()->route('admin.chuyen-xes.index')->with('success', 'Xóa chuyến xe thành công!');
    }
}
