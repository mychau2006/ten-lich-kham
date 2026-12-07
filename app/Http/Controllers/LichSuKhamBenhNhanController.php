<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LichSuKhamBenhNhanController extends Controller
{
    /**
     * FR09: Xem danh sách lịch sử khám của bệnh nhân
     */
    public function index()
    {
        // Tìm các hồ sơ bệnh nhân thuộc tài khoản đang đăng nhập
        $maBnList = DB::table('benh_nhan')
            ->where('ma_tk', Auth::id())
            ->pluck('ma_bn');

        if ($maBnList->isEmpty()) {
            abort(403, 'Tài khoản chưa được liên kết với hồ sơ bệnh nhân.');
        }

        // Lấy hồ sơ bệnh nhân đầu tiên để hiển thị thông tin chung
        $benhNhan = DB::table('benh_nhan')
            ->whereIn('ma_bn', $maBnList)
            ->select('ma_bn', 'ho_ten')
            ->first();

        // Lấy các lần khám đã hoàn thành
        // Bao gồm lịch sử của bản thân và người thân
        $lichSuKham = DB::table('lich_hen as h')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->join('bac_si as bs', 'l.ma_bs', '=', 'bs.ma_bs')
            ->join('nhan_vien as nv', 'bs.ma_nv', '=', 'nv.ma_nv')
            ->join('phieu_kham as pk', 'h.ma_lich_hen', '=', 'pk.ma_lich_hen')
            ->whereIn('h.ma_bn', $maBnList)
            ->where('h.trang_thai', 'hoan_thanh')
            ->select(
                'h.ma_lich_hen',
                'h.ma_bn',
                'pk.ma_phieu',
                'l.ngay_lam',
                'k.gio_bat_dau',
                'k.gio_ket_thuc',
                'nv.ho_ten as ten_bac_si',
                'pk.chan_doan'
            )
            ->orderByDesc('l.ngay_lam')
            ->orderByDesc('k.gio_bat_dau')
            ->get();

        return view('benh-nhan.lich-su-kham', compact(
            'benhNhan',
            'lichSuKham'
        ));
    }

    /**
     * FR09: Xem chi tiết một lần khám
     */
    public function show($maLichHen)
    {
        // Tìm các hồ sơ bệnh nhân thuộc tài khoản đang đăng nhập
        $maBnList = DB::table('benh_nhan')
            ->where('ma_tk', Auth::id())
            ->pluck('ma_bn');

        if ($maBnList->isEmpty()) {
            abort(403, 'Tài khoản chưa được liên kết với hồ sơ bệnh nhân.');
        }

        // Lấy hồ sơ bệnh nhân đầu tiên để hiển thị thông tin chung
        $benhNhan = DB::table('benh_nhan')
            ->whereIn('ma_bn', $maBnList)
            ->select('ma_bn', 'ho_ten')
            ->first();

        // Lấy thông tin lần khám
        // Đồng thời kiểm tra lần khám có thuộc một trong các hồ sơ
        // của tài khoản đang đăng nhập hay không
        $lanKham = DB::table('lich_hen as h')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->join('bac_si as bs', 'l.ma_bs', '=', 'bs.ma_bs')
            ->join('nhan_vien as nv', 'bs.ma_nv', '=', 'nv.ma_nv')
            ->join('phieu_kham as pk', 'h.ma_lich_hen', '=', 'pk.ma_lich_hen')
            ->where('h.ma_lich_hen', $maLichHen)
            ->whereIn('h.ma_bn', $maBnList)
            ->where('h.trang_thai', 'hoan_thanh')
            ->select(
                'h.ma_lich_hen',
                'h.ma_bn',
                'h.trang_thai',
                'pk.ma_phieu',
                'pk.chan_doan',
                'pk.loi_dan',
                'l.ngay_lam',
                'k.gio_bat_dau',
                'k.gio_ket_thuc',
                'nv.ho_ten as ten_bac_si'
            )
            ->first();

        if (!$lanKham) {
            abort(404, 'Không tìm thấy lần khám.');
        }

        // Lấy đơn thuốc của lần khám
        $donThuoc = DB::table('ct_don_thuoc as ct')
            ->join('thuoc as t', 'ct.ma_thuoc', '=', 't.ma_thuoc')
            ->where('ct.ma_phieu', $lanKham->ma_phieu)
            ->select(
                'ct.ma_ct',
                't.ten_thuoc',
                't.don_vi',
                'ct.lieu_dung',
                'ct.so_luong'
            )
            ->orderBy('t.ten_thuoc')
            ->get();

        // FR10: Lấy kết quả cận lâm sàng của lần khám
        $ketQuaCanLamSang = DB::table('ket_qua_can_lam_sang')
            ->where('ma_phieu', $lanKham->ma_phieu)
            ->orderByDesc('ngay_cap_nhat')
            ->get();

        return view('benh-nhan.chi-tiet-lich-kham', compact(
            'benhNhan',
            'lanKham',
            'donThuoc',
            'ketQuaCanLamSang'
        ));
    }
}