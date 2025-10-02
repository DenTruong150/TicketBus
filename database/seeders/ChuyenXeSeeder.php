<?php
namespace Database\Seeders;
use App\Models\ChuyenXe;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ChuyenXeSeeder extends Seeder
{
    public function run(): void
    {
        ChuyenXe::create([
            'diem_di' => 'Hà Nội',
            'diem_den' => 'Hồ Chí Minh',
            'img' => 'https://example.com/hanoi-hcm.jpg', // Dữ liệu mẫu
            'thoi_gian_khoi_hanh' => Carbon::parse('2025-09-15 07:00:00'),
            'quang_duong' => '1700 km', // Dữ liệu mẫu
            'gia_ve' => 800000,
            'so_ghe_trong' => 45,
        ]);
        // Thêm các bản ghi khác tương tự...
    }
}
