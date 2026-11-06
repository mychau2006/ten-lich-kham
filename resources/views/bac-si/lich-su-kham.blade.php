@extends('bac-si.layouts.app')

@section('tieu-de', 'Lịch sử khám bệnh')

@section('bac-si-noi-dung')
<div class="container-fluid py-4 px-3 px-lg-4">

    {{-- Tiêu đề trang --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #1b3a73;">
                <i class="bi bi-clock-history me-2"></i>Lịch sử khám bệnh
            </h3>
            <p class="text-muted mb-0">
                Theo dõi các lần khám và thông tin điều trị trước đây của người bệnh.
            </p>
        </div>

       <a href="{{ route('bac-si.danh-sach-cho') }}"
   class="btn btn-outline-primary fw-semibold rounded-3 px-3">
    <i class="bi bi-arrow-left me-1"></i>
    Quay lại danh sách chờ
</a>
    </div>

    {{-- Thông tin người bệnh --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0" style="color: #1b3a73;">
                <i class="bi bi-person-vcard me-2"></i>Thông tin người bệnh
            </h5>
        </div>

        <div class="card-body px-4 pb-4">
            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <div class="text-muted small mb-1">Họ và tên</div>
                    <div class="fw-semibold">
                        {{ $lichHenHienTai->ho_ten }}
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="text-muted small mb-1">Ngày sinh</div>
                    <div class="fw-semibold">
                        {{ $lichHenHienTai->ngay_sinh
                            ? \Carbon\Carbon::parse($lichHenHienTai->ngay_sinh)->format('d/m/Y')
                            : 'Chưa cập nhật' }}
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="text-muted small mb-1">Giới tính</div>
                    <div class="fw-semibold">
    @if(in_array(mb_strtolower(trim($lichHenHienTai->gioi_tinh ?? ''), 'UTF-8'), ['nu', 'nữ']))
        Nữ
    @elseif(mb_strtolower(trim($lichHenHienTai->gioi_tinh ?? ''), 'UTF-8') == 'nam')
        Nam
    @else
        Chưa cập nhật
    @endif    
</div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="text-muted small mb-1">Số điện thoại</div>
                    <div class="fw-semibold">
                        {{ $lichHenHienTai->so_dien_thoai ?: 'Chưa cập nhật' }}
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="text-muted small mb-1">Email</div>
                    <div class="fw-semibold">
                        {{ $lichHenHienTai->email ?: 'Chưa cập nhật' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Danh sách lịch sử khám --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #1b3a73;">
                        <i class="bi bi-journal-medical me-2"></i>Các lần khám trước đây
                    </h5>
                    <p class="text-muted small mb-0">
                        Chỉ hiển thị những lượt khám đã hoàn thành và có phiếu khám.
                    </p>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background: #e8eef8; color: #1b3a73;">
                    {{ $lichSuKham->count() }} lần khám
                </span>
            </div>
        </div>

        <div class="card-body p-4">

            @forelse($lichSuKham as $index => $lanKham)
                <div class="history-item position-relative
                    {{ !$loop->last ? 'mb-4 pb-4 border-bottom' : '' }}">

                    {{-- Thông tin lần khám --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <div class="fw-bold fs-5" style="color: #1b3a73;">
                                Lần khám {{ $lichSuKham->count() - $index }}
                            </div>
                            <div class="text-muted small mt-1">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ \Carbon\Carbon::parse($lanKham->ngay_lam)->format('d/m/Y') }}
                                <span class="mx-2">|</span>
                                <i class="bi bi-clock me-1"></i>
                                {{ substr($lanKham->gio_bat_dau, 0, 5) }}
                                - {{ substr($lanKham->gio_ket_thuc, 0, 5) }}
                            </div>
                        </div>

                        <span class="badge rounded-pill px-3 py-2"
                              style="background: #e8f5ed; color: #198754;">
                            <i class="bi bi-check-circle me-1"></i>Đã hoàn thành
                        </span>
                    </div>

                    {{-- Bác sĩ --}}
                    <div class="mb-3">
                        <div class="text-muted small mb-1">Bác sĩ phụ trách</div>
                        <div class="fw-semibold">
                            <i class="bi bi-person-badge me-1" style="color: #1b3a73;"></i>
                            {{ $lanKham->ten_bac_si }}
                        </div>
                    </div>

                    {{-- Chẩn đoán --}}
                    <div class="rounded-3 p-3 mb-3" style="background: #f5f7fb;">
                        <div class="fw-semibold mb-2" style="color: #1b3a73;">
                            <i class="bi bi-clipboard2-pulse me-2"></i>Chẩn đoán
                        </div>
                        <div class="text-break">
                            {{ $lanKham->chan_doan ?: 'Không có thông tin' }}
                        </div>
                    </div>

                    {{-- Lời dặn --}}
                    <div class="rounded-3 p-3 mb-3" style="background: #f5f7fb;">
                        <div class="fw-semibold mb-2" style="color: #1b3a73;">
                            <i class="bi bi-chat-left-text me-2"></i>Lời dặn của bác sĩ
                        </div>
                        <div class="text-break">
                            {{ $lanKham->loi_dan ?: 'Không có lời dặn' }}
                        </div>
                    </div>

                    {{-- Đơn thuốc --}}
                    <div class="rounded-3 p-3" style="background: #f5f7fb;">
                        <div class="fw-semibold mb-3" style="color: #1b3a73;">
                            <i class="bi bi-capsule me-2"></i>Đơn thuốc
                        </div>
                         
                                            {{-- Kết quả cận lâm sàng --}}
                    <div class="rounded-3 p-3 mt-3" style="background: #f5f7fb;">
                        <div class="fw-semibold mb-3" style="color: #1b3a73;">
                            <i class="bi bi-file-earmark-medical me-2"></i>
                            Kết quả cận lâm sàng
                        </div>

                        @if($lanKham->ketQuaCanLamSang->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr class="text-muted">
                                            <th>Loại kết quả</th>
                                            <th>Tên kết quả</th>
                                            <th>Ngày cập nhật</th>
                                            <th>Mô tả</th>
                                            <th class="text-center">Tệp</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($lanKham->ketQuaCanLamSang as $ketQua)
                                            <tr>
                                                <td>
                                                    {{ $ketQua->loai_ket_qua }}
                                                </td>

                                                <td class="fw-semibold">
                                                    {{ $ketQua->ten_ket_qua }}
                                                </td>

                                                <td>
                                                    {{ \Carbon\Carbon::parse($ketQua->ngay_cap_nhat)->format('d/m/Y H:i') }}
                                                </td>

                                                <td>
                                                    {{ $ketQua->mo_ta ?: 'Không có mô tả' }}
                                                </td>

                                                <td class="text-center">
                                                    <a
                                                        href="{{ asset('storage/' . $ketQua->duong_dan_tep) }}"
                                                        target="_blank"
                                                        class="btn btn-sm btn-outline-primary"
                                                    >
                                                        <i class="bi bi-file-earmark-arrow-down me-1"></i>
                                                        Xem tệp
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-muted small">
                                Lần khám này không có kết quả cận lâm sàng.
                            </div>
                        @endif
                    </div>

                        @if($lanKham->donThuoc->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr class="text-muted">
                                            <th style="min-width: 160px;">Tên thuốc</th>
                                            <th>Đơn vị</th>
                                            <th style="min-width: 180px;">Liều dùng</th>
                                            <th class="text-center">Số lượng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lanKham->donThuoc as $thuoc)
                                            <tr>
                                                <td class="fw-semibold">
                                                    {{ $thuoc->ten_thuoc }}
                                                </td>
                                                <td>{{ $thuoc->don_vi }}</td>
                                                <td>{{ $thuoc->lieu_dung }}</td>
                                                <td class="text-center">
                                                    {{ $thuoc->so_luong }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-muted small">
                                Lần khám này không có đơn thuốc.
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-journal-x display-4 text-secondary"></i>
                    <h6 class="fw-bold mt-3">Chưa có lịch sử khám</h6>
                    <p class="text-muted mb-0">
                        Người bệnh chưa có lần khám nào trước đó được lưu trên hệ thống.
                    </p>
                </div>
            @endforelse

        </div>
    </div>
</div>

<style>
    .history-item {
        min-width: 0;
    }

    .card {
        border-radius: 16px !important;
    }

    .table thead th {
        font-size: 0.85rem;
        font-weight: 600;
        border-bottom: 1px solid #dee2e6;
    }

    .table tbody td {
        padding-top: 12px;
        padding-bottom: 12px;
    }
</style>
@endsection
