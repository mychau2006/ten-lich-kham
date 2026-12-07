<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BacSi extends Model
{
    protected $table = 'bac_si';

    protected $primaryKey = 'ma_bs';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_bs',
        'ma_nv',
        'ma_ck',
        'ma_phong',
        'hoc_vi',
        'mo_ta',
    ];

    public function nhanVien()
    {
        return $this->belongsTo(
            NhanVien::class,
            'ma_nv',
            'ma_nv'
        );
    }

    public function chuyenKhoa()
    {
        return $this->belongsTo(
            ChuyenKhoa::class,
            'ma_ck',
            'ma_ck'
        );
    }

    public function phongKham()
    {
        return $this->belongsTo(
            PhongKham::class,
            'ma_phong',
            'ma_phong'
        );
    }
}
