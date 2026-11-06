@extends('bac-si.layouts.app')

@section('title', 'Chi tiết phiếu khám')

@section('bac-si-noi-dung')

<style>
    .ctpk-page {
        color: #26344a;
    }

    .ctpk-header {
        margin-bottom: 24px;
    }

    .ctpk-back-btn {
        border: 1px solid #dce4f1;
        color: #1b3a73;
        background: #fff;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
    }

    .ctpk-back-btn:hover {
        background: #edf3fc;
        border-color: #1b3a73;
        color: #1b3a73;
    }

    .ctpk-title {
        color: #1b3a73;
        font-size: 25px;
        font-weight: 700;
        margin: 18px 0 6px;
    }

    .ctpk-subtitle {
        color: #718096;
        font-size: 14px;
        margin: 0;
    }

    .ctpk-card {
        background: #fff;
        border: 1px solid #e1e8f2;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(27, 58, 115, .05);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .ctpk-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 19px 24px;
        border-bottom: 1px solid #e8edf5;
    }

    .ctpk-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #edf3fc;
        color: #1b3a73;
        font-size: 19px;
        flex-shrink: 0;
    }

    .ctpk-card-title {
        color: #1b3a73;
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .ctpk-card-description {
        color: #8491a5;
        font-size: 12px;
        margin: 3px 0 0;
    }

    .ctpk-card-body {
        padding: 24px;
    }

    .ctpk-info-item {
        height: 100%;
        padding: 13px 15px;
        background: #f8faff;
        border: 1px solid #edf1f7;
        border-radius: 9px;
    }

    .ctpk-info-label {
        display: block;
        color: #7a879b;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .ctpk-info-value {
        color: #26344a;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .ctpk-info-code {
        color: #1b3a73;
        font-weight: 700;
    }

    .ctpk-text-box {
        background: #f8faff;
        border: 1px solid #edf1f7;
        border-radius: 9px;
        padding: 15px;
        color: #34445d;
        font-size: 14px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .ctpk-table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .ctpk-table thead th {
        background: #f8faff;
        color: #526176;
        font-size: 12px;
        font-weight: 700;
        border-bottom: 1px solid #e1e8f2;
        padding: 12px 14px;
    }

    .ctpk-table tbody td {
        color: #34445d;
        font-size: 13px;
        padding: 13px 14px;
        border-color: #edf1f7;
    }

    .ctpk-empty {
        padding: 20px;
        text-align: center;
        color: #8793a5;
        font-size: 13px;
        border: 1px dashed #dce4f1;
        border-radius: 8px;
    }

    .ctpk-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }

    @media (max-width: 576px) {
        .ctpk-card-header,
        .ctpk-card-body {
            padding: 17px;
        }

        .ctpk-title {
            font-size: 21px;
        }
    }
</style>

<div class="container-fluid py-4 ctpk-page">

    {{-- Tiêu đề --}}
    <div class="ctpk-header">

        <a href="{{ route('bac-si.danh-sach-cho') }}"
           class="btn ctpk-back-btn">
            <i class="bi bi-arrow-left me-2"></i>
            Quay lại danh sách
        </a>

        <h3 class="ctpk-title">Chi tiết phiếu khám</h3>

        <p class="ctpk-subtitle">
            Xem thông tin khám bệnh và đơn thuốc của người bệnh.
        </p>

    </div>

    {{-- Thông tin người bệnh --}}
    <div class="ctpk-card">

        <div class="ctpk-card-header">

            <div class="ctpk-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>
                <h5 class="ctpk-card-title">
                    Thông tin người bệnh
                </h5>

                <p class="ctpk-card-description">
                    Thông tin người bệnh và lịch hẹn
                </p>
            </div>

        </div>

        <div class="ctpk-card-body">

            <div class="row g-3">

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Họ và tên</span>
                        <div class="ctpk-info-value">
                            {{ $phieuKham->ho_ten }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Mã người bệnh</span>
                        <div class="ctpk-info-value ctpk-info-code">
                            {{ $phieuKham->ma_bn }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Ngày sinh</span>
                        <div class="ctpk-info-value">
                            {{ $phieuKham->ngay_sinh
                                ? \Carbon\Carbon::parse($phieuKham->ngay_sinh)->format('d/m/Y')
                                : 'Chưa cập nhật' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Giới tính</span>
                        <div class="ctpk-info-value">
                            {{
                                match (mb_strtolower($phieuKham->gioi_tinh ?? '')) {
                                    'nam' => 'Nam',
                                    'nu', 'nữ' => 'Nữ',
                                    'khac', 'khác' => 'Khác',
                                    default => 'Chưa cập nhật',
                                }
                            }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Số điện thoại</span>
                        <div class="ctpk-info-value">
                            {{ $phieuKham->so_dien_thoai ?: 'Chưa cập nhật' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Mã phiếu khám</span>
                        <div class="ctpk-info-value ctpk-info-code">
                            {{ $phieuKham->ma_phieu }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Mã lịch hẹn</span>
                        <div class="ctpk-info-value ctpk-info-code">
                            {{ $phieuKham->ma_lich_hen }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Ngày khám</span>
                        <div class="ctpk-info-value">
                            {{ \Carbon\Carbon::parse($phieuKham->ngay_lam)->format('d/m/Y') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="ctpk-info-item">
                        <span class="ctpk-info-label">Thời gian khám</span>
                        <div class="ctpk-info-value">
                            {{ \Carbon\Carbon::parse($phieuKham->gio_bat_dau)->format('H:i') }}
                            –
                            {{ \Carbon\Carbon::parse($phieuKham->gio_ket_thuc)->format('H:i') }}
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Thông tin khám --}}
    <div class="ctpk-card">

        <div class="ctpk-card-header">

            <div class="ctpk-icon">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>

            <div>
                <h5 class="ctpk-card-title">
                    Thông tin khám bệnh
                </h5>

                <p class="ctpk-card-description">
                    Chẩn đoán và hướng dẫn của bác sĩ
                </p>
            </div>

        </div>

        <div class="ctpk-card-body">

            <div class="mb-4">

                <div class="ctpk-info-label">
                    Chẩn đoán
                </div>

                <div class="ctpk-text-box">
                    {{ $phieuKham->chan_doan ?: 'Chưa có thông tin.' }}
                </div>

            </div>

            <div>

                <div class="ctpk-info-label">
                    Hướng dẫn và lời dặn
                </div>

                <div class="ctpk-text-box">
                    {{ $phieuKham->loi_dan ?: 'Không có lời dặn.' }}
                </div>

            </div>

        </div>
    </div>

    {{-- Đơn thuốc --}}
    <div class="ctpk-card">

        <div class="ctpk-card-header">

            <div class="ctpk-icon">
                <i class="bi bi-capsule"></i>
            </div>

            <div>
                <h5 class="ctpk-card-title">
                    Đơn thuốc
                </h5>

                <p class="ctpk-card-description">
                    Danh sách thuốc được kê trong phiếu khám
                </p>
            </div>

        </div>

        <div class="ctpk-card-body">

            @if($donThuoc->isEmpty())

                <div class="ctpk-empty">
                    Phiếu khám này không có đơn thuốc.
                </div>

            @else

                <div class="table-responsive">

                    <table class="table ctpk-table">

                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên thuốc</th>
                                <th>Đơn vị</th>
                                <th>Liều dùng</th>
                                <th>Số lượng</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($donThuoc as $index => $thuoc)

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <strong>{{ $thuoc->ten_thuoc }}</strong>
                                    </td>

                                    <td>
                                        {{ $thuoc->don_vi }}
                                    </td>

                                    <td>
                                        {{ $thuoc->lieu_dung }}
                                    </td>

                                    <td>
                                        {{ $thuoc->so_luong }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>
    </div>

    {{-- Kết quả cận lâm sàng: sẽ làm ở bước FR21 --}}
    <div class="ctpk-card">

        <div class="ctpk-card-header">

            <div class="ctpk-icon">
                <i class="bi bi-file-earmark-medical"></i>
            </div>

            <div>
                <h5 class="ctpk-card-title">
                    Kết quả cận lâm sàng
                </h5>

                <p class="ctpk-card-description">
                    Kết quả xét nghiệm, chẩn đoán hình ảnh và các tài liệu liên quan.
                </p>
            </div>

        </div>

        <div class="ctpk-card-body">

        @if($ketQuaCanLamSang->isNotEmpty())

    <div class="table-responsive mb-4">

        <table class="table ctpk-table">

            <thead>
                <tr>
                    <th>STT</th>
                    <th>Loại kết quả</th>
                    <th>Tên kết quả</th>
                    <th>Ngày cập nhật</th>
                    <th>Mô tả</th>
                    <th>Tệp</th>
                </tr>
            </thead>

            <tbody>

                @foreach($ketQuaCanLamSang as $index => $ketQua)

                    <tr>

                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $ketQua->loai_ket_qua }}
                        </td>

                        <td>
                            <strong>{{ $ketQua->ten_ket_qua }}</strong>
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($ketQua->ngay_cap_nhat)->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $ketQua->mo_ta ?: 'Không có mô tả.' }}
                        </td>

                        <td>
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

@endif
            <div class="ctpk-empty">
    <form
        action="{{ route('bac-si.ket-qua-can-lam-sang.store', ['maPhieu' => $phieuKham->ma_phieu]) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; text-align:left;">

            <div>
                <label for="loai_ket_qua" style="display:block; font-weight:600; margin-bottom:8px;">
                    Loại kết quả
                </label>

                <select
                    id="loai_ket_qua"
                    name="loai_ket_qua"
                    required
                    style="width:100%; padding:10px; border:1px solid #d8e0ec; border-radius:8px;"
                >
                    <option value="">-- Chọn loại kết quả --</option>
                    <option value="Xét nghiệm">Xét nghiệm</option>
                    <option value="Chẩn đoán hình ảnh">Chẩn đoán hình ảnh</option>
                    <option value="Thăm dò chức năng">Thăm dò chức năng</option>
                    <option value="Khác">Khác</option>
                </select>
            </div>

            <div>
                <label for="ten_ket_qua" style="display:block; font-weight:600; margin-bottom:8px;">
                    Tên kết quả
                </label>

                <input
                    type="text"
                    id="ten_ket_qua"
                    name="ten_ket_qua"
                    value="{{ old('ten_ket_qua') }}"
                    placeholder="Ví dụ: Kết quả xét nghiệm máu"
                    required
                    style="width:100%; padding:10px; border:1px solid #d8e0ec; border-radius:8px;"
                >
            </div>

            <div>
                <label for="tep" style="display:block; font-weight:600; margin-bottom:8px;">
                    Tệp kết quả
                </label>

                <input
                    type="file"
                    id="tep"
                    name="tep"
                    accept=".pdf,.jpg,.jpeg,.png"
                    required
                    style="width:100%; padding:8px; border:1px solid #d8e0ec; border-radius:8px;"
                >

                <small style="display:block; margin-top:6px; color:#6b7280;">
                    PDF, JPG, JPEG, PNG — tối đa 10MB
                </small>
            </div>

            <div>
                <label for="mo_ta" style="display:block; font-weight:600; margin-bottom:8px;">
                    Mô tả
                </label>

                <textarea
                    id="mo_ta"
                    name="mo_ta"
                    rows="3"
                    placeholder="Nhập mô tả nếu cần..."
                    style="width:100%; padding:10px; border:1px solid #d8e0ec; border-radius:8px; resize:vertical;"
                >{{ old('mo_ta') }}</textarea>
            </div>

        </div>

        <div style="margin-top:20px; text-align:right;">
            <button
                type="submit"
                style="padding:10px 18px; border:0; border-radius:8px; background:#0d47a1; color:white; cursor:pointer;"
            >
                + Thêm kết quả
            </button>
        </div>
    </form>
</div>

        </div>

    </div>

    {{-- Nút --}}
    <div class="ctpk-actions">

        <a href="{{ route('bac-si.danh-sach-cho') }}"
           class="btn ctpk-back-btn">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại
        </a>

    </div>

</div>

@endsection