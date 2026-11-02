@extends('layouts.app')

@section('tieu-de', 'Tổng quan lễ tân - Phòng khám đa khoa')

@section('noi-dung')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color:#1b3a73">
                <i class="bi bi-grid-1x2-fill me-2"></i>
                Tổng quan lễ tân
            </h2>
            <div class="text-secondary">
                Ngày khám: {{ \Carbon\Carbon::parse($ngayHomNay)->format('d/m/Y') }}
            </div>
        </div>

        <a href="{{ route('le-tan.tong-quan') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Làm mới
        </a>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary mb-2">Tổng lịch hẹn hôm nay</div>
                        <div class="fs-2 fw-bold text-primary">
                            {{ $thongKe->tong_lich ?? 0 }}
                        </div>
                    </div>
                    <div class="rounded-3 p-3" style="background:#e5efff;color:#245fc0">
                        <i class="bi bi-calendar-check fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary mb-2">Chờ khám</div>
                        <div class="fs-2 fw-bold text-warning">
                            {{ $thongKe->cho_kham ?? 0 }}
                        </div>
                    </div>
                    <div class="rounded-3 p-3" style="background:#fff3cd;color:#997404">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary mb-2">Đang khám</div>
                        <div class="fs-2 fw-bold text-success">
                            {{ $thongKe->dang_kham ?? 0 }}
                        </div>
                    </div>
                    <div class="rounded-3 p-3" style="background:#d1e7dd;color:#146c43">
                        <i class="bi bi-heart-pulse fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary mb-2">Vắng mặt</div>
                        <div class="fs-2 fw-bold text-danger">
                            {{ $thongKe->vang_mat ?? 0 }}
                        </div>
                    </div>
                    <div class="rounded-3 p-3" style="background:#f8d7da;color:#b02a37">
                        <i class="bi bi-person-x fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3" style="color:#1b3a73">
                <i class="bi bi-clipboard2-check me-2"></i>
                Công việc lễ tân
            </h5>

            <div class="row g-3">

                <div class="col-12 col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="fw-bold mb-2">
                            <i class="bi bi-list-check me-2 text-primary"></i>
                            Hàng đợi khám
                        </div>

                        <div class="text-secondary small mb-3">
                            Tra cứu lịch hẹn, xác nhận bệnh nhân đã đến,
                            đánh dấu ưu tiên và xử lý trường hợp vắng mặt.
                        </div>

                        <a href="{{ route('le-tan.hang-doi') }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-arrow-right-circle me-1"></i>
                            Mở hàng đợi khám
                        </a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="fw-bold mb-2">
                            <i class="bi bi-calendar-plus me-2 text-primary"></i>
                            Đặt lịch tại quầy
                        </div>

                        <div class="text-secondary small mb-3">
                            Hỗ trợ bệnh nhân đặt lịch khám trực tiếp tại phòng khám.
                        </div>

                        <a href="{{ route('le-tan.dat-lich') }}"
   class="btn btn-outline-primary btn-sm">
    <i class="bi bi-calendar-plus me-1"></i>
    Đặt lịch cho bệnh nhân 
</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
