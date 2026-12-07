
@extends('layouts.app')

@section('tieu-de', 'Quản lý phòng khám')

@push('css')
    @include('admin._quan-ly-style')
@endpush

@section('noi-dung')
<div class="ql-page">

    <header class="ql-topbar">
        <div class="ql-title">
            <h1>Quản lý phòng khám</h1>
            <p>Danh mục phòng dùng để gán cho bác sĩ và xếp ca làm việc.</p>
        </div>
    </header>

    @if (session('thong_bao'))
        <div class="ql-alert" role="status">
            {{ session('thong_bao') }}
        </div>
    @endif

    @if (session('loi'))
        <div class="ql-alert ql-alert-error" role="alert">
            {{ session('loi') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="ql-alert ql-alert-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Biểu mẫu thêm phòng --}}
    <section class="ql-panel ql-form-panel">
        <h2 class="ql-panel-title">
            <i class="bi bi-plus-circle me-1"></i>
            Thêm phòng khám
        </h2>

        <p class="ql-panel-subtitle">
            Nhập mã và tên phòng. Mô tả có thể để trống.
        </p>

        <form method="POST"
              action="{{ route('admin.phong-kham.store') }}"
              class="ql-form">
            @csrf

            <div class="ql-field">
                <label for="ma_phong">Mã phòng</label>
                <input
                    type="text"
                    id="ma_phong"
                    name="ma_phong"
                    value="{{ old('ma_phong') }}"
                    placeholder="Ví dụ: P05"
                    maxlength="20"
                    required
                >
            </div>

            <div class="ql-field">
                <label for="ten_phong">Tên phòng</label>
                <input
                    type="text"
                    id="ten_phong"
                    name="ten_phong"
                    value="{{ old('ten_phong') }}"
                    placeholder="Ví dụ: Phòng khám 5"
                    maxlength="100"
                    required
                >
            </div>

            <div class="ql-field">
                <label for="mo_ta">Mô tả</label>
                <input
                    type="text"
                    id="mo_ta"
                    name="mo_ta"
                    value="{{ old('mo_ta') }}"
                    placeholder="Mô tả ngắn (không bắt buộc)"
                >
            </div>

            <div class="ql-submit">
                <button type="submit" class="ql-btn ql-btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    Thêm phòng
                </button>
            </div>
        </form>
    </section>

    {{-- Danh sách phòng --}}
    <section class="ql-panel">
        <div class="ql-list-heading">
            <div>
                <h2 class="ql-panel-title">Danh sách phòng khám</h2>
                <p class="ql-panel-subtitle">
                    Phòng chưa gán cho bác sĩ nào sẽ có số bác sĩ bằng 0.
                </p>
            </div>

            <div class="ql-count">
                Tổng cộng:
                <strong>{{ $phongKhams->total() }}</strong>
                phòng
            </div>
        </div>

        <div class="ql-table-wrap">
            <table class="ql-table">
                <thead>
                    <tr>
                        <th>Mã phòng</th>
                        <th>Tên phòng</th>
                        <th>Mô tả</th>
                        <th style="text-align: center;">Số bác sĩ được gán</th>
                        <th style="text-align: center;">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($phongKhams as $phong)
                        <tr>
                            <td class="ql-code">{{ $phong->ma_phong }}</td>
                            <td class="ql-name">{{ $phong->ten_phong }}</td>
                            <td class="ql-description">
                                {{ $phong->mo_ta ?: 'Chưa có mô tả' }}
                            </td>
                            <td style="text-align: center;">
                                {{ $phong->so_bac_si }}
                            </td>
                            <td style="text-align: center;">
                                <button
                                    type="button"
                                    class="ql-btn ql-btn-edit"
                                    data-edit-phong
                                    data-ten-phong="{{ $phong->ten_phong }}"
                                    data-mo-ta="{{ $phong->mo_ta }}"
                                    data-update-url="{{ route('admin.phong-kham.update', $phong->ma_phong) }}"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                    Sửa
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="ql-empty">
                                Chưa có phòng khám. Hãy thêm phòng bằng biểu mẫu phía trên.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($phongKhams->hasPages())
            <div class="ql-pagination">
                <p>
                    Hiển thị {{ $phongKhams->firstItem() }}–{{ $phongKhams->lastItem() }}
                    trong {{ $phongKhams->total() }} phòng
                </p>

                <nav class="ql-pages" aria-label="Phân trang">
                    @if ($phongKhams->onFirstPage())
                        <span class="ql-page-disabled">‹ Trước</span>
                    @else
                        <a class="ql-page-link" href="{{ $phongKhams->previousPageUrl() }}">‹ Trước</a>
                    @endif

                    @foreach (
                        $phongKhams->getUrlRange(
                            max(1, $phongKhams->currentPage() - 1),
                            min($phongKhams->lastPage(), $phongKhams->currentPage() + 1)
                        ) as $page => $url
                    )
                        @if ($page == $phongKhams->currentPage())
                            <span class="ql-page-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="ql-page-link" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($phongKhams->hasMorePages())
                        <a class="ql-page-link" href="{{ $phongKhams->nextPageUrl() }}">Sau ›</a>
                    @else
                        <span class="ql-page-disabled">Sau ›</span>
                    @endif
                </nav>
            </div>
        @endif
    </section>
</div>

{{-- Hộp thoại cập nhật phòng --}}
<div
    class="ql-modal"
    id="suaPhongModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="suaPhongTitle"
>
    <div class="ql-modal-box">
        <h2 id="suaPhongTitle">Cập nhật phòng khám</h2>
        <p>Chỉnh sửa tên và mô tả. Mã phòng được giữ nguyên.</p>

        <form id="suaPhongForm" method="POST" class="ql-modal-form">
            @csrf
            @method('PUT')

            <div class="ql-field">
                <label for="sua_ten_phong">Tên phòng</label>
                <input
                    type="text"
                    id="sua_ten_phong"
                    name="ten_phong"
                    maxlength="100"
                    required
                >
            </div>

            <div class="ql-field">
                <label for="sua_mo_ta">Mô tả</label>
                <textarea id="sua_mo_ta" name="mo_ta" rows="3"></textarea>
            </div>

            <div class="ql-modal-actions">
                <button type="button" class="ql-btn ql-btn-cancel" id="dongSuaPhong">
                    Hủy
                </button>

                <button type="submit" class="ql-btn ql-btn-primary">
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
    const modal = document.getElementById('suaPhongModal');
    const form = document.getElementById('suaPhongForm');
    const tenInput = document.getElementById('sua_ten_phong');
    const moTaInput = document.getElementById('sua_mo_ta');
    const closeButton = document.getElementById('dongSuaPhong');

    if (!modal || !form || !tenInput || !moTaInput || !closeButton) {
        return;
    }

    document.querySelectorAll('[data-edit-phong]').forEach(function (button) {
        button.addEventListener('click', function () {
            form.action = button.dataset.updateUrl;
            tenInput.value = button.dataset.tenPhong || '';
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
