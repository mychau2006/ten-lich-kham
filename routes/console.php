<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
use App\Jobs\GuiEmailNhacLichHen;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    $mocBatDau = now('Asia/Ho_Chi_Minh')->addHours(23);
    $mocKetThuc = now('Asia/Ho_Chi_Minh')->addHours(25);

    $lichHen = DB::table('lich_hen as h')
        ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
        ->join('lich_lam_viec as ll', 'k.ma_lich', '=', 'll.ma_lich')
        ->where('h.trang_thai', 'da_dat')
        ->whereNull('h.thoi_diem_nhac')
        ->whereRaw(
            "TIMESTAMP(ll.ngay_lam, k.gio_bat_dau) BETWEEN ? AND ?",
            [
                $mocBatDau->format('Y-m-d H:i:s'),
                $mocKetThuc->format('Y-m-d H:i:s'),
            ]
        )
        ->select('h.ma_lich_hen')
        ->get();

    foreach ($lichHen as $lich) {
        GuiEmailNhacLichHen::dispatch($lich->ma_lich_hen);
    }
})->hourly();