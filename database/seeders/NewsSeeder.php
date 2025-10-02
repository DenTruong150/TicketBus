<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        News::create([
            'title' => 'Khai trương tuyến xe mới: Hà Nội - Sapa',
            'slug' => 'khai-truong-tuyen-xe-moi-ha-noi-sapa',
            'content' => 'Từ ngày 25/09/2025, TicketBus chính thức mở tuyến xe giường nằm cao cấp Hà Nội - Sapa. Cung cấp dịch vụ tốt nhất cho quý khách...',
            'image' => 'hanoi-sapa.jpg',
        ]);

        News::create([
            'title' => 'Những lưu ý khi đi xe khách dịp Lễ, Tết',
            'slug' => 'luu-y-khi-di-xe-khach-dip-le-tet',
            'content' => 'Để có một chuyến đi an toàn và thoải mái, quý khách nên đặt vé sớm, kiểm tra hành lý cẩn thận và đến bến xe đúng giờ...',
            'image' => 'le-tet.jpg',
        ]);
    }
}
