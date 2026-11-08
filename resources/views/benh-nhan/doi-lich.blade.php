@extends('layouts.app')

@section('tieu-de', 'Đổi lịch khám')
@section('active', 'lich-kham')

@section('noi-dung')

<style>
    .doi-lich-page {
        color: #20304a;
        padding-bottom: 30px;
    }

    .doi-lich-banner {
        background: linear-gradient(120deg, #173d78, #2f6fd6);
        color: #fff;
        padding: 28px 30px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(30, 73, 137, .16);
    }

    .doi-lich-banner h1 {
        font-size: 28px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .doi-lich-banner p {
        margin: 0;
        color: #e2ecff;
        font-size: 15px;
    }

    .doi-lich-card {
        background: #fff;
        border: 1px solid #e0e8f4;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(36, 65, 105, .06);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .doi-lich-card-head {
        padding: 20px 24px;
        border-bottom: 1px solid #e8eef7;
    }

    .doi-lich-card-head h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: #1b3768;
    }

    .doi-lich-card-body {
        padding: 24px;
    }

    .thong-tin-cu {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .thong-tin-item {
        background: #f6f9fd;
        border: 1px solid #e5edf7;
        border-radius: 10px;
        padding: 14px;
    }

    .thong-tin-item .nhan {
        display: block;
        color: #77849a;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .thong-tin-item .gia-tri {
        display: block;
        color: #253c60;
        font-size: 14px;
        font-weight: 700;
    }

    .chon-khung-gio {
        margin-top: 25px;
    }

    .chon-khung-gio label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #253c60;
        margin-bottom: 8px;
    }

    .chon-khung-gio input[type="date"] {
        width: 100%;
        max-width: 280px;
        padding: 11px 13px;
        border: 1px solid #d8e2ef;
        border-radius: 9px;
        outline: none;
        color: #253c60;
    }

    .chon-khung-gio input[type="date"]:focus {
        border-color: #2f6fd6;
        box-shadow: 0 0 0 3px rgba(47, 111, 214, .1);
    }

    .ds-khung-gio {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 12px;
        margin-top: 18px;
    }

    .khung-gio-item {
        border: 1px solid #dce6f2;
        border-radius: 10px;
        background: #fff;
        padding: 13px 10px;
        cursor: pointer;
        transition: .2s ease;
        text-align: center;
    }

    .khung-gio-item:hover {
        border-color: #2f6fd6;
        background: #f5f9ff;
    }

    .khung-gio-item.duoc-chon {
        border-color: #2f6fd6;
        background: #edf4ff;
        box-shadow: 0 0 0 2px rgba(47, 111, 214, .12);
    }

    .khung-gio-item.het {
        opacity: .5;
        cursor: not-allowed;
        background: #f4f5f7;
    }

    .khung-gio-item.qua {
        opacity: .5;
        cursor: not-allowed;
        background: #f4f5f7;
    }

    .khung-gio-gio {
        display: block;
        color: #253c60;
        font-size: 14px;
        font-weight: 700;
    }

    .khung-gio-con {
        display: block;
        color: #77849a;
        font-size: 12px;
        margin-top: 4px;
    }

    .thong-bao-khung-gio {
        color: #77849a;
        font-size: 13px;
        padding: 15px;
        background: #f8fafc;
        border-radius: 9px;
        margin-top: 15px;
    }

    .nut-thao-tac {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e8eef7;
    }

    .btn-quay-lai {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border: 1px solid #d8e2ef;
        border-radius: 9px;
        background: #fff;
        color: #526582;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-quay-lai:hover {
        background: #f3f6fa;
        color: #253c60;
        text-decoration: none;
    }

    .btn-xac-nhan-doi {
        border: 1px solid #2f6fd6;
        border-radius: 9px;
        background: #2f6fd6;
        color: #fff;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-xac-nhan-doi:hover {
        background: #204f9e;
    }

    .btn-xac-nhan-doi:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    @media (max-width: 900px) {
        .thong-tin-cu {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .doi-lich-banner {
            padding: 23px 20px;
        }

        .doi-lich-banner h1 {
            font-size: 23px;
        }

        .doi-lich-card-body {
            padding: 18px;
        }

        .thong-tin-cu {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="doi-lich-page">

    <section class="doi-lich-banner">
        <h1>Đổi lịch khám</h1>
        <p>Chọn ngày và khung giờ mới còn chỗ cho lịch khám của bạn.</p>
    </section>

    @if (session('loi'))
        <div class="alert alert-danger rounded-3 mb-4">
            {{ session('loi') }}
        </div>
    @endif

    <section class="doi-lich-card">

        <div class="doi-lich-card-head">
            <h2>Thông tin lịch hiện tại</h2>
        </div>

        <div class="doi-lich-card-body">

            <div class="thong-tin-cu">

                <div class="thong-tin-item">
                    <span class="nhan">Mã lịch</span>
                    <span class="gia-tri">
                        {{ $lich->ma_lich_hen }}
                    </span>
                </div>

                <div class="thong-tin-item">
                    <span class="nhan">Người khám</span>
                    <span class="gia-tri">
                        {{ $lich->ho_ten ?? '' }}
                    </span>
                </div>

                <div class="thong-tin-item">
                    <span class="nhan">Bác sĩ</span>
                    <span class="gia-tri">
                        {{ $lich->ten_bac_si }}
                    </span>
                </div>

                <div class="thong-tin-item">
                    <span class="nhan">Chuyên khoa</span>
                    <span class="gia-tri">
                        {{ $lich->ten_ck }}
                    </span>
                </div>

                <div class="thong-tin-item">
                    <span class="nhan">Ngày hiện tại</span>
                    <span class="gia-tri">
                        {{ \Carbon\Carbon::parse($lich->ngay_lam)->format('d/m/Y') }}
                    </span>
                </div>

                <div class="thong-tin-item">
                    <span class="nhan">Giờ hiện tại</span>
                    <span class="gia-tri">
                        {{ substr($lich->gio_bat_dau, 0, 5) }}
                        -
                        {{ substr($lich->gio_ket_thuc, 0, 5) }}
                    </span>
                </div>

            </div>

            <form
                action="{{ route('lich-hen.doi.cap-nhat', $lich->ma_lich_hen) }}"
                method="POST"
                id="formDoiLich">

                @csrf
                @method('PUT')

                <input
                    type="hidden"
                    name="ma_khung_gio"
                    id="maKhungGio">

                <div class="chon-khung-gio">

                    <label for="ngayMoi">
                        Chọn ngày khám mới
                    </label>

                    <input
                        type="date"
                        id="ngayMoi"
                        min="{{ now('Asia/Ho_Chi_Minh')->format('Y-m-d') }}">

                    <div
                        id="dsKhungGio"
                        class="ds-khung-gio">
                    </div>

                    <div
                        id="thongBaoKhungGio"
                        class="thong-bao-khung-gio">
                        Vui lòng chọn ngày để xem các khung giờ còn chỗ.
                    </div>

                </div>

                <div class="nut-thao-tac">

                    <a
                        href="{{ route('lich-hen') }}"
                        class="btn-quay-lai">
                        Quay lại
                    </a>

                    <button
                        type="submit"
                        class="btn-xac-nhan-doi"
                        id="btnXacNhan"
                        disabled>
                        Xác nhận đổi lịch
                    </button>

                </div>

            </form>

        </div>
    </section>
</div>

<script>
    const maBs = @json($lich->ma_bs);
    const maKhungCu = @json($lich->ma_khung_gio);

    const ngayMoi = document.getElementById('ngayMoi');
    const dsKhungGio = document.getElementById('dsKhungGio');
    const thongBao = document.getElementById('thongBaoKhungGio');
    const maKhungGio = document.getElementById('maKhungGio');
    const btnXacNhan = document.getElementById('btnXacNhan');

    ngayMoi.addEventListener('change', function () {

        const ngay = this.value;

        dsKhungGio.innerHTML = '';
        maKhungGio.value = '';
        btnXacNhan.disabled = true;

        if (!ngay) {
            thongBao.textContent =
                'Vui lòng chọn ngày để xem các khung giờ còn chỗ.';
            return;
        }

        thongBao.textContent = 'Đang tải khung giờ...';

        fetch(
            `{{ url('/api/khung-gio') }}?ma_bs=${encodeURIComponent(maBs)}&ngay=${encodeURIComponent(ngay)}`
        )
        .then(response => response.json())
        .then(data => {

            dsKhungGio.innerHTML = '';

            if (!data.length) {
                thongBao.textContent =
                    'Bác sĩ không có khung giờ khám trong ngày này.';
                return;
            }

            thongBao.textContent =
                'Chọn một khung giờ còn chỗ.';

            data.forEach(item => {

                const div = document.createElement('div');

                div.className = 'khung-gio-item';

                if (item.trang_thai === 'het') {
                    div.classList.add('het');
                }

                if (item.trang_thai === 'qua') {
                    div.classList.add('qua');
                }

                div.innerHTML = `
                    <span class="khung-gio-gio">
                        ${item.gio_bat_dau} - ${item.gio_ket_thuc}
                    </span>

                    <span class="khung-gio-con">
                        ${
                            item.trang_thai === 'con'
                                ? 'Còn ' + item.con + ' chỗ'
                                : item.trang_thai === 'het'
                                    ? 'Hết chỗ'
                                    : 'Đã qua'
                        }
                    </span>
                `;

                if (
                    item.trang_thai === 'con' &&
                    item.ma_khung_gio !== maKhungCu
                ) {
                    div.addEventListener('click', function () {

                        document
                            .querySelectorAll('.khung-gio-item')
                            .forEach(el => {
                                el.classList.remove('duoc-chon');
                            });

                        this.classList.add('duoc-chon');

                        maKhungGio.value =
                            item.ma_khung_gio;

                        btnXacNhan.disabled = false;
                    });
                }

                dsKhungGio.appendChild(div);
            });
        })
        .catch(() => {
            dsKhungGio.innerHTML = '';

            thongBao.textContent =
                'Không thể tải khung giờ. Vui lòng thử lại.';
        });
    });
</script>

@endsection
