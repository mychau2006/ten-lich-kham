@extends('bac-si.layouts.app')

@section('title', 'Danh sách chờ khám')

@section('bac-si-noi-dung')
<div class="container-fluid py-4">

    {{-- Tiêu đề --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Danh sách chờ khám</h3>
            <p class="text-muted mb-0">
                Theo dõi bệnh nhân đã đến và gọi bệnh nhân tiếp theo.
            </p>
        </div>

        <a href="{{ route('bac-si.danh-sach-cho') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Làm mới
        </a>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Bệnh nhân đang khám --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                    <i class="bi bi-person-workspace text-primary fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Bệnh nhân đang khám</h5>
                    <small class="text-muted">
                        Bệnh nhân mà bác sĩ đang tiếp nhận khám.
                    </small>
                </div>
            </div>

            @if($benhNhanDangKham)
                <div class="border rounded-3 p-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="fw-bold fs-5">
                                {{ $benhNhanDangKham->ho_ten }}
                            </div>
                            <div class="text-muted mt-2">
                                Mã lịch hẹn:
                                <strong>{{ $benhNhanDangKham->ma_lich_hen }}</strong>
                            </div>
                            <div class="text-muted">
                                Khung giờ:
                                {{ \Carbon\Carbon::parse($benhNhanDangKham->gio_bat_dau)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($benhNhanDangKham->gio_ket_thuc)->format('H:i') }}
                            </div>
                        </div>

                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <span class="badge bg-primary px-3 py-2">
                                Đang khám
                            </span>

                            <div class="mt-3">
                                <a href="{{ route('bac-si.phieu-kham.create', $benhNhanDangKham->ma_lich_hen) }}"
                                   class="btn btn-success">
                                    <i class="bi bi-file-earmark-medical me-1"></i>
                                    Lập phiếu khám
                                </a>
                            </div>

                            <div class="mt-2">
                                <small class="text-muted">
                                    Lưu phiếu khám để hoàn tất lượt khám và gọi người tiếp theo.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-4 bg-light rounded-3">
                    <i class="bi bi-person-check text-muted fs-1"></i>
                    <p class="text-muted mb-0 mt-2">
                        Hiện chưa có bệnh nhân đang khám.
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- Danh sách bệnh nhân chờ --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Bệnh nhân đang chờ</h5>
                    <small class="text-muted">
                        Danh sách bệnh nhân đã được lễ tân xác nhận đến khám.
                    </small>
                </div>

                <span class="badge bg-info text-dark px-3 py-2">
                    {{ $danhSachCho->count() }} bệnh nhân
                </span>
            </div>

            {{-- Nút gọi bệnh nhân tiếp theo --}}
            <div class="mb-4">
                @if($benhNhanDangKham)
                    <button type="button"
                            class="btn btn-secondary"
                            disabled>
                        <i class="bi bi-telephone-outbound me-1"></i>
                        Gọi bệnh nhân tiếp theo
                    </button>

                    <div class="text-danger small mt-2">
                        Vui lòng hoàn tất phiếu khám của bệnh nhân hiện tại trước khi gọi người tiếp theo.
                    </div>
                @elseif($danhSachCho->isNotEmpty())
                    <form action="{{ route('bac-si.goi-benh-nhan-tiep-theo') }}"
                          method="POST"
                          onsubmit="return confirm('Bạn có chắc chắn muốn gọi bệnh nhân tiếp theo?');">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-telephone-outbound me-1"></i>
                            Gọi bệnh nhân tiếp theo
                        </button>
                    </form>
                @else
                    <button type="button" class="btn btn-secondary" disabled>
                        <i class="bi bi-telephone-x me-1"></i>
                        Không có bệnh nhân chờ
                    </button>
                @endif
            </div>

            {{-- Bảng danh sách --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Mã lịch hẹn</th>
                            <th>Họ tên bệnh nhân</th>
                            <th>Khung giờ</th>
                            <th>Thời gian đến</th>
                            <th>Ưu tiên</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($danhSachCho as $index => $benhNhan)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ $benhNhan->ma_lich_hen }}
                                </td>

                                <td>
                                    {{ $benhNhan->ho_ten }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($benhNhan->gio_bat_dau)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($benhNhan->gio_ket_thuc)->format('H:i') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($benhNhan->thoi_diem_check_in)->format('H:i') }}
                                </td>

                                <td>
                                    @if($benhNhan->uu_tien)
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-star-fill me-1"></i>
                                            Ưu tiên
                                        </span>
                                    @else
                                        <span class="text-muted">Thông thường</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        Chờ khám
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-people text-muted fs-1"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Hiện không có bệnh nhân nào đang chờ khám.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
