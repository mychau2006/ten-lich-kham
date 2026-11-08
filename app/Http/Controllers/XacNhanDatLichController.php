<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Jobs\GuiEmailXacNhanDatLich;

class XacNhanDatLichController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')->with('loi', 'Vui lòng đăng nhập để đặt lịch khám.');
        }

        $request->validate([
            'ma_khung_gio' => 'required|string|max:30',
            'ma_bn'        => 'required|string|max:30',
        ], [
            'ma_khung_gio.required' => 'Vui lòng chọn khung giờ khám.',
            'ma_bn.required'        => 'Vui lòng chọn hồ sơ bệnh nhân.',
        ]);

        $maKhung = (string) $request->input('ma_khung_gio');
        $maBn    = (string) $request->input('ma_bn');

try {
    $maLh = DB::transaction(function () use ($maKhung, $maBn) {
                // 1. Khóa dòng bệnh nhân (chỉ hồ sơ thuộc tài khoản đang đăng nhập)
                $bn = DB::table('benh_nhan')
                    ->where('ma_bn', $maBn)->where('ma_tk', Auth::id())
                    ->lockForUpdate()->first();
                if (!$bn) {
                    throw new DomainException('Hồ sơ bệnh nhân không hợp lệ.');
                }

                // 2. Khóa dòng khung giờ
                $k = DB::table('khung_gio_kham')->where('ma_khung_gio', $maKhung)->lockForUpdate()->first();
                if (!$k) {
                    throw new DomainException('Khung giờ khám không tồn tại.');
                }
            $llv = DB::table('lich_lam_viec')
    ->where('ma_lich', $k->ma_lich)
    ->first();

if (!$llv) {
    throw new DomainException('Không tìm thấy lịch làm việc của khung giờ này.');
}

$thoiDiemBatDau = Carbon::parse(
    $llv->ngay_lam . ' ' . $k->gio_bat_dau,
    'Asia/Ho_Chi_Minh'
);

if ($thoiDiemBatDau->lessThanOrEqualTo(now('Asia/Ho_Chi_Minh'))) {
    throw new DomainException('Khung giờ này đã qua hoặc đã bắt đầu. Vui lòng chọn khung giờ khác.');
}
                // 3. Kiểm tra trùng lịch (chỉ xét lịch chưa hủy)
                $trung = DB::table('lich_hen as h')
                    ->join('khung_gio_kham as kk', 'h.ma_khung_gio', '=', 'kk.ma_khung_gio')
                    ->join('lich_lam_viec as ll', 'kk.ma_lich', '=', 'll.ma_lich')
                    ->where('h.ma_bn', $maBn)
                    ->where('h.trang_thai', '<>', 'da_huy')
                    ->where('ll.ngay_lam', $llv->ngay_lam)
                    ->where(function ($q) use ($k, $llv) {
                        $q->where(function ($q2) use ($k) {          // trùng thời gian, dù khác bác sĩ
                            $q2->where('kk.gio_bat_dau', '<', $k->gio_ket_thuc)
                               ->where('kk.gio_ket_thuc', '>', $k->gio_bat_dau);
                        })->orWhere(function ($q2) use ($llv) {      // cùng bác sĩ trong cùng ca
                            $q2->where('ll.ma_bs', $llv->ma_bs)->where('ll.ma_ca', $llv->ma_ca);
                        });
                    })->exists();
                if ($trung) {
                    throw new DomainException('Hồ sơ này đã có lịch hẹn trùng thời gian hoặc đã đặt cùng bác sĩ trong ca này.');
                }

                // 4. Đếm lượt (lịch hẹn còn hiệu lực) và so với số lượt tối đa
                $daDat = DB::table('lich_hen')
                    ->where('ma_khung_gio', $maKhung)->where('trang_thai', '<>', 'da_huy')->count();
                if ($daDat >= $k->so_luot_toi_da) {
                    throw new DomainException('Khung giờ này đã hết lượt. Vui lòng chọn khung giờ khác.');
                }

                // 5. Tạo lịch hẹn với mã mới không trùng
                do {
                    $maLh = 'LH' . strtoupper(bin2hex(random_bytes(4)));
                } while (DB::table('lich_hen')->where('ma_lich_hen', $maLh)->exists());

                DB::table('lich_hen')->insert([
                    'ma_lich_hen'  => $maLh,
                    'ma_bn'        => $maBn,
                    'ma_khung_gio' => $maKhung,
                    'ma_tk_dat'    => Auth::id(),
                    'trang_thai'   => 'da_dat',
                    'uu_tien'      => 0,
                ]);
                return $maLh;
            });
            GuiEmailXacNhanDatLich::dispatch($maLh);
            
        } catch (DomainException $e) {
            return back()->with('loi', $e->getMessage());
        }

        return back()->with('thanh_cong', 'Đặt lịch khám thành công.');
    }
}