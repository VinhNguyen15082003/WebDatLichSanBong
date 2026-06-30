<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NguoiDung extends Model
{
    protected $table = 'NguoiDung';

    protected $primaryKey = 'MaNguoiDung';

    public $timestamps = false;

    protected $fillable = [
        'TenNguoiDung',
        'Email',
        'MatKhau',
        'SoDienThoai',
    ];
}