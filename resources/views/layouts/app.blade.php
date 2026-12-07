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

        /* ==================== MENU TRÊN CÙNG ==================== */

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

        /* ==================== MENU TÀI KHOẢN ==================== */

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

        /* Số thông báo chưa đọc */
        .so-thong-bao {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            margin-left: 6px;
            border-radius: 10px;
            background: #dc3545;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        /* ==================== THANH BÊN 3 TRANG QUẢN LÝ ==================== */

        .admin-quan-ly-layout {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 24px 24px 24px 12px;
}

        .admin-quan-ly-sidebar {
            flex: 0 0 250px;
            width: 250px;
            min-width: 0;
            align-self: stretch;
            min-height: 430px;
            padding: 18px 12px;
            background: #edf2ff;
            border: 1px solid #d6e0f5;
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(65, 91, 145, .07);
            transition: width .25s ease, flex-basis .25s ease;
        }

        .admin-sidebar-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 2px 10px 18px;
            margin-bottom: 12px;
            border-bottom: 1px solid #d8e1f2;
            color: #405b91;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
            overflow: hidden;
        }

        .admin-sidebar-heading i {
            font-size: 21px;
            color: #718ac4;
            flex-shrink: 0;
        }

        .admin-sidebar-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 38px;
            margin-bottom: 14px;
            border: 1px solid #d4def3;
            border-radius: 10px;
            background: #fff;
            color: #536b9b;
            cursor: pointer;
            transition: background .2s, color .2s;
        }

        .admin-sidebar-toggle:hover {
            background: #dce7ff;
            color: #254f9a;
        }

        .admin-sidebar-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 48px;
            padding: 11px 13px;
            border: 1px solid transparent;
            border-radius: 12px;
            color: #435779;
            background: transparent;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            transition: background .2s, color .2s, border-color .2s;
        }

        .admin-sidebar-link i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            min-width: 22px;
            font-size: 19px;
        }

        .admin-sidebar-link:hover {
            background: #e1eaff;
            border-color: #d0def8;
            color: #244f9e;
        }

        .admin-sidebar-link.active {
            background: #d7e4ff;
            border-color: #b9cdf6;
            color: #214e9b;
            box-shadow: 0 3px 8px rgba(65, 105, 190, .08);
        }

        .admin-sidebar-link.active i {
            color: #315fba;
        }

        .admin-quan-ly-main {
            flex: 1 1 0;
            min-width: 0;
            padding: 0;
        }

        /* Trạng thái thu gọn */
        .admin-quan-ly-layout.sidebar-collapsed .admin-quan-ly-sidebar {
            flex-basis: 76px;
            width: 76px;
            padding-right: 9px;
            padding-left: 9px;
        }

        .admin-quan-ly-layout.sidebar-collapsed .admin-sidebar-heading {
            justify-content: center;
            padding-right: 0;
            padding-left: 0;
        }

        .admin-quan-ly-layout.sidebar-collapsed .admin-sidebar-heading span,
        .admin-quan-ly-layout.sidebar-collapsed .admin-sidebar-link span {
            display: none;
        }

        .admin-quan-ly-layout.sidebar-collapsed .admin-sidebar-link {
            justify-content: center;
            padding-right: 8px;
            padding-left: 8px;
        }

        .admin-quan-ly-layout.sidebar-collapsed .admin-sidebar-link i {
            font-size: 21px;
        }

        /* ==================== RESPONSIVE ==================== */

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

            .admin-quan-ly-layout {
                gap: 12px;
                padding: 16px 10px;
            }

            .admin-quan-ly-sidebar {
                flex-basis: 76px;
                width: 76px;
                padding: 12px 8px;
            }

            .admin-sidebar-heading {
                justify-content: center;
                padding: 2px 0 14px;
            }

            .admin-sidebar-heading span,
            .admin-sidebar-link span {
                display: none;
            }

            .admin-sidebar-link {
                justify-content: center;
                padding: 10px 6px;
            }

            .admin-sidebar-link i {
                font-size: 21px;
            }

            .admin-sidebar-toggle {
                min-height: 36px;
            }

            .admin-quan-ly-layout.sidebar-collapsed .admin-quan-ly-sidebar {
                flex-basis: 64px;
                width: 64px;
            }
        }
    </style>

    @stack('css')
</head>

<body>
    @php
        $on = trim($__env->yieldContent('active'));
        $vaiTro = auth()->check() ? auth()->user()->vai_tro : null;

        /*
         * Chỉ hiển thị sidebar tại 3 trang danh sách quản lý.
         * Các trang khác tiếp tục sử dụng layout bình thường.
         */
        $hienSidebarQuanLy = auth()->check()
            && $vaiTro === 'admin'
            && request()->routeIs(
                'admin.tai-khoan.index',
                'admin.chuyen-khoa.index',
                'admin.bac-si.index',
                'admin.phong-kham.index',
                'admin.thuoc.index'
            );

        /*
         * Đếm thông báo chưa đọc của bệnh nhân.
         * Tránh làm hỏng giao diện nếu bảng chưa tồn tại.
         */
        $soThongBaoChuaDoc = 0;

        if (auth()->check() && $vaiTro === 'benh_nhan') {
            try {
                $soThongBaoChuaDoc = \Illuminate\Support\Facades\DB::table('thong_bao')
                    ->where('ma_tk', auth()->user()->ma_tk)
                    ->where('da_doc', false)
                    ->count();
            } catch (\Throwable $e) {
                $soThongBaoChuaDoc = 0;
            }
        }
    @endphp

    <header class="topbar">
        <div class="container-xl d-flex align-items-center gap-4 flex-wrap">

            {{-- Logo --}}
            <a href="{{ $vaiTro === 'admin'
                ? route('admin.tai-khoan.index')
                : route('trang-chu') }}"
               class="brand-link">
                <div class="brand">Phòng khám đa khoa</div>
                <div class="small text-secondary">
                    Hệ thống đặt lịch khám trực tuyến
                </div>
            </a>

            {{-- Menu điều hướng theo vai trò --}}
            <nav class="menu" aria-label="Điều hướng">
                @auth
                    @if ($vaiTro === 'admin')
                        <a href="{{ route('admin.lich-lam-viec.index') }}"
                           class="{{ request()->routeIs('admin.lich-lam-viec.*') ? 'on' : '' }}">
                            <i class="bi bi-calendar-week me-2"></i>
                            Lịch làm việc
                        </a>

                        <a href="{{ route('qt.lich-hen.ds') }}"
                           class="{{ request()->routeIs('qt.lich-hen.*') ? 'on' : '' }}">
                            <i class="bi bi-calendar-check me-2"></i>
                            Quản lý lịch hẹn
                        </a>

                        <a href="{{ route('admin.thong-ke') }}"
   class="{{ request()->routeIs('admin.thong-ke') ? 'on' : '' }}">
    <i class="bi bi-bar-chart-line me-2"></i>
    Thống kê
</a>

                        <a href="{{ route('admin.tai-khoan.index') }}"
                           class="{{ request()->routeIs('admin.tai-khoan.*') ? 'on' : '' }}">
                            <i class="bi bi-gear-fill me-2"></i>
                            Quản lý tài khoản
                        </a>

                        <a href="{{ route('qt.ca') }}"
                           class="{{ request()->routeIs('qt.ca*') ? 'on' : '' }}">
                            <i class="bi bi-calendar2-check me-2"></i>
                            Quản trị ca làm việc
                        </a>

                    @elseif ($vaiTro === 'benh_nhan')
                        <a href="{{ route('dat-lich') }}"
                           class="{{ $on === 'dat-lich' ? 'on' : '' }}">
                            Đặt lịch khám
                        </a>

                        <a href="{{ route('lich-hen') }}"
                           class="{{ $on === 'lich-kham' ? 'on' : '' }}">
                            Lịch khám
                        </a>

                            <a href="{{ route('benh-nhan.lich-su-kham') }}"
        class="{{ $on === 'lich-su-kham' ? 'on' : '' }}">
        <i class="bi bi-clock-history me-2"></i>
        Lịch sử khám
    </a>

                        {{-- Thông báo của bệnh nhân --}}
                        <a href="{{ route('thong-bao') }}"
                           class="{{ request()->routeIs('thong-bao') ? 'on' : '' }}">
                            <i class="bi bi-bell me-2"></i>
                            Thông báo

                            @if ($soThongBaoChuaDoc > 0)
                                <span class="so-thong-bao">
                                    {{ $soThongBaoChuaDoc }}
                                </span>
                            @endif
                        </a>
                    @endif
                @else
                    <a href="{{ route('trang-chu') }}"
                       class="{{ request()->routeIs('trang-chu') ? 'on' : '' }}">
                        Trang chủ
                    </a>

                    <a href="{{ route('dat-lich') }}"
                       class="{{ request()->routeIs('dat-lich') ? 'on' : '' }}">
                        Đặt lịch khám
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
                            @if ($vaiTro === 'admin')
                                <div class="px-3 py-2 border-bottom mb-2">
                                    <div class="fw-bold">Tài khoản Admin</div>
                                    <small class="text-muted">
                                        {{ auth()->user()->ma_tk }}
                                    </small>
                                </div>

                                <a href="{{ route('admin.tai-khoan.index') }}"
                                   class="muc-tk ca-nhan">
                                    <i class="bi bi-gear-fill"></i>
                                    <span>Quản lý tài khoản</span>
                                </a>

                            @elseif ($vaiTro === 'benh_nhan')
                                <a href="{{ route('ho-so.index') }}"
                                   class="muc-tk ca-nhan">
                                    <i class="bi bi-person-circle"></i>
                                    <span>Cá nhân</span>
                                </a>

                                <a href="{{ route('lich-hen') }}" class="muc-tk">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Lịch khám của tôi</span>
                                </a>

                            @else
                                <div class="px-3 py-2">
                                    <div class="fw-bold">Tài khoản nhân viên</div>
                                    <small class="text-muted">
                                        {{ auth()->user()->ma_tk }}
                                    </small>
                                </div>
                            @endif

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

    @if ($hienSidebarQuanLy)
        <div class="admin-quan-ly-layout" id="adminQuanLyLayout">

            {{-- Thanh bên trái --}}
            <aside class="admin-quan-ly-sidebar" aria-label="Menu quản lý">
                <div class="admin-sidebar-heading">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Quản lý</span>
                </div>

                <button type="button"
                        class="admin-sidebar-toggle"
                        id="adminSidebarToggle"
                        aria-label="Thu gọn hoặc mở rộng thanh bên"
                        aria-expanded="true"
                        title="Thu gọn hoặc mở rộng">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>

                <nav class="admin-sidebar-links" aria-label="Các trang quản lý">
                    <a href="{{ route('admin.tai-khoan.index') }}"
                       class="admin-sidebar-link {{ request()->routeIs('admin.tai-khoan.index') ? 'active' : '' }}"
                       title="Quản lý tài khoản"
                       @if(request()->routeIs('admin.tai-khoan.index')) aria-current="page" @endif>
                        <i class="bi bi-person-gear"></i>
                        <span>Quản lý tài khoản</span>
                    </a>

                    <a href="{{ route('admin.chuyen-khoa.index') }}"
                       class="admin-sidebar-link {{ request()->routeIs('admin.chuyen-khoa.index') ? 'active' : '' }}"
                       title="Quản lý chuyên khoa"
                       @if(request()->routeIs('admin.chuyen-khoa.index')) aria-current="page" @endif>
                        <i class="bi bi-hospital"></i>
                        <span>Quản lý chuyên khoa</span>
                    </a>

                    <a href="{{ route('admin.bac-si.index') }}"
                       class="admin-sidebar-link {{ request()->routeIs('admin.bac-si.index') ? 'active' : '' }}"
                       title="Quản lý nhân viên"
                       @if(request()->routeIs('admin.bac-si.index')) aria-current="page" @endif>
                        <i class="bi bi-people"></i>
                        <span>Quản lý nhân viên</span>
                    </a>

                    <a href="{{ route('admin.phong-kham.index') }}"
                       class="admin-sidebar-link {{ request()->routeIs('admin.phong-kham.index') ? 'active' : '' }}"
                       title="Quản lý phòng khám"
                       @if(request()->routeIs('admin.phong-kham.index')) aria-current="page" @endif>
                        <i class="bi bi-door-open"></i>
                        <span>Quản lý phòng khám</span>
                    </a>

                    <a href="{{ route('admin.thuoc.index') }}"
                       class="admin-sidebar-link {{ request()->routeIs('admin.thuoc.index') ? 'active' : '' }}"
                       title="Quản lý danh mục thuốc"
                       @if(request()->routeIs('admin.thuoc.index')) aria-current="page" @endif>
                        <i class="bi bi-capsule"></i>
                        <span>Quản lý thuốc</span>
                    </a>
                </nav>
            </aside>

            {{-- Nội dung trang tự giãn theo chiều rộng còn lại --}}
            <main class="admin-quan-ly-main">
                @yield('noi-dung')
            </main>
        </div>
    @else
        {{-- Các trang khác giữ nguyên bố cục cũ --}}
        <main class="container-xl py-4">
            @yield('noi-dung')
        </main>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const layout = document.getElementById('adminQuanLyLayout');
            const toggle = document.getElementById('adminSidebarToggle');

            // Chỉ chạy trên 3 trang quản lý có thanh bên.
            if (!layout || !toggle) {
                return;
            }

            const storageKey = 'adminQuanLySidebarCollapsed';

            function capNhatTrangThaiThuGon(isCollapsed) {
                layout.classList.toggle('sidebar-collapsed', isCollapsed);
                toggle.setAttribute('aria-expanded', String(!isCollapsed));

                toggle.innerHTML = isCollapsed
                    ? '<i class="bi bi-layout-sidebar"></i>'
                    : '<i class="bi bi-layout-sidebar-inset"></i>';

                toggle.title = isCollapsed
                    ? 'Mở rộng thanh bên'
                    : 'Thu gọn thanh bên';
            }

            // Khôi phục trạng thái thu gọn trước đó nếu trình duyệt cho phép.
            try {
                capNhatTrangThaiThuGon(
                    localStorage.getItem(storageKey) === 'true'
                );
            } catch (e) {
                capNhatTrangThaiThuGon(false);
            }

            toggle.addEventListener('click', function () {
                const isCollapsed =
                    !layout.classList.contains('sidebar-collapsed');

                capNhatTrangThaiThuGon(isCollapsed);

                try {
                    localStorage.setItem(storageKey, String(isCollapsed));
                } catch (e) {
                    // Sidebar vẫn hoạt động nếu không lưu được trạng thái.
                }
            });
        });
    </script>

    @stack('script')
</body>
</html>