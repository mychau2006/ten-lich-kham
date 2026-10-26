<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phòng khám đa khoa | Chăm sóc sức khỏe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --primary: #087f8c;
            --primary-dark: #075e68;
            --blue: #2563eb;
            --text: #17324d;
            --muted: #64748b;
            --light: #f3f9fc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Be Vietnam Pro', sans-serif;
            color: var(--text);
            background: #fff;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid #e8f0f4;
        }

        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            margin-right: 10px;
            border-radius: 14px;
            background: #dff7f3;
            color: var(--primary);
            font-size: 25px;
            font-weight: 800;
        }

        .brand-name {
            font-weight: 800;
            font-size: 18px;
            color: var(--primary-dark);
            line-height: 1.3;
        }

        .brand-subtitle {
            font-size: 11px;
            color: var(--muted);
        }

        .btn {
            border-radius: 11px;
            padding: 11px 19px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary-custom {
            background: var(--primary);
            color: #fff;
            border: 1px solid var(--primary);
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: #fff;
        }

        .btn-outline-custom {
            color: var(--primary-dark);
            background: #fff;
            border: 1px solid #cbdde4;
        }

        .btn-outline-custom:hover {
            color: var(--primary-dark);
            background: #eaf8f7;
            border-color: var(--primary);
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 82px 0 76px;
            background:
                radial-gradient(circle at 85% 15%, #c7f5ee 0, transparent 28%),
                linear-gradient(125deg, #f0fbfa 0%, #f3f7ff 60%, #fff 100%);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 290px;
            height: 290px;
            right: -100px;
            bottom: -170px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.07);
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-block;
            padding: 8px 13px;
            margin-bottom: 20px;
            border-radius: 30px;
            background: #dff7f3;
            color: var(--primary-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .hero h1 {
            max-width: 650px;
            margin-bottom: 22px;
            font-size: clamp(34px, 4.3vw, 53px);
            line-height: 1.25;
            letter-spacing: -1.5px;
            font-weight: 800;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero-description {
            max-width: 560px;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.9;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 330px;
        }

        .medical-card {
            width: min(100%, 390px);
            padding: 34px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.86);
            box-shadow: 0 24px 70px rgba(27, 78, 104, 0.12);
        }

        .medical-symbol {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100px;
            height: 100px;
            margin: 0 auto 24px;
            border-radius: 30px;
            background: linear-gradient(135deg, #d9faf2, #dbeafe);
            color: var(--primary);
            font-size: 62px;
            font-weight: 500;
        }

        .medical-card h2 {
            font-size: 23px;
            font-weight: 800;
            text-align: center;
        }

        .medical-card p {
            margin: 10px 0 0;
            color: var(--muted);
            text-align: center;
            line-height: 1.8;
            font-size: 14px;
        }

        .section {
            padding: 70px 0;
        }

        .section-heading {
            margin-bottom: 12px;
            font-size: 30px;
            font-weight: 800;
            text-align: center;
        }

        .section-description {
            max-width: 620px;
            margin: 0 auto 36px;
            color: var(--muted);
            line-height: 1.8;
            text-align: center;
        }

        .service-card {
            height: 100%;
            padding: 26px;
            border: 1px solid #e7eff4;
            border-radius: 20px;
            background: #fff;
            transition: 0.25s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: #b8e7e1;
            box-shadow: 0 15px 35px rgba(23, 50, 77, 0.07);
        }

        .service-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            margin-bottom: 20px;
            border-radius: 16px;
            background: #e2f8f4;
            font-size: 27px;
        }

        .service-card h3 {
            font-size: 18px;
            font-weight: 700;
        }

        .service-card p {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .booking-banner {
            padding: 38px;
            border-radius: 25px;
            color: #fff;
            background: linear-gradient(120deg, #087f8c, #2563eb);
        }

        .booking-banner h2 {
            font-size: 27px;
            font-weight: 800;
        }

        .booking-banner p {
            margin-bottom: 0;
            color: #e0f2fe;
            line-height: 1.8;
        }

        .booking-banner .btn {
            color: var(--primary-dark);
            background: #fff;
            border: 0;
        }

        footer {
            padding: 25px 0;
            border-top: 1px solid #e8f0f4;
            color: var(--muted);
            font-size: 13px;
        }

        @media (max-width: 767px) {
            .hero {
                padding: 55px 0 45px;
            }

            .hero-visual {
                min-height: auto;
                margin-top: 35px;
            }

            .medical-card {
                padding: 27px;
            }

            .section {
                padding: 52px 0;
            }

            .booking-banner {
                padding: 28px 23px;
            }

            .booking-banner .btn {
                margin-top: 22px;
            }
        }

        @media (max-width: 480px) {
            .brand-name {
                font-size: 14px;
            }

            .brand-subtitle {
                font-size: 10px;
            }

            .brand-icon {
                width: 37px;
                height: 37px;
                margin-right: 7px;
            }

            .navbar .container {
                gap: 12px;
            }

            .navbar .btn {
                padding: 9px 11px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<!-- Thanh điều hướng -->
<nav class="navbar sticky-top">
    <div class="container py-2 d-flex flex-wrap align-items-center gap-3">
        <a href="{{ route('trang-chu') }}"
           class="d-flex align-items-center">
            <span class="brand-icon">+</span>
            <span>
                <span class="brand-name d-block">PHÒNG KHÁM ĐA KHOA</span>
                <span class="brand-subtitle">Chăm sóc sức khỏe tận tâm</span>
            </span>
        </a>

        <div class="d-flex flex-wrap gap-2 ms-auto">
            <!-- Đăng nhập bệnh nhân -->
            <a href="{{ route('dang-nhap') }}"
               class="btn btn-primary-custom">
                Đăng nhập bệnh nhân
            </a>

            <!-- Đăng nhập nhân viên: route riêng -->
            <a href="{{ route('dang-nhap-nhan-vien') }}"
               class="btn btn-outline-custom">
                Dành cho nhân viên
            </a>
        </div>
    </div>
</nav>

<!-- Phần giới thiệu chính -->
<section class="hero">
    <div class="container hero-content">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="eyebrow">SỨC KHỎE CỦA BẠN LÀ ƯU TIÊN</span>

                <h1>
                    Chăm sóc sức khỏe,
                    <span>bắt đầu từ hôm nay.</span>
                </h1>

                <p class="hero-description">
                    Chủ động lựa chọn bác sĩ và thời gian khám phù hợp.
                    Đặt lịch trực tuyến thuận tiện, giúp bạn dễ dàng
                    sắp xếp thời gian chăm sóc sức khỏe cho bản thân
                    và gia đình.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('dat-lich') }}"
                       class="btn btn-primary-custom">
                        Đặt lịch khám <span aria-hidden="true">→</span>
                    </a>

                    <a href="#dich-vu"
                       class="btn btn-outline-custom">
                        Tìm hiểu dịch vụ
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual">
                    <div class="medical-card">
                        <div class="medical-symbol">+</div>
                        <h2>Đồng hành cùng sức khỏe</h2>
                        <p>
                            Đặt lịch thuận tiện · Thông tin rõ ràng ·
                            Chủ động thời gian
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dịch vụ -->
<section class="section" id="dich-vu">
    <div class="container">
        <h2 class="section-heading">Dịch vụ của chúng tôi</h2>

        <p class="section-description">
            Hỗ trợ bạn chủ động hơn trong quá trình đăng ký lịch khám
            và theo dõi các thông tin liên quan.
        </p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">🩺</div>
                    <h3>Khám bệnh</h3>
                    <p>
                        Tìm hiểu thông tin bác sĩ và lựa chọn lịch khám
                        phù hợp với nhu cầu.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">📅</div>
                    <h3>Đặt lịch trực tuyến</h3>
                    <p>
                        Xem lịch làm việc, chọn khung giờ còn chỗ
                        và đăng ký lịch khám trực tuyến.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">📋</div>
                    <h3>Quản lý lịch hẹn</h3>
                    <p>
                        Theo dõi lịch hẹn cá nhân và thực hiện
                        các thao tác trên lịch hẹn của mình.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kêu gọi đặt lịch -->
<section class="pb-5">
    <div class="container">
        <div class="booking-banner">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2>Sẵn sàng đặt lịch khám?</h2>
                    <p>
                        Chọn thời gian phù hợp và chủ động lên kế hoạch
                        chăm sóc sức khỏe của bạn.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('dat-lich') }}"
                       class="btn btn-lg">
                        Đặt lịch ngay →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container text-center">
        © {{ date('Y') }} Phòng khám đa khoa.
        Chăm sóc sức khỏe bằng sự tận tâm.
    </div>
</footer>

</body>
</html>
