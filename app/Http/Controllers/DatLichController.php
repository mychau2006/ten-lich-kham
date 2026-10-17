<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DatLichController extends Controller
{
    public function index(Request $request)
    {
        $maCk = trim((string) $request->query('ma_ck', ''));
        $maBs = trim((string) $request->query('ma_bs', ''));

        $chuyenKhoa = DB::table('chuyen_khoa')->orderBy('ten_ck')->get();

        $truyVanBacSi = DB::table('bac_si')
            ->join('nhan_vien', 'bac_si.ma_nv', '=', 'nhan_vien.ma_nv')
            ->join('chuyen_khoa', 'bac_si.ma_ck', '=', 'chuyen_khoa.ma_ck')
            ->select('bac_si.ma_bs', 'bac_si.ma_ck', 'bac_si.hoc_vi', 'bac_si.mo_ta',
                     'nhan_vien.ho_ten', 'chuyen_khoa.ten_ck');

        $bacSiChon = $maBs !== '' ? (clone $truyVanBacSi)->where('bac_si.ma_bs', $maBs)->first() : null;
        if ($bacSiChon && $maCk === '') {
            $maCk = (string) $bacSiChon->ma_ck;
        }
        $bacSi = $maCk !== ''
            ? (clone $truyVanBacSi)->where('bac_si.ma_ck', $maCk)->orderBy('nhan_vien.ho_ten')->get()
            : collect();

        // Hồ sơ của tài khoản: bản thân và người thân
        $hoSo = Auth::check()
            ? DB::table('benh_nhan')->where('ma_tk', Auth::id())
                ->orderByDesc('la_ban_than')->orderBy('ma_bn')
                ->get(['ma_bn', 'ho_ten', 'ngay_sinh', 'so_dien_thoai', 'la_ban_than'])
            : collect();
        $banThan   = $hoSo->firstWhere('la_ban_than', 1);
        $nguoiThan = $hoSo->filter(function ($h) { return !$h->la_ban_than; })->values();
        $chonBn    = (string) session('chon_bn', $banThan->ma_bn ?? '');

        return view('dat-lich', compact('chuyenKhoa', 'maCk', 'maBs', 'bacSi', 'bacSiChon', 'banThan', 'nguoiThan', 'chonBn'));
    }

    // Các ngày bác sĩ có ca làm việc (cho FullCalendar)
    public function lichLamViec(Request $request)
    {
        $ds = DB::table('lich_lam_viec as l')
            ->join('ca_lam_viec as c', 'l.ma_ca', '=', 'c.ma_ca')
            ->where('l.ma_bs', (string) $request->query('ma_bs'))
            ->where('l.ngay_lam', '>=', Carbon::today()->toDateString())
            ->get(['l.ngay_lam', 'c.ten_ca']);

        return response()->json($ds->map(function ($r) {
            return ['title' => $r->ten_ca, 'start' => $r->ngay_lam, 'allDay' => true];
        })->values());
    }

       // Khung giờ của một ngày: còn lượt, hết lượt, đã qua giờ
    public function khungGio(Request $request)
    {
        $maBs = (string) $request->query('ma_bs');
        $ngay = (string) $request->query('ngay');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay) || Carbon::parse($ngay)->lt(Carbon::today())) {
            return response()->json([]);
        }

        $rows = DB::table('khung_gio_kham as k')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->where('l.ma_bs', $maBs)
            ->where('l.ngay_lam', $ngay)
            ->orderBy('k.gio_bat_dau')
            ->select('k.ma_khung_gio', 'k.gio_bat_dau', 'k.gio_ket_thuc', 'k.so_luot_toi_da',
                DB::raw("(select count(*) from lich_hen h where h.ma_khung_gio = k.ma_khung_gio and h.trang_thai <> 'da_huy') as da_dat"))
            ->get();

        return response()->json($rows->map(function ($r) use ($ngay) {
            $con = max(0, $r->so_luot_toi_da - $r->da_dat);
            $qua = Carbon::parse($ngay . ' ' . $r->gio_bat_dau)->isPast();
            return [
                'ma_khung_gio' => $r->ma_khung_gio,
                'gio_bat_dau'  => substr($r->gio_bat_dau, 0, 5),
                'gio_ket_thuc' => substr($r->gio_ket_thuc, 0, 5),
                'con'          => $con,
                'trang_thai'   => $qua ? 'qua' : ($con > 0 ? 'con' : 'het'),
            ];
        })->values());
    }
}