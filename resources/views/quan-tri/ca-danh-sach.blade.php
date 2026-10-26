@extends('layouts.app')

@section('tieu-de', 'Quản trị – Ca làm việc')
@section('active', 'qt-ca')

@section('noi-dung')
<style>
    .qt-shell {
        max-width: 1200px;
        margin: 0 auto;
        padding: 8px 0 24px;
    }

    .qt-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .qt-title {
        margin: 0;
        color: #172b49;
        font-size: clamp(28px, 3vw, 38px);
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .qt-subtitle {
        margin-top: 6px;
        color: #6f82a0;
        font-size: 15px;
    }

    .qt-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(160px, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .qt-summary .stat-card {
        background: linear-gradient(135deg, #ffffff, #f3f7ff);
        border: 1px solid #dfeaf9;
        border-radius: 18px;
        padding: 18px 18px 16px;
        box-shadow: 0 10px 24px rgba(33, 57, 96, 0.05);
    }

    .qt-summary .stat-card .label {
        color: #7387a5;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
    }

    .qt-summary .stat-card .value {
        margin-top: 8px;
        font-size: clamp(22px, 2.6vw, 30px);
        color: #1d2f4e;
        font-weight: 800;
    }

    .board-card {
        background: #fff;
        border: 1px solid #e5edf9;
        border-radius: 22px;
        box-shadow: 0 12px 32px rgba(17, 31, 57, 0.06);
        overflow: hidden;
    }

    .board-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf2fa;
        background: linear-gradient(135deg, #f8fbff, #f4f8ff);
    }

    .board-head h3 {
        margin: 0;
        color: #1d2f4e;
        font-size: 1.25rem;
        font-weight: 800;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: #edf5ff;
        color: #285dbd;
        border: 1px solid #d9e9ff;
    }

    .board-table-wrap {
        overflow-x: auto;
    }

    .board-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 820px;
    }

    .board-table thead th {
        background: #f6f9fe;
        border-bottom: 1px solid #e7eefb;
        color: #5d7291;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 15px 18px;
        text-align: left;
    }

    .board-table tbody td {
        padding: 16px 18px;
        border-bottom: 1px solid #edf2fa;
        color: #23375a;
        font-size: 15px;
        vertical-align: middle;
        background: #fff;
    }

    .board-table tbody tr:hover td {
        background: #fbfdff;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 80px;
        padding: 7px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: #eaf7ef;
        color: #1b7f53;
        border: 1px solid #cbeed8;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #d4e2ff;
        background: #f1f6ff;
        color: #1f57b8;
        transition: 0.15s ease;
    }

    .btn-action:hover {
        background: #e6f0ff;
        color: #183f95;
    }

    .empty-state {
        padding: 48px 20px;
        text-align: center;
        color: #6d7f9a;
        font-size: 15px;
    }

    .note-box {
        margin-top: 18px;
        padding: 16px 18px;
        border-radius: 14px;
        background: linear-gradient(135deg, #eef7ff, #f4f9ff);
        border: 1px solid #dfeefc;
        color: #49668b;
        font-size: 14px;
        line-height: 1.7;
    }

    @media (max-width: 768px) {
        .qt-summary {
            grid-template-columns: 1fr;
        }

        .board-head {
            padding: 16px;
        }
    }
</style>

<div class="qt-shell">
    <div class="qt-header">
        <div>
            <h2 class="qt-title">Quản trị ca làm việc</h2>
            <div class="qt-subtitle">
                Theo dõi lịch khám theo ca và xử lý các lịch hẹn đã đặt.
            </div>
        </div>
    </div>

    <div class="qt-summary">
        <div class="stat-card">
            <div class="label">Tổng ca</div>
            <div class="value">{{ $ds->count() }}</div>
        </div>

        <div class="stat-card">
            <div class="label">Ca còn hoạt động</div>
            <div class="value">{{ $ds->filter(fn($r) => (int) $r->so_lich_hen > 0)->count() }}</div>
        </div>

        <div class="stat-card">
            <div class="label">Lịch hẹn</div>
            <div class="value">
                {{ $ds->sum(fn($r) => (int) $r->so_lich_hen) }}
            </div>
        </div>
    </div>

    <div class="board-card">
        <div class="board-head">
            <h3>Ca làm việc sắp tới</h3>
            <span class="chip">
                <i class="bi bi-calendar3"></i>
                Theo dõi và xử lý
            </span>
        </div>

        <div class="board-table-wrap">
            <table class="board-table">
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th>Ca</th>
                        <th>Bác sĩ</th>
                        <th>Phòng khám</th>
                        <th>Lịch hẹn</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ds as $r)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($r->ngay_lam)->format('d/m/Y') }}</td>
                            <td><strong>{{ $r->ten_ca }}</strong></td>
                            <td>{{ $r->ho_ten }}</td>
                            <td>{{ $r->ten_phong }}</td>
                            <td>
                                <span class="status-pill">{{ $r->so_lich_hen }}</span>
                            </td>
                            <td>
                                <a href="{{ route('qt.ca.chi-tiet', $r->ma_lich) }}" class="btn-action">
                                    <i class="bi bi-eye me-1"></i>
                                    Xử lý
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Chưa có ca làm việc sắp tới.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="note-box">
        Ca đã có lịch hẹn phải xử lý qua thao tác đổi hoặc hủy lịch hẹn trước khi thay đổi ca. Hệ thống sẽ tự động gửi thông báo đến bệnh nhân nếu có tài khoản và lịch hẹn tương ứng.
    </div>
</div>
@endsection