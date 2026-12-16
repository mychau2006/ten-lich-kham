<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminPhongKhamController;
use App\Http\Controllers\Admin\AdminThuocController;
use App\Http\Controllers\DangKyController;
use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\DatLichController;
use App\Http\Controllers\XacNhanDatLichController;
use App\Http\Controllers\HoSoController;
use App\Http\Controllers\TrangTamController;
use App\Http\Controllers\HuyLichController;
use App\Http\Controllers\ThongBaoController;
use App\Http\Controllers\QuanTriCaController;
use App\Http\Controllers\QuanTriLichHenController;
use App\Http\Controllers\DoiLichController;
use App\Http\Controllers\Admin\AdminThongKeController;

use App\Http\Controllers\Admin\AdminTaiKhoanController;
use App\Http\Controllers\Admin\AdminChuyenKhoaController;
use App\Http\Controllers\Admin\AdminBacSiController;
use App\Http\Controllers\Admin\AdminLichLamViecController;
use App\Http\Controllers\LeTanController;
use App\Http\Controllers\BacSiController;
use App\Http\Controllers\PhieuKhamController;
use App\Http\Controllers\LichSuKhamController;
use App\Http\Controllers\KetQuaCanLamSangController;
use App\Http\Controllers\LichSuKhamBenhNhanController;
// =====================================================
// TRANG CHỦ
// =====================================================

Route::view('/', 'trang-chu')
    ->name('trang-chu');


// =====================================================
// ĐẶT LỊCH KHÁM
// =====================================================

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


// =====================================================
// HỒ SƠ BỆNH NHÂN
// =====================================================

Route::middleware(['auth', 'vai_tro:benh_nhan'])->group(function () {

    Route::get('/ho-so/them', [HoSoController::class, 'create'])
        ->name('ho-so.them');

    Route::post('/ho-so', [HoSoController::class, 'store'])
        ->name('ho-so.luu');

    Route::get('/ho-so', [HoSoController::class, 'index'])
        ->name('ho-so.index');

    Route::get('/ho-so/cap-nhat-thong-tin', [HoSoController::class, 'capNhatBanThan'])
        ->name('ho-so.cap-nhat-thong-tin');

    Route::get('/ho-so/{maBn}/sua', [HoSoController::class, 'edit'])
        ->name('ho-so.sua');

    Route::put('/ho-so/{maBn}', [HoSoController::class, 'update'])
        ->name('ho-so.cap-nhat');

});


// =====================================================
// ĐĂNG NHẬP, ĐĂNG XUẤT
// =====================================================

Route::get('/dang-nhap', [DangNhapController::class, 'hienThi'])
    ->name('dang-nhap');

Route::post('/dang-nhap', [DangNhapController::class, 'dangNhap'])
    ->name('dang-nhap.xu-ly');

Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat'])
    ->name('dang-xuat');


// =====================================================
// ĐĂNG KÝ TÀI KHOẢN
// =====================================================

Route::get('/dang-ky', [DangKyController::class, 'hienThi'])
    ->name('dang-ky');

Route::post('/dang-ky', [DangKyController::class, 'dangKy'])
    ->name('dang-ky.xu-ly');


// =====================================================
// ĐĂNG NHẬP NHÂN VIÊN
// =====================================================

Route::get('/dang-nhap-nhan-vien', function () {
    return view('dang-nhap-nhan-vien');
})->name('dang-nhap-nhan-vien');

Route::post('/dang-nhap-nhan-vien', [DangNhapController::class, 'dangNhapNhanVien'])
    ->name('dang-nhap-nhan-vien.xu-ly');


// =====================================================
// LỊCH HẸN CỦA BỆNH NHÂN
// =====================================================

Route::middleware(['auth', 'vai_tro:benh_nhan'])->group(function () {

    Route::get('/lich-hen-cua-toi', [TrangTamController::class, 'lichHen'])
        ->name('lich-hen');

         Route::get('/lich-hen/{maLichHen}/doi', [DoiLichController::class, 'edit'])
        ->name('lich-hen.doi');

    Route::put('/lich-hen/{maLichHen}/doi', [DoiLichController::class, 'update'])
        ->name('lich-hen.doi.cap-nhat');

    Route::post('/lich-hen/{maLichHen}/huy', [HuyLichController::class, 'huy'])
        ->name('lich-hen.huy');

Route::get('/lich-su-kham', [
    LichSuKhamBenhNhanController::class,
    'index'
])->name('benh-nhan.lich-su-kham');

Route::get('/lich-su-kham/{maLichHen}', [
    LichSuKhamBenhNhanController::class,
    'show'
])->name('benh-nhan.lich-su-kham.chi-tiet');

});


// =====================================================
// THÔNG BÁO CỦA BỆNH NHÂN
// =====================================================

Route::get('/thong-bao', [ThongBaoController::class, 'index'])
    ->middleware(['auth', 'vai_tro:benh_nhan'])
    ->name('thong-bao');


// =====================================================
// QUẢN LÝ TÀI KHOẢN ADMIN
// =====================================================

Route::middleware(['auth', 'vai_tro:admin'])->group(function () {


    // QUẢN LÝ PHÒNG KHÁM
Route::get('/admin/phong-kham', [
    AdminPhongKhamController::class,
    'index'
])->name('admin.phong-kham.index');

Route::post('/admin/phong-kham', [
    AdminPhongKhamController::class,
    'store'
])->name('admin.phong-kham.store');

Route::put('/admin/phong-kham/{maPhong}', [
    AdminPhongKhamController::class,
    'update'
])->name('admin.phong-kham.update');

// QUẢN LÝ DANH MỤC THUỐC
Route::get('/admin/thuoc', [
    AdminThuocController::class,
    'index'
])->name('admin.thuoc.index');

Route::post('/admin/thuoc', [
    AdminThuocController::class,
    'store'
])->name('admin.thuoc.store');

Route::put('/admin/thuoc/{maThuoc}', [
    AdminThuocController::class,
    'update'
])->name('admin.thuoc.update');

Route::patch('/admin/thuoc/{maThuoc}/trang-thai', [
    AdminThuocController::class,
    'doiTrangThai'
])->name('admin.thuoc.doi-trang-thai');

    Route::get('/admin/tai-khoan', [AdminTaiKhoanController::class, 'index'])
        ->name('admin.tai-khoan.index');

    Route::patch('/admin/tai-khoan/{maTk}/trang-thai', [
        AdminTaiKhoanController::class,
        'doiTrangThai'
    ])->name('admin.tai-khoan.doi-trang-thai');

    Route::get('/admin/tai-khoan/tao', [
        AdminTaiKhoanController::class,
        'create'
    ])->name('admin.tai-khoan.create');

    Route::post('/admin/tai-khoan', [
        AdminTaiKhoanController::class,
        'store'
    ])->name('admin.tai-khoan.store');

    Route::get('/quan-tri/thong-ke', 
    [AdminThongKeController::class, 'index'])
    ->name('admin.thong-ke');


    // =================================================
    // QUẢN LÝ CHUYÊN KHOA
    // =================================================

    Route::get('/admin/chuyen-khoa', [
        AdminChuyenKhoaController::class,
        'index'
    ])->name('admin.chuyen-khoa.index');

    Route::post('/admin/chuyen-khoa', [
        AdminChuyenKhoaController::class,
        'store'
    ])->name('admin.chuyen-khoa.store');

    Route::put('/admin/chuyen-khoa/{maCk}', [
        AdminChuyenKhoaController::class,
        'update'
    ])->name('admin.chuyen-khoa.update');


    // =================================================
    // QUẢN LÝ BÁC SĨ VÀ NHÂN VIÊN
    // =================================================

    Route::get('/admin/bac-si', [
        AdminBacSiController::class,
        'index'
    ])->name('admin.bac-si.index');

    Route::put('/admin/bac-si/{maBs}', [
        AdminBacSiController::class,
        'update'
    ])->name('admin.bac-si.update');

    Route::put('/admin/nhan-vien/{maNv}', [
        AdminBacSiController::class,
        'updateNhanVien'
    ])->name('admin.nhan-vien.update');


    // =================================================
    // QUẢN LÝ LỊCH LÀM VIỆC
    // =================================================

    Route::get('/admin/lich-lam-viec', [
        AdminLichLamViecController::class,
        'index'
    ])->name('admin.lich-lam-viec.index');

    Route::post('/admin/lich-lam-viec', [
        AdminLichLamViecController::class,
        'store'
    ])->name('admin.lich-lam-viec.store');

    Route::post('/admin/lich-lam-viec/toggle', [
        AdminLichLamViecController::class,
        'toggle'
    ])->name('admin.lich-lam-viec.toggle');

});


// =====================================================
// QUẢN TRỊ CA LÀM VIỆC VÀ QUẢN LÝ LỊCH HẸN
// =====================================================

Route::prefix('quan-tri')
    ->middleware(['auth', 'vai_tro:admin'])
    ->group(function () {

        // Danh sách ca làm việc
        Route::get('/ca-lam-viec', [
            QuanTriCaController::class,
            'danhSach'
        ])->name('qt.ca');

        // Chi tiết ca làm việc
        Route::get('/ca-lam-viec/{maLich}', [
            QuanTriCaController::class,
            'chiTiet'
        ])->name('qt.ca.chi-tiet');


        // Hủy lịch hẹn trong quá trình quản trị ca
        Route::post('/lich-hen/{maLichHen}/huy', [
            QuanTriCaController::class,
            'huy'
        ])->name('qt.lich-hen.huy');

        // Đổi lịch hẹn trong quá trình quản trị ca
        Route::post('/lich-hen/{maLichHen}/doi', [
            QuanTriCaController::class,
            'doi'
        ])->name('qt.lich-hen.doi');


        // Danh sách quản lý lịch hẹn
        Route::get('/lich-hen', [
            QuanTriLichHenController::class,
            'danhSach'
        ])->name('qt.lich-hen.ds');

        // Chi tiết lịch hẹn
        Route::get('/lich-hen/{maLichHen}', [
            QuanTriLichHenController::class,
            'chiTiet'
        ])->name('qt.lich-hen.ct');

    });


// =====================================================
// GIAO DIỆN LỄ TÂN
// =====================================================

Route::middleware(['auth', 'vai_tro:le_tan'])->group(function () {

    // Trang tổng quan lễ tân
    Route::get('/le-tan', [LeTanController::class, 'tongQuan'])
        ->name('le-tan.tong-quan');

    // Danh sách hàng đợi khám
    Route::get('/le-tan/hang-doi', [LeTanController::class, 'hangDoi'])
        ->name('le-tan.hang-doi');

    // Xác nhận bệnh nhân đã đến
    Route::post(
        '/le-tan/hang-doi/{maLichHen}/xac-nhan-den',
        [LeTanController::class, 'xacNhanDen']
    )->name('le-tan.xac-nhan-den');

    // FR13: Đánh dấu bệnh nhân vắng mặt
    Route::post(
        '/le-tan/hang-doi/{maLichHen}/vang-mat',
        [LeTanController::class, 'danhDauVangMat']
    )->name('le-tan.vang-mat');

    // Đánh dấu hoặc bỏ ưu tiên cho lịch hẹn
    Route::post(
        '/le-tan/hang-doi/{maLichHen}/doi-uu-tien',
        [LeTanController::class, 'doiUuTien']
    )->name('le-tan.doi-uu-tien');

    // FR14: Đặt lịch khám hộ tại quầy
Route::get(
    '/le-tan/dat-lich',
    [LeTanController::class, 'datLichTaiQuay']
)->name('le-tan.dat-lich');

Route::post(
    '/le-tan/dat-lich',
    [LeTanController::class, 'luuDatLichTaiQuay']
)->name('le-tan.dat-lich.luu');

Route::post(
    '/le-tan/dat-lich/benh-nhan-moi',
    [LeTanController::class, 'taoBenhNhanTaiQuay']
)->name('le-tan.dat-lich.benh-nhan-moi');

});

// =====================================================
// GIAO DIỆN BÁC SĨ
// =====================================================

Route::middleware(['auth', 'vai_tro:bac_si'])->group(function () {

    // Trang tổng quan bác sĩ
    Route::get('/bac-si', [
        BacSiController::class,
        'tongQuan'
    ])->name('bac-si.tong-quan');

    // FR16: Xem lịch làm việc cá nhân
    Route::get('/bac-si/lich-lam-viec', [
        BacSiController::class,
        'lichLamViec'
    ])->name('bac-si.lich-lam-viec');

// FR17: Danh sách chờ khám
Route::get('/bac-si/danh-sach-cho', [
    BacSiController::class,
    'danhSachCho'
])->name('bac-si.danh-sach-cho');

// FR17: Gọi bệnh nhân tiếp theo
Route::post('/bac-si/goi-benh-nhan-tiep-theo', [
    BacSiController::class,
    'goiBenhNhanTiepTheo'
])->name('bac-si.goi-benh-nhan-tiep-theo');

// Lập phiếu khám
Route::get('/bac-si/phieu-kham/{maLichHen}', [
    PhieuKhamController::class,
    'create'
])->name('bac-si.phieu-kham.create');

// Lưu phiếu khám
Route::post('/bac-si/phieu-kham/{maLichHen}', [
    PhieuKhamController::class,
    'store'
])->name('bac-si.phieu-kham.store');

// Chi tiết phiếu khám
Route::get('/bac-si/phieu-kham/chi-tiet/{maPhieu}', [
    PhieuKhamController::class,
    'show'
])->name('bac-si.phieu-kham.show');

// FR18: Tra cứu lịch sử khám cũ
Route::get('/bac-si/lich-su-kham/{maLichHen}', [
    LichSuKhamController::class,
    'index'
])->name('bac-si.lich-su-kham');

// FR21: Thêm kết quả cận lâm sàng
Route::post('/bac-si/phieu-kham/{maPhieu}/ket-qua-can-lam-sang', [
    KetQuaCanLamSangController::class,
    'store'
])->name('bac-si.ket-qua-can-lam-sang.store');

});