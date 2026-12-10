<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuanTriCaController extends Controller
{
    private function chiAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->vai_tro === 'admin', 403, 'Bạn không có quyền truy cập trang này.');
    }

    public function danhSach(Request $request)
    {
        $this->chiAdmin();

        $request->validate([
            'ten_bs' => 'nullable|string|max:100',
            'ngay_lam' => 'nullable|date',
        ]);

        $tenBs = trim((string) $request->query('ten_bs', ''));
        $ngayLam = $request->query('ngay_lam');

        $query = DB::table('lich_lam_viec as l')
            ->join('ca_lam_viec as c', 'l.ma_ca', '=', 'c.ma_ca')
            ->join('bac_si as b', 'l.ma_bs', '=', 'b.ma_bs')
            ->join('nhan_vien as n', 'b.ma_nv', '=', 'n.ma_nv')
            ->join('phong_kham as p', 'l.ma_phong', '=', 'p.ma_phong')
            ->where('l.ngay_lam', '>=', Carbon::today()->toDateString());

        // Lọc theo tên bác sĩ nếu người dùng đã nhập.
        if ($tenBs !== '') {
            $query->where('n.ho_ten', 'like', '%' . $tenBs . '%');
        }

        // Lọc theo ngày làm nếu người dùng đã chọn.
        if (!empty($ngayLam)) {
            $query->whereDate('l.ngay_lam', $ngayLam);
        }

        $ds = $query
            ->orderBy('l.ngay_lam')
            ->orderBy('c.gio_bat_dau')
            ->select(
                'l.ma_lich',
                'l.ngay_lam',
                'c.ten_ca',
                'n.ho_ten',
                'p.ten_phong',
                DB::raw("(select count(*) from lich_hen h join khung_gio_kham k on h.ma_khung_gio = k.ma_khung_gio where k.ma_lich = l.ma_lich and h.trang_thai = 'da_dat') as so_lich_hen")
            )
            ->get();

        return view('quan-tri.ca-danh-sach', compact('ds', 'tenBs', 'ngayLam'));
    }

    public function chiTiet(string $maLich)
    {
        $this->chiAdmin();

        $ca = DB::table('lich_lam_viec as l')
            ->join('ca_lam_viec as c', 'l.ma_ca', '=', 'c.ma_ca')
            ->join('bac_si as b', 'l.ma_bs', '=', 'b.ma_bs')
            ->join('nhan_vien as n', 'b.ma_nv', '=', 'n.ma_nv')
            ->join('phong_kham as p', 'l.ma_phong', '=', 'p.ma_phong')
            ->where('l.ma_lich', $maLich)
            ->first(['l.ma_lich', 'l.ma_bs', 'l.ngay_lam', 'c.ten_ca', 'n.ho_ten as ten_bs', 'p.ten_phong']);
        abort_if(!$ca, 404);

        $lichHen = DB::table('lich_hen as h')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('benh_nhan as bn', 'h.ma_bn', '=', 'bn.ma_bn')
            ->where('k.ma_lich', $maLich)->where('h.trang_thai', 'da_dat')
            ->orderBy('k.gio_bat_dau')
            ->get(['h.ma_lich_hen', 'k.gio_bat_dau', 'k.gio_ket_thuc', 'bn.ho_ten', 'bn.so_dien_thoai', 'bn.ma_tk']);

        // Khung giờ của cùng bác sĩ ở ca khác, còn lượt, chưa qua giờ (để đổi lịch)
        $khungMoi = DB::table('khung_gio_kham as k')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->where('l.ma_bs', $ca->ma_bs)
            ->where('l.ngay_lam', '>=', Carbon::today()->toDateString())
            ->where('k.ma_lich', '<>', $maLich)
            ->orderBy('l.ngay_lam')->orderBy('k.gio_bat_dau')
            ->select('k.ma_khung_gio', 'l.ngay_lam', 'k.gio_bat_dau', 'k.gio_ket_thuc', 'k.so_luot_toi_da',
                DB::raw("(select count(*) from lich_hen h where h.ma_khung_gio = k.ma_khung_gio and h.trang_thai <> 'da_huy') as da_dat"))
            ->get()
            ->filter(function ($r) {
                return $r->da_dat < $r->so_luot_toi_da
                    && Carbon::parse($r->ngay_lam . ' ' . $r->gio_bat_dau)->isFuture();
            })->values();

        return view('quan-tri.ca-chi-tiet', compact('ca', 'lichHen', 'khungMoi'));
    }

    public function huy(Request $request, string $maLichHen)
    {
        $this->chiAdmin();
        $lyDo = trim((string) $request->input('ly_do', ''));

        try {
            $daGui = DB::transaction(function () use ($maLichHen, $lyDo) {
                $lh = DB::table('lich_hen')->where('ma_lich_hen', $maLichHen)->lockForUpdate()->first();
                if (!$lh || $lh->trang_thai !== 'da_dat') {
                    throw new DomainException('Lịch hẹn không còn ở trạng thái Đã đặt nên không thể hủy.');
                }
                $ct = $this->chiTietLichHen($maLichHen);

                DB::table('lich_hen')->where('ma_lich_hen', $maLichHen)->update(['trang_thai' => 'da_huy']);

                $noiDung = 'Lịch khám ngày ' . Carbon::parse($ct->ngay_lam)->format('d/m/Y') . ' lúc ' . substr($ct->gio_bat_dau, 0, 5)
                    . ' với bác sĩ ' . $ct->ten_bs . ' của ' . $ct->ho_ten . ' đã bị hủy do thay đổi lịch làm việc của phòng khám.'
                    . ($lyDo !== '' ? ' Lý do: ' . $lyDo . '.' : '')
                    . ' Vui lòng đặt lại lịch khám vào khung giờ khác. Phòng khám xin lỗi vì sự bất tiện này.';

                return $this->guiThongBao($ct->ma_tk, $maLichHen, 'Lịch khám đã bị hủy', $noiDung);
            });
        } catch (DomainException $e) {
            return back()->with('loi', $e->getMessage());
        }

        return back()->with('thanh_cong', $daGui
            ? 'Đã hủy lịch hẹn và gửi thông báo tới tài khoản bệnh nhân.'
            : 'Đã hủy lịch hẹn. Hồ sơ bệnh nhân này chưa có tài khoản nên chưa gửi được thông báo, vui lòng liên hệ trực tiếp với bệnh nhân.');
    }

    public function doi(Request $request, string $maLichHen)
    {
        $this->chiAdmin();
        $request->validate(
            ['ma_khung_gio_moi' => 'required|string|max:30'],
            ['ma_khung_gio_moi.required' => 'Vui lòng chọn khung giờ mới.']
        );
        $maMoi = (string) $request->input('ma_khung_gio_moi');

        try {
            $daGui = DB::transaction(function () use ($maLichHen, $maMoi) {
                $lh = DB::table('lich_hen')->where('ma_lich_hen', $maLichHen)->lockForUpdate()->first();
                if (!$lh || $lh->trang_thai !== 'da_dat') {
                    throw new DomainException('Lịch hẹn không còn ở trạng thái Đã đặt nên không thể đổi.');
                }

                // Khóa dòng bệnh nhân, cùng thứ tự khóa với luồng đổi lịch của bệnh nhân
                // (lịch hẹn, bệnh nhân, khung giờ mới), để thao tác của quản trị viên
                // không chạy chồng với việc đặt hoặc đổi lịch cùng lúc của cùng một bệnh nhân.
                DB::table('benh_nhan')->where('ma_bn', $lh->ma_bn)->lockForUpdate()->first();

                $cu = $this->chiTietLichHen($maLichHen);

                $k = DB::table('khung_gio_kham')->where('ma_khung_gio', $maMoi)->lockForUpdate()->first();
                if (!$k) {
                    throw new DomainException('Khung giờ mới không tồn tại.');
                }
                $llv = DB::table('lich_lam_viec')->where('ma_lich', $k->ma_lich)->first();
                if ((string) $llv->ma_bs !== (string) $cu->ma_bs) {
                    throw new DomainException('Chỉ được đổi sang khung giờ của cùng bác sĩ.');
                }
                if (Carbon::parse($llv->ngay_lam . ' ' . $k->gio_bat_dau)->isPast()) {
                    throw new DomainException('Khung giờ mới đã qua. Vui lòng chọn khung giờ khác.');
                }

                // Kiểm tra trùng với các lịch khác của bệnh nhân (trừ chính lịch này)
                $trung = DB::table('lich_hen as h')
                    ->join('khung_gio_kham as kk', 'h.ma_khung_gio', '=', 'kk.ma_khung_gio')
                    ->join('lich_lam_viec as ll', 'kk.ma_lich', '=', 'll.ma_lich')
                    ->where('h.ma_bn', $cu->ma_bn)
                    ->where('h.trang_thai', '<>', 'da_huy')
                    ->where('h.ma_lich_hen', '<>', $maLichHen)
                    ->where('ll.ngay_lam', $llv->ngay_lam)
                    ->where(function ($q) use ($k, $llv) {
                        $q->where(function ($q2) use ($k) {
                            $q2->where('kk.gio_bat_dau', '<', $k->gio_ket_thuc)
                               ->where('kk.gio_ket_thuc', '>', $k->gio_bat_dau);
                        })->orWhere(function ($q2) use ($llv) {
                            $q2->where('ll.ma_bs', $llv->ma_bs)->where('ll.ma_ca', $llv->ma_ca);
                        });
                    })->exists();
                if ($trung) {
                    throw new DomainException('Bệnh nhân đã có lịch hẹn khác trùng với khung giờ mới.');
                }

                $daDat = DB::table('lich_hen')->where('ma_khung_gio', $maMoi)->where('trang_thai', '<>', 'da_huy')->count();
                if ($daDat >= $k->so_luot_toi_da) {
                    throw new DomainException('Khung giờ mới đã hết lượt.');
                }

                // Đổi khung giờ và đặt lại thoi_diem_nhac để lịch được nhắc theo giờ mới
                DB::table('lich_hen')->where('ma_lich_hen', $maLichHen)->update([
                    'ma_khung_gio'   => $maMoi,
                    'thoi_diem_nhac' => null,
                    'updated_at'     => now(),
                ]);

                $noiDung = 'Lịch khám của ' . $cu->ho_ten . ' ngày ' . Carbon::parse($cu->ngay_lam)->format('d/m/Y') . ' lúc ' . substr($cu->gio_bat_dau, 0, 5)
                    . ' với bác sĩ ' . $cu->ten_bs . ' đã được đổi sang ngày ' . Carbon::parse($llv->ngay_lam)->format('d/m/Y')
                    . ' lúc ' . substr($k->gio_bat_dau, 0, 5) . ' do thay đổi lịch làm việc của phòng khám.'
                    . ' Nếu thời gian mới không phù hợp, vui lòng liên hệ phòng khám. Phòng khám xin lỗi vì sự bất tiện này.';

                return $this->guiThongBao($cu->ma_tk, $maLichHen, 'Lịch khám đã được đổi', $noiDung);
            });
        } catch (DomainException $e) {
            return back()->with('loi', $e->getMessage());
        }

        return back()->with('thanh_cong', $daGui
            ? 'Đã đổi lịch hẹn và gửi thông báo tới tài khoản bệnh nhân.'
            : 'Đã đổi lịch hẹn. Hồ sơ bệnh nhân này chưa có tài khoản nên chưa gửi được thông báo, vui lòng liên hệ trực tiếp với bệnh nhân.');
    }

    private function chiTietLichHen(string $maLichHen)
    {
        return DB::table('lich_hen as h')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->join('bac_si as b', 'l.ma_bs', '=', 'b.ma_bs')
            ->join('nhan_vien as n', 'b.ma_nv', '=', 'n.ma_nv')
            ->join('benh_nhan as bn', 'h.ma_bn', '=', 'bn.ma_bn')
            ->where('h.ma_lich_hen', $maLichHen)
            ->first(['l.ngay_lam', 'l.ma_bs', 'k.gio_bat_dau', 'k.gio_ket_thuc', 'n.ho_ten as ten_bs', 'bn.ho_ten', 'bn.ma_tk', 'h.ma_bn']);
    }

    // Trả về true nếu gửi được (hồ sơ có tài khoản), false nếu hồ sơ chưa có tài khoản
    private function guiThongBao(?string $maTk, string $maLichHen, string $tieuDe, string $noiDung): bool
    {
        if (!$maTk) {
            return false;
        }
        do {
            $ma = 'TB' . strtoupper(bin2hex(random_bytes(4)));
        } while (DB::table('thong_bao')->where('ma_tb', $ma)->exists());

        DB::table('thong_bao')->insert([
            'ma_tb'       => $ma,
            'ma_tk'       => $maTk,
            'ma_lich_hen' => $maLichHen,
            'tieu_de'     => $tieuDe,
            'noi_dung'    => $noiDung,
            'da_doc'      => 0,
            'thoi_diem'   => now(),
        ]);
        return true;
    }
}