@extends('layouts.app')

@section('tieu-de', 'Quản lý tài khoản')

@push('css')
<style>
    .account-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: 30px 24px 42px;
        color: #172b4d;
    }

    .account-page * {
        box-sizing: border-box;
    }

    .account-heading {
        margin-bottom: 26px;
    }

    .account-heading h1 {
        margin: 0 0 8px;
        font-size: clamp(24px, 3vw, 30px);
        font-weight: 750;
        letter-spacing: -.5px;
    }

    .account-heading p {
        margin: 0;
        color: #64748b;
        font-size: 15px;
    }

    /* Các nút điều hướng trên trang tài khoản */
    .account-page-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .account-page-actions .account-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: background .15s, border-color .15s, color .15s;
    }

    .account-panel {
        margin-bottom: 24px;
        overflow: hidden;
        border: 1px solid #e5ebf3;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 5px 24px rgba(35, 61, 96, .045);
    }

    .account-panel-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-size: 19px;
        font-weight: 700;
    }

    .heading-icon {
        color: #2563eb;
        font-size: 24px;
    }

    .filter-panel {
        padding: 24px;
    }

    .filter-form {
        display: grid;
        grid-template-columns:
            minmax(220px, 2fr)
            minmax(150px, 1.15fr)
            minmax(150px, .9fr)
            auto;
        gap: 16px;
        align-items: end;
        margin-top: 22px;
    }

    .filter-field {
        min-width: 0;
    }

    .filter-field label {
        display: block;
        margin-bottom: 9px;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .filter-field input,
    .filter-field select {
        width: 100%;
        min-height: 46px;
        padding: 10px 13px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: #172b4d;
        font: inherit;
        font-size: 14px;
        transition: border-color .15s, box-shadow .15s;
    }

    .filter-field input:focus,
    .filter-field select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .account-btn {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.3;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .15s, border-color .15s, color .15s;
    }

    .account-btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .account-btn-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .account-btn-light {
        border-color: #dbe3ee;
        background: #fff;
        color: #334155;
    }

    .account-btn-light:hover {
        background: #f8fafc;
        color: #172b4d;
    }

    .account-btn-lock {
        min-width: 92px;
        border-color: #fecaca;
        background: #fff;
        color: #dc2626;
    }

    .account-btn-lock:hover {
        background: #fff1f2;
    }

    .account-btn-unlock {
        min-width: 92px;
        border-color: #bbf7d0;
        background: #fff;
        color: #15803d;
    }

    .account-btn-unlock:hover {
        background: #f0fdf4;
    }

    .account-btn:disabled {
        opacity: .6;
        cursor: wait;
    }

    .account-alert {
        margin-bottom: 20px;
        padding: 13px 16px;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        background: #f0fdf4;
        color: #166534;
    }

    .account-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #991b1b;
    }

    .account-list-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 23px 26px;
    }

    .account-list-header h2 {
        margin: 0 0 7px;
        font-size: 20px;
        font-weight: 750;
    }

    .account-list-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .account-total {
        color: #64748b;
        font-size: 14px;
        white-space: nowrap;
    }

    .account-total strong {
        color: #172b4d;
        font-size: 16px;
    }

    .account-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .account-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        white-space: nowrap;
    }

    .account-table thead th {
        padding: 15px 18px;
        border-top: 1px solid #edf1f6;
        border-bottom: 1px solid #e5ebf3;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    .account-table tbody td {
        padding: 16px 18px;
        border-bottom: 1px solid #edf1f6;
        background: #fff;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .account-table tbody tr:last-child td {
        border-bottom: none;
    }

    .account-table tbody tr:hover td {
        background: #f8fbff;
    }

    .account-table .account-code {
        color: #172b4d;
        font-weight: 750;
    }

    .account-role,
    .account-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 650;
    }

    .account-role {
        background: #f1f5f9;
        color: #475569;
    }

    .account-status::before {
        width: 6px;
        height: 6px;
        flex: 0 0 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .account-status-active {
        background: #ecfdf3;
        color: #15803d;
    }

    .account-status-locked {
        background: #fff1f2;
        color: #be123c;
    }

    .account-status-other {
        background: #f1f5f9;
        color: #64748b;
    }

    .account-self {
        color: #64748b;
        font-size: 12px;
    }

    .account-empty {
        padding: 42px 20px !important;
        text-align: center;
        white-space: normal;
    }

    .account-empty strong {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 15px;
    }

    .account-empty span {
        color: #64748b;
    }

    .account-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 18px 24px;
        border-top: 1px solid #edf1f6;
        background: #fff;
    }

    .account-pagination-info {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.5;
        white-space: nowrap;
    }

    .account-pagination-nav {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        flex-wrap: wrap;
    }

    .account-pagination-link,
    .account-pagination-current,
    .account-pagination-disabled {
        display: inline-flex;
        min-width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        padding: 0 12px;
        border: 1px solid #dce4ef;
        border-radius: 9px;
        background: #fff;
        color: #475569;
        font-size: 13px;
        line-height: 1;
        text-decoration: none;
        white-space: nowrap;
        transition: background .18s, border-color .18s, color .18s;
    }

    .account-pagination-link:hover {
        border-color: #93b4fb;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .account-pagination-current {
        border-color: #2563eb;
        background: #2563eb;
        color: #fff;
        font-weight: 700;
    }

    .account-pagination-disabled {
        background: #f8fafc;
        color: #cbd5e1;
        cursor: not-allowed;
    }

    .account-modal {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .52);
    }

    .account-modal.show {
        display: flex;
    }

    .account-modal-box {
        width: 100%;
        max-width: 430px;
        padding: 28px;
        border: 1px solid #e5ebf3;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .2);
    }

    .account-modal-icon {
        display: flex;
        width: 44px;
        height: 44px;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        border-radius: 12px;
        background: #fff1f2;
        color: #be123c;
        font-size: 22px;
        font-weight: 800;
    }

    .account-modal-box h2 {
        margin: 0 0 10px;
        font-size: 21px;
        font-weight: 750;
    }

    .account-modal-box p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.65;
    }

    .account-modal-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 25px;
    }

    @media (max-width: 1050px) {
        .filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .account-page {
            padding: 22px 12px 30px;
        }

        .account-page-actions {
            gap: 8px;
        }

        .account-page-actions .account-btn {
            flex: 1 1 auto;
            white-space: normal;
            text-align: center;
        }

        .filter-panel {
            padding: 18px;
        }

        .filter-form {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }

        .filter-actions {
            grid-column: auto;
        }

        .filter-actions .account-btn {
            flex: 1;
        }

        .account-list-header {
            padding: 19px;
        }

        .account-table thead th,
        .account-table tbody td {
            padding: 13px 14px;
        }

        .account-pagination {
            flex-direction: column;
            align-items: center;
            padding: 16px;
        }

        .account-pagination-info {
            text-align: center;
            white-space: normal;
        }

        .account-pagination-nav {
            justify-content: center;
        }

        .account-pagination-link,
        .account-pagination-current,
        .account-pagination-disabled {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
        }

        .account-modal-box {
            padding: 22px;
        }
    }
</style>
@endpush

@section('noi-dung')
<div class="account-page">

    <header class="account-heading">
        <h1>Quản lý tài khoản</h1>
        <p>Quản lý thông tin, vai trò và trạng thái tài khoản.</p>

        <div class="account-page-actions">

            <a
                href="{{ route('admin.chuyen-khoa.index') }}"
                class="account-btn account-btn-light"
            >
                Quản lý chuyên khoa
            </a>

            <a
                href="{{ route('admin.bac-si.index') }}"
                class="account-btn account-btn-light"
            >
                Quản lý nhân viên
            </a>
        </div>
    </header>

    @if (session('thong_bao'))
        <div class="account-alert" role="status">
            {{ session('thong_bao') }}
        </div>
    @endif

    @if (session('loi'))
        <div class="account-alert account-alert-error" role="alert">
            {{ session('loi') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="account-alert account-alert-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Tìm kiếm và lọc tài khoản --}}
    <section class="account-panel filter-panel">
        <h2 class="account-panel-heading">
            <span class="heading-icon" aria-hidden="true">⌕</span>
            Tìm kiếm và lọc
        </h2>

        <form
            method="GET"
            action="{{ route('admin.tai-khoan.index') }}"
            class="filter-form"
        >
            <div class="filter-field">
                <label for="tu_khoa">Từ khóa</label>
                <input
                    type="text"
                    id="tu_khoa"
                    name="tu_khoa"
                    value="{{ request('tu_khoa') }}"
                    placeholder="Mã tài khoản, email, số điện thoại"
                >
            </div>

            <div class="filter-field">
                <label for="vai_tro">Vai trò</label>
                <select id="vai_tro" name="vai_tro">
                    <option value="">Tất cả vai trò</option>

                    <option value="admin"
                        @selected(request('vai_tro') === 'admin')>
                        Admin
                    </option>

                    <option value="le_tan"
                        @selected(request('vai_tro') === 'le_tan')>
                        Lễ tân
                    </option>

                    <option value="bac_si"
                        @selected(request('vai_tro') === 'bac_si')>
                        Bác sĩ
                    </option>

                    <option value="benh_nhan"
                        @selected(request('vai_tro') === 'benh_nhan')>
                        Bệnh nhân
                    </option>
                </select>
            </div>

            <div class="filter-field">
                <label for="trang_thai">Trạng thái</label>
                <select id="trang_thai" name="trang_thai">
                    <option value="">Tất cả trạng thái</option>

                    <option value="hoat_dong"
                        @selected(request('trang_thai') === 'hoat_dong')>
                        Hoạt động
                    </option>

                    <option value="bi_khoa"
                        @selected(request('trang_thai') === 'bi_khoa')>
                        Bị khóa
                    </option>
                </select>
            </div>

            <div class="filter-actions">
                <button
                    type="submit"
                    class="account-btn account-btn-primary"
                >
                    Tìm kiếm
                </button>

                <a
                    href="{{ route('admin.tai-khoan.index') }}"
                    class="account-btn account-btn-light"
                >
                    Xóa lọc
                </a>
            </div>
        </form>
    </section>

    {{-- Danh sách tài khoản --}}
    <section class="account-panel">
        <div class="account-list-header">
            <div>
                <h2>Danh sách tài khoản</h2>
                <p>Xem và cập nhật trạng thái tài khoản.</p>
            </div>

            <div class="account-total">
                Tổng cộng
                <strong>{{ $taiKhoans->total() }}</strong>
                tài khoản
            </div>
        </div>

        <div class="account-table-wrap">
            <table class="account-table">
                <thead>
                    <tr>
                        <th>Mã tài khoản</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th style="text-align: center;">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($taiKhoans as $taiKhoan)
                        <tr>
                            <td class="account-code">
                                {{ $taiKhoan->ma_tk }}
                            </td>

                            <td>
                                {{ $taiKhoan->email ?: '—' }}
                            </td>

                            <td>
                                {{ $taiKhoan->so_dien_thoai ?: '—' }}
                            </td>

                            <td>
                                <span class="account-role">
                                    @switch($taiKhoan->vai_tro)
                                        @case('admin')
                                            Admin
                                            @break

                                        @case('le_tan')
                                            Lễ tân
                                            @break

                                        @case('bac_si')
                                            Bác sĩ
                                            @break

                                        @case('benh_nhan')
                                            Bệnh nhân
                                            @break

                                        @default
                                            {{ $taiKhoan->vai_tro }}
                                    @endswitch
                                </span>
                            </td>

                            <td>
                                @if ($taiKhoan->trang_thai === 'hoat_dong')
                                    <span class="account-status account-status-active">
                                        Hoạt động
                                    </span>
                                @elseif ($taiKhoan->trang_thai === 'bi_khoa')
                                    <span class="account-status account-status-locked">
                                        Bị khóa
                                    </span>
                                @else
                                    <span class="account-status account-status-other">
                                        {{ $taiKhoan->trang_thai }}
                                    </span>
                                @endif
                            </td>

                            <td style="text-align: center;">
                                @if (
                                    (string) auth()->user()->getAuthIdentifier()
                                    === (string) $taiKhoan->ma_tk
                                )
                                    <span class="account-self">
                                        Tài khoản của bạn
                                    </span>

                                @elseif (
                                    in_array(
                                        $taiKhoan->trang_thai,
                                        ['hoat_dong', 'bi_khoa']
                                    )
                                )
                                    <form
                                        id="form-trang-thai-{{ $loop->index }}"
                                        method="POST"
                                        action="{{ route(
                                            'admin.tai-khoan.doi-trang-thai',
                                            $taiKhoan->ma_tk
                                        ) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="trang_thai"
                                            value="{{ $taiKhoan->trang_thai === 'hoat_dong'
                                                ? 'bi_khoa'
                                                : 'hoat_dong' }}"
                                        >

                                        <button
                                            type="button"
                                            class="account-btn {{
                                                $taiKhoan->trang_thai === 'hoat_dong'
                                                    ? 'account-btn-lock'
                                                    : 'account-btn-unlock'
                                            }}"
                                            data-form-id="form-trang-thai-{{ $loop->index }}"
                                            data-action="{{ $taiKhoan->trang_thai === 'hoat_dong'
                                                ? 'khoa'
                                                : 'mo-khoa' }}"
                                            data-ma-tk="{{ $taiKhoan->ma_tk }}"
                                        >
                                            {{ $taiKhoan->trang_thai === 'hoat_dong'
                                                ? 'Khóa'
                                                : 'Mở khóa' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="account-self">
                                        Không thể thao tác
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="account-empty">
                                <strong>Không tìm thấy tài khoản</strong>
                                <span>
                                    Thử thay đổi từ khóa hoặc điều kiện lọc.
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Phân trang --}}
        @if ($taiKhoans->hasPages())
            <div class="account-pagination">
                <p class="account-pagination-info">
                    Hiển thị
                    {{ $taiKhoans->firstItem() }}–{{ $taiKhoans->lastItem() }}
                    trong {{ $taiKhoans->total() }} tài khoản
                </p>

                <nav
                    class="account-pagination-nav"
                    aria-label="Phân trang"
                >
                    @if ($taiKhoans->onFirstPage())
                        <span
                            class="account-pagination-disabled"
                            aria-disabled="true"
                        >
                            &lsaquo; Trước
                        </span>
                    @else
                        <a
                            class="account-pagination-link"
                            href="{{ $taiKhoans->previousPageUrl() }}"
                            rel="prev"
                        >
                            &lsaquo; Trước
                        </a>
                    @endif

                    @foreach (
                        $taiKhoans->getUrlRange(
                            max(1, $taiKhoans->currentPage() - 1),
                            min(
                                $taiKhoans->lastPage(),
                                $taiKhoans->currentPage() + 1
                            )
                        ) as $page => $url
                    )
                        @if ($page == $taiKhoans->currentPage())
                            <span
                                class="account-pagination-current"
                                aria-current="page"
                            >
                                {{ $page }}
                            </span>
                        @else
                            <a
                                class="account-pagination-link"
                                href="{{ $url }}"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if ($taiKhoans->hasMorePages())
                        <a
                            class="account-pagination-link"
                            href="{{ $taiKhoans->nextPageUrl() }}"
                            rel="next"
                        >
                            Sau &rsaquo;
                        </a>
                    @else
                        <span
                            class="account-pagination-disabled"
                            aria-disabled="true"
                        >
                            Sau &rsaquo;
                        </span>
                    @endif
                </nav>
            </div>
        @endif
    </section>
</div>

{{-- Hộp xác nhận khóa hoặc mở khóa --}}
<div
    class="account-modal"
    id="xacNhanTrangThai"
    role="dialog"
    aria-modal="true"
    aria-labelledby="xacNhanTrangThaiLabel"
    aria-describedby="noiDungXacNhan"
>
    <div class="account-modal-box">
        <div
            class="account-modal-icon"
            id="bieuTuongXacNhan"
            aria-hidden="true"
        >
            !
        </div>

        <h2 id="xacNhanTrangThaiLabel">
            Xác nhận thay đổi
        </h2>

        <p id="noiDungXacNhan">
            Bạn có chắc chắn muốn thay đổi trạng thái tài khoản này không?
        </p>

        <div class="account-modal-actions">
            <button
                type="button"
                class="account-btn account-btn-light"
                id="nutHuyTrangThai"
            >
                Hủy
            </button>

            <button
                type="button"
                class="account-btn account-btn-lock"
                id="nutXacNhanTrangThai"
            >
                Xác nhận
            </button>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('xacNhanTrangThai');
    const title = document.getElementById('xacNhanTrangThaiLabel');
    const message = document.getElementById('noiDungXacNhan');
    const icon = document.getElementById('bieuTuongXacNhan');
    const confirmButton = document.getElementById('nutXacNhanTrangThai');
    const cancelButton = document.getElementById('nutHuyTrangThai');

    if (
        !modal ||
        !title ||
        !message ||
        !icon ||
        !confirmButton ||
        !cancelButton
    ) {
        return;
    }

    let currentFormId = null;

    document.querySelectorAll('[data-form-id]').forEach(function (button) {
        button.addEventListener('click', function () {
            currentFormId = button.dataset.formId;

            const action = button.dataset.action;
            const maTk = button.dataset.maTk;

            if (action === 'khoa') {
                title.textContent = 'Khóa tài khoản?';

                message.textContent =
                    'Bạn có chắc chắn muốn khóa tài khoản ' +
                    maTk +
                    ' không? Tài khoản sẽ không thể đăng nhập khi bị khóa.';

                confirmButton.textContent = 'Xác nhận khóa';
                confirmButton.className =
                    'account-btn account-btn-lock';

                icon.textContent = '!';
                icon.style.background = '#fff1f2';
                icon.style.color = '#be123c';
            } else {
                title.textContent = 'Mở khóa tài khoản?';

                message.textContent =
                    'Bạn có chắc chắn muốn mở khóa tài khoản ' +
                    maTk +
                    ' không?';

                confirmButton.textContent = 'Xác nhận mở khóa';
                confirmButton.className =
                    'account-btn account-btn-unlock';

                icon.textContent = '✓';
                icon.style.background = '#ecfdf3';
                icon.style.color = '#15803d';
            }

            modal.classList.add('show');
            cancelButton.focus();
        });
    });

    function closeModal() {
        modal.classList.remove('show');
        currentFormId = null;
        confirmButton.disabled = false;
    }

    cancelButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            modal.classList.contains('show')
        ) {
            closeModal();
        }
    });

    confirmButton.addEventListener('click', function () {
        if (!currentFormId) {
            return;
        }

        const form = document.getElementById(currentFormId);

        if (form) {
            confirmButton.disabled = true;
            form.submit();
        }
    });
});
</script>
@endpush
