<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhungGioKhamSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $data = [];

        $lichs = [
            'LLV01' => ['07:00:00', '11:30:00'],
            'LLV02' => ['07:00:00', '11:30:00'],
            'LLV03' => ['13:30:00', '17:00:00'],
            'LLV04' => ['13:30:00', '17:00:00'],
        ];

        foreach ($lichs as $maLich => [$batDau, $ketThuc]) {
            $start = strtotime($batDau);
            $end = strtotime($ketThuc);
            $index = 1;

            while ($start + 30 * 60 <= $end) {
                $gioBatDau = date('H:i:s', $start);
                $gioKetThuc = date('H:i:s', $start + 30 * 60);

                $data[] = [
                    'ma_khung_gio' => $maLich . '_KG' . str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                    'ma_lich' => $maLich,
                    'gio_bat_dau' => $gioBatDau,
                    'gio_ket_thuc' => $gioKetThuc,
                    'so_luot_toi_da' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $start += 30 * 60;
                $index++;
            }
        }

        DB::table('khung_gio_kham')->insert($data);
    }
}
