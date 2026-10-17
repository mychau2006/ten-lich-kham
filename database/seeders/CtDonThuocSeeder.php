<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CtDonThuocSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('ct_don_thuoc')->insert([
            [
                'ma_ct' => 'CT001',
                'ma_phieu' => 'PK001',
                'ma_thuoc' => 'TH001',
                'lieu_dung' => 'Theo chỉ định của bác sĩ',
                'so_luong' => 10,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_ct' => 'CT002',
                'ma_phieu' => 'PK001',
                'ma_thuoc' => 'TH002',
                'lieu_dung' => 'Theo chỉ định của bác sĩ',
                'so_luong' => 10,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_ct' => 'CT003',
                'ma_phieu' => 'PK002',
                'ma_thuoc' => 'TH003',
                'lieu_dung' => 'Theo chỉ định của bác sĩ',
                'so_luong' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}