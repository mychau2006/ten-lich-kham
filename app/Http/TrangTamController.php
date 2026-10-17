<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class TrangTamController extends Controller
{
    public function lichHen()
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')->with('loi', 'Vui lòng đăng nhập để xem lịch hẹn.');
        }
        return view('trang-tam', ['tieuDe' => 'Lịch hẹn của tôi', 'active' => 'lich-hen']);
    }

    public function lichSu()
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')->with('loi', 'Vui lòng đăng nhập để xem lịch sử khám.');
        }
        return view('trang-tam', ['tieuDe' => 'Lịch sử khám', 'active' => 'lich-su']);
    }
}