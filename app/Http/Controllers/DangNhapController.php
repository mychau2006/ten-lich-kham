<?php

namespace App\Http\Controllers;

use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class DangNhapController extends Controller
{
    public function hienThi()
    {
        return view('auth.dang-nhap');
    }

    // Đăng nhập dành riêng cho bệnh nhân
    public function dangNhap(Request $request)
    {
        return $this->xuLyDangNhap($request, 'benh_nhan');
    }

    // Đăng nhập dành riêng cho nhân viên
    public function dangNhapNhanVien(Request $request)
    {
        return $this->xuLyDangNhap($request, 'nhan_vien');
    }

    private function xuLyDangNhap(Request $request, string $nhomDangNhap)
    {
        $request->validate([
            'so_dien_thoai' => ['required', 'string'],
            'mat_khau' => ['required', 'string'],
        ], [
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $taiKhoan = TaiKhoan::where(
            'so_dien_thoai',
            $request->so_dien_thoai
        )->first();

        if (
            !$taiKhoan ||
            !Hash::check($request->mat_khau, $taiKhoan->mat_khau) ||
            $taiKhoan->trang_thai !== 'hoat_dong'
        ) {
            return back()
                ->withErrors([
                    'so_dien_thoai' => 'Số điện thoại hoặc mật khẩu không chính xác.',
                ])
                ->onlyInput('so_dien_thoai');
        }

        $vaiTro = strtolower(trim((string) $taiKhoan->vai_tro));

        // Kiểm tra tài khoản có thuộc đúng nhóm đăng nhập không
        if ($nhomDangNhap === 'benh_nhan' && $vaiTro !== 'benh_nhan') {
            return back()
                ->withErrors([
                    'so_dien_thoai' => 'Đây không phải tài khoản bệnh nhân. Vui lòng sử dụng trang đăng nhập nhân viên.',
                ])
                ->onlyInput('so_dien_thoai');
        }

        if (
            $nhomDangNhap === 'nhan_vien' &&
            !in_array($vaiTro, ['le_tan', 'bac_si', 'admin'], true)
        ) {
            return back()
                ->withErrors([
                    'so_dien_thoai' => 'Đây không phải tài khoản nhân viên. Vui lòng sử dụng trang đăng nhập bệnh nhân.',
                ])
                ->onlyInput('so_dien_thoai');
        }

        // Xóa phiên đăng nhập cũ trước khi đăng nhập tài khoản mới
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Auth::login($taiKhoan);
        $request->session()->regenerate();

        Log::info('LOGIN_SUCCESS', [
            'ma_tk' => $taiKhoan->ma_tk,
            'vai_tro' => $vaiTro,
            'so_dien_thoai' => $taiKhoan->so_dien_thoai,
            'session_id' => $request->session()->getId(),
        ]);

        switch ($vaiTro) {
            case 'admin':
                return redirect()->route('admin.tai-khoan.index');

            case 'benh_nhan':
                return redirect()->route('dat-lich');

            case 'le_tan':
                return redirect()->route('le-tan.tong-quan');

            case 'bac_si':
                return redirect()->route('bac-si.tong-quan');

            default:
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                Log::warning('LOGIN_ROLE_INVALID', [
                    'ma_tk' => $taiKhoan->ma_tk,
                    'vai_tro' => $taiKhoan->vai_tro,
                ]);

                return back()->withErrors([
                    'so_dien_thoai' => 'Tài khoản chưa được phân quyền hợp lệ.',
                ]);
        }
    }

    public function dangXuat(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dang-nhap');
    }
}