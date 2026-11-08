<?php

namespace App\Jobs;

use App\Mail\NhacLichHenMail;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class GuiEmailNhacLichHen implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $maLichHen
    ) {
    }

    public function handle(): void
    {
        $lich = DB::table('lich_hen as h')
            ->join('benh_nhan as bn', 'h.ma_bn', '=', 'bn.ma_bn')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('lich_lam_viec as ll', 'k.ma_lich', '=', 'll.ma_lich')
            ->join('nhan_vien as nv', function ($join) {
                $join->on(
                    DB::raw("CONCAT('NV', ll.ma_bs)"),
                    '=',
                    'nv.ma_nv'
                );
            })
            ->where('h.ma_lich_hen', $this->maLichHen)
            ->where('h.trang_thai', 'da_dat')
            ->select(
                'h.ma_lich_hen',
                'bn.email',
                'bn.ho_ten',
                'nv.ho_ten as ten_bac_si',
                'll.ngay_lam',
                'k.gio_bat_dau'
            )
            ->first();

        // Không gửi nếu lịch không còn hợp lệ hoặc bệnh nhân không có email.
        if (!$lich || empty($lich->email)) {
            return;
        }

        $duLieu = [
            'ma_lich_hen' => $lich->ma_lich_hen,
            'ho_ten'      => $lich->ho_ten,
            'ten_bac_si'  => $lich->ten_bac_si,
            'ngay_kham'   => date('d/m/Y', strtotime($lich->ngay_lam)),
            'gio_kham'    => substr($lich->gio_bat_dau, 0, 5),
        ];

       Mail::to($lich->email)
    ->send(new NhacLichHenMail($duLieu));

        // Đánh dấu đã gửi nhắc lịch.
        DB::table('lich_hen')
            ->where('ma_lich_hen', $this->maLichHen)
            ->whereNull('thoi_diem_nhac')
            ->update([
                'thoi_diem_nhac' => now('Asia/Ho_Chi_Minh'),
            ]);
    }
}