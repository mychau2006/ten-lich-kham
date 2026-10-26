<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\TaiKhoan;

class DangNhapController extends Controller
{
    public function hienThi()
    {
        return view('auth.dang-nhap');
    }

    public function dangNhap(Request $request)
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
            !Hash::check(
                $request->mat_khau,
                $taiKhoan->getAuthPassword()
            ) ||
            $taiKhoan->trang_thai !== 'hoat_dong'
        ) {
            return back()
                ->withErrors([
                    'so_dien_thoai' =>
                        'Số điện thoại hoặc mật khẩu không chính xác.',
                ])
                ->onlyInput('so_dien_thoai');
        }

        Auth::login($taiKhoan);
        $request->session()->regenerate();

        // Chuyển đến trang phù hợp với vai trò tài khoản.
        switch ($taiKhoan->vai_tro) {
            case 'admin':
                return redirect()->route('admin.tai-khoan.index');

            case 'benh_nhan':
                return redirect()->route('dat-lich');

            case 'le_tan':
            case 'bac_si':
                return redirect()->route('dat-lich')
                    ->with(
                        'thong_bao',
                        'Đăng nhập thành công. Khu vực nhân viên đang được hoàn thiện.'
                    );

            default:
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('dang-nhap')
                    ->withErrors([
                        'so_dien_thoai' =>
                            'Tài khoản chưa được phân quyền hợp lệ.',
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
