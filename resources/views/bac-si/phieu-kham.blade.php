@extends('bac-si.layouts.app')

@section('title', 'Lập phiếu khám')

@section('bac-si-noi-dung')

<div class="container-fluid py-4">

    {{-- Tiêu đề --}}
    <div class="mb-4">
        <a href="{{ route('bac-si.danh-sach-cho') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại danh sách chờ
        </a>

        <h3 class="fw-bold mb-1">Lập phiếu khám</h3>
        <p class="text-muted mb-0">
            Ghi nhận kết quả khám bệnh và hướng dẫn dành cho bệnh nhân.
        </p>
    </div>

    {{-- Thông tin bệnh nhân --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-person-vcard text-primary me-2"></i>
                Thông tin bệnh nhân
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted">Họ và tên</small>
                    <div class="fw-semibold">
                        {{ $lichHen->ho_ten }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Mã bệnh nhân</small>
                    <div class="fw-semibold">
                        {{ $lichHen->ma_bn }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Ngày sinh</small>
                    <div class="fw-semibold">
                        {{ $lichHen->ngay_sinh
                            ? \Carbon\Carbon::parse($lichHen->ngay_sinh)->format('d/m/Y')
                            : 'Chưa cập nhật' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Giới tính</small>
                    <div class="fw-semibold">
                        {{ $lichHen->gioi_tinh ?: 'Chưa cập nhật' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Số điện thoại</small>
                    <div class="fw-semibold">
                        {{ $lichHen->so_dien_thoai ?: 'Chưa cập nhật' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Mã lịch hẹn</small>
                    <div class="fw-semibold">
                        {{ $lichHen->ma_lich_hen }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Ngày khám</small>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::parse($lichHen->ngay_lam)->format('d/m/Y') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Khung giờ khám</small>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::parse($lichHen->gio_bat_dau)->format('H:i') }}
                        -
                        {{ \Carbon\Carbon::parse($lichHen->gio_ket_thuc)->format('H:i') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Form lập phiếu khám --}}
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-clipboard2-pulse text-primary me-2"></i>
                Nội dung phiếu khám
            </h5>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('bac-si.phieu-kham.store', $lichHen->ma_lich_hen) }}"
                  method="POST">
                @csrf

                {{-- Chẩn đoán --}}
                <div class="mb-4">
                    <label for="chan_doan" class="form-label fw-semibold">
                        Chẩn đoán <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="chan_doan"
                        id="chan_doan"
                        rows="5"
                        class="form-control @error('chan_doan') is-invalid @enderror"
                        placeholder="Nhập kết quả chẩn đoán của bệnh nhân..."
                        required>{{ old('chan_doan') }}</textarea>

                    @error('chan_doan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Lời dặn --}}
                <div class="mb-4">
                    <label for="loi_dan" class="form-label fw-semibold">
                        Lời dặn
                    </label>

                    <textarea
                        name="loi_dan"
                        id="loi_dan"
                        rows="4"
                        class="form-control @error('loi_dan') is-invalid @enderror"
                        placeholder="Nhập hướng dẫn chăm sóc, tái khám hoặc lưu ý dành cho bệnh nhân...">{{ old('loi_dan') }}</textarea>

                    @error('loi_dan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="alert alert-warning">
                    <i class="bi bi-info-circle me-2"></i>
                    Sau khi lưu phiếu khám, lịch hẹn sẽ chuyển sang trạng thái
                    <strong>Hoàn thành</strong>. Mi cần kiểm tra kỹ nội dung trước khi lưu.
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">

                    <a href="{{ route('bac-si.danh-sach-cho') }}"
                       class="btn btn-outline-secondary">
                        Hủy
                    </a>

                    <button type="submit"
                            class="btn btn-primary"
                            onclick="return confirm('Bạn có chắc chắn muốn lưu phiếu khám và hoàn tất lượt khám này?');">
                        <i class="bi bi-save me-1"></i>
                        Lưu phiếu khám
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>

@endsection
