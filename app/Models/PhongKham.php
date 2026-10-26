<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhongKham extends Model
{
    protected $table = 'phong_kham';

    protected $primaryKey = 'ma_phong';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_phong',
        'ten_phong',
        'mo_ta',
    ];

    public function lichLamViec()
    {
        return $this->hasMany(
            LichLamViec::class,
            'ma_phong',
            'ma_phong'
        );
    }
}
