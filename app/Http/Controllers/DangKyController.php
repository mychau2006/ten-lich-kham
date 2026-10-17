<?php

namespace App\Http\Controllers;

use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DangKyController extends Controller
{
    public function hienThi()
    {
        return view('dang-ky');
    }

    public function dangKy(Request $request)
    {
        $request->validate([
            'so_dien_thoai' => [
                'required',
                'regex:/^0[0-9]{9}$/',
                'unique:tai_khoan,so_dien_thoai',
            ],
            'mat_khau' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex' => 'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.',
            'so_dien_thoai.unique' => 'Số điện thoại này đã được đăng ký.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu.',
            'mat_khau.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'mat_khau.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        TaiKhoan::create([
            'ma_tk' => 'TK' . strtoupper(Str::random(10)),
            'so_dien_thoai' => $request->so_dien_thoai,
            'mat_khau' => Hash::make($request->mat_khau),
            'vai_tro' => 'benh_nhan',
            'trang_thai' => 'hoat_dong',
        ]);

        return redirect()
            ->route('dang-nhap')
            ->with('thong_bao', 'Đăng ký tài khoản thành công. Vui lòng đăng nhập.');
    }
}
