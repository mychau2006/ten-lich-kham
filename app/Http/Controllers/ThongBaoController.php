<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ThongBaoController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')
                ->with('loi', 'Vui lòng đăng nhập để xem thông báo.');
        }

        $ds = DB::table('thong_bao')
            ->where('ma_tk', Auth::id())
            ->orderByDesc('thoi_diem')
            ->get();

        $chuaDoc = $ds->where('da_doc', 0)->pluck('ma_tb')->all();

        if ($chuaDoc) {
            DB::table('thong_bao')
                ->whereIn('ma_tb', $chuaDoc)
                ->update(['da_doc' => 1]);
        }

        return view('thong-bao', compact('ds', 'chuaDoc'));
    }
}