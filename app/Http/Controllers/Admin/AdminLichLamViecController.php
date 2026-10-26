<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BacSi;
use App\Models\CaLamViec;
use App\Models\KhungGioKham;
use App\Models\LichLamViec;
use App\Models\PhongKham;
use App\Models\ChuyenKhoa;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminLichLamViecController extends Controller
{
    public function index(Request $request)
    {
        try {
            $ngayChon = Carbon::parse(
                $request->input('ngay', today()->toDateString())
            )->startOfDay();
        } catch (\Throwable $e) {
            $ngayChon = Carbon::today();
        }

        $ngayDauTuan = $ngayChon->copy()->startOfWeek(Carbon::MONDAY);
        $ngayCuoiTuan = $ngayDauTuan->copy()->endOfWeek(Carbon::SUNDAY);

        $ngayTrongTuan = collect();

        for (
            $d = $ngayDauTuan->copy();
            $d->lte($ngayCuoiTuan);
            $d->addDay()
        ) {
            $ngayTrongTuan->push($d->copy());
        }

        $lichLamViecs = LichLamViec::with([
            'bacSi.nhanVien',
            'bacSi.chuyenKhoa',
            'bacSi.phongKham',
            'caLamViec',
            'phongKham',
            'khungGioKham.lichHen',
        ])
            ->whereBetween('ngay_lam', [
                $ngayDauTuan->toDateString(),
                $ngayCuoiTuan->toDateString(),
            ])
            ->orderBy('ngay_lam')
            ->orderBy('ma_ca')
            ->get();

        $lichTheoKhoa = $lichLamViecs->keyBy(function ($lich) {
            return $lich->ma_bs . '|'
                . Carbon::parse($lich->ngay_lam)->toDateString()
                . '|' . $lich->ma_ca;
        });

        $bacSiQuery = BacSi::with([
            'nhanVien',
            'chuyenKhoa',
            'phongKham',
        ])->orderBy('ma_bs');

        if ($request->filled('ma_bs')) {
            $bacSiQuery->where('ma_bs', $request->input('ma_bs'));
        }

        if ($request->filled('ma_ck')) {
            $bacSiQuery->whereHas('chuyenKhoa', function ($query) use ($request) {
                $query->where('ma_ck', $request->input('ma_ck'));
            });
        }

        $bacSis = $bacSiQuery->get();

        $caLamViecs = CaLamViec::orderBy('gio_bat_dau')->get();
        $phongKhams = PhongKham::orderBy('ma_phong')->get();
        $chuyenKhoas = ChuyenKhoa::orderBy('ten_ck')->get();

        return view('admin.lich-lam-viec.index', compact(
            'lichLamViecs',
            'lichTheoKhoa',
            'bacSis',
            'caLamViecs',
            'phongKhams',
            'chuyenKhoas',
            'ngayChon',
            'ngayDauTuan',
            'ngayCuoiTuan',
            'ngayTrongTuan'
        ));
    }

    private function taoLichVaKhungGio(
        string $maBs,
        string $maCa,
        string $ngayLam,
        int $soLuotDuKien
    ): LichLamViec {
        $bacSi = BacSi::where('ma_bs', $maBs)
            ->lockForUpdate()
            ->first();

        if (!$bacSi) {
            throw new \DomainException('Không tìm thấy bác sĩ đã chọn.');
        }

        $maPhong = $bacSi->ma_phong;

        if (!$maPhong) {
            throw new \DomainException(
                'Bác sĩ chưa được phân công phòng khám. Hãy phân phòng trong mục Bác sĩ và lễ tân trước.'
            );
        }

        $ca = CaLamViec::where('ma_ca', $maCa)->first();

        if (!$ca) {
            throw new \DomainException('Không tìm thấy ca làm việc.');
        }

        $batDau = Carbon::parse($ca->gio_bat_dau);
        $ketThuc = Carbon::parse($ca->gio_ket_thuc);
        $phut = (int) $ca->thoi_luong_khung;

        if ($phut <= 0 || $ketThuc->lte($batDau)) {
            throw new \DomainException(
                'Giờ bắt đầu, kết thúc hoặc thời lượng khung giờ chưa hợp lệ.'
            );
        }

        $daXepCa = LichLamViec::where('ma_bs', $maBs)
            ->whereDate('ngay_lam', $ngayLam)
            ->where('ma_ca', $maCa)
            ->exists();

        if ($daXepCa) {
            throw new \DomainException(
                'Bác sĩ đã được xếp ca này trong ngày đã chọn.'
            );
        }

        $phongDaSuDung = LichLamViec::where('ma_phong', $maPhong)
            ->whereDate('ngay_lam', $ngayLam)
            ->where('ma_ca', $maCa)
            ->exists();

        if ($phongDaSuDung) {
            throw new \DomainException(
                'Phòng ' . $maPhong . ' đã được sử dụng trong ca này.'
            );
        }

        $khungGios = [];

        for ($gio = $batDau->copy(); $gio->lt($ketThuc);) {
            $tiep = $gio->copy()->addMinutes($phut);

            if ($tiep->gt($ketThuc)) {
                $tiep = $ketThuc->copy();
            }

            $khungGios[] = [
                'gio_bat_dau' => $gio->format('H:i:s'),
                'gio_ket_thuc' => $tiep->format('H:i:s'),
            ];

            $gio = $tiep;
        }

        $soKhung = count($khungGios);

        if ($soKhung === 0) {
            throw new \DomainException(
                'Không tạo được khung giờ cho ca này.'
            );
        }

        $sucChuaToiDa = $soKhung * 10;

        if ($soLuotDuKien > $sucChuaToiDa) {
            throw new \DomainException(
                "Ca này có {$soKhung} khung giờ, mỗi khung tối đa 10 lượt nên chỉ bố trí được {$sucChuaToiDa} lượt. Hãy giảm tổng lượt hoặc điều chỉnh thời lượng khung giờ trong danh mục ca."
            );
        }

        if ($soLuotDuKien < $soKhung) {
            throw new \DomainException(
                "Tổng lượt dự kiến phải ít nhất bằng số khung giờ của ca ({$soKhung})."
            );
        }

        $lich = LichLamViec::create([
            'ma_lich' => $this->taoMa(
                LichLamViec::class,
                'ma_lich',
                'LLV'
            ),
            'ma_bs' => $maBs,
            'ma_ca' => $maCa,
            'ma_phong' => $maPhong,
            'ngay_lam' => $ngayLam,
            'so_luot_du_kien' => $soLuotDuKien,
        ]);

        $moiKhung = intdiv($soLuotDuKien, $soKhung);
        $du = $soLuotDuKien % $soKhung;

        foreach ($khungGios as $i => $khung) {
            $sucChua = $moiKhung + ($i < $du ? 1 : 0);

            if ($sucChua < 1 || $sucChua > 10) {
                throw new \DomainException(
                    'Không thể phân bổ số lượt hợp lệ cho các khung giờ.'
                );
            }

            KhungGioKham::create([
                'ma_khung_gio' => $this->taoMa(
                    KhungGioKham::class,
                    'ma_khung_gio',
                    'KGK'
                ),
                'ma_lich' => $lich->ma_lich,
                'gio_bat_dau' => $khung['gio_bat_dau'],
                'gio_ket_thuc' => $khung['gio_ket_thuc'],
                'so_luot_toi_da' => $sucChua,
            ]);
        }

        return $lich;
    }

    private function taoMa(
        string $model,
        string $cot,
        string $tienTo
    ): string {
        do {
            $ma = $tienTo . Str::upper(Str::random(12));
        } while ($model::where($cot, $ma)->exists());

        return $ma;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ma_bs' => [
                'required',
                Rule::exists((new BacSi())->getTable(), 'ma_bs'),
            ],
            'ngay_lam' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'ma_ca' => [
                'required',
                Rule::exists((new CaLamViec())->getTable(), 'ma_ca'),
            ],
            'so_luot_du_kien' => [
                'required',
                'integer',
                'min:1',
                'max:300',
            ],
        ], [
            'ngay_lam.after_or_equal' =>
                'Không thể xếp ca vào ngày trong quá khứ.',
            'so_luot_du_kien.max' =>
                'Tổng số lượt dự kiến không được vượt quá 300.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request) {
                $this->taoLichVaKhungGio(
                    $request->ma_bs,
                    $request->ma_ca,
                    Carbon::parse($request->ngay_lam)->toDateString(),
                    (int) $request->so_luot_du_kien
                );
            });
        } catch (\DomainException $e) {
            return back()
                ->withErrors(['lich_lam_viec' => $e->getMessage()])
                ->withInput();
        } catch (QueryException $e) {
            report($e);

            return back()->withErrors([
                'lich_lam_viec' =>
                    'Không thể lưu lịch. Hãy kiểm tra dữ liệu trùng hoặc khóa liên kết.',
            ])->withInput();
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'lich_lam_viec' =>
                    'Đã xảy ra lỗi khi tạo lịch làm việc.',
            ])->withInput();
        }

        return redirect()
            ->route('admin.lich-lam-viec.index', [
                'ngay' => $request->ngay_lam,
            ])
            ->with(
                'thong_bao',
                'Xếp ca làm việc và tạo khung giờ khám thành công.'
            );
    }

    public function toggle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ma_bs' => [
                'required',
                Rule::exists((new BacSi())->getTable(), 'ma_bs'),
            ],
            'ma_ca' => [
                'required',
                Rule::exists((new CaLamViec())->getTable(), 'ma_ca'),
            ],
            'ngay_lam' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'so_luot_du_kien' => [
                'nullable',
                'integer',
                'min:1',
                'max:300',
            ],
        ], [
            'ngay_lam.after_or_equal' =>
                'Không thể xếp ca vào ngày trong quá khứ.',
            'so_luot_du_kien.max' =>
                'Tổng số lượt dự kiến không được vượt quá 300.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $ketQua = DB::transaction(function () use ($request) {
                $ngay = Carbon::parse($request->ngay_lam)->toDateString();

                $lich = LichLamViec::where('ma_bs', $request->ma_bs)
                    ->where('ma_ca', $request->ma_ca)
                    ->whereDate('ngay_lam', $ngay)
                    ->lockForUpdate()
                    ->first();

                if ($lich) {
                    $coLichHen = KhungGioKham::where(
                        'ma_lich',
                        $lich->ma_lich
                    )->whereHas('lichHen')->exists();

                    if ($coLichHen) {
                        throw new \DomainException(
                            'Không thể hủy ca vì đã có lịch hẹn sử dụng khung giờ của ca này.'
                        );
                    }

                    KhungGioKham::where(
                        'ma_lich',
                        $lich->ma_lich
                    )->delete();

                    $lich->delete();

                    return 'huy';
                }

                $soLuot = (int) (
                    $request->input('so_luot_du_kien') ?: 10
                );

                $this->taoLichVaKhungGio(
                    $request->ma_bs,
                    $request->ma_ca,
                    $ngay,
                    $soLuot
                );

                return 'xep';
            });
        } catch (\DomainException $e) {
            return back()
                ->withErrors(['lich_lam_viec' => $e->getMessage()])
                ->withInput();
        } catch (QueryException $e) {
            report($e);

            return back()->withErrors([
                'lich_lam_viec' =>
                    'Không thể cập nhật ca. Hãy kiểm tra dữ liệu trùng hoặc khóa liên kết.',
            ])->withInput();
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'lich_lam_viec' =>
                    'Đã xảy ra lỗi khi cập nhật lịch làm việc.',
            ])->withInput();
        }

        return redirect()
            ->route('admin.lich-lam-viec.index', [
                'ngay' => $request->ngay_lam,
            ])
            ->with(
                'thong_bao',
                $ketQua === 'xep'
                    ? 'Xếp ca làm việc thành công.'
                    : 'Hủy ca làm việc thành công.'
            );
    }
}