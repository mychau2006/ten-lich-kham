@extends('bac-si.layouts.app')

@section('tieu-de', 'Tổng quan bác sĩ')

@section('bac-si-noi-dung')

<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color:#1b3a73">
        <i class="bi bi-house-door-fill me-2"></i>
        Tổng quan bác sĩ
    </h3>

    <div class="text-secondary">
        Chào bác sĩ {{ $bacSi->nhanVien->ho_ten ?? '' }}.
        Chúc bác sĩ một ngày làm việc hiệu quả!
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3" style="color:#1b3a73">
            Thông tin bác sĩ
        </h5>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="text-secondary small">Họ và tên</div>
                <div class="fw-semibold">
                    {{ $bacSi->nhanVien->ho_ten ?? 'Chưa cập nhật' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small">Chuyên khoa</div>
                <div class="fw-semibold">
                    {{ $bacSi->chuyenKhoa->ten_ck ?? 'Chưa cập nhật' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small">Học vị</div>
                <div class="fw-semibold">
                    {{ $bacSi->hoc_vi ?? 'Chưa cập nhật' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small">Mã bác sĩ</div>
                <div class="fw-semibold">
                    {{ $bacSi->ma_bs }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-2" style="color:#1b3a73">
            Chức năng bác sĩ
        </h5>

        <p class="text-secondary mb-3">
            Truy cập lịch làm việc cá nhân để theo dõi các ca khám
            được phân công.
        </p>

        <a href="{{ route('bac-si.lich-lam-viec') }}"
           class="btn btn-primary">
            <i class="bi bi-calendar-week me-2"></i>
            Xem lịch làm việc
        </a>
    </div>
</div>

@endsection