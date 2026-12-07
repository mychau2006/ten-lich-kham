<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
$thuocs = DB::table('thuoc')
    ->where('trang_thai', 'con_dung')
    ->orderBy('ten_thuoc')
    ->get();

$danhMucThuoc = $thuocs->map(function ($thuoc) {
    return [
        'ma_thuoc' => $thuoc->ma_thuoc,
        'ten_thuoc' => $thuoc->ten_thuoc,
        'don_vi' => $thuoc->don_vi,
    ];
})->values();

return view('bac-si.phieu-kham', compact('lichHen', 'thuocs', 'danhMucThuoc'));}
 
    /**
     * Lưu phiếu khám và hoàn tất lượt khám.
     */
   
public function store(Request $request, $maLichHen)
{
    $request->validate([
        'chan_doan'   => 'required|string|max:10000',
        'loi_dan'     => 'nullable|string|max:10000',
        'thuoc'       => 'nullable|array',
        'thuoc.*'     => 'required|string|distinct|exists:thuoc,ma_thuoc',
        'lieu_dung'   => 'nullable|array',
        'lieu_dung.*' => 'required|string|max:255',
        'so_luong'    => 'nullable|array',
        'so_luong.*'  => 'required|integer|min:1',
    ], [
        'chan_doan.required' => 'Vui lòng nhập chẩn đoán.',
        'chan_doan.max' => 'Chẩn đoán không được vượt quá 10.000 ký tự.',
        'loi_dan.max' => 'Lời dặn không được vượt quá 10.000 ký tự.',
        'thuoc.*.required' => 'Vui lòng chọn thuốc.',
        'thuoc.*.exists' => 'Có thuốc không tồn tại trong danh mục.',
        'thuoc.*.distinct' => 'Không được chọn trùng một loại thuốc trong đơn.',
        'lieu_dung.*.required' => 'Vui lòng nhập liều dùng cho từng thuốc.',
        'lieu_dung.*.max' => 'Liều dùng không được vượt quá 255 ký tự.',
        'so_luong.*.required' => 'Vui lòng nhập số lượng cho từng thuốc.',
        'so_luong.*.integer' => 'Số lượng thuốc phải là số nguyên.',
        'so_luong.*.min' => 'Số lượng thuốc phải lớn hơn 0.',
    ]);

    $thuocs = array_values($request->input('thuoc', []));
    $lieuDungs = array_values($request->input('lieu_dung', []));
    $soLuongs = array_values($request->input('so_luong', []));

    if (
        count($thuocs) !== count($lieuDungs) ||
        count($thuocs) !== count($soLuongs)
    ) {
        return back()->withInput()->withErrors([
            'don_thuoc' => 'Thông tin thuốc, liều dùng và số lượng không khớp. Vui lòng kiểm tra lại.',
        ]);
    }

    $maBs = $this->layMaBacSi();

    $maPhieu = null;

    try {
        DB::transaction(function () use (
            $request,
            $maLichHen,
            $maBs,
            $thuocs,
            $lieuDungs,
            $soLuongs,
             &$maPhieu
        ) {
            $bacSiBiKhoa = DB::table('bac_si')
                ->where('ma_bs', $maBs)
                ->lockForUpdate()
                ->first();

            if (!$bacSiBiKhoa) {
                throw new DomainException('Không tìm thấy hồ sơ bác sĩ.');
            }

            $lichHen = DB::table('lich_hen')
                ->where('ma_lich_hen', $maLichHen)
                ->lockForUpdate()
                ->first();

            if (!$lichHen) {
                throw new DomainException('Không tìm thấy lịch hẹn.');
            }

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

            $daCoPhieu = DB::table('phieu_kham')
                ->where('ma_lich_hen', $maLichHen)
                ->exists();

            if ($daCoPhieu) {
                throw new DomainException('Lịch hẹn này đã có phiếu khám.');
            }

            if (count($thuocs) > 0) {
                $soThuocHopLe = DB::table('thuoc')
                    ->whereIn('ma_thuoc', $thuocs)
                    ->where('trang_thai', 'con_dung')
                    ->count();

                if ($soThuocHopLe !== count($thuocs)) {
                    throw new DomainException(
                        'Có thuốc không còn được sử dụng. Vui lòng tải lại trang và chọn thuốc khác.'
                    );
                }
            }

            do {
                $maPhieu = 'PK' . strtoupper(bin2hex(random_bytes(4)));
            } while (
                DB::table('phieu_kham')
                    ->where('ma_phieu', $maPhieu)
                    ->exists()
            );

            DB::table('phieu_kham')->insert([
                'ma_phieu' => $maPhieu,
                'ma_lich_hen' => $maLichHen,
                'chan_doan' => $request->input('chan_doan'),
                'loi_dan' => $request->input('loi_dan'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($thuocs as $index => $maThuoc) {
                $maChiTiet = 'CT' . strtoupper(bin2hex(random_bytes(4)));

                DB::table('ct_don_thuoc')->insert([
                    'ma_ct' => $maChiTiet,
                    'ma_phieu' => $maPhieu,
                    'ma_thuoc' => $maThuoc,
                    'lieu_dung' => $lieuDungs[$index],
                    'so_luong' => $soLuongs[$index],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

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

  return redirect()->route('bac-si.phieu-kham.show', $maPhieu)
    ->with('success', 'Đã lưu phiếu khám, đơn thuốc và hoàn tất lượt khám.');
}
public function show($maPhieu)
{
    $maBs = $this->layMaBacSi();

    $phieuKham = DB::table('phieu_kham as p')
        ->join('lich_hen as h', 'p.ma_lich_hen', '=', 'h.ma_lich_hen')
        ->join('benh_nhan as bn', 'h.ma_bn', '=', 'bn.ma_bn')
        ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
        ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
        ->where('p.ma_phieu', $maPhieu)
        ->where('l.ma_bs', $maBs)
        ->select(
            'p.ma_phieu',
            'p.ma_lich_hen',
            'p.chan_doan',
            'p.loi_dan',
            'p.created_at',
            'bn.ma_bn',
            'bn.ho_ten',
            'bn.ngay_sinh',
            'bn.gioi_tinh',
            'bn.so_dien_thoai',
            'h.trang_thai',
            'k.gio_bat_dau',
            'k.gio_ket_thuc',
            'l.ngay_lam'
        )
        ->first();

    abort_unless(
        $phieuKham,
        404,
        'Không tìm thấy phiếu khám hoặc bạn không có quyền xem phiếu khám này.'
    );

    $donThuoc = DB::table('ct_don_thuoc as ct')
        ->join('thuoc as t', 'ct.ma_thuoc', '=', 't.ma_thuoc')
        ->where('ct.ma_phieu', $maPhieu)
        ->select(
            'ct.ma_ct',
            'ct.ma_thuoc',
            't.ten_thuoc',
            't.don_vi',
            'ct.lieu_dung',
            'ct.so_luong'
        )
        ->orderBy('t.ten_thuoc')
        ->get();

        $ketQuaCanLamSang = DB::table('ket_qua_can_lam_sang')
    ->where('ma_phieu', $maPhieu)
    ->orderByDesc('ngay_cap_nhat')
    ->get();

    return view('bac-si.chi-tiet-phieu-kham', compact(
        'phieuKham',
        'donThuoc',
        'ketQuaCanLamSang'
    ));
}
}
