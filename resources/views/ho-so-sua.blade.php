@extends('layouts.app')

@section('noi-dung')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('ho-so.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Quay lại hồ sơ cá nhân
        </a>
        <h2 class="fw-bold mt-3 mb-1">Cập nhật thông tin</h2>
        <p class="text-muted">Chỉnh sửa thông tin hồ sơ bệnh nhân.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Vui lòng kiểm tra lại thông tin:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ho-so.cap-nhat', $benhNhan->ma_bn) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="ho_ten" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" id="ho_ten" name="ho_ten"
                           class="form-control @error('ho_ten') is-invalid @enderror"
                           value="{{ old('ho_ten', $benhNhan->ho_ten) }}" required>
                    @error('ho_ten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="ngay_sinh" class="form-label">Ngày sinh <span class="text-danger">*</span></label>
                        <input type="date" id="ngay_sinh" name="ngay_sinh"
                               class="form-control @error('ngay_sinh') is-invalid @enderror"
                               value="{{ old('ngay_sinh', $benhNhan->ngay_sinh) }}"
                               max="{{ date('Y-m-d') }}" required>
                        @error('ngay_sinh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="gioi_tinh" class="form-label">Giới tính <span class="text-danger">*</span></label>
                        <select id="gioi_tinh" name="gioi_tinh"
                                class="form-select @error('gioi_tinh') is-invalid @enderror" required>
                            <option value="">-- Chọn giới tính --</option>
                            <option value="nam" @selected(old('gioi_tinh', $benhNhan->gioi_tinh) == 'nam')>Nam</option>
                            <option value="nu" @selected(old('gioi_tinh', $benhNhan->gioi_tinh) == 'nu')>Nữ</option>
                            <option value="khac" @selected(old('gioi_tinh', $benhNhan->gioi_tinh) == 'khac')>Khác</option>
                        </select>
                        @error('gioi_tinh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
                    <input type="text" id="so_dien_thoai" name="so_dien_thoai"
                           class="form-control @error('so_dien_thoai') is-invalid @enderror"
                           value="{{ old('so_dien_thoai', $benhNhan->so_dien_thoai) }}"
                           maxlength="10" inputmode="numeric">
                    @error('so_dien_thoai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="cccd" class="form-label">Số CCCD</label>
                    <input type="text" id="cccd" name="cccd"
                           class="form-control @error('cccd') is-invalid @enderror"
                           value="{{ old('cccd', $benhNhan->cccd) }}"
                           maxlength="12" inputmode="numeric">
                    @error('cccd')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $benhNhan->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Lưu thay đổi
                    </button>
                    <a href="{{ route('ho-so.index') }}" class="btn btn-outline-secondary">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection