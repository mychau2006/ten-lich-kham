
@extends('layouts.app')

@section('tieu-de', 'Đặt lịch khám – Phòng khám đa khoa')
@section('active', 'dat-lich')

@push('css')
<style>
    /* Các khung nội dung */
    .khung {
        height: 100%;
        padding: 18px;
        background: #fff;
        border: 1px solid #e0e8f4;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(36, 65, 105, .06);
    }

    .khung h2 {
        margin-bottom: 14px;
        color: #1b3768;
        font-size: 16px;
        font-weight: 700;
    }

    /* Danh sách chuyên khoa */
    #timCk {
        padding: 10px 12px;
        border-color: #d5e0f0;
        border-radius: 10px;
        font-size: 14px;
    }

    #timCk:focus {
        border-color: #6b9ce8;
        box-shadow: 0 0 0 .2rem rgba(47, 111, 214, .12);
    }

    .ck-item {
        padding: 9px 12px;
        border: 1px solid #dce5f2 !important;
        border-radius: 9px !important;
        background: #f8faff;
        color: #315078;
        font-size: 14px;
        font-weight: 600;
        text-align: left;
        transition: background .2s, color .2s, border-color .2s;
    }

    .ck-item:hover {
        border-color: #9dbcf0 !important;
        background: #e6efff;
        color: #1c4d98;
    }

    .ck-item.active {
        border-color: #245fc0 !important;
        background: #245fc0 !important;
        color: #fff !important;
        box-shadow: 0 3px 8px rgba(36, 95, 192, .2);
    }

    /* Thẻ bác sĩ */
    .bs-item {
        position: relative;
        margin-bottom: 10px;
        padding: 13px;
        border: 1px solid #e0e8f4;
        border-radius: 12px;
        background: #fff;
        transform: scale(1);
        transform-origin: center;
        transition: transform .22s ease, box-shadow .22s ease,
                    border-color .22s ease, background .22s ease;
    }

    .bs-item:hover {
        z-index: 2;
        border-color: #80a9eb;
        background: #fbfdff;
        box-shadow: 0 7px 18px rgba(36, 95, 192, .14);
        transform: scale(1.025);
    }

    .bs-item .fw-semibold {
        color: #233f69;
        font-size: 14px;
    }

    .bs-item .btn {
        padding: 5px 13px;
        border-radius: 8px;
        font-weight: 600;
    }

    /* Lịch FullCalendar gọn và sáng hơn */
    #lich {
        overflow: hidden;
        padding: 10px;
        border: 1px solid #e1e9f5;
        border-radius: 12px;
        background: #fff;
    }

    #lich .fc {
        font-size: 13px;
    }

    #lich .fc-toolbar {
        gap: 6px;
        margin-bottom: 12px !important;
    }

    #lich .fc-toolbar-title {
        color: #1b3768;
        font-size: 17px;
        font-weight: 700;
    }

    #lich .fc-button {
        padding: 5px 9px;
        border-color: #d3e2fa;
        border-radius: 7px;
        background: #edf4ff;
        color: #2459a8;
        box-shadow: none !important;
    }

    #lich .fc-button:hover,
    #lich .fc-button:active {
        border-color: #a9c6f3;
        background: #d5e5ff;
        color: #17458c;
    }

    #lich .fc-theme-standard td,
    #lich .fc-theme-standard th {
        border-color: #e4eaf3;
    }

    #lich .fc-col-header-cell {
        padding: 7px 0;
        background: #f1f5fc;
    }

    #lich .fc-col-header-cell-cushion {
        color: #506582;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    #lich .fc-daygrid-day {
        transition: background .15s ease;
    }

    #lich .fc-daygrid-day-number {
        padding: 7px;
        color: #344967;
        font-size: 12px;
        text-decoration: none;
    }

    #lich .fc-daygrid-day.fc-day-today {
        background: #fff8e8;
    }

    #lich .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        color: #9a6815;
        font-weight: 800;
    }

    #lich .ngay-co-ca {
        background: #dceaff !important;
        cursor: pointer;
    }

    #lich .ngay-co-ca .fc-daygrid-day-number {
        color: #174f9f;
        font-weight: 700;
    }

    #lich .ngay-co-ca:hover {
        background: #c5dcff !important;
    }

    #lich .ngay-khong-ca,
    #lich .ngay-qua {
        background: #f7f8fb !important;
        cursor: not-allowed;
    }

    #lich .ngay-khong-ca .fc-daygrid-day-number,
    #lich .ngay-qua .fc-daygrid-day-number {
        color: #b2bbc9;
    }

    #lich .fc-highlight {
        background: #2f6fd6 !important;
        opacity: .22;
    }

    /* Các khung giờ */
   
/* Các khung giờ: xếp lưới thẳng hàng, lấp đầy chiều ngang */
#dsGio {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px !important;
    width: 100%;
}

#dsGio .gio-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-width: 0;
    min-height: 48px;
    margin: 0;
    padding: 9px 5px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.4;
    white-space: nowrap;
    transition: background .2s ease, box-shadow .2s ease,
                transform .2s ease;
}

#dsGio .gio-btn.btn-outline-primary {
    background: #f7faff;
    border-color: #b8cff3;
    color: #2459a8;
}

#dsGio .gio-btn.btn-outline-primary:hover {
    background: #e4efff;
    box-shadow: 0 3px 8px rgba(36, 95, 192, .12);
    transform: translateY(-1px);
}

#dsGio .gio-btn.active {
    background: #245fc0 !important;
    border-color: #245fc0 !important;
    color: #fff !important;
    box-shadow: 0 3px 8px rgba(36, 95, 192, .2);
}

#dsGio .gio-btn:disabled {
    background: #f1f3f7;
    border-color: #e2e6ed;
    color: #9aa3b1;
    opacity: 1;
    cursor: not-allowed;
}

/* Màn hình vừa và nhỏ */
@media (max-width: 768px) {
    #dsGio {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px !important;
    }

    #dsGio .gio-btn {
        font-size: 12px;
    }
}

@media (max-width: 380px) {
    #dsGio {
        grid-template-columns: 1fr;
    }
}

    /* Chọn người tới khám */
    .chon-nguoi {
        position: relative;
    }

    .chon-nguoi .form-control {
        padding: 11px 13px;
        border-color: #d5e0f0;
        border-radius: 10px;
    }

    .chon-nguoi .form-control:focus {
        border-color: #2f6fd6;
        box-shadow: 0 0 0 .2rem rgba(47, 111, 214, .12);
    }

    .menu-nguoi {
        position: absolute;
        z-index: 30;
        top: 100%;
        right: 0;
        left: 0;
        overflow: auto;
        max-height: 340px;
        margin-top: 4px;
        border: 1px solid #d5e0f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
    }

    .menu-nguoi[hidden] {
        display: none;
    }

    .nhom {
        padding: 10px 14px;
        border-bottom: 1px solid #e5eaf2;
        background: #f1f5fc;
        color: #2459a8;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .03em;
    }

    .nguoi {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 10px 14px;
        border: 0;
        border-bottom: 1px solid #eef1f6;
        background: #fff;
        color: #1f2937;
        text-align: left;
        text-decoration: none;
        transition: background .15s ease;
    }

    .nguoi:hover {
        background: #f2f6fc;
        color: #1f2937;
    }

    .nguoi .anh {
        display: flex;
        flex: none;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e2ecff;
        color: #245fc0;
    }

    .nguoi .the {
        margin-left: 6px;
        padding: 2px 8px;
        border-radius: 6px;
        background: #edf4ff;
        color: #2459a8;
        font-size: 12px;
    }

    .nguoi.them {
        color: #2459a8;
        font-weight: 600;
    }

    /* Nút xác nhận */
    #nutXacNhan,
    .btn-chinh {
        padding: 10px 14px;
        border-color: #245fc0;
        border-radius: 9px;
        background: #2f6fd6;
        color: #fff;
        font-weight: 700;
        transition: background .2s ease, transform .2s ease;
    }

    #nutXacNhan:hover:not(:disabled),
    .btn-chinh:hover {
        background: #2455a8;
        color: #fff;
        transform: translateY(-1px);
    }

    #nutXacNhan:disabled {
        cursor: not-allowed;
        opacity: .55;
    }

    /* Màn hình nhỏ */
    @media (max-width: 991px) {
        .khung {
            padding: 15px;
        }

        #lich {
            padding: 7px;
        }

        #lich .fc-toolbar-title {
            font-size: 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .bs-item,
        .menu a,
        .gio-btn {
            transition: none;
        }

        .bs-item:hover,
        .gio-btn:hover {
            transform: none;
        }
    }
</style>
@endpush

@section('noi-dung')
<div class="row g-3">

    {{-- Cột trái: chuyên khoa và bác sĩ --}}
    <div class="col-lg-3">
        <div class="khung">
            <h2>Chọn chuyên khoa</h2>

            <input type="search" id="timCk" class="form-control mb-2"
                   placeholder="Tìm chuyên khoa">

            <div id="dsCk" class="d-grid gap-2 mb-3">
                @foreach ($chuyenKhoa as $ck)
                    <a href="{{ route('dat-lich', ['ma_ck' => $ck->ma_ck]) }}"
                       class="btn btn-outline-secondary ck-item {{ (string) $maCk === (string) $ck->ma_ck ? 'active' : '' }}"
                       data-ten="{{ mb_strtolower($ck->ten_ck) }}">
                        {{ $ck->ten_ck }}
                    </a>
                @endforeach
            </div>

            <h2>Bác sĩ</h2>

            @if (!$maCk)
                <p class="text-secondary small">
                    Vui lòng chọn chuyên khoa để xem danh sách bác sĩ.
                </p>
            @else
                @forelse ($bacSi as $bs)
                    <div class="bs-item">
                        <div class="fw-semibold">{{ $bs->ho_ten }}</div>

                        <div class="small text-secondary">
                            {{ $bs->ten_ck }}{{ $bs->hoc_vi ? ' – ' . $bs->hoc_vi : '' }}
                        </div>

                        <a href="{{ route('dat-lich', ['ma_ck' => $maCk, 'ma_bs' => $bs->ma_bs]) }}"
                           class="btn btn-sm mt-2 {{ (string) $maBs === (string) $bs->ma_bs ? 'btn-chinh' : 'btn-outline-primary' }}">
                            Chọn
                        </a>
                    </div>
                @empty
                    <p class="text-secondary small">
                        Chưa có bác sĩ thuộc chuyên khoa này.
                    </p>
                @endforelse
            @endif
        </div>
    </div>

    {{-- Cột giữa: lịch làm việc và khung giờ --}}
    <div class="col-lg-6">
        <div class="khung">
            <h2>Lịch làm việc của bác sĩ</h2>

            @if ($bacSiChon)
                <div id="lich"></div>

                <h2 class="mt-3" id="tieuDeGio">Khung giờ khám</h2>

                <div id="dsGio" class="d-flex flex-wrap gap-2">
                    <span class="text-secondary small">
                        Vui lòng chọn một ngày có ca làm việc trên lịch.
                    </span>
                </div>
            @else
                <p class="text-secondary">
                    Vui lòng chọn bác sĩ để xem lịch làm việc.
                </p>
            @endif
        </div>
    </div>

    {{-- Cột phải: thông tin đặt lịch --}}
    <div class="col-lg-3">
        <div class="khung">
            <h2>Thông tin đặt lịch</h2>

            @if (session('thanh_cong'))
                <div class="alert alert-success py-2">
                    {{ session('thanh_cong') }}
                </div>
            @endif

            @if (session('loi'))
                <div class="alert alert-danger py-2">
                    {{ session('loi') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $loi)
                        <div>{{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <div class="mb-3">
                <div class="fw-semibold">Bác sĩ được chọn</div>

                @if ($bacSiChon)
                    <div>
                        {{ $bacSiChon->ho_ten }}{{ $bacSiChon->hoc_vi ? ' – ' . $bacSiChon->hoc_vi : '' }}
                    </div>

                    <div class="small text-secondary">
                        {{ $bacSiChon->ten_ck }}@if ($bacSiChon->mo_ta) – {{ $bacSiChon->mo_ta }}@endif
                    </div>
                @else
                    <div class="small text-secondary">Chưa chọn bác sĩ</div>
                @endif
            </div>

            <div class="mb-3">
                <div class="fw-semibold">Lịch hẹn</div>
                <div>
                    Ngày: <span id="hienNgay">—</span>
                    <br>
                    Giờ: <span id="hienGio">—</span>
                </div>
            </div>

            @auth
                @php
                    $lienKet = array_filter([
                        'ma_ck' => $maCk,
                        'ma_bs' => $maBs
                    ]);

                    $svgNguoi = '<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4 0-8 2-8 5v1h16v-1c0-3-4-5-8-5Z"/></svg>';
                @endphp

                <form method="POST" action="{{ route('dat-lich.xac-nhan') }}">
                    @csrf

                    <input type="hidden" name="ma_khung_gio" id="maKhungGio">

                    <label class="form-label fw-bold" for="timNguoi">
                        Người tới khám <span class="text-danger">*</span>
                    </label>

                    <div class="chon-nguoi mb-3">
                        <input type="text" id="timNguoi" class="form-control"
                               placeholder="Tìm kiếm người bệnh..." autocomplete="off">

                        <input type="hidden" name="ma_bn" id="maBn" value="{{ $chonBn }}">

                        <div class="menu-nguoi" id="menuNguoi" hidden>
                            <div class="nhom">KHÁM CHO BẢN THÂN</div>

                            @if ($banThan)
                                <button type="button" class="nguoi"
                                        data-ma="{{ $banThan->ma_bn }}"
                                        data-ten="{{ $banThan->ho_ten }}"
                                        data-tim="{{ mb_strtolower($banThan->ho_ten . ' ' . $banThan->so_dien_thoai) }}">

                                    <span class="anh">{!! $svgNguoi !!}</span>

                                    <span>
                                        <span class="fw-semibold">{{ $banThan->ho_ten }}</span>
                                        <span class="the">Chủ tài khoản</span>
                                        <br>

                                        @if ($banThan->so_dien_thoai)
                                            <span class="small text-secondary">
                                                SĐT: {{ $banThan->so_dien_thoai }}
                                            </span>
                                        @endif
                                    </span>
                                </button>
                            @else
                                <a class="nguoi them"
                                   href="{{ route('ho-so.them', $lienKet + ['la_ban_than' => 1]) }}">
                                    ＋ Tạo hồ sơ cho bản thân
                                </a>
                            @endif

                            <div class="nhom">KHÁM CHO NGƯỜI THÂN</div>

                            @foreach ($nguoiThan as $n)
                                <button type="button" class="nguoi"
                                        data-ma="{{ $n->ma_bn }}"
                                        data-ten="{{ $n->ho_ten }}"
                                        data-tim="{{ mb_strtolower($n->ho_ten . ' ' . $n->so_dien_thoai) }}">

                                    <span class="anh">{!! $svgNguoi !!}</span>

                                    <span>
                                        <span class="fw-semibold">{{ $n->ho_ten }}</span>
                                        <br>

                                        <span class="small text-secondary">
                                            @if ($n->ngay_sinh)
                                                Sinh: {{ \Carbon\Carbon::parse($n->ngay_sinh)->format('d/m/Y') }}
                                            @endif

                                            @if ($n->so_dien_thoai)
                                                · SĐT: {{ $n->so_dien_thoai }}
                                            @endif
                                        </span>
                                    </span>
                                </button>
                            @endforeach

                            <a class="nguoi them"
                               href="{{ route('ho-so.them', $lienKet) }}">
                                ＋ Thêm mới người bệnh
                            </a>
                        </div>
                    </div>

                    <button type="submit" id="nutXacNhan"
                            class="btn btn-chinh w-100" disabled>
                        Xác nhận đặt lịch
                    </button>
                </form>
            @else
                <a href="{{ route('dang-nhap') }}" class="btn btn-chinh w-100">
                    Đăng nhập để đặt lịch
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/locales/vi.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function capNhatNut() {
        var k = document.getElementById('maKhungGio');
        var b = document.getElementById('maBn');
        var n = document.getElementById('nutXacNhan');

        if (n) {
            n.disabled = !(k && k.value && b && b.value);
        }
    }

    // Lọc danh sách chuyên khoa
    var oTimCk = document.getElementById('timCk');

    if (oTimCk) {
        oTimCk.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();

            document.querySelectorAll('#dsCk .ck-item').forEach(function (a) {
                a.style.display = a.dataset.ten.indexOf(q) !== -1 ? '' : 'none';
            });
        });
    }

    // Ô chọn người tới khám
    var o = document.getElementById('timNguoi');
    var menu = document.getElementById('menuNguoi');
    var hid = document.getElementById('maBn');

    if (o && menu && hid) {
        var items = menu.querySelectorAll('button.nguoi');

        items.forEach(function (b) {
            if (b.dataset.ma === hid.value) {
                o.value = b.dataset.ten;
            }

            b.addEventListener('click', function () {
                hid.value = b.dataset.ma;
                o.value = b.dataset.ten;
                menu.hidden = true;
                capNhatNut();
            });
        });

        o.addEventListener('focus', function () {
            menu.hidden = false;
        });

        o.addEventListener('click', function () {
            menu.hidden = false;
        });

        o.addEventListener('input', function () {
            hid.value = '';
            capNhatNut();
            menu.hidden = false;

            var q = o.value.trim().toLowerCase();

            items.forEach(function (b) {
                b.style.display = b.dataset.tim.indexOf(q) !== -1 ? '' : 'none';
            });
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.chon-nguoi')) {
                menu.hidden = true;
            }
        });

        capNhatNut();
    }

    // Lịch và khung giờ
    var maBs = @json($bacSiChon->ma_bs ?? null);
    var elLich = document.getElementById('lich');

    if (!maBs || !elLich) {
        return;
    }

    function dinhDang(ngay) {
        var p = ngay.split('-');
        return p[2] + '/' + p[1] + '/' + p[0];
    }

    function chuoiNgay(d) {
        var m = d.getMonth() + 1;
        var t = d.getDate();

        return d.getFullYear() + '-' +
            (m < 10 ? '0' + m : m) + '-' +
            (t < 10 ? '0' + t : t);
    }

    function datLai() {
        var m = document.getElementById('maKhungGio');

        if (m) {
            m.value = '';
        }

        document.getElementById('hienNgay').textContent = '—';
        document.getElementById('hienGio').textContent = '—';

        capNhatNut();
    }

    function chonGio(k, ngay, nut) {
        document.querySelectorAll('#dsGio .btn').forEach(function (b) {
            b.classList.remove('active');
        });

        nut.classList.add('active');

        var m = document.getElementById('maKhungGio');

        if (m) {
            m.value = k.ma_khung_gio;
        }

        document.getElementById('hienNgay').textContent = dinhDang(ngay);
        document.getElementById('hienGio').textContent =
            k.gio_bat_dau + ' – ' + k.gio_ket_thuc;

        capNhatNut();
    }

    function chonNgay(ngay) {
        document.getElementById('tieuDeGio').textContent =
            'Khung giờ ngày ' + dinhDang(ngay);

        var dsGio = document.getElementById('dsGio');

        dsGio.innerHTML =
            '<span class="text-secondary small">Đang tải khung giờ...</span>';

        datLai();

        fetch('{{ route('api.khung-gio') }}?ma_bs=' +
            encodeURIComponent(maBs) + '&ngay=' + ngay)
            .then(function (r) {
                return r.json();
            })
            .then(function (ds) {
                dsGio.innerHTML = '';

                if (!ds.length) {
                    dsGio.innerHTML =
                        '<span class="text-secondary small">Bác sĩ không có ca làm việc trong ngày này.</span>';
                    return;
                }

                ds.forEach(function (k) {
                    var b = document.createElement('button');

                    b.type = 'button';
                    b.className = 'btn gio-btn';

                    var gio = k.gio_bat_dau + ' – ' + k.gio_ket_thuc;

                    if (k.trang_thai === 'con') {
                        b.classList.add('btn-outline-primary');
                        b.textContent = gio + ' · còn ' + k.con;

                        b.addEventListener('click', function () {
                            chonGio(k, ngay, b);
                        });
                    } else {
                        b.classList.add('btn-light', 'text-muted');
                        b.disabled = true;

                        b.textContent = gio +
                            (k.trang_thai === 'het'
                                ? ' · hết lượt'
                                : ' · đã qua giờ');
                    }

                    dsGio.appendChild(b);
                });
            })
            .catch(function () {
                dsGio.innerHTML =
                    '<span class="text-danger small">Không tải được khung giờ. Vui lòng thử lại.</span>';
            });
    }

    // Tải ngày có ca làm việc của bác sĩ
    var homNay = new Date();
    homNay.setHours(0, 0, 0, 0);

    fetch('{{ route('api.lich-lam-viec') }}?ma_bs=' + encodeURIComponent(maBs))
        .then(function (r) {
            return r.json();
        })
        .then(function (ds) {
            var ngayCoCa = {};

            ds.forEach(function (e) {
                ngayCoCa[e.start] = true;
            });

            var lich = new FullCalendar.Calendar(elLich, {
                initialView: 'dayGridMonth',
                locale: 'vi',
                firstDay: 1,
                height: 'auto',
                headerToolbar: {
                    left: 'prev,next',
                    center: 'title',
                    right: ''
                },
                selectable: true,
                unselectAuto: false,

                dayCellClassNames: function (arg) {
                    if (arg.date < homNay) {
                        return ['ngay-qua'];
                    }

                    return [
                        ngayCoCa[chuoiNgay(arg.date)]
                            ? 'ngay-co-ca'
                            : 'ngay-khong-ca'
                    ];
                },

                selectAllow: function (si) {
                    return si.start >= homNay &&
                        !!ngayCoCa[chuoiNgay(si.start)];
                },

                select: function (info) {
                    chonNgay(chuoiNgay(info.start));
                }
            });

            lich.render();
        })
        .catch(function () {
            elLich.innerHTML =
                '<span class="text-danger small">Không tải được lịch làm việc. Vui lòng thử lại.</span>';
        });
});
</script>
@endpush
