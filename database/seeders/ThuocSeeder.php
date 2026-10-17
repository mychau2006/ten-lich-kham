<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThuocSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('thuoc')->insert([
            [
                'ma_thuoc' => 'TH001',
                'ten_thuoc' => 'Paracetamol 500mg',
                'don_vi' => 'Viên',
                'mo_ta' => 'Dữ liệu mẫu phục vụ kiểm thử.',
                'trang_thai' => 'con_dung',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_thuoc' => 'TH002',
                'ten_thuoc' => 'Vitamin C 500mg',
                'don_vi' => 'Viên',
                'mo_ta' => 'Dữ liệu mẫu phục vụ kiểm thử.',
                'trang_thai' => 'con_dung',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_thuoc' => 'TH003',
                'ten_thuoc' => 'Nước muối sinh lý',
                'don_vi' => 'Chai',
                'mo_ta' => 'Dữ liệu mẫu phục vụ kiểm thử.',
                'trang_thai' => 'con_dung',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_thuoc' => 'TH004',
                'ten_thuoc' => 'Men vi sinh',
                'don_vi' => 'Gói',
                'mo_ta' => 'Dữ liệu mẫu phục vụ kiểm thử.',
                'trang_thai' => 'ngung',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
