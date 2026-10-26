<?php

use App\Http\Controllers\Admin\AdminBacSiController;
use App\Http\Controllers\Admin\AdminChuyenKhoaController;
use App\Http\Controllers\Admin\AdminLichLamViecController;
use App\Http\Controllers\Admin\AdminTaiKhoanController;
use App\Http\Controllers\DangKyController;
use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\DatLichController;
use App\Http\Controllers\HoSoController;
use App\Http\Controllers\HuyLichController;
use App\Http\Controllers\QuanTriCaController;
use App\Http\Controllers\ThongBaoController;
use App\Http\Controllers\TrangTamController;
use App\Http\Controllers\XacNhanDatLichController;
use Illuminate\Support\Facades\Route;

// Trang chủ
Route::view('/trang-chu', 'trang-chu')->name('trang-chu');

// Trang đặt lịch
Route::get('/', [DatLichController::class, 'index'])->name('dat-lich');

// Auth
Route::get('/dang-nhap', [DangNhapController::class, 'hienThi'])->name('dang-nhap');
Route::post('/dang-nhap', [DangNhapController::class, 'dangNhap'])->name('dang-nhap.xu-ly');
Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat'])->name('dang-xuat');

Route::get('/dang-ky', [DangKyController::class, 'hienThi'])->name('dang-ky');
Route::post('/dang-ky', [DangKyController::class, 'dangKy'])->name('dang-ky.xu-ly');

// Auth-required routes
Route::middleware(['auth'])->group(function () {
    Route::get('/thong-bao', [ThongBaoController::class, 'index'])->name('thong-bao');

    Route::get('/api/lich-lam-viec', [DatLichController::class, 'lichLamViec'])->name('api.lich-lam-viec');
    Route::get('/api/khung-gio', [DatLichController::class, 'khungGio'])->name('api.khung-gio');
});

// Bệnh nhân
Route::middleware(['auth', 'vai_tro:benh_nhan'])->group(function () {
    Route::get('/dat-lich', [DatLichController::class, 'index'])->name('dat-lich');

    Route::post('/dat-lich/xac-nhan', [XacNhanDatLichController::class, 'store'])->name('dat-lich.xac-nhan');

    Route::get('/ho-so', [HoSoController::class, 'index'])->name('ho-so.index');
    Route::get('/ho-so/them', [HoSoController::class, 'create'])->name('ho-so.them');
    Route::post('/ho-so', [HoSoController::class, 'store'])->name('ho-so.luu');
    Route::get('/ho-so/cap-nhat-thong-tin', [HoSoController::class, 'capNhatBanThan'])->name('ho-so.cap-nhat-thong-tin');
    Route::get('/ho-so/{maBn}/sua', [HoSoController::class, 'edit'])->name('ho-so.sua');
    Route::put('/ho-so/{maBn}', [HoSoController::class, 'update'])->name('ho-so.cap-nhat');

    Route::get('/lich-hen-cua-toi', [TrangTamController::class, 'lichHen'])->name('lich-hen');
    Route::post('/lich-hen/{maLichHen}/huy', [HuyLichController::class, 'huy'])->name('lich-hen.huy');
});

// Admin
Route::middleware(['auth', 'vai_tro:admin'])->group(function () {
    Route::get('/admin/tai-khoan', [AdminTaiKhoanController::class, 'index'])->name('admin.tai-khoan.index');
    Route::get('/admin/tai-khoan/tao', [AdminTaiKhoanController::class, 'create'])->name('admin.tai-khoan.create');
    Route::post('/admin/tai-khoan', [AdminTaiKhoanController::class, 'store'])->name('admin.tai-khoan.store');
    Route::patch('/admin/tai-khoan/{maTk}/trang-thai', [AdminTaiKhoanController::class, 'doiTrangThai'])->name('admin.tai-khoan.doi-trang-thai');

    Route::get('/admin/chuyen-khoa', [AdminChuyenKhoaController::class, 'index'])->name('admin.chuyen-khoa.index');
    Route::post('/admin/chuyen-khoa', [AdminChuyenKhoaController::class, 'store'])->name('admin.chuyen-khoa.store');
    Route::put('/admin/chuyen-khoa/{maCk}', [AdminChuyenKhoaController::class, 'update'])->name('admin.chuyen-khoa.update');

    Route::get('/admin/bac-si', [AdminBacSiController::class, 'index'])->name('admin.bac-si.index');
    Route::put('/admin/bac-si/{maBs}', [AdminBacSiController::class, 'update'])->name('admin.bac-si.update');

    Route::get('/admin/lich-lam-viec', [AdminLichLamViecController::class, 'index'])->name('admin.lich-lam-viec.index');
    Route::post('/admin/lich-lam-viec', [AdminLichLamViecController::class, 'store'])->name('admin.lich-lam-viec.store');
    Route::post('/admin/lich-lam-viec/toggle', [AdminLichLamViecController::class, 'toggle'])->name('admin.lich-lam-viec.toggle');
});

Route::prefix('quan-tri')->group(function () {
    Route::get('/ca-lam-viec', [QuanTriCaController::class, 'danhSach'])->name('qt.ca');
    Route::get('/ca-lam-viec/{maLich}', [QuanTriCaController::class, 'chiTiet'])->name('qt.ca.chi-tiet');
    Route::post('/lich-hen/{maLichHen}/huy', [QuanTriCaController::class, 'huy'])->name('qt.lich-hen.huy');
    Route::post('/lich-hen/{maLichHen}/doi', [QuanTriCaController::class, 'doi'])->name('qt.lich-hen.doi');
});

Route::fallback(function () {
    return redirect()->route('dat-lich');
});