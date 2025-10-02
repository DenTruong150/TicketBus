<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VeXe extends Model
{
     use HasFactory;

    protected $fillable = [
        'chuyen_xe_id',
        'ten_khach_hang',
        'so_dien_thoai',
        'so_luong_ve',
        'tong_tien',
    ];

    /**
     * Get the trip that owns the booking.
     */
    public function chuyenXe()
    {
        return $this->belongsTo(ChuyenXe::class, 'chuyen_xe_id');
    }
}
