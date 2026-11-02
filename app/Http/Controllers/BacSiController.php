<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\NhanVien;
use App\Models\LichLamViec;
use Illuminate\Support\Facades\DB;

class BacSiController extends Controller
{
    // Lấy thông tin bác sĩ đang đăng nhập
    private function layThongTinBacSi()
    {
        $nhanVien = NhanVien::where('ma_tk', Auth::id())
            ->with(['bacSi.nhanVien', 'bacSi.chuyenKhoa'])
            ->first();

        if (!$nhanVien || !$nhanVien->bacSi) {
            abort(403, 'Tài khoản chưa được liên kết với hồ sơ bác sĩ.');
        }

        return $nhanVien->bacSi;
    }

    // Trang tổng quan bác sĩ
    public function tongQuan()
    {
        $bacSi = $this->layThongTinBacSi();

        return view('bac-si.tong-quan', compact('bacSi'));
    }

    // FR16: Xem lịch làm việc cá nhân
    public function lichLamViec(Request $request)
    {
        $bacSi = $this->layThongTinBacSi();

        $ngayChon = $request->query('ngay')
            ? \Carbon\Carbon::parse($request->query('ngay'))
            : now();

        $batDauTuan = $ngayChon->copy()->startOfWeek(
            \Carbon\Carbon::MONDAY
        );

        $ketThucTuan = $batDauTuan->copy()->endOfWeek(
            \Carbon\Carbon::SUNDAY
        );

        $lichLamViec = LichLamViec::with([
                'caLamViec',
                'phongKham',
                'khungGioKham.lichHen'
            ])
            ->where('ma_bs', $bacSi->ma_bs)
            ->whereBetween('ngay_lam', [
                $batDauTuan->toDateString(),
                $ketThucTuan->toDateString()
            ])
            ->get();

        foreach ($lichLamViec as $lich) {
            $lich->setRelation(
                'khungGioKham',
                $lich->khungGioKham->sortBy('gio_bat_dau')->values()
            );
        }

        return view('bac-si.lich-lam-viec', compact(
            'bacSi',
            'lichLamViec',
            'batDauTuan',
            'ketThucTuan'
        ));
    }
    // FR17: Xem danh sách chờ khám
public function danhSachCho()
{
    $bacSi = $this->layThongTinBacSi();

    // Danh sách bệnh nhân đã được lễ tân xác nhận đến
    $danhSachCho = DB::table('lich_hen as h')
        ->join('benh_nhan as bn', 'h.ma_bn', '=', 'bn.ma_bn')
        ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
        ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
        ->where('l.ma_bs', $bacSi->ma_bs)
        ->whereDate('l.ngay_lam', today())
        ->where('h.trang_thai', 'cho_kham')
        ->whereNotNull('h.thoi_diem_check_in')
        ->orderByDesc('h.uu_tien')
        ->orderBy('h.thoi_diem_check_in')
        ->orderBy('k.gio_bat_dau')
        ->select(
            'h.ma_lich_hen',
            'h.trang_thai',
            'h.uu_tien',
            'h.thoi_diem_check_in',
            'bn.ho_ten',
            'k.gio_bat_dau',
            'k.gio_ket_thuc'
        )
        ->get();

    // Bệnh nhân bác sĩ đang khám
    $benhNhanDangKham = DB::table('lich_hen as h')
        ->join('benh_nhan as bn', 'h.ma_bn', '=', 'bn.ma_bn')
        ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
        ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
        ->where('l.ma_bs', $bacSi->ma_bs)
        ->where('h.trang_thai', 'dang_kham')
        ->select(
            'h.ma_lich_hen',
            'h.trang_thai',
            'bn.ho_ten',
            'k.gio_bat_dau',
            'k.gio_ket_thuc'
        )
        ->first();

    return view('bac-si.danh-sach-cho', compact(
        'bacSi',
        'danhSachCho',
        'benhNhanDangKham'
    ));
}


// FR17: Gọi bệnh nhân tiếp theo
public function goiBenhNhanTiepTheo()
{
    $bacSi = $this->layThongTinBacSi();

    try {
        DB::transaction(function () use ($bacSi) {

            // Khóa bản ghi bác sĩ để tuần tự hóa các thao tác gọi bệnh nhân
            $bacSiBiKhoa = DB::table('bac_si')
                ->where('ma_bs', $bacSi->ma_bs)
                ->lockForUpdate()
                ->first();

            if (!$bacSiBiKhoa) {
                throw new \Exception('Không tìm thấy thông tin bác sĩ.');
            }

            // BR05: Không gọi người tiếp theo nếu bác sĩ còn bệnh nhân đang khám
            $dangKham = DB::table('lich_hen as h')
                ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
                ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
                ->where('l.ma_bs', $bacSi->ma_bs)
                ->where('h.trang_thai', 'dang_kham')
                ->exists();

            if ($dangKham) {
                throw new \Exception(
                    'Vui lòng hoàn tất phiếu khám của bệnh nhân hiện tại trước khi gọi người tiếp theo.'
                );
            }

            // Tìm bệnh nhân tiếp theo theo thứ tự ưu tiên và thời điểm đến
            $benhNhanTiepTheo = DB::table('lich_hen as h')
                ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
                ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
                ->where('l.ma_bs', $bacSi->ma_bs)
                ->whereDate('l.ngay_lam', today())
                ->where('h.trang_thai', 'cho_kham')
                ->whereNotNull('h.thoi_diem_check_in')
                ->orderByDesc('h.uu_tien')
                ->orderBy('h.thoi_diem_check_in')
                ->orderBy('k.gio_bat_dau')
                ->select('h.ma_lich_hen')
                ->lockForUpdate()
                ->first();

            if (!$benhNhanTiepTheo) {
                throw new \Exception('Hiện không có bệnh nhân nào đang chờ khám.');
            }

            // Chỉ chuyển trạng thái nếu lịch hẹn vẫn đang chờ khám
            $soDongCapNhat = DB::table('lich_hen')
                ->where('ma_lich_hen', $benhNhanTiepTheo->ma_lich_hen)
                ->where('trang_thai', 'cho_kham')
                ->whereNotNull('thoi_diem_check_in')
                ->update([
                    'trang_thai' => 'dang_kham',
                    'updated_at' => now()
                ]);

            if ($soDongCapNhat !== 1) {
                throw new \Exception(
                    'Lịch hẹn đã thay đổi. Vui lòng tải lại danh sách chờ.'
                );
            }
        });

        return redirect()
            ->route('bac-si.danh-sach-cho')
            ->with('success', 'Đã gọi bệnh nhân tiếp theo.');

    } catch (\Exception $e) {

        return redirect()
            ->route('bac-si.danh-sach-cho')
            ->with('error', $e->getMessage());
    }
}
}