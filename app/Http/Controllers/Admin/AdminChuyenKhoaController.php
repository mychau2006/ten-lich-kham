<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChuyenKhoa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminChuyenKhoaController extends Controller
{
    /**
     * Hiển thị danh sách chuyên khoa.
     */
    public function index()
    {
        $chuyenKhoas = ChuyenKhoa::orderBy('ma_ck')->paginate(10);

        return view('admin.chuyen-khoa.index', compact('chuyenKhoas'));
    }

    /**
     * Thêm chuyên khoa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ma_ck' => [
                'required',
                'string',
                'max:20',
                'unique:chuyen_khoa,ma_ck',
            ],
            'ten_ck' => [
                'required',
                'string',
                'max:255',
                'unique:chuyen_khoa,ten_ck',
            ],
            'mo_ta' => [
                'nullable',
                'string',
            ],
        ], [
            'ma_ck.required' => 'Vui lòng nhập mã chuyên khoa.',
            'ma_ck.unique' => 'Mã chuyên khoa đã tồn tại.',
            'ten_ck.required' => 'Vui lòng nhập tên chuyên khoa.',
            'ten_ck.unique' => 'Tên chuyên khoa đã tồn tại.',
        ]);

        ChuyenKhoa::create($validated);

        return redirect()
            ->route('admin.chuyen-khoa.index')
            ->with('thong_bao', 'Thêm chuyên khoa thành công.');
    }

    /**
     * Cập nhật chuyên khoa.
     */
    public function update(Request $request, string $maCk)
    {
        $chuyenKhoa = ChuyenKhoa::findOrFail($maCk);

        $validated = $request->validate([
            'ten_ck' => [
                'required',
                'string',
                'max:255',
                Rule::unique('chuyen_khoa', 'ten_ck')
                    ->ignore($chuyenKhoa->ma_ck, 'ma_ck'),
            ],
            'mo_ta' => [
                'nullable',
                'string',
            ],
        ], [
            'ten_ck.required' => 'Vui lòng nhập tên chuyên khoa.',
            'ten_ck.unique' => 'Tên chuyên khoa đã tồn tại.',
        ]);

        $chuyenKhoa->update($validated);

        return redirect()
            ->route('admin.chuyen-khoa.index')
            ->with('thong_bao', 'Cập nhật chuyên khoa thành công.');
    }
}
