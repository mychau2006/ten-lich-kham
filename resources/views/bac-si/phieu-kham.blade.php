@extends('bac-si.layouts.app')

@section('title', 'Lập phiếu khám')

@section('bac-si-noi-dung')

<style>
    .phieu-kham-page {
        color: #26344a;
    }

    .pk-breadcrumb {
        font-size: 13px;
        color: #718096;
    }

    .pk-breadcrumb a {
        color: #1b3a73;
        text-decoration: none;
        font-weight: 500;
    }

    .pk-header {
        margin-bottom: 26px;
    }

    .pk-back-btn {
        border: 1px solid #dce4f1;
        color: #1b3a73;
        background: #fff;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .pk-back-btn:hover {
        background: #edf3fc;
        border-color: #1b3a73;
        color: #1b3a73;
    }

    .pk-title {
        color: #1b3a73;
        font-size: 25px;
        font-weight: 700;
        margin: 18px 0 6px;
    }

    .pk-subtitle {
        color: #718096;
        font-size: 14px;
        margin: 0;
    }

    .pk-card {
        background: #fff;
        border: 1px solid #e1e8f2;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(27, 58, 115, .05);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .pk-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 19px 24px;
        border-bottom: 1px solid #e8edf5;
        background: #fff;
    }

    .pk-icon {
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

    .pk-card-title {
        color: #1b3a73;
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .pk-card-description {
        color: #8491a5;
        font-size: 12px;
        margin: 3px 0 0;
    }

    .pk-card-body {
        padding: 24px;
    }

    .pk-info-item {
        height: 100%;
        padding: 13px 15px;
        background: #f8faff;
        border: 1px solid #edf1f7;
        border-radius: 9px;
    }

    .pk-info-label {
        display: block;
        color: #7a879b;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .pk-info-value {
        color: #26344a;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .pk-info-code {
        color: #1b3a73;
        font-weight: 700;
    }

    .pk-form-label {
        color: #34445d;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .pk-required {
        color: #dc3545;
    }

    .pk-form-control {
        border: 1px solid #dce4f1;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 14px;
        color: #26344a;
        resize: vertical;
        transition: all .2s ease;
    }

    .pk-form-control:focus {
        border-color: #1b3a73;
        box-shadow: 0 0 0 3px rgba(27, 58, 115, .10);
    }

    .pk-form-control::placeholder {
        color: #a0aaba;
    }

    .pk-field-note {
        color: #8793a5;
        font-size: 12px;
        margin-top: 7px;
    }
    
/* Khu vực kê đơn thuốc */
.pk-medicine-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.pk-medicine-row {
    padding: 18px;
    border: 1px solid #e1e8f2;
    border-radius: 10px;
    background: #f8faff;
}

.pk-medicine-row-title {
    color: #1b3a73;
    font-size: 14px;
    font-weight: 700;
}

.pk-medicine-remove {
    border: 1px solid #f1c9cd;
    background: #fff;
    color: #dc3545;
    border-radius: 7px;
    padding: 6px 11px;
    font-size: 12px;
    font-weight: 600;
}

.pk-medicine-remove:hover {
    background: #fff1f2;
    color: #b02a37;
}

.pk-btn-add-medicine {
    border: 1px solid #1b3a73;
    background: #fff;
    color: #1b3a73;
    border-radius: 8px;
    padding: 9px 15px;
    font-size: 13px;
    font-weight: 600;
    transition: all .2s ease;
}

.pk-btn-add-medicine:hover {
    background: #edf3fc;
    color: #142d5b;
}

.pk-medicine-empty {
    color: #8793a5;
    font-size: 13px;
    padding: 14px;
    border: 1px dashed #dce4f1;
    border-radius: 8px;
    text-align: center;
}


    .pk-guidance {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        border: 1px solid #e7d9a9;
        background: #fffaf0;
        border-radius: 9px;
        color: #765d20;
        font-size: 13px;
        line-height: 1.6;
    }

    .pk-guidance i {
        font-size: 17px;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .pk-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 22px;
        margin-top: 22px;
        border-top: 1px solid #e8edf5;
    }

    .pk-btn-cancel {
        border: 1px solid #dce4f1;
        background: #fff;
        color: #526176;
        border-radius: 8px;
        padding: 10px 19px;
        font-size: 13px;
        font-weight: 600;
    }

    .pk-btn-cancel:hover {
        background: #f5f7fa;
        color: #26344a;
    }

    .pk-btn-save {
        border: 1px solid #1b3a73;
        background: #1b3a73;
        color: #fff;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .pk-btn-save:hover {
        background: #142d5b;
        border-color: #142d5b;
        color: #fff;
    }

    .pk-alert {
        border-radius: 8px;
        font-size: 13px;
    }

    /* Hộp thoại xác nhận lưu phiếu khám */
    .pk-confirm-modal .modal-content {
        border: 1px solid #e1e8f2;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(27, 58, 115, .16);
    }

    .pk-confirm-modal .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e8edf5;
    }

    .pk-confirm-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #edf3fc;
        color: #1b3a73;
        border-radius: 11px;
        font-size: 21px;
        flex-shrink: 0;
    }

    .pk-confirm-title {
        color: #1b3a73;
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .pk-confirm-modal .modal-body {
        padding: 23px 24px;
        color: #526176;
        font-size: 14px;
        line-height: 1.65;
    }

    .pk-confirm-info {
        background: #f8faff;
        border: 1px solid #e7edf6;
        border-radius: 9px;
        padding: 13px 15px;
        margin-top: 15px;
        color: #34445d;
        font-size: 13px;
    }

    .pk-confirm-modal .modal-footer {
        padding: 15px 24px;
        border-top: 1px solid #e8edf5;
        gap: 9px;
    }

    .pk-modal-back {
        border: 1px solid #dce4f1;
        background: #fff;
        color: #526176;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 600;
    }

    .pk-modal-back:hover {
        background: #f5f7fa;
    }

    .pk-modal-confirm {
        border: 1px solid #1b3a73;
        background: #1b3a73;
        color: #fff;
        border-radius: 8px;
        padding: 9px 17px;
        font-size: 13px;
        font-weight: 600;
    }

    .pk-modal-confirm:hover {
        background: #142d5b;
        border-color: #142d5b;
        color: #fff;
    }

    @media (max-width: 576px) {
        .pk-card-header,
        .pk-card-body {
            padding: 17px;
        }

        .pk-title {
            font-size: 21px;
        }

        .pk-actions > * {
            flex: 1;
            text-align: center;
        }

        .pk-confirm-modal .modal-footer > * {
            flex: 1;
        }
    }
</style>

<div class="container-fluid py-4 phieu-kham-page">

    {{-- Tiêu đề trang --}}
    <div class="pk-header">

        <a href="{{ route('bac-si.danh-sach-cho') }}"
           class="btn pk-back-btn">
            <i class="bi bi-arrow-left me-2"></i>
            Quay lại danh sách chờ khám
        </a>

        <h3 class="pk-title">Lập phiếu khám bệnh</h3>

        <p class="pk-subtitle">
            Ghi nhận kết quả thăm khám, chẩn đoán và hướng dẫn điều trị cho người bệnh.
        </p>

    </div>

    {{-- Thông tin người bệnh --}}
    <div class="pk-card">

        <div class="pk-card-header">
            <div class="pk-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>
                <h5 class="pk-card-title">Thông tin người bệnh</h5>
                <p class="pk-card-description">
                    Thông tin hồ sơ và lịch hẹn khám hiện tại
                </p>
            </div>
        </div>

        <div class="pk-card-body">

            <div class="row g-3">

                <div class="col-md-6 col-xl-4">
                    <div class="pk-info-item">
                        <span class="pk-info-label">Họ và tên người bệnh</span>
                        <div class="pk-info-value">
                            {{ $lichHen->ho_ten }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="pk-info-item">
                        <span class="pk-info-label">Mã người bệnh</span>
                        <div class="pk-info-value pk-info-code">
                            {{ $lichHen->ma_bn }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="pk-info-item">
                        <span class="pk-info-label">Ngày sinh</span>
                        <div class="pk-info-value">
                            {{ $lichHen->ngay_sinh
                                ? \Carbon\Carbon::parse($lichHen->ngay_sinh)->format('d/m/Y')
                                : 'Chưa cập nhật' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="pk-info-item">
                        <span class="pk-info-label">Giới tính</span>
                        <div class="pk-info-value">
                            {{
                                match (mb_strtolower($lichHen->gioi_tinh ?? '')) {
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
                    <div class="pk-info-item">
                        <span class="pk-info-label">Số điện thoại</span>
                        <div class="pk-info-value">
                            {{ $lichHen->so_dien_thoai ?: 'Chưa cập nhật' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="pk-info-item">
                        <span class="pk-info-label">Mã lịch hẹn</span>
                        <div class="pk-info-value pk-info-code">
                            {{ $lichHen->ma_lich_hen }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="pk-info-item">
                        <span class="pk-info-label">Ngày khám</span>
                        <div class="pk-info-value">
                            {{ \Carbon\Carbon::parse($lichHen->ngay_lam)->format('d/m/Y') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="pk-info-item">
                        <span class="pk-info-label">Thời gian khám</span>
                        <div class="pk-info-value">
                            {{ \Carbon\Carbon::parse($lichHen->gio_bat_dau)->format('H:i') }}
                            –
                            {{ \Carbon\Carbon::parse($lichHen->gio_ket_thuc)->format('H:i') }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Form lập phiếu khám --}}
    <div class="pk-card">

        <div class="pk-card-header">
            <div class="pk-icon">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>

            <div>
                <h5 class="pk-card-title">Thông tin khám bệnh</h5>
                <p class="pk-card-description">
                    Nhập kết quả thăm khám và hướng dẫn dành cho người bệnh
                </p>
            </div>
        </div>

        <div class="pk-card-body">

            {{-- Thông báo lỗi --}}
            @if($errors->any())
                <div class="alert alert-danger pk-alert">
                    <div class="fw-semibold mb-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Vui lòng kiểm tra lại thông tin:
                    </div>

                    <ul class="mb-0 ps-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger pk-alert">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form id="formPhieuKham"
                  action="{{ route('bac-si.phieu-kham.store', $lichHen->ma_lich_hen) }}"
                  method="POST">
                @csrf

                {{-- Chẩn đoán --}}
                <div class="mb-4">

                    <label for="chan_doan" class="form-label pk-form-label">
                        Chẩn đoán
                        <span class="pk-required">*</span>
                    </label>

                    <textarea
                        name="chan_doan"
                        id="chan_doan"
                        rows="5"
                        class="form-control pk-form-control @error('chan_doan') is-invalid @enderror"
                        placeholder="Nhập kết quả thăm khám và chẩn đoán bệnh..."
                        required>{{ old('chan_doan') }}</textarea>

                    <div class="pk-field-note">
                        Ghi rõ kết quả thăm khám và chẩn đoán chuyên môn.
                    </div>

                    @error('chan_doan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Hướng dẫn và lời dặn --}}
                <div class="mb-4">

                    <label for="loi_dan" class="form-label pk-form-label">
                        Hướng dẫn và lời dặn của bác sĩ
                    </label>

                    <textarea
                        name="loi_dan"
                        id="loi_dan"
                        rows="4"
                        class="form-control pk-form-control @error('loi_dan') is-invalid @enderror"
                        placeholder="Nhập hướng dẫn chăm sóc, chế độ sinh hoạt hoặc lịch tái khám...">{{ old('loi_dan') }}</textarea>

                    <div class="pk-field-note">
                        Có thể ghi nhận hướng dẫn chăm sóc, lưu ý và thời gian tái khám (nếu có).
                    </div>

                    @error('loi_dan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                
                {{-- Đơn thuốc --}}
                <div class="mb-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <label class="form-label pk-form-label mb-1">
                                <i class="bi bi-capsule me-1"></i>
                                Đơn thuốc
                            </label>

                            <div class="pk-field-note mt-0">
                                Chọn thuốc và nhập liều dùng, số lượng tương ứng.
                            </div>
                        </div>

                        <button type="button"
                                class="btn pk-btn-add-medicine"
                                id="btnThemThuoc">
                            <i class="bi bi-plus-lg me-1"></i>
                            Thêm thuốc
                        </button>
                    </div>

                    <div id="danhSachThuoc" class="pk-medicine-list">

                        <div class="pk-medicine-empty" id="thongBaoChuaCoThuoc">
                            Chưa có thuốc trong đơn. Nhấn "Thêm thuốc" để bắt đầu kê đơn.
                        </div>

                    </div>

                </div>


                {{-- Lưu ý nghiệp vụ --}}
                <div class="pk-guidance">
                    <i class="bi bi-info-circle"></i>

                    <div>
                        <strong>Lưu ý:</strong>
                        Sau khi lưu phiếu khám thành công, hệ thống sẽ chuyển trạng thái
                        lịch hẹn sang <strong>Hoàn thành</strong>.
                        Vui lòng kiểm tra nội dung trước khi xác nhận lưu phiếu.
                    </div>
                </div>

                {{-- Nút thao tác --}}
                <div class="pk-actions">

                    <a href="{{ route('bac-si.danh-sach-cho') }}"
                       class="btn pk-btn-cancel">
                        <i class="bi bi-x-lg me-1"></i>
                        Hủy
                    </a>

                    <button type="button"
                            class="btn pk-btn-save"
                            data-bs-toggle="modal"
                            data-bs-target="#xacNhanLuuPhieuKham">
                        <i class="bi bi-check2-circle me-1"></i>
                        Lưu phiếu khám
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- Hộp thoại xác nhận lưu phiếu khám --}}
<div class="modal fade pk-confirm-modal"
     id="xacNhanLuuPhieuKham"
     tabindex="-1"
     aria-labelledby="xacNhanLuuPhieuKhamLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">

                    <div class="pk-confirm-icon">
                        <i class="bi bi-clipboard2-check"></i>
                    </div>

                    <div>
                        <h5 class="pk-confirm-title"
                            id="xacNhanLuuPhieuKhamLabel">
                            Xác nhận lưu phiếu khám
                        </h5>

                        <small class="text-muted">
                            Kiểm tra thông tin trước khi hoàn tất
                        </small>
                    </div>

                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Đóng"></button>
            </div>

            <div class="modal-body">

                Bạn có chắc chắn muốn lưu phiếu khám cho người bệnh
                <strong>{{ $lichHen->ho_ten }}</strong> không?

                <div class="pk-confirm-info">
                    <div class="mb-2">
                        <i class="bi bi-person me-2"></i>
                        <strong>Mã người bệnh:</strong>
                        {{ $lichHen->ma_bn }}
                    </div>

                    <div>
                        <i class="bi bi-calendar-check me-2"></i>
                        <strong>Mã lịch hẹn:</strong>
                        {{ $lichHen->ma_lich_hen }}
                    </div>
                </div>

                <p class="mt-3 mb-0">
                    Sau khi lưu thành công, lịch hẹn sẽ chuyển sang trạng thái
                    <strong>Hoàn thành</strong>. Vui lòng xác nhận khi đã kiểm tra
                    đầy đủ nội dung phiếu khám.
                </p>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn pk-modal-back"
                        data-bs-dismiss="modal">
                    <i class="bi bi-arrow-left me-1"></i>
                    Quay lại chỉnh sửa
                </button>

                <button type="submit"
                        form="formPhieuKham"
                        class="btn pk-modal-confirm">
                    <i class="bi bi-check2-circle me-1"></i>
                    Xác nhận lưu phiếu
                </button>

            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const danhSachThuoc = document.getElementById('danhSachThuoc');
    const btnThemThuoc = document.getElementById('btnThemThuoc');

    let soThuTuThuoc = 0;
const danhMucThuoc = {{ Illuminate\Support\Js::from($danhMucThuoc) }};
    function taoDongThuoc() {

        const thongBao = document.getElementById('thongBaoChuaCoThuoc');

        if (thongBao) {
            thongBao.remove();
        }

        const index = soThuTuThuoc++;

        const dongThuoc = document.createElement('div');
        dongThuoc.className = 'pk-medicine-row';

        dongThuoc.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="pk-medicine-row-title">
                    Thuốc ${index + 1}
                </div>

                <button type="button"
                        class="btn pk-medicine-remove">
                    <i class="bi bi-trash me-1"></i>
                    Xóa
                </button>
            </div>

            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label pk-form-label">
                        Tên thuốc <span class="pk-required">*</span>
                    </label>

                    <select name="thuoc[]"
                            class="form-select pk-form-control"
                            required>
                        <option value="">-- Chọn thuốc --</option>

                        ${danhMucThuoc.map(thuoc => `
                            <option value="${thuoc.ma_thuoc}">
                                ${thuoc.ten_thuoc} (${thuoc.don_vi})
                            </option>
                        `).join('')}
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label pk-form-label">
                        Liều dùng <span class="pk-required">*</span>
                    </label>

                    <input type="text"
                           name="lieu_dung[]"
                           class="form-control pk-form-control"
                           maxlength="255"
                           placeholder="Nhập liều dùng theo chỉ định"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label pk-form-label">
                        Số lượng <span class="pk-required">*</span>
                    </label>

                    <input type="number"
                           name="so_luong[]"
                           class="form-control pk-form-control"
                           min="1"
                           step="1"
                           placeholder="Số lượng"
                           required>
                </div>

            </div>
        `;

        danhSachThuoc.appendChild(dongThuoc);
    }

    btnThemThuoc.addEventListener('click', function () {
        taoDongThuoc();
    });

    danhSachThuoc.addEventListener('click', function (event) {

        const btnXoa = event.target.closest('.pk-medicine-remove');

        if (!btnXoa) {
            return;
        }

        btnXoa.closest('.pk-medicine-row').remove();

        if (danhSachThuoc.querySelectorAll('.pk-medicine-row').length === 0) {

            const thongBao = document.createElement('div');

            thongBao.id = 'thongBaoChuaCoThuoc';
            thongBao.className = 'pk-medicine-empty';
            thongBao.textContent = 'Chưa có thuốc trong đơn. Nhấn "Thêm thuốc" để bắt đầu kê đơn.';

            danhSachThuoc.appendChild(thongBao);
        }
    });

});
</script>

@endsection
