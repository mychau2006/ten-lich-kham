<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenhNhan extends Model
{
    protected $table = 'benh_nhan';

    protected $primaryKey = 'ma_bn';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_bn',
        'ma_tk',
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'cccd',
        'so_dien_thoai',
        'email',
    ];

    protected $casts = [
        'ngay_sinh' => 'date',
    ];
}