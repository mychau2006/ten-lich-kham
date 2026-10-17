<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HuyLichController extends Controller
{
    public function huy(string $maLichHen)
    {
        try {
            DB::transaction(function () use ($maLichHen) {
                // Khóa lịch hẹn để tránh hai yêu cầu xử lý cùng lúc
                $lich = DB::table('LICH_HEN')
                    ->where('ma_lich_hen', $maLichHen)
                    ->lockForUpdate()
                    ->first();

                if (!$lich) {
                    throw new DomainException('Lịch hẹn không tồn tại.');
                }

                // Chỉ tài khoản đã đặt lịch mới được hủy
                if ((string) $lich->ma_tk_dat !== (string) Auth::id()) {
                    throw new DomainException(
                        'Bạn không có quyền hủy lịch hẹn này.'
                    );
                }

                // Không cho hủy lịch đã hủy hoặc đã xử lý
                if ($lich->trang_thai !== 'da_dat') {
                    throw new DomainException(
                        'Lịch hẹn này không thể hủy.'
                    );
                }

                // Lấy ngày và giờ khám để không hủy lịch đã qua
                $thongTin = DB::table('KHUNG_GIO_KHAM as k')
                    ->join(
                        'LICH_LAM_VIEC as l',
                        'k.ma_lich',
                        '=',
                        'l.ma_lich'
                    )
                    ->where('k.ma_khung_gio', $lich->ma_khung_gio)
                    ->select(
                        'l.ngay_lam',
                        'k.gio_bat_dau'
                    )
                    ->first();

                if (!$thongTin) {
                    throw new DomainException(
                        'Không tìm thấy thông tin khung giờ khám.'
                    );
                }

                $batDau = Carbon::parse(
                    $thongTin->ngay_lam . ' ' . $thongTin->gio_bat_dau
                );

                if ($batDau->lte(now())) {
                    throw new DomainException(
                        'Không thể hủy lịch đã đến giờ khám hoặc đã qua.'
                    );
                }

                // Đánh dấu đã hủy; lượt trống sẽ được tính lại tự động
                DB::table('LICH_HEN')
                    ->where('ma_lich_hen', $maLichHen)
                    ->update([
                        'trang_thai' => 'da_huy',
                        'updated_at' => now(),
                    ]);
            });
        } catch (DomainException $e) {
            return back()->with('loi', $e->getMessage());
        }

        return back()->with(
            'thanh_cong',
            'Đã hủy lịch khám thành công.'
        );
    }
}
