<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CaLamViecSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('ca_lam_viec')->insert([
            [
                'ma_ca' => 'CA01',
                'ten_ca' => 'Ca sáng',
                'gio_bat_dau' => '07:00:00',
                'gio_ket_thuc' => '11:30:00',
                'thoi_luong_khung' => 30,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_ca' => 'CA02',
                'ten_ca' => 'Ca chiều',
                'gio_bat_dau' => '13:30:00',
                'gio_ket_thuc' => '17:00:00',
                'thoi_luong_khung' => 30,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
