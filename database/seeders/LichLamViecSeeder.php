<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichLamViecSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('lich_lam_viec')->insert([
            [
                'ma_lich' => 'LLV01',
                'ma_bs' => 'BS01',
                'ma_ca' => 'CA01',
                'ma_phong' => 'P01',
                'ngay_lam' => '2026-10-20',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_lich' => 'LLV02',
                'ma_bs' => 'BS02',
                'ma_ca' => 'CA01',
                'ma_phong' => 'P02',
                'ngay_lam' => '2026-10-20',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_lich' => 'LLV03',
                'ma_bs' => 'BS01',
                'ma_ca' => 'CA02',
                'ma_phong' => 'P01',
                'ngay_lam' => '2026-10-20',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_lich' => 'LLV04',
                'ma_bs' => 'BS02',
                'ma_ca' => 'CA02',
                'ma_phong' => 'P02',
                'ngay_lam' => '2026-10-20',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
