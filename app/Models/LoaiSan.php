<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoaiSan extends Model
{
    protected $table = 'loaisan';
    protected $primaryKey = 'MaLoaiSan';
    public $timestamps = false;
}
