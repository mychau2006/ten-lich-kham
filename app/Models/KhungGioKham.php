<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhungGioKham extends Model
{
    protected $table = 'khung_gio_kham';

    protected $primaryKey = 'ma_khung_gio';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_khung_gio',
        'ma_lich',
        'gio_bat_dau',
        'gio_ket_thuc',
        'so_luot_toi_da',
    ];

    public function lichLamViec()
    {
        return $this->belongsTo(
            LichLamViec::class,
            'ma_lich',
            'ma_lich'
        );
    }

    public function lichHen()
    {
        return $this->hasMany(
            LichHen::class,
            'ma_khung_gio',
            'ma_khung_gio'
        );
    }
}
