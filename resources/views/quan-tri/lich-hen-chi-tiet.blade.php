
@extends('layouts.app')

@section('tieu-de', 'Quản trị - Chi tiết lịch hẹn')
@section('active', 'qt-lich-hen')

@section('noi-dung')
@php
    $luong = ['da_dat', 'cho_kham', 'dang_kham', 'hoan_thanh'];
    $viTri = array_search($lh->trang_thai, $luong, true);

    $mau = [
        'da_dat' => 'primary',
        'cho_kham' => 'info',
        'dang_kham' => 'warning',
        'hoan_thanh' => 'success',
        'da_huy' => 'secondary',
        'vang_mat' => 'danger',
    ];
@endphp

<style>
    .qt-ct {
        --ct-primary: #477fc5;
        --ct-text: #2d4058;
        --ct-muted: #7c899b;
        --ct-border: #e5ecf4;
        color: var(--ct-text);
    }

    .qt-ct .ct-panel {
        background: #fff;
        border: 1px solid var(--ct-border);
        border-radius: 17px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 5px 22px rgba(40, 67, 100, .045);
    }

    .qt-ct .ct-title {
        font-size: 1.3rem;
        font-weight: 750;
        letter-spacing: -.3px;
        color: #2b405a;
    }

    .qt-ct .ct-subtitle {
        color: var(--ct-muted);
        font-size: .9rem;
        line-height: 1.65;
    }

    .qt-ct .ct-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        text-decoration: none;
        color: #477fc5;
        font-weight: 600;
        font-size: .9rem;
        transition: color .15s ease;
    }

    .qt-ct .ct-back:hover {
        color: #2d609f;
    }

    .qt-ct .ct-id {
        display: inline-block;
        padding: 5px 10px;
        border: 1px solid #dce9fa;
        border-radius: 8px;
        background: #edf5ff;
        color: #376db0;
        font-size: .87rem;
        font-weight: 700;
    }

    .qt-ct .ct-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        border-radius: 10px;
        font-size: .86rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .qt-ct .ct-status-primary {
        color: #356db3;
        background: #eaf2ff;
    }

    .qt-ct .ct-status-info {
        color: #247b8b;
        background: #e4f7fa;
    }

    .qt-ct .ct-status-warning {
        color: #966c18;
        background: #fff3d8;
    }

    .qt-ct .ct-status-success {
        color: #28794c;
        background: #e4f6eb;
    }

    .qt-ct .ct-status-secondary {
        color: #697789;
        background: #edf0f4;
    }

    .qt-ct .ct-status-danger {
        color: #b54747;
        background: #ffebeb;
    }

    .qt-ct .ct-section-title {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 22px;
        font-size: 1.03rem;
        font-weight: 750;
        color: #344a64;
    }

    .qt-ct .ct-section-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        border-radius: 12px;
        background: #edf5ff;
        color: #477fc5;
        font-size: 1.1rem;
    }

    .qt-ct .ct-info {
        display: grid;
        grid-template-columns: minmax(115px, 42%) minmax(0, 1fr);
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #edf1f6;
        margin: 0;
        font-size: .9rem;
    }

    .qt-ct .ct-info:first-of-type {
        padding-top: 0;
    }

    .qt-ct .ct-info:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .qt-ct .ct-info dt {
        color: var(--ct-muted);
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .qt-ct .ct-info dd {
        color: #34475e;
        font-weight: 600;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .qt-ct .ct-muted-value {
        color: #9aa5b3 !important;
        font-weight: 450 !important;
    }

    .qt-ct .ct-timeline {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .qt-ct .ct-step {
        position: relative;
        padding: 14px 10px;
        border: 1px solid #e5ebf3;
        border-radius: 12px;
        text-align: center;
        color: #8a97a8;
        background: #fafbfd;
        font-size: .83rem;
        font-weight: 650;
    }

    .qt-ct .ct-step-icon {
        display: block;
        font-size: 1.15rem;
        margin-bottom: 7px;
    }

    .qt-ct .ct-step.is-done {
        color: #347d58;
        background: #eff9f3;
        border-color: #d5ecdf;
    }

    .qt-ct .ct-step.is-current {
        color: #356db3;
        background: #edf5ff;
        border-color: #a9c9f0;
        box-shadow: inset 0 0 0 1px rgba(71, 127, 197, .08);
    }

    .qt-ct .ct-note {
        padding: 13px 15px;
        border-radius: 11px;
        background: #f6f9fd;
        color: #77869a;
        font-size: .83rem;
        line-height: 1.65;
    }

    .qt-ct .ct-record {
        padding: 14px 0;
        border-bottom: 1px solid #edf1f6;
    }

    .qt-ct .ct-record:first-child {
        padding-top: 0;
    }

    .qt-ct .ct-record:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .qt-ct .ct-record-title {
        color: #34475e;
        font-weight: 700;
        font-size: .92rem;
    }

    .qt-ct .ct-record-body {
        color: #66778c;
        font-size: .88rem;
        line-height: 1.7;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .qt-ct .ct-empty {
        padding: 15px;
        border-radius: 11px;
        background: #f7f9fc;
        color: #8491a2;
        font-size: .88rem;
        line-height: 1.65;
    }

    .qt-ct .ct-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 45px;
        padding: 10px 17px;
        border: 0;
        border-radius: 11px;
        background: #477fc5;
        color: #fff;
        text-decoration: none;
        font-size: .9rem;
        font-weight: 650;
        box-shadow: 0 4px 10px rgba(71, 127, 197, .16);
        transition: background .18s ease, transform .18s ease;
    }

    .qt-ct .ct-action:hover {
        background: #3268ad;
        color: #fff;
        transform: translateY(-1px);
    }

    .qt-ct .ct-action:focus-visible,
    .qt-ct .ct-back:focus-visible {
        outline: 3px solid #bcd7fa;
        outline-offset: 3px;
    }

    @media (max-width: 767.98px) {
        .qt-ct .ct-panel {
            padding: 17px;
            border-radius: 14px;
        }

        .qt-ct .ct-timeline {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .qt-ct .ct-info {
            grid-template-columns: minmax(100px, 40%) minmax(0, 1fr);
            gap: 8px;
            font-size: .86rem;
        }

        .qt-ct .ct-title {
            font-size: 1.2rem;
        }
    }
</style>

<div class="qt-ct">

    {{-- Đường dẫn quay lại --}}
    <div class="mb-3">
        <a href="{{ route('qt.lich-hen.ds') }}" class="ct-back">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Quay lại danh sách lịch hẹn
        </a>
    </div>

    {{-- Tiêu đề --}}
    <div class="ct-panel mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="ct-section-icon">
                        <i class="bi bi-calendar2-check" aria-hidden="true"></i>
                    </span>
                    <span class="small fw-semibold" style="color:#477fc5;">
                        THÔNG TIN LỊCH KHÁM
                    </span>
                </div>

                <h2 class="ct-title mb-2">Chi tiết lịch hẹn</h2>

                <div class="ct-subtitle">
                    Mã lịch hẹn:
                    <span class="ct-id">#{{ $lh->ma_lich_hen }}</span>
                </div>
            </div>

            <span class="ct-status ct-status-{{ $mau[$lh->trang_thai] ?? 'secondary' }}">
                <i class="bi bi-circle-fill" style="font-size:7px;" aria-hidden="true"></i>
                {{ $tenTt[$lh->trang_thai] ?? $lh->trang_thai }}
            </span>
        </div>
    </div>

    {{-- Tiến trình --}}
    <section class="ct-panel mb-4">
        <div class="ct-section-title">
            <span class="ct-section-icon">
                <i class="bi bi-signpost-split" aria-hidden="true"></i>
            </span>
            <div>
                <div>Luồng trạng thái lịch hẹn</div>
                <div class="ct-subtitle mt-1" style="font-weight:400;">
                    Tiến trình xử lý của lịch khám
                </div>
            </div>
        </div>

        <div class="ct-timeline">
            @foreach ($luong as $i => $k)
                @php
                    if ($viTri === false) {
                        $lop = '';
                    } elseif ($i < $viTri) {
                        $lop = 'is-done';
                    } elseif ($i === $viTri) {
                        $lop = 'is-current';
                    } else {
                        $lop = '';
                    }
                @endphp

                <div class="ct-step {{ $lop }}">
                    <i class="ct-step-icon bi
                        @if ($i < ($viTri === false ? 0 : $viTri))
                            bi-check-circle-fill
                        @elseif ($i === $viTri)
                            bi-record-circle
                        @else
                            bi-circle
                        @endif
                    " aria-hidden="true"></i>

                    {{ $tenTt[$k] }}
                </div>
            @endforeach
        </div>

        @if ($lh->trang_thai === 'da_huy' || $lh->trang_thai === 'vang_mat')
            <div class="mt-3">
                <span class="ct-status ct-status-{{ $mau[$lh->trang_thai] }}">
                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                    {{ $tenTt[$lh->trang_thai] }}
                </span>
            </div>
        @endif

        <div class="ct-note mt-3">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Luồng trên thể hiện trạng thái hiện tại của lịch hẹn, không phải nhật ký các lần thay đổi trạng thái.
        </div>
    </section>

    <div class="row g-3">

        {{-- Thông tin khám --}}
        <div class="col-12 col-lg-6">
            <section class="ct-panel">
                <h3 class="ct-section-title">
                    <span class="ct-section-icon">
                        <i class="bi bi-calendar2-check" aria-hidden="true"></i>
                    </span>
                    Thông tin khám
                </h3>

                <dl class="mb-0">
                    <div class="ct-info">
                        <dt>Ngày khám</dt>
                        <dd>{{ \Carbon\Carbon::parse($lh->ngay_lam)->format('d/m/Y') }}</dd>
                    </div>

                    <div class="ct-info">
                        <dt>Ca làm việc</dt>
                        <dd>{{ $lh->ten_ca }}</dd>
                    </div>

                    <div class="ct-info">
                        <dt>Giờ khám</dt>
                        <dd>
                            {{ substr($lh->gio_bat_dau, 0, 5) }}
                            – {{ substr($lh->gio_ket_thuc, 0, 5) }}
                        </dd>
                    </div>

                    <div class="ct-info">
                        <dt>Bác sĩ</dt>
                        <dd>{{ $lh->ten_bs }}</dd>
                    </div>

                    <div class="ct-info">
                        <dt>Chuyên khoa</dt>
                        <dd>{{ $lh->ten_ck }}</dd>
                    </div>

                    <div class="ct-info">
                        <dt>Phòng khám</dt>
                        <dd>{{ $lh->ten_phong }}</dd>
                    </div>

                    <div class="ct-info">
                        <dt>Lịch ưu tiên</dt>
                        <dd>
                            @if ($lh->uu_tien)
                                <span style="color:#9a701f;">
                                    <i class="bi bi-star-fill me-1" aria-hidden="true"></i>Có
                                </span>
                            @else
                                <span class="ct-muted-value">Không</span>
                            @endif
                        </dd>
                    </div>

                    <div class="ct-info">
                        <dt>Thời điểm check-in</dt>
                        <dd>
                            @if ($lh->thoi_diem_check_in)
                                {{ \Carbon\Carbon::parse($lh->thoi_diem_check_in)->format('d/m/Y H:i') }}
                            @else
                                <span class="ct-muted-value">Chưa check-in</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>
        </div>

        {{-- Thông tin bệnh nhân --}}
        <div class="col-12 col-lg-6">
            <section class="ct-panel">
                <h3 class="ct-section-title">
                    <span class="ct-section-icon">
                        <i class="bi bi-person-vcard" aria-hidden="true"></i>
                    </span>
                    Thông tin bệnh nhân
                </h3>

                <dl class="mb-0">
                    <div class="ct-info">
                        <dt>Họ tên</dt>
                        <dd>{{ $lh->ten_bn }}</dd>
                    </div>

                    <div class="ct-info">
                        <dt>Ngày sinh</dt>
                        <dd>
                            {{ $lh->ngay_sinh
                                ? \Carbon\Carbon::parse($lh->ngay_sinh)->format('d/m/Y')
                                : 'Chưa có thông tin' }}
                        </dd>
                    </div>

                    <div class="ct-info">
                        <dt>Số điện thoại</dt>
                        <dd>{{ $lh->so_dien_thoai ?: 'Chưa có thông tin' }}</dd>
                    </div>

                    <div class="ct-info">
                        <dt>Tài khoản bệnh nhân</dt>
                        <dd>
                            @if ($lh->tk_bn)
                                <span style="color:#28794c;">
                                    <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                                    Đã liên kết
                                </span>
                            @else
                                <span class="ct-muted-value">Chưa liên kết</span>
                            @endif
                        </dd>
                    </div>

                    <div class="ct-info">
                        <dt>Số điện thoại tài khoản đặt</dt>
                        <dd>{{ $lh->sdt_nguoi_dat ?: 'Không có thông tin' }}</dd>
                    </div>

                    <div class="ct-info">
                        <dt>Vai trò người đặt</dt>
                        <dd>{{ $lh->vai_tro_nguoi_dat ?: 'Không xác định' }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        {{-- Phiếu khám --}}
        <div class="col-12 col-lg-6">
            <section class="ct-panel">
                <h3 class="ct-section-title">
                    <span class="ct-section-icon">
                        <i class="bi bi-clipboard2-pulse" aria-hidden="true"></i>
                    </span>
                    Phiếu khám
                </h3>

                @if ($phieu)
                    <dl class="mb-0">
                        <div class="ct-info">
                            <dt>Mã phiếu</dt>
                            <dd>{{ $phieu->ma_phieu }}</dd>
                        </div>

                        <div class="ct-info">
                            <dt>Chẩn đoán</dt>
                            <dd>{{ $phieu->chan_doan ?: 'Chưa ghi nhận' }}</dd>
                        </div>

                        <div class="ct-info">
                            <dt>Lời dặn</dt>
                            <dd>{{ $phieu->loi_dan ?: 'Chưa ghi nhận' }}</dd>
                        </div>
                    </dl>
                @else
                    <div class="ct-empty">
                        <i class="bi bi-clipboard2 me-1" aria-hidden="true"></i>
                        Chưa có phiếu khám cho lịch hẹn này.
                    </div>
                @endif
            </section>
        </div>

        {{-- Thông báo --}}
        <div class="col-12 col-lg-6">
            <section class="ct-panel">
                <h3 class="ct-section-title">
                    <span class="ct-section-icon">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                    </span>
                    Thông báo liên quan
                </h3>

                @forelse ($thongBao as $tb)
                    <div class="ct-record">
                        <div class="ct-subtitle mb-2">
                            <i class="bi bi-clock me-1" aria-hidden="true"></i>
                            {{ \Carbon\Carbon::parse($tb->thoi_diem)->format('d/m/Y H:i') }}
                        </div>

                        <div class="ct-record-title mb-2">{{ $tb->tieu_de }}</div>
                        <div class="ct-record-body">{{ $tb->noi_dung }}</div>
                    </div>
                @empty
                    <div class="ct-empty">
                        <i class="bi bi-bell-slash me-1" aria-hidden="true"></i>
                        Chưa có thông báo liên quan đến lịch hẹn này.
                    </div>
                @endforelse
            </section>
        </div>
    </div>

    {{-- Thao tác --}}
    @if ($lh->trang_thai === 'da_dat')
        <div class="mt-4">
            <a
                href="{{ route('qt.ca.chi-tiet', $lh->ma_lich) }}"
                class="ct-action"
            >
                <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                Xử lý đổi hoặc hủy lịch trong ca
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    @endif
</div>
@endsection
