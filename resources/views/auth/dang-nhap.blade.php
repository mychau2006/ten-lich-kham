
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Phòng khám đa khoa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef6ff, #f8fbff);
            color: #1e293b;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 36px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(37, 99, 235, 0.10);
        }

        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: #dbeafe;
            color: #2563eb;
            font-size: 30px;
            font-weight: bold;
        }

        h1 {
            margin: 0 0 8px;
            text-align: center;
            font-size: 26px;
        }

        .subtitle {
            margin: 0 0 28px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        .error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 13px;
        }

        .notice {
            margin-bottom: 20px;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .notice-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #86efac;
        }

        .notice-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fca5a5;
        }

        .login-button {
            width: 100%;
            margin-top: 6px;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #1d4ed8;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .register-link {
            margin-top: 18px;
            text-align: center;
            font-size: 14px;
        }

        .register-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 26px 22px;
            }
        }
    </style>
</head>

<body>
    <main class="login-container">
        <div class="logo">+</div>

        <h1>Đăng nhập</h1>
        <p class="subtitle">
            Đăng nhập để quản lý lịch hẹn khám bệnh của bạn.
        </p>

        @if (session('thong_bao'))
            <div class="notice notice-success" role="status">
                ✓ {{ session('thong_bao') }}
            </div>
        @endif

        @if (session('loi'))
            <div class="notice notice-error" role="alert">
                {{ session('loi') }}
            </div>
        @endif

        <form method="POST" action="{{ route('dang-nhap.xu-ly') }}">
            @csrf

            <div class="form-group">
                <label for="so_dien_thoai">Số điện thoại</label>
                <input
                    type="tel"
                    id="so_dien_thoai"
                    name="so_dien_thoai"
                    value="{{ old('so_dien_thoai') }}"
                    placeholder="Nhập số điện thoại"
                    autocomplete="tel"
                    required
                >

                @error('so_dien_thoai')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="mat_khau">Mật khẩu</label>
                <input
                    type="password"
                    id="mat_khau"
                    name="mat_khau"
                    placeholder="Nhập mật khẩu"
                    autocomplete="current-password"
                    required
                >

                @error('mat_khau')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="login-button">
                Đăng nhập
            </button>
        </form>

        <div class="register-link">
            Chưa có tài khoản?
            <a href="{{ route('dang-ky') }}">Đăng ký ngay</a>
        </div>

        <div class="footer">
            Phòng khám đa khoa<br>
            Hệ thống đặt lịch khám trực tuyến
        </div>
    </main>
</body>
</html>
