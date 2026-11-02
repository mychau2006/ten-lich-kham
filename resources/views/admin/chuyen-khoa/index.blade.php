
@extends('layouts.app')

@section('tieu-de', 'Quản lý chuyên khoa')

@push('css')
<style>
    .ck-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 28px 12px 40px;
        color: #17345d;
    }

    .ck-page * {
        box-sizing: border-box;
    }

    .ck-topbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .ck-title h1 {
        margin: 0 0 7px;
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -.4px;
        color: #17345d;
    }

    .ck-title p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .ck-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 10px 16px;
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

    .ck-btn-primary {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .ck-btn-primary:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #fff;
    }

    .ck-btn-edit {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .ck-btn-edit:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .ck-btn-cancel {
        border-color: #dbe3ee;
        background: #fff;
        color: #475569;
    }

    .ck-btn-cancel:hover {
        background: #f8fafc;
    }

    .ck-panel {
        width: 100%;
        margin-bottom: 22px;
        overflow: hidden;
        border: 1px solid #e2eaf4;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(35, 61, 96, .04);
    }

    .ck-form-panel {
        padding: 24px;
    }

    .ck-panel-title {
        margin: 0;
        font-size: 18px;
        font-weight: 750;
        color: #17345d;
    }

    .ck-panel-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .ck-form {
        display: grid;
        grid-template-columns:
            minmax(150px, .75fr)
            minmax(200px, 1fr)
            minmax(220px, 1.4fr)
            auto;
        align-items: end;
        gap: 14px;
        margin-top: 22px;
    }

    .ck-field {
        min-width: 0;
    }

    .ck-field label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .ck-field input,
    .ck-field textarea {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #d7e1ee;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #17345d;
        font-family: inherit;
        font-size: 13px;
        transition: border-color .15s, box-shadow .15s;
    }

    .ck-field input:focus,
    .ck-field textarea:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .ck-field textarea {
        resize: vertical;
    }

    .ck-submit {
        display: flex;
        align-items: flex-end;
    }

    .ck-alert {
        margin-bottom: 18px;
        padding: 12px 15px;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        background: #f0fdf4;
        color: #166534;
        font-size: 14px;
        line-height: 1.6;
    }

    .ck-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #991b1b;
    }

    .ck-list-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 22px 24px;
    }

    .ck-count {
        padding: 8px 12px;
        border: 1px solid #dbeafe;
        border-radius: 9px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 13px;
        white-space: nowrap;
    }

    .ck-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .ck-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ck-table th {
        padding: 14px 20px;
        border-top: 1px solid #edf1f6;
        border-bottom: 1px solid #e2eaf4;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .04em;
        text-align: left;
        white-space: nowrap;
    }

    .ck-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #edf1f6;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
        vertical-align: middle;
    }

    .ck-table tbody tr {
        transition: background .15s;
    }

    .ck-table tbody tr:hover td {
        background: #f8fbff;
    }

    .ck-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .ck-code {
        color: #17345d !important;
        font-weight: 750;
        white-space: nowrap;
    }

    .ck-name {
        color: #17345d !important;
        font-weight: 700;
    }

    .ck-description {
        min-width: 180px;
        max-width: 480px;
        overflow-wrap: anywhere;
    }

    .ck-empty {
        padding: 36px 20px !important;
        color: #64748b !important;
        text-align: center;
    }

    .ck-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 17px 22px;
        border-top: 1px solid #edf1f6;
    }

    .ck-pagination p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
    }

    .ck-pages {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .ck-page-link,
    .ck-page-current,
    .ck-page-disabled {
        display: inline-flex;
        min-width: 35px;
        height: 35px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid #dbe3ee;
        border-radius: 8px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        text-decoration: none;
        transition: background .15s, color .15s;
    }

    .ck-page-link:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .ck-page-current {
        border-color: #2563eb;
        background: #2563eb;
        color: #fff;
    }

    .ck-page-disabled {
        background: #f8fafc;
        color: #cbd5e1;
    }

    /* Hộp thoại sửa chuyên khoa */
    .ck-modal {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(15, 23, 42, .5);
    }

    .ck-modal.show {
        display: flex;
    }

    .ck-modal-box {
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

    .ck-modal-box h2 {
        margin: 0 0 7px;
        color: #17345d;
        font-size: 20px;
        font-weight: 750;
    }

    .ck-modal-box > p {
        margin: 0 0 20px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .ck-modal-form {
        display: grid;
        gap: 15px;
    }

    .ck-modal-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }

    @media (max-width: 1100px) {
        .ck-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ck-submit {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .ck-page {
            padding: 20px 4px 28px;
        }

        .ck-title h1 {
            font-size: 24px;
        }

        .ck-form-panel {
            padding: 18px;
        }

        .ck-form {
            grid-template-columns: 1fr;
        }

        .ck-submit {
            grid-column: auto;
        }

        .ck-submit .ck-btn {
            width: 100%;
        }

        .ck-list-heading {
            padding: 18px;
        }

        .ck-table th,
        .ck-table td {
            padding: 12px 14px;
        }

        .ck-pagination {
            flex-direction: column;
            align-items: center;
        }

        .ck-modal-box {
            padding: 20px;
        }
    }
</style>
@endpush

@section('noi-dung')
<div class="ck-page">

    <header class="ck-topbar">
        <div class="ck-title">
            <h1>Quản lý chuyên khoa</h1>
            <p>Quản lý danh sách chuyên khoa của phòng khám đa khoa.</p>
        </div>
    </header>

    {{-- Thông báo kết quả --}}
    @if (session('thong_bao'))
        <div class="ck-alert" role="status">
            {{ session('thong_bao') }}
        </div>
    @endif

    @if (session('loi'))
        <div class="ck-alert ck-alert-error" role="alert">
            {{ session('loi') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="ck-alert ck-alert-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Biểu mẫu thêm chuyên khoa --}}
    <section class="ck-panel ck-form-panel">
        <h2 class="ck-panel-title">
            <i class="bi bi-plus-circle me-1"></i>
            Thêm chuyên khoa
        </h2>

        <p class="ck-panel-subtitle">
            Nhập mã và tên chuyên khoa. Mô tả có thể để trống.
        </p>

        <form method="POST"
              action="{{ route('admin.chuyen-khoa.store') }}"
              class="ck-form">
            @csrf

            <div class="ck-field">
                <label for="ma_ck">Mã chuyên khoa</label>
                <input
                    type="text"
                    id="ma_ck"
                    name="ma_ck"
                    value="{{ old('ma_ck') }}"
                    placeholder="Ví dụ: CK06"
                    maxlength="20"
                    required
                >
            </div>

            <div class="ck-field">
                <label for="ten_ck">Tên chuyên khoa</label>
                <input
                    type="text"
                    id="ten_ck"
                    name="ten_ck"
                    value="{{ old('ten_ck') }}"
                    placeholder="Nhập tên chuyên khoa"
                    maxlength="255"
                    required
                >
            </div>

            <div class="ck-field">
                <label for="mo_ta">Mô tả</label>
                <input
                    type="text"
                    id="mo_ta"
                    name="mo_ta"
                    value="{{ old('mo_ta') }}"
                    placeholder="Mô tả ngắn (không bắt buộc)"
                >
            </div>

            <div class="ck-submit">
                <button type="submit" class="ck-btn ck-btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    Thêm chuyên khoa
                </button>
            </div>
        </form>
    </section>

    {{-- Danh sách chuyên khoa --}}
    <section class="ck-panel">
        <div class="ck-list-heading">
            <div>
                <h2 class="ck-panel-title">Danh sách chuyên khoa</h2>
                <p class="ck-panel-subtitle">
                    Danh sách các chuyên khoa đang được quản lý.
                </p>
            </div>

            <div class="ck-count">
                Tổng cộng:
                <strong>{{ $chuyenKhoas->total() }}</strong>
                chuyên khoa
            </div>
        </div>

        <div class="ck-table-wrap">
            <table class="ck-table">
                <thead>
                    <tr>
                        <th>Mã chuyên khoa</th>
                        <th>Tên chuyên khoa</th>
                        <th>Mô tả</th>
                        <th style="text-align: center;">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($chuyenKhoas as $chuyenKhoa)
                        <tr>
                            <td class="ck-code">
                                {{ $chuyenKhoa->ma_ck }}
                            </td>

                            <td class="ck-name">
                                {{ $chuyenKhoa->ten_ck }}
                            </td>

                            <td class="ck-description">
                                {{ $chuyenKhoa->mo_ta ?: 'Chưa có mô tả' }}
                            </td>

                            <td style="text-align: center;">
                                <button
                                    type="button"
                                    class="ck-btn ck-btn-edit"
                                    data-edit-specialty
                                    data-ten-ck="{{ $chuyenKhoa->ten_ck }}"
                                    data-mo-ta="{{ $chuyenKhoa->mo_ta }}"
                                    data-update-url="{{ route('admin.chuyen-khoa.update', $chuyenKhoa->ma_ck) }}"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                    Sửa
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="ck-empty">
                                Chưa có chuyên khoa. Hãy thêm chuyên khoa bằng biểu mẫu phía trên.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Phân trang --}}
        @if ($chuyenKhoas->hasPages())
            <div class="ck-pagination">
                <p>
                    Hiển thị {{ $chuyenKhoas->firstItem() }}–{{ $chuyenKhoas->lastItem() }}
                    trong {{ $chuyenKhoas->total() }} chuyên khoa
                </p>

                <nav class="ck-pages" aria-label="Phân trang">
                    @if ($chuyenKhoas->onFirstPage())
                        <span class="ck-page-disabled">‹ Trước</span>
                    @else
                        <a class="ck-page-link"
                           href="{{ $chuyenKhoas->previousPageUrl() }}">
                            ‹ Trước
                        </a>
                    @endif

                    @foreach (
                        $chuyenKhoas->getUrlRange(
                            max(1, $chuyenKhoas->currentPage() - 1),
                            min($chuyenKhoas->lastPage(), $chuyenKhoas->currentPage() + 1)
                        ) as $page => $url
                    )
                        @if ($page == $chuyenKhoas->currentPage())
                            <span class="ck-page-current" aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a class="ck-page-link" href="{{ $url }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if ($chuyenKhoas->hasMorePages())
                        <a class="ck-page-link"
                           href="{{ $chuyenKhoas->nextPageUrl() }}">
                            Sau ›
                        </a>
                    @else
                        <span class="ck-page-disabled">Sau ›</span>
                    @endif
                </nav>
            </div>
        @endif
    </section>
</div>

{{-- Hộp thoại cập nhật chuyên khoa --}}
<div
    class="ck-modal"
    id="suaChuyenKhoaModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="suaChuyenKhoaTitle"
>
    <div class="ck-modal-box">
        <h2 id="suaChuyenKhoaTitle">Cập nhật chuyên khoa</h2>
        <p>Chỉnh sửa tên và mô tả. Mã chuyên khoa sẽ được giữ nguyên.</p>

        <form id="suaChuyenKhoaForm"
              method="POST"
              class="ck-modal-form">
            @csrf
            @method('PUT')

            <div class="ck-field">
                <label for="sua_ten_ck">Tên chuyên khoa</label>
                <input
                    type="text"
                    id="sua_ten_ck"
                    name="ten_ck"
                    maxlength="255"
                    required
                >
            </div>

            <div class="ck-field">
                <label for="sua_mo_ta">Mô tả</label>
                <textarea
                    id="sua_mo_ta"
                    name="mo_ta"
                    rows="3"
                ></textarea>
            </div>

            <div class="ck-modal-actions">
                <button
                    type="button"
                    class="ck-btn ck-btn-cancel"
                    id="dongSuaChuyenKhoa"
                >
                    Hủy
                </button>

                <button type="submit" class="ck-btn ck-btn-primary">
                    <i class="bi bi-check2"></i>
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('suaChuyenKhoaModal');
    const form = document.getElementById('suaChuyenKhoaForm');
    const tenInput = document.getElementById('sua_ten_ck');
    const moTaInput = document.getElementById('sua_mo_ta');
    const closeButton = document.getElementById('dongSuaChuyenKhoa');

    if (!modal || !form || !tenInput || !moTaInput || !closeButton) {
        return;
    }

    document.querySelectorAll('[data-edit-specialty]').forEach(function (button) {
        button.addEventListener('click', function () {
            form.action = button.dataset.updateUrl;
            tenInput.value = button.dataset.tenCk || '';
            moTaInput.value = button.dataset.moTa || '';

            modal.classList.add('show');
            tenInput.focus();
        });
    });

    function closeModal() {
        modal.classList.remove('show');
    }

    closeButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });
});
</script>
@endpush
