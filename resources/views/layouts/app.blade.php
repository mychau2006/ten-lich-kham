<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('tieu-de', 'Phòng khám đa khoa')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fc;
            color: #1f2937;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .topbar {
            background: #dbe8fb;
            border-bottom: 1px solid #6f9be0;
            padding: 14px 0;
        }

        .brand-link {
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            color: #1b3a73;
        }

        .brand-link .small {
            font-size: 14px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .menu > a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 10px 22px;
            border-radius: 10px;
            background: #fff;
            border: 1px solid #8fb4f0;
            color: #17458c;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 2px 5px rgba(31, 72, 130, .12);
            transition: background .2s, color .2s, transform .2s;
        }

        .menu > a:hover {
            background: #cbdfff;
            border-color: #6596e8;
            color: #12366b;
            transform: translateY(-2px);
        }

        .menu > a.on {
            background: #245fc0;
            border-color: #245fc0;
            color: #fff;
            box-shadow: 0 4px 10px rgba(36, 95, 192, .25);
        }

        .khung {
            background: #fafbfd;
            border: 1px solid #9aa5b5;
            border-radius: 8px;
            padding: 16px;
            height: 100%;
        }

        .khung h2 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .btn-chinh {
            background: #2f6fd6;
            border-color: #1f5ab8;
            color: #fff;
        }

        .btn-chinh:hover {
            background: #2559ad;
            border-color: #1f5ab8;
            color: #fff;
        }

        /* Menu tài khoản */
        .tai-khoan {
            position: relative;
        }

        .nut-tai-khoan {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fff;
            border-radius: 12px;
            background: #f8fbff;
            color: #315b98;
            font-size: 27px;
            overflow: hidden;
            cursor: pointer;
        }

        .nut-tai-khoan:hover,
        .nut-tai-khoan[aria-expanded="true"] {
            background: #fff;
            color: #17458c;
            border-color: #8fb4f0;
        }

        .menu-tai-khoan {
            width: 258px;
            padding: 8px;
            margin-top: 8px !important;
            border: 1px solid #c7d5e9;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 22px rgba(15, 23, 42, .18);
            overflow: hidden;
        }

        .menu-tai-khoan .muc-tk {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: #fff;
            color: #1f2937;
            font-size: 16px;
            font-weight: 600;
            text-align: left;
            text-decoration: none;
            transition: background .2s, color .2s;
        }

        .menu-tai-khoan .muc-tk i {
            width: 24px;
            color: #315b98;
            font-size: 21px;
        }

        /* Làm mục Cá nhân đậm màu, dễ nhận biết và dễ bấm */
        .menu-tai-khoan .muc-tk.ca-nhan {
            background: #dce9ff;
            border-color: #a9c7f8;
            color: #123e83;
            font-weight: 700;
        }

        .menu-tai-khoan .muc-tk.ca-nhan i {
            color: #174ea6;
        }

        .menu-tai-khoan .muc-tk:hover {
            background: #245fc0;
            border-color: #245fc0;
            color: #fff;
        }

        .menu-tai-khoan .muc-tk:hover i {
            color: #fff;
        }

        .menu-tai-khoan form {
            margin: 5px 0 0;
            padding-top: 5px;
            border-top: 1px solid #e2e8f0;
        }

        .menu-tai-khoan .muc-tk.dang-xuat i {
            color: #b42318;
        }

        .menu-tai-khoan .muc-tk.dang-xuat:hover {
            background: #b42318;
            border-color: #b42318;
            color: #fff;
        }

        .menu-tai-khoan .muc-tk.dang-xuat:hover i {
            color: #fff;
        }

        @media (max-width: 768px) {
            .topbar .container-xl {
                gap: 12px !important;
            }

            .menu {
                width: 100%;
            }

            .menu > a {
                flex: 1;
                padding: 10px 12px;
            }

            .tai-khoan {
                margin-left: auto;
            }

            .menu-tai-khoan {
                width: min(258px, calc(100vw - 24px));
            }
        }
    </style>

    @stack('css')
</head>

<body>
    @php
        $on = trim($__env->yieldContent('active'));
    @endphp

    <header class="topbar">
        <div class="container-xl d-flex align-items-center gap-4 flex-wrap">

            <a href="{{ route('dat-lich') }}" class="brand-link">
                <div class="brand">Phòng khám đa khoa</div>
                <div class="small text-secondary">
                    Hệ thống đặt lịch khám trực tuyến
                </div>
            </a>

            <nav class="menu" aria-label="Điều hướng">
                <a href="{{ route('dat-lich') }}"
                   class="{{ $on === 'dat-lich' ? 'on' : '' }}">
                    Đặt lịch khám
                </a>

                @auth
                    <a href="{{ route('lich-hen') }}"
                       class="{{ $on === 'lich-kham' ? 'on' : '' }}">
                        Lịch khám
                    </a>
                @endauth
            </nav>

            <div class="ms-auto d-flex align-items-center gap-2">
                @auth
                    <div class="dropdown tai-khoan">
                        <button class="nut-tai-khoan"
                                type="button"
                                data-bs-toggle="dropdown"
                                data-bs-auto-close="true"
                                aria-expanded="false"
                                aria-label="Mở menu tài khoản">
                            <i class="bi bi-person-fill"></i>
                        </button>

                        <div class="dropdown-menu dropdown-menu-end menu-tai-khoan">
                            <a href="{{ route('ho-so.index') }}"
                               class="muc-tk ca-nhan">
                                <i class="bi bi-person-circle"></i>
                                <span>Cá nhân</span>
                            </a>

                            <form method="POST" action="{{ route('dang-xuat') }}">
                                @csrf
                                <button type="submit" class="muc-tk dang-xuat">
                                    <i class="bi bi-box-arrow-left"></i>
                                    <span>Đăng xuất</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('dang-nhap') }}"
                       class="btn btn-outline-primary btn-sm">
                        Đăng nhập
                    </a>

                    <a href="{{ route('dang-ky') }}"
                       class="btn btn-chinh btn-sm">
                        Đăng ký
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container-xl py-4">
        @yield('noi-dung')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('script')
</body>
</html>