<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminThongKeController extends Controller
{
    public function index(Request $request)
    {
        /*
         * Mặc định: tháng hiện tại
         */
        $tuNgay = $request->input(
            'tu_ngay',
            now()->startOfMonth()->format('Y-m-d')
        );

        $denNgay = $request->input(
            'den_ngay',
            now()->endOfMonth()->format('Y-m-d')
        );

        /*
         * Chuyên khoa được chọn.
         * null = tất cả chuyên khoa.
         */
        $maChuyenKhoa = $request->input('ma_ck');

        /*
         * Kiểm tra khoảng ngày.
         */
        $ngayHopLe = $tuNgay <= $denNgay;

        /*
         * Lấy toàn bộ danh sách chuyên khoa.
         * Mục đích: dropdown luôn có đầy đủ chuyên khoa,
         * kể cả khoa chưa có bệnh nhân trong khoảng thời gian.
         */
        $danhSachChuyenKhoa = DB::table('chuyen_khoa')
            ->select('ma_ck', 'ten_ck')
            ->orderBy('ten_ck')
            ->get();

        /*
         * Nếu ngày không hợp lệ thì trả về dữ liệu rỗng.
         */
        if (!$ngayHopLe) {
            return view('admin.thong-ke', [
                'tuNgay' => $tuNgay,
                'denNgay' => $denNgay,
                'maChuyenKhoa' => $maChuyenKhoa,

                'danhSachChuyenKhoa' => $danhSachChuyenKhoa,

                'tongLuotKham' => 0,
                'tongLichDaKetThuc' => 0,
                'lichDaHuy' => 0,
                'khongDen' => 0,

                'tyLeHuy' => 0,
                'tyLeVang' => 0,

                'theoChuyenKhoa' => collect(),

                'ngayHopLe' => false,
            ]);
        }

        /*
         * Query nền:
         *
         * LICH_HEN
         * -> KHUNG_GIO_KHAM
         * -> LICH_LAM_VIEC
         * -> BAC_SI
         * -> CHUYEN_KHOA
         */
        $queryLichHen = DB::table('lich_hen as h')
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
                'bac_si as bs',
                'l.ma_bs',
                '=',
                'bs.ma_bs'
            )
            ->whereBetween('l.ngay_lam', [$tuNgay, $denNgay]);

        /*
         * Nếu người dùng chọn chuyên khoa
         * thì toàn bộ thống kê đều lọc theo chuyên khoa đó.
         */
        if (!empty($maChuyenKhoa)) {
            $queryLichHen->where('bs.ma_ck', $maChuyenKhoa);
        }

        /*
         * Tổng số lượt khám:
         * chỉ tính các lịch đã hoàn thành.
         */
        $tongLuotKham = (clone $queryLichHen)
            ->where('h.trang_thai', 'hoan_thanh')
            ->count();

        /*
         * Các lịch đã có kết quả cuối cùng:
         *
         * - hoan_thanh
         * - da_huy
         * - vang_mat
         *
         * Không tính các lịch tương lai/chưa kết thúc.
         */
        $tongLichDaKetThuc = (clone $queryLichHen)
            ->whereIn('h.trang_thai', [
                'hoan_thanh',
                'da_huy',
                'vang_mat',
            ])
            ->count();

        /*
         * Số lịch đã hủy.
         */
        $lichDaHuy = (clone $queryLichHen)
            ->where('h.trang_thai', 'da_huy')
            ->count();

        /*
         * Số lịch vắng mặt.
         */
        $khongDen = (clone $queryLichHen)
            ->where('h.trang_thai', 'vang_mat')
            ->count();

        /*
         * Tỷ lệ hủy / vắng.
         *
         * Mẫu số là các lịch đã kết thúc,
         * không tính lịch tương lai.
         */
        $tyLeHuy = $tongLichDaKetThuc > 0
            ? round(($lichDaHuy / $tongLichDaKetThuc) * 100, 1)
            : 0;

        $tyLeVang = $tongLichDaKetThuc > 0
            ? round(($khongDen / $tongLichDaKetThuc) * 100, 1)
            : 0;

        /*
         * Thống kê số bệnh nhân theo TẤT CẢ chuyên khoa.
         *
         * COUNT(DISTINCT h.ma_bn)
         * = mỗi bệnh nhân chỉ được tính 1 lần trong một chuyên khoa
         * trong khoảng thời gian đang xem.
         */
        $querySoBenhNhan = DB::table('lich_hen as h')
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
                'bac_si as bs',
                'l.ma_bs',
                '=',
                'bs.ma_bs'
            )
            ->join(
                'chuyen_khoa as ck',
                'bs.ma_ck',
                '=',
                'ck.ma_ck'
            )
            ->where('h.trang_thai', 'hoan_thanh')
            ->whereBetween('l.ngay_lam', [$tuNgay, $denNgay]);

        /*
         * Nếu chọn riêng chuyên khoa
         * thì thống kê cũng chỉ lấy khoa đó.
         */
        if (!empty($maChuyenKhoa)) {
            $querySoBenhNhan->where('ck.ma_ck', $maChuyenKhoa);
        }

        /*
         * Lấy số bệnh nhân theo từng chuyên khoa.
         */
        $soBenhNhanTheoKhoa = $querySoBenhNhan
            ->select(
                'ck.ma_ck',
                DB::raw('COUNT(DISTINCT h.ma_bn) as so_benh_nhan')
            )
            ->groupBy('ck.ma_ck')
            ->get()
            ->keyBy('ma_ck');

        /*
         * Ghép với TOÀN BỘ danh sách chuyên khoa.
         *
         * Khoa không có bệnh nhân => 0.
         *
         * Nhờ vậy báo cáo luôn thể hiện đầy đủ các chuyên khoa.
         */
        $theoChuyenKhoa = $danhSachChuyenKhoa
            ->map(function ($chuyenKhoa) use ($soBenhNhanTheoKhoa) {

                $duLieu = $soBenhNhanTheoKhoa->get(
                    $chuyenKhoa->ma_ck
                );

                return (object) [
                    'ma_ck' => $chuyenKhoa->ma_ck,
                    'ten_ck' => $chuyenKhoa->ten_ck,
                    'so_benh_nhan' => $duLieu
                        ? (int) $duLieu->so_benh_nhan
                        : 0,
                ];
            });

        /*
         * Nếu xem tất cả:
         * sắp xếp giảm dần theo số bệnh nhân.
         *
         * Nếu chọn một khoa:
         * khoa đó sẽ được giữ lại duy nhất.
         */
        if (empty($maChuyenKhoa)) {
            $theoChuyenKhoa = $theoChuyenKhoa
                ->sortByDesc('so_benh_nhan')
                ->values();
        } else {
            $theoChuyenKhoa = $theoChuyenKhoa
                ->filter(function ($item) use ($maChuyenKhoa) {
                    return $item->ma_ck === $maChuyenKhoa;
                })
                ->values();
        }

        return view('admin.thong-ke', compact(
            'tuNgay',
            'denNgay',
            'maChuyenKhoa',

            'danhSachChuyenKhoa',

            'tongLuotKham',
            'tongLichDaKetThuc',
            'lichDaHuy',
            'khongDen',

            'tyLeHuy',
            'tyLeVang',

            'theoChuyenKhoa',

            'ngayHopLe'
        ));
    }
}