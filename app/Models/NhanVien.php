<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TaiKhoan;

class NhanVien extends Model
{
    protected $table = 'NHAN_VIEN';

    protected $primaryKey = 'ma_nv';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_nv',
        'ma_tk',
        'ho_ten',
        'so_dien_thoai',
    ];

    public function taiKhoan()
    {
        return $this->belongsTo(
            TaiKhoan::class,
            'ma_tk',
            'ma_tk'
        );
    }
    public function bacSi()
{
    return $this->hasOne(
        BacSi::class,
        'ma_nv',
        'ma_nv'
    );
}
}
