@extends('bac-si.layouts.app')

@section('tieu-de', 'Lịch làm việc bác sĩ')

@section('bac-si-noi-dung')

@php
    $tongCa = $lichLamViec->count();
    $tongLuotDat = 0;
    $tongSucChua = 0;

    foreach ($lichLamViec as $lich) {
        foreach ($lich->khungGioKham as $khung) {
            $sucChua = (int) $khung->so_luot_toi_da;

            $daDat = $khung->lichHen
                ->where('trang_thai', '!=', 'da_huy')
                ->count();

            $tongSucChua += $sucChua;
            $tongLuotDat += $daDat;
        }
    }

    $tongConTrong = max(0, $tongSucChua - $tongLuotDat);

    $tenThu = [
        'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm',
        'Thứ Sáu', 'Thứ Bảy', 'Chủ Nhật'
    ];
@endphp

<style>
    .lich-bs-title {
        color: #1b3a73;
    }

    /* Các thẻ thống kê */
    .lich-bs-stat {
        height: 100%;
        border: 1px solid #dce4f1;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(27, 58, 115, .06);
    }

    .lich-bs-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
        flex-shrink: 0;
    }

    /* Khung lịch */
    .lich-bs-calendar {
        width: 100%;
        background: #fff;
        border: 1px solid #d7e0ee;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(27, 58, 115, .07);
    }

    .lich-bs-week-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        width: 100%;
    }

    .lich-bs-day {
        min-width: 0;
        border-right: 1px solid #dce4f1;
    }

    .lich-bs-day:last-child {
        border-right: none;
    }

    /* Phần tiêu đề từng ngày */
    .lich-bs-day-header {
        padding: 16px 5px;
        text-align: center;
        border-bottom: 1px solid #dce4f1;
        background: #edf3fc;
    }

    .lich-bs-day-name {
        color: #29466f;
        font-size: 13px;
        font-weight: 700;
    }

    .lich-bs-day-number {
        width: 36px;
        height: 36px;
        margin: 8px auto 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #1b3a73;
        font-size: 15px;
        font-weight: 800;
    }

    .lich-bs-day-number.today {
        background: #1b3a73;
        color: #fff;
        box-shadow: 0 2px 6px rgba(27, 58, 115, .25);
    }

    /* Nội dung từng ngày */
    .lich-bs-day-content {
        min-height: 260px;
        padding: 10px;
        background: #fff;
    }

    /* Thẻ ca làm việc */
    .lich-bs-shift {
        padding: 13px 11px;
        margin-bottom: 11px;
        border: 1px solid #c8d8f2;
        border-left: 4px solid #1b3a73;
        border-radius: 10px;
        background: #f1f5fd;
        box-shadow: 0 2px 6px rgba(27, 58, 115, .06);
        transition: .2s;
    }

    .lich-bs-shift:hover {
        background: #e8effb;
        border-color: #9fb8e2;
        border-left-color: #1b3a73;
        box-shadow: 0 4px 10px rgba(27, 58, 115, .12);
    }

    .lich-bs-shift-name {
        color: #173b78;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .lich-bs-shift-time {
        color: #172f52;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .lich-bs-shift-detail {
        color: #425b7c;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.9;
        overflow-wrap: anywhere;
    }

    .lich-bs-slot-summary {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 11px;
        padding-top: 10px;
        border-top: 1px solid #cbd9ed;
        color: #263d5e;
        font-size: 12px;
        font-weight: 600;
    }

    .lich-bs-slot-summary strong {
        font-size: 13px;
        font-weight: 800;
    }

    /* Ngày không có ca */
    .lich-bs-empty {
        min-height: 230px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #8292aa;
        font-size: 13px;
        font-weight: 500;
    }

    /* Chú thích */
    .lich-bs-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        padding: 16px 20px;
        border-top: 1px solid #dce4f1;
        color: #425b7c;
        font-size: 12px;
        font-weight: 600;
    }

    .lich-bs-note {
        padding: 14px 17px;
        border: 1px solid #c8d8f2;
        border-radius: 10px;
        background: #edf3fc;
        color: #29466f;
        font-size: 13px;
        line-height: 1.8;
    }

    .lich-bs-calendar-scroll {
        width: 100%;
    }

    @media (max-width: 768px) {
        .lich-bs-calendar-scroll {
            overflow-x: auto;
        }

        .lich-bs-week-grid {
            min-width: 900px;
        }
    }

    @media (max-width: 576px) {
        .lich-bs-calendar-heading {
            align-items: flex-start !important;
            flex-direction: column;
        }

        .lich-bs-calendar-actions {
            width: 100%;
        }
    }
</style>

{{-- Tiêu đề --}}
<div class="mb-4">
    <div class="text-secondary small mb-2">
        Bác sĩ <span class="mx-1">/</span>
        <span class="lich-bs-title fw-semibold">Lịch làm việc</span>
    </div>

    <h3 class="fw-bold lich-bs-title mb-2">
        <i class="bi bi-calendar-week me-2"></i>
        Lịch làm việc cá nhân
    </h3>

    <p class="text-secondary mb-0">
        Theo dõi các ca làm việc được phân công và số lượt bệnh nhân đặt khám trong tuần.
    </p>
</div>

{{-- Thống kê --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card lich-bs-stat">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="lich-bs-stat-icon"
                     style="background:#e8effb;color:#1b3a73;">
                    <i class="bi bi-calendar2-week"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold mb-1">
                        Tổng ca làm việc trong tuần
                    </div>
                    <div class="fs-3 fw-bold lich-bs-title">
                        {{ $tongCa }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card lich-bs-stat">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="lich-bs-stat-icon"
                     style="background:#e4f5ec;color:#198754;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold mb-1">
                        Lượt bệnh nhân đã đặt
                    </div>
                    <div class="fs-3 fw-bold text-success">
                        {{ $tongLuotDat }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card lich-bs-stat">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="lich-bs-stat-icon"
                     style="background:#fff2dc;color:#c27812;">
                    <i class="bi bi-clock"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold mb-1">
                        Số lượt còn trống
                    </div>
                    <div class="fs-3 fw-bold" style="color:#b96c08;">
                        {{ $tongConTrong }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Lịch theo tuần --}}
<div class="lich-bs-calendar">

    <div class="d-flex justify-content-between align-items-center gap-3 p-3 p-md-4 border-bottom lich-bs-calendar-heading">

        <div>
            <h5 class="fw-bold lich-bs-title mb-1">
                <i class="bi bi-calendar3 me-2"></i>
                Lịch làm việc theo tuần
            </h5>
            <div class="text-secondary small">
                Các ca làm việc được phân công cho bác sĩ.
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap lich-bs-calendar-actions">

            <a href="{{ route('bac-si.lich-lam-viec', [
                    'ngay' => $batDauTuan->copy()->subWeek()->toDateString()
                ]) }}"
               class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="bi bi-chevron-left"></i>
                Tuần trước
            </a>

            <a href="{{ route('bac-si.lich-lam-viec') }}"
               class="btn btn-primary btn-sm fw-semibold"
               style="background:#1b3a73;border-color:#1b3a73;">
                Hôm nay
            </a>

            <a href="{{ route('bac-si.lich-lam-viec', [
                    'ngay' => $batDauTuan->copy()->addWeek()->toDateString()
                ]) }}"
               class="btn btn-outline-secondary btn-sm fw-semibold">
                Tuần sau
                <i class="bi bi-chevron-right"></i>
            </a>

        </div>
    </div>

    <div class="px-3 px-md-4 py-3 border-bottom"
         style="background:#edf3fc;">
        <span class="fw-bold lich-bs-title small">
            <i class="bi bi-calendar3 me-2"></i>
            Tuần từ {{ $batDauTuan->format('d/m/Y') }}
            đến {{ $ketThucTuan->format('d/m/Y') }}
        </span>
    </div>

    <div class="lich-bs-calendar-scroll">
        <div class="lich-bs-week-grid">

            @for ($i = 0; $i < 7; $i++)

                @php
                    $ngay = $batDauTuan->copy()->addDays($i);

                    $lichTrongNgay = $lichLamViec->filter(function ($lich) use ($ngay) {
                        return \Carbon\Carbon::parse($lich->ngay_lam)->isSameDay($ngay);
                    });
                @endphp

                <div class="lich-bs-day">

                    <div class="lich-bs-day-header">
                        <div class="lich-bs-day-name">
                            {{ $tenThu[$i] }}
                        </div>

                        <div class="lich-bs-day-number {{ $ngay->isToday() ? 'today' : '' }}">
                            {{ $ngay->format('d') }}
                        </div>

                        <div class="text-secondary fw-semibold" style="font-size:11px;">
                            {{ $ngay->format('m/Y') }}
                        </div>
                    </div>

                    <div class="lich-bs-day-content">

                        @forelse ($lichTrongNgay as $lich)

                            @php
                                $tenCa = $lich->caLamViec->ten_ca ?? 'Ca làm việc';

                                $gioBatDau = $lich->caLamViec->gio_bat_dau ?? null;
                                $gioKetThuc = $lich->caLamViec->gio_ket_thuc ?? null;

                                $tenPhong = $lich->phongKham->ten_phong ?? 'Chưa xác định';

                                $soLuotDat = 0;
                                $sucChuaCa = 0;

                                foreach ($lich->khungGioKham as $khung) {
                                    $sucChuaCa += (int) $khung->so_luot_toi_da;

                                    $soLuotDat += $khung->lichHen
                                        ->where('trang_thai', '!=', 'da_huy')
                                        ->count();
                                }

                                $conTrong = max(0, $sucChuaCa - $soLuotDat);
                            @endphp

                            <div class="lich-bs-shift">

                                <div class="lich-bs-shift-name">
                                    <i class="bi bi-clock-history me-1"></i>
                                    {{ $tenCa }}
                                </div>

                                @if ($gioBatDau && $gioKetThuc)
                                    <div class="lich-bs-shift-time">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($gioBatDau)->format('H:i') }}
                                        – {{ \Carbon\Carbon::parse($gioKetThuc)->format('H:i') }}
                                    </div>
                                @endif

                                <div class="lich-bs-shift-detail">
                                    <div>
                                        <i class="bi bi-geo-alt me-1"></i>
                                        Phòng: {{ $tenPhong }}
                                    </div>

                                    <div>
                                        <i class="bi bi-calendar-check me-1"></i>
                                        Số khung giờ khám: {{ $lich->khungGioKham->count() }}
                                    </div>
                                </div>

                                <div class="lich-bs-slot-summary">
                                    <span>
                                        Đã đặt:
                                        <strong class="text-primary">{{ $soLuotDat }}</strong>
                                    </span>

                                    <span>
                                        Còn:
                                        <strong class="text-success">{{ $conTrong }}</strong>
                                    </span>
                                </div>

                            </div>

                        @empty

                            <div class="lich-bs-empty">
                                <div>
                                    <i class="bi bi-calendar-x d-block fs-3 mb-2"></i>
                                    Không có ca làm
                                </div>
                            </div>

                        @endforelse

                    </div>
                </div>

            @endfor

        </div>
    </div>

    {{-- Chú thích --}}
    <div class="lich-bs-legend">

        <div class="d-flex align-items-center gap-2">
            <span class="rounded-1"
                  style="width:11px;height:11px;background:#1b3a73;"></span>
            Ca làm việc được phân công
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="rounded-circle"
                  style="width:10px;height:10px;background:#198754;"></span>
            Lượt bệnh nhân đã đặt
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="rounded-circle"
                  style="width:10px;height:10px;background:#d97706;"></span>
            Lượt còn trống
        </div>

    </div>

</div>

{{-- Ghi chú --}}
<div class="lich-bs-note mt-3">
    <i class="bi bi-info-circle-fill me-2"></i>
    <strong>Lưu ý:</strong>
    Số lượt đã đặt bao gồm các lịch hẹn chưa bị hủy.
    Lịch hẹn đã hủy không được tính vào số lượt sử dụng của khung giờ.
</div>

@endsection
