<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChuyenKhoaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('chuyen_khoa')->insert([
            [
                'ma_ck' => 'CK01',
                'ten_ck' => 'Nội tổng quát',
                'mo_ta' => 'Khám và tư vấn các bệnh lý nội khoa.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_ck' => 'CK02',
                'ten_ck' => 'Ngoại tổng quát',
                'mo_ta' => 'Khám và tư vấn các bệnh lý ngoại khoa.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_ck' => 'CK03',
                'ten_ck' => 'Nhi khoa',
                'mo_ta' => 'Khám và chăm sóc sức khỏe trẻ em.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_ck' => 'CK04',
                'ten_ck' => 'Tai Mũi Họng',
                'mo_ta' => 'Khám các bệnh lý tai, mũi và họng.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_ck' => 'CK05',
                'ten_ck' => 'Da liễu',
                'mo_ta' => 'Khám và tư vấn các bệnh lý về da.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
