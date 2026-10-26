<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaiKhoan;
use App\Models\NhanVien;
use App\Models\BacSi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminTaiKhoanController extends Controller
{
    public function index(Request $request)
    {
        $query = TaiKhoan::query();

        if ($request->filled('tu_khoa')) {
            $tuKhoa = $request->tu_khoa;

            $query->where(function ($q) use ($tuKhoa) {
                $q->where('ma_tk', 'like', "%{$tuKhoa}%")
                    ->orWhere('email', 'like', "%{$tuKhoa}%")
                    ->orWhere('so_dien_thoai', 'like', "%{$tuKhoa}%");
            });
        }

        if ($request->filled('vai_tro')) {
            $query->where('vai_tro', $request->vai_tro);
        }

        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        $taiKhoans = $query
            ->orderBy('ma_tk')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tai-khoan.index', compact('taiKhoans'));
    }

    // Hiển thị form tạo tài khoản nhân viên
    public function create()
    {
        $chuyenKhoas = DB::table('chuyen_khoa')
            ->orderBy('ma_ck')
            ->get();

        return view(
            'admin.tai-khoan.create',
            compact('chuyenKhoas')
        );
    }

    // Tạo tài khoản lễ tân hoặc bác sĩ
    public function store(Request $request)
    {
        $duLieu = $request->validate([
            'ho_ten' => ['required', 'string', 'max:100'],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:tai_khoan,email',
            ],

            'so_dien_thoai' => [
                'nullable',
                'string',
                'max:20',
                'unique:tai_khoan,so_dien_thoai',
            ],

            'mat_khau' => ['required', 'string', 'min:8'],

            'vai_tro' => [
                'required',
                Rule::in(['le_tan', 'bac_si']),
            ],

            'ma_ck' => [
                Rule::requiredIf(
                    $request->input('vai_tro') === 'bac_si'
                ),
                'nullable',
                'exists:chuyen_khoa,ma_ck',
            ],

            'hoc_vi' => ['nullable', 'string', 'max:50'],
            'mo_ta' => ['nullable', 'string', 'max:5000'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ tên.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã được sử dụng.',
            'so_dien_thoai.unique' => 'Số điện thoại đã được sử dụng.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu.',
            'mat_khau.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'vai_tro.in' => 'Chỉ được tạo tài khoản bác sĩ hoặc lễ tân.',
            'ma_ck.required' => 'Vui lòng chọn chuyên khoa cho bác sĩ.',
            'ma_ck.exists' => 'Chuyên khoa được chọn không tồn tại.',
        ]);

        DB::transaction(function () use ($duLieu) {
            // Sinh mã ngẫu nhiên và kiểm tra để tránh trùng khóa chính
            $maTk = $this->taoMaMoi('TK', 'tai_khoan', 'ma_tk');
            $maNv = $this->taoMaMoi('NV', 'nhan_vien', 'ma_nv');

            TaiKhoan::create([
                'ma_tk' => $maTk,
                'email' => $duLieu['email'] ?? null,
                'so_dien_thoai' => $duLieu['so_dien_thoai'] ?? null,
                'mat_khau' => Hash::make($duLieu['mat_khau']),
                'vai_tro' => $duLieu['vai_tro'],
                'trang_thai' => 'hoat_dong',
            ]);

            NhanVien::create([
                'ma_nv' => $maNv,
                'ma_tk' => $maTk,
                'ho_ten' => $duLieu['ho_ten'],
                'so_dien_thoai' => $duLieu['so_dien_thoai'] ?? null,
            ]);

            // Chỉ tạo hồ sơ bác sĩ khi chọn vai trò bác sĩ
            if ($duLieu['vai_tro'] === 'bac_si') {
                $maBs = $this->taoMaMoi('BS', 'bac_si', 'ma_bs');

                BacSi::create([
                    'ma_bs' => $maBs,
                    'ma_nv' => $maNv,
                    'ma_ck' => $duLieu['ma_ck'],
                    'hoc_vi' => $duLieu['hoc_vi'] ?? null,
                    'mo_ta' => $duLieu['mo_ta'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('admin.tai-khoan.index')
            ->with('thong_bao', 'Đã tạo tài khoản nhân viên thành công.');
    }

    // Sinh mã ngẫu nhiên, kiểm tra mã đã tồn tại hay chưa
    private function taoMaMoi(
        string $tienTo,
        string $tenBang,
        string $tenCot
    ): string {
        do {
            $ma = $tienTo . strtoupper(Str::random(10));
        } while (
            DB::table($tenBang)->where($tenCot, $ma)->exists()
        );

        return $ma;
    }

    // Khóa hoặc mở khóa tài khoản
    public function doiTrangThai(Request $request, string $maTk)
    {
        // Tìm tài khoản cần thay đổi trạng thái
        $taiKhoan = TaiKhoan::findOrFail($maTk);

        // Không cho phép tự khóa tài khoản đang đăng nhập
        if ((string) $request->user()->getAuthIdentifier() === $maTk) {
            return back()->with(
                'loi',
                'Bạn không thể tự khóa tài khoản đang đăng nhập.'
            );
        }

        // Tự động chuyển sang trạng thái ngược lại
        if ($taiKhoan->trang_thai === 'hoat_dong') {
            $taiKhoan->trang_thai = 'bi_khoa';
        } else {
            $taiKhoan->trang_thai = 'hoat_dong';
        }

        // Lưu trạng thái mới vào cơ sở dữ liệu
        $taiKhoan->save();

        // Tạo thông báo kết quả
        if ($taiKhoan->trang_thai === 'bi_khoa') {
            $thongBao = 'Đã khóa tài khoản thành công.';
        } else {
            $thongBao = 'Đã mở khóa tài khoản thành công.';
        }

        return back()->with('thong_bao', $thongBao);
    }
}
