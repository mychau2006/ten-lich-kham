<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhieuKhamSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('phieu_kham')->insert([
            [
                'ma_phieu' => 'PK001',
                'ma_lich_hen' => 'LH001',
                'chan_doan' => 'Dữ liệu chẩn đoán mẫu phục vụ kiểm thử.',
                'loi_dan' => 'Nghỉ ngơi và theo dõi sức khỏe.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_phieu' => 'PK002',
                'ma_lich_hen' => 'LH002',
                'chan_doan' => 'Dữ liệu chẩn đoán mẫu phục vụ kiểm thử.',
                'loi_dan' => 'Tái khám theo lịch hẹn nếu cần.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}