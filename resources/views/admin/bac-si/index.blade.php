
@extends('layouts.app')

@section('tieu-de', 'Quản lý nhân viên')

@push('css')
<style>
    .nv-page {
        max-width: 1400px;
        margin: 0 auto;
        padding: 12px 16px 32px;
        color: #17345d;
    }

    .nv-page * {
        box-sizing: border-box;
    }

    .nv-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
    }

    .nv-heading h1 {
        margin: 0 0 7px;
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -.4px;
    }

    .nv-heading p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .nv-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 0;
    }

    .nv-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.4;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .2s, transform .2s, border-color .2s, box-shadow .2s;
    }

    .nv-btn:hover {
        transform: translateY(-1px);
    }

    /* Nút chính: Tìm kiếm, Lưu thay đổi, Xác nhận */
    .nv-primary {
        background: #2855b7;
        border-color: #2855b7;
        color: #fff;
        font-weight: 700;
    }

    .nv-primary:hover {
        background: #1e4296;
        border-color: #1e4296;
        color: #fff;
    }

    /* Nút tạo tài khoản nhân viên lớn hơn một chút */
    .nv-actions .nv-primary {
        min-height: 46px;
        padding: 12px 21px;
        font-size: 14px;
        font-weight: 700;
        border-radius: 9px;
        box-shadow: 0 3px 7px rgba(40, 85, 183, .18);
    }

    .nv-actions .nv-primary:hover {
        box-shadow: 0 5px 10px rgba(40, 85, 183, .22);
    }

    .nv-light {
        border-color: #dbe3ee;
        background: #fff;
        color: #334155;
    }

    .nv-light:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #17345d;
    }

    .nv-edit {
        border-color: #b7caf5;
        background: #e2ebff;
        color: #244b9b;
        font-weight: 700;
    }

    .nv-edit:hover {
        background: #cddcff;
        border-color: #9bb5ef;
        color: #1e3a8a;
    }

    .nv-danger {
        border-color: #fecaca;
        background: #fff1f2;
        color: #be123c;
        font-weight: 700;
    }

    .nv-danger:hover {
        background: #ffe4e6;
        border-color: #fda4af;
    }

    .nv-unlock {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
        font-weight: 700;
    }

    .nv-unlock:hover {
        background: #dcfce7;
        border-color: #86efac;
    }

    .nv-panel {
        margin-bottom: 22px;
        overflow: hidden;
        border: 1px solid #e2eaf4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(35, 61, 96, .04);
    }

    .nv-form-panel {
        padding: 24px;
    }

    .nv-panel-title {
        margin: 0;
        font-size: 18px;
        font-weight: 750;
    }

    .nv-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .nv-form {
        display: grid;
        grid-template-columns:
            minmax(200px, 1.5fr)
            minmax(150px, .8fr)
            minmax(150px, .8fr)
            auto;
        align-items: end;
        gap: 12px;
        margin-top: 20px;
    }

    .nv-field {
        min-width: 0;
    }

    .nv-field label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .nv-field input,
    .nv-field select,
    .nv-field textarea {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d7e1ee;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #17345d;
        font: inherit;
        font-size: 13px;
    }

    .nv-field input:focus,
    .nv-field select:focus,
    .nv-field textarea:focus {
        border-color: #6488df;
        box-shadow: 0 0 0 3px rgba(40, 85, 183, .12);
    }

    .nv-alert {
        margin-bottom: 18px;
        padding: 12px 15px;
        border: 1px solid #bbf7d0;
        border-radius: 9px;
        background: #f0fdf4;
        color: #166534;
        font-size: 14px;
    }

    .nv-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #991b1b;
    }

    .nv-list-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 22px 24px;
    }

    .nv-count {
        padding: 8px 12px;
        border: 1px solid #c6d6f8;
        border-radius: 8px;
        background: #eaf1ff;
        color: #244b9b;
        font-size: 13px;
    }

    .nv-table-wrap {
        overflow-x: auto;
    }

    .nv-table {
        width: 100%;
        border-collapse: collapse;
    }

    .nv-table th {
        padding: 13px 15px;
        border-top: 1px solid #edf1f6;
        border-bottom: 1px solid #e2eaf4;
        background: #f3f6fc;
        color: #475569;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .03em;
        text-align: left;
        white-space: nowrap;
    }

    .nv-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #edf1f6;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
        vertical-align: middle;
    }

    .nv-table tbody tr:hover td {
        background: #f8fbff;
    }

    .nv-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .nv-name {
        color: #17345d !important;
        font-weight: 700;
    }

    .nv-code {
        color: #17345d !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .nv-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .nv-doctor {
        background: #e2ebff;
        color: #244b9b;
    }

    .nv-reception {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .nv-active {
        background: #dcfce7;
        color: #166534;
    }

    .nv-locked {
        background: #fee2e2;
        color: #991b1b;
    }

    .nv-empty {
        padding: 34px 18px !important;
        color: #64748b !important;
        text-align: center;
    }

    .nv-row-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        min-width: 180px;
    }

    .nv-inline {
        display: inline;
    }

    .nv-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 17px 22px;
        border-top: 1px solid #edf1f6;
    }

    .nv-pagination p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
    }

    .nv-pages {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .nv-page-link,
    .nv-page-current,
    .nv-page-disabled {
        display: inline-flex;
        min-width: 35px;
        height: 35px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid #dbe3ee;
        border-radius: 7px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        text-decoration: none;
    }

    .nv-page-link:hover {
        border-color: #9bb5ef;
        background: #edf3ff;
        color: #244b9b;
    }

    .nv-page-current {
        border-color: #2855b7;
        background: #2855b7;
        color: #fff;
    }

    .nv-page-disabled {
        background: #f8fafc;
        color: #cbd5e1;
    }

    .nv-modal {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(3px);
    }

    .nv-modal.show {
        display: flex;
    }

    .nv-modal-box {
        width: 100%;
        max-width: 560px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 25px;
        border: 1px solid #e2eaf4;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 20px 60px rgba(15, 23, 42, .18);
    }

    .nv-modal-box h2 {
        margin: 0 0 7px;
        font-size: 20px;
    }

    .nv-modal-box > p {
        margin: 0 0 20px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .nv-modal-form {
        display: grid;
        gap: 15px;
    }

    .nv-modal-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }

    .nv-confirm-box {
        max-width: 430px;
        padding: 30px;
        text-align: center;
        animation: nvModalIn .2s ease-out;
    }

    .nv-confirm-icon {
        display: flex;
        width: 64px;
        height: 64px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fff1f2;
        color: #be123c;
        font-size: 30px;
        font-weight: 800;
    }

    .nv-confirm-icon.nv-icon-unlock {
        background: #dcfce7;
        color: #15803d;
    }

    .nv-confirm-box h2 {
        margin-bottom: 10px;
        color: #17345d;
        font-size: 22px;
    }

    .nv-confirm-box > p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.8;
    }

    .nv-confirm-box .nv-modal-actions {
        justify-content: center;
        margin-top: 25px;
    }

    .nv-confirm-box .nv-modal-actions .nv-btn {
        min-width: 115px;
        min-height: 42px;
        font-size: 14px;
    }

    .nv-confirm-box .nv-modal-actions .nv-confirm-danger {
        background: #dc2626;
        border-color: #dc2626;
        color: #fff;
    }

    .nv-confirm-box .nv-modal-actions .nv-confirm-danger:hover {
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .nv-confirm-box .nv-modal-actions .nv-confirm-success {
        background: #16a34a;
        border-color: #16a34a;
        color: #fff;
    }

    .nv-confirm-box .nv-modal-actions .nv-confirm-success:hover {
        background: #15803d;
        border-color: #15803d;
    }

    @keyframes nvModalIn {
        from {
            opacity: 0;
            transform: translateY(10px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width: 1100px) {
        .nv-form {
            grid-template-columns: 1fr 1fr;
        }

        .nv-form .nv-form-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .nv-page {
            padding: 12px 8px 24px;
        }

        .nv-heading {
            align-items: flex-start;
        }

        .nv-heading h1 {
            font-size: 24px;
        }

        .nv-actions {
            width: 100%;
        }

        .nv-actions .nv-btn {
            width: 100%;
        }

        .nv-form-panel {
            padding: 18px;
        }

        .nv-form {
            grid-template-columns: 1fr;
        }

        .nv-form .nv-form-actions {
            grid-column: auto;
        }

        .nv-form-actions .nv-btn {
            width: 100%;
        }

        .nv-list-head {
            padding: 18px;
        }

        .nv-table th,
        .nv-table td {
            padding: 12px;
        }

        .nv-pagination {
            flex-direction: column;
            align-items: center;
        }

        .nv-modal-box {
            padding: 20px;
        }
    }
</style>
@endpush

@section('noi-dung')
<div class="nv-page">
    <header class="nv-heading">
        <div>
            <h1>Quản lý nhân viên</h1>
            <p>Quản lý thông tin bác sĩ, lễ tân và trạng thái tài khoản nhân viên.</p>
        </div>

        <div class="nv-actions">
            <a href="{{ route('admin.tai-khoan.create') }}" class="nv-btn nv-primary">
                <i class="bi bi-person-plus"></i>
                Tạo tài khoản nhân viên
            </a>
        </div>
    </header>

    @if(session('thong_bao'))
        <div class="nv-alert" role="status">{{ session('thong_bao') }}</div>
    @endif

    @if(session('loi'))
        <div class="nv-alert nv-error" role="alert">{{ session('loi') }}</div>
    @endif

    @if($errors->any())
        <div class="nv-alert nv-error" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="nv-panel nv-form-panel">
        <h2 class="nv-panel-title">Tìm kiếm và lọc nhân viên</h2>
        <p class="nv-subtitle">Có thể tìm theo mã, họ tên, số điện thoại, email hoặc thông tin bác sĩ.</p>

        <form method="GET" action="{{ route('admin.bac-si.index') }}" class="nv-form">
            <div class="nv-field">
                <label for="tu_khoa">Từ khóa</label>
                <input id="tu_khoa" name="tu_khoa" type="text"
                    value="{{ request('tu_khoa') }}"
                    placeholder="Nhập thông tin cần tìm">
            </div>

            <div class="nv-field">
                <label for="vai_tro">Vai trò</label>
                <select id="vai_tro" name="vai_tro">
                    <option value="">Tất cả vai trò</option>
                    <option value="bac_si" @selected(request('vai_tro') === 'bac_si')>Bác sĩ</option>
                    <option value="le_tan" @selected(request('vai_tro') === 'le_tan')>Lễ tân</option>
                </select>
            </div>

            <div class="nv-field">
                <label for="trang_thai">Trạng thái tài khoản</label>
                <select id="trang_thai" name="trang_thai">
                    <option value="">Tất cả trạng thái</option>
                    <option value="hoat_dong" @selected(request('trang_thai') === 'hoat_dong')>Hoạt động</option>
                    <option value="bi_khoa" @selected(request('trang_thai') === 'bi_khoa')>Bị khóa</option>
                </select>
            </div>

            <div class="nv-form-actions">
                <button type="submit" class="nv-btn nv-primary">Tìm kiếm</button>
                <a href="{{ route('admin.bac-si.index') }}" class="nv-btn nv-light">Đặt lại</a>
            </div>
        </form>
    </section>

    <section class="nv-panel">
        <div class="nv-list-head">
            <div>
                <h2 class="nv-panel-title">Danh sách nhân viên</h2>
                <p class="nv-subtitle">Thông tin được lấy từ hồ sơ nhân viên và tài khoản liên kết.</p>
            </div>
            <div class="nv-count">
                Tổng cộng: <strong>{{ $nhanViens->total() }}</strong> nhân viên
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Mã nhân viên</th>
                        <th>Họ và tên</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Chuyên khoa / Học vị</th>
                        <th>Phòng khám</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nhanViens as $nhanVien)
                        @php
                            $taiKhoan = $nhanVien->taiKhoan;
                            $bacSi = $nhanVien->bacSi;
                            $vaiTro = $taiKhoan->vai_tro ?? '';
                            $trangThai = $taiKhoan->trang_thai ?? '';
                        @endphp
                        <tr>
                            <td class="nv-code">{{ $nhanVien->ma_nv }}</td>
                            <td class="nv-name">{{ $nhanVien->ho_ten ?: 'Chưa cập nhật' }}</td>
                            <td>{{ $taiKhoan->so_dien_thoai ?? $nhanVien->so_dien_thoai ?? 'Chưa cập nhật' }}</td>
                            <td>{{ $taiKhoan->email ?? 'Chưa cập nhật' }}</td>
                            <td>
                                @if($vaiTro === 'bac_si')
                                    <span class="nv-badge nv-doctor">Bác sĩ</span>
                                @elseif($vaiTro === 'le_tan')
                                    <span class="nv-badge nv-reception">Lễ tân</span>
                                @else
                                    {{ $vaiTro ?: 'Chưa xác định' }}
                                @endif
                            </td>
                            <td>
                                @if($bacSi)
                                    {{ $bacSi->chuyenKhoa->ten_ck ?? 'Chưa phân công' }}
                                    <br>
                                    <span style="color:#64748b">
                                        Học vị: {{ $bacSi->hoc_vi ?: 'Chưa cập nhật' }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($bacSi)
                                    {{ $bacSi->phongKham->ma_phong ?? 'Chưa phân công' }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($trangThai === 'hoat_dong')
                                    <span class="nv-badge nv-active">Hoạt động</span>
                                @elseif($trangThai === 'bi_khoa')
                                    <span class="nv-badge nv-locked">Bị khóa</span>
                                @else
                                    {{ $trangThai ?: 'Chưa xác định' }}
                                @endif
                            </td>
                            <td>
                                <div class="nv-row-actions">
                                    @if($bacSi)
                                        <button type="button" class="nv-btn nv-edit"
                                            data-edit-doctor
                                            data-ho-ten="{{ $nhanVien->ho_ten ?? '' }}"
                                            data-so-dien-thoai="{{ $taiKhoan->so_dien_thoai ?? $nhanVien->so_dien_thoai ?? '' }}"
                                            data-email="{{ $taiKhoan->email ?? '' }}"
                                            data-ma-ck="{{ $bacSi->ma_ck }}"
                                            data-ma-phong="{{ $bacSi->ma_phong ?? '' }}"
                                            data-hoc-vi="{{ $bacSi->hoc_vi ?? '' }}"
                                            data-mo-ta="{{ $bacSi->mo_ta ?? '' }}"
                                            data-update-url="{{ route('admin.bac-si.update', $bacSi->ma_bs) }}">
                                            Sửa bác sĩ
                                        </button>
                                    @elseif($vaiTro === 'le_tan')
                                        <button type="button" class="nv-btn nv-edit"
                                            data-edit-reception
                                            data-ho-ten="{{ $nhanVien->ho_ten ?? '' }}"
                                            data-so-dien-thoai="{{ $taiKhoan->so_dien_thoai ?? $nhanVien->so_dien_thoai ?? '' }}"
                                            data-email="{{ $taiKhoan->email ?? '' }}"
                                            data-update-url="{{ route('admin.nhan-vien.update', $nhanVien->ma_nv) }}">
                                            Sửa lễ tân
                                        </button>
                                    @endif

                                    @if($taiKhoan)
                                        <form method="POST"
                                            action="{{ route('admin.tai-khoan.doi-trang-thai', $taiKhoan->ma_tk) }}"
                                            class="nv-inline"
                                            data-confirm-account
                                            data-account-action="{{ $trangThai === 'hoat_dong' ? 'lock' : 'unlock' }}"
                                            data-account-name="{{ $nhanVien->ho_ten ?? 'nhân viên này' }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="nv-btn {{ $trangThai === 'hoat_dong' ? 'nv-danger' : 'nv-unlock' }}">
                                                {{ $trangThai === 'hoat_dong' ? 'Khóa tài khoản' : 'Mở khóa' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="nv-empty">Không tìm thấy nhân viên phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($nhanViens->hasPages())
            <div class="nv-pagination">
                <p>
                    Hiển thị {{ $nhanViens->firstItem() }}–{{ $nhanViens->lastItem() }}
                    trong {{ $nhanViens->total() }} nhân viên
                </p>

                <nav class="nv-pages" aria-label="Phân trang">
                    @if($nhanViens->onFirstPage())
                        <span class="nv-page-disabled">‹ Trước</span>
                    @else
                        <a class="nv-page-link" href="{{ $nhanViens->previousPageUrl() }}">‹ Trước</a>
                    @endif

                    @foreach($nhanViens->getUrlRange(
                        max(1, $nhanViens->currentPage() - 1),
                        min($nhanViens->lastPage(), $nhanViens->currentPage() + 1)
                    ) as $page => $url)
                        @if($page == $nhanViens->currentPage())
                            <span class="nv-page-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="nv-page-link" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($nhanViens->hasMorePages())
                        <a class="nv-page-link" href="{{ $nhanViens->nextPageUrl() }}">Sau ›</a>
                    @else
                        <span class="nv-page-disabled">Sau ›</span>
                    @endif
                </nav>
            </div>
        @endif
    </section>
</div>

{{-- Modal sửa bác sĩ --}}
<div class="nv-modal" id="suaBacSiModal" role="dialog" aria-modal="true" aria-labelledby="suaBacSiTitle">
    <div class="nv-modal-box">
        <h2 id="suaBacSiTitle">Cập nhật thông tin bác sĩ</h2>
        <p>Thông tin tài khoản và hồ sơ nhân viên sẽ được đồng bộ khi lưu.</p>

        <form id="suaBacSiForm" method="POST" class="nv-modal-form">
            @csrf
            @method('PUT')

            <div class="nv-field">
                <label for="sua_ho_ten">Họ và tên</label>
                <input type="text" id="sua_ho_ten" name="ho_ten" maxlength="100" required>
            </div>

            <div class="nv-field">
                <label for="sua_so_dien_thoai">Số điện thoại</label>
                <input type="text" id="sua_so_dien_thoai" name="so_dien_thoai" maxlength="20">
            </div>

            <div class="nv-field">
                <label for="sua_email">Email</label>
                <input type="email" id="sua_email" name="email" maxlength="255" required>
            </div>

            <div class="nv-field">
                <label for="sua_ma_ck">Chuyên khoa</label>
                <select id="sua_ma_ck" name="ma_ck" required>
                    @foreach($chuyenKhoas as $ck)
                        <option value="{{ $ck->ma_ck }}">{{ $ck->ten_ck }}</option>
                    @endforeach
                </select>
            </div>

            <div class="nv-field">
                <label for="sua_ma_phong">Phòng khám được phân công</label>
                <select id="sua_ma_phong" name="ma_phong">
                    <option value="">-- Chưa phân công phòng --</option>
                    @foreach($phongKhams as $phongKham)
                        <option value="{{ $phongKham->ma_phong }}">
                            {{ $phongKham->ma_phong }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="nv-field">
                <label for="sua_hoc_vi">Học vị</label>
                <input type="text" id="sua_hoc_vi" name="hoc_vi" maxlength="50">
            </div>

            <div class="nv-field">
                <label for="sua_mo_ta">Mô tả</label>
                <textarea id="sua_mo_ta" name="mo_ta" rows="3"></textarea>
            </div>

            <div class="nv-modal-actions">
                <button type="button" class="nv-btn nv-light" id="dongSuaBacSi">Hủy</button>
                <button type="submit" class="nv-btn nv-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal sửa lễ tân --}}
<div class="nv-modal" id="suaLeTanModal" role="dialog" aria-modal="true" aria-labelledby="suaLeTanTitle">
    <div class="nv-modal-box">
        <h2 id="suaLeTanTitle">Cập nhật thông tin lễ tân</h2>
        <p>Thông tin hồ sơ nhân viên và tài khoản sẽ được cập nhật cùng nhau.</p>

        <form id="suaLeTanForm" method="POST" class="nv-modal-form">
            @csrf
            @method('PUT')

            <div class="nv-field">
                <label for="lt_ho_ten">Họ và tên</label>
                <input type="text" id="lt_ho_ten" name="ho_ten" maxlength="100" required>
            </div>

            <div class="nv-field">
                <label for="lt_so_dien_thoai">Số điện thoại</label>
                <input type="text" id="lt_so_dien_thoai" name="so_dien_thoai" maxlength="20">
            </div>

            <div class="nv-field">
                <label for="lt_email">Email</label>
                <input type="email" id="lt_email" name="email" maxlength="255" required>
            </div>

            <div class="nv-modal-actions">
                <button type="button" class="nv-btn nv-light" id="dongSuaLeTan">Hủy</button>
                <button type="submit" class="nv-btn nv-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal xác nhận khóa hoặc mở khóa tài khoản --}}
<div class="nv-modal" id="xacNhanTaiKhoanModal"
     role="dialog" aria-modal="true"
     aria-labelledby="xacNhanTaiKhoanTitle"
     aria-describedby="xacNhanTaiKhoanMessage">
    <div class="nv-modal-box nv-confirm-box">
        <div class="nv-confirm-icon" id="xacNhanTaiKhoanIcon">
            <span id="xacNhanTaiKhoanIconText">!</span>
        </div>

        <h2 id="xacNhanTaiKhoanTitle">Xác nhận thao tác</h2>
        <p id="xacNhanTaiKhoanMessage">Bạn có chắc chắn muốn thực hiện thao tác này không?</p>

        <div class="nv-modal-actions">
            <button type="button" class="nv-btn nv-light" id="huyXacNhanTaiKhoan">Hủy</button>
            <button type="button" class="nv-btn nv-primary" id="dongYXacNhanTaiKhoan">Xác nhận</button>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bacSiModal = document.getElementById('suaBacSiModal');
    const bacSiForm = document.getElementById('suaBacSiForm');
    const dongBacSi = document.getElementById('dongSuaBacSi');

    const leTanModal = document.getElementById('suaLeTanModal');
    const leTanForm = document.getElementById('suaLeTanForm');
    const dongLeTan = document.getElementById('dongSuaLeTan');

    // Modal sửa thông tin bác sĩ.
    if (bacSiModal && bacSiForm && dongBacSi) {
        const inputs = {
            hoTen: document.getElementById('sua_ho_ten'),
            soDienThoai: document.getElementById('sua_so_dien_thoai'),
            email: document.getElementById('sua_email'),
            maCk: document.getElementById('sua_ma_ck'),
            maPhong: document.getElementById('sua_ma_phong'),
            hocVi: document.getElementById('sua_hoc_vi'),
            moTa: document.getElementById('sua_mo_ta')
        };

        document.querySelectorAll('[data-edit-doctor]').forEach(function (button) {
            button.addEventListener('click', function () {
                bacSiForm.action = button.dataset.updateUrl;
                inputs.hoTen.value = button.dataset.hoTen || '';
                inputs.soDienThoai.value = button.dataset.soDienThoai || '';
                inputs.email.value = button.dataset.email || '';
                inputs.maCk.value = button.dataset.maCk || '';
                inputs.maPhong.value = button.dataset.maPhong || '';
                inputs.hocVi.value = button.dataset.hocVi || '';
                inputs.moTa.value = button.dataset.moTa || '';

                bacSiModal.classList.add('show');
                inputs.hoTen.focus();
            });
        });

        function dongModalBacSi() {
            bacSiModal.classList.remove('show');
        }

        dongBacSi.addEventListener('click', dongModalBacSi);

        bacSiModal.addEventListener('click', function (event) {
            if (event.target === bacSiModal) {
                dongModalBacSi();
            }
        });
    }

    // Modal sửa thông tin lễ tân.
    if (leTanModal && leTanForm && dongLeTan) {
        const inputsLeTan = {
            hoTen: document.getElementById('lt_ho_ten'),
            soDienThoai: document.getElementById('lt_so_dien_thoai'),
            email: document.getElementById('lt_email')
        };

        document.querySelectorAll('[data-edit-reception]').forEach(function (button) {
            button.addEventListener('click', function () {
                leTanForm.action = button.dataset.updateUrl;
                inputsLeTan.hoTen.value = button.dataset.hoTen || '';
                inputsLeTan.soDienThoai.value = button.dataset.soDienThoai || '';
                inputsLeTan.email.value = button.dataset.email || '';

                leTanModal.classList.add('show');
                inputsLeTan.hoTen.focus();
            });
        });

        function dongModalLeTan() {
            leTanModal.classList.remove('show');
        }

        dongLeTan.addEventListener('click', dongModalLeTan);

        leTanModal.addEventListener('click', function (event) {
            if (event.target === leTanModal) {
                dongModalLeTan();
            }
        });
    }

    // Xác nhận khóa/mở khóa tài khoản bằng modal.
    const accountModal = document.getElementById('xacNhanTaiKhoanModal');
    const accountTitle = document.getElementById('xacNhanTaiKhoanTitle');
    const accountMessage = document.getElementById('xacNhanTaiKhoanMessage');
    const accountIcon = document.getElementById('xacNhanTaiKhoanIcon');
    const accountIconText = document.getElementById('xacNhanTaiKhoanIconText');
    const cancelAccount = document.getElementById('huyXacNhanTaiKhoan');
    const confirmAccount = document.getElementById('dongYXacNhanTaiKhoan');

    let pendingAccountForm = null;

    if (
        accountModal &&
        accountTitle &&
        accountMessage &&
        accountIcon &&
        accountIconText &&
        cancelAccount &&
        confirmAccount
    ) {
        document.querySelectorAll('[data-confirm-account]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                pendingAccountForm = form;

                const isLock = form.dataset.accountAction === 'lock';
                const name = form.dataset.accountName || 'nhân viên này';

                accountTitle.textContent = isLock
                    ? 'Khóa tài khoản?'
                    : 'Mở khóa tài khoản?';

                accountMessage.textContent = isLock
                    ? `Bạn có chắc muốn khóa tài khoản của ${name} không? Người này sẽ không thể sử dụng tài khoản khi bị khóa.`
                    : `Bạn có chắc muốn mở khóa tài khoản của ${name} không?`;

                accountIcon.classList.toggle('nv-icon-unlock', !isLock);
                accountIconText.textContent = isLock ? '!' : '✓';

                confirmAccount.textContent = isLock
                    ? 'Khóa tài khoản'
                    : 'Mở khóa';

                confirmAccount.classList.toggle('nv-confirm-danger', isLock);
                confirmAccount.classList.toggle('nv-confirm-success', !isLock);

                accountModal.classList.add('show');
                cancelAccount.focus();
            });
        });

        function closeAccountModal() {
            accountModal.classList.remove('show');
            pendingAccountForm = null;
        }

        cancelAccount.addEventListener('click', closeAccountModal);

        accountModal.addEventListener('click', function (event) {
            if (event.target === accountModal) {
                closeAccountModal();
            }
        });

        confirmAccount.addEventListener('click', function () {
            if (pendingAccountForm) {
                const form = pendingAccountForm;
                closeAccountModal();
                form.submit();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && accountModal.classList.contains('show')) {
                closeAccountModal();
            }
        });
    }

    // Đóng các modal sửa khi nhấn Escape.
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            bacSiModal?.classList.remove('show');
            leTanModal?.classList.remove('show');
        }
    });
});
</script>
@endpush
