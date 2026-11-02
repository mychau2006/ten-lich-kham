<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhieuKham extends Model
{
    protected $table = 'phieu_kham';

    protected $primaryKey = 'ma_phieu';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_phieu',
        'ma_lich_hen',
        'chan_doan',
        'loi_dan',
    ];

    public function lichHen()
    {
        return $this->belongsTo(
            LichHen::class,
            'ma_lich_hen',
            'ma_lich_hen'
        );
    }
}
