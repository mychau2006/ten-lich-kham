<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Thuoc extends Model
{
    protected $table = 'thuoc';

    protected $primaryKey = 'ma_thuoc';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_thuoc',
        'ten_thuoc',
        'don_vi',
        'mo_ta',
        'trang_thai',
    ];
}
