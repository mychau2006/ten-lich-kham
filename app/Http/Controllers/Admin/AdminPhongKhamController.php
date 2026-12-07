<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhongKham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminPhongKhamController extends Controller
{
    /**
     * Danh sách phòng khám kèm số bác sĩ đang được gán vào phòng.
     */
    public function index()
    {
        $phongKhams = PhongKham::query()
            ->select('phong_kham.*')
            ->selectSub(
                DB::table('bac_si')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('bac_si.ma_phong', 'phong_kham.ma_phong'),
                'so_bac_si'
            )
            ->orderBy('ma_phong')
            ->paginate(10);

        return view('admin.phong-kham.index', compact('phongKhams'));
    }

    /**
     * Thêm phòng khám.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ma_phong' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9_-]+$/',
                'unique:phong_kham,ma_phong',
            ],
            'ten_phong' => [
                'required',
                'string',
                'max:100',
                'unique:phong_kham,ten_phong',
            ],
            'mo_ta' => [
                'nullable',
                'string',
            ],
        ], [
            'ma_phong.required' => 'Vui lòng nhập mã phòng.',
            'ma_phong.regex' => 'Mã phòng chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới.',
            'ma_phong.unique' => 'Mã phòng đã tồn tại.',
            'ten_phong.required' => 'Vui lòng nhập tên phòng.',
            'ten_phong.unique' => 'Tên phòng đã tồn tại.',
        ]);

        PhongKham::create($validated);

        return redirect()
            ->route('admin.phong-kham.index')
            ->with('thong_bao', 'Thêm phòng khám thành công.');
    }

    /**
     * Cập nhật tên và mô tả. Mã phòng được giữ nguyên vì đã được
     * bác sĩ và lịch làm việc tham chiếu.
     */
    public function update(Request $request, string $maPhong)
    {
        $phongKham = PhongKham::findOrFail($maPhong);

        $validated = $request->validate([
            'ten_phong' => [
                'required',
                'string',
                'max:100',
                Rule::unique('phong_kham', 'ten_phong')
                    ->ignore($phongKham->ma_phong, 'ma_phong'),
            ],
            'mo_ta' => [
                'nullable',
                'string',
            ],
        ], [
            'ten_phong.required' => 'Vui lòng nhập tên phòng.',
            'ten_phong.unique' => 'Tên phòng đã tồn tại.',
        ]);

        $phongKham->update($validated);

        return redirect()
            ->route('admin.phong-kham.index')
            ->with('thong_bao', 'Cập nhật phòng khám thành công.');
    }
}
