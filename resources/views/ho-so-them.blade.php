@extends('layouts.app')

@section('tieu-de', 'Thêm hồ sơ bệnh nhân')
@section('active', 'dat-lich')

@section('noi-dung')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="khung">
            <h2>{{ $laBanThan ? 'Tạo hồ sơ cho bản thân' : 'Thêm mới người bệnh' }}</h2>
            <p class="text-secondary small">Hồ sơ sẽ được thêm vào tài khoản của bạn. Các mục có dấu <span class="text-danger">*</span> là bắt buộc.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $loi)
                        <div>{{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('ho-so.luu') }}" class="row g-3">
                @csrf
                <input type="hidden" name="ma_ck" value="{{ $maCk }}">
                <input type="hidden" name="ma_bs" value="{{ $maBs }}">
                <input type="hidden" name="la_ban_than" value="{{ $laBanThan ? 1 : 0 }}">

                <div class="col-12">
                    <label class="form-label" for="ho_ten">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="ho_ten" name="ho_ten" value="{{ old('ho_ten') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="ngay_sinh">Ngày sinh <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="ngay_sinh" name="ngay_sinh" value="{{ old('ngay_sinh') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="gioi_tinh">Giới tính <span class="text-danger">*</span></label>
                    <select class="form-select" id="gioi_tinh" name="gioi_tinh" required>
                        <option value="">Chọn giới tính</option>
                        <option value="nam" @selected(old('gioi_tinh') === 'nam')>Nam</option>
                        <option value="nu" @selected(old('gioi_tinh') === 'nu')>Nữ</option>
                        <option value="khac" @selected(old('gioi_tinh') === 'khac')>Khác</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="so_dien_thoai">Số điện thoại (không bắt buộc)</label>
                    <input type="text" class="form-control" id="so_dien_thoai" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="cccd">Số CCCD (không bắt buộc)</label>
                    <input type="text" class="form-control" id="cccd" name="cccd" value="{{ old('cccd') }}">
                </div>
                <div class="col-12">
                    <label class="form-label" for="email">Email (không bắt buộc)</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-chinh">Lưu hồ sơ</button>
                    <a href="{{ route('dat-lich', array_filter(['ma_ck' => $maCk, 'ma_bs' => $maBs])) }}" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection