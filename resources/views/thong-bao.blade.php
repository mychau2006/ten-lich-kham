@extends('layouts.app')

@section('tieu-de', 'Thông báo')
@section('active', 'thong-bao')

@section('noi-dung')
<style>
    .notice-shell {
        max-width: 1100px;
        margin: 0 auto;
        padding: 8px 0 28px;
    }

    .notice-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .notice-title {
        margin: 0;
        font-size: clamp(28px, 4vw, 38px);
        font-weight: 800;
        color: #172b49;
        letter-spacing: -0.03em;
    }

    .notice-subtitle {
        margin-top: 6px;
        color: #6980a2;
        font-size: 15px;
    }

    .notice-stat {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 16px;
        background: linear-gradient(135deg, #edf5ff, #f5f8ff);
        border: 1px solid #dfeafc;
        color: #1d4d8f;
        font-weight: 700;
    }

    .notice-stat .badge-round {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dfeeff;
        color: #174a9f;
        font-size: 18px;
    }

    .notice-card {
        background: #fff;
        border: 1px solid #e5edf8;
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(20, 38, 68, 0.06);
        overflow: hidden;
    }

    .notice-card + .notice-card {
        margin-top: 16px;
    }

    .notice-card.unread {
        border-color: #d8e7ff;
        box-shadow: 0 12px 28px rgba(37, 88, 181, 0.08);
    }

    .notice-card-body {
        padding: 22px 22px 18px;
    }

    .notice-topline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .notice-bell {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #eaf2ff, #dfeaff);
        color: #245fbd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        border: 1px solid #dfeaff;
        flex-shrink: 0;
    }

    .notice-badge {
        background: linear-gradient(135deg, #1d69d3, #2d8bff);
        color: #fff;
        border-radius: 999px;
        font-size: 11px;
        padding: 7px 12px;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .notice-title-main {
        margin: 0;
        color: #1c2e4a;
        font-size: 1.18rem;
        font-weight: 800;
    }

    .notice-content {
        margin: 0;
        color: #4d607d;
        line-height: 1.7;
        white-space: pre-line;
        font-size: 15px;
    }

    .notice-meta {
        margin-top: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #7285a2;
        font-size: 13px;
        font-weight: 600;
    }

    .notice-empty {
        background: #fff;
        border: 1px solid #e4ebf6;
        border-radius: 22px;
        padding: 56px 24px;
        text-align: center;
        box-shadow: 0 14px 30px rgba(18, 35, 62, 0.04);
    }

    .notice-empty-icon {
        width: 86px;
        height: 86px;
        margin: 0 auto 18px;
        border-radius: 24px;
        background: linear-gradient(135deg, #edf3ff, #e9f7ef);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2c7b66;
        font-size: 38px;
    }

    .notice-empty h5 {
        font-size: 1.6rem;
        font-weight: 800;
        color: #1d2f4f;
        margin-bottom: 8px;
    }

    .notice-empty p {
        color: #657892;
        margin: 0;
        font-size: 15px;
    }

    .notice-actions {
        margin-top: 22px;
    }

    .btn-modern-primary {
        background: linear-gradient(135deg, #1e6fe8, #265dd5);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 11px 18px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(38, 93, 213, 0.22);
    }

    .btn-modern-primary:hover {
        color: #fff;
        filter: brightness(1.03);
    }

    @media (max-width: 768px) {
        .notice-card-body {
            padding: 18px 16px;
        }
        .notice-title-main {
            font-size: 1.08rem;
        }
    }
</style>

<div class="notice-shell">
    <div class="notice-header">
        <div>
            <h2 class="notice-title">Thông báo</h2>
            <div class="notice-subtitle">
                Theo dõi lịch khám, thay đổi ca và các cập nhật quan trọng từ phòng khám.
            </div>
        </div>

        <div class="notice-stat">
            <div class="badge-round">
                <i class="bi bi-bell-fill"></i>
            </div>
            <span>{{ $ds->count() }} thông báo</span>
        </div>
    </div>

    @if (session('thanh_cong'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 px-3 py-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('thanh_cong') }}
        </div>
    @endif

    @if ($ds->isEmpty())
        <div class="notice-empty">
            <div class="notice-empty-icon">
                <i class="bi bi-bell"></i>
            </div>
            <h5>Chưa có thông báo</h5>
            <p>
                Khi có thay đổi liên quan đến lịch khám, thông báo sẽ hiển thị tại đây.
            </p>
        </div>
    @else
        @foreach ($ds as $tb)
            <article class="notice-card {{ !(bool) $tb->da_doc ? 'unread' : '' }}">
                <div class="notice-card-body">
                    <div class="notice-topline">
                        <div class="d-flex align-items-center gap-3">
                            <div class="notice-bell">
                                <i class="bi bi-bell-fill"></i>
                            </div>
                            <div>
                                <h5 class="notice-title-main">{{ $tb->tieu_de }}</h5>
                            </div>
                        </div>

                        @if (!(bool) $tb->da_doc)
                            <span class="notice-badge">Mới</span>
                        @endif
                    </div>

                    <p class="notice-content">{{ $tb->noi_dung }}</p>

                    <div class="notice-meta">
                        <i class="bi bi-clock-history"></i>
                        <span>{{ \Carbon\Carbon::parse($tb->thoi_diem)->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    @endif

    <div class="notice-actions">
        <a href="{{ route('lich-hen') }}" class="btn btn-modern-primary">
            <i class="bi bi-calendar-check me-2"></i>
            Xem lịch khám của tôi
        </a>
    </div>
</div>
@endsection