@extends('layouts.app')

@section('tieu-de', 'Lịch sử khám')
@section('active', 'lich-su-kham')

@section('noi-dung')

<style>
    .lich-su-page {
        color: #20304a;
        padding-bottom: 30px;
    }

    .lich-su-banner {
        background: linear-gradient(120deg, #173d78, #2f6fd6);
        color: #fff;
        padding: 28px 30px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(30, 73, 137, .16);
        position: relative;
        overflow: hidden;
    }

    .lich-su-banner::after {
        content: "";
        position: absolute;
        width: 170px;
        height: 170px;
        border: 28px solid rgba(255,255,255,.09);
        border-radius: 50%;
        right: -30px;
        top: -65px;
        pointer-events: none;
    }

    .lich-su-banner h1 {
        font-size: 28px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .lich-su-banner p {
        margin: 0;
        color: #e2ecff;
        font-size: 15px;
    }

    .lich-su-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 18px;
        padding: 8px 14px;
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.22);
        font-size: 14px;
    }

    .lich-su-card {
        background: #fff;
        border: 1px solid #e0e8f4;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(36, 65, 105, .06);
        overflow: hidden;
    }

    .lich-su-card-head {
        padding: 20px 24px;
        border-bottom: 1px solid #e8eef7;
    }

    .lich-su-card-head h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: #1b3768;
    }

    .lich-su-card-head p {
        color: #77849a;
        font-size: 13px;
        margin: 5px 0 0;
    }

    .lich-su-table {
        margin: 0;
        vertical-align: middle;
    }

    .lich-su-table thead th {
        background: #f2f6fc;
        color: #526582;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .45px;
        padding: 15px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #e1e9f4;
    }

    .lich-su-table tbody td {
        padding: 17px 16px;
        border-color: #edf1f7;
        font-size: 14px;
        vertical-align: middle;
    }

    .lich-su-table tbody tr:hover {
        background: #f8fbff;
    }

    .ma-phieu {
        display: inline-block;
        padding: 6px 9px;
        background: #edf4ff;
        color: #2459a8;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ngay-kham {
        font-weight: 700;
        color: #2b4266;
        white-space: nowrap;
    }

    .gio-kham {
        display: inline-block;
        padding: 7px 10px;
        background: #fff6e8;
        color: #986116;
        border: 1px solid #f5e4c5;
        border-radius: 8px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ten-bac-si {
        color: #405675;
        font-weight: 600;
    }

    .chan-doan {
        color: #53647e;
        max-width: 280px;
    }

    .trang-thai-hoan-thanh {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        color: #1d6b47;
        background: #e6f6ed;
        white-space: nowrap;
    }

    .btn-xem-chi-tiet {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 13px;
        border-radius: 8px;
        background: #edf4ff;
        color: #2459a8;
        border: 1px solid #d8e6fb;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s ease;
    }

    .btn-xem-chi-tiet:hover {
        background: #2f6fd6;
        border-color: #2f6fd6;
        color: #fff;
    }

    .lich-su-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .lich-su-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 76px;
        height: 76px;
        margin: 0 auto 18px;
        border-radius: 22px;
        background: #edf4ff;
        color: #2f6fd6;
        font-size: 34px;
    }

    .lich-su-empty h3 {
        font-size: 19px;
        font-weight: 700;
        color: #253c60;
    }

    .lich-su-empty p {
        color: #77849a;
        margin-bottom: 0;
    }

    .lich-su-footnote {
        color: #8491a5;
        font-size: 12px;
        padding: 15px 22px;
        background: #fbfcfe;
        border-top: 1px solid #edf1f7;
    }

    @media (max-width: 768px) {
        .lich-su-banner {
            padding: 23px 20px;
        }

        .lich-su-banner h1 {
            font-size: 23px;
        }

        .lich-su-card-head {
            padding: 17px;
        }

        .lich-su-table thead th,
        .lich-su-table tbody td {
            padding: 13px 12px;
        }
    }
</style>

<div class="lich-su-page">

    {{-- Banner --}}
    <section class="lich-su-banner">

        <h1>Lịch sử khám</h1>

        <p>
            Xem lại thông tin các lần khám đã hoàn thành.
        </p>

        <div class="lich-su-count">
            <span aria-hidden="true">▦</span>

            Tổng số lần khám:
            <strong>{{ $lichSuKham->count() }}</strong>
        </div>

    </section>


    {{-- Danh sách --}}
    <section class="lich-su-card">

        <div class="lich-su-card-head">

            <h2>Các lần khám đã hoàn thành</h2>

            <p>
                Xem lại chẩn đoán, lời dặn và đơn thuốc của từng lần khám.
            </p>

        </div>


        @if ($lichSuKham->isEmpty())

            <div class="lich-su-empty">

                <div class="lich-su-empty-icon" aria-hidden="true">
                    ▦
                </div>

                <h3>Chưa có lịch sử khám</h3>

                <p>
                    Các lần khám đã hoàn thành sẽ được hiển thị tại đây.
                </p>

            </div>

        @else

            <div class="table-responsive">

                <table class="table lich-su-table">

                    <thead>
                        <tr>
                            <th>Mã phiếu</th>
                            <th>Ngày khám</th>
                            <th>Giờ khám</th>
                            <th>Bác sĩ</th>
                            <th>Chẩn đoán</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($lichSuKham as $lanKham)

                            <tr>

                                {{-- Mã phiếu --}}
                                <td>
                                    <span class="ma-phieu">
                                        {{ $lanKham->ma_phieu }}
                                    </span>
                                </td>


                                {{-- Ngày khám --}}
                                <td>
                                    <span class="ngay-kham">
                                        {{ \Carbon\Carbon::parse($lanKham->ngay_lam)->format('d/m/Y') }}
                                    </span>
                                </td>


                                {{-- Giờ khám --}}
                                <td>
                                    <span class="gio-kham">

                                        {{ substr($lanKham->gio_bat_dau, 0, 5) }}

                                        –

                                        {{ substr($lanKham->gio_ket_thuc, 0, 5) }}

                                    </span>
                                </td>


                                {{-- Bác sĩ --}}
                                <td>
                                    <span class="ten-bac-si">
                                        {{ $lanKham->ten_bac_si }}
                                    </span>
                                </td>


                                {{-- Chẩn đoán --}}
                                <td>

                                    @if ($lanKham->chan_doan)

                                        <div class="chan-doan">
                                            {{ \Illuminate\Support\Str::limit(
                                                $lanKham->chan_doan,
                                                70
                                            ) }}
                                        </div>

                                    @else

                                        <span class="text-muted">
                                            Chưa có
                                        </span>

                                    @endif

                                </td>


                                {{-- Trạng thái --}}
                                <td>

                                    <span class="trang-thai-hoan-thanh">
                                        Hoàn thành
                                    </span>

                                </td>


                                {{-- Chi tiết --}}
                                <td>

                                    <a
                                        href="{{ route(
                                            'benh-nhan.lich-su-kham.chi-tiet',
                                            $lanKham->ma_lich_hen
                                        ) }}"
                                        class="btn-xem-chi-tiet">

                                        Xem chi tiết

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            <div class="lich-su-footnote">

                Chỉ hiển thị các lần khám đã hoàn thành và có phiếu khám.

            </div>

        @endif

    </section>

</div>

@endsection