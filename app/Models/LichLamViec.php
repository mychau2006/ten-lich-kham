<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichLamViec extends Model
{
    protected $table = 'lich_lam_viec';

    protected $primaryKey = 'ma_lich';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_lich',
        'ma_bs',
        'ma_ca',
        'ma_phong',
        'ngay_lam',
        'so_luot_du_kien',
    ];

    protected $casts = [
        'ngay_lam' => 'date',
        'so_luot_du_kien' => 'integer',
    ];

    public function bacSi()
    {
        return $this->belongsTo(
            BacSi::class,
            'ma_bs',
            'ma_bs'
        );
    }

    public function caLamViec()
    {
        return $this->belongsTo(
            CaLamViec::class,
            'ma_ca',
            'ma_ca'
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

    public function khungGioKham()
    {
        return $this->hasMany(
            KhungGioKham::class,
            'ma_lich',
            'ma_lich'
        );
    }
}