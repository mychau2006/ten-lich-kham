<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class QuanTriLichHenController extends Controller
{
    public const TRANG_THAI = [
        'da_dat'     => 'Đã đặt',
        'cho_kham'   => 'Chờ khám',
        'dang_kham'  => 'Đang khám',
        'hoan_thanh' => 'Hoàn thành',
        'da_huy'     => 'Đã hủy',
        'vang_mat'   => 'Vắng mặt',
    ];

    private function chiAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->vai_tro === 'admin',
            403,
            'Bạn không có quyền truy cập trang này.'
        );
    }

    /**
     * Truy vấn lịch hẹn kèm thông tin bệnh nhân,
     * bác sĩ, chuyên khoa, ca làm việc và phòng khám.
     */
    private function truyVanGoc()
    {
        return DB::table('lich_hen as h')
            ->join(
                'khung_gio_kham as k',
                'h.ma_khung_gio',
                '=',
                'k.ma_khung_gio'
            )
            ->join(
                'lich_lam_viec as l',
                'k.ma_lich',
                '=',
                'l.ma_lich'
            )
            ->join(
                'ca_lam_viec as c',
                'l.ma_ca',
                '=',
                'c.ma_ca'
            )
            ->join(
                'phong_kham as p',
                'l.ma_phong',
                '=',
                'p.ma_phong'
            )
            ->join(
                'bac_si as b',
                'l.ma_bs',
                '=',
                'b.ma_bs'
            )
            ->join(
                'nhan_vien as n',
                'b.ma_nv',
                '=',
                'n.ma_nv'
            )
            ->join(
                'chuyen_khoa as ck',
                'b.ma_ck',
                '=',
                'ck.ma_ck'
            )
            ->join(
                'benh_nhan as bn',
                'h.ma_bn',
                '=',
                'bn.ma_bn'
            );
    }

    /**
     * Danh sách lịch hẹn và bộ lọc dành cho quản trị viên.
     */
    public function danhSach(Request $request)
    {
        $this->chiAdmin();

        $request->validate([
            'tu_ngay'  => 'nullable|date',
            'den_ngay' => 'nullable|date|after_or_equal:tu_ngay',
        ], [
            'tu_ngay.date' => 'Ngày bắt đầu không hợp lệ.',
            'den_ngay.date' => 'Ngày kết thúc không hợp lệ.',
            'den_ngay.after_or_equal' =>
                'Ngày kết thúc phải bằng hoặc sau ngày bắt đầu.',
        ]);

        $tt = (string) $request->query('trang_thai', '');
        $tuNgay = (string) $request->query('tu_ngay', '');
        $denNgay = (string) $request->query('den_ngay', '');
        $maCk = (string) $request->query('ma_ck', '');
        $tuKhoa = trim((string) $request->query('tu_khoa', ''));

        // Áp dụng các điều kiện lọc chung.
        $goc = $this->truyVanGoc();

        if ($tuNgay !== '') {
            $goc->where('l.ngay_lam', '>=', $tuNgay);
        }

        if ($denNgay !== '') {
            $goc->where('l.ngay_lam', '<=', $denNgay);
        }

        if ($maCk !== '') {
            $goc->where('b.ma_ck', $maCk);
        }

        if ($tuKhoa !== '') {
            $goc->where(function ($q) use ($tuKhoa) {
                $q->where('bn.ho_ten', 'like', '%' . $tuKhoa . '%')
                    ->orWhere(
                        'bn.so_dien_thoai',
                        'like',
                        '%' . $tuKhoa . '%'
                    )
                    ->orWhere(
                        'h.ma_lich_hen',
                        'like',
                        '%' . $tuKhoa . '%'
                    );
            });
        }

        // Đếm số lịch theo từng trạng thái,
        // vẫn giữ nguyên các bộ lọc chung.
        $dem = (clone $goc)
            ->select(
                'h.trang_thai',
                DB::raw('COUNT(*) as so')
            )
            ->groupBy('h.trang_thai')
            ->pluck('so', 'trang_thai');

        // Danh sách lịch hẹn theo trạng thái đang chọn.
        $dsQuery = clone $goc;

        if (array_key_exists($tt, self::TRANG_THAI)) {
            $dsQuery->where('h.trang_thai', $tt);
        } else {
            $tt = '';
        }

        $ds = $dsQuery
            ->orderByDesc('l.ngay_lam')
            ->orderByDesc('k.gio_bat_dau')
            ->select(
                'h.ma_lich_hen',
                'h.trang_thai',
                'h.uu_tien',
                'h.thoi_diem_check_in',
                'l.ngay_lam',
                'k.gio_bat_dau',
                'k.gio_ket_thuc',
                'c.ten_ca',
                'p.ten_phong',
                'n.ho_ten as ten_bs',
                'ck.ten_ck',
                'bn.ho_ten as ten_bn',
                'bn.so_dien_thoai'
            )
            ->paginate(15)
            ->withQueryString();

        return view('quan-tri.lich-hen-danh-sach', [
            'ds' => $ds,
            'dem' => $dem,
            'tongSo' => (int) $dem->sum(),
            'tenTt' => self::TRANG_THAI,
            'dsCk' => DB::table('chuyen_khoa')
                ->orderBy('ten_ck')
                ->get(),
            'tt' => $tt,
            'tuNgay' => $tuNgay,
            'denNgay' => $denNgay,
            'maCk' => $maCk,
            'tuKhoa' => $tuKhoa,
        ]);
    }

    /**
     * Chi tiết hiện tại của một lịch hẹn.
     */
    public function chiTiet(string $maLichHen)
    {
        $this->chiAdmin();

        $lh = $this->truyVanGoc()
            ->leftJoin(
                'tai_khoan as tk',
                'h.ma_tk_dat',
                '=',
                'tk.ma_tk'
            )
            ->where('h.ma_lich_hen', $maLichHen)
            ->first([
                'h.ma_lich_hen',
                'h.trang_thai',
                'h.uu_tien',
                'h.thoi_diem_check_in',
                'l.ma_lich',
                'l.ngay_lam',
                'k.gio_bat_dau',
                'k.gio_ket_thuc',
                'c.ten_ca',
                'p.ten_phong',
                'n.ho_ten as ten_bs',
                'ck.ten_ck',
                'bn.ho_ten as ten_bn',
                'bn.ngay_sinh',
                'bn.so_dien_thoai',
                'bn.ma_tk as tk_bn',
                'tk.so_dien_thoai as sdt_nguoi_dat',
                'tk.vai_tro as vai_tro_nguoi_dat',
            ]);

        abort_if(!$lh, 404);

        $phieu = Schema::hasTable('phieu_kham')
            ? DB::table('phieu_kham')
                ->where('ma_lich_hen', $maLichHen)
                ->first()
            : null;

        $thongBao = Schema::hasTable('thong_bao')
            ? DB::table('thong_bao')
                ->where('ma_lich_hen', $maLichHen)
                ->orderBy('thoi_diem')
                ->get()
            : collect();

        return view('quan-tri.lich-hen-chi-tiet', [
            'lh' => $lh,
            'phieu' => $phieu,
            'thongBao' => $thongBao,
            'tenTt' => self::TRANG_THAI,
        ]);
    }
}
