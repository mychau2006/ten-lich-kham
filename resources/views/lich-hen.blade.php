@extends('layouts.app')

@section('tieu-de', 'Lịch khám')
@section('active', 'lich-kham')

@section('noi-dung')
<style>
    .lich-kham-page {
        color: #20304a;
        padding-bottom: 30px;
    }

    .lich-kham-banner {
        background: linear-gradient(120deg, #173d78, #2f6fd6);
        color: #fff;
        padding: 28px 30px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(30, 73, 137, .16);
        position: relative;
        overflow: hidden;
    }

    .lich-kham-banner::after {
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

    .lich-kham-banner h1 {
        font-size: 28px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .lich-kham-banner p {
        margin: 0;
        color: #e2ecff;
        font-size: 15px;
    }

    .lich-kham-count {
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

    .lich-kham-card {
        background: #fff;
        border: 1px solid #e0e8f4;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(36, 65, 105, .06);
        overflow: hidden;
    }

    .lich-kham-card-head {
        padding: 20px 24px;
        border-bottom: 1px solid #e8eef7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .lich-kham-card-head h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: #1b3768;
    }

    .lich-kham-card-head p {
        color: #77849a;
        font-size: 13px;
        margin: 5px 0 0;
    }

    .lich-kham-table {
        margin: 0;
        vertical-align: middle;
    }

    .lich-kham-table thead th {
        background: #f2f6fc;
        color: #526582;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .45px;
        padding: 15px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #e1e9f4;
    }

    .lich-kham-table tbody td {
        padding: 17px 16px;
        border-color: #edf1f7;
        font-size: 14px;
        vertical-align: middle;
    }

    .lich-kham-table tbody tr:hover {
        background: #f8fbff;
    }

    .ma-lich {
        display: inline-block;
        padding: 6px 9px;
        background: #edf4ff;
        color: #2459a8;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ten-nguoi-kham {
        font-weight: 700;
        color: #253c60;
    }

    .ten-bac-si {
        color: #405675;
        font-weight: 600;
    }

    .chuyen-khoa {
        display: inline-block;
        padding: 6px 10px;
        background: #edf8f5;
        color: #18765e;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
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

    .trang-thai {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .trang-thai-da-dat {
        color: #1d6b47;
        background: #e6f6ed;
    }

    .trang-thai-da-huy {
        color: #a23a45;
        background: #fff0f0;
    }

    .trang-thai-khac {
        color: #53647e;
        background: #edf1f7;
    }

    .btn-doi-lich {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7px 12px;
    border: 1px solid #2f6fd6;
    border-radius: 8px;
    background: #fff;
    color: #2459a8;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    text-decoration: none;
    transition: .2s ease;
}

.btn-doi-lich:hover {
    background: #2f6fd6;
    color: #fff;
    text-decoration: none;
}

    .btn-huy-lich {
        padding: 7px 12px;
        border: 1px solid #dc3545;
        border-radius: 8px;
        background: #fff;
        color: #c82333;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        transition: .2s ease;
        cursor: pointer;
    }

    .btn-huy-lich:hover {
        background: #dc3545;
        color: #fff;
    }

    .lich-kham-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .lich-kham-empty-icon {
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

    .lich-kham-empty h3 {
        font-size: 19px;
        font-weight: 700;
        color: #253c60;
    }

    .lich-kham-empty p {
        color: #77849a;
        margin-bottom: 20px;
    }

    .btn-dat-lich {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 11px 18px;
        border-radius: 9px;
        background: #2f6fd6;
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        border: 1px solid #2f6fd6;
        transition: .2s ease;
    }

    .btn-dat-lich:hover {
        background: #204f9e;
        color: #fff;
        transform: translateY(-1px);
    }

    .lich-kham-footnote {
        color: #8491a5;
        font-size: 12px;
        padding: 15px 22px;
        background: #fbfcfe;
        border-top: 1px solid #edf1f7;
    }

    /* Hộp xác nhận hủy lịch */
    .lop-phu-xac-nhan {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 23, 42, .55);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .lop-phu-xac-nhan.hien {
        display: flex;
    }

    .hop-xac-nhan {
        width: 100%;
        max-width: 420px;
        background: #fff;
        border-radius: 18px;
        padding: 30px 24px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        animation: hienHop .2s ease-out;
    }

    .bieu-tuong-canh-bao {
        width: 58px;
        height: 58px;
        margin: 0 auto 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff1f2;
        color: #dc3545;
        font-size: 32px;
        font-weight: 700;
    }

    .hop-xac-nhan h3 {
        margin-bottom: 12px;
        color: #1e293b;
        font-size: 22px;
        font-weight: 700;
    }

    .hop-xac-nhan p {
        margin-bottom: 26px;
        color: #64748b;
        line-height: 1.6;
    }

    .nut-xac-nhan {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .nut-xac-nhan button {
        border: none;
        border-radius: 9px;
        padding: 11px 16px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-giu-lich {
        background: #f1f5f9;
        color: #334155;
    }

    .btn-giu-lich:hover {
        background: #e2e8f0;
    }

    .btn-dong-y-huy {
        background: #dc3545;
        color: #fff;
    }

    .btn-dong-y-huy:hover {
        background: #bb2d3b;
    }

    @keyframes hienHop {
        from {
            opacity: 0;
            transform: translateY(8px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width: 768px) {
        .lich-kham-banner {
            padding: 23px 20px;
        }

        .lich-kham-banner h1 {
            font-size: 23px;
        }

        .lich-kham-card-head {
            padding: 17px;
        }

        .lich-kham-table thead th,
        .lich-kham-table tbody td {
            padding: 13px 12px;
        }

        .hop-xac-nhan {
            padding: 26px 18px;
        }
    }
</style>

<div class="lich-kham-page">

    <section class="lich-kham-banner">
        <h1>Lịch khám</h1>
        <p>Theo dõi thông tin và trạng thái các lịch khám đã đặt.</p>

        <div class="lich-kham-count">
            <span aria-hidden="true">▦</span>
            Tổng số lịch khám:
            <strong>{{ $lichHen->count() }}</strong>
        </div>
    </section>

    @if (session('thanh_cong'))
        <div class="alert alert-success rounded-3 mb-4">
            {{ session('thanh_cong') }}
        </div>
    @endif

    @if (session('loi'))
        <div class="alert alert-danger rounded-3 mb-4">
            {{ session('loi') }}
        </div>
    @endif

    <section class="lich-kham-card">
        <div class="lich-kham-card-head">
            <div>
                <h2>Danh sách lịch khám</h2>
                <p>Thông tin người khám, bác sĩ và thời gian đã đăng ký.</p>
            </div>

            <a href="{{ route('dat-lich') }}" class="btn-dat-lich">
                + Đặt lịch khám
            </a>
        </div>

        @if ($lichHen->isEmpty())
            <div class="lich-kham-empty">
                <div class="lich-kham-empty-icon" aria-hidden="true">▦</div>
                <h3>Chưa có lịch khám</h3>
                <p>Các lịch khám bạn đã đặt sẽ được hiển thị tại đây.</p>

                <a href="{{ route('dat-lich') }}" class="btn-dat-lich">
                    Đặt lịch khám ngay
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table lich-kham-table">
                    <thead>
                        <tr>
                            <th>Mã lịch</th>
                            <th>Người khám</th>
                            <th>Chuyên khoa</th>
                            <th>Bác sĩ</th>
                            <th>Ngày khám</th>
                            <th>Giờ khám</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($lichHen as $lich)
                            <tr>
                                <td>
                                    <span class="ma-lich">
                                        {{ $lich->ma_lich_hen }}
                                    </span>
                                </td>

                                <td>
                                    <span class="ten-nguoi-kham">
                                        {{ $lich->ho_ten }}
                                    </span>
                                </td>

                                <td>
                                    <span class="chuyen-khoa">
                                        {{ $lich->ten_ck }}
                                    </span>
                                </td>

                                <td>
                                    <span class="ten-bac-si">
                                        {{ $lich->ten_bac_si }}
                                    </span>
                                </td>

                                <td>
                                    <span class="ngay-kham">
                                        {{ \Carbon\Carbon::parse($lich->ngay_lam)->format('d/m/Y') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="gio-kham">
                                        {{ substr($lich->gio_bat_dau, 0, 5) }}
                                        –
                                        {{ substr($lich->gio_ket_thuc, 0, 5) }}
                                    </span>
                                </td>

                                <td>
                                    @if ($lich->trang_thai === 'da_dat')
                                        <span class="trang-thai trang-thai-da-dat">
                                            Đã đặt
                                        </span>
                                    @elseif ($lich->trang_thai === 'da_huy')
                                        <span class="trang-thai trang-thai-da-huy">
                                            Đã hủy
                                        </span>
                                    @else
                                        <span class="trang-thai trang-thai-khac">
                                            {{ $lich->trang_thai }}
                                        </span>
                                    @endif
                                </td>

                                <td>
    @if ($lich->trang_thai === 'da_dat')
        <div class="d-flex flex-wrap gap-2">

            {{-- Đổi lịch --}}
            <a
                href="{{ route('lich-hen.doi', $lich->ma_lich_hen) }}"
                class="btn-doi-lich">
                Đổi lịch
            </a>

            {{-- Hủy lịch --}}
            <form
                action="{{ route('lich-hen.huy', $lich->ma_lich_hen) }}"
                method="POST"
                class="form-huy-lich">
                @csrf

                <button
                    type="button"
                    class="btn-huy-lich"
                    onclick="moXacNhanHuy(this)">
                    Hủy lịch
                </button>
            </form>

        </div>
    @else
        <span class="text-secondary">—</span>
    @endif
</td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="lich-kham-footnote">
                Lịch đã hủy vẫn được lưu trong hệ thống và không chiếm lượt đặt của khung giờ.
            </div>
        @endif
    </section>
</div>

<!-- Hộp xác nhận hủy lịch -->
<div
    id="hopXacNhanHuy"
    class="lop-phu-xac-nhan"
    role="dialog"
    aria-modal="true"
    aria-labelledby="tieuDeXacNhanHuy">

    <div class="hop-xac-nhan">
        <div class="bieu-tuong-canh-bao" aria-hidden="true">!</div>

        <h3 id="tieuDeXacNhanHuy">Xác nhận hủy lịch</h3>

        <p>Bạn có chắc chắn muốn hủy lịch khám này không?</p>

        <div class="nut-xac-nhan">
            <button
                type="button"
                class="btn-giu-lich"
                onclick="dongXacNhanHuy()">
                Không, giữ lại
            </button>

            <button
                type="button"
                class="btn-dong-y-huy"
                onclick="xacNhanHuyLich()">
                Có, hủy lịch
            </button>
        </div>
    </div>
</div>

<script>
    let formCanHuy = null;

    function moXacNhanHuy(nut) {
        formCanHuy = nut.closest('form');

        document.getElementById('hopXacNhanHuy').classList.add('hien');
    }

    function dongXacNhanHuy() {
        document.getElementById('hopXacNhanHuy').classList.remove('hien');
        formCanHuy = null;
    }

    function xacNhanHuyLich() {
        if (formCanHuy) {
            formCanHuy.submit();
        }
    }

    document.getElementById('hopXacNhanHuy')
        .addEventListener('click', function (e) {
            if (e.target === this) {
                dongXacNhanHuy();
            }
        });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            dongXacNhanHuy();
        }
    });
</script>
@endsection
