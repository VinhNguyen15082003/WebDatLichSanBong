<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatSan extends Model
{
    protected $table = 'DatSan';
    protected $primaryKey = 'MaDatSan';
    public $timestamps = false;

    protected $fillable = [
        'MaNguoiDung',
        'MaSan',
        'NgayDat',
        'GioBatDau',
        'GioKetThuc',
        'TrangThai',
        'TenNguoiDat',
        'SoDienThoai',
        'TongTien'
    ];

    // Quan hệ
    public function san()
    {
        return $this->belongsTo(SanBong::class, 'MaSan');
    }

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'MaNguoiDung');
    }

    public function thanhtoan()
    {
        return $this->hasOne(ThanhToan::class, 'MaDatSan', 'MaDatSan');
    }
}
