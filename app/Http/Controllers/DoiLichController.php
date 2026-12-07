<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DoiLichController extends Controller
{
    /**
     * Hiển thị thông tin lịch hiện tại
     * và các khung giờ có thể đổi.
     */
    public function edit(string $maLichHen)
    {
        $lich = DB::table('lich_hen as h')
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
                'nhan_vien as nv',
                'bs.ma_nv',
                '=',
                'nv.ma_nv'
            )
            ->join(
                'chuyen_khoa as ck',
                'bs.ma_ck',
                '=',
                'ck.ma_ck'
            )
            ->join(
                'benh_nhan as bn',
                'h.ma_bn',
                '=',
                'bn.ma_bn'
            )
            ->where('h.ma_lich_hen', $maLichHen)
            ->where('h.ma_tk_dat', Auth::id())
            ->where('h.trang_thai', 'da_dat')
            ->select(
                'h.ma_lich_hen',
                'h.ma_bn',
                'h.ma_khung_gio',
                'l.ma_bs',
                'nv.ho_ten as ten_bac_si',
                'ck.ten_ck',
                'l.ngay_lam',
                'k.gio_bat_dau',
                'k.gio_ket_thuc',
                'bn.ho_ten'
            )
            ->first();

        if (!$lich) {
            abort(
                404,
                'Không tìm thấy lịch hẹn hoặc bạn không có quyền đổi lịch.'
            );
        }

        // Kiểm tra lịch hiện tại đã đến giờ hay chưa
        $batDau = Carbon::parse(
            $lich->ngay_lam . ' ' . $lich->gio_bat_dau,
            'Asia/Ho_Chi_Minh'
        );

        if ($batDau->lessThanOrEqualTo(now('Asia/Ho_Chi_Minh'))) {
            return redirect()
                ->route('lich-hen')
                ->with(
                    'loi',
                    'Lịch hẹn đã đến giờ hoặc đã qua, không thể đổi lịch.'
                );
        }

        return view(
            'benh-nhan.doi-lich',
            compact('lich')
        );
    }

    /**
     * Thực hiện đổi sang khung giờ mới.
     */
    public function update(Request $request, string $maLichHen)
    {
        $request->validate(
            [
                'ma_khung_gio' => 'required|string|max:30',
            ],
            [
                'ma_khung_gio.required' => 'Vui lòng chọn khung giờ mới.',
            ]
        );

        $maKhungMoi = (string) $request->input('ma_khung_gio');

        try {
            DB::transaction(function () use (
                $maLichHen,
                $maKhungMoi
            ) {

                /*
                 * 1. Khóa lịch hẹn hiện tại.
                 * Chỉ chủ tài khoản mới được đổi lịch.
                 */
                $lich = DB::table('lich_hen')
                    ->where('ma_lich_hen', $maLichHen)
                    ->where('ma_tk_dat', Auth::id())
                    ->lockForUpdate()
                    ->first();

                if (!$lich) {
                    throw new DomainException(
                        'Không tìm thấy lịch hẹn hoặc bạn không có quyền đổi lịch.'
                    );
                }

                /*
                 * Chỉ lịch đang được đặt mới được đổi.
                 */
                if ($lich->trang_thai !== 'da_dat') {
                    throw new DomainException(
                        'Lịch hẹn này không thể đổi.'
                    );
                }

                /*
                 * Khóa hồ sơ bệnh nhân đang được đổi lịch.
                 *
                 * Việc khóa dòng bệnh nhân giúp tránh trường hợp
                 * hai giao dịch đồng thời cùng kiểm tra và cập nhật
                 * lịch của cùng một bệnh nhân.
                 */
                $benhNhan = DB::table('benh_nhan')
                    ->where('ma_bn', $lich->ma_bn)
                    ->lockForUpdate()
                    ->first();

                if (!$benhNhan) {
                    throw new DomainException(
                        'Không tìm thấy hồ sơ bệnh nhân.'
                    );
                }

                /*
                 * 2. Lấy thông tin khung giờ hiện tại.
                 */
                $thongTinCu = DB::table('khung_gio_kham as k')
                    ->join(
                        'lich_lam_viec as l',
                        'k.ma_lich',
                        '=',
                        'l.ma_lich'
                    )
                    ->where(
                        'k.ma_khung_gio',
                        $lich->ma_khung_gio
                    )
                    ->select(
                        'l.ngay_lam',
                        'k.gio_bat_dau'
                    )
                    ->first();

                if (!$thongTinCu) {
                    throw new DomainException(
                        'Không tìm thấy thông tin khung giờ hiện tại.'
                    );
                }

                /*
                 * Kiểm tra lịch cũ chưa đến giờ.
                 */
                $batDauCu = Carbon::parse(
                    $thongTinCu->ngay_lam . ' ' . $thongTinCu->gio_bat_dau,
                    'Asia/Ho_Chi_Minh'
                );

                if (
                    $batDauCu->lessThanOrEqualTo(
                        now('Asia/Ho_Chi_Minh')
                    )
                ) {
                    throw new DomainException(
                        'Lịch hẹn đã đến giờ hoặc đã qua, không thể đổi.'
                    );
                }

                /*
                 * 3. Không cho chọn lại chính khung giờ cũ.
                 */
                if (
                    (string) $lich->ma_khung_gio === $maKhungMoi
                ) {
                    throw new DomainException(
                        'Bạn đang chọn lại khung giờ hiện tại.'
                    );
                }

                /*
                 * 4. Khóa khung giờ mới.
                 *
                 * Việc khóa này rất quan trọng:
                 * tránh 2 người cùng lúc đổi vào một khung giờ
                 * cuối cùng còn trống.
                 */
                $khungMoi = DB::table('khung_gio_kham')
                    ->where(
                        'ma_khung_gio',
                        $maKhungMoi
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$khungMoi) {
                    throw new DomainException(
                        'Khung giờ mới không tồn tại.'
                    );
                }

                /*
                 * 5. Lấy lịch làm việc của khung giờ mới.
                 */
                $lichLamViecMoi = DB::table('lich_lam_viec')
                    ->where(
                        'ma_lich',
                        $khungMoi->ma_lich
                    )
                    ->first();

                if (!$lichLamViecMoi) {
                    throw new DomainException(
                        'Không tìm thấy lịch làm việc của khung giờ mới.'
                    );
                }

                /*
                 * 6. Không cho đổi sang khung giờ
                 * đã bắt đầu hoặc đã qua.
                 */
                $batDauMoi = Carbon::parse(
                    $lichLamViecMoi->ngay_lam . ' ' . $khungMoi->gio_bat_dau,
                    'Asia/Ho_Chi_Minh'
                );

                if (
                    $batDauMoi->lessThanOrEqualTo(
                        now('Asia/Ho_Chi_Minh')
                    )
                ) {
                    throw new DomainException(
                        'Khung giờ mới đã qua hoặc đã bắt đầu.'
                    );
                }

                /*
                 * 7. Kiểm tra khung giờ mới còn chỗ.
                 *
                 * Lịch đã hủy không tính vào số lượt đã đặt.
                 */
                $daDat = DB::table('lich_hen')
                    ->where(
                        'ma_khung_gio',
                        $maKhungMoi
                    )
                    ->where(
                        'trang_thai',
                        '<>',
                        'da_huy'
                    )
                    ->count();

                if (
                    $daDat >= $khungMoi->so_luot_toi_da
                ) {
                    throw new DomainException(
                        'Khung giờ mới đã hết lượt. Vui lòng chọn khung giờ khác.'
                    );
                }

                /*
                 * 8. Kiểm tra bệnh nhân có lịch khác bị trùng hay không.
                 *
                 * Không tính lịch hiện tại vì đang chuyển chính lịch đó.
                 */
                $trung = DB::table('lich_hen as h')
                    ->join(
                        'khung_gio_kham as kk',
                        'h.ma_khung_gio',
                        '=',
                        'kk.ma_khung_gio'
                    )
                    ->join(
                        'lich_lam_viec as ll',
                        'kk.ma_lich',
                        '=',
                        'll.ma_lich'
                    )
                    ->where(
                        'h.ma_bn',
                        $lich->ma_bn
                    )
                    ->where(
                        'h.ma_lich_hen',
                        '<>',
                        $maLichHen
                    )
                    ->where(
                        'h.trang_thai',
                        '<>',
                        'da_huy'
                    )
                    ->where(
                        'll.ngay_lam',
                        $lichLamViecMoi->ngay_lam
                    )
                    ->where(function ($q) use (
                        $khungMoi,
                        $lichLamViecMoi
                    ) {

                        /*
                         * Trường hợp 1:
                         * Trùng thời gian khám.
                         */
                        $q->where(function ($q2) use ($khungMoi) {

                            $q2->where(
                                'kk.gio_bat_dau',
                                '<',
                                $khungMoi->gio_ket_thuc
                            )
                                ->where(
                                    'kk.gio_ket_thuc',
                                    '>',
                                    $khungMoi->gio_bat_dau
                                );
                        })

                        /*
                         * Trường hợp 2:
                         * Cùng bác sĩ trong cùng ca.
                         */
                            ->orWhere(function ($q2) use (
                                $lichLamViecMoi
                            ) {

                                $q2->where(
                                    'll.ma_bs',
                                    $lichLamViecMoi->ma_bs
                                )
                                    ->where(
                                        'll.ma_ca',
                                        $lichLamViecMoi->ma_ca
                                    );
                            });
                    })
                    ->exists();

                if ($trung) {
                    throw new DomainException(
                        'Hồ sơ này đã có lịch hẹn trùng thời gian hoặc đã đặt cùng bác sĩ trong ca này.'
                    );
                }

                /*
                 * 9. Cập nhật lịch hẹn hiện tại sang khung giờ mới.
                 *
                 * Không tạo lịch mới.
                 * Không hủy lịch cũ.
                 * Chỉ thay ma_khung_gio.
                 *
                 * Đặt lại thoi_diem_nhac để hệ thống
                 * tạo lại thời điểm nhắc theo lịch mới.
                 */
                DB::table('lich_hen')
                    ->where(
                        'ma_lich_hen',
                        $maLichHen
                    )
                    ->update([
                        'ma_khung_gio' => $maKhungMoi,
                        'thoi_diem_nhac' => null,
                        'updated_at' => now(),
                    ]);
            });

        } catch (DomainException $e) {

            return back()->with(
                'loi',
                $e->getMessage()
            );
        }

        return redirect()
            ->route('lich-hen')
            ->with(
                'thanh_cong',
                'Đã đổi lịch khám thành công.'
            );
    }
}