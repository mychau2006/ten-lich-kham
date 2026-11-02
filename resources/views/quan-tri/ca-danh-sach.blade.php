@extends('layouts.app')



@section('tieu-de', 'Quản trị ca làm việc')

@section('active', 'qt-ca')



@section('noi-dung')

<style>

    .qt-page {

        max-width: 1180px;

        margin: 0 auto;

        padding: 8px 0 36px;

        color: #26364b;

    }



    .qt-page * {

        box-sizing: border-box;

    }



    .qt-heading {

        margin-bottom: 24px;

    }



    .qt-eyebrow {

        display: flex;

        align-items: center;

        gap: 8px;

        margin-bottom: 8px;

        color: #3975a8;

        font-size: 13px;

        font-weight: 700;

        letter-spacing: .04em;

        text-transform: uppercase;

    }



    .qt-title {

        margin: 0;

        color: #1e3553;

        font-size: clamp(26px, 3vw, 32px);

        font-weight: 750;

        line-height: 1.35;

        letter-spacing: -.5px;

    }



    .qt-subtitle {

        max-width: 700px;

        margin-top: 8px;

        color: #64758a;

        font-size: 15px;

        line-height: 1.7;

    }



    .qt-stats {

        display: grid;

        grid-template-columns: repeat(3, minmax(0, 1fr));

        gap: 16px;

        margin-bottom: 25px;

    }



    .qt-stat {

        display: flex;

        align-items: center;

        gap: 15px;

        min-width: 0;

        padding: 20px;

        border: 1px solid #dfe8f2;

        border-radius: 13px;

        background: #fff;

        box-shadow: 0 4px 15px rgba(31, 55, 82, .035);

    }



    .qt-stat-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 46px;

        height: 46px;

        flex: 0 0 46px;

        border-radius: 12px;

        background: #eaf3fc;

        color: #316b9d;

        font-size: 21px;

    }



    .qt-stat-label {

        color: #718096;

        font-size: 13px;

        font-weight: 600;

        line-height: 1.5;

    }



    .qt-stat-value {

        margin-top: 4px;

        color: #243b57;

        font-size: 28px;

        font-weight: 750;

        line-height: 1.25;

        overflow-wrap: anywhere;

    }



    .qt-panel {

        overflow: hidden;

        border: 1px solid #dfe7f0;

        border-radius: 14px;

        background: #fff;

        box-shadow: 0 4px 16px rgba(31, 55, 82, .04);

    }



    .qt-panel-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 14px;

        flex-wrap: wrap;

        padding: 20px 22px;

        border-bottom: 1px solid #e6edf5;

        background: #fbfdff;

    }



    .qt-panel-header h2 {

        margin: 0;

        color: #263d59;

        font-size: 19px;

        font-weight: 750;

        line-height: 1.5;

    }



    .qt-panel-header p {

        margin: 4px 0 0;

        color: #718096;

        font-size: 13px;

        line-height: 1.6;

    }



    .qt-panel-count {

        display: inline-flex;

        align-items: center;

        gap: 8px;

        padding: 8px 11px;

        border: 1px solid #dbe7f5;

        border-radius: 9px;

        background: #f1f7fd;

        color: #315f8c;

        font-size: 13px;

        font-weight: 700;

        white-space: nowrap;

    }



    .qt-table-wrap {

        overflow-x: auto;

    }



    .qt-table {

        width: 100%;

        min-width: 800px;

        border-collapse: collapse;

        text-align: left;

    }



    .qt-table thead th {

        padding: 14px 18px;

        border-bottom: 1px solid #e3eaf2;

        background: #f5f8fc;

        color: #536981;

        font-size: 12px;

        font-weight: 750;

        letter-spacing: .035em;

        text-transform: uppercase;

        white-space: nowrap;

    }



    .qt-table tbody td {

        padding: 16px 18px;

        border-bottom: 1px solid #edf1f6;

        color: #42546a;

        font-size: 14px;

        line-height: 1.6;

        vertical-align: middle;

    }



    .qt-table tbody tr:last-child td {

        border-bottom: none;

    }



    .qt-table tbody tr:hover td {

        background: #f9fbfe;

    }



    .qt-date {

        color: #2e435d;

        font-weight: 650;

        white-space: nowrap;

    }



    .qt-shift {

        color: #2a4260;

        font-weight: 700;

    }



    .qt-booking-count {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-width: 36px;

        min-height: 30px;

        padding: 5px 10px;

        border: 1px solid #dce8f6;

        border-radius: 8px;

        background: #f1f7fd;

        color: #315f8c;

        font-size: 13px;

        font-weight: 750;

    }



    .qt-action {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        padding: 9px 13px;

        border: 1px solid #cbdcf0;

        border-radius: 9px;

        background: #fff;

        color: #2c6199;

        font-size: 13px;

        font-weight: 700;

        text-decoration: none;

        white-space: nowrap;

        transition: *background* .18s, border-color .18s;

    }



    .qt-action:hover {

        background: #edf5fd;

        border-color: #aac8e8;

        color: #204e7e;

    }



    .qt-empty {

        padding: 48px 20px !important;

        text-align: center;

    }



    .qt-empty-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 58px;

        height: 58px;

        margin: 0 auto 14px;

        border-radius: 50%;

        background: #eef5fb;

        color: #4778a4;

        font-size: 25px;

    }



    .qt-empty strong {

        display: block;

        margin-bottom: 5px;

        color: #344b66;

        font-size: 16px;

    }



    .qt-empty span {

        color: #718096;

        font-size: 14px;

    }



    .qt-note {

        display: flex;

        align-items: flex-start;

        gap: 12px;

        margin-top: 18px;

        padding: 15px 17px;

        border: 1px solid #dbe7f3;

        border-radius: 11px;

        background: #f5f9fd;

        color: #536a83;

        font-size: 13px;

        line-height: 1.75;

    }



    .qt-note i {

        margin-top: 2px;

        color: #3975a8;

        font-size: 18px;

    }



    .qt-note strong {

        color: #334e6b;

    }




    .qt-search {
        display: grid;
        grid-template-columns: minmax(220px, 1.4fr) minmax(180px, 1fr) auto auto;
        align-items: end;
        gap: 13px;
        padding: 18px 22px;
        border-bottom: 1px solid #e6edf5;
        background: #fff;
    }

    .qt-search-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .qt-search-field label {
        color: #425a73;
        font-size: 13px;
        font-weight: 700;
    }

    .qt-search-field input {
        width: 100%;
        min-height: 42px;
        padding: 9px 12px;
        border: 1px solid #cfdae7;
        border-radius: 8px;
        background: #fff;
        color: #26364b;
        font: inherit;
        font-size: 14px;
        outline: none;
    }

    .qt-search-field input:focus {
        border-color: #5794ce;
        box-shadow: 0 0 0 3px rgba(57, 117, 168, .12);
    }

    .qt-search-btn,
    .qt-reset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 9px 14px;
        border: 1px solid #2f6fa8;
        border-radius: 8px;
        background: #2f6fa8;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }

    .qt-search-btn:hover {
        border-color: #245985;
        background: #245985;
        color: #fff;
    }

    .qt-reset-btn {
        border-color: #cfdae7;
        background: #fff;
        color: #52677d;
    }

    .qt-reset-btn:hover {
        background: #f3f7fb;
        color: #2c4968;
    }

    .qt-search-result {
        padding: 10px 22px;
        border-bottom: 1px solid #edf1f6;
        background: #fbfdff;
        color: #64758a;
        font-size: 13px;
    }

    @media (max-width: 800px) {

        .qt-search {
            grid-template-columns: 1fr 1fr;
            padding: 17px;
        }

        .qt-search-field:first-child {
            grid-column: 1 / -1;
        }

        .qt-search-btn,
        .qt-reset-btn {
            width: 100%;
        }

        .qt-stats {

            grid-template-columns: 1fr;

            gap: 12px;

        }



        .qt-stat {

            padding: 16px;

        }



        .qt-stat-value {

            font-size: 25px;

        }



        .qt-panel-header {

            padding: 17px;

        }

    }



    @media (max-width: 480px) {

        .qt-title {

            font-size: 25px;

        }



        .qt-subtitle {

            font-size: 14px;

        }



        .qt-panel-header h2 {

            font-size: 17px;

        }

    }

</style>



<div class="qt-page">

    <header class="qt-heading">

        <div class="qt-eyebrow">

            <i class="bi bi-hospital" aria-hidden="true"></i>

            Khu vực quản trị

        </div>



        <h1 class="qt-title">Quản trị ca làm việc</h1>



        <p class="qt-subtitle">

            Theo dõi lịch làm việc của bác sĩ và xử lý các lịch hẹn

            khi có thay đổi về thời gian hoặc ca khám.

        </p>

    </header>



    <section class="qt-stats" aria-label="Tổng quan ca làm việc">

        <div class="qt-stat">

            <div class="qt-stat-icon">

                <i class="bi bi-calendar2-week" aria-hidden="true"></i>

            </div>

            <div>

                <div class="qt-stat-label">Tổng số ca hiển thị</div>

                <div class="qt-stat-value">{{ $ds->count() }}</div>

            </div>

        </div>



        <div class="qt-stat">

            <div class="qt-stat-icon">

                <i class="bi bi-calendar2-check" aria-hidden="true"></i>

            </div>

            <div>

                <div class="qt-stat-label">Ca có lịch hẹn</div>

                <div class="qt-stat-value">

                    {{ $ds->filter(fn($r) => (int) $r->so_lich_hen > 0)->count() }}

                </div>

            </div>

        </div>



        <div class="qt-stat">

            <div class="qt-stat-icon">

                <i class="bi bi-people" aria-hidden="true"></i>

            </div>

            <div>

                <div class="qt-stat-label">Tổng lịch hẹn</div>

                <div class="qt-stat-value">

                    {{ $ds->sum(fn($r) => (int) $r->so_lich_hen) }}

                </div>

            </div>

        </div>

    </section>



    <section class="qt-panel">

        <div class="qt-panel-header">

            <div>

                <h2>Danh sách ca làm việc sắp tới</h2>

                <p>Chọn một ca để xem chi tiết và xử lý lịch hẹn liên quan.</p>

            </div>



            <div class="qt-panel-count">

                <i class="bi bi-calendar3" aria-hidden="true"></i>

                {{ $ds->count() }} ca làm việc

            </div>

        </div>



        <form method="GET" action="{{ route('qt.ca') }}" class="qt-search">
            <div class="qt-search-field">
                <label for="ten_bs">Tên bác sĩ</label>
                <input type="text" id="ten_bs" name="ten_bs"
                    value="{{ $tenBs ?? request('ten_bs') }}"
                    placeholder="Nhập tên bác sĩ cần tìm..." maxlength="100">
            </div>

            <div class="qt-search-field">
                <label for="ngay_lam">Ngày làm việc</label>
                <input type="date" id="ngay_lam" name="ngay_lam"
                    value="{{ $ngayLam ?? request('ngay_lam') }}">
            </div>

            <button type="submit" class="qt-search-btn">
                <i class="bi bi-search" aria-hidden="true"></i> Tìm kiếm
            </button>

            <a href="{{ route('qt.ca') }}" class="qt-reset-btn">
                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Đặt lại
            </a>
        </form>

        @if (($tenBs ?? request('ten_bs')) || ($ngayLam ?? request('ngay_lam')))
            <div class="qt-search-result">
                Tìm thấy <strong>{{ $ds->count() }}</strong> ca phù hợp với điều kiện tìm kiếm.
            </div>
        @endif

        <div class="qt-table-wrap">

            <table class="qt-table">

                <thead>

                    <tr>

                        <th>Ngày làm việc</th>

                        <th>Ca</th>

                        <th>Bác sĩ</th>

                        <th>Phòng khám</th>

                        <th>Số lịch hẹn</th>

                        <th>Thao tác</th>

                    </tr>

                </thead>



                <tbody>

                    @forelse ($ds as $r)

                        <tr>

                            <td>

                                <span class="qt-date">

                                    {{ \Carbon\Carbon::parse($r->ngay_lam)->format('d/m/Y') }}

                                </span>

                            </td>



                            <td>

                                <span class="qt-shift">{{ $r->ten_ca }}</span>

                            </td>



                            <td>{{ $r->ho_ten }}</td>



                            <td>{{ $r->ten_phong }}</td>



                            <td>

                                <span class="qt-booking-count">

                                    {{ $r->so_lich_hen }}

                                </span>

                            </td>



                            <td>

                                <a

                                    href="{{ route('qt.ca.chi-tiet', $r->ma_lich) }}"

                                    class="qt-action"

                                >

                                    <i class="bi bi-clipboard2-check" aria-hidden="true"></i>

                                    Xem và xử lý

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="qt-empty">

                                <div class="qt-empty-icon">

                                    <i class="bi bi-calendar2-x" aria-hidden="true"></i>

                                </div>



                                <strong>Chưa có ca làm việc sắp tới</strong>

                                <span>Hiện chưa có dữ liệu ca làm việc phù hợp để hiển thị.</span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>



    <aside class="qt-note">

        <i class="bi bi-info-circle" aria-hidden="true"></i>

        <div>

            <strong>Lưu ý khi điều chỉnh ca làm việc</strong><br>

            Nếu ca đã có lịch hẹn, hãy xử lý các lịch hẹn liên quan bằng cách

            đổi khung giờ hoặc hủy lịch trước khi thay đổi ca. Hệ thống sẽ gửi

            thông báo trên website cho bệnh nhân có tài khoản được liên kết,

            theo chức năng hiện có.

        </div>

    </aside>

</div>

@endsection