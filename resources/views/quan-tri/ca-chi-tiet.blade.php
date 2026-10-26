@extends('layouts.app')

@section('tieu-de', 'Chi tiết ca làm việc')
@section('active', 'qt-ca')

@section('noi-dung')
<style>
    .clinic-detail {
        max-width: 1120px;
        margin: 0 auto;
        padding: 8px 0 36px;
        color: #26364b;
    }

    .clinic-detail * {
        box-sizing: border-box;
    }

    .cd-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        padding: 9px 13px;
        border: 1px solid #dce6f2;
        border-radius: 9px;
        background: #fff;
        color: #365777;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s, border-color .2s;
    }

    .cd-back:hover {
        background: #f2f7fc;
        border-color: #c4d5e8;
        color: #214d7a;
    }

    .cd-header {
        padding: 25px 26px;
        margin-bottom: 24px;
        background: #fff;
        border: 1px solid #dfe8f2;
        border-radius: 15px;
        box-shadow: 0 4px 16px rgba(31, 55, 82, .04);
    }

    .cd-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: #3875a9;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .cd-header h1 {
        margin: 0;
        color: #1e3553;
        font-size: clamp(25px, 3vw, 32px);
        font-weight: 750;
        line-height: 1.35;
        letter-spacing: -.5px;
    }

    .cd-subtitle {
        margin-top: 10px;
        color: #63758b;
        font-size: 15px;
        line-height: 1.7;
    }

    .cd-subtitle strong {
        color: #334c69;
        font-weight: 650;
    }

    .cd-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin: 28px 0 14px;
    }

    .cd-section-heading h2 {
        margin: 0;
        color: #243b57;
        font-size: 20px;
        font-weight: 750;
    }

    .cd-section-heading p {
        margin: 5px 0 0;
        color: #718096;
        font-size: 14px;
        line-height: 1.6;
    }

    .cd-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border: 1px solid #dce8f6;
        border-radius: 9px;
        background: #f4f8fd;
        color: #315e8c;
        font-size: 13px;
        font-weight: 700;
    }

    .cd-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 14px;
        padding: 13px 15px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.65;
    }

    .cd-alert i {
        margin-top: 2px;
        font-size: 17px;
    }

    .cd-alert-success {
        color: #176b48;
        background: #effaf4;
        border-color: #cdebd9;
    }

    .cd-alert-danger {
        color: #a52c35;
        background: #fff4f4;
        border-color: #f4d4d6;
    }

    .cd-appointment-list {
        display: grid;
        gap: 18px;
    }

    .cd-appointment {
        overflow: hidden;
        background: #fff;
        border: 1px solid #dfe7f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(31, 55, 82, .04);
    }

    .cd-appointment-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 20px 22px;
        border-bottom: 1px solid #e8eef5;
        background: #fbfdff;
    }

    .cd-patient {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        min-width: 0;
    }

    .cd-patient-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        border-radius: 12px;
        background: #eaf3fb;
        color: #316d9e;
        font-size: 20px;
    }

    .cd-patient h3 {
        margin: 1px 0 6px;
        color: #253b57;
        font-size: 17px;
        font-weight: 750;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .cd-patient-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 14px;
        color: #697b90;
        font-size: 13px;
        line-height: 1.7;
    }

    .cd-patient-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .cd-time {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        border: 1px solid #d9e7f7;
        border-radius: 9px;
        background: #f0f6fd;
        color: #285a8b;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }

    .cd-account-warning {
        margin: 15px 22px 0;
        padding: 10px 12px;
        border: 1px solid #f4dfb2;
        border-radius: 9px;
        background: #fffaf0;
        color: #865d17;
        font-size: 13px;
        line-height: 1.65;
    }

    .cd-actions {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
        gap: 16px;
        padding: 20px 22px 22px;
    }

    .cd-action-box {
        min-width: 0;
        padding: 18px;
        border: 1px solid #e0e8f1;
        border-radius: 12px;
        background: #fff;
    }

    .cd-action-title {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 15px;
    }

    .cd-action-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        border-radius: 10px;
        background: #eaf3ff;
        color: #2865ad;
        font-size: 17px;
    }

    .cd-action-icon.danger {
        background: #fff0f0;
        color: #b83c45;
    }

    .cd-action-title h4 {
        margin: 0;
        color: #2b405b;
        font-size: 15px;
        font-weight: 750;
        line-height: 1.5;
    }

    .cd-action-title p {
        margin: 4px 0 0;
        color: #758398;
        font-size: 13px;
        line-height: 1.6;
    }

    .cd-label {
        display: block;
        margin-bottom: 7px;
        color: #40546c;
        font-size: 13px;
        font-weight: 650;
    }

    .cd-input {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #cfdbe8;
        border-radius: 9px;
        background: #fff;
        color: #2c3e54;
        font-family: inherit;
        font-size: 14px;
        line-height: 1.5;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .cd-input:focus {
        border-color: #5794cf;
        box-shadow: 0 0 0 3px rgba(67, 132, 193, .13);
    }

    .cd-input::placeholder {
        color: #97a4b5;
    }

    .cd-help {
        margin: 8px 0 0;
        color: #78879a;
        font-size: 12px;
        line-height: 1.65;
    }

    .cd-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 41px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.3;
        cursor: pointer;
        transition: background .18s, border-color .18s;
    }

    .cd-btn-primary {
        background: #2867ad;
        border-color: #2867ad;
        color: #fff;
    }

    .cd-btn-primary:hover {
        background: #20558f;
        border-color: #20558f;
        color: #fff;
    }

    .cd-btn-danger {
        background: #fff;
        border-color: #e7b8bc;
        color: #b3343e;
    }

    .cd-btn-danger:hover {
        background: #fff3f3;
        border-color: #d99198;
        color: #982832;
    }

    .cd-action-footer {
        margin-top: 13px;
    }

    .cd-empty {
        padding: 44px 22px;
        border: 1px solid #dfe7f0;
        border-radius: 14px;
        background: #fff;
        text-align: center;
    }

    .cd-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #eef5fb;
        color: #4778a4;
        font-size: 25px;
    }

    .cd-empty h3 {
        margin: 0 0 8px;
        color: #2b405b;
        font-size: 18px;
        font-weight: 750;
    }

    .cd-empty p {
        margin: 0;
        color: #718096;
        font-size: 14px;
        line-height: 1.7;
    }

    @media (max-width: 800px) {
        .cd-actions {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .clinic-detail {
            padding-top: 0;
        }

        .cd-header {
            padding: 20px 17px;
        }

        .cd-appointment-head {
            padding: 17px;
        }

        .cd-actions {
            padding: 16px;
        }

        .cd-action-box {
            padding: 15px;
        }

        .cd-time {
            margin-left: 57px;
            white-space: normal;
        }

        .cd-btn {
            width: 100%;
        }
    }
</style>

<div class="clinic-detail">
    <a href="{{ route('qt.ca') }}" class="cd-back">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        Quay lại danh sách ca làm việc
    </a>

    <header class="cd-header">
        <div class="cd-eyebrow">
            <i class="bi bi-hospital" aria-hidden="true"></i>
            Quản trị lịch khám
        </div>

        <h1>
            Ca {{ $ca->ten_ca }}
            <span>– {{ \Carbon\Carbon::parse($ca->ngay_lam)->format('d/m/Y') }}</span>
        </h1>

        <div class="cd-subtitle">
            Bác sĩ: <strong>{{ $ca->ten_bs }}</strong>
            <span aria-hidden="true"> · </span>
            Phòng khám: <strong>{{ $ca->ten_phong }}</strong>
        </div>
    </header>

    @if (session('thanh_cong'))
        <div class="cd-alert cd-alert-success" role="status">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <div>{{ session('thanh_cong') }}</div>
        </div>
    @endif

    @if (session('loi'))
        <div class="cd-alert cd-alert-danger" role="alert">
            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
            <div>{{ session('loi') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="cd-alert cd-alert-danger" role="alert">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
            <div>
                @foreach ($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="cd-section-heading">
        <div>
            <h2>Lịch hẹn trong ca</h2>
            <p>Quản lý việc đổi khung giờ hoặc hủy lịch khi có thay đổi lịch làm việc.</p>
        </div>

        <div class="cd-count">
            <i class="bi bi-calendar2-check" aria-hidden="true"></i>
            {{ $lichHen->count() }} lịch hẹn
        </div>
    </div>

    @forelse ($lichHen as $lh)
        <article class="cd-appointment">
            <div class="cd-appointment-head">
                <div class="cd-patient">
                    <div class="cd-patient-icon">
                        <i class="bi bi-person" aria-hidden="true"></i>
                    </div>

                    <div>
                        <h3>{{ $lh->ho_ten }}</h3>

                        <div class="cd-patient-meta">
                            <span>
                                <i class="bi bi-card-text" aria-hidden="true"></i>
                                Mã lịch hẹn: {{ $lh->ma_lich_hen }}
                            </span>

                            @if ($lh->so_dien_thoai)
                                <span>
                                    <i class="bi bi-telephone" aria-hidden="true"></i>
                                    {{ $lh->so_dien_thoai }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="cd-time">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    {{ substr($lh->gio_bat_dau, 0, 5) }}
                    – {{ substr($lh->gio_ket_thuc, 0, 5) }}
                </div>
            </div>

            @if (!$lh->ma_tk)
                <div class="cd-account-warning">
                    <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
                    Hồ sơ bệnh nhân chưa liên kết với tài khoản. Hệ thống không thể gửi thông báo đến tài khoản trên website.
                </div>
            @endif

            <div class="cd-actions">
                <section class="cd-action-box">
                    <div class="cd-action-title">
                        <div class="cd-action-icon">
                            <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                        </div>

                        <div>
                            <h4>Đổi khung giờ khám</h4>
                            <p>Chọn một khung giờ khác còn chỗ phù hợp với lịch khám.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('qt.lich-hen.doi', $lh->ma_lich_hen) }}">
                        @csrf

                        <label class="cd-label" for="khung-{{ $lh->ma_lich_hen }}">
                            Khung giờ thay thế
                        </label>

                        <select
                            id="khung-{{ $lh->ma_lich_hen }}"
                            name="ma_khung_gio_moi"
                            class="cd-input"
                            required
                        >
                            <option value="">-- Chọn ngày và giờ khám mới --</option>

                            @foreach ($khungMoi as $km)
                                <option value="{{ $km->ma_khung_gio }}">
                                    {{ \Carbon\Carbon::parse($km->ngay_lam)->format('d/m/Y') }}
                                    · {{ substr($km->gio_bat_dau, 0, 5) }}–{{ substr($km->gio_ket_thuc, 0, 5) }}
                                    (còn {{ $km->so_luot_toi_da }} chỗ)
                                </option>
                            @endforeach
                        </select>

                        <p class="cd-help">
                            Kiểm tra kỹ ngày, giờ và số chỗ còn lại trước khi xác nhận đổi lịch.
                        </p>

                        <div class="cd-action-footer">
                            <button type="submit" class="cd-btn cd-btn-primary">
                                <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
                                Xác nhận đổi lịch
                            </button>
                        </div>
                    </form>
                </section>

                <section class="cd-action-box">
                    <div class="cd-action-title">
                        <div class="cd-action-icon danger">
                            <i class="bi bi-calendar-x" aria-hidden="true"></i>
                        </div>

                        <div>
                            <h4>Hủy lịch hẹn</h4>
                            <p>Chỉ thực hiện khi lịch hẹn cần được hủy.</p>
                        </div>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('qt.lich-hen.huy', $lh->ma_lich_hen) }}"
                        onsubmit="return confirm('Mi có chắc chắn muốn hủy lịch hẹn này không? Hãy kiểm tra trước khi xác nhận.');"
                    >
                        @csrf

                        <label class="cd-label" for="ly-do-{{ $lh->ma_lich_hen }}">
                            Lý do hủy <span style="font-weight:400;color:#7b8797;">(không bắt buộc)</span>
                        </label>

                        <input
                            id="ly-do-{{ $lh->ma_lich_hen }}"
                            type="text"
                            name="ly_do"
                            class="cd-input"
                            maxlength="500"
                            placeholder="Nhập lý do hủy nếu có"
                        >

                        <p class="cd-help">
                            Hãy kiểm tra mã lịch hẹn và thông tin bệnh nhân trước khi hủy.
                        </p>

                        <div class="cd-action-footer">
                            <button type="submit" class="cd-btn cd-btn-danger">
                                <i class="bi bi-x-circle" aria-hidden="true"></i>
                                Xác nhận hủy lịch
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </article>
    @empty
        <section class="cd-empty">
            <div class="cd-empty-icon">
                <i class="bi bi-calendar2-check" aria-hidden="true"></i>
            </div>

            <h3>Không có lịch hẹn cần xử lý</h3>
            <p>
                Hiện tại không còn lịch hẹn ở trạng thái Đã đặt trong ca làm việc này.
            </p>
        </section>
    @endforelse
</div>
@endsection