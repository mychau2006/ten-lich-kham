
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập nhân viên - Phòng khám đa khoa</title>

    <style>
        * { box-sizing: border-box; }

        :root {
            --primary: #3155a6;
            --primary-dark: #25458d;
            --text: #18304f;
            --muted: #718096;
            --border: #dce5f0;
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
                radial-gradient(circle at 10% 10%, #e0eaff 0, transparent 35%),
                radial-gradient(circle at 90% 90%, #e6eafa 0, transparent 35%),
                #f5f7fc;
        }

        .page {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            background: #fff;
            border: 1px solid #e5eaf2;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 24px 70px rgba(35, 58, 105, .12);
        }

        .intro {
            padding: 48px 38px;
            color: white;
            background: linear-gradient(150deg, #233d73, #3155a6 58%, #5476bd);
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
            color: #d8e4ff;
            margin-top: 2px;
        }

        .intro-content { margin: 52px 0; }

        .eyebrow {
            color: #d5e1ff;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .intro h2 {
            margin: 0 0 18px;
            font-size: clamp(28px, 3vw, 37px);
            line-height: 1.3;
        }

        .intro p {
            margin: 0;
            color: #e0e8fa;
            font-size: 14px;
            line-height: 1.9;
        }

        .intro-footer {
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.2);
            color: #d8e4ff;
            font-size: 12px;
            line-height: 1.8;
        }

        .login-panel { padding: 46px 48px; }

        .panel-heading { margin-bottom: 30px; }

        .panel-heading h1 {
            font-size: 29px;
            margin: 0 0 9px;
            letter-spacing: -.5px;
        }

        .panel-heading p {
            color: var(--muted);
            margin: 0;
            font-size: 14px;
            line-height: 1.8;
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

        .form-group { margin-bottom: 20px; }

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
            background: #fbfdff;
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(49,85,166,.1);
        }

        input::placeholder { color: #a0acb8; }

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

        .helper {
            margin-top: 23px;
            padding: 14px 15px;
            border-radius: 10px;
            background: #f2f5fb;
            color: #596b88;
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

            .intro-content { margin: 30px 0 24px; }
            .intro h2 { font-size: 26px; }
            .intro-footer { display: none; }
            .login-panel { padding: 32px 27px; }
        }

        @media (max-width: 380px) {
            .login-panel { padding: 27px 20px; }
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
            <div class="eyebrow">Cổng thông tin nhân viên</div>
            <h2>Không gian làm việc dành cho nhân sự phòng khám.</h2>
            <p>
                Đăng nhập để truy cập các chức năng theo nhiệm vụ
                và quyền hạn được cấp trong hệ thống.
            </p>
        </div>

        <div class="intro-footer">
            Tài khoản nhân viên được quản trị viên tạo và quản lý.<br>
            Vui lòng bảo mật thông tin đăng nhập của bạn.
        </div>
    </section>

    <section class="login-panel">
        <div class="panel-heading">
            <h1>Đăng nhập nhân viên</h1>
            <p>
                Sử dụng số điện thoại và mật khẩu của tài khoản
                được cấp để tiếp tục.
            </p>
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

        <form method="POST" action="{{ route('dang-nhap-nhan-vien.xu-ly') }}">
            @csrf

            <div class="form-group">
                <label for="so_dien_thoai">Số điện thoại</label>
                <input
                    type="tel"
                    id="so_dien_thoai"
                    name="so_dien_thoai"
                    value="{{ old('so_dien_thoai') }}"
                    placeholder="Nhập số điện thoại nhân viên"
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
                Đăng nhập hệ thống
            </button>
        </form>

        <div class="helper">
            Tài khoản nhân viên do quản trị viên cấp.
            Nếu chưa có tài khoản hoặc gặp sự cố khi đăng nhập,
            vui lòng liên hệ Admin để được hỗ trợ.
        </div>

        <div class="footer-note">
            © Phòng khám đa khoa · Hệ thống quản lý phòng khám
        </div>
    </section>
</main>
</body>
</html>
