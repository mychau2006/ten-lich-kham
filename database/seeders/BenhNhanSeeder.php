<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BenhNhanSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('benh_nhan')->insert([
            [
                'ma_bn' => 'BN01',
                'ma_tk' => null,
                'ho_ten' => 'Nguyễn Văn An',
                'ngay_sinh' => '2000-05-15',
                'gioi_tinh' => 'Nam',
                'cccd' => '000000000001',
                'so_dien_thoai' => '0910000001',
                'email' => 'benhnhan1@example.com',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_bn' => 'BN02',
                'ma_tk' => null,
                'ho_ten' => 'Trần Thị Mai',
                'ngay_sinh' => '1998-09-20',
                'gioi_tinh' => 'Nữ',
                'cccd' => '000000000002',
                'so_dien_thoai' => '0910000002',
                'email' => 'benhnhan2@example.com',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_bn' => 'BN03',
                'ma_tk' => null,
                'ho_ten' => 'Lê Minh Khang',
                'ngay_sinh' => '2010-03-10',
                'gioi_tinh' => 'Nam',
                'cccd' => '000000000003',
                'so_dien_thoai' => '0910000003',
                'email' => 'benhnhan3@example.com',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
