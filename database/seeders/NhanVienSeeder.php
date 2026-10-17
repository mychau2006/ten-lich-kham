<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhanVienSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('nhan_vien')->insert([
            [
                'ma_nv' => 'NV01',
                'ma_tk' => 'TK02',
                'ho_ten' => 'Nguyễn Thị Lan',
                'so_dien_thoai' => '0900000001',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_nv' => 'NV02',
                'ma_tk' => 'TK03',
                'ho_ten' => 'Trần Văn Minh',
                'so_dien_thoai' => '0900000002',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_nv' => 'NV03',
                'ma_tk' => 'TK04',
                'ho_ten' => 'Lê Thị Hương',
                'so_dien_thoai' => '0900000003',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
