<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThanhToan extends Model
{
        protected $table = 'thanhtoan';
    protected $primaryKey = 'MaThanhToan';
    public $timestamps = false;
}
