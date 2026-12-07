<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Thuoc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminThuocController extends Controller
{
    private const CON_DUNG = 'con_dung';
    private const NGUNG_DUNG = 'ngung_dung';

    /**
     * Danh sách thuốc, có tìm kiếm theo mã hoặc tên và lọc theo trạng thái.
     */
    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('q', ''));
        $trangThai = (string) $request->query('trang_thai', '');

        $truyVan = Thuoc::query()
            ->select('thuoc.*')
            ->selectSub(
                DB::table('ct_don_thuoc')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('ct_don_thuoc.ma_thuoc', 'thuoc.ma_thuoc'),
                'so_lan_ke'
            );

        if ($tuKhoa !== '') {
            $truyVan->where(function ($q) use ($tuKhoa) {
                $q->where('ma_thuoc', 'like', '%' . $tuKhoa . '%')
                    ->orWhere('ten_thuoc', 'like', '%' . $tuKhoa . '%');
            });
        }

        if (in_array($trangThai, [self::CON_DUNG, self::NGUNG_DUNG], true)) {
            $truyVan->where('trang_thai', $trangThai);
        }

        $thuocs = $truyVan
            ->orderBy('ma_thuoc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.thuoc.index', [
            'thuocs' => $thuocs,
            'tuKhoa' => $tuKhoa,
            'trangThai' => $trangThai,
        ]);
    }

    /**
     * Thêm thuốc mới. Thuốc mới luôn ở trạng thái còn dùng.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ma_thuoc' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9_-]+$/',
                'unique:thuoc,ma_thuoc',
            ],
            'ten_thuoc' => [
                'required',
                'string',
                'max:150',
                'unique:thuoc,ten_thuoc',
            ],
            'don_vi' => [
                'required',
                'string',
                'max:50',
            ],
            'mo_ta' => [
                'nullable',
                'string',
            ],
        ], [
            'ma_thuoc.required' => 'Vui lòng nhập mã thuốc.',
            'ma_thuoc.regex' => 'Mã thuốc chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới.',
            'ma_thuoc.unique' => 'Mã thuốc đã tồn tại.',
            'ten_thuoc.required' => 'Vui lòng nhập tên thuốc.',
            'ten_thuoc.unique' => 'Tên thuốc đã tồn tại.',
            'don_vi.required' => 'Vui lòng nhập đơn vị tính.',
        ]);

        $validated['trang_thai'] = self::CON_DUNG;

        Thuoc::create($validated);

        return redirect()
            ->route('admin.thuoc.index')
            ->with('thong_bao', 'Thêm thuốc thành công.');
    }

    /**
     * Cập nhật tên, đơn vị và mô tả. Mã thuốc được giữ nguyên vì đã được
     * các đơn thuốc cũ tham chiếu.
     */
    public function update(Request $request, string $maThuoc)
    {
        $thuoc = Thuoc::findOrFail($maThuoc);

        $validated = $request->validate([
            'ten_thuoc' => [
                'required',
                'string',
                'max:150',
                Rule::unique('thuoc', 'ten_thuoc')
                    ->ignore($thuoc->ma_thuoc, 'ma_thuoc'),
            ],
            'don_vi' => [
                'required',
                'string',
                'max:50',
            ],
            'mo_ta' => [
                'nullable',
                'string',
            ],
        ], [
            'ten_thuoc.required' => 'Vui lòng nhập tên thuốc.',
            'ten_thuoc.unique' => 'Tên thuốc đã tồn tại.',
            'don_vi.required' => 'Vui lòng nhập đơn vị tính.',
        ]);

        $thuoc->update($validated);

        return redirect()
            ->route('admin.thuoc.index')
            ->with('thong_bao', 'Cập nhật thuốc thành công.');
    }

    /**
     * Chuyển thuốc giữa "còn dùng" và "ngừng dùng".
     * Không xóa thuốc vì CT_DON_THUOC tham chiếu tới thuốc (restrictOnDelete).
     * Thuốc ngừng dùng không còn xuất hiện khi bác sĩ kê đơn,
     * nhưng các đơn đã kê vẫn hiển thị bình thường.
     */
    public function doiTrangThai(string $maThuoc)
    {
        $thuoc = Thuoc::findOrFail($maThuoc);

        $trangThaiMoi = $thuoc->trang_thai === self::CON_DUNG
            ? self::NGUNG_DUNG
            : self::CON_DUNG;

        $thuoc->update(['trang_thai' => $trangThaiMoi]);

        $thongBao = $trangThaiMoi === self::CON_DUNG
            ? 'Đã cho phép kê lại thuốc ' . $thuoc->ten_thuoc . '.'
            : 'Đã ngừng sử dụng thuốc ' . $thuoc->ten_thuoc . '.';

        return back()->with('thong_bao', $thongBao);
    }
}
