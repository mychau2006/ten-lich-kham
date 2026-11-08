@extends('layouts.app')

@section('tieu-de', 'Thống kê & Phân tích')

@section('noi-dung')

<style>
    .thong-ke-page {
        background: #f7f9fc;
        min-height: calc(100vh - 70px);
        padding: 28px 30px 45px;
        color: #1f2937;
    }

    .tk-header {
        margin-bottom: 24px;
    }

    .tk-header h2 {
        font-size: 25px;
        font-weight: 700;
        color: #173b70;
        margin-bottom: 6px;
    }

    .tk-header p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
    }

    .tk-card {
        background: #fff;
        border: 1px solid #e7ebf2;
        border-radius: 16px;
        box-shadow: 0 3px 12px rgba(31, 55, 90, 0.05);
    }

    /* =========================
       BỘ LỌC
    ========================= */

    .filter-card {
        padding: 20px;
        margin-bottom: 22px;
    }

    .filter-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 16px;
        font-weight: 700;
        color: #173b70;
        margin-bottom: 18px;
    }

    .filter-title i {
        font-size: 17px;
    }

    .filter-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 7px;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        height: 43px;
        border-radius: 9px;
        border: 1px solid #dce2ea;
        font-size: 14px;
        box-shadow: none;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #4779c9;
        box-shadow: 0 0 0 3px rgba(71, 121, 201, 0.10);
    }

    .btn-xem {
        height: 43px;
        border: none;
        border-radius: 9px;
        background: #173b70;
        color: #fff;
        font-weight: 600;
        font-size: 14px;
        padding: 0 22px;
    }

    .btn-xem:hover {
        background: #0f2d58;
        color: #fff;
    }

    .btn-reset {
        height: 43px;
        border: 1px solid #d8dee8;
        border-radius: 9px;
        background: #fff;
        color: #4b5563;
        font-weight: 600;
        font-size: 14px;
        padding: 0 20px;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }

    .btn-reset:hover {
        background: #f5f7fa;
        color: #173b70;
    }

    .filter-note {
        margin-top: 10px;
        font-size: 12px;
        color: #8a94a6;
    }

    .error-filter {
        margin-top: 12px;
        padding: 10px 13px;
        border-radius: 8px;
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #b42318;
        font-size: 13px;
    }

    /* =========================
       KPI
    ========================= */

    .kpi-card {
        min-height: 145px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .kpi-icon {
        width: 54px;
        height: 54px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 22px;
    }

    .kpi-icon.blue {
        background: #eaf2ff;
        color: #2463b5;
    }

    .kpi-icon.orange {
        background: #fff3e8;
        color: #d97706;
    }

    .kpi-icon.red {
        background: #fff0f0;
        color: #d64545;
    }

    .kpi-content {
        min-width: 0;
    }

    .kpi-label {
        color: #6b7280;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .kpi-value {
        color: #172b4d;
        font-size: 27px;
        line-height: 1.1;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .kpi-sub {
        color: #8a94a6;
        font-size: 12px;
    }

    /* =========================
       SECTION
    ========================= */

    .section-card {
        padding: 22px;
        margin-top: 22px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: #173b70;
        margin: 0;
    }

    .section-subtitle {
        color: #8a94a6;
        font-size: 12px;
        margin-top: 4px;
    }

    .filter-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #eef4ff;
        color: #315f9d;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .chart-wrap {
        position: relative;
        width: 100%;
        height: 360px;
    }

    /* =========================
       EMPTY
    ========================= */

    .empty-data {
        min-height: 280px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: #8a94a6;
        text-align: center;
    }

    .empty-data i {
        font-size: 38px;
        margin-bottom: 12px;
        color: #c7ced9;
    }

    .empty-data strong {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .empty-data span {
        font-size: 12px;
    }

    /* =========================
       TABLE
    ========================= */

    .table-card {
        padding: 22px;
        margin-top: 22px;
    }

    .table-responsive {
        border: 1px solid #e9edf3;
        border-radius: 10px;
        overflow: hidden;
    }

    .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .table thead th {
        background: #f7f9fc;
        border-bottom: 1px solid #e5e9f0;
        color: #4b5563;
        font-size: 12px;
        font-weight: 700;
        padding: 13px 15px;
    }

    .table tbody td {
        padding: 13px 15px;
        border-color: #edf0f4;
        font-size: 13px;
        color: #374151;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background: #fafcff;
    }

    .specialty-name {
        font-weight: 600;
        color: #263f65;
    }

    .patient-count {
        font-weight: 700;
        color: #173b70;
    }

    .rank-badge {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef3fa;
        color: #315986;
        font-size: 12px;
        font-weight: 700;
    }

    @media (max-width: 991px) {
        .thong-ke-page {
            padding: 22px 18px 35px;
        }

        .chart-wrap {
            height: 320px;
        }
    }

    @media (max-width: 767px) {
        .thong-ke-page {
            padding: 18px 14px 30px;
        }

        .tk-header h2 {
            font-size: 21px;
        }

        .kpi-card {
            min-height: 125px;
        }

        .section-card,
        .table-card,
        .filter-card {
            padding: 17px;
        }

        .chart-wrap {
            height: 280px;
        }
    }
</style>


<div class="thong-ke-page">

    {{-- =========================
         TIÊU ĐỀ
    ========================= --}}
    <div class="tk-header">

        <h2>
            <i class="bi bi-bar-chart-line me-2"></i>
            Báo cáo & Thống kê lượt khám
        </h2>

        <p>
            Theo dõi lượt khám, tình hình hủy lịch, vắng mặt và số bệnh nhân theo chuyên khoa.
        </p>

    </div>


    {{-- =========================
         BỘ LỌC
    ========================= --}}
    <div class="tk-card filter-card">

        <div class="filter-title">
            <i class="bi bi-funnel-fill"></i>
            Bộ lọc thống kê
        </div>


        <form method="GET"
              action="{{ route('admin.thong-ke') }}">

            <div class="row g-3 align-items-end">

                {{-- TỪ NGÀY --}}
                <div class="col-lg-3 col-md-6">

                    <label for="tu_ngay" class="filter-label">
                        Từ ngày
                    </label>

                    <input
                        type="date"
                        id="tu_ngay"
                        name="tu_ngay"
                        class="form-control"
                        value="{{ $tuNgay }}"
                    >

                </div>


                {{-- ĐẾN NGÀY --}}
                <div class="col-lg-3 col-md-6">

                    <label for="den_ngay" class="filter-label">
                        Đến ngày
                    </label>

                    <input
                        type="date"
                        id="den_ngay"
                        name="den_ngay"
                        class="form-control"
                        value="{{ $denNgay }}"
                    >

                </div>


                {{-- CHUYÊN KHOA --}}
                <div class="col-lg-3 col-md-6">

                    <label for="ma_ck" class="filter-label">
                        Chuyên khoa
                    </label>

                    <select
                        id="ma_ck"
                        name="ma_ck"
                        class="form-select"
                    >

                        <option value="">
                            Tất cả chuyên khoa
                        </option>

                        @foreach($danhSachChuyenKhoa as $chuyenKhoa)

                            <option
                                value="{{ $chuyenKhoa->ma_ck }}"
                                {{ $maChuyenKhoa == $chuyenKhoa->ma_ck ? 'selected' : '' }}
                            >
                                {{ $chuyenKhoa->ten_ck }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- NÚT --}}
                <div class="col-lg-3 col-md-6">

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn-xem">

                            <i class="bi bi-search me-1"></i>
                            Xem

                        </button>


                        <a
                            href="{{ route('admin.thong-ke') }}"
                            class="btn-reset"
                        >

                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Đặt lại

                        </a>

                    </div>

                </div>

            </div>


            <div class="filter-note">

                Dữ liệu được thống kê theo khoảng thời gian và chuyên khoa đã chọn.

            </div>


            {{-- LỖI NGÀY --}}
            @if(!$ngayHopLe)

                <div class="error-filter">

                    <i class="bi bi-exclamation-circle me-1"></i>

                    Ngày bắt đầu không được lớn hơn ngày kết thúc.

                </div>

            @endif

        </form>

    </div>


    @if($ngayHopLe)

        {{-- =========================
             KPI
        ========================= --}}
        <div class="row g-3">


            {{-- TỔNG LƯỢT KHÁM --}}
            <div class="col-lg-4 col-md-6">

                <div class="tk-card kpi-card">

                    <div class="kpi-icon blue">
                        <i class="bi bi-person-check-fill"></i>
                    </div>

                    <div class="kpi-content">

                        <div class="kpi-label">
                            Tổng số lượt khám
                        </div>

                        <div class="kpi-value">
                            {{ number_format($tongLuotKham) }}
                        </div>

                        <div class="kpi-sub">
                            Lịch hẹn đã hoàn thành khám
                        </div>

                    </div>

                </div>

            </div>


            {{-- TỶ LỆ HỦY --}}
            <div class="col-lg-4 col-md-6">

                <div class="tk-card kpi-card">

                    <div class="kpi-icon orange">
                        <i class="bi bi-calendar-x-fill"></i>
                    </div>

                    <div class="kpi-content">

                        <div class="kpi-label">
                            Tỷ lệ hủy lịch
                        </div>

                        <div class="kpi-value">
                            {{ number_format($tyLeHuy, 1) }}%
                        </div>

                        <div class="kpi-sub">
                            {{ number_format($lichDaHuy) }}
                            /
                            {{ number_format($tongLichDaKetThuc) }}
                            lịch đã kết thúc
                        </div>

                    </div>

                </div>

            </div>


            {{-- TỶ LỆ VẮNG --}}
            <div class="col-lg-4 col-md-6">

                <div class="tk-card kpi-card">

                    <div class="kpi-icon red">
                        <i class="bi bi-person-x-fill"></i>
                    </div>

                    <div class="kpi-content">

                        <div class="kpi-label">
                            Tỷ lệ vắng mặt
                        </div>

                        <div class="kpi-value">
                            {{ number_format($tyLeVang, 1) }}%
                        </div>

                        <div class="kpi-sub">
                            {{ number_format($khongDen) }}
                            /
                            {{ number_format($tongLichDaKetThuc) }}
                            lịch đã kết thúc
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================
             THỐNG KÊ CHUYÊN KHOA
        ========================= --}}
        <div class="tk-card section-card">

            <div class="section-header">

                <div>

                    <h3 class="section-title">
                        Số bệnh nhân theo chuyên khoa
                    </h3>

                    <div class="section-subtitle">

                        Số bệnh nhân đã hoàn thành khám trong khoảng thời gian đã chọn.

                    </div>

                </div>


                @if($maChuyenKhoa)

                    @php
                        $tenKhoaDangChon = $danhSachChuyenKhoa
                            ->firstWhere('ma_ck', $maChuyenKhoa);
                    @endphp

                    @if($tenKhoaDangChon)

                        <div class="filter-status">

                            <i class="bi bi-funnel-fill"></i>

                            {{ $tenKhoaDangChon->ten_ck }}

                        </div>

                    @endif

                @else

                    <div class="filter-status">

                        <i class="bi bi-list-ul"></i>

                        Tất cả chuyên khoa

                    </div>

                @endif

            </div>


            @if($theoChuyenKhoa->count() > 0)

                <div class="chart-wrap">

                    <canvas id="bieuDoChuyenKhoa"></canvas>

                </div>

            @else

                <div class="empty-data">

                    <i class="bi bi-bar-chart"></i>

                    <strong>
                        Chưa có dữ liệu
                    </strong>

                    <span>
                        Chưa có bệnh nhân hoàn thành khám trong khoảng thời gian này.
                    </span>

                </div>

            @endif

        </div>


        {{-- =========================
             BẢNG CHI TIẾT
        ========================= --}}
        <div class="tk-card table-card">

            <div class="section-header">

                <div>

                    <h3 class="section-title">
                        Chi tiết số bệnh nhân theo chuyên khoa
                    </h3>

                    <div class="section-subtitle">

                        Mỗi bệnh nhân chỉ được tính một lần trong cùng một chuyên khoa trong khoảng thời gian đã chọn.

                    </div>

                </div>

            </div>


            @if($theoChuyenKhoa->count() > 0)

                <div class="table-responsive">

                    <table class="table">

                        <thead>

                            <tr>

                                <th style="width: 80px;">
                                    STT
                                </th>

                                <th>
                                    Chuyên khoa
                                </th>

                                <th style="width: 220px;">
                                    Số bệnh nhân
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($theoChuyenKhoa as $index => $item)

                                <tr>

                                    <td>

                                        <span class="rank-badge">
                                            {{ $index + 1 }}
                                        </span>

                                    </td>

                                    <td>

                                        <span class="specialty-name">
                                            {{ $item->ten_ck }}
                                        </span>

                                    </td>

                                    <td>

                                        <span class="patient-count">
                                            {{ number_format($item->so_benh_nhan) }}
                                        </span>

                                        bệnh nhân

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty-data" style="min-height: 220px;">

                    <i class="bi bi-table"></i>

                    <strong>
                        Chưa có dữ liệu
                    </strong>

                    <span>
                        Chưa có bệnh nhân hoàn thành khám trong khoảng thời gian này.
                    </span>

                </div>

            @endif

        </div>

    @endif

</div>


{{-- =========================
     CHART.JS
========================= --}}
@if($ngayHopLe && $theoChuyenKhoa->count() > 0)

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const canvas = document.getElementById('bieuDoChuyenKhoa');

            if (!canvas) {
                return;
            }

            const labels = @json(
                $theoChuyenKhoa->pluck('ten_ck')->values()
            );

            const values = @json(
                $theoChuyenKhoa->pluck('so_benh_nhan')->values()
            );

            new Chart(canvas, {

                type: 'bar',

                data: {

                    labels: labels,

                    datasets: [{
                        label: 'Số bệnh nhân',

                        data: values,

                        backgroundColor: 'rgba(37, 99, 235, 0.75)',

                        borderColor: 'rgba(37, 99, 235, 1)',

                        borderWidth: 1,

                        borderRadius: 7
                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    indexAxis: 'y',

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            callbacks: {

                                label: function (context) {

                                    return ' ' +
                                        Number(context.raw)
                                            .toLocaleString('vi-VN') +
                                        ' bệnh nhân';

                                }

                            }

                        }

                    },

                    scales: {

                        x: {

                            beginAtZero: true,

                            ticks: {
                                precision: 0
                            },

                            grid: {
                                color: '#edf0f4'
                            }

                        },

                        y: {

                            grid: {
                                display: false
                            },

                            ticks: {

                                color: '#4b5563',

                                font: {
                                    size: 12
                                }

                            }

                        }

                    }

                }

            });

        });
    </script>

@endif

@endsection