<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use DomainException;

class PhieuKhamController extends Controller
{
    /**
     * Lấy mã bác sĩ đang đăng nhập.
     */
    private function layMaBacSi()
    {
        $bacSi = DB::table('bac_si as bs')
            ->join('nhan_vien as nv', 'bs.ma_nv', '=', 'nv.ma_nv')
            ->where('nv.ma_tk', Auth::id())
            ->select('bs.ma_bs')
            ->first();

        if (!$bacSi) {
            abort(403, 'Tài khoản chưa được liên kết với hồ sơ bác sĩ.');
        }

        return $bacSi->ma_bs;
    }

    /**
     * Hiển thị phiếu khám.
     */
    public function create($maLichHen)
    {
        $maBs = $this->layMaBacSi();

        $lichHen = DB::table('lich_hen as h')
            ->join('benh_nhan as bn', 'h.ma_bn', '=', 'bn.ma_bn')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->where('h.ma_lich_hen', $maLichHen)
            ->where('l.ma_bs', $maBs)
            ->select(
                'h.ma_lich_hen',
                'h.trang_thai',
                'bn.ma_bn',
                'bn.ho_ten',
                'bn.ngay_sinh',
                'bn.gioi_tinh',
                'bn.so_dien_thoai',
                'k.gio_bat_dau',
                'k.gio_ket_thuc',
                'l.ngay_lam'
            )
            ->first();

        abort_unless($lichHen, 404, 'Không tìm thấy lịch hẹn thuộc bác sĩ này.');

        if ($lichHen->trang_thai !== 'dang_kham') {
            return redirect()->route('bac-si.danh-sach-cho')
                ->with('error', 'Chỉ được lập phiếu khám khi bệnh nhân đang được khám.');
        }

        $daCoPhieu = DB::table('phieu_kham')
            ->where('ma_lich_hen', $maLichHen)
            ->exists();

        if ($daCoPhieu) {
            return redirect()->route('bac-si.danh-sach-cho')
                ->with('error', 'Lịch hẹn này đã có phiếu khám.');
        }

        return view('bac-si.phieu-kham', compact('lichHen'));
    }

    /**
     * Lưu phiếu khám và hoàn tất lượt khám.
     */
    public function store(Request $request, $maLichHen)
    {
        $request->validate([
            'chan_doan' => 'required|string|max:10000',
            'loi_dan'   => 'nullable|string|max:10000',
        ], [
            'chan_doan.required' => 'Vui lòng nhập chẩn đoán.',
            'chan_doan.max'      => 'Chẩn đoán không được vượt quá 10.000 ký tự.',
            'loi_dan.max'        => 'Lời dặn không được vượt quá 10.000 ký tự.',
        ]);

        $maBs = $this->layMaBacSi();

        try {
            DB::transaction(function () use ($request, $maLichHen, $maBs) {

                // Khóa dòng bác sĩ để đồng bộ với thao tác gọi bệnh nhân tiếp theo.
                $bacSiBiKhoa = DB::table('bac_si')
                    ->where('ma_bs', $maBs)
                    ->lockForUpdate()
                    ->first();

                if (!$bacSiBiKhoa) {
                    throw new DomainException('Không tìm thấy hồ sơ bác sĩ.');
                }

                // Khóa lịch hẹn.
                $lichHen = DB::table('lich_hen')
                    ->where('ma_lich_hen', $maLichHen)
                    ->lockForUpdate()
                    ->first();

                if (!$lichHen) {
                    throw new DomainException('Không tìm thấy lịch hẹn.');
                }

                // Kiểm tra lịch hẹn có thuộc bác sĩ đang đăng nhập không.
                $thuocBacSi = DB::table('khung_gio_kham as k')
                    ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
                    ->where('k.ma_khung_gio', $lichHen->ma_khung_gio)
                    ->where('l.ma_bs', $maBs)
                    ->exists();

                if (!$thuocBacSi) {
                    throw new DomainException('Bạn không có quyền lập phiếu khám cho lịch hẹn này.');
                }

                if ($lichHen->trang_thai !== 'dang_kham') {
                    throw new DomainException('Lịch hẹn không ở trạng thái đang khám.');
                }

                // Không cho phép tạo phiếu khám trùng lịch hẹn.
                $daCoPhieu = DB::table('phieu_kham')
                    ->where('ma_lich_hen', $maLichHen)
                    ->exists();

                if ($daCoPhieu) {
                    throw new DomainException('Lịch hẹn này đã có phiếu khám.');
                }

                // Sinh mã phiếu khám không trùng.
                do {
                    $maPhieu = 'PK' . strtoupper(bin2hex(random_bytes(4)));
                } while (
                    DB::table('phieu_kham')
                        ->where('ma_phieu', $maPhieu)
                        ->exists()
                );

                // Lưu phiếu khám.
                DB::table('phieu_kham')->insert([
                    'ma_phieu'    => $maPhieu,
                    'ma_lich_hen' => $maLichHen,
                    'chan_doan'   => $request->input('chan_doan'),
                    'loi_dan'     => $request->input('loi_dan'),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                // Hoàn tất lịch hẹn sau khi lưu phiếu khám thành công.
                $soDongCapNhat = DB::table('lich_hen')
                    ->where('ma_lich_hen', $maLichHen)
                    ->where('trang_thai', 'dang_kham')
                    ->update([
                        'trang_thai' => 'hoan_thanh',
                        'updated_at' => now(),
                    ]);

                if ($soDongCapNhat !== 1) {
                    throw new DomainException('Không thể cập nhật trạng thái lịch hẹn.');
                }
            });

        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('bac-si.danh-sach-cho')
            ->with('success', 'Đã lưu phiếu khám và hoàn tất lượt khám.');
    }
}
