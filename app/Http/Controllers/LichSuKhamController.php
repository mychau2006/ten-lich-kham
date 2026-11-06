<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\NhanVien;

class LichSuKhamController extends Controller
{
    // Lấy thông tin bác sĩ đang đăng nhập
    private function layThongTinBacSi()
    {
        $nhanVien = NhanVien::where('ma_tk', Auth::id())
            ->with('bacSi')
            ->first();

        if (!$nhanVien || !$nhanVien->bacSi) {
            abort(403, 'Tài khoản chưa được liên kết với hồ sơ bác sĩ.');
        }

        return $nhanVien->bacSi;
    }

    // FR18: Tra cứu lịch sử khám cũ
    public function index($maLichHen)
    {
        $bacSi = $this->layThongTinBacSi();

        // Kiểm tra lịch hẹn đang chọn có thuộc bác sĩ đăng nhập không
        $lichHenHienTai = DB::table('lich_hen as h')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->join('benh_nhan as bn', 'h.ma_bn', '=', 'bn.ma_bn')
            ->where('h.ma_lich_hen', $maLichHen)
->where('l.ma_bs', $bacSi->ma_bs)
->whereIn('h.trang_thai', ['cho_kham', 'dang_kham'])
            ->select(
                'h.ma_lich_hen',
                'h.ma_bn',
                'h.trang_thai',
                'bn.ho_ten',
                'bn.ngay_sinh',
                'bn.gioi_tinh',
                'bn.so_dien_thoai',
                'bn.email'
            )
            ->first();

        if (!$lichHenHienTai) {
            abort(404, 'Không tìm thấy lịch hẹn hoặc bạn không có quyền truy cập.');
        }

        // Lấy các lần khám cũ đã hoàn thành của bệnh nhân
        $lichSuKham = DB::table('lich_hen as h')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->join('phieu_kham as pk', 'h.ma_lich_hen', '=', 'pk.ma_lich_hen')
            ->join('bac_si as bs', 'l.ma_bs', '=', 'bs.ma_bs')
            ->join('nhan_vien as nv', 'bs.ma_nv', '=', 'nv.ma_nv')
            ->where('h.ma_bn', $lichHenHienTai->ma_bn)
            ->where('h.trang_thai', 'hoan_thanh')
            ->where('h.ma_lich_hen', '<>', $maLichHen)
            ->orderByDesc('l.ngay_lam')
            ->orderByDesc('k.gio_bat_dau')
            ->select(
                'h.ma_lich_hen',
                'l.ngay_lam',
                'k.gio_bat_dau',
                'k.gio_ket_thuc',
                'nv.ho_ten as ten_bac_si',
                'pk.ma_phieu',
                'pk.chan_doan',
                'pk.loi_dan'
            )
            ->get();

        // Lấy thuốc thuộc từng phiếu khám
        foreach ($lichSuKham as $lanKham) {
            $lanKham->donThuoc = DB::table('ct_don_thuoc as ct')
                ->join('thuoc as t', 'ct.ma_thuoc', '=', 't.ma_thuoc')
                ->where('ct.ma_phieu', $lanKham->ma_phieu)
                ->select(
                    't.ten_thuoc',
                    't.don_vi',
                    'ct.lieu_dung',
                    'ct.so_luong'
                )
                ->get();

                $lanKham->ketQuaCanLamSang = DB::table('ket_qua_can_lam_sang')
    ->where('ma_phieu', $lanKham->ma_phieu)
    ->orderByDesc('ngay_cap_nhat')
    ->get();
        }

        return view('bac-si.lich-su-kham', compact(
            'bacSi',
            'lichHenHienTai',
            'lichSuKham'
        ));
    }
}
