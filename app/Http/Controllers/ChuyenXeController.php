<?php

namespace App\Http\Controllers;

use App\Models\ChuyenXe;
use App\Models\VeXe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChuyenXeController extends Controller
{
    public function index()
    {
        return view('chuyenxe.search');
    }

    // Xử lý tìm kiếm và hiển thị kết quả
    public function search(Request $request)
    {
        $diem_di = $request->input('diem_di');
        $diem_den = $request->input('diem_den');

        $chuyen_xes = ChuyenXe::where('diem_di', 'like', "%{$diem_di}%")
                             ->where('diem_den', 'like', "%{$diem_den}%")
                             ->where('so_ghe_trong', '>', 0)
                             ->get();

        return view('chuyenxe.results', compact('chuyen_xes'));
    }

    // Xử lý logic đặt vé
    public function book(Request $request)
    {
        $request->validate([
            'chuyen_xe_id' => 'required|exists:chuyen_xes,id',
            'ten_khach_hang' => 'required|string|max:255',
            'so_dien_thoai' => 'required|string|max:20',
            'so_luong_ve' => 'required|integer|min:1',
        ]);

        $chuyen_xe = ChuyenXe::find($request->input('chuyen_xe_id'));

        if (!$chuyen_xe || $chuyen_xe->so_ghe_trong < $request->input('so_luong_ve')) {
            return back()->withErrors('Số ghế còn lại không đủ.');
        }

        // Sử dụng Transaction để đảm bảo tính toàn vẹn dữ liệu
        DB::beginTransaction();
        try {
            // Tạo bản ghi đặt vé mới
            $dat_ve = VeXe::create([
                'chuyen_xe_id' => $chuyen_xe->id,
                'ten_khach_hang' => $request->input('ten_khach_hang'),
                'so_dien_thoai' => $request->input('so_dien_thoai'),
                'so_luong_ve' => $request->input('so_luong_ve'),
                'tong_tien' => $request->input('so_luong_ve') * $chuyen_xe->gia_ve,
            ]);

            // Cập nhật số ghế còn lại của chuyến xe
            $chuyen_xe->decrement('so_ghe_trong', $request->input('so_luong_ve'));

            DB::commit();

            return redirect()->route('booking.confirmation')->with('dat_ve_id', $dat_ve->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Đã xảy ra lỗi khi đặt vé. Vui lòng thử lại.');
        }
    }

    // Hiển thị trang xác nhận
    public function confirmation()
    {
        $dat_ve = VeXe::find(session('dat_ve_id'));

        if (!$dat_ve) {
            return redirect('/');
        }
        return view('chuyenxe.confirmation', compact('dat_ve'));
    }
     public function listAll()
    {
        $chuyen_xes = ChuyenXe::orderBy('thoi_gian_khoi_hanh', 'asc')->get();
        return view('chuyenxe.list_all', compact('chuyen_xes'));
    }
      public function showBookingForm($id)
    {
        $chuyen_xe = ChuyenXe::find($id);

        if (!$chuyen_xe) {
            return redirect()->route('chuyenxe.list')->withErrors('Không tìm thấy chuyến xe này.');
        }

        return view('chuyenxe.booking_form', compact('chuyen_xe'));
    }
}
