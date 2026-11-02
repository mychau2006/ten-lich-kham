<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichHen extends Model
{
    protected $table = 'lich_hen';

    protected $primaryKey = 'ma_lich_hen';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_lich_hen',
        'ma_bn',
        'ma_khung_gio',
        'ma_tk_dat',
        'trang_thai',
        'uu_tien',
        'thoi_diem_check_in',
    ];

    protected $casts = [
        'uu_tien' => 'boolean',
        'thoi_diem_check_in' => 'datetime',
    ];

    public function khungGioKham()
    {
        return $this->belongsTo(
            KhungGioKham::class,
            'ma_khung_gio',
            'ma_khung_gio'
        );
    }

    public function benhNhan()
    {
        return $this->belongsTo(
            BenhNhan::class,
            'ma_bn',
            'ma_bn'
        );
    }
}
