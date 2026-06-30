<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanBong extends Model
{
    protected $table = 'sanbong';
    protected $primaryKey = 'MaSan';

    public $timestamps = false;

    protected $fillable = [
    'TenSan',
    'DiaChi',
    'MaLoaiSan',
    'MatSan',
    'GiaThue',
    'GioMo',
    'GioDong',
    'MoTa',
    'TienIch',
    'TrangThai',
    'HinhAnh'
];
}