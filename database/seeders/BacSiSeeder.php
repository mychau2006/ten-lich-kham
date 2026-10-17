<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BacSiSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('bac_si')->insert([
            [
                'ma_bs' => 'BS01',
                'ma_nv' => 'NV02',
                'ma_ck' => 'CK01',
                'hoc_vi' => 'Thạc sĩ',
                'mo_ta' => 'Bác sĩ chuyên khoa Nội tổng quát.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_bs' => 'BS02',
                'ma_nv' => 'NV03',
                'ma_ck' => 'CK03',
                'hoc_vi' => 'Bác sĩ',
                'mo_ta' => 'Bác sĩ chuyên khoa Nhi khoa.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
