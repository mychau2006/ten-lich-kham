<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập bệnh nhân - Phòng khám đa khoa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --primary: #0f766e;
            --primary-dark: #115e59;
            --text: #183b43;
            --muted: #718096;
            --border: #dce7e9;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            font-family: Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 10% 10%, #d9f2ee 0, transparent 35%),
                radial-gradient(circle at 90% 90%, #dce9ff 0, transparent 35%),
                #f5f8fb;
        }

        .page {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            background: #fff;
            border: 1px solid #e5ecef;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 24px 70px rgba(29, 67, 79, .12);
        }

        .intro {
            padding: 48px 38px;
            color: #fff;
            background: linear-gradient(150deg, #115e59, #0f766e 58%, #238b85);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 590px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: rgba(255,255,255,.16);
            border: 1px solid rgba(255,255,255,.25);
            font-size: 29px;
            font-weight: 700;
        }

        .brand-name {
            font-weight: 700;
            font-size: 16px;
            line-height: 1.5;
        }

        .brand-caption {
            font-size: 12px;
            color: #cce9e5;
            margin-top: 2px;
        }

        .intro-content {
            margin: 52px 0;
        }

        .eyebrow {
            color: #bce9e2;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .intro h2 {
            margin: 0 0 18px;
            font-size: clamp(28px, 3vw, 37px);
            line-height: 1.25;
        }

        .intro p {
            margin: 0;
            color: #d6eeeb;
            font-size: 14px;
            line-height: 1.9;
        }

        .intro-footer {
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.2);
            color: #cce9e5;
            font-size: 12px;
            line-height: 1.8;
        }

        .login-panel {
            padding: 46px 48px;
        }

        .panel-heading {
            margin-bottom: 30px;
        }

        .panel-heading h1 {
            font-size: 29px;
            margin: 0 0 9px;
            letter-spacing: -.5px;
        }

        .panel-heading p {
            color: var(--muted);
            margin: 0;
            font-size: 14px;
            line-height: 1.7;
        }

        .notice {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        .notice-success {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .notice-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #fbfdfe;
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(15,118,110,.09);
        }

        input::placeholder {
            color: #a0acb8;
        }

        .error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 11px;
            background: var(--primary);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .2s;
            margin-top: 4px;
        }

        .login-button:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .register-link {
            margin-top: 23px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            margin-left: 4px;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .helper {
            margin-top: 23px;
            padding: 14px 15px;
            border-radius: 10px;
            background: #f4f8fa;
            color: #64748b;
            font-size: 12px;
            line-height: 1.8;
        }

        .footer-note {
            margin-top: 27px;
            text-align: center;
            color: #9aa6b2;
            font-size: 11px;
            line-height: 1.7;
        }

        @media (max-width: 760px) {
            .page {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .intro {
                min-height: auto;
                padding: 25px 27px;
            }

            .intro-content {
                margin: 30px 0 24px;
            }

            .intro h2 {
                font-size: 26px;
            }

            .intro-footer {
                display: none;
            }

            .login-panel {
                padding: 32px 27px;
            }
        }

        @media (max-width: 380px) {
            .login-panel {
                padding: 27px 20px;
            }
        }
    </style>
</head>

<body>
<main class="page">
    <section class="intro">
        <div class="brand">
            <div class="brand-icon">+</div>
            <div>
                <div class="brand-name">PHÒNG KHÁM ĐA KHOA</div>
                <div class="brand-caption">Hệ thống quản lý và đặt lịch khám</div>
            </div>
        </div>

        <div class="intro-content">
            <div class="eyebrow">Dành cho bệnh nhân</div>

            <h2>Chăm sóc sức khỏe bắt đầu từ một lịch hẹn.</h2>

            <p>
                Đăng nhập để đặt lịch khám, theo dõi lịch hẹn
                và quản lý thông tin cá nhân.
            </p>
        </div>

        <div class="intro-footer">
            Hệ thống hỗ trợ quản lý lịch khám và thông tin người dùng.<br>
            Vui lòng sử dụng tài khoản bệnh nhân của bạn.
        </div>
    </section>

    <section class="login-panel">
        <div class="panel-heading">
            <h1>Chào mừng bạn</h1>
            <p>Đăng nhập vào tài khoản bệnh nhân của bạn.</p>
        </div>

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
            <a href="{{ route('dang-ky') }}">Đăng ký bệnh nhân</a>
        </div>

        <div class="helper">
            Bạn có thể đăng ký tài khoản bệnh nhân để sử dụng
            chức năng đặt lịch khám.
        </div>

        <div class="footer-note">
            © Phòng khám đa khoa · Hệ thống đặt lịch khám trực tuyến
        </div>
    </section>
</main>
</body>
</html>
