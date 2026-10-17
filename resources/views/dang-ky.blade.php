
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef6ff, #f8fbff);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
        }
        .register-card {
            width: 100%;
            max-width: 460px;
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(30, 90, 160, 0.12);
        }
        .register-title {
            color: #1769aa;
            font-weight: 700;
        }
        .form-control {
            padding: 12px 14px;
            border-radius: 10px;
        }
        .btn-register {
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card register-card">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 register-title mb-2">Tạo tài khoản</h1>
            <p class="text-secondary mb-4">
                Đăng ký bằng số điện thoại để sử dụng dịch vụ đặt lịch khám.
            </p>

            @if (session('thong_bao'))
                <div class="alert alert-success">
                    {{ session('thong_bao') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('dang-ky.xu-ly') }}">
                @csrf

                <div class="mb-3">
                    <label for="so_dien_thoai" class="form-label">
                        Số điện thoại
                    </label>
                    <input
                        type="tel"
                        class="form-control @error('so_dien_thoai') is-invalid @enderror"
                        id="so_dien_thoai"
                        name="so_dien_thoai"
                        value="{{ old('so_dien_thoai') }}"
                        placeholder="Nhập số điện thoại 10 chữ số"
                        inputmode="numeric"
                        pattern="0[0-9]{9}"
                        maxlength="10"
                        autocomplete="tel"
                        required
                    >
                    @error('so_dien_thoai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mat_khau" class="form-label">Mật khẩu</label>
                    <input
                        type="password"
                        class="form-control @error('mat_khau') is-invalid @enderror"
                        id="mat_khau"
                        name="mat_khau"
                        placeholder="Ít nhất 8 ký tự"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    @error('mat_khau')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="mat_khau_confirmation" class="form-label">
                        Xác nhận mật khẩu
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="mat_khau_confirmation"
                        name="mat_khau_confirmation"
                        placeholder="Nhập lại mật khẩu"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-register w-100">
                    Đăng ký
                </button>
            </form>

            <div class="text-center mt-4">
                <span class="text-secondary">Đã có tài khoản?</span>
                <a href="{{ route('dang-nhap') }}" class="text-decoration-none fw-semibold">
                    Đăng nhập
                </a>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('dat-lich') }}" class="text-secondary text-decoration-none small">
                    Quay lại trang đặt lịch
                </a>
            </div>
        </div>
    </div>
</body>
</html>
