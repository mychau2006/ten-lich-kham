
@extends('layouts.app')

@section('tieu-de', 'Quản trị - Quản lý lịch hẹn')
@section('active', 'qt-lich-hen')

@section('noi-dung')
@php
    $mau = [
        'da_dat' => 'primary',
        'cho_kham' => 'info',
        'dang_kham' => 'warning',
        'hoan_thanh' => 'success',
        'da_huy' => 'secondary',
        'vang_mat' => 'danger',
    ];

    $giu = array_filter([
        'tu_ngay' => $tuNgay,
        'den_ngay' => $denNgay,
        'ma_ck' => $maCk,
        'tu_khoa' => $tuKhoa,
    ], fn ($v) => $v !== '');
@endphp

<style>
    .qt-lh {
        --lh-primary: #477fc5;
        --lh-primary-dark: #3268ad;
        --lh-text: #25354a;
        --lh-muted: #7b899b;
        --lh-border: #e7edf5;
        color: var(--lh-text);
    }

    .qt-lh .lh-panel {
        background: #fff;
        border: 1px solid var(--lh-border);
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 5px 22px rgba(40, 67, 100, .045);
    }

    .qt-lh .lh-heading {
        font-size: 1.35rem;
        font-weight: 750;
        letter-spacing: -.35px;
        color: #263d59;
    }

    .qt-lh .lh-subtitle {
        font-size: .9rem;
        color: var(--lh-muted);
        line-height: 1.6;
    }

    .qt-lh .lh-total {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        background: #edf5ff;
        border: 1px solid #dceaff;
        color: #3268ad;
        border-radius: 12px;
        font-size: .9rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .qt-lh .lh-flow {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .qt-lh .lh-step {
        display: block;
        min-width: 0;
        text-decoration: none;
        color: var(--lh-text);
        background: #f9fbfe;
        border: 1px solid var(--lh-border);
        border-radius: 15px;
        padding: 16px;
        transition: transform .18s ease, box-shadow .18s ease,
                    border-color .18s ease, background .18s ease;
    }

    .qt-lh .lh-step:hover {
        transform: translateY(-2px);
        border-color: #c4d9f5;
        box-shadow: 0 7px 18px rgba(55, 105, 170, .09);
        background: #fff;
    }

    .qt-lh .lh-step.is-active {
        background: #edf5ff;
        border-color: #9dc2f3;
        box-shadow: inset 0 0 0 1px rgba(71, 127, 197, .08);
    }

    .qt-lh .lh-step-number {
        font-size: 1.65rem;
        font-weight: 750;
        line-height: 1.3;
        color: #386fb5;
    }

    .qt-lh .lh-step-label {
        margin-top: 5px;
        font-size: .86rem;
        font-weight: 600;
        color: #66778d;
    }

    .qt-lh .lh-step.is-active .lh-step-label {
        color: #315f99;
    }

    .qt-lh .lh-other-status {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        align-items: center;
        margin-top: 14px;
    }

    .qt-lh .lh-status-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 13px;
        border: 1px solid var(--lh-border);
        border-radius: 11px;
        background: #fff;
        text-decoration: none;
        color: #66778d;
        font-size: .88rem;
        transition: all .18s ease;
    }

    .qt-lh .lh-status-link:hover {
        border-color: #c4d9f5;
        background: #f5f9ff;
        color: #3268ad;
    }

    .qt-lh .lh-status-link.is-active {
        border-color: #a9c8f0;
        background: #edf5ff;
        color: #3268ad;
        font-weight: 650;
    }

    .qt-lh .lh-status-count {
        min-width: 24px;
        padding: 2px 6px;
        text-align: center;
        border-radius: 7px;
        background: #f0f3f8;
        font-weight: 700;
        font-size: .8rem;
    }

    .qt-lh .lh-status-link.is-active .lh-status-count {
        background: #d8e9ff;
    }

    .qt-lh .form-label {
        color: #52647a;
        font-size: .84rem;
        font-weight: 650;
        margin-bottom: 7px;
    }

    .qt-lh .form-control,
    .qt-lh .form-select {
        min-height: 44px;
        border: 1px solid #dfe7f0;
        border-radius: 10px;
        color: #34465c;
        font-size: .9rem;
        background-color: #fff;
        box-shadow: none;
    }

    .qt-lh .form-control::placeholder {
        color: #a0abba;
    }

    .qt-lh .form-control:focus,
    .qt-lh .form-select:focus {
        border-color: #8db5e9;
        box-shadow: 0 0 0 3px rgba(71, 127, 197, .12);
    }

    .qt-lh .btn-chinh {
        min-height: 43px;
        border-radius: 10px;
        padding: 9px 17px;
        font-weight: 650;
        box-shadow: 0 3px 8px rgba(54, 106, 177, .12);
    }

    .qt-lh .btn-outline-secondary {
        min-height: 43px;
        border-radius: 10px;
        padding: 9px 15px;
    }

    .qt-lh .lh-table-wrap {
        border: 1px solid var(--lh-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .qt-lh .lh-table {
        min-width: 950px;
        margin-bottom: 0;
        font-size: .89rem;
    }

    .qt-lh .lh-table thead th {
        padding: 15px 13px;
        background: #f5f8fc;
        border-bottom: 1px solid #e4ebf4;
        color: #61738a;
        font-size: .79rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .qt-lh .lh-table tbody td {
        padding: 15px 13px;
        border-color: #edf1f6;
        vertical-align: middle;
    }

    .qt-lh .lh-table tbody tr {
        transition: background .15s ease;
    }

    .qt-lh .lh-table tbody tr:hover > * {
        background: #f8fbff;
    }

    .qt-lh .lh-id {
        color: #477fc5;
        font-weight: 750;
        white-space: nowrap;
    }

    .qt-lh .lh-patient {
        font-weight: 650;
        color: #33465e;
        margin-bottom: 4px;
    }

    .qt-lh .lh-secondary {
        color: var(--lh-muted);
        font-size: .81rem;
    }

    .qt-lh .lh-date {
        font-weight: 650;
        white-space: nowrap;
    }

    .qt-lh .lh-time {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 8px;
        background: #f0f6ff;
        color: #3c6ea9;
        font-size: .82rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .qt-lh .lh-table .badge {
        padding: 7px 10px;
        border-radius: 8px;
        font-weight: 650;
        font-size: .77rem;
    }

    .qt-lh .lh-table .text-bg-primary {
        background: #e8f1ff !important;
        color: #356db3 !important;
    }

    .qt-lh .lh-table .text-bg-info {
        background: #e4f7fa !important;
        color: #217b8a !important;
    }

    .qt-lh .lh-table .text-bg-warning {
        background: #fff3d8 !important;
        color: #9a6b12 !important;
    }

    .qt-lh .lh-table .text-bg-success {
        background: #e3f6eb !important;
        color: #26784b !important;
    }

    .qt-lh .lh-table .text-bg-secondary {
        background: #edf0f4 !important;
        color: #687587 !important;
    }

    .qt-lh .lh-table .text-bg-danger {
        background: #ffebeb !important;
        color: #b74747 !important;
    }

    .qt-lh .lh-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: 1px solid #cbdcf2;
        border-radius: 9px;
        background: #f3f8ff;
        color: #376eb3;
        padding: 8px 11px;
        font-size: .82rem;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        transition: all .18s ease;
    }

    .qt-lh .lh-detail-btn:hover {
        background: #477fc5;
        border-color: #477fc5;
        color: #fff;
    }

    .qt-lh .lh-empty {
        padding: 48px 20px !important;
        color: var(--lh-muted);
    }

    .qt-lh .lh-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: #edf5ff;
        color: #477fc5;
        font-size: 1.55rem;
        margin-bottom: 13px;
    }

    .qt-lh .pagination {
        gap: 5px;
        flex-wrap: wrap;
    }

    .qt-lh .pagination .page-link {
        border: 1px solid #e2eaf3;
        border-radius: 9px !important;
        color: #54708f;
        min-width: 36px;
        text-align: center;
        box-shadow: none;
    }

    .qt-lh .pagination .page-item.active .page-link {
        background: #477fc5;
        border-color: #477fc5;
        color: #fff;
    }

    .qt-lh .pagination .page-item.disabled .page-link {
        background: #f7f9fc;
        color: #b0bac7;
    }

    @media (max-width: 767.98px) {
        .qt-lh .lh-panel {
            padding: 17px;
            border-radius: 15px;
        }

        .qt-lh .lh-flow {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .qt-lh .lh-step {
            padding: 13px;
        }

        .qt-lh .lh-step-number {
            font-size: 1.45rem;
        }

        .qt-lh .lh-heading {
            font-size: 1.2rem;
        }
    }
</style>

<div class="qt-lh">

    {{-- Tổng quan trạng thái --}}
    <div class="lh-panel mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                          style="width:42px;height:42px;background:#edf5ff;color:#477fc5;">
                        <i class="bi bi-calendar2-check fs-5" aria-hidden="true"></i>
                    </span>
                    <span class="small fw-semibold" style="color:#477fc5;">QUẢN TRỊ HỆ THỐNG</span>
                </div>
                <h2 class="lh-heading mb-1">Quản lý lịch hẹn</h2>
                <div class="lh-subtitle">
                    Theo dõi tình trạng và tiến trình xử lý các lịch khám của bệnh nhân.
                </div>
            </div>

            <div class="lh-total">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                {{ $tongSo }} lịch hẹn
            </div>
        </div>

        <div class="lh-flow">
            @foreach (['da_dat', 'cho_kham', 'dang_kham', 'hoan_thanh'] as $k)
                <a
                    href="{{ route('qt.lich-hen.ds', $giu + ['trang_thai' => $k]) }}"
                    class="lh-step {{ $tt === $k ? 'is-active' : '' }}"
                >
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div class="lh-step-number">{{ $dem[$k] ?? 0 }}</div>

                        @if ($k === 'da_dat')
                            <i class="bi bi-calendar-check fs-5" style="color:#6e9ed8;" aria-hidden="true"></i>
                        @elseif ($k === 'cho_kham')
                            <i class="bi bi-hourglass-split fs-5" style="color:#52a8b5;" aria-hidden="true"></i>
                        @elseif ($k === 'dang_kham')
                            <i class="bi bi-heart-pulse fs-5" style="color:#d4a03c;" aria-hidden="true"></i>
                        @else
                            <i class="bi bi-check-circle fs-5" style="color:#56a77b;" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="lh-step-label">{{ $tenTt[$k] }}</div>
                </a>
            @endforeach
        </div>

        <div class="lh-other-status">
            @foreach (['da_huy', 'vang_mat'] as $k)
                <a
                    href="{{ route('qt.lich-hen.ds', $giu + ['trang_thai' => $k]) }}"
                    class="lh-status-link {{ $tt === $k ? 'is-active' : '' }}"
                >
                    <span>{{ $tenTt[$k] }}</span>
                    <span class="lh-status-count">{{ $dem[$k] ?? 0 }}</span>
                </a>
            @endforeach

            <a href="{{ route('qt.lich-hen.ds', $giu) }}"
               class="lh-status-link ms-md-auto">
                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                Tất cả trạng thái
            </a>
        </div>
    </div>

    {{-- Bộ lọc và danh sách --}}
    <div class="lh-panel">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <h2 class="lh-heading mb-1">Danh sách lịch hẹn</h2>
                <div class="lh-subtitle">
                    Tìm kiếm và lọc lịch hẹn theo ngày khám, chuyên khoa hoặc bệnh nhân.
                </div>
            </div>
            <span class="d-inline-flex align-items-center gap-2 small"
                  style="color:#7b899b;">
                <i class="bi bi-funnel" aria-hidden="true"></i>
                Bộ lọc tìm kiếm
            </span>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">
                @foreach ($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>
        @endif

        <form
            method="GET"
            action="{{ route('qt.lich-hen.ds') }}"
            class="row g-3 align-items-end mb-4"
        >
            <div class="col-12 col-md-6 col-lg-2">
                <label for="trang_thai" class="form-label">Trạng thái</label>
                <select id="trang_thai" name="trang_thai" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    @foreach ($tenTt as $ma => $ten)
                        <option value="{{ $ma }}" @selected($tt === $ma)>
                            {{ $ten }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6 col-lg-2">
                <label for="tu_ngay" class="form-label">Từ ngày khám</label>
                <input
                    id="tu_ngay"
                    type="date"
                    name="tu_ngay"
                    value="{{ $tuNgay }}"
                    class="form-control"
                >
            </div>

            <div class="col-12 col-md-6 col-lg-2">
                <label for="den_ngay" class="form-label">Đến ngày khám</label>
                <input
                    id="den_ngay"
                    type="date"
                    name="den_ngay"
                    value="{{ $denNgay }}"
                    class="form-control"
                >
            </div>

            <div class="col-12 col-md-6 col-lg-2">
                <label for="ma_ck" class="form-label">Chuyên khoa</label>
                <select id="ma_ck" name="ma_ck" class="form-select">
                    <option value="">Tất cả chuyên khoa</option>
                    @foreach ($dsCk as $c)
                        <option
                            value="{{ $c->ma_ck }}"
                            @selected((string) $maCk === (string) $c->ma_ck)
                        >
                            {{ $c->ten_ck }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-8 col-lg-4">
                <label for="tu_khoa" class="form-label">Tìm bệnh nhân</label>
                <input
                    id="tu_khoa"
                    type="search"
                    name="tu_khoa"
                    value="{{ $tuKhoa }}"
                    class="form-control"
                    placeholder="Tên, số điện thoại hoặc mã lịch hẹn"
                >
            </div>

            <div class="col-12 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-chinh">
                    <i class="bi bi-search me-1" aria-hidden="true"></i>
                    Lọc lịch hẹn
                </button>

                <a href="{{ route('qt.lich-hen.ds') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>
                    Đặt lại
                </a>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <div class="fw-bold" style="color:#344a64;">Kết quả tìm kiếm</div>
                <div class="lh-subtitle mt-1">
                    Hiển thị {{ $ds->count() }} lịch hẹn trên trang hiện tại
                </div>
            </div>

            <div class="small rounded-3 px-3 py-2"
                 style="background:#f4f7fb;color:#718096;">
                Trang <strong style="color:#3d628e;">{{ $ds->currentPage() }}</strong>
                / {{ max(1, $ds->lastPage()) }}
            </div>
        </div>

        <div class="lh-table-wrap">
            <div class="table-responsive">
                <table class="table table-hover align-middle lh-table">
                    <thead>
                        <tr>
                            <th>Mã lịch hẹn</th>
                            <th>Bệnh nhân</th>
                            <th>Ngày khám</th>
                            <th>Giờ khám</th>
                            <th>Bác sĩ</th>
                            <th>Chuyên khoa</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($ds as $r)
                            <tr>
                                <td>
                                    <span class="lh-id">#{{ $r->ma_lich_hen }}</span>
                                </td>

                                <td>
                                    <div class="lh-patient">{{ $r->ten_bn }}</div>
                                    @if ($r->so_dien_thoai)
                                        <div class="lh-secondary">
                                            <i class="bi bi-telephone me-1" aria-hidden="true"></i>
                                            {{ $r->so_dien_thoai }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="lh-date">
                                        {{ \Carbon\Carbon::parse($r->ngay_lam)->format('d/m/Y') }}
                                    </div>
                                    <div class="lh-secondary mt-1">{{ $r->ten_ca }}</div>
                                </td>

                                <td>
                                    <span class="lh-time">
                                        {{ substr($r->gio_bat_dau, 0, 5) }}
                                        – {{ substr($r->gio_ket_thuc, 0, 5) }}
                                    </span>
                                </td>

                                <td>{{ $r->ten_bs }}</td>

                                <td>
                                    <span style="color:#61738a;">{{ $r->ten_ck }}</span>
                                </td>

                                <td>
                                    <span class="badge text-bg-{{ $mau[$r->trang_thai] ?? 'secondary' }}">
                                        {{ $tenTt[$r->trang_thai] ?? $r->trang_thai }}
                                    </span>

                                    @if ($r->uu_tien)
                                        <div class="mt-2">
                                            <span class="badge"
                                                  style="background:#fff3dc;color:#9b701e;">
                                                <i class="bi bi-star-fill me-1" aria-hidden="true"></i>
                                                Ưu tiên
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('qt.lich-hen.ct', $r->ma_lich_hen) }}"
                                        class="lh-detail-btn"
                                    >
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center lh-empty">
                                    <span class="lh-empty-icon">
                                        <i class="bi bi-calendar2-x" aria-hidden="true"></i>
                                    </span>
                                    <div class="fw-bold mb-1" style="color:#52647a;">
                                        Không tìm thấy lịch hẹn
                                    </div>
                                    <div class="small">
                                        Mi thử thay đổi điều kiện lọc để tìm kết quả phù hợp.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            {{ $ds->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
