<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BacSi;
use App\Models\ChuyenKhoa;
use App\Models\NhanVien;
use App\Models\PhongKham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminBacSiController extends Controller
{
    /**
     * Danh sách nhân viên, tìm kiếm và lọc.
     */
    public function index(Request $request)
    {
        $query = NhanVien::with([
            'taiKhoan',
            'bacSi.chuyenKhoa',
            'bacSi.phongKham',
        ]);

        if ($request->filled('tu_khoa')) {
            $tuKhoa = $request->tu_khoa;

            $query->where(function ($q) use ($tuKhoa) {
                $q->where('ma_nv', 'like', "%{$tuKhoa}%")
                    ->orWhere('ho_ten', 'like', "%{$tuKhoa}%")
                    ->orWhere('so_dien_thoai', 'like', "%{$tuKhoa}%")
                    ->orWhereHas('taiKhoan', function ($tk) use ($tuKhoa) {
                        $tk->where('email', 'like', "%{$tuKhoa}%")
                            ->orWhere('vai_tro', 'like', "%{$tuKhoa}%");
                    })
                    ->orWhereHas('bacSi', function ($bs) use ($tuKhoa) {
                        $bs->where('ma_bs', 'like', "%{$tuKhoa}%")
                            ->orWhere('hoc_vi', 'like', "%{$tuKhoa}%")
                            ->orWhereHas('chuyenKhoa', function ($ck) use ($tuKhoa) {
                                $ck->where('ten_ck', 'like', "%{$tuKhoa}%");
                            });
                    });
            });
        }

        if ($request->filled('vai_tro')) {
            $query->whereHas('taiKhoan', function ($tk) use ($request) {
                $tk->where('vai_tro', $request->vai_tro);
            });
        }

        if ($request->filled('trang_thai')) {
            $query->whereHas('taiKhoan', function ($tk) use ($request) {
                $tk->where('trang_thai', $request->trang_thai);
            });
        }

        $nhanViens = $query
            ->orderBy('ma_nv')
            ->paginate(10)
            ->withQueryString();

        $chuyenKhoas = ChuyenKhoa::orderBy('ma_ck')->get();
        $phongKhams = PhongKham::orderBy('ma_phong')->get();

        return view(
            'admin.bac-si.index',
            compact('nhanViens', 'chuyenKhoas', 'phongKhams')
        );
    }

    /**
     * Cập nhật thông tin bác sĩ và phòng được phân công.
     */
    public function update(Request $request, string $maBs)
    {
        $bacSi = BacSi::with('nhanVien.taiKhoan')
            ->findOrFail($maBs);

        $nhanVien = $bacSi->nhanVien;
        $taiKhoan = $nhanVien?->taiKhoan;

        if (!$nhanVien || !$taiKhoan) {
            return back()->withErrors([
                'nhan_vien' => 'Không tìm thấy tài khoản liên kết với bác sĩ.',
            ])->withInput();
        }

        $duLieu = $request->validate([
            'ho_ten' => ['required', 'string', 'max:100'],

            'so_dien_thoai' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('tai_khoan', 'so_dien_thoai')
                    ->ignore($taiKhoan->ma_tk, 'ma_tk'),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('tai_khoan', 'email')
                    ->ignore($taiKhoan->ma_tk, 'ma_tk'),
            ],

            'ma_ck' => ['required', 'exists:chuyen_khoa,ma_ck'],
            'ma_phong' => [
                'nullable',
                'string',
                'max:20',
                'exists:phong_kham,ma_phong',
            ],
            'hoc_vi' => ['nullable', 'string', 'max:50'],
            'mo_ta' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use (
            $bacSi,
            $nhanVien,
            $taiKhoan,
            $duLieu
        ) {
            $nhanVien->ho_ten = $duLieu['ho_ten'];
            $nhanVien->so_dien_thoai = $duLieu['so_dien_thoai'] ?? null;
            $nhanVien->save();

            $taiKhoan->so_dien_thoai = $duLieu['so_dien_thoai'] ?? null;
            $taiKhoan->email = $duLieu['email'];
            $taiKhoan->save();

            $bacSi->ma_ck = $duLieu['ma_ck'];
            $bacSi->ma_phong = $duLieu['ma_phong'] ?? null;
            $bacSi->hoc_vi = $duLieu['hoc_vi'] ?? null;
            $bacSi->mo_ta = $duLieu['mo_ta'] ?? null;
            $bacSi->save();
        });

        return redirect()
            ->route('admin.bac-si.index')
            ->with('thong_bao', 'Cập nhật thông tin bác sĩ thành công.');
    }

    /**
     * Cập nhật thông tin nhân viên không có hồ sơ bác sĩ,
     * ví dụ: lễ tân.
     */
    public function updateNhanVien(Request $request, string $maNv)
    {
        $nhanVien = NhanVien::with('taiKhoan')
            ->findOrFail($maNv);

        $taiKhoan = $nhanVien->taiKhoan;

        if (!$taiKhoan) {
            return back()->withErrors([
                'nhan_vien' => 'Nhân viên chưa có tài khoản liên kết.',
            ])->withInput();
        }

        $duLieu = $request->validate([
            'ho_ten' => ['required', 'string', 'max:100'],

            'so_dien_thoai' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('tai_khoan', 'so_dien_thoai')
                    ->ignore($taiKhoan->ma_tk, 'ma_tk'),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('tai_khoan', 'email')
                    ->ignore($taiKhoan->ma_tk, 'ma_tk'),
            ],
        ]);

        DB::transaction(function () use (
            $nhanVien,
            $taiKhoan,
            $duLieu
        ) {
            $nhanVien->ho_ten = $duLieu['ho_ten'];
            $nhanVien->so_dien_thoai = $duLieu['so_dien_thoai'] ?? null;
            $nhanVien->save();

            $taiKhoan->email = $duLieu['email'];
            $taiKhoan->so_dien_thoai = $duLieu['so_dien_thoai'] ?? null;
            $taiKhoan->save();
        });

        return redirect()
            ->route('admin.bac-si.index')
            ->with('thong_bao', 'Cập nhật thông tin nhân viên thành công.');
    }
}
