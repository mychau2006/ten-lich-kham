<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DomainException;

class LeTanController extends Controller
{
    /**
     * Trang tổng quan dành cho lễ tân.
     */
    public function tongQuan()
    {
        abort_unless(
            Auth::check() && Auth::user()->vai_tro === 'le_tan',
            403,
            'Bạn không có quyền truy cập trang này.'
        );

        $ngayHomNay = now('Asia/Ho_Chi_Minh')->toDateString();

        $thongKe = DB::table('lich_hen as h')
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
            ->whereDate('l.ngay_lam', $ngayHomNay)
            ->selectRaw('COUNT(*) as tong_lich')
            ->selectRaw(
                "SUM(CASE WHEN h.trang_thai = 'cho_kham'
                    THEN 1 ELSE 0 END) as cho_kham"
            )
            ->selectRaw(
                "SUM(CASE WHEN h.trang_thai = 'dang_kham'
                    THEN 1 ELSE 0 END) as dang_kham"
            )
            ->selectRaw(
                "SUM(CASE WHEN h.trang_thai = 'vang_mat'
                    THEN 1 ELSE 0 END) as vang_mat"
            )
            ->selectRaw(
                "SUM(CASE WHEN h.trang_thai = 'da_dat'
                    THEN 1 ELSE 0 END) as da_dat"
            )
            ->first();

        return view('le-tan.tong-quan', [
            'thongKe' => $thongKe,
            'ngayHomNay' => $ngayHomNay,
        ]);
    }

    /**
     * Danh sách hàng đợi khám trong ngày dành cho lễ tân.
     */
    public function hangDoi()
    {
        abort_unless(
            Auth::check() && Auth::user()->vai_tro === 'le_tan',
            403,
            'Bạn không có quyền truy cập trang này.'
        );

        $ngayHomNay = now('Asia/Ho_Chi_Minh')->toDateString();

        $ds = DB::table('lich_hen as h')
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
            )
            ->leftJoin(
                'phong_kham as p',
                'l.ma_phong',
                '=',
                'p.ma_phong'
            )
            ->whereDate('l.ngay_lam', $ngayHomNay)
            ->whereIn('h.trang_thai', [
                'da_dat',
                'cho_kham',
                'dang_kham',
            ])
            ->orderByDesc('h.uu_tien')
            ->orderBy('h.thoi_diem_check_in')
            ->orderBy('k.gio_bat_dau')
            ->select(
                'h.ma_lich_hen',
                'h.trang_thai',
                'h.uu_tien',
                'h.ly_do_uu_tien',
                'h.thoi_diem_check_in',
                'l.ngay_lam',
                'k.gio_bat_dau',
                'k.gio_ket_thuc',
                'n.ho_ten as ten_bs',
                'ck.ten_ck',
                'p.ten_phong',
                'bn.ho_ten as ten_bn',
                'bn.so_dien_thoai'
            )
            ->get();

        return view('le-tan.hang-doi', [
            'ds' => $ds,
            'ngayHomNay' => $ngayHomNay,
        ]);
    }

    /**
     * Xác nhận bệnh nhân đã đến phòng khám.
     */
    public function xacNhanDen(string $maLichHen)
    {
        abort_unless(
            Auth::check() && Auth::user()->vai_tro === 'le_tan',
            403,
            'Bạn không có quyền thực hiện thao tác này.'
        );

        $ketQua = DB::transaction(function () use ($maLichHen) {
            $lh = DB::table('lich_hen')
                ->where('ma_lich_hen', $maLichHen)
                ->lockForUpdate()
                ->first();

            if (!$lh) {
                return 'khong_tim_thay';
            }

            if ($lh->trang_thai !== 'da_dat') {
                return 'khong_hop_le';
            }

            $ngayKham = DB::table('khung_gio_kham as k')
                ->join(
                    'lich_lam_viec as l',
                    'k.ma_lich',
                    '=',
                    'l.ma_lich'
                )
                ->where('k.ma_khung_gio', $lh->ma_khung_gio)
                ->value('l.ngay_lam');

            if (!$ngayKham) {
                return 'khong_tim_thay_ngay_kham';
            }

            $homNay = now('Asia/Ho_Chi_Minh')->toDateString();

            if (substr((string) $ngayKham, 0, 10) !== $homNay) {
                return 'khong_phai_hom_nay';
            }

            DB::table('lich_hen')
                ->where('ma_lich_hen', $maLichHen)
                ->update([
                    'trang_thai' => 'cho_kham',
                    'thoi_diem_check_in' => now('Asia/Ho_Chi_Minh'),
                ]);

            return 'thanh_cong';
        });

        if ($ketQua === 'khong_tim_thay') {
            return back()->with('loi', 'Không tìm thấy lịch hẹn.');
        }

        if ($ketQua === 'khong_hop_le') {
            return back()->with(
                'loi',
                'Lịch hẹn không còn ở trạng thái Đã đặt nên không thể xác nhận.'
            );
        }

        if ($ketQua === 'khong_tim_thay_ngay_kham') {
            return back()->with(
                'loi',
                'Không tìm thấy thông tin ngày khám của lịch hẹn.'
            );
        }

        if ($ketQua === 'khong_phai_hom_nay') {
            return back()->with(
                'loi',
                'Chỉ được xác nhận check-in cho lịch khám trong ngày hôm nay.'
            );
        }

        return back()->with(
            'thong_bao',
            'Đã xác nhận bệnh nhân đến khám thành công.'
        );
    }

    /**
     * FR13: Lễ tân chủ động đánh dấu bệnh nhân vắng mặt.
     * Chỉ được thực hiện khi đã quá 30 phút sau giờ hẹn,
     * lịch vẫn ở trạng thái da_dat và bệnh nhân chưa check-in.
     * Hệ thống không tự động đổi trạng thái.
     */
    public function danhDauVangMat(string $maLichHen)
    {
        abort_unless(
            Auth::check() && Auth::user()->vai_tro === 'le_tan',
            403,
            'Bạn không có quyền thực hiện thao tác này.'
        );

        $ketQua = DB::transaction(function () use ($maLichHen) {
            $lh = DB::table('lich_hen')
                ->where('ma_lich_hen', $maLichHen)
                ->lockForUpdate()
                ->first();

            if (!$lh) {
                return 'khong_tim_thay';
            }

            // Chỉ xử lý lịch còn ở trạng thái Đã đặt.
            if ($lh->trang_thai !== 'da_dat') {
                return 'khong_hop_le';
            }

            // Không đánh dấu vắng mặt nếu đã check-in.
            if ($lh->thoi_diem_check_in !== null) {
                return 'da_check_in';
            }

            $khungGio = DB::table('khung_gio_kham as k')
                ->join(
                    'lich_lam_viec as l',
                    'k.ma_lich',
                    '=',
                    'l.ma_lich'
                )
                ->where('k.ma_khung_gio', $lh->ma_khung_gio)
                ->select(
                    'l.ngay_lam',
                    'k.gio_bat_dau'
                )
                ->first();

            if (!$khungGio) {
                return 'khong_tim_thay_gio';
            }

            // Ghép ngày khám và giờ bắt đầu thành thời điểm hẹn.
            $gioHen = Carbon::parse(
                $khungGio->ngay_lam . ' ' . $khungGio->gio_bat_dau,
                'Asia/Ho_Chi_Minh'
            );

            $thoiDiemDuDieuKien = $gioHen->copy()->addMinutes(30);
            $hienTai = now('Asia/Ho_Chi_Minh');

            // Phải quá 30 phút; đúng 30 phút vẫn chưa đủ điều kiện.
            if (!$hienTai->greaterThan($thoiDiemDuDieuKien)) {
                return 'chua_du_30_phut';
            }

            // Kiểm tra lại điều kiện khi cập nhật.
            $soDongCapNhat = DB::table('lich_hen')
                ->where('ma_lich_hen', $maLichHen)
                ->where('trang_thai', 'da_dat')
                ->whereNull('thoi_diem_check_in')
                ->update([
                    'trang_thai' => 'vang_mat',
                ]);

            return $soDongCapNhat === 1
                ? 'thanh_cong'
                : 'khong_hop_le';
        });

        if ($ketQua === 'khong_tim_thay') {
            return back()->with('loi', 'Không tìm thấy lịch hẹn.');
        }

        if ($ketQua === 'khong_hop_le') {
            return back()->with(
                'loi',
                'Lịch hẹn đã thay đổi trạng thái nên không thể đánh dấu vắng mặt.'
            );
        }

        if ($ketQua === 'da_check_in') {
            return back()->with(
                'loi',
                'Bệnh nhân đã check-in, không thể đánh dấu vắng mặt.'
            );
        }

        if ($ketQua === 'khong_tim_thay_gio') {
            return back()->with(
                'loi',
                'Không tìm thấy thông tin giờ hẹn.'
            );
        }

        if ($ketQua === 'chua_du_30_phut') {
            return back()->with(
                'loi',
                'Chưa quá 30 phút kể từ giờ hẹn. Chưa thể đánh dấu vắng mặt.'
            );
        }

        return back()->with(
            'thong_bao',
            'Đã xác nhận bệnh nhân vắng mặt.'
        );
    }

    /**
     * Đánh dấu hoặc bỏ ưu tiên cho lịch hẹn.
     */
    public function doiUuTien(string $maLichHen)
    {
        abort_unless(
            Auth::check() && Auth::user()->vai_tro === 'le_tan',
            403,
            'Bạn không có quyền thực hiện thao tác này.'
        );

        $nhomUuTienHopLe = [
            'cap_cuu',
            'tre_duoi_6_tuoi',
            'phu_nu_co_thai',
            'khuyet_tat_dac_biet_nang',
            'khuyet_tat_nang',
            'tu_75_tuoi',
            'nguoi_co_cong',
        ];

        $nhomUuTien = request()->input('ly_do_uu_tien');

        $ketQua = DB::transaction(function () use (
            $maLichHen,
            $nhomUuTienHopLe,
            $nhomUuTien
        ) {
            $lh = DB::table('lich_hen')
                ->where('ma_lich_hen', $maLichHen)
                ->lockForUpdate()
                ->first();

            if (!$lh) {
                return 'khong_tim_thay';
            }

            if (!in_array($lh->trang_thai, ['da_dat', 'cho_kham'], true)) {
                return 'khong_hop_le';
            }

            $ngayKham = DB::table('khung_gio_kham as k')
                ->join(
                    'lich_lam_viec as l',
                    'k.ma_lich',
                    '=',
                    'l.ma_lich'
                )
                ->where('k.ma_khung_gio', $lh->ma_khung_gio)
                ->value('l.ngay_lam');

            $homNay = now('Asia/Ho_Chi_Minh')->toDateString();

            if (
                !$ngayKham ||
                substr((string) $ngayKham, 0, 10) !== $homNay
            ) {
                return 'khong_phai_hom_nay';
            }

            if ((int) $lh->uu_tien === 1) {
                DB::table('lich_hen')
                    ->where('ma_lich_hen', $maLichHen)
                    ->update([
                        'uu_tien' => 0,
                        'ly_do_uu_tien' => null,
                    ]);

                return 'da_bo_uu_tien';
            }

            if (!in_array($nhomUuTien, $nhomUuTienHopLe, true)) {
                return 'thieu_ly_do';
            }

            DB::table('lich_hen')
                ->where('ma_lich_hen', $maLichHen)
                ->update([
                    'uu_tien' => 1,
                    'ly_do_uu_tien' => $nhomUuTien,
                ]);

            return 'da_uu_tien';
        });

        if ($ketQua === 'khong_tim_thay') {
            return back()->with('loi', 'Không tìm thấy lịch hẹn.');
        }

        if ($ketQua === 'khong_hop_le') {
            return back()->with(
                'loi',
                'Không thể thay đổi ưu tiên vì lịch hẹn đã được xử lý.'
            );
        }

        if ($ketQua === 'khong_phai_hom_nay') {
            return back()->with(
                'loi',
                'Chỉ có thể thay đổi ưu tiên cho lịch khám hôm nay.'
            );
        }

        if ($ketQua === 'thieu_ly_do') {
            return back()->with(
                'loi',
                'Vui lòng chọn nhóm đối tượng trước khi đánh dấu ưu tiên.'
            );
        }

        return back()->with(
            'thong_bao',
            $ketQua === 'da_uu_tien'
                ? 'Đã đánh dấu ưu tiên cho lịch hẹn.'
                : 'Đã bỏ ưu tiên cho lịch hẹn.'
        );
    }

    /**
     * FR14: Hiển thị trang đặt lịch khám hộ tại quầy.
     */
    public function datLichTaiQuay()
    {
        abort_unless(
            Auth::check() && Auth::user()->vai_tro === 'le_tan',
            403,
            'Bạn không có quyền truy cập trang này.'
        );

        $tuKhoa = trim((string) request()->query('tu_khoa', ''));
        if (request()->ajax() && $tuKhoa !== '') {
    return response()->json(
        DB::table('benh_nhan')
            ->where(function ($query) use ($tuKhoa) {
                $query->where('ma_bn', 'like', '%' . $tuKhoa . '%')
                    ->orWhere('ho_ten', 'like', '%' . $tuKhoa . '%')
                    ->orWhere('so_dien_thoai', 'like', '%' . $tuKhoa . '%');
            })
            ->orderBy('ho_ten')
            ->limit(10)
            ->get([
                'ma_bn',
                'ho_ten',
                'ngay_sinh',
                'so_dien_thoai',
            ])
    );
}

        $benhNhan = DB::table('benh_nhan')
            ->when($tuKhoa !== '', function ($query) use ($tuKhoa) {
                $query->where(function ($q) use ($tuKhoa) {
                    $q->where('ma_bn', 'like', '%' . $tuKhoa . '%')
                      ->orWhere('ho_ten', 'like', '%' . $tuKhoa . '%')
                      ->orWhere('so_dien_thoai', 'like', '%' . $tuKhoa . '%');
                });
            })
            ->orderBy('ho_ten')
            ->limit(50)
            ->get([
                'ma_bn',
                'ho_ten',
                'ngay_sinh',
                'so_dien_thoai',
            ]);

        $chuyenKhoa = DB::table('chuyen_khoa')
            ->orderBy('ten_ck')
            ->get();

        $bacSi = DB::table('bac_si as b')
            ->join('nhan_vien as n', 'b.ma_nv', '=', 'n.ma_nv')
            ->join('chuyen_khoa as ck', 'b.ma_ck', '=', 'ck.ma_ck')
            ->orderBy('n.ho_ten')
            ->get([
                'b.ma_bs',
                'b.ma_ck',
                'n.ho_ten',
                'ck.ten_ck',
            ]);

        return view('le-tan.dat-lich', [
            'benhNhan' => $benhNhan,
            'tuKhoa' => $tuKhoa,
            'chuyenKhoa' => $chuyenKhoa,
            'bacSi' => $bacSi,
        ]);
    }

    /**
     * FR14: Lưu lịch khám do lễ tân đặt hộ tại quầy.
     */
    /**
 * FR14: Lễ tân tạo hồ sơ bệnh nhân mới tại quầy.
 */
public function taoBenhNhanTaiQuay(Request $request)
{
    abort_unless(
        Auth::check() && Auth::user()->vai_tro === 'le_tan',
        403,
        'Bạn không có quyền thực hiện thao tác này.'
    );

    $duLieu = $request->validate([
        'ho_ten_moi' => 'required|string|max:100',
        'ngay_sinh_moi' => 'required|date|before_or_equal:today',
        'gioi_tinh_moi' => 'required|in:Nam,Nữ,Khác',
        'cccd_moi' => 'nullable|string|max:20|unique:benh_nhan,cccd',
        'so_dien_thoai_moi' => 'nullable|string|max:20',
        'email_moi' => 'nullable|email|max:255',
    ], [
        'ho_ten_moi.required' => 'Vui lòng nhập họ tên bệnh nhân.',
        'ngay_sinh_moi.required' => 'Vui lòng nhập ngày sinh.',
        'ngay_sinh_moi.before_or_equal' => 'Ngày sinh không được lớn hơn ngày hiện tại.',
        'gioi_tinh_moi.required' => 'Vui lòng chọn giới tính.',
        'gioi_tinh_moi.in' => 'Giới tính không hợp lệ.',
        'cccd_moi.unique' => 'Số CCCD này đã được sử dụng.',
        'email_moi.email' => 'Email không đúng định dạng.',
    ]);

    do {
        $maBn = 'BN' . strtoupper(bin2hex(random_bytes(4)));
    } while (
        DB::table('benh_nhan')
            ->where('ma_bn', $maBn)
            ->exists()
    );

    DB::table('benh_nhan')->insert([
        'ma_bn' => $maBn,
        'ma_tk' => null,
        'ho_ten' => $duLieu['ho_ten_moi'],
        'ngay_sinh' => $duLieu['ngay_sinh_moi'],
        'gioi_tinh' => $duLieu['gioi_tinh_moi'],
        'cccd' => $duLieu['cccd_moi'] ?: null,
        'so_dien_thoai' => $duLieu['so_dien_thoai_moi'] ?: null,
        'email' => $duLieu['email_moi'] ?: null,
        'created_at' => now('Asia/Ho_Chi_Minh'),
        'updated_at' => now('Asia/Ho_Chi_Minh'),
    ]);

    return redirect()
        ->route('le-tan.dat-lich', ['tu_khoa' => $maBn])
        ->with('thong_bao', 'Đã tạo hồ sơ bệnh nhân thành công. Vui lòng tiếp tục chọn khung giờ khám.')
        ->with('benh_nhan_vua_tao', $maBn);
}
    public function luuDatLichTaiQuay(Request $request)
    {
        abort_unless(
            Auth::check() && Auth::user()->vai_tro === 'le_tan',
            403,
            'Bạn không có quyền thực hiện thao tác này.'
        );

        $duLieu = $request->validate([
            'ma_bn' => 'required|string|max:20',
            'ma_khung_gio' => 'required|string|max:20',
            'tu_khoa' => 'nullable|string|max:100',
        ], [
            'ma_bn.required' => 'Vui lòng chọn hồ sơ bệnh nhân.',
            'ma_khung_gio.required' => 'Vui lòng chọn khung giờ khám.',
        ]);

        try {
            DB::transaction(function () use ($duLieu) {
                // Khóa hồ sơ bệnh nhân trước khi kiểm tra lịch trùng.
                $bn = DB::table('benh_nhan')
                    ->where('ma_bn', $duLieu['ma_bn'])
                    ->lockForUpdate()
                    ->first();

                if (!$bn) {
                    throw new DomainException(
                        'Không tìm thấy hồ sơ bệnh nhân đã chọn.'
                    );
                }

                // Khóa khung giờ để kiểm tra sức chứa.
                $khung = DB::table('khung_gio_kham')
                    ->where('ma_khung_gio', $duLieu['ma_khung_gio'])
                    ->lockForUpdate()
                    ->first();

                if (!$khung) {
                    throw new DomainException(
                        'Khung giờ khám không tồn tại.'
                    );
                }

                $lichLamViec = DB::table('lich_lam_viec')
                    ->where('ma_lich', $khung->ma_lich)
                    ->first();

                if (!$lichLamViec) {
                    throw new DomainException(
                        'Không tìm thấy lịch làm việc của khung giờ này.'
                    );
                }

                $gioHen = Carbon::parse(
                    $lichLamViec->ngay_lam . ' ' . $khung->gio_bat_dau,
                    'Asia/Ho_Chi_Minh'
                );

                if ($gioHen->lessThanOrEqualTo(now('Asia/Ho_Chi_Minh'))) {
                    throw new DomainException(
                        'Khung giờ đã qua hoặc đã bắt đầu. Vui lòng chọn giờ khác.'
                    );
                }

                // Không cho cùng bệnh nhân đặt các lịch còn hiệu lực
                // bị trùng thời gian hoặc cùng bác sĩ trong cùng ca.
                $trungLich = DB::table('lich_hen as h')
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
                    ->where('h.ma_bn', $bn->ma_bn)
                    ->where('h.trang_thai', '<>', 'da_huy')
                    ->where('l.ngay_lam', $lichLamViec->ngay_lam)
                    ->where(function ($q) use ($khung, $lichLamViec) {
                        $q->where(function ($q2) use ($khung) {
                            $q2->where(
                                'k.gio_bat_dau',
                                '<',
                                $khung->gio_ket_thuc
                            )->where(
                                'k.gio_ket_thuc',
                                '>',
                                $khung->gio_bat_dau
                            );
                        })->orWhere(function ($q2) use ($lichLamViec) {
                            $q2->where('l.ma_bs', $lichLamViec->ma_bs)
                                ->where('l.ma_ca', $lichLamViec->ma_ca);
                        });
                    })
                    ->exists();

                if ($trungLich) {
                    throw new DomainException(
                        'Bệnh nhân đã có lịch khám trùng thời gian hoặc cùng bác sĩ trong ca này.'
                    );
                }

                // Kiểm tra sức chứa; lịch đã hủy không tính vào số lượt.
                $soLuotDaDat = DB::table('lich_hen')
                    ->where('ma_khung_gio', $khung->ma_khung_gio)
                    ->where('trang_thai', '<>', 'da_huy')
                    ->count();

                if ($soLuotDaDat >= $khung->so_luot_toi_da) {
                    throw new DomainException(
                        'Khung giờ đã hết lượt. Vui lòng chọn khung giờ khác.'
                    );
                }

                do {
                    $maLichHen = 'LH' . strtoupper(bin2hex(random_bytes(4)));
                } while (
                    DB::table('lich_hen')
                        ->where('ma_lich_hen', $maLichHen)
                        ->exists()
                );

                DB::table('lich_hen')->insert([
                    'ma_lich_hen' => $maLichHen,
                    'ma_bn' => $bn->ma_bn,
                    'ma_khung_gio' => $khung->ma_khung_gio,
                    'ma_tk_dat' => Auth::id(),
                    'trang_thai' => 'da_dat',
                    'uu_tien' => 0,
                    'thoi_diem_check_in' => null,
                    'created_at' => now('Asia/Ho_Chi_Minh'),
                    'updated_at' => now('Asia/Ho_Chi_Minh'),
                ]);
            });
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('loi', $e->getMessage());
        }

        return redirect()
            ->route('le-tan.dat-lich')
            ->with('thong_bao', 'Đặt lịch khám hộ tại quầy thành công.');
    }
}
