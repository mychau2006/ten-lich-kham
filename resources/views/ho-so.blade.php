 @extends('layouts.app')

@section('noi-dung')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Hồ sơ cá nhân</h2>
            <p class="text-muted mb-0">Thông tin các hồ sơ bệnh nhân thuộc tài khoản của bạn.</p>
        </div>
        <a href="{{ route('ho-so.them') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Thêm hồ sơ
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-warning">{{ session('error') }}</div>
    @endif

    @if ($hoSo->isEmpty())
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-person-vcard display-4 text-secondary"></i>
                <h5 class="mt-3">Chưa có hồ sơ bệnh nhân</h5>
                <p class="text-muted">Bạn có thể thêm hồ sơ để sử dụng khi đặt lịch khám.</p>
                <a href="{{ route('ho-so.them') }}" class="btn btn-primary">Thêm hồ sơ</a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($hoSo as $benhNhan)
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="fw-bold mb-3">{{ $benhNhan->ho_ten }}</h5>

                                @if ($benhNhan->la_ban_than)
                                    <span class="badge text-bg-primary">Bản thân</span>
                                @else
                                    <span class="badge text-bg-light">Người thân</span>
                                @endif
                            </div>

                            <p class="mb-2">
                                <span class="text-muted">Ngày sinh:</span>
                                {{ $benhNhan->ngay_sinh ? \Carbon\Carbon::parse($benhNhan->ngay_sinh)->format('d/m/Y') : 'Chưa cập nhật' }}
                            </p>

                            <p class="mb-2">
                                <span class="text-muted">Giới tính:</span>
                                @switch($benhNhan->gioi_tinh)
                                    @case('nam') Nam @break
                                    @case('nu') Nữ @break
                                    @case('khac') Khác @break
                                    @default Chưa cập nhật
                                @endswitch
                            </p>

                            <p class="mb-2">
                                <span class="text-muted">Số điện thoại:</span>
                                {{ $benhNhan->so_dien_thoai ?: 'Chưa cập nhật' }}
                            </p>

                            <p class="mb-3">
                                <span class="text-muted">CCCD:</span>
                                {{ $benhNhan->cccd ?: 'Chưa cập nhật' }}
                            </p>

                            <hr>

                            <a href="{{ route('ho-so.sua', $benhNhan->ma_bn) }}"
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i> Cập nhật hồ sơ này
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection