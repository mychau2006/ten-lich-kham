<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TaiKhoanSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('12345678');

        DB::table('tai_khoan')->insert([
            [
                'ma_tk' => 'TK01',
                'email' => 'admin@example.com',
                'so_dien_thoai' => '0900000001',
                'mat_khau' => $password,
                'vai_tro' => 'admin',
                'trang_thai' => 'hoat_dong',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_tk' => 'TK02',
                'email' => 'letan@example.com',
                'so_dien_thoai' => '0900000002',
                'mat_khau' => $password,
                'vai_tro' => 'le_tan',
                'trang_thai' => 'hoat_dong',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_tk' => 'TK03',
                'email' => 'bacsi1@example.com',
                'so_dien_thoai' => '0900000003',
                'mat_khau' => $password,
                'vai_tro' => 'bac_si',
                'trang_thai' => 'hoat_dong',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ma_tk' => 'TK04',
                'email' => 'bacsi2@example.com',
                'so_dien_thoai' => '0900000004',
                'mat_khau' => $password,
                'vai_tro' => 'bac_si',
                'trang_thai' => 'hoat_dong',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}