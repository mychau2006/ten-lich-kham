<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KetQuaCanLamSangSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('ket_qua_can_lam_sang')->insert([
            [
                'ma_ket_qua' => 'KQ001',
                'ma_phieu' => 'PK001',
                'loai_ket_qua' => 'xet_nghiem',
                'ten_ket_qua' => 'Kết quả xét nghiệm mẫu',
                'duong_dan_tep' => 'uploads/ket-qua/KQ001.pdf',
                'mo_ta' => 'Dữ liệu mẫu phục vụ kiểm thử.',
                'ngay_cap_nhat' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_ket_qua' => 'KQ002',
                'ma_phieu' => 'PK002',
                'loai_ket_qua' => 'chan_doan_hinh_anh',
                'ten_ket_qua' => 'Kết quả chẩn đoán hình ảnh mẫu',
                'duong_dan_tep' => 'uploads/ket-qua/KQ002.pdf',
                'mo_ta' => 'Dữ liệu mẫu phục vụ kiểm thử.',
                'ngay_cap_nhat' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}