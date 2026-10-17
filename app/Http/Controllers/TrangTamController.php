<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrangTamController extends Controller
{
    public function lichHen()
    {
        $maTk = Auth::id();

        $lichHen = DB::table('LICH_HEN as h')
            ->join('BENH_NHAN as bn', 'h.ma_bn', '=', 'bn.ma_bn')
            ->join('KHUNG_GIO_KHAM as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('LICH_LAM_VIEC as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->join('BAC_SI as bs', 'l.ma_bs', '=', 'bs.ma_bs')
            ->join('NHAN_VIEN as nv', 'bs.ma_nv', '=', 'nv.ma_nv')
            ->join('CHUYEN_KHOA as ck', 'bs.ma_ck', '=', 'ck.ma_ck')
            ->where('h.ma_tk_dat', $maTk)
            ->select(
                'h.ma_lich_hen',
                'h.trang_thai',
                'bn.ho_ten',
                'ck.ten_ck',
                'nv.ho_ten as ten_bac_si',
                'l.ngay_lam',
                'k.gio_bat_dau',
                'k.gio_ket_thuc'
            )
            ->orderByDesc('l.ngay_lam')
            ->orderByDesc('k.gio_bat_dau')
            ->get();

        return view('lich-hen', compact('lichHen'));
    }

    public function lichSu()
    {
        return view('trang-tam', [
            'tieuDe' => 'Lịch sử khám',
            'active' => 'lich-su',
        ]);
    }
}
