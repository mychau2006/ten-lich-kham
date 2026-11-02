
@extends('layouts.app')

@section('noi-dung')

<style>
    .bac-si-layout {
        display: flex;
        align-items: stretch;
        gap: 16px;
        min-height: 650px;
        width: 100%;
    }

    .bac-si-sidebar {
        flex: 0 0 245px;
        width: 245px;
        padding: 18px 12px;
        background: #edf2ff;
        border: 1px solid #d6e0f5;
        border-radius: 16px;
        overflow: hidden;
        transition: all .25s ease;
    }

    .bac-si-sidebar-title {
        padding: 5px 10px 18px;
        margin-bottom: 12px;
        border-bottom: 1px solid #d8e1f2;
        color: #405b91;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .bac-si-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        margin-bottom: 7px;
        border: 1px solid transparent;
        border-radius: 10px;
        color: #435779;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .bac-si-link i {
        width: 22px;
        font-size: 19px;
        flex-shrink: 0;
    }

    .bac-si-link:hover,
    .bac-si-link.active {
        background: #d7e4ff;
        border-color: #b9cdf6;
        color: #214e9b;
    }

    .bac-si-main {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
    }

    .bac-si-toolbar {
        margin-bottom: 12px;
    }

    .bac-si-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 13px;
        border: 1px solid #d6e0f5;
        border-radius: 8px;
        background: #fff;
        color: #1b3a73;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .bac-si-toggle:hover {
        background: #edf2ff;
        border-color: #b9cdf6;
    }

    /* Khi menu đóng */
    .bac-si-layout.menu-collapsed .bac-si-sidebar {
        display: none;
    }

    .bac-si-layout.menu-collapsed {
        gap: 0;
    }

    @media (max-width: 768px) {
        .bac-si-layout {
            flex-direction: column;
        }

        .bac-si-sidebar {
            width: 100%;
            flex: 0 0 auto;
        }
    }
</style>

{{-- Nút đóng/mở menu --}}
<div class="bac-si-toolbar">
    <button type="button"
            class="bac-si-toggle"
            id="toggleMenuBacSi"
            aria-expanded="true">

        <i class="bi bi-layout-sidebar-inset" id="iconMenuBacSi"></i>

        <span id="textMenuBacSi">Đóng menu</span>
    </button>
</div>

<div class="bac-si-layout" id="bacSiLayout">

    {{-- Menu bên trái --}}
    <aside class="bac-si-sidebar">

        <div class="bac-si-sidebar-title">
            <i class="bi bi-grid-1x2-fill me-2"></i>
            MENU BÁC SĨ
        </div>

        <nav>
            <a href="{{ route('bac-si.tong-quan') }}"
               class="bac-si-link {{ request()->routeIs('bac-si.tong-quan') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Tổng quan</span>
            </a>

            <a href="{{ route('bac-si.lich-lam-viec') }}"
               class="bac-si-link {{ request()->routeIs('bac-si.lich-lam-viec') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i>
                <span>Lịch làm việc</span>
            </a>

            <a href="{{ route('bac-si.danh-sach-cho') }}"
   class="bac-si-link {{ request()->routeIs('bac-si.danh-sach-cho') ? 'active' : '' }}">
    <i class="bi bi-people"></i>
    <span>Danh sách chờ</span>
</a>

        </nav>

    </aside>

    {{-- Nội dung bên phải --}}
    <main class="bac-si-main">
        @yield('bac-si-noi-dung')
    </main>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const layout = document.getElementById('bacSiLayout');
        const button = document.getElementById('toggleMenuBacSi');
        const buttonText = document.getElementById('textMenuBacSi');
        const buttonIcon = document.getElementById('iconMenuBacSi');

        if (!layout || !button) return;

        // Lấy trạng thái menu đã lưu
        let isCollapsed = localStorage.getItem('bacSiMenuCollapsed') === 'true';

        function capNhatMenu() {

            layout.classList.toggle('menu-collapsed', isCollapsed);

            buttonText.textContent = isCollapsed
                ? 'Mở menu'
                : 'Đóng menu';

            buttonIcon.className = isCollapsed
                ? 'bi bi-layout-sidebar'
                : 'bi bi-layout-sidebar-inset';

            button.setAttribute('aria-expanded', String(!isCollapsed));
        }

        // Xử lý khi bấm nút
        button.addEventListener('click', function () {

            isCollapsed = !isCollapsed;

            localStorage.setItem(
                'bacSiMenuCollapsed',
                isCollapsed ? 'true' : 'false'
            );

            capNhatMenu();
        });

        capNhatMenu();
    });
</script>

@endsection
