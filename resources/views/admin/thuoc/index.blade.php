
@extends('layouts.app')

@section('tieu-de', 'Quản lý danh mục thuốc')

@push('css')
    @include('admin._quan-ly-style')
@endpush

@section('noi-dung')
<div class="ql-page">

    <header class="ql-topbar">
        <div class="ql-title">
            <h1>Quản lý danh mục thuốc</h1>
            <p>Bác sĩ chỉ chọn được các thuốc đang ở trạng thái còn dùng khi kê đơn.</p>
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

    {{-- Biểu mẫu thêm thuốc --}}
    <section class="ql-panel ql-form-panel">
        <h2 class="ql-panel-title">
            <i class="bi bi-plus-circle me-1"></i>
            Thêm thuốc
        </h2>

        <p class="ql-panel-subtitle">
            Thuốc mới được thêm ở trạng thái còn dùng. Mô tả có thể để trống.
        </p>

        <form method="POST"
              action="{{ route('admin.thuoc.store') }}"
              class="ql-form ql-form-thuoc">
            @csrf

            <div class="ql-field">
                <label for="ma_thuoc">Mã thuốc</label>
                <input
                    type="text"
                    id="ma_thuoc"
                    name="ma_thuoc"
                    value="{{ old('ma_thuoc') }}"
                    placeholder="Ví dụ: TH100"
                    maxlength="20"
                    required
                >
            </div>

            <div class="ql-field">
                <label for="ten_thuoc">Tên thuốc</label>
                <input
                    type="text"
                    id="ten_thuoc"
                    name="ten_thuoc"
                    value="{{ old('ten_thuoc') }}"
                    placeholder="Ví dụ: Paracetamol 500mg"
                    maxlength="150"
                    required
                >
            </div>

            <div class="ql-field">
                <label for="don_vi">Đơn vị tính</label>
                <input
                    type="text"
                    id="don_vi"
                    name="don_vi"
                    value="{{ old('don_vi') }}"
                    placeholder="Viên, gói, chai…"
                    maxlength="50"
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
                    Thêm thuốc
                </button>
            </div>
        </form>
    </section>

    {{-- Danh sách thuốc --}}
    <section class="ql-panel">
        <div class="ql-list-heading">
            <div>
                <h2 class="ql-panel-title">Danh sách thuốc</h2>
                <p class="ql-panel-subtitle">
                    Thuốc đã được kê không thể xóa. Hãy chuyển sang ngừng dùng để bác sĩ không chọn nữa.
                </p>
            </div>

            <div class="ql-count">
                Tổng cộng:
                <strong>{{ $thuocs->total() }}</strong>
                thuốc
            </div>
        </div>

        <form method="GET"
              action="{{ route('admin.thuoc.index') }}"
              class="ql-filter">
            <div class="ql-field">
                <label for="loc_q">Tìm theo mã hoặc tên</label>
                <input
                    type="text"
                    id="loc_q"
                    name="q"
                    value="{{ $tuKhoa }}"
                    placeholder="Nhập mã hoặc tên thuốc"
                >
            </div>

            <div class="ql-field">
                <label for="loc_trang_thai">Trạng thái</label>
                <select id="loc_trang_thai" name="trang_thai">
                    <option value="">Tất cả</option>
                    <option value="con_dung" @selected($trangThai === 'con_dung')>Còn dùng</option>
                    <option value="ngung_dung" @selected($trangThai === 'ngung_dung')>Ngừng dùng</option>
                </select>
            </div>

            <button type="submit" class="ql-btn ql-btn-primary">
                <i class="bi bi-search"></i>
                Lọc
            </button>

            <a href="{{ route('admin.thuoc.index') }}" class="ql-btn ql-btn-cancel">
                Đặt lại
            </a>
        </form>

        <div class="ql-table-wrap">
            <table class="ql-table">
                <thead>
                    <tr>
                        <th>Mã thuốc</th>
                        <th>Tên thuốc</th>
                        <th>Đơn vị</th>
                        <th>Mô tả</th>
                        <th>Trạng thái</th>
                        <th style="text-align: center;">Số lần đã kê</th>
                        <th style="text-align: center;">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($thuocs as $thuoc)
                        @php($conDung = $thuoc->trang_thai === 'con_dung')
                        <tr>
                            <td class="ql-code">{{ $thuoc->ma_thuoc }}</td>
                            <td class="ql-name">{{ $thuoc->ten_thuoc }}</td>
                            <td>{{ $thuoc->don_vi }}</td>
                            <td class="ql-description">
                                {{ $thuoc->mo_ta ?: 'Chưa có mô tả' }}
                            </td>
                            <td>
                                <span class="ql-badge {{ $conDung ? 'ql-badge-on' : 'ql-badge-off' }}">
                                    {{ $conDung ? 'Còn dùng' : 'Ngừng dùng' }}
                                </span>
                            </td>
                            <td style="text-align: center;">{{ $thuoc->so_lan_ke }}</td>
                            <td>
                                <div class="ql-actions">
                                    <button
                                        type="button"
                                        class="ql-btn ql-btn-edit"
                                        data-edit-thuoc
                                        data-ten-thuoc="{{ $thuoc->ten_thuoc }}"
                                        data-don-vi="{{ $thuoc->don_vi }}"
                                        data-mo-ta="{{ $thuoc->mo_ta }}"
                                        data-update-url="{{ route('admin.thuoc.update', $thuoc->ma_thuoc) }}"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        Sửa
                                    </button>

                                    <form method="POST"
                                          action="{{ route('admin.thuoc.doi-trang-thai', $thuoc->ma_thuoc) }}"
                                          onsubmit="return confirm('{{ $conDung ? 'Ngừng sử dụng thuốc này? Bác sĩ sẽ không chọn được thuốc này khi kê đơn.' : 'Cho phép kê lại thuốc này?' }}');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="ql-btn ql-btn-warn">
                                            {{ $conDung ? 'Ngừng dùng' : 'Dùng lại' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ql-empty">
                                Không có thuốc phù hợp. Hãy thêm thuốc hoặc đổi điều kiện lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($thuocs->hasPages())
            <div class="ql-pagination">
                <p>
                    Hiển thị {{ $thuocs->firstItem() }}–{{ $thuocs->lastItem() }}
                    trong {{ $thuocs->total() }} thuốc
                </p>

                <nav class="ql-pages" aria-label="Phân trang">
                    @if ($thuocs->onFirstPage())
                        <span class="ql-page-disabled">‹ Trước</span>
                    @else
                        <a class="ql-page-link" href="{{ $thuocs->previousPageUrl() }}">‹ Trước</a>
                    @endif

                    @foreach (
                        $thuocs->getUrlRange(
                            max(1, $thuocs->currentPage() - 1),
                            min($thuocs->lastPage(), $thuocs->currentPage() + 1)
                        ) as $page => $url
                    )
                        @if ($page == $thuocs->currentPage())
                            <span class="ql-page-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="ql-page-link" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($thuocs->hasMorePages())
                        <a class="ql-page-link" href="{{ $thuocs->nextPageUrl() }}">Sau ›</a>
                    @else
                        <span class="ql-page-disabled">Sau ›</span>
                    @endif
                </nav>
            </div>
        @endif
    </section>
</div>

{{-- Hộp thoại cập nhật thuốc --}}
<div
    class="ql-modal"
    id="suaThuocModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="suaThuocTitle"
>
    <div class="ql-modal-box">
        <h2 id="suaThuocTitle">Cập nhật thuốc</h2>
        <p>Chỉnh sửa tên, đơn vị và mô tả. Mã thuốc được giữ nguyên.</p>

        <form id="suaThuocForm" method="POST" class="ql-modal-form">
            @csrf
            @method('PUT')

            <div class="ql-field">
                <label for="sua_ten_thuoc">Tên thuốc</label>
                <input
                    type="text"
                    id="sua_ten_thuoc"
                    name="ten_thuoc"
                    maxlength="150"
                    required
                >
            </div>

            <div class="ql-field">
                <label for="sua_don_vi">Đơn vị tính</label>
                <input
                    type="text"
                    id="sua_don_vi"
                    name="don_vi"
                    maxlength="50"
                    required
                >
            </div>

            <div class="ql-field">
                <label for="sua_mo_ta">Mô tả</label>
                <textarea id="sua_mo_ta" name="mo_ta" rows="3"></textarea>
            </div>

            <div class="ql-modal-actions">
                <button type="button" class="ql-btn ql-btn-cancel" id="dongSuaThuoc">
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
    const modal = document.getElementById('suaThuocModal');
    const form = document.getElementById('suaThuocForm');
    const tenInput = document.getElementById('sua_ten_thuoc');
    const donViInput = document.getElementById('sua_don_vi');
    const moTaInput = document.getElementById('sua_mo_ta');
    const closeButton = document.getElementById('dongSuaThuoc');

    if (!modal || !form || !tenInput || !donViInput || !moTaInput || !closeButton) {
        return;
    }

    document.querySelectorAll('[data-edit-thuoc]').forEach(function (button) {
        button.addEventListener('click', function () {
            form.action = button.dataset.updateUrl;
            tenInput.value = button.dataset.tenThuoc || '';
            donViInput.value = button.dataset.donVi || '';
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
