@extends('layouts.app')

@section('tieu-de', 'Quản trị – Xử lý lịch hẹn của ca')
@section('active', 'qt-ca')

@section('noi-dung')
<style>
    .detail-shell {
        max-width: 1100px;
        margin: 0 auto;
        padding: 10px 0 28px;
    }

    .detail-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 12px;
        background: #eef5ff;
        color: #1d4d8f;
        text-decoration: none;
        font-weight: 700;
        border: 1px solid #dfeaff;
    }

    .detail-header {
        background: linear-gradient(135deg, #ffffff, #f4f8ff);
        border: 1px solid #e5edf9;
        border-radius: 22px;
        padding: 24px 22px;
        box-shadow: 0 12px 28px rgba(18, 35, 62, 0.05);
    }

    .detail-header h2 {
        margin: 0;
        color: #182d4f;
        font-size: clamp(28px, 3vw, 36px);
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .detail-header .meta {
        margin-top: 8px;
        color: #6780a5;
        font-size: 15px;
        font-weight: 600;
    }

    .alert-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(16, 31, 58, 0.06);
        padding: 14px 16px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .alert-success {
        background: linear-gradient(135deg, #ebfbf1, #e0f9ec);
        color: #1a7c52;
    }

    .alert-danger {
        background: linear-gradient(135deg, #fff1f2, #ffe9eb);
        color: #b42318;
    }

    .appointment-list {
        display: grid;
        gap: 18px;
        margin-top: 18px;
    }

    .appointment-card {
        background: #fff;
        border: 1px solid #e3ebf8;
        border-radius: 18px;
        box-shadow: 0 10px 26px rgba(17, 28, 50, 0.05);
        padding: 18px 18px 16px;
    }

    .appointment-main {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .patient-name {
        font-size: 1.05rem;
        color: #1d2d4b;
        font-weight: 800;
        margin: 0;
    }

    .time-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #edf5ff;
        color: #2a58b8;
        border: 1px solid #d8e7ff;
        border-radius: 999px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 700;
    }

    .small-meta {
        color: #667a98;
        font-size: 13px;
        line-height: 1.7;
    }

    .small-meta .warning {
        color: #c0392b;
        font-weight: 700;
    }

    .action-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 16px;
        margin-top: 16px;
    }

    .action-box {
        background: linear-gradient(135deg, #f9fbff, #f3f6ff);
        border: 1px solid #e4ebfb;
        border-radius: 16px;
        padding: 16px;
    }

    .action-box h6 {
        margin: 0 0 12px;
        font-weight: 800;
        color: #1e3258;
        font-size: 1rem;
    }

    .modern-select,
    .modern-input {
        width: 100%;
        border: 1px solid #d4e0f5;
        border-radius: 12px;
        padding: 10px 12px;
        background: #fff;
        color: #1d2d4b;
        font-size: 14px;
        outline: none;
    }

    .modern-select:focus,
    .modern-input:focus {
        border-color: #7fa7ff;
        box-shadow: 0 0 0 4px rgba(92, 138, 255, 0.12);
    }

    .btn-doi {
        background: linear-gradient(135deg, #1f6fe9, #275fd2);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 10px 14px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(39, 93, 213, 0.2);
    }

    .btn-huy {
        background: #fff;
        border: 1px solid #ffc9c6;
        color: #b42318;
        border-radius: 12px;
        padding: 10px 14px;
        font-weight: 700;
    }

    .empty-state {
        padding: 42px 18px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid #e6edf9;
        text-align: center;
        color: #6a7d9e;
        font-size: 15px;
        box-shadow: 0 10px 22px rgba(17, 28, 50, 0.04);
    }

    @media (max-width: 768px) {
        .action-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="detail-shell">
    <div class="detail-topbar">
        <a href="{{ route('qt.ca') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Quay lại danh sách ca
        </a>
    </div>

    <div class="detail-header">
        <h2>Ca {{ $ca->ten_ca }} – {{ \Carbon\Carbon::parse($ca->ngay_lam)->format('d/m/Y') }}</h2>
        <div class="meta">
            Bác sĩ: <strong>{{ $ca->ten_bs }}</strong> · Phòng: <strong>{{ $ca->ten_phong }}</strong>
        </div>
    </div>

    @if (session('thanh_cong'))
        <div class="alert alert-success alert-modern">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('thanh_cong') }}
        </div>
    @endif

    @if (session('loi'))
        <div class="alert alert-danger alert-modern">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('loi') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-modern">
            @foreach ($errors->all() as $loi)
                <div>{{ $loi }}</div>
            @endforeach
        </div>
    @endif

    @forelse ($lichHen as $lh)
        <div class="appointment-card">
            <div class="appointment-main">
                <div>
                    <p class="patient-name">{{ $lh->ho_ten }}</p>
                    <div class="small-meta">
                        Mã lịch hẹn: {{ $lh->ma_lich_hen }}
                        @if ($lh->so_dien_thoai)
                            · SĐT: {{ $lh->so_dien_thoai }}
                        @endif
                    </div>
                </div>

                <div class="time-chip">
                    <i class="bi bi-clock"></i>
                    {{ substr($lh->gio_bat_dau, 0, 5) }} – {{ substr($lh->gio_ket_thuc, 0, 5) }}
                </div>
            </div>

            <div class="small-meta">
                @if (!$lh->ma_tk)
                    <span class="warning">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Hồ sơ chưa có tài khoản, không gửi được thông báo trên website
                    </span>
                @endif
            </div>

            <div class="action-grid">
                <div class="action-box">
                    <h6>Đổi sang khung giờ khác</h6>

                    <form method="POST" action="{{ route('qt.lich-hen.doi', $lh->ma_lich_hen) }}">
                        @csrf
                        <select name="ma_khung_gio_moi" class="modern-select" required>
                            <option value="">Chọn khung giờ mới</option>
                            @foreach ($khungMoi as $km)
                                <option value="{{ $km->ma_khung_gio }}">
                                    {{ \Carbon\Carbon::parse($km->ngay_lam)->format('d/m/Y') }}
                                    {{ substr($km->gio_bat_dau, 0, 5) }}–{{ substr($km->gio_ket_thuc, 0, 5) }}
                                    (còn {{ $km->so_luot_toi_da }} chỗ)
                                </option>
                            @endforeach
                        </select>

                        <div class="mt-3">
                            <button type="submit" class="btn-doi">
                                <i class="bi bi-arrow-repeat me-1"></i>
                                Đổi lịch
                            </button>
                        </div>
                    </form>
                </div>

                <div class="action-box">
                    <h6>Hủy lịch hẹn</h6>

                    <form method="POST" action="{{ route('qt.lich-hen.huy', $lh->ma_lich_hen) }}"
                          onsubmit="return confirm('Bạn chắc chắn muốn hủy lịch hẹn này?');">
                        @csrf
                        <input type="text"
                               name="ly_do"
                               class="modern-input"
                               placeholder="Lý do hủy (không bắt buộc)">
                        <div class="mt-3">
                            <button type="submit" class="btn-huy">
                                <i class="bi bi-x-circle me-1"></i>
                                Hủy lịch
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            Ca này không còn lịch hẹn ở trạng thái Đã đặt.
        </div>
    @endforelse
</div>
@endsection