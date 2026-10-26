@extends('layouts.app')

@section('tieu-de', 'Thông báo')
@section('active', 'thong-bao')

@section('noi-dung')
<style>
    .tb-page {
        max-width: 1120px;
        margin: 0 auto;
        padding: 8px 0 36px;
        color: #243247;
    }

    .tb-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 26px;
        flex-wrap: wrap;
    }

    .tb-heading h1 {
        margin: 0;
        font-size: 30px;
        line-height: 1.35;
        font-weight: 750;
        letter-spacing: -0.5px;
        color: #1e3557;
    }

    .tb-heading p {
        margin: 7px 0 0;
        color: #64748b;
        font-size: 15px;
        line-height: 1.6;
    }

    .tb-count {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 11px 16px;
        border: 1px solid #dbe7f5;
        border-radius: 12px;
        background: #f5f9ff;
        color: #285ca8;
        font-size: 14px;
        font-weight: 650;
        white-space: nowrap;
    }

    .tb-count i {
        font-size: 18px;
    }

    .tb-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .tb-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 21px 22px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        transition: border-color .18s ease,
                    box-shadow .18s ease;
    }

    .tb-item:hover {
        border-color: #c7d8ef;
        box-shadow: 0 5px 18px rgba(30, 53, 87, .06);
    }

    .tb-item.tb-unread {
        background: #f8fbff;
        border-color: #cbdcf4;
    }

    .tb-icon {
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf2ff;
        color: #2863b8;
        font-size: 20px;
    }

    .tb-main {
        min-width: 0;
        flex: 1;
    }

    .tb-title-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }

    .tb-title {
        margin: 0;
        color: #243b5a;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .tb-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        background: #e7f0ff;
        color: #2459a6;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .tb-content {
        margin: 0;
        color: #475569;
        font-size: 15px;
        line-height: 1.75;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .tb-time {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 13px;
        color: #718096;
        font-size: 13px;
        line-height: 1.5;
    }

    .tb-time i {
        font-size: 14px;
    }

    .tb-empty {
        padding: 52px 24px;
        text-align: center;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
    }

    .tb-empty-icon {
        width: 66px;
        height: 66px;
        margin: 0 auto 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f0f5fc;
        color: #4776b7;
        font-size: 28px;
    }

    .tb-empty h2 {
        margin: 0 0 8px;
        color: #243b5a;
        font-size: 20px;
        font-weight: 700;
    }

    .tb-empty p {
        max-width: 440px;
        margin: 0 auto;
        color: #64748b;
        font-size: 15px;
        line-height: 1.7;
    }

    .tb-footer {
        display: flex;
        justify-content: flex-start;
        margin-top: 24px;
    }

    .tb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 11px 17px;
        border: 1px solid #2863b8;
        border-radius: 10px;
        background: #2863b8;
        color: #fff;
        font-size: 14px;
        font-weight: 650;
        text-decoration: none;
        transition: background .18s ease, border-color .18s ease;
    }

    .tb-btn:hover {
        background: #204f96;
        border-color: #204f96;
        color: #fff;
    }

    @media (max-width: 768px) {
        .tb-page {
            padding-top: 2px;
        }

        .tb-heading {
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .tb-heading h1 {
            font-size: 26px;
        }

        .tb-item {
            gap: 12px;
            padding: 17px 15px;
        }

        .tb-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
            font-size: 18px;
        }

        .tb-title {
            font-size: 16px;
        }

        .tb-empty {
            padding: 40px 18px;
        }

        .tb-footer .tb-btn {
            width: 100%;
        }
    }
</style>

<div class="tb-page">
    <header class="tb-heading">
        <div>
            <h1>Thông báo</h1>
            <p>
                Cập nhật thông tin về lịch khám và những thay đổi liên quan đến lịch hẹn của bạn.
            </p>
        </div>

        <div class="tb-count">
            <i class="bi bi-bell" aria-hidden="true"></i>
            <span>{{ $ds->count() }} thông báo</span>
        </div>
    </header>

    @if (session('thanh_cong'))
        <div class="alert alert-success mb-4" role="status">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
            {{ session('thanh_cong') }}
        </div>
    @endif

    @if ($ds->isEmpty())
        <section class="tb-empty">
            <div class="tb-empty-icon">
                <i class="bi bi-bell" aria-hidden="true"></i>
            </div>

            <h2>Chưa có thông báo</h2>

            <p>
                Khi có thông tin mới hoặc thay đổi liên quan đến lịch khám,
                thông báo sẽ được hiển thị tại đây.
            </p>
        </section>
    @else
        <div class="tb-list">
            @foreach ($ds as $tb)
                <article class="tb-item {{ !(bool) $tb->da_doc ? 'tb-unread' : '' }}">
                    <div class="tb-icon">
                        <i class="bi bi-bell-fill" aria-hidden="true"></i>
                    </div>

                    <div class="tb-main">
                        <div class="tb-title-row">
                            <h2 class="tb-title">{{ $tb->tieu_de }}</h2>

                            @if (!(bool) $tb->da_doc)
                                <span class="tb-badge">Mới</span>
                            @endif
                        </div>

                        <p class="tb-content">{{ $tb->noi_dung }}</p>

                        <div class="tb-time">
                            <i class="bi bi-clock" aria-hidden="true"></i>
                            <time>
                                {{ \Carbon\Carbon::parse($tb->thoi_diem)->format('d/m/Y H:i') }}
                            </time>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <div class="tb-footer">
        <a href="{{ route('lich-hen') }}" class="tb-btn">
            <i class="bi bi-calendar-check" aria-hidden="true"></i>
            Xem lịch khám của tôi
        </a>
    </div>
</div>
@endsection