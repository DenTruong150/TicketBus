<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChuyenXe extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'diem_di',
        'diem_den',
        'img', // Thêm cột mới
        'thoi_gian_khoi_hanh',
        'quang_duong', // Thêm cột mới
        'gia_ve',
        'so_ghe_trong',
    ];

    /**
     * Get the bookings for the trip.
     */
    public function datVes()
    {
        return $this->hasMany(VeXe::class, 'chuyen_xe_id');
    }
}
