@extends('layouts.app')

@section('tieu-de', 'Lịch làm việc & Điều phối')
@section('active', 'lich-lam-viec')

@php
    $caSang = $caLamViecs->first(function ($ca) {
        return str_contains(mb_strtolower($ca->ten_ca), 'sáng')
            || str_contains(mb_strtolower($ca->ten_ca), 'sang');
    }) ?? $caLamViecs->first();

    $caChieu = $caLamViecs->first(function ($ca) use ($caSang) {
        $ten = mb_strtolower($ca->ten_ca);

        return $ca->ma_ca !== $caSang?->ma_ca
            && (
                str_contains($ten, 'chiều')
                || str_contains($ten, 'chieu')
            );
    }) ?? $caLamViecs->first(
        fn ($ca) => $ca->ma_ca !== $caSang?->ma_ca
    );

    $haiCa = collect([$caSang, $caChieu])
        ->filter()
        ->unique('ma_ca')
        ->values();

    $ngayHomNay = today()->toDateString();
    $maBsDangChon = request('ma_bs', '');
    $maCkDangChon = request('ma_ck', '');
@endphp

@section('noi-dung')
{{-- lich-lam-viec.blade.php | phiên bản v4 (chân hộp thoại dạng lưới, luôn hiện hai nút) --}}
<style>
    .schedule-page {
        --primary: #079669;
        --primary-dark: #057653;
        --border: #dce4ee;
        --muted: #66758a;
        padding: 24px;
        color: #243247;
        font-family: Arial, sans-serif;
        font-size: 15px;
    }

    .schedule-page * { box-sizing: border-box; }

    .schedule-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .schedule-heading h2 {
        margin: 0;
        font-size: 26px;
        font-weight: 750;
    }

    .schedule-subtitle {
        margin-top: 7px;
        color: var(--muted);
        font-size: 14px;
    }

    .schedule-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .schedule-btn {
        min-height: 44px;
        padding: 10px 17px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
        color: #243247;
        font-size: 15px;
        font-weight: 650;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
    }

    .schedule-btn-primary {
        color: #fff;
        background: var(--primary);
        border-color: var(--primary);
    }

    .schedule-btn-primary:hover {
        background: var(--primary-dark);
        color: #fff;
    }

    .schedule-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .schedule-filter {
        display: grid;
        grid-template-columns: minmax(180px, 1fr) minmax(180px, 1fr)
            minmax(170px, .8fr) auto;
        gap: 14px;
        align-items: end;
        padding: 18px;
        border: 1px solid var(--border);
        background: #fff;
        border-radius: 14px;
        margin-bottom: 18px;
    }

    .schedule-field label {
        display: block;
        margin-bottom: 7px;
        font-size: 15px;
        font-weight: 650;
        color: #46556a;
    }

    .schedule-field input,
    .schedule-field select {
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #cbd6e3;
        border-radius: 9px;
        background: #fff;
        color: #26364b;
        font-size: 15px;
    }

    .schedule-field input:focus,
    .schedule-field select:focus {
        border-color: var(--primary);
        outline: 3px solid #d8f4e8;
    }

    .schedule-calendar-card {
        border: 1px solid var(--border);
        border-radius: 14px;
        background: #fff;
        overflow: hidden;
    }

    .schedule-calendar-head {
        padding: 18px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .schedule-calendar-head h3 {
        font-size: 18px;
        font-weight: 750;
        margin: 0;
    }

    .schedule-week-nav {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .schedule-week-nav a {
        color: #3e536d;
        text-decoration: none;
        font-size: 14px;
        padding: 8px 11px;
        border: 1px solid var(--border);
        border-radius: 8px;
    }

    .schedule-week-nav a:hover { background: #f2f7fc; }

    .schedule-table-wrap { overflow-x: auto; }

    .schedule-table {
        width: 100%;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
    }

    .schedule-table th {
        background: #f5f8fc;
        border-bottom: 1px solid var(--border);
        border-right: 1px solid #e9eef5;
        padding: 14px 8px;
        text-align: center;
        font-size: 14px;
        font-weight: 750;
        color: #43536a;
    }

    .schedule-table th:last-child,
    .schedule-table td:last-child { border-right: 0; }

    .schedule-table th.past-day {
        color: #9ba6b4;
        background: #f1f3f6;
    }

    .schedule-table td {
        border-bottom: 1px solid #e9eef5;
        border-right: 1px solid #e9eef5;
        padding: 9px;
        vertical-align: top;
        background: #fff;
    }

    .schedule-table tr:last-child td { border-bottom: 0; }

    .doctor-row td {
        padding: 13px 16px;
        background: #f9fbfe;
    }

    .doctor-name { font-size: 15px; font-weight: 750; }

    .doctor-info {
        margin-top: 4px;
        font-size: 13px;
        color: var(--muted);
    }

    .schedule-day-cell { height: 150px; }

    .schedule-event {
        display: block;
        width: 100%;
        padding: 10px 9px;
        margin-bottom: 8px;
        border: 1px solid #a8e8cc;
        border-radius: 9px;
        background: #edfbf4;
        color: #08794e;
    }

    .schedule-event.afternoon {
        border-color: #ffda87;
        background: #fff9e9;
        color: #a65b00;
    }

    .schedule-event strong {
        display: block;
        font-size: 14px;
        font-weight: 750;
        margin-bottom: 4px;
    }

    .schedule-event small {
        display: block;
        font-size: 12px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .schedule-event form { margin-top: 8px; }

    .schedule-event button {
        width: 100%;
        padding: 7px 4px;
        border: 1px solid currentColor;
        border-radius: 7px;
        background: #fff;
        color: inherit;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
    }

    .schedule-add {
        width: 100%;
        min-height: 38px;
        margin-bottom: 7px;
        padding: 7px 4px;
        border: 1px dashed #c9d5e3;
        border-radius: 8px;
        background: #fff;
        color: #5b6e85;
        font-size: 13px;
        cursor: pointer;
    }

    .schedule-add:hover {
        border-color: var(--primary);
        background: #f0fbf6;
        color: var(--primary-dark);
    }

    .schedule-day-cell.past-day { background: #f6f7f9; }

    .schedule-day-cell.past-day .schedule-event { opacity: .55; }

    .schedule-day-cell.past-day .schedule-add { display: none; }

    .schedule-empty {
        text-align: center;
        color: var(--muted);
        padding: 36px 12px !important;
        font-size: 15px;
    }

    /* Hộp thoại */
    .schedule-modal {
        position: fixed;
        inset: 0;
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(21, 35, 53, .48);
        backdrop-filter: blur(3px);
    }

    .schedule-modal.show { display: flex; }

    .schedule-modal-box {
        position: relative;
        width: min(100%, 560px);
        max-height: 92vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 24px 80px rgba(19, 36, 58, .25);
        animation: scheduleAppear .18s ease-out;
    }

    @keyframes scheduleAppear {
        from { opacity: 0; transform: translateY(10px) scale(.99); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .schedule-modal-head {
        padding: 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #e8edf3;
        background: #f8fafc;
    }

    .schedule-modal-title {
        margin: 0;
        font-size: 21px;
        font-weight: 750;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .schedule-modal-close {
        width: 38px;
        height: 38px;
        flex: 0 0 auto;
        border: 0;
        border-radius: 9px;
        background: transparent;
        color: #8492a5;
        font-size: 27px;
        cursor: pointer;
    }

    .schedule-modal-body { padding: 22px 24px; }

    .schedule-modal-body .schedule-field { margin-bottom: 17px; }

    .schedule-room-note {
        margin-top: 7px;
        font-size: 13px;
        color: var(--muted);
        line-height: 1.5;
    }

    .schedule-capacity {
        border: 1px solid var(--border);
        border-radius: 10px;
        overflow: hidden;
        margin-top: 9px;
    }

    .schedule-capacity-title {
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        background: #f4f7fb;
        font-size: 15px;
        font-weight: 750;
    }

    .schedule-capacity-title span {
        color: var(--primary);
        font-size: 13px;
        font-weight: 650;
    }

    .schedule-capacity-scroll {
        max-height: 200px;
        overflow-y: auto;
    }

    .schedule-capacity table {
        width: 100%;
        border-collapse: collapse;
    }

    .schedule-capacity th,
    .schedule-capacity td {
        padding: 10px 13px;
        border-bottom: 1px solid #e8edf3;
        text-align: left;
        font-size: 14px;
    }

    .schedule-capacity th {
        background: #fff;
        color: #5d6d81;
        font-size: 13px;
    }

    .schedule-capacity td:last-child,
    .schedule-capacity th:last-child { text-align: right; }

    .schedule-capacity tr:last-child td { border-bottom: 0; }

    /*
      HỘP THOẠI TẠO CA — bố cục cột:
      đầu (cố định) / thân (cuộn) / chân (cố định, luôn thấy hai nút).
      Chỉ áp dụng cho #createScheduleModal, không ảnh hưởng hộp thông báo.
    */
    #createScheduleModal .schedule-modal-box {
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
        max-height: 92vh;
    }

    #createScheduleModal .schedule-modal-head {
        flex: 0 0 auto;
    }

    #createScheduleModal #createScheduleForm {
        display: flex !important;
        flex-direction: column !important;
        flex: 1 1 auto;
        min-height: 0;
        margin: 0;
    }

    #createScheduleModal .schedule-modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    /* Cố định chân hộp thoại và luôn hiển thị đủ hai nút */
    #createScheduleModal .schedule-modal-foot {
        display: grid !important;
        grid-template-columns: 100px minmax(0, 1fr) !important;
        align-items: center !important;
        gap: 12px !important;
        width: 100% !important;
        flex: 0 0 auto !important;
        padding: 16px 24px 22px !important;
        border-top: 1px solid #e8edf3 !important;
        background: #fff !important;
        visibility: visible !important;
        opacity: 1 !important;
        position: relative !important;
        z-index: 5 !important;
    }

    #createScheduleModal .schedule-modal-foot button {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        position: static !important;
        float: none !important;
        width: 100% !important;
        min-width: 0 !important;
        min-height: 46px !important;
        margin: 0 !important;
        padding: 10px 12px !important;
        visibility: visible !important;
        opacity: 1 !important;
        white-space: nowrap !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        cursor: pointer;
    }

    #createScheduleModal .schedule-cancel-button {
        grid-column: 1 !important;
        grid-row: 1 !important;
        color: #243247 !important;
        background: #fff !important;
        border: 1px solid #cbd6e3 !important;
    }

    #createScheduleModal #saveScheduleButton {
        grid-column: 2 !important;
        grid-row: 1 !important;
        color: #fff !important;
        background: #079669 !important;
        border: 1px solid #079669 !important;
    }

    #createScheduleModal #saveScheduleButton:hover:not(:disabled) {
        background: #057653 !important;
    }

    #createScheduleModal #saveScheduleButton:disabled {
        opacity: .55 !important;
        cursor: not-allowed !important;
    }

    @media (max-width: 560px) {
        #createScheduleModal .schedule-modal-foot {
            grid-template-columns: 75px minmax(0, 1fr) !important;
            gap: 8px !important;
            padding: 14px 17px 18px !important;
        }

        #createScheduleModal .schedule-modal-foot button {
            font-size: 12px !important;
            padding: 10px 6px !important;
        }
    }

    /* Hộp thoại thông báo thành công / lỗi */
    .schedule-notice {
        width: min(100%, 510px);
        text-align: center;
        padding: 34px 30px 30px;
    }

    .schedule-notice-icon {
        width: 84px;
        height: 84px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        border: 5px solid #e1f4d9;
        border-radius: 50%;
        color: #78c85e;
        font-size: 48px;
    }

    .schedule-notice.error .schedule-notice-icon {
        border-color: #ffe0df;
        color: #df5a57;
    }

    .schedule-notice h3 {
        font-size: 25px;
        line-height: 1.35;
        font-weight: 750;
        margin: 0 0 13px;
        color: #424b57;
    }

    .schedule-notice p {
        color: #647184;
        font-size: 16px;
        line-height: 1.6;
        overflow-wrap: anywhere;
        margin: 0 0 24px;
    }

    .schedule-notice .schedule-btn-primary {
        min-width: 135px;
        min-height: 48px;
    }

    .schedule-notice-list {
        text-align: left;
        margin: 0 0 22px;
        padding-left: 22px;
        color: #b42318;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    body.schedule-modal-open { overflow: hidden; }

    @media (max-width: 900px) {
        .schedule-page { padding: 16px; }
        .schedule-filter { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 560px) {
        .schedule-page { padding: 12px; }
        .schedule-heading h2 { font-size: 22px; }
        .schedule-filter { grid-template-columns: 1fr; }
        .schedule-modal-head { padding: 17px; }
        .schedule-modal-body { padding: 18px 17px; }

        .schedule-notice { padding: 28px 20px 24px; }
        .schedule-notice h3 { font-size: 22px; }
        .schedule-notice p { font-size: 15px; }
    }
</style>

<div class="schedule-page">
    <div class="schedule-heading">
        <div>
            <h2>Lịch làm việc &amp; Điều phối</h2>
            <div class="schedule-subtitle">
                Quản lý lịch bác sĩ và phân bổ lượt khám theo ca.
            </div>
        </div>

        <div class="schedule-actions">
            <button type="button"
                    class="schedule-btn schedule-btn-primary"
                    id="openScheduleModal">
                <span aria-hidden="true">＋</span>
                Tạo ca làm việc
            </button>

            <button type="button"
                    class="schedule-btn schedule-btn-secondary"
                    onclick="window.print()">
                <span aria-hidden="true">⇩</span>
                Xuất file
            </button>
        </div>
    </div>

    <form method="GET"
          action="{{ route('admin.lich-lam-viec.index') }}"
          class="schedule-filter">

        <div class="schedule-field">
            <label for="filter_bs">Bác sĩ</label>
            <select name="ma_bs" id="filter_bs">
                <option value="">Tất cả bác sĩ</option>
                @foreach ($bacSis as $bs)
                    <option value="{{ $bs->ma_bs }}"
                        @selected($maBsDangChon == $bs->ma_bs)>
                        {{ $bs->nhanVien?->ho_ten ?? $bs->ma_bs }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="schedule-field">
            <label for="filter_ck">Chuyên khoa</label>
            <select name="ma_ck" id="filter_ck">
                <option value="">Tất cả chuyên khoa</option>
                @foreach ($chuyenKhoas as $ck)
                    <option value="{{ $ck->ma_ck }}"
                        @selected($maCkDangChon == $ck->ma_ck)>
                        {{ $ck->ten_ck }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="schedule-field">
            <label for="filter_ngay">Ngày trong tuần</label>
            <input type="date"
                   name="ngay"
                   id="filter_ngay"
                   value="{{ $ngayChon->toDateString() }}">
        </div>

        <button type="submit" class="schedule-btn schedule-btn-secondary">
            Lọc lịch
        </button>
    </form>

    <section class="schedule-calendar-card">
        <div class="schedule-calendar-head">
            <h3>
                Lịch ca làm việc
                <span style="font-weight:400;color:#718096">
                    ({{ $ngayDauTuan->format('d/m/Y') }}
                    – {{ $ngayCuoiTuan->format('d/m/Y') }})
                </span>
            </h3>

            <div class="schedule-week-nav">
                <a href="{{ route('admin.lich-lam-viec.index', [
                    'ngay' => $ngayDauTuan->copy()->subWeek()->toDateString(),
                    'ma_bs' => $maBsDangChon,
                    'ma_ck' => $maCkDangChon
                ]) }}">← Tuần trước</a>

                <a href="{{ route('admin.lich-lam-viec.index', [
                    'ngay' => $ngayHomNay,
                    'ma_bs' => $maBsDangChon,
                    'ma_ck' => $maCkDangChon
                ]) }}">Hôm nay</a>

                <a href="{{ route('admin.lich-lam-viec.index', [
                    'ngay' => $ngayDauTuan->copy()->addWeek()->toDateString(),
                    'ma_bs' => $maBsDangChon,
                    'ma_ck' => $maCkDangChon
                ]) }}">Tuần sau →</a>
            </div>
        </div>

        <div class="schedule-table-wrap">
            <table class="schedule-table">
                <thead>
                    <tr>
                        @foreach ($ngayTrongTuan as $ngay)
                            @php
                                $laNgayQua = $ngay->toDateString() < $ngayHomNay;
                            @endphp
                            <th class="{{ $laNgayQua ? 'past-day' : '' }}">
                                {{ $ngay->dayOfWeek === 0 ? 'Chủ nhật' : 'Thứ ' . ($ngay->dayOfWeek + 1) }}
                                <br>
                                <span style="font-weight:400">
                                    {{ $ngay->format('d/m/Y') }}
                                </span>
                            </th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bacSis as $bacSi)
                        <tr class="doctor-row">
                            <td colspan="7">
                                <div class="doctor-name">
                                    {{ $bacSi->nhanVien?->ho_ten ?? $bacSi->ma_bs }}
                                </div>
                                <div class="doctor-info">
                                    {{ $bacSi->chuyenKhoa?->ten_ck ?? 'Chưa có chuyên khoa' }}
                                    &nbsp;·&nbsp; Phòng:
                                    {{ $bacSi->phongKham?->ma_phong ?? 'Chưa phân phòng' }}
                                </div>
                            </td>
                        </tr>

                        <tr>
                            @foreach ($ngayTrongTuan as $ngay)
                                @php
                                    $laNgayQua = $ngay->toDateString() < $ngayHomNay;
                                @endphp

                                <td class="schedule-day-cell {{ $laNgayQua ? 'past-day' : '' }}">
                                    @foreach ($haiCa as $ca)
                                        @php
                                            $key = $bacSi->ma_bs . '|'
                                                . $ngay->toDateString() . '|'
                                                . $ca->ma_ca;

                                            $lich = $lichTheoKhoa->get($key);
                                            $laCaSang = $ca->ma_ca === $caSang?->ma_ca;
                                            $tenCa = $laCaSang ? 'Sáng' : 'Chiều';

                                            $soDaDat = $lich
                                                ? $lich->khungGioKham->sum(function ($khung) {
                                                    return $khung->lichHen
                                                        ->filter(fn ($hen) => $hen->trang_thai !== 'da_huy')
                                                        ->count();
                                                })
                                                : 0;
                                        @endphp

                                        @if ($lich)
                                            <div class="schedule-event {{ !$laCaSang ? 'afternoon' : '' }}">
                                                <strong>{{ $tenCa }} ✓</strong>
                                                <small>
                                                    {{ substr($ca->gio_bat_dau, 0, 5) }}
                                                    – {{ substr($ca->gio_ket_thuc, 0, 5) }}
                                                </small>
                                                <small>
                                                    Phòng {{ $lich->phongKham?->ma_phong ?? $lich->ma_phong }}
                                                </small>
                                                <small>
                                                    Đã đặt: {{ $soDaDat }}/{{ $lich->so_luot_du_kien }} lượt
                                                </small>

                                                @if (!$laNgayQua)
                                                    <form method="POST"
                                                          action="{{ route('admin.lich-lam-viec.toggle') }}"
                                                          onsubmit="return confirm('Hủy ca {{ $tenCa }} ngày {{ $ngay->format('d/m/Y') }} của {{ $bacSi->nhanVien?->ho_ten ?? $bacSi->ma_bs }}?')">
                                                        @csrf
                                                        <input type="hidden" name="ma_bs" value="{{ $bacSi->ma_bs }}">
                                                        <input type="hidden" name="ma_ca" value="{{ $ca->ma_ca }}">
                                                        <input type="hidden" name="ngay_lam" value="{{ $ngay->toDateString() }}">
                                                        <button type="submit">Hủy ca</button>
                                                    </form>
                                                @endif
                                            </div>
                                        @elseif (!$laNgayQua)
                                            <button type="button"
                                                    class="schedule-add"
                                                    data-bs="{{ $bacSi->ma_bs }}"
                                                    data-ngay="{{ $ngay->toDateString() }}"
                                                    data-ca="{{ $ca->ma_ca }}"
                                                    onclick="openCreateForCell(this)">
                                                + Xếp ca {{ $tenCa }}
                                            </button>
                                        @endif
                                    @endforeach
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="schedule-empty">
                                Không tìm thấy bác sĩ theo bộ lọc đã chọn.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Hộp thoại tạo ca --}}
<div class="schedule-modal" id="createScheduleModal" aria-hidden="true">
    <div class="schedule-modal-box"
         role="dialog"
         aria-modal="true"
         aria-labelledby="createScheduleTitle">

        <div class="schedule-modal-head">
            <h3 class="schedule-modal-title" id="createScheduleTitle">
                <span style="color:#079669">▦</span>
                Thêm lịch / Ca làm việc
            </h3>
            <button type="button"
                    class="schedule-modal-close"
                    data-close-modal="createScheduleModal"
                    aria-label="Đóng">×</button>
        </div>

        <form method="POST"
              action="{{ route('admin.lich-lam-viec.store') }}"
              id="createScheduleForm">
            @csrf

            <div class="schedule-modal-body">
                <div class="schedule-field">
                    <label for="form_bs">Chọn bác sĩ <span style="color:#dc2626">*</span></label>
                    <select name="ma_bs" id="form_bs" required>
                        <option value="">Chọn bác sĩ</option>
                        @foreach ($bacSis as $bs)
                            <option value="{{ $bs->ma_bs }}"
                                    data-room="{{ $bs->ma_phong ?? '' }}"
                                    data-room-name="{{ $bs->phongKham?->ma_phong ?? '' }}"
                                    @selected(old('ma_bs', $maBsDangChon) == $bs->ma_bs)>
                                {{ $bs->nhanVien?->ho_ten ?? $bs->ma_bs }}
                                — {{ $bs->phongKham?->ma_phong ?? 'Chưa phân phòng' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="schedule-room-note" id="roomNote">
                        Phòng khám tự lấy theo phòng đã phân công cho bác sĩ.
                    </div>
                </div>

                <div class="schedule-field">
                    <label for="form_date">Ngày làm việc <span style="color:#dc2626">*</span></label>
                    <input type="date"
                           name="ngay_lam"
                           id="form_date"
                           min="{{ $ngayHomNay }}"
                           value="{{ old('ngay_lam', $ngayChon->toDateString()) }}"
                           required>
                </div>

                <div class="schedule-field">
                    <label for="form_ca">Ca làm việc <span style="color:#dc2626">*</span></label>
                    <select name="ma_ca" id="form_ca" required>
                        <option value="">Chọn ca</option>
                        @foreach ($caLamViecs as $ca)
                            <option value="{{ $ca->ma_ca }}"
                                    data-start="{{ substr($ca->gio_bat_dau, 0, 5) }}"
                                    data-end="{{ substr($ca->gio_ket_thuc, 0, 5) }}"
                                    data-minutes="{{ $ca->thoi_luong_khung }}"
                                    @selected(old('ma_ca') == $ca->ma_ca)>
                                {{ $ca->ten_ca }}
                                ({{ substr($ca->gio_bat_dau, 0, 5) }}
                                – {{ substr($ca->gio_ket_thuc, 0, 5) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="schedule-field">
                    <label for="form_total">
                        Tổng số lượt dự kiến trong ca
                        <span style="color:#dc2626">*</span>
                    </label>
                    <input type="number"
                           name="so_luot_du_kien"
                           id="form_total"
                           value="{{ old('so_luot_du_kien', 10) }}"
                           min="1"
                           max="300"
                           step="1"
                           required>
                    <div class="schedule-room-note">
                        Tối đa 300 lượt mỗi ca; mỗi khung giờ tối đa 10 lượt.
                    </div>
                </div>

                <div class="schedule-capacity">
                    <div class="schedule-capacity-title">
                        <div>Phân chia khung giờ tự động</div>
                        <span id="slotSummary">Chọn ca để xem</span>
                    </div>

                    <div class="schedule-capacity-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Khung giờ</th>
                                    <th>Tối đa</th>
                                </tr>
                            </thead>
                            <tbody id="slotPreview">
                                <tr>
                                    <td colspan="2" style="text-align:center;color:#718096">
                                        Chọn ca làm việc để tạo bản xem trước.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="schedule-room-note" id="capacityNote" aria-live="polite">
                    Số lượt được phân bổ tự động và không vượt quá 10 lượt mỗi khung.
                </div>
            </div>

            {{-- Chân hộp thoại: luôn hiển thị cả hai nút --}}
            <div class="schedule-modal-foot">
                <button type="button"
                        class="schedule-btn schedule-btn-secondary schedule-cancel-button"
                        data-close-modal="createScheduleModal">
                    Hủy
                </button>

                <button type="submit"
                        class="schedule-btn schedule-btn-primary"
                        id="saveScheduleButton">
                    ✓ Đồng ý &amp; Lưu ca
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Hộp thoại thông báo --}}
<div class="schedule-modal" id="noticeModal" aria-hidden="true">
    <div class="schedule-modal-box schedule-notice"
         id="noticeBox"
         role="dialog"
         aria-modal="true"
         aria-labelledby="noticeTitle">

        <div class="schedule-notice-icon" id="noticeIcon">✓</div>
        <h3 id="noticeTitle">Thành công</h3>
        <p id="noticeMessage"></p>
        <ul class="schedule-notice-list" id="noticeErrors" style="display:none"></ul>

        <button type="button"
                class="schedule-btn schedule-btn-primary"
                id="closeNoticeButton">
            Hoàn tất
        </button>
    </div>
</div>

<script>
(function () {
    const createModal = document.getElementById('createScheduleModal');
    const noticeModal = document.getElementById('noticeModal');
    const form = document.getElementById('createScheduleForm');
    const doctorSelect = document.getElementById('form_bs');
    const dateInput = document.getElementById('form_date');
    const shiftSelect = document.getElementById('form_ca');
    const totalInput = document.getElementById('form_total');
    const slotPreview = document.getElementById('slotPreview');
    const slotSummary = document.getElementById('slotSummary');
    const capacityNote = document.getElementById('capacityNote');
    const saveButton = document.getElementById('saveScheduleButton');
    const roomNote = document.getElementById('roomNote');
    const today = '{{ $ngayHomNay }}';
    const noticeAutoCloseMs = 1200;
    let noticeTimer = null;

    const flashMessage = @json(session('thong_bao') ?? session('success') ?? session('message') ?? null);
    const formErrors = @json($errors->all());

    function openModal(modal) {
        if (!modal) return;
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('schedule-modal-open');
    }

    function closeModal(modal) {
        if (!modal) return;
        if (modal === noticeModal) clearTimeout(noticeTimer);
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');

        if (!document.querySelector('.schedule-modal.show')) {
            document.body.classList.remove('schedule-modal-open');
        }
    }

    document.getElementById('openScheduleModal').addEventListener('click', function () {
        openModal(createModal);
        updateRoomNote();
        updateSlotPreview();
    });

    document.querySelectorAll('[data-close-modal]').forEach(function (button) {
        button.addEventListener('click', function () {
            closeModal(document.getElementById(button.dataset.closeModal));
        });
    });

    document.getElementById('closeNoticeButton').addEventListener('click', function () {
        closeModal(noticeModal);
    });

    [createModal, noticeModal].forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal(createModal);
            closeModal(noticeModal);
        }
    });

    window.openCreateForCell = function (button) {
        doctorSelect.value = button.dataset.bs;
        dateInput.value = button.dataset.ngay;
        shiftSelect.value = button.dataset.ca;
        totalInput.value = '10';

        updateRoomNote();
        updateSlotPreview();
        openModal(createModal);
    };

    function updateRoomNote() {
        const option = doctorSelect.options[doctorSelect.selectedIndex];
        const room = option ? option.dataset.roomName : '';

        if (!option || !option.value) {
            roomNote.textContent = 'Phòng khám tự lấy theo phòng đã phân công cho bác sĩ.';
        } else if (!option.dataset.room) {
            roomNote.textContent = 'Bác sĩ chưa được phân phòng. Hãy phân phòng trong mục Bác sĩ và lễ tân.';
        } else {
            roomNote.textContent = 'Phòng được sử dụng: ' + room + '.';
        }
    }

    function timeToMinutes(value) {
        const parts = value.split(':').map(Number);
        return parts[0] * 60 + parts[1];
    }

    function formatTime(totalMinutes) {
        const hour = Math.floor(totalMinutes / 60);
        const minute = totalMinutes % 60;

        return String(hour).padStart(2, '0')
            + ':' + String(minute).padStart(2, '0');
    }

    function updateSlotPreview() {
        const option = shiftSelect.options[shiftSelect.selectedIndex];
        const total = Number(totalInput.value);

        slotPreview.innerHTML = '';
        saveButton.disabled = false;
        capacityNote.style.color = '';

        if (!option || !option.value) {
            slotSummary.textContent = 'Chọn ca để xem';
            slotPreview.innerHTML =
                '<tr><td colspan="2" style="text-align:center;color:#718096">Chọn ca làm việc để tạo bản xem trước.</td></tr>';
            capacityNote.textContent = 'Số lượt được phân bổ tự động.';
            return;
        }

        const startMinutes = timeToMinutes(option.dataset.start);
        const endMinutes = timeToMinutes(option.dataset.end);
        const interval = Number(option.dataset.minutes);

        if (!interval || endMinutes <= startMinutes) {
            slotSummary.textContent = 'Ca chưa hợp lệ';
            slotPreview.innerHTML =
                '<tr><td colspan="2">Kiểm tra giờ và thời lượng khung của ca làm việc.</td></tr>';
            saveButton.disabled = true;
            return;
        }

        const slots = [];

        for (let minute = startMinutes; minute < endMinutes; minute += interval) {
            slots.push({
                start: minute,
                end: Math.min(minute + interval, endMinutes)
            });
        }

        const maxCapacity = slots.length * 10;
        const validTotal = Number.isInteger(total) && total >= 1 && total <= 300;
        const enoughSlots = validTotal && total >= slots.length;
        const capacityEnough = validTotal && total <= maxCapacity;

        slotSummary.textContent = slots.length + ' khung (' + interval + ' phút)';

        slots.forEach(function (slot, index) {
            const row = document.createElement('tr');
            const timeCell = document.createElement('td');
            const capacityCell = document.createElement('td');

            timeCell.textContent =
                formatTime(slot.start) + ' – ' + formatTime(slot.end);

            if (validTotal) {
                const base = Math.floor(total / slots.length);
                const remainder = total % slots.length;
                const capacity = base + (index < remainder ? 1 : 0);
                capacityCell.textContent = capacity + ' lượt';
            } else {
                capacityCell.textContent = '—';
            }

            row.appendChild(timeCell);
            row.appendChild(capacityCell);
            slotPreview.appendChild(row);
        });

        if (!validTotal) {
            capacityNote.textContent = 'Nhập tổng số lượt từ 1 đến 300.';
            capacityNote.style.color = '#b42318';
            saveButton.disabled = true;
        } else if (!enoughSlots) {
            capacityNote.textContent =
                'Tổng lượt phải ít nhất bằng số khung giờ (' + slots.length + ').';
            capacityNote.style.color = '#b42318';
            saveButton.disabled = true;
        } else if (!capacityEnough) {
            capacityNote.textContent =
                'Ca này chỉ chứa tối đa ' + maxCapacity + ' lượt (' + slots.length + ' khung × 10 lượt).';
            capacityNote.style.color = '#b42318';
            saveButton.disabled = true;
        } else {
            capacityNote.textContent =
                'Đủ sức chứa. ' + total + ' lượt được chia tự động; mỗi khung không quá 10 lượt.';
            capacityNote.style.color = '#08794e';
        }
    }

    doctorSelect.addEventListener('change', updateRoomNote);
    shiftSelect.addEventListener('change', updateSlotPreview);
    totalInput.addEventListener('input', updateSlotPreview);

    dateInput.addEventListener('change', function () {
        if (dateInput.value && dateInput.value < today) {
            dateInput.value = today;
            showNotice(
                false,
                'Không thể xếp ca',
                'Ngày làm việc không được nằm trong quá khứ.',
                []
            );
        }
    });

    function showNotice(success, title, message, errors) {
        const noticeBox = document.getElementById('noticeBox');
        const noticeIcon = document.getElementById('noticeIcon');
        const noticeTitle = document.getElementById('noticeTitle');
        const noticeMessage = document.getElementById('noticeMessage');
        const list = document.getElementById('noticeErrors');

        noticeBox.classList.toggle('error', !success);
        noticeIcon.textContent = success ? '✓' : '!';
        noticeTitle.textContent = title;
        noticeMessage.textContent = message;

        list.innerHTML = '';

        if (errors && errors.length) {
            errors.forEach(function (error) {
                const li = document.createElement('li');
                li.textContent = error;
                list.appendChild(li);
            });
            list.style.display = 'block';
        } else {
            list.style.display = 'none';
        }

        closeModal(createModal);
        openModal(noticeModal);

        clearTimeout(noticeTimer);
        if (success) {
            noticeTimer = setTimeout(function () {
                closeModal(noticeModal);
            }, noticeAutoCloseMs);
        }
    }

    form.addEventListener('submit', function (event) {
        const total = Number(totalInput.value);

        if (dateInput.value < today) {
            event.preventDefault();
            showNotice(false, 'Không thể xếp ca', 'Ngày làm việc không được nằm trong quá khứ.', []);
            return;
        }

        if (!doctorSelect.value) {
            event.preventDefault();
            showNotice(false, 'Chưa chọn bác sĩ', 'Vui lòng chọn bác sĩ trước khi lưu ca.', []);
            return;
        }

        if (!shiftSelect.value) {
            event.preventDefault();
            showNotice(false, 'Chưa chọn ca', 'Vui lòng chọn ca làm việc.', []);
            return;
        }

        if (!Number.isInteger(total) || total < 1 || total > 300) {
            event.preventDefault();
            showNotice(false, 'Thông tin chưa hợp lệ', 'Kiểm tra tổng số lượt từ 1 đến 300.', []);
            return;
        }

        const option = shiftSelect.options[shiftSelect.selectedIndex];

        if (!option || !option.dataset.start || !option.dataset.end || !option.dataset.minutes) {
            event.preventDefault();
            showNotice(false, 'Ca làm việc không hợp lệ', 'Thông tin ca đang thiếu dữ liệu. Vui lòng chọn lại ca.', []);
            return;
        }

        const slots = Math.ceil(
            (timeToMinutes(option.dataset.end) - timeToMinutes(option.dataset.start))
            / Number(option.dataset.minutes)
        );

        if (total < slots || total > slots * 10) {
            event.preventDefault();
            showNotice(
                false,
                'Sức chứa chưa phù hợp',
                'Ca này có ' + slots + ' khung, sức chứa từ ' + slots + ' đến ' + (slots * 10) + ' lượt.',
                []
            );
            return;
        }

        // Không chặn submit vì bác sĩ chưa có phòng.
        // Nếu backend bắt buộc có phòng, hãy xử lý ở controller và hiển thị lỗi từ server.
    });

    if (flashMessage) {
        showNotice(
            true,
            'Thực hiện thành công',
            String(flashMessage),
            []
        );
    } else if (formErrors.length) {
        showNotice(
            false,
            'Chưa thể thực hiện',
            'Hệ thống chưa thể lưu lịch làm việc. Vui lòng kiểm tra thông tin.',
            formErrors
        );
    }

    if (formErrors.length && old('ma_bs')) {
        closeModal(noticeModal);
        openModal(createModal);
    }

    updateRoomNote();
    updateSlotPreview();
})();
</script>
@endsection