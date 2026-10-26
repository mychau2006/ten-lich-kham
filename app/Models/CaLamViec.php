<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaLamViec extends Model
{
    protected $table = 'ca_lam_viec';

    protected $primaryKey = 'ma_ca';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_ca',
        'ten_ca',
        'gio_bat_dau',
        'gio_ket_thuc',
        'thoi_luong_khung',
    ];

    public function lichLamViec()
    {
        return $this->hasMany(
            LichLamViec::class,
            'ma_ca',
            'ma_ca'
        );
    }
}
