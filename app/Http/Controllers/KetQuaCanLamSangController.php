<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use DomainException;

class KetQuaCanLamSangController extends Controller
{
    /**
     * Thêm kết quả cận lâm sàng vào phiếu khám.
     */
    public function store(Request $request, $maPhieu)
    {
        $request->validate([
            'loai_ket_qua' => 'required|string|max:30',
            'ten_ket_qua' => 'required|string|max:255',
            'tep' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'mo_ta' => 'nullable|string|max:10000',
        ], [
            'loai_ket_qua.required' => 'Vui lòng chọn loại kết quả.',
            'loai_ket_qua.max' => 'Loại kết quả không được vượt quá 30 ký tự.',
            'ten_ket_qua.required' => 'Vui lòng nhập tên kết quả.',
            'ten_ket_qua.max' => 'Tên kết quả không được vượt quá 255 ký tự.',
            'tep.required' => 'Vui lòng chọn tệp kết quả.',
            'tep.file' => 'Tệp tải lên không hợp lệ.',
            'tep.mimes' => 'Chỉ chấp nhận tệp PDF, JPG, JPEG hoặc PNG.',
            'tep.max' => 'Dung lượng tệp không được vượt quá 10MB.',
            'mo_ta.max' => 'Mô tả không được vượt quá 10.000 ký tự.',
        ]);

        $maBs = $this->layMaBacSi();

        $phieuKham = DB::table('phieu_kham as p')
            ->join('lich_hen as h', 'p.ma_lich_hen', '=', 'h.ma_lich_hen')
            ->join('khung_gio_kham as k', 'h.ma_khung_gio', '=', 'k.ma_khung_gio')
            ->join('lich_lam_viec as l', 'k.ma_lich', '=', 'l.ma_lich')
            ->where('p.ma_phieu', $maPhieu)
            ->where('l.ma_bs', $maBs)
            ->select('p.ma_phieu')
            ->first();

        abort_unless(
            $phieuKham,
            404,
            'Không tìm thấy phiếu khám hoặc bạn không có quyền thực hiện thao tác này.'
        );

        $tep = $request->file('tep');

        $tenGoc = $tep->getClientOriginalName();
       $duongDan = $tep->store('ket-qua-can-lam-sang', 'public');

        do {
            $maKetQua = 'KQ' . strtoupper(bin2hex(random_bytes(4)));
        } while (
            DB::table('KET_QUA_CAN_LAM_SANG')
                ->where('ma_ket_qua', $maKetQua)
                ->exists()
        );

        DB::table('KET_QUA_CAN_LAM_SANG')->insert([
            'ma_ket_qua' => $maKetQua,
            'ma_phieu' => $maPhieu,
            'loai_ket_qua' => $request->input('loai_ket_qua'),
            'ten_ket_qua' => $tenGoc,
            'duong_dan_tep' => $duongDan,
            'mo_ta' => $request->input('mo_ta'),
            'ngay_cap_nhat' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('bac-si.phieu-kham.show', [
                'maPhieu' => $maPhieu
            ])
            ->with('success', 'Đã thêm kết quả cận lâm sàng.');
    }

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
}