<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HoSoController extends Controller
{
    // Xem danh sách hồ sơ của tài khoản đang đăng nhập
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')
                ->with('loi', 'Vui lòng đăng nhập để xem hồ sơ.');
        }

        $hoSo = DB::table('benh_nhan')
            ->where('ma_tk', Auth::id())
            ->orderByDesc('la_ban_than')
            ->orderBy('ho_ten')
            ->get();

        return view('ho-so', compact('hoSo'));
    }

    // Mở trang cập nhật hồ sơ bản thân
    public function capNhatBanThan()
    {
        $benhNhan = DB::table('benh_nhan')
            ->where('ma_tk', Auth::id())
            ->where('la_ban_than', 1)
            ->first();

        if (!$benhNhan) {
            return redirect()->route('ho-so.index')
                ->with('loi', 'Chưa có hồ sơ cá nhân để cập nhật.');
        }

        return redirect()->route('ho-so.sua', $benhNhan->ma_bn);
    }

    // Mở trang sửa hồ sơ thuộc tài khoản đang đăng nhập
    public function edit(string $maBn)
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')
                ->with('loi', 'Vui lòng đăng nhập để sửa hồ sơ.');
        }

        $benhNhan = DB::table('benh_nhan')
            ->where('ma_bn', $maBn)
            ->where('ma_tk', Auth::id())
            ->first();

        abort_unless($benhNhan, 404);

        return view('ho-so-sua', compact('benhNhan'));
    }

    // Lưu thông tin hồ sơ đã cập nhật
    public function update(Request $request, string $maBn)
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')
                ->with('loi', 'Vui lòng đăng nhập để cập nhật hồ sơ.');
        }

        $benhNhan = DB::table('benh_nhan')
            ->where('ma_bn', $maBn)
            ->where('ma_tk', Auth::id())
            ->first();

        abort_unless($benhNhan, 404);

        $d = $request->validate([
            'ho_ten' => ['required', 'string', 'max:100'],
            'ngay_sinh' => ['required', 'date', 'before:today'],
            'gioi_tinh' => ['required', 'in:nam,nu,khac'],
            'so_dien_thoai' => ['nullable', 'regex:/^0\d{9}$/'],
            'cccd' => [
                'nullable',
                'digits:12',
                Rule::unique('benh_nhan', 'cccd')
                    ->ignore($maBn, 'ma_bn'),
            ],
            'email' => ['nullable', 'email', 'max:255'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'ho_ten.max' => 'Họ và tên không được vượt quá 100 ký tự.',
            'ngay_sinh.required' => 'Vui lòng nhập ngày sinh.',
            'ngay_sinh.date' => 'Ngày sinh không hợp lệ.',
            'ngay_sinh.before' => 'Ngày sinh phải trước ngày hôm nay.',
            'gioi_tinh.required' => 'Vui lòng chọn giới tính.',
            'gioi_tinh.in' => 'Giới tính không hợp lệ.',
            'so_dien_thoai.regex' => 'Số điện thoại gồm 10 chữ số và bắt đầu bằng số 0.',
            'cccd.digits' => 'Số CCCD gồm 12 chữ số.',
            'cccd.unique' => 'Số CCCD này đã được sử dụng trong hồ sơ khác.',
            'email.email' => 'Địa chỉ email chưa đúng định dạng.',
        ]);

        DB::table('benh_nhan')
            ->where('ma_bn', $maBn)
            ->where('ma_tk', Auth::id())
            ->update([
                'ho_ten' => trim($d['ho_ten']),
                'ngay_sinh' => $d['ngay_sinh'],
                'gioi_tinh' => $d['gioi_tinh'],
                'so_dien_thoai' => $d['so_dien_thoai'] ?? null,
                'cccd' => $d['cccd'] ?? null,
                'email' => $d['email'] ?? null,
            ]);

        return redirect()->route('ho-so.index')
            ->with('thanh_cong', 'Đã cập nhật hồ sơ bệnh nhân.');
    }

    // Mở trang thêm hồ sơ
    public function create(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')
                ->with('loi', 'Vui lòng đăng nhập để thêm hồ sơ bệnh nhân.');
        }

        $daCoBanThan = DB::table('benh_nhan')
            ->where('ma_tk', Auth::id())
            ->where('la_ban_than', 1)
            ->exists();

        return view('ho-so-them', [
            'maCk' => (string) $request->query('ma_ck', ''),
            'maBs' => (string) $request->query('ma_bs', ''),
            'laBanThan' => $request->query('la_ban_than') === '1'
                && !$daCoBanThan,
        ]);
    }

    // Lưu hồ sơ mới
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('dang-nhap')
                ->with('loi', 'Vui lòng đăng nhập để thêm hồ sơ bệnh nhân.');
        }

        $d = $request->validate([
            'ho_ten' => ['required', 'string', 'max:100'],
            'ngay_sinh' => ['required', 'date', 'before:today'],
            'gioi_tinh' => ['required', 'in:nam,nu,khac'],
            'so_dien_thoai' => ['nullable', 'regex:/^0\d{9}$/'],
            'cccd' => ['nullable', 'digits:12', 'unique:benh_nhan,cccd'],
            'email' => ['nullable', 'email', 'max:255'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'ngay_sinh.required' => 'Vui lòng nhập ngày sinh.',
            'ngay_sinh.before' => 'Ngày sinh phải trước ngày hôm nay.',
            'gioi_tinh.required' => 'Vui lòng chọn giới tính.',
            'so_dien_thoai.regex' => 'Số điện thoại gồm 10 chữ số và bắt đầu bằng số 0.',
            'cccd.digits' => 'Số CCCD gồm 12 chữ số.',
            'cccd.unique' => 'Số CCCD này đã có hồ sơ. Vui lòng liên hệ quầy lễ tân để được hỗ trợ.',
            'email.email' => 'Địa chỉ email chưa đúng định dạng.',
        ]);

        // Kiểm tra hồ sơ trùng họ tên và ngày sinh
        $trung = DB::table('benh_nhan')
            ->whereRaw('LOWER(ho_ten) = ?', [
                mb_strtolower(trim($d['ho_ten']))
            ])
            ->where('ngay_sinh', $d['ngay_sinh'])
            ->exists();

        if ($trung) {
            return back()->withInput()->withErrors([
                'ho_ten' => 'Hồ sơ này có thể đã tồn tại. Vui lòng chọn hồ sơ có sẵn hoặc liên hệ quầy lễ tân để được hỗ trợ liên kết.',
            ]);
        }

        $laBanThan = $request->input('la_ban_than') === '1'
            && !DB::table('benh_nhan')
                ->where('ma_tk', Auth::id())
                ->where('la_ban_than', 1)
                ->exists();

        do {
            $ma = 'BN' . strtoupper(bin2hex(random_bytes(4)));
        } while (DB::table('benh_nhan')->where('ma_bn', $ma)->exists());

        DB::table('benh_nhan')->insert([
            'ma_bn' => $ma,
            'ma_tk' => Auth::id(),
            'la_ban_than' => $laBanThan ? 1 : 0,
            'ho_ten' => trim($d['ho_ten']),
            'ngay_sinh' => $d['ngay_sinh'],
            'gioi_tinh' => $d['gioi_tinh'],
            'cccd' => $d['cccd'] ?? null,
            'so_dien_thoai' => $d['so_dien_thoai'] ?? null,
            'email' => $d['email'] ?? null,
        ]);

        $quayLai = array_filter([
            'ma_ck' => $request->input('ma_ck'),
            'ma_bs' => $request->input('ma_bs'),
        ]);

        return redirect()->route('dat-lich', $quayLai)
            ->with('thanh_cong', 'Đã thêm hồ sơ bệnh nhân.')
            ->with('chon_bn', $ma);
    }
}
