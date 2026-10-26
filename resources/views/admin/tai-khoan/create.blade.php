
@extends('layouts.app')

@section('tieu-de', 'Tạo tài khoản nhân viên')

@push('css')
<style>
    .create-account-page {
        max-width: 900px;
        margin: 0 auto;
        padding: 30px 20px 42px;
        color: #172b4d;
    }

    .create-account-card {
        padding: 28px;
        border: 1px solid #e5ebf3;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 5px 24px rgba(35, 61, 96, .045);
    }

    .create-account-heading {
        margin-bottom: 24px;
    }

    .create-account-heading h1 {
        margin: 0 0 8px;
        font-size: 26px;
        font-weight: 750;
    }

    .create-account-heading p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .create-account-form .form-group {
        margin-bottom: 20px;
    }

    .create-account-form label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 14px;
        font-weight: 650;
    }

    .create-account-form input,
    .create-account-form select,
    .create-account-form textarea {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: #172b4d;
        font: inherit;
        font-size: 14px;
    }

    .create-account-form textarea {
        min-height: 100px;
        resize: vertical;
    }

    .create-account-form input:focus,
    .create-account-form select:focus,
    .create-account-form textarea:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .create-account-form .field-error {
        margin-top: 6px;
        color: #b91c1c;
        font-size: 13px;
    }

    .create-account-alert {
        margin-bottom: 20px;
        padding: 13px 16px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 14px;
    }

    .create-account-alert div + div {
        margin-top: 5px;
    }

    .create-account-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 26px;
    }

    .create-account-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
    }

    .create-account-btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .create-account-btn-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .create-account-btn-secondary {
        border-color: #dbe3ee;
        background: #fff;
        color: #334155;
    }

    .create-account-btn-secondary:hover {
        background: #f8fafc;
        color: #172b4d;
    }

    .create-account-hidden {
        display: none;
    }

    @media (max-width: 600px) {
        .create-account-page {
            padding: 22px 12px 30px;
        }

        .create-account-card {
            padding: 20px 16px;
        }

        .create-account-actions {
            flex-direction: column;
        }

        .create-account-btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('noi-dung')
<div class="create-account-page">
    <div class="create-account-card">
        <header class="create-account-heading">
            <h1>Tạo tài khoản nhân viên</h1>
            <p>Nhập thông tin tài khoản và chọn chức vụ cần tạo.</p>
        </header>

        @if ($errors->any())
            <div class="create-account-alert" role="alert">
                <strong>Vui lòng kiểm tra lại thông tin đã nhập.</strong>

                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('admin.tai-khoan.store') }}"
            class="create-account-form"
        >
            @csrf

            <div class="form-group">
                <label for="ho_ten">Họ và tên *</label>
                <input
                    id="ho_ten"
                    name="ho_ten"
                    value="{{ old('ho_ten') }}"
                    maxlength="100"
                    required
                >
                @error('ho_ten')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    maxlength="255"
                >
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="so_dien_thoai">Số điện thoại</label>
                <input
                    id="so_dien_thoai"
                    name="so_dien_thoai"
                    value="{{ old('so_dien_thoai') }}"
                    maxlength="20"
                >
                @error('so_dien_thoai')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="mat_khau">Mật khẩu khởi tạo *</label>
                <input
                    id="mat_khau"
                    type="password"
                    name="mat_khau"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
                @error('mat_khau')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="vai_tro">Chức vụ *</label>
                <select id="vai_tro" name="vai_tro" required>
                    <option value="">-- Chọn chức vụ --</option>
                    <option value="le_tan" @selected(old('vai_tro') === 'le_tan')>
                        Lễ tân
                    </option>
                    <option value="bac_si" @selected(old('vai_tro') === 'bac_si')>
                        Bác sĩ
                    </option>
                </select>
                @error('vai_tro')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div
                id="thong-tin-bac-si"
                class="{{ old('vai_tro') === 'bac_si' ? '' : 'create-account-hidden' }}"
            >
                <div class="form-group">
                    <label for="ma_ck">Chuyên khoa *</label>
                    <select id="ma_ck" name="ma_ck">
                        <option value="">-- Chọn chuyên khoa --</option>

                        @foreach ($chuyenKhoas as $chuyenKhoa)
                            <option
                                value="{{ $chuyenKhoa->ma_ck }}"
                                @selected(old('ma_ck') === $chuyenKhoa->ma_ck)
                            >
                                {{ $chuyenKhoa->ten_ck }}
                            </option>
                        @endforeach
                    </select>
                    @error('ma_ck')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="hoc_vi">Học vị</label>
                    <input
                        id="hoc_vi"
                        name="hoc_vi"
                        value="{{ old('hoc_vi') }}"
                        maxlength="50"
                        placeholder="Ví dụ: Thạc sĩ, Tiến sĩ"
                    >
                    @error('hoc_vi')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="mo_ta">Mô tả</label>
                    <textarea id="mo_ta" name="mo_ta">{{ old('mo_ta') }}</textarea>
                    @error('mo_ta')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="create-account-actions">
                <button
                    type="submit"
                    class="create-account-btn create-account-btn-primary"
                >
                    Tạo tài khoản
                </button>

                <a
                    href="{{ route('admin.tai-khoan.index') }}"
                    class="create-account-btn create-account-btn-secondary"
                >
                    Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const vaiTro = document.getElementById('vai_tro');
    const thongTinBacSi = document.getElementById('thong-tin-bac-si');
    const chuyenKhoa = document.getElementById('ma_ck');

    if (!vaiTro || !thongTinBacSi || !chuyenKhoa) {
        return;
    }

    function capNhatForm() {
        const laBacSi = vaiTro.value === 'bac_si';

        thongTinBacSi.classList.toggle(
            'create-account-hidden',
            !laBacSi
        );

        chuyenKhoa.required = laBacSi;
    }

    vaiTro.addEventListener('change', capNhatForm);
    capNhatForm();
});
</script>
@endpush
