<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichHenSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('lich_hen')->insert([
            [
                'ma_lich_hen' => 'LH001',
                'ma_bn' => 'BN01',
                'ma_khung_gio' => 'LLV01_KG01',
                'ma_tk_dat' => 'TK02',
                'trang_thai' => 'da_dat',
                'uu_tien' => 0,
                'thoi_diem_check_in' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_lich_hen' => 'LH002',
                'ma_bn' => 'BN02',
                'ma_khung_gio' => 'LLV01_KG02',
                'ma_tk_dat' => 'TK02',
                'trang_thai' => 'da_dat',
                'uu_tien' => 0,
                'thoi_diem_check_in' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_lich_hen' => 'LH003',
                'ma_bn' => 'BN03',
                'ma_khung_gio' => 'LLV02_KG01',
                'ma_tk_dat' => 'TK02',
                'trang_thai' => 'da_dat',
                'uu_tien' => 0,
                'thoi_diem_check_in' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}