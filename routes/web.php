<?php

use App\Http\Controllers\DangKyController;
use App\Http\Controllers\DatLichController;
use App\Http\Controllers\XacNhanDatLichController;
use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\HoSoController;
use App\Http\Controllers\TrangTamController;
use App\Http\Controllers\HuyLichController;
use Illuminate\Support\Facades\Route;

// Trang đặt lịch và xem lịch làm việc
Route::get('/', [DatLichController::class, 'index'])
    ->name('dat-lich');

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
