@extends('layouts.app')

@section('tieu-de', 'Hàng đợi khám - Phòng khám đa khoa')

{{-- Trang rộng hết màn hình (cần sửa layouts/app.blade.php, xem hướng dẫn kèm theo) --}}
@section('rong', '1')

@section('noi-dung')
@php
    $tenNhomUuTien = [
        'cap_cuu'                  => 'Cấp cứu',
        'tre_duoi_6_tuoi'          => 'Trẻ em dưới 6 tuổi',
        'phu_nu_co_thai'           => 'Phụ nữ có thai',
        'khuyet_tat_dac_biet_nang' => 'Người khuyết tật đặc biệt nặng',
        'khuyet_tat_nang'          => 'Người khuyết tật nặng',
        'tu_75_tuoi'               => 'Người từ đủ 75 tuổi trở lên',
        'nguoi_co_cong'            => 'Người có công với cách mạng',
    ];

    $soDaTiepNhan = $ds->whereIn('trang_thai', ['cho_kham', 'dang_kham'])->count();
    $soChuaDen    = $ds->where('trang_thai', 'da_dat')->count();

    // Nút sang danh sách vắng mặt chỉ hiện khi route đã được khai báo
    $coTrangVangMat = \Illuminate\Support\Facades\Route::has('le-tan.danh-sach-vang-mat');
@endphp

<div class="hang-doi-page">

    {{-- Tiêu đề trang --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-tieu-de">
                <i class="bi bi-people-fill fs-4"></i>
            </span>
            <div>
                <h2 class="fw-bold mb-0 h3">Hàng đợi khám</h2>
                <div class="text-secondary">
                    <i class="bi bi-calendar3 me-1"></i>
                    Ngày khám: <strong>{{ \Carbon\Carbon::parse($ngayHomNay)->format('d/m/Y') }}</strong>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if ($coTrangVangMat)
                <a href="{{ route('le-tan.danh-sach-vang-mat') }}" class="btn btn-outline-danger rounded-3 px-3">
                    <i class="bi bi-person-x me-1"></i>Bệnh nhân vắng mặt
                    @isset($soVangMat)
                        <span class="badge rounded-pill text-bg-danger ms-1">{{ $soVangMat }}</span>
                    @endisset
                </a>
            @endif
            <a href="{{ route('le-tan.tong-quan') }}" class="btn btn-outline-primary rounded-3 px-3">
                <i class="bi bi-arrow-left me-1"></i>Về trang tổng quan
            </a>
        </div>
    </div>

    {{-- Thông báo --}}
    @if (session('thong_bao') && ! session('vang_mat'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('thong_bao') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    @if (session('loi'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('loi') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    {{-- Thẻ thống kê --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="the-thong-ke">
                <span class="the-thong-ke-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-calendar-check fs-4"></i>
                </span>
                <div>
                    <div class="text-secondary small">Tổng lịch hẹn</div>
                    <div class="fs-3 fw-bold lh-1">{{ $ds->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="the-thong-ke">
                <span class="the-thong-ke-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-person-check fs-4"></i>
                </span>
                <div>
                    <div class="text-secondary small">Đã tiếp nhận</div>
                    <div class="fs-3 fw-bold lh-1">{{ $soDaTiepNhan }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="the-thong-ke">
                <span class="the-thong-ke-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </span>
                <div>
                    <div class="text-secondary small">Chưa đến</div>
                    <div class="fs-3 fw-bold lh-1">{{ $soChuaDen }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Danh sách --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-list-ul text-primary me-2"></i>Danh sách bệnh nhân
                </h5>
                <span class="badge rounded-pill text-bg-primary px-3 py-2" id="nhanTongLich">
                    {{ $ds->count() }} lịch hẹn
                </span>
            </div>

            {{-- Tìm kiếm --}}
            <div class="row g-2 mt-2">
                <div class="col-12 col-lg">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search text-primary"></i>
                        </span>
                        <input
                            type="search"
                            id="timKiemBenhNhan"
                            class="form-control bg-light border-start-0"
                            placeholder="Tìm theo họ tên hoặc số điện thoại..."
                            autocomplete="off"
                            aria-label="Tìm bệnh nhân theo họ tên hoặc số điện thoại"
                        >
                    </div>
                </div>
                <div class="col-12 col-lg-auto">
                    <button type="button" id="xoaTimKiem" class="btn btn-light border w-100" disabled>
                        <i class="bi bi-x-circle me-1"></i>Xóa tìm kiếm
                    </button>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <small class="text-secondary" id="thongTinTimKiem" aria-live="polite">
                    Đang hiển thị {{ $ds->count() }} lịch hẹn.
                </small>
                <small class="text-danger">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Lịch hẹn chưa được xác nhận đến sau 30 phút kể từ giờ hẹn sẽ được đánh dấu đỏ để lễ tân kiểm tra.
                </small>
            </div>
        </div>

        <div class="card-body p-0">
            @if ($ds->isEmpty())
                <div class="text-center py-5 px-3">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width:76px;height:76px;">
                        <i class="bi bi-calendar-x text-secondary fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Chưa có lịch hẹn trong ngày</h5>
                    <p class="text-secondary mb-0">Hiện chưa có bệnh nhân nào trong hàng đợi khám hôm nay.</p>
                </div>
            @else
                <div class="khung-bang-hang-doi">
                    <table class="table table-hover align-middle mb-0 bang-hang-doi" id="bangHangDoi">
                        <colgroup>
                            <col style="width:20%">
                            <col style="width:9%">
                            <col style="width:20%">
                            <col style="width:12%">
                            <col style="width:13%">
                            <col style="width:10%">
                            <col style="width:16%">
                        </colgroup>

                        <thead>
                            <tr>
                                <th>Bệnh nhân</th>
                                <th>Giờ hẹn</th>
                                <th>Bác sĩ phụ trách</th>
                                <th>Phòng</th>
                                <th>Trạng thái</th>
                                <th>Giờ đến</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($ds as $lh)
                                @php
                                    $gioHen = \Carbon\Carbon::parse(
                                        $lh->ngay_lam . ' ' . $lh->gio_bat_dau,
                                        'Asia/Ho_Chi_Minh'
                                    );

                                    $quaGio =
                                        $lh->trang_thai === 'da_dat'
                                        && $lh->thoi_diem_check_in === null
                                        && now('Asia/Ho_Chi_Minh')->greaterThan($gioHen->copy()->addMinutes(30));
                                @endphp

                                <tr class="dong-benh-nhan {{ $quaGio ? 'benh-nhan-qua-gio' : '' }}">
                                    {{-- 1. Bệnh nhân --}}
                                    <td>
                                        <div class="ten-benh-nhan fw-semibold">{{ $lh->ten_bn }}</div>
                                        <div class="so-dien-thoai small text-secondary">
                                            <i class="bi bi-telephone me-1"></i>{{ $lh->so_dien_thoai }}
                                        </div>
                                    </td>

                                    {{-- 2. Giờ hẹn --}}
                                    <td>
                                        <div class="fw-bold">{{ substr((string) $lh->gio_bat_dau, 0, 5) }}</div>
                                        <div class="small text-secondary">– {{ substr((string) $lh->gio_ket_thuc, 0, 5) }}</div>
                                    </td>

                                    {{-- 3. Bác sĩ phụ trách --}}
                                    <td>
                                        <div class="fw-semibold">{{ $lh->ten_bs }}</div>
                                        <div class="small text-secondary">{{ $lh->ten_ck }}</div>
                                    </td>

                                    {{-- 4. Phòng --}}
                                    <td class="cot-phong">{{ $lh->ten_phong ?? 'Chưa phân phòng' }}</td>

                                    {{-- 5. Trạng thái (kèm nhãn ưu tiên) --}}
                                    <td>
                                        @switch($lh->trang_thai)
                                            @case('da_dat')
                                                <span class="nhan-trang-thai tt-da-dat">Đã đặt</span>
                                                @break
                                            @case('cho_kham')
                                                <span class="nhan-trang-thai tt-cho-kham">Chờ khám</span>
                                                @break
                                            @case('dang_kham')
                                                <span class="nhan-trang-thai tt-dang-kham">Đang khám</span>
                                                @break
                                            @default
                                                <span class="nhan-trang-thai tt-khac">{{ $lh->trang_thai }}</span>
                                        @endswitch

                                        @if ($lh->uu_tien)
                                            <div class="mt-1">
                                                <span class="badge rounded-pill text-bg-danger">
                                                    <i class="bi bi-star-fill me-1"></i>Ưu tiên
                                                </span>
                                            </div>
                                            <div class="small text-secondary mt-1">
                                                {{ $tenNhomUuTien[$lh->ly_do_uu_tien ?? ''] ?? 'Chưa có lý do ưu tiên' }}
                                            </div>
                                        @endif

                                        @if ($quaGio)
                                            <div class="small text-danger fw-bold mt-1">
                                                <i class="bi bi-exclamation-triangle-fill me-1"></i>Đã quá giờ hẹn
                                            </div>
                                        @endif
                                    </td>

                                    {{-- 6. Giờ đến --}}
                                    <td class="cot-gio-den">
                                        @if ($lh->thoi_diem_check_in)
                                            <span class="text-success fw-semibold">
                                                <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($lh->thoi_diem_check_in)->format('H:i') }}
                                            </span>
                                        @else
                                            <span class="text-secondary small">Chưa đến</span>
                                        @endif
                                    </td>

                                    {{-- 7. Thao tác --}}
                                    <td class="cot-thao-tac">
                                        <div class="d-flex flex-column gap-2">
                                            @if ($lh->trang_thai === 'da_dat')
                                                <button
                                                    type="button"
                                                    class="btn btn-success btn-sm rounded-3"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalXacNhanDen"
                                                    data-url="{{ route('le-tan.xac-nhan-den', $lh->ma_lich_hen) }}"
                                                    data-ten="{{ $lh->ten_bn }}"
                                                >
                                                    <i class="bi bi-person-check me-1"></i>Xác nhận đã đến
                                                </button>

                                                @if ($quaGio)
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-danger btn-sm rounded-3"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalVangMat"
                                                        data-url="{{ route('le-tan.vang-mat', $lh->ma_lich_hen) }}"
                                                        data-ten="{{ $lh->ten_bn }}"
                                                    >
                                                        <i class="bi bi-person-x me-1"></i>Vắng mặt
                                                    </button>
                                                @endif

                                            @elseif ($lh->trang_thai === 'cho_kham')
                                                <div class="text-success small fw-semibold text-center">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Đã tiếp nhận
                                                </div>

                                                @if ($lh->uu_tien)
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-danger btn-sm rounded-3"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalXacNhanBoUuTien"
                                                        data-url="{{ route('le-tan.doi-uu-tien', $lh->ma_lich_hen) }}"
                                                        data-ten="{{ $lh->ten_bn }}"
                                                    >
                                                        <i class="bi bi-star-fill me-1"></i>Bỏ ưu tiên
                                                    </button>
                                                @else
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-danger btn-sm rounded-3"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalDatUuTien"
                                                        data-url="{{ route('le-tan.doi-uu-tien', $lh->ma_lich_hen) }}"
                                                        data-ten="{{ $lh->ten_bn }}"
                                                    >
                                                        <i class="bi bi-star me-1"></i>Ưu tiên
                                                    </button>
                                                @endif

                                            @elseif ($lh->trang_thai === 'dang_kham')
                                                <div class="text-info small fw-semibold text-center">
                                                    <i class="bi bi-activity me-1"></i>Bác sĩ đang khám
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div id="khongTimThay" class="text-center py-5 px-3 d-none">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width:72px;height:72px;">
                        <i class="bi bi-search text-secondary fs-2"></i>
                    </div>
                    <h6 class="fw-bold">Không tìm thấy bệnh nhân phù hợp</h6>
                    <p class="text-secondary mb-3">Không có bệnh nhân nào khớp với họ tên hoặc số điện thoại vừa nhập.</p>
                    <button type="button" class="btn btn-outline-primary rounded-3" id="xoaTimKiemKhongKetQua">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Hiển thị lại toàn bộ danh sách
                    </button>
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex align-items-start gap-2 text-secondary small mt-3">
        <i class="bi bi-info-circle mt-1"></i>
        <div>
            Danh sách gồm các lịch hẹn trong ngày ở trạng thái Đã đặt, Chờ khám và Đang khám.
            Giờ đến được ghi nhận khi lễ tân bấm "Xác nhận đã đến".
            Lịch hẹn chưa được xác nhận đến sau 30 phút kể từ giờ hẹn sẽ được đưa lên đầu danh sách và đánh dấu đỏ để lễ tân kiểm tra.
            Ô tìm kiếm chỉ lọc danh sách đang hiển thị, không làm thay đổi dữ liệu.
        </div>
    </div>
</div>

{{-- Modal: xác nhận đã đến --}}
<div class="modal fade" id="modalXacNhanDen" tabindex="-1" aria-labelledby="modalXacNhanDenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formXacNhanDen" method="POST">
                @csrf
                <div class="modal-body text-center p-4 p-md-5">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width:76px;height:76px;">
                        <i class="bi bi-person-check-fill text-success" style="font-size:2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" id="modalXacNhanDenLabel">Xác nhận bệnh nhân đã đến?</h5>
                    <p class="text-secondary mb-3">Chỉ xác nhận sau khi bệnh nhân đã có mặt tại phòng khám.</p>
                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div class="text-secondary small mb-1">Bệnh nhân</div>
                        <div class="fw-semibold" id="tenBenhNhanXacNhan">—</div>
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-success rounded-3 px-4">
                            <i class="bi bi-check-circle me-1"></i>Xác nhận đã đến
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: xác nhận vắng mặt --}}
<div class="modal fade" id="modalVangMat" tabindex="-1" aria-labelledby="modalVangMatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formVangMat" method="POST">
                @csrf
                <div class="modal-body text-center p-4 p-md-5">
                    <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width:76px;height:76px;">
                        <i class="bi bi-person-x-fill text-danger" style="font-size:2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" id="modalVangMatLabel">Xác nhận bệnh nhân vắng mặt?</h5>
                    <p class="text-secondary mb-3">Lịch hẹn sẽ được ghi nhận là bệnh nhân không đến khám.</p>
                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div class="text-secondary small mb-1">Bệnh nhân</div>
                        <div class="fw-semibold" id="tenBenhNhanVangMat">—</div>
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-danger rounded-3 px-4">
                            <i class="bi bi-person-x me-1"></i>Xác nhận vắng mặt
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: thông báo đã ghi nhận vắng mặt (hiện sau khi xác nhận thành công) --}}
<div class="modal fade" id="modalDaVangMat" tabindex="-1" aria-labelledby="modalDaVangMatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width:76px;height:76px;">
                    <i class="bi bi-person-x-fill text-warning" style="font-size:2.5rem;"></i>
                </div>
                <h5 class="fw-bold mb-2" id="modalDaVangMatLabel">Đã ghi nhận vắng mặt</h5>
                <p class="text-secondary mb-3">
                    Lịch hẹn đã được chuyển khỏi hàng đợi và lưu vào danh sách bệnh nhân vắng mặt.
                </p>
                <div class="bg-light rounded-3 p-3 mb-4">
                    <div class="text-secondary small mb-1">Bệnh nhân</div>
                    <div class="fw-semibold">{{ session('vang_mat') }}</div>
                </div>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Đóng</button>
                    @if ($coTrangVangMat)
                        <a href="{{ route('le-tan.danh-sach-vang-mat') }}" class="btn btn-outline-danger rounded-3 px-4">
                            <i class="bi bi-list-ul me-1"></i>Xem danh sách vắng mặt
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: đặt ưu tiên --}}
<div class="modal fade" id="modalDatUuTien" tabindex="-1" aria-labelledby="modalDatUuTienLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formDatUuTien" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalDatUuTienLabel">
                            <i class="bi bi-star-fill text-danger me-2"></i>Đặt ưu tiên khám
                        </h5>
                        <div class="text-secondary small mt-1">
                            Bệnh nhân: <strong id="tenBenhNhanDatUuTien">—</strong>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>

                <div class="modal-body p-4">
                    <p class="text-secondary mb-3">Chọn nhóm ưu tiên phù hợp với tình trạng thực tế của bệnh nhân.</p>

                    <div class="form-check border rounded-3 p-3 mb-2">
                        <input class="form-check-input ms-0 me-2" type="radio" name="ly_do_uu_tien" id="uuTienCapCuu" value="cap_cuu" required>
                        <label class="form-check-label fw-semibold" for="uuTienCapCuu">
                            <i class="bi bi-heart-pulse text-danger me-1"></i>Người bệnh trong tình trạng cấp cứu
                        </label>
                        <div class="small text-danger mt-1 ms-4">
                            Trường hợp cấp cứu cần được xử trí kịp thời, không chờ theo thứ tự hàng đợi.
                        </div>
                    </div>

                    <div class="form-check border rounded-3 p-3 mb-2">
                        <input class="form-check-input ms-0 me-2" type="radio" name="ly_do_uu_tien" id="uuTienTreEm" value="tre_duoi_6_tuoi" required>
                        <label class="form-check-label" for="uuTienTreEm">Trẻ em dưới 6 tuổi</label>
                    </div>

                    <div class="form-check border rounded-3 p-3 mb-2">
                        <input class="form-check-input ms-0 me-2" type="radio" name="ly_do_uu_tien" id="uuTienPhuNuCoThai" value="phu_nu_co_thai" required>
                        <label class="form-check-label" for="uuTienPhuNuCoThai">Phụ nữ có thai</label>
                    </div>

                    <div class="form-check border rounded-3 p-3 mb-2">
                        <input class="form-check-input ms-0 me-2" type="radio" name="ly_do_uu_tien" id="uuTienKhuyetTatDacBietNang" value="khuyet_tat_dac_biet_nang" required>
                        <label class="form-check-label" for="uuTienKhuyetTatDacBietNang">Người khuyết tật đặc biệt nặng</label>
                    </div>

                    <div class="form-check border rounded-3 p-3 mb-2">
                        <input class="form-check-input ms-0 me-2" type="radio" name="ly_do_uu_tien" id="uuTienKhuyetTatNang" value="khuyet_tat_nang" required>
                        <label class="form-check-label" for="uuTienKhuyetTatNang">Người khuyết tật nặng</label>
                    </div>

                    <div class="form-check border rounded-3 p-3 mb-2">
                        <input class="form-check-input ms-0 me-2" type="radio" name="ly_do_uu_tien" id="uuTienTu75" value="tu_75_tuoi" required>
                        <label class="form-check-label" for="uuTienTu75">Người từ đủ 75 tuổi trở lên</label>
                    </div>

                    <div class="form-check border rounded-3 p-3">
                        <input class="form-check-input ms-0 me-2" type="radio" name="ly_do_uu_tien" id="uuTienNguoiCoCong" value="nguoi_co_cong" required>
                        <label class="form-check-label" for="uuTienNguoiCoCong">Người có công với cách mạng</label>
                    </div>
                </div>

                <div class="modal-footer border-top bg-white d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Hủy
                    </button>
                    <button type="submit" class="btn btn-danger rounded-3 px-4">
                        <i class="bi bi-check-circle me-1"></i>Xác nhận đặt ưu tiên
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: bỏ ưu tiên --}}
<div class="modal fade" id="modalXacNhanBoUuTien" tabindex="-1" aria-labelledby="modalXacNhanBoUuTienLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formBoUuTien" method="POST">
                @csrf
                <div class="modal-body text-center p-4 p-md-5">
                    <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width:76px;height:76px;">
                        <i class="bi bi-star text-danger" style="font-size:2.3rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" id="modalXacNhanBoUuTienLabel">Bỏ ưu tiên?</h5>
                    <p class="text-secondary mb-3">Bạn có chắc muốn bỏ trạng thái ưu tiên của bệnh nhân này không?</p>
                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div class="text-secondary small mb-1">Bệnh nhân</div>
                        <div class="fw-semibold" id="tenBenhNhanBoUuTien">—</div>
                        <div class="small text-secondary mt-1">Lý do ưu tiên sẽ được xóa khỏi lịch hẹn.</div>
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-danger rounded-3 px-4">
                            <i class="bi bi-star me-1"></i>Bỏ ưu tiên
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<style>
    .hang-doi-page {
        width: 100%;
        max-width: none;
        padding: 8px 0;
        box-sizing: border-box;
    }

    /* Tiêu đề và thẻ thống kê */
    .icon-tieu-de {
        width: 48px;
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: rgba(13, 110, 253, .1);
        color: #0d6efd;
    }

    .the-thong-ke {
        display: flex;
        align-items: center;
        gap: 14px;
        height: 100%;
        padding: 14px 16px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .08);
    }

    .the-thong-ke-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }

    /* Bảng vừa khung, không cuộn ngang trên màn hình máy tính */
    .khung-bang-hang-doi {
        width: 100%;
    }

    .bang-hang-doi {
        width: 100%;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
    }

    .bang-hang-doi thead th {
        background: #f1f5f9;
        color: #334155;
        font-size: .85rem;
        font-weight: 700;
        padding: 12px .75rem;
        vertical-align: middle;
        border-bottom: 1px solid #dbe2ea;
    }

    .bang-hang-doi tbody td {
        padding: .75rem;
        vertical-align: middle;
        word-break: break-word;
        border-bottom: 1px solid #e9eef5;
    }

    .bang-hang-doi tbody tr:last-child td {
        border-bottom: 0;
    }

    .bang-hang-doi tbody tr:hover > td {
        background-color: #f8fbff;
    }

    .bang-hang-doi .cot-thao-tac .btn {
        width: 100%;
        white-space: normal;
        line-height: 1.35;
        padding: 6px 8px;
    }

    /* Căn chữ: tiêu đề và nội dung cùng lề trái, cùng chiều cao dòng */
    .bang-hang-doi th,
    .bang-hang-doi td {
        text-align: left;
        line-height: 1.4;
    }

    .bang-hang-doi th.text-center,
    .bang-hang-doi td.cot-thao-tac {
        text-align: center;
    }

    .bang-hang-doi td,
    .bang-hang-doi .nhan-trang-thai {
        font-variant-numeric: tabular-nums;
    }

    .bang-hang-doi .cot-phong,
    .bang-hang-doi .cot-gio-den {
        font-weight: 600;
    }

    /* Cụm nút cùng bề rộng và nằm giữa cột, thẳng với tiêu đề "Thao tác" */
    .bang-hang-doi .cot-thao-tac > div {
        max-width: 170px;
        margin: 0 auto;
    }

    /* Nhãn trạng thái */
    .nhan-trang-thai {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: .8rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .nhan-trang-thai::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .tt-da-dat    { background: #e7f1ff; color: #0a58ca; }
    .tt-cho-kham  { background: #fff3cd; color: #946200; }
    .tt-dang-kham { background: #cff4fc; color: #087990; }
    .tt-khac      { background: #e9ecef; color: #495057; }

    /* Lịch hẹn quá giờ, chưa xác nhận đến */
    .bang-hang-doi tbody tr.benh-nhan-qua-gio > td {
        background-color: #fff4f2;
    }

    .bang-hang-doi tbody tr.benh-nhan-qua-gio > td:first-child {
        border-left: 4px solid #dc3545;
    }

    .bang-hang-doi tbody tr.benh-nhan-qua-gio:hover > td {
        background-color: #ffe9e5;
    }

    /* Màn hình nhỏ: cho phép cuộn ngang thay vì ép bảng */
    @media (max-width: 991.98px) {
        .khung-bang-hang-doi {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .bang-hang-doi {
            min-width: 920px;
        }
    }

    /* Modal đặt ưu tiên: header và footer cố định, phần giữa cuộn */
    #modalDatUuTien .modal-content {
        max-height: calc(100vh - 1rem);
        overflow: hidden;
    }

    #modalDatUuTien #formDatUuTien {
        display: flex;
        flex-direction: column;
        min-height: 0;
        max-height: calc(100vh - 1rem);
    }

    #modalDatUuTien .modal-header,
    #modalDatUuTien .modal-footer {
        flex: 0 0 auto;
        background: #fff;
    }

    #modalDatUuTien .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    @media (max-height: 600px) {
        #modalDatUuTien .modal-header { padding: .65rem 1rem; }
        #modalDatUuTien .modal-body   { padding: .75rem 1rem !important; }
        #modalDatUuTien .modal-footer { padding: .5rem 1rem; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const oTimKiem = document.getElementById('timKiemBenhNhan');
    const nutXoa = document.getElementById('xoaTimKiem');
    const nutXoaKhongKetQua = document.getElementById('xoaTimKiemKhongKetQua');
    const bang = document.getElementById('bangHangDoi');
    const tbody = bang ? bang.querySelector('tbody') : null;
    const khongTimThay = document.getElementById('khongTimThay');
    const thongTin = document.getElementById('thongTinTimKiem');
    const nhanTongLich = document.getElementById('nhanTongLich');

    function chuanHoaChuoi(chuoi) {
        return (chuoi || '')
            .toLocaleLowerCase('vi')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .trim();
    }

    /*
     * Đưa lịch quá giờ lên đầu danh sách.
     * Chỉ đổi thứ tự hiển thị, không cập nhật dữ liệu trong cơ sở dữ liệu.
     */
    if (tbody) {
        Array.from(tbody.querySelectorAll('.dong-benh-nhan'))
            .sort(function (a, b) {
                const aQuaGio = a.classList.contains('benh-nhan-qua-gio');
                const bQuaGio = b.classList.contains('benh-nhan-qua-gio');
                if (aQuaGio === bQuaGio) return 0;
                return aQuaGio ? -1 : 1;
            })
            .forEach(function (dong) {
                tbody.appendChild(dong);
            });
    }

    const cacDong = Array.from(document.querySelectorAll('#bangHangDoi .dong-benh-nhan'));

    function thucHienTimKiem() {
        if (!oTimKiem) return;

        const tuKhoaGoc = oTimKiem.value.trim();
        const tuKhoa = chuanHoaChuoi(tuKhoaGoc);
        let soKetQua = 0;

        cacDong.forEach(function (dong) {
            const ten = dong.querySelector('.ten-benh-nhan')?.textContent || '';
            const dienThoai = dong.querySelector('.so-dien-thoai')?.textContent || '';
            const phuHop = chuanHoaChuoi(ten + ' ' + dienThoai).includes(tuKhoa);

            dong.classList.toggle('d-none', !phuHop);
            if (phuHop) soKetQua++;
        });

        if (khongTimThay) {
            khongTimThay.classList.toggle('d-none', soKetQua !== 0 || cacDong.length === 0);
        }

        if (thongTin) {
            thongTin.textContent = tuKhoaGoc === ''
                ? 'Đang hiển thị ' + soKetQua + ' lịch hẹn.'
                : 'Tìm thấy ' + soKetQua + ' / ' + cacDong.length + ' lịch hẹn phù hợp.';
        }

        if (nhanTongLich) {
            nhanTongLich.textContent = soKetQua + ' lịch hẹn';
        }

        if (nutXoa) {
            nutXoa.disabled = tuKhoaGoc === '';
        }
    }

    function xoaNoiDungTimKiem() {
        if (!oTimKiem) return;
        oTimKiem.value = '';
        thucHienTimKiem();
        oTimKiem.focus();
    }

    if (oTimKiem) oTimKiem.addEventListener('input', thucHienTimKiem);
    if (nutXoa) nutXoa.addEventListener('click', xoaNoiDungTimKiem);
    if (nutXoaKhongKetQua) nutXoaKhongKetQua.addEventListener('click', xoaNoiDungTimKiem);

    thucHienTimKiem();

    /*
     * Gắn dữ liệu từ nút bấm vào modal tương ứng:
     * đặt action cho form và hiển thị tên bệnh nhân.
     */
    function ganModal(idModal, idForm, idTen, macDinhRadio) {
        const modal = document.getElementById(idModal);
        const form = document.getElementById(idForm);
        const oTen = document.getElementById(idTen);

        if (!modal || !form) return;

        modal.addEventListener('show.bs.modal', function (event) {
            const nut = event.relatedTarget;
            if (!nut) return;

            form.action = nut.dataset.url || '';
            if (oTen) oTen.textContent = nut.dataset.ten || 'Bệnh nhân';

            if (macDinhRadio) {
                form.querySelectorAll('input[name="ly_do_uu_tien"]').forEach(function (radio) {
                    radio.checked = false;
                });
            }
        });
    }

    ganModal('modalXacNhanDen', 'formXacNhanDen', 'tenBenhNhanXacNhan', false);
    ganModal('modalVangMat', 'formVangMat', 'tenBenhNhanVangMat', false);
    ganModal('modalDatUuTien', 'formDatUuTien', 'tenBenhNhanDatUuTien', true);
    ganModal('modalXacNhanBoUuTien', 'formBoUuTien', 'tenBenhNhanBoUuTien', false);

    // Hiện hộp thoại thông báo sau khi vừa xác nhận vắng mặt
    @if (session('vang_mat'))
        const modalDaVangMat = document.getElementById('modalDaVangMat');
        if (modalDaVangMat && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalDaVangMat).show();
        }
    @endif

    // Chống bấm gửi form nhiều lần
    ['formXacNhanDen', 'formVangMat', 'formDatUuTien', 'formBoUuTien'].forEach(function (id) {
        const form = document.getElementById(id);
        if (!form) return;

        form.addEventListener('submit', function (event) {
            if (event.defaultPrevented) return;
            const nutGui = form.querySelector('button[type="submit"]');
            if (nutGui) nutGui.disabled = true;
        });
    });
});
</script>
@endpush