@extends('layouts.app')

@section('tieu-de', 'Chi tiết lần khám')
@section('active', 'lich-su-kham')

@section('noi-dung')

<style>
    .chi-tiet-page {
        color: #20304a;
        padding-bottom: 30px;
    }

    .chi-tiet-banner {
        background: linear-gradient(120deg, #173d78, #2f6fd6);
        color: #fff;
        padding: 28px 30px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(30, 73, 137, .16);
    }

    .chi-tiet-banner h1 {
        font-size: 27px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .chi-tiet-banner p {
        margin: 0;
        color: #e2ecff;
        font-size: 15px;
    }

    .chi-tiet-card {
        background: #fff;
        border: 1px solid #e0e8f4;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(36, 65, 105, .06);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .chi-tiet-card-head {
        padding: 20px 24px;
        border-bottom: 1px solid #e8eef7;
    }

    .chi-tiet-card-head h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: #1b3768;
    }

    .chi-tiet-card-body {
        padding: 24px;
    }

    .thong-tin-item {
        margin-bottom: 18px;
    }

    .thong-tin-item:last-child {
        margin-bottom: 0;
    }

    .thong-tin-label {
        display: block;
        color: #8491a5;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        margin-bottom: 5px;
    }

    .thong-tin-value {
        color: #2b4266;
        font-size: 15px;
        font-weight: 600;
    }

    .ma-phieu {
        display: inline-block;
        padding: 7px 10px;
        background: #edf4ff;
        color: #2459a8;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
    }

    .gio-kham {
        display: inline-block;
        padding: 7px 10px;
        background: #fff6e8;
        color: #986116;
        border: 1px solid #f5e4c5;
        border-radius: 8px;
        font-weight: 700;
    }

    .noi-dung-box {
        background: #f8fbff;
        border: 1px solid #e4edf9;
        border-radius: 12px;
        padding: 17px 18px;
        color: #405675;
        line-height: 1.7;
        white-space: pre-line;
    }

    .don-thuoc-table {
        margin: 0;
        vertical-align: middle;
    }

    .don-thuoc-table thead th {
        background: #f2f6fc;
        color: #526582;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 15px;
        white-space: nowrap;
        border-bottom: 1px solid #e1e9f4;
    }

    .don-thuoc-table tbody td {
        padding: 15px;
        border-color: #edf1f7;
        font-size: 14px;
        vertical-align: middle;
    }

    .ten-thuoc {
        color: #2b4266;
        font-weight: 700;
    }

    .thong-tin-thuoc {
        color: #667792;
    }

    .empty-thuoc {
        text-align: center;
        padding: 35px 20px;
        color: #8491a5;
    }

    .btn-quay-lai {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 9px;
        background: #edf4ff;
        color: #2459a8;
        border: 1px solid #d8e6fb;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
    }

    .btn-quay-lai:hover {
        background: #2f6fd6;
        border-color: #2f6fd6;
        color: #fff;
    }

    .trang-thai {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        color: #1d6b47;
        background: #e6f6ed;
    }

    @media (max-width: 768px) {
        .chi-tiet-banner {
            padding: 23px 20px;
        }

        .chi-tiet-banner h1 {
            font-size: 23px;
        }

        .chi-tiet-card-body {
            padding: 19px;
        }
    }
</style>

<div class="chi-tiet-page">

    {{-- Tiêu đề --}}
    <section class="chi-tiet-banner">
        <h1>Chi tiết lần khám</h1>
        <p>
            Xem lại thông tin khám bệnh, chẩn đoán, lời dặn và đơn thuốc.
        </p>
    </section>

    {{-- Thông tin lần khám --}}
    <section class="chi-tiet-card">

        <div class="chi-tiet-card-head">
            <h2>Thông tin lần khám</h2>
        </div>

        <div class="chi-tiet-card-body">

            <div class="row">

                <div class="col-md-6">
                    <div class="thong-tin-item">
                        <span class="thong-tin-label">Mã phiếu khám</span>
                        <span class="ma-phieu">
                            {{ $lanKham->ma_phieu }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="thong-tin-item">
                        <span class="thong-tin-label">Trạng thái</span>
                        <span class="trang-thai">
                            Hoàn thành
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="thong-tin-item">
                        <span class="thong-tin-label">Ngày khám</span>
                        <span class="thong-tin-value">
                            {{ \Carbon\Carbon::parse($lanKham->ngay_lam)->format('d/m/Y') }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="thong-tin-item">
                        <span class="thong-tin-label">Giờ khám</span>
                        <span class="gio-kham">
                            {{ substr($lanKham->gio_bat_dau, 0, 5) }}
                            –
                            {{ substr($lanKham->gio_ket_thuc, 0, 5) }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="thong-tin-item">
                        <span class="thong-tin-label">Bác sĩ</span>
                        <span class="thong-tin-value">
                            {{ $lanKham->ten_bac_si }}
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- Chẩn đoán --}}
    <section class="chi-tiet-card">

        <div class="chi-tiet-card-head">
            <h2>Chẩn đoán</h2>
        </div>

        <div class="chi-tiet-card-body">

            @if ($lanKham->chan_doan)

                <div class="noi-dung-box">
                    {{ $lanKham->chan_doan }}
                </div>

            @else

                <div class="noi-dung-box">
                    Chưa có thông tin chẩn đoán.
                </div>

            @endif

        </div>

    </section>

    {{-- Lời dặn --}}
    <section class="chi-tiet-card">

        <div class="chi-tiet-card-head">
            <h2>Lời dặn của bác sĩ</h2>
        </div>

        <div class="chi-tiet-card-body">

            @if ($lanKham->loi_dan)

                <div class="noi-dung-box">
                    {{ $lanKham->loi_dan }}
                </div>

            @else

                <div class="noi-dung-box">
                    Không có lời dặn.
                </div>

            @endif

        </div>

    </section>

    {{-- Đơn thuốc --}}
    <section class="chi-tiet-card">

        <div class="chi-tiet-card-head">
            <h2>Đơn thuốc</h2>
        </div>

        @if ($donThuoc->isEmpty())

            <div class="empty-thuoc">
                Lần khám này không có đơn thuốc.
            </div>

        @else

            <div class="table-responsive">

                <table class="table don-thuoc-table">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên thuốc</th>
                            <th>Đơn vị</th>
                            <th>Liều dùng</th>
                            <th>Số lượng</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($donThuoc as $index => $thuoc)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    <span class="ten-thuoc">
                                        {{ $thuoc->ten_thuoc }}
                                    </span>
                                </td>

                                <td>
                                    <span class="thong-tin-thuoc">
                                        {{ $thuoc->don_vi }}
                                    </span>
                                </td>

                                <td>
                                    <span class="thong-tin-thuoc">
                                        {{ $thuoc->lieu_dung }}
                                    </span>
                                </td>

                                <td>
                                    <span class="thong-tin-thuoc">
                                        {{ $thuoc->so_luong }}
                                    </span>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </section>

        {{-- Kết quả cận lâm sàng --}}
    <section class="chi-tiet-card">

        <div class="chi-tiet-card-head">
            <h2>Kết quả cận lâm sàng</h2>
            <p style="margin: 5px 0 0; color: #77849a; font-size: 13px;">
                Các kết quả cận lâm sàng được thực hiện trong lần khám này.
            </p>
        </div>

        @if ($ketQuaCanLamSang->isEmpty())

            <div class="empty-thuoc">
                Lần khám này chưa có kết quả cận lâm sàng.
            </div>

        @else

            <div class="chi-tiet-card-body">

                @foreach ($ketQuaCanLamSang as $ketQua)

                    <div
                        style="
                            border: 1px solid #e4edf9;
                            border-radius: 12px;
                            padding: 18px;
                            margin-bottom: {{ $loop->last ? '0' : '15px' }};
                            background: #f8fbff;
                        "
                    >

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <span class="thong-tin-label">
                                    Loại kết quả
                                </span>

                                <div class="thong-tin-value">
                                    {{ $ketQua->loai_ket_qua ?: 'Chưa có' }}
                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <span class="thong-tin-label">
                                    Tên kết quả
                                </span>

                                <div class="thong-tin-value">
                                    {{ $ketQua->ten_ket_qua ?: 'Chưa có' }}
                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <span class="thong-tin-label">
                                    Ngày cập nhật
                                </span>

                                <div class="thong-tin-value">
                                    {{ $ketQua->ngay_cap_nhat
                                        ? \Carbon\Carbon::parse($ketQua->ngay_cap_nhat)->format('d/m/Y H:i')
                                        : 'Chưa có' }}
                                </div>

                            </div>

                            @if ($ketQua->mo_ta)

                                <div class="col-12">

                                    <span class="thong-tin-label">
                                        Mô tả kết quả
                                    </span>

                                    <div class="noi-dung-box">
                                        {{ $ketQua->mo_ta }}
                                    </div>

                                </div>

                            @endif

                            @if ($ketQua->duong_dan_tep)

                                <div class="col-12 mt-3">

                                    <span class="thong-tin-label">
                                        Tệp kết quả
                                    </span>

                                    <a
                                        href="{{ asset('storage/' . $ketQua->duong_dan_tep) }}"
                                        target="_blank"
                                        class="btn-xem-chi-tiet"
                                    >
                                        Xem / tải kết quả
                                    </a>

                                </div>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </section>

    {{-- Quay lại --}}
    <div class="mt-3">
        <a
            href="{{ route('benh-nhan.lich-su-kham') }}"
            class="btn-quay-lai">
            ← Quay lại lịch sử khám
        </a>
    </div>

</div>

@endsection