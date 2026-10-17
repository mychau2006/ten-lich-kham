<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class TaiKhoan extends Authenticatable
{
    use Notifiable;

    protected $table = 'tai_khoan';

    protected $primaryKey = 'ma_tk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_tk',
        'email',
        'so_dien_thoai',
        'mat_khau',
        'vai_tro',
        'trang_thai',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    public function getAuthPasswordName(): string
    {
        return 'mat_khau';
    }
}
