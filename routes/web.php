<?php

use App\Http\Controllers\Admin\AdminTaiKhoanController;
use App\Http\Controllers\Admin\AdminChuyenKhoaController;
use App\Http\Controllers\DangKyController;
use App\Http\Controllers\DatLichController;
use App\Http\Controllers\XacNhanDatLichController;
use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\HoSoController;
use App\Http\Controllers\TrangTamController;
use App\Http\Controllers\HuyLichController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminBacSiController;
use App\Http\Controllers\Admin\AdminLichLamViecController;
use App\Http\Controllers\QuanTriCaController;
use App\Http\Controllers\ThongBaoController;

// Trang chủ phòng khám
Route::view('/', 'trang-chu')
    ->name('trang-chu');

// Trang đặt lịch khám
Route::get('/dat-lich', [DatLichController::class, 'index'])
    ->name('dat-lich');

// API lấy lịch làm việc và khung giờ
Route::get('/api/lich-lam-viec', [DatLichController::class, 'lichLamViec'])
    ->name('api.lich-lam-viec');

Route::get('/api/khung-gio', [DatLichController::class, 'khungGio'])
    ->name('api.khung-gio');

// Xác nhận đặt lịch: chỉ bệnh nhân đã đăng nhập
Route::post('/dat-lich', [XacNhanDatLichController::class, 'store'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('dat-lich.xac-nhan');

// Hồ sơ bệnh nhân
Route::get('/ho-so/them', [HoSoController::class, 'create'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('ho-so.them');

Route::post('/ho-so', [HoSoController::class, 'store'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('ho-so.luu');

Route::get('/ho-so', [HoSoController::class, 'index'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('ho-so.index');

Route::get('/ho-so/cap-nhat-thong-tin', [HoSoController::class, 'capNhatBanThan'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('ho-so.cap-nhat-thong-tin');

Route::get('/ho-so/{maBn}/sua', [HoSoController::class, 'edit'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('ho-so.sua');

Route::put('/ho-so/{maBn}', [HoSoController::class, 'update'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('ho-so.cap-nhat');

// Đăng nhập, đăng xuất
Route::get('/dang-nhap', [DangNhapController::class, 'hienThi'])
    ->name('dang-nhap');

Route::post('/dang-nhap', [DangNhapController::class, 'dangNhap'])
    ->name('dang-nhap.xu-ly');

Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat'])
    ->name('dang-xuat');

// Đăng ký tài khoản
Route::get('/dang-ky', [DangKyController::class, 'hienThi'])
    ->name('dang-ky');

Route::post('/dang-ky', [DangKyController::class, 'dangKy'])
    ->name('dang-ky.xu-ly');

// Lịch hẹn của bệnh nhân
Route::get('/lich-hen-cua-toi', [TrangTamController::class, 'lichHen'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('lich-hen');

Route::post('/lich-hen/{maLichHen}/huy', [HuyLichController::class, 'huy'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('lich-hen.huy');

// Quản lý tài khoản: chỉ Admin
Route::get('/admin/tai-khoan', [AdminTaiKhoanController::class, 'index'])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.tai-khoan.index');
 

Route::patch('/admin/tai-khoan/{maTk}/trang-thai', [
    AdminTaiKhoanController::class,
    'doiTrangThai'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.tai-khoan.doi-trang-thai');

    Route::get('/dang-nhap-nhan-vien', function () {
    return view('dang-nhap-nhan-vien');
})->name('dang-nhap-nhan-vien');


Route::get('/admin/tai-khoan/tao', [
    AdminTaiKhoanController::class,
    'create'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.tai-khoan.create');

Route::post('/admin/tai-khoan', [
    AdminTaiKhoanController::class,
    'store'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.tai-khoan.store');

    // Quản lý chuyên khoa: chỉ Admin
Route::get('/admin/chuyen-khoa', [
    AdminChuyenKhoaController::class,
    'index'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.chuyen-khoa.index');

Route::post('/admin/chuyen-khoa', [
    AdminChuyenKhoaController::class,
    'store'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.chuyen-khoa.store');

Route::put('/admin/chuyen-khoa/{maCk}', [
    AdminChuyenKhoaController::class,
    'update'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.chuyen-khoa.update');

    Route::get('/admin/bac-si', [AdminBacSiController::class, 'index'])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.bac-si.index');

Route::put('/admin/bac-si/{maBs}', [AdminBacSiController::class, 'update'])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.bac-si.update');

    Route::put('/admin/nhan-vien/{maNv}', [
    AdminBacSiController::class,
    'updateNhanVien'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.nhan-vien.update');

    
Route::get('/admin/lich-lam-viec', [
    AdminLichLamViecController::class,
    'index'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.lich-lam-viec.index');

 Route::post('/admin/lich-lam-viec', [
    AdminLichLamViecController::class,
    'store'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.lich-lam-viec.store');

    Route::post('/admin/lich-lam-viec/toggle', [
    AdminLichLamViecController::class,
    'toggle'
])
    ->middleware(['auth', 'vai_tro:admin'])
    ->name('admin.lich-lam-viec.toggle');

  // Thông báo của bệnh nhân
Route::get('/thong-bao', [ThongBaoController::class, 'index'])
    ->name('thong-bao');

// Quản trị ca làm việc và xử lý lịch hẹn
Route::prefix('quan-tri')->group(function () {
    Route::get('/ca-lam-viec', [QuanTriCaController::class, 'danhSach'])
        ->name('qt.ca');

    Route::get('/ca-lam-viec/{maLich}', [QuanTriCaController::class, 'chiTiet'])
        ->name('qt.ca.chi-tiet');

    Route::post('/lich-hen/{maLichHen}/huy', [QuanTriCaController::class, 'huy'])
        ->name('qt.lich-hen.huy');

    Route::post('/lich-hen/{maLichHen}/doi', [QuanTriCaController::class, 'doi'])
        ->name('qt.lich-hen.doi');
});