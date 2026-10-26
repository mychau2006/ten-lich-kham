<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChuyenKhoa extends Model
{
    protected $table = 'chuyen_khoa';

    protected $primaryKey = 'ma_ck';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_ck',
        'ten_ck',
        'mo_ta',
    ];
}
