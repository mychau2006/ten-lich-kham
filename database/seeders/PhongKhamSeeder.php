<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhongKhamSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('phong_kham')->insert([
            [
                'ma_phong' => 'P01',
                'ten_phong' => 'Phòng khám 1',
                'mo_ta' => 'Phòng khám nội tổng quát.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_phong' => 'P02',
                'ten_phong' => 'Phòng khám 2',
                'mo_ta' => 'Phòng khám ngoại tổng quát.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_phong' => 'P03',
                'ten_phong' => 'Phòng khám 3',
                'mo_ta' => 'Phòng khám nhi khoa.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
