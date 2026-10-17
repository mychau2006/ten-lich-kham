<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ChuyenKhoaSeeder::class,
            PhongKhamSeeder::class,
            CaLamViecSeeder::class,
            TaiKhoanSeeder::class,
            NhanVienSeeder::class,
            BacSiSeeder::class,
            BenhNhanSeeder::class,
            LichLamViecSeeder::class,
            KhungGioKhamSeeder::class,
            ThuocSeeder::class,
            LichHenSeeder::class,
            PhieuKhamSeeder::class,
            CtDonThuocSeeder::class,
            KetQuaCanLamSangSeeder::class,
        ]);
    }
}
