@extends('bac-si.layouts.app')

@section('tieu-de', 'Danh sách chờ khám')

@section('bac-si-noi-dung')

<style>
    .cho-bs-title {
        color: #1b3a73;
    }

    .cho-bs-card {
        background: #fff;
        border: 1px solid #dce4f1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(27, 58, 115, .07);
        overflow: hidden;
    }

    .cho-bs-card-header {
        padding: 18px 22px;
        background: #edf3fc;
        border-bottom: 1px solid #dce4f1;
    }

    .cho-bs-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #e8effb;
        color: #1b3a73;
        font-size: 21px;
    }

    .cho-bs-active {
        padding: 18px;
        border: 1px solid #c8d8f2;
        border-left: 4px solid #1b3a73;
        border-radius: 10px;
        background: #f1f5fd;
    }

    .cho-bs-active-name {
        color: #173b78;
        font-size: 18px;
        font-weight: 800;
    }

    .cho-bs-detail {
        color: #425b7c;
        font-size: 13px;
        line-height: 1.9;
    }

    .cho-bs-table thead th {
        padding: 14px 12px;
        background: #edf3fc;
        color: #29466f;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid #dce4f1;
    }

    .cho-bs-table tbody td {
        padding: 14px 12px;
        color: #425b7c;
        font-size: 13px;
        border-color: #e7edf6;
    }

    .cho-bs-table tbody tr:hover {
        background: #f5f8fd;
    }

    .cho-bs-count {
        padding: 7px 13px;
        border-radius: 20px;
        background: #e8effb;
        color: #1b3a73;
        font-size: 12px;
        font-weight: 700;
    }

    .cho-bs-empty {
        padding: 38px 15px;
        text-align: center;
        color: #8292aa;
        background: #fafcff;
    }

    .cho-bs-note {
        padding: 13px 17px;
        border: 1px solid #c8d8f2;
        border-radius: 10px;
        background: #edf3fc;
        color: #29466f;
        font-size: 13px;
        line-height: 1.8;
    }

    .cho-bs-btn-primary {
        background: #1b3a73;
        border-color: #1b3a73;
        color: #fff;
    }

    .cho-bs-btn-primary:hover {
        background: #142e5d;
        border-color: #142e5d;
        color: #fff;
    }

    .cho-bs-btn-success {
        background: #198754;
        border-color: #198754;
        color: #fff;
    }

    .cho-bs-btn-success:hover {
        background: #146c43;
        border-color: #146c43;
        color: #fff;
    }

    @media (max-width: 576px) {
        .cho-bs-card-header {
            padding: 15px;
        }

        .cho-bs-active {
            padding: 14px;
        }
    }
</style>

<div class="container-fluid py-4">

    {{-- Tiêu đề --}}
    <div class="mb-4">
        <div class="text-secondary small mb-2">
            Bác sĩ <span class="mx-1">/</span>
            <span class="cho-bs-title fw-semibold">Danh sách chờ khám</span>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h3 class="fw-bold cho-bs-title mb-2">
                    <i class="bi bi-people me-2"></i>
                    Danh sách chờ khám
                </h3>
                <p class="text-secondary mb-0">
                    Theo dõi bệnh nhân đã đến và thực hiện tiếp nhận khám theo thứ tự.
                </p>
            </div>

            <a href="{{ route('bac-si.danh-sach-cho') }}"
               class="btn btn-outline-primary fw-semibold">
                <i class="bi bi-arrow-clockwise me-1"></i>
                Làm mới
            </a>
        </div>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Bệnh nhân đang khám --}}
    <div class="cho-bs-card mb-4">

        <div class="cho-bs-card-header d-flex align-items-center gap-3">
            <div class="cho-bs-icon">
                <i class="bi bi-person-workspace"></i>
            </div>
            <div>
                <h5 class="fw-bold cho-bs-title mb-1">
                    Bệnh nhân đang khám
                </h5>
                <small class="text-secondary">
                    Thông tin bệnh nhân bác sĩ đang tiếp nhận.
                </small>
            </div>
        </div>

        <div class="p-3 p-md-4">

            @if($benhNhanDangKham)

                <div class="cho-bs-active">
                    <div class="row align-items-center">

                        <div class="col-md-8">
                            <div class="cho-bs-active-name">
                                {{ $benhNhanDangKham->ho_ten }}
                            </div>

                            <div class="cho-bs-detail mt-2">
                                <div>
                                    <i class="bi bi-upc-scan me-1"></i>
                                    Mã lịch hẹn:
                                    <strong>{{ $benhNhanDangKham->ma_lich_hen }}</strong>
                                </div>

                                <div>
                                    <i class="bi bi-clock me-1"></i>
                                    Khung giờ:
                                    {{ \Carbon\Carbon::parse($benhNhanDangKham->gio_bat_dau)->format('H:i') }}
                                    –
                                    {{ \Carbon\Carbon::parse($benhNhanDangKham->gio_ket_thuc)->format('H:i') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <span class="badge px-3 py-2"
                                  style="background:#1b3a73;color:#fff;">
                                <i class="bi bi-activity me-1"></i>
                                Đang khám
                            </span>

                            <div class="mt-3 d-flex flex-column align-items-end gap-2">

    <a href="{{ route('bac-si.lich-su-kham', $benhNhanDangKham->ma_lich_hen) }}"
       class="btn fw-semibold text-white rounded-3"
       style="width: 214px; background-color: #496b9e; border: 1px solid #496b9e; padding: 10px 8px;">
        <i class="bi bi-clock-history me-1"></i>
        Xem lịch sử khám
    </a>

    <a href="{{ route('bac-si.phieu-kham.create', $benhNhanDangKham->ma_lich_hen) }}"
       class="btn cho-bs-btn-success fw-semibold"
       style="width: 214px;">
        <i class="bi bi-file-earmark-medical me-1"></i>
        Lập phiếu khám
    </a>

</div>

                            <small class="text-secondary d-block mt-2">
                                Lưu phiếu khám để hoàn tất lượt khám.
                            </small>
                        </div>

                    </div>
                </div>

            @else

                <div class="cho-bs-empty rounded-3">
                    <i class="bi bi-person-check fs-1 d-block mb-2"></i>
                    <div class="fw-semibold">Hiện chưa có bệnh nhân đang khám.</div>
                    <small>Bác sĩ có thể gọi bệnh nhân từ danh sách chờ bên dưới.</small>
                </div>

            @endif

        </div>
    </div>

    {{-- Danh sách bệnh nhân chờ --}}
    <div class="cho-bs-card">

        <div class="cho-bs-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div class="d-flex align-items-center gap-3">
                <div class="cho-bs-icon">
                    <i class="bi bi-person-lines-fill"></i>
                </div>

                <div>
                    <h5 class="fw-bold cho-bs-title mb-1">
                        Bệnh nhân đang chờ
                    </h5>
                    <small class="text-secondary">
                        Bệnh nhân đã được lễ tân xác nhận đến khám.
                    </small>
                </div>
            </div>

            <span class="cho-bs-count">
                <i class="bi bi-people me-1"></i>
                {{ $danhSachCho->count() }} bệnh nhân
            </span>

        </div>

        <div class="p-3 p-md-4">

            {{-- Nút gọi bệnh nhân tiếp theo --}}
            <div class="mb-4">

                @if($benhNhanDangKham)

                    <button type="button"
                            class="btn btn-secondary fw-semibold"
                            disabled>
                        <i class="bi bi-telephone-outbound me-1"></i>
                        Gọi bệnh nhân tiếp theo
                    </button>

                    <div class="text-danger small mt-2">
                        <i class="bi bi-info-circle me-1"></i>
                        Vui lòng hoàn tất phiếu khám của bệnh nhân hiện tại trước khi gọi người tiếp theo.
                    </div>
@elseif($danhSachCho->isNotEmpty())

    <button type="button"
            class="btn cho-bs-btn-primary fw-semibold"
            data-bs-toggle="modal"
            data-bs-target="#xacNhanGoiBenhNhanModal">
        <i class="bi bi-telephone-outbound me-1"></i>
        Gọi bệnh nhân tiếp theo
    </button>


                @else

                    <button type="button" class="btn btn-secondary fw-semibold" disabled>
                        <i class="bi bi-telephone-x me-1"></i>
                        Không có bệnh nhân chờ
                    </button>

                @endif

            </div>

            {{-- Bảng danh sách --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle cho-bs-table mb-0">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã lịch hẹn</th>
                            <th>Họ tên bệnh nhân</th>
                            <th>Khung giờ</th>
                            <th>Thời gian đến</th>
                            <th>Ưu tiên</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($danhSachCho as $index => $benhNhan)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $index + 1 }}
                                </td>

                                <td class="fw-semibold cho-bs-title">
                                    {{ $benhNhan->ma_lich_hen }}
                                </td>

                                <td class="fw-semibold text-dark">
                                    {{ $benhNhan->ho_ten }}
                                </td>

                                <td>
                                    <i class="bi bi-clock me-1 text-secondary"></i>
                                    {{ \Carbon\Carbon::parse($benhNhan->gio_bat_dau)->format('H:i') }}
                                    –
                                    {{ \Carbon\Carbon::parse($benhNhan->gio_ket_thuc)->format('H:i') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($benhNhan->thoi_diem_check_in)->format('H:i') }}
                                </td>

                                <td>
                                    @if($benhNhan->uu_tien)
                                        <span class="badge bg-warning text-dark px-2 py-2">
                                            <i class="bi bi-star-fill me-1"></i>
                                            Ưu tiên
                                        </span>
                                    @else
                                        <span class="text-secondary">
                                            Thông thường
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge px-3 py-2"
                                          style="background:#e8effb;color:#1b3a73;">
                                        <i class="bi bi-hourglass-split me-1"></i>
                                        Chờ khám
                                    </span>
                                </td>
                                <td class="text-center">
    <a href="{{ route('bac-si.lich-su-kham', $benhNhan->ma_lich_hen) }}"
       class="btn btn-sm btn-outline-primary fw-semibold text-nowrap">
        <i class="bi bi-clock-history me-1"></i>
        Xem lịch sử
    </a>
</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="cho-bs-empty">
                                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                                        <div class="fw-semibold">
                                            Hiện không có bệnh nhân nào đang chờ khám.
                                        </div>
                                        <small>
                                            Danh sách sẽ hiển thị khi lễ tân xác nhận bệnh nhân đến khám.
                                        </small>
                                    </div>
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- Ghi chú --}}
    <div class="cho-bs-note mt-3">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Lưu ý:</strong>
        Bác sĩ thực hiện khám theo thứ tự ưu tiên và thời gian bệnh nhân đến.
        Chỉ có thể gọi bệnh nhân tiếp theo sau khi hoàn tất phiếu khám của lượt hiện tại.
    </div>

</div>

{{-- Hộp thoại xác nhận gọi bệnh nhân --}}
<div class="modal fade" id="xacNhanGoiBenhNhanModal"
     tabindex="-1"
     aria-labelledby="xacNhanGoiBenhNhanLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">

            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#e8effb;color:#1b3a73;">
                        <i class="bi bi-telephone-outbound fs-4"></i>
                    </div>

                    <div>
                        <h5 class="modal-title fw-bold cho-bs-title mb-1"
                            id="xacNhanGoiBenhNhanLabel">
                            Xác nhận gọi bệnh nhân
                        </h5>
                        <small class="text-secondary">
                            Tiếp nhận lượt khám tiếp theo
                        </small>
                    </div>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Đóng"></button>
            </div>

            <div class="modal-body py-4">
                <p class="text-secondary mb-0">
                    Bạn có chắc chắn muốn gọi bệnh nhân tiếp theo vào khám không?
                    Sau khi xác nhận, hệ thống sẽ chuyển trạng thái lịch hẹn
                    sang <strong>Đang khám</strong>.
                </p>
            </div>

            <div class="modal-footer border-0 pt-0">
                <button type="button"
                        class="btn btn-light border fw-semibold"
                        data-bs-dismiss="modal">
                    Hủy
                </button>

                <form action="{{ route('bac-si.goi-benh-nhan-tiep-theo') }}"
                      method="POST">
                    @csrf

                    <button type="submit"
                            class="btn cho-bs-btn-primary fw-semibold">
                        <i class="bi bi-telephone-outbound me-1"></i>
                        Xác nhận gọi
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>


@endsection
