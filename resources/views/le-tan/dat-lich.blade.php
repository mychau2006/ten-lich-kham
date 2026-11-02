
@extends('layouts.app')

@section('tieu-de', 'Đặt lịch khám tại quầy')
@section('active', 'le-tan')

@push('css')
<style>
    .counter-booking {
        max-width: 1180px;
        margin: 0 auto;
        color: #24324b;
    }

    .booking-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .booking-heading h1 {
        font-size: clamp(1.5rem, 2.5vw, 1.9rem);
        font-weight: 750;
        margin: 0 0 8px;
        color: #193b70;
    }

    .booking-heading p {
        margin: 0;
        color: #64748b;
        line-height: 1.65;
    }

    .booking-step {
        background: #fff;
        border: 1px solid #e0e8f3;
        border-radius: 16px;
        margin-bottom: 20px;
        overflow: visible;
        box-shadow: 0 5px 18px rgba(35, 70, 120, .045);
        position: relative;
        z-index: 1;
    }

    .booking-step-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        background: #f8faff;
        border-bottom: 1px solid #e8eef7;
    }

    .booking-step-number {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #e4edff;
        color: #245fc0;
        font-size: 17px;
        font-weight: 800;
    }

    .booking-step-header h2 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 750;
        color: #24416f;
    }

    .booking-step-header p {
        margin: 4px 0 0;
        font-size: .88rem;
        color: #75839a;
    }

    .booking-step-body {
        padding: 22px;
    }

    .booking-search {
        display: flex;
        gap: 10px;
    }

    .booking-search .form-control {
        min-height: 46px;
        border-color: #d8e1ee;
        border-radius: 10px;
    }

    .booking-search .btn {
        min-width: 145px;
        border-radius: 10px;
        font-weight: 650;
    }

    /* Khung tìm kiếm và gợi ý bệnh nhân */
    .booking-search-wrap {
        position: relative;
        flex: 1;
        min-width: 0;
    }

    .booking-search-wrap .form-control {
        width: 100%;
    }

    /* Danh sách gợi ý bệnh nhân */
    .patient-suggestions {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        right: 0;
        z-index: 2000;
        display: none;
        max-height: 420px;
        overflow-y: auto;
        overscroll-behavior: contain;
        background: #fff;
        border: 1px solid #cbd9ec;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(35, 70, 120, .2);
    }

    .patient-suggestions.show {
        display: block;
    }

    .patient-suggestion {
        display: block;
        width: 100%;
        padding: 14px 16px;
        border: 0;
        border-bottom: 1px solid #edf1f7;
        background: #fff;
        text-align: left;
        cursor: pointer;
    }

    .patient-suggestion:last-child {
        border-bottom: 0;
    }

    .patient-suggestion:hover,
    .patient-suggestion:focus {
        background: #f0f6ff;
        outline: none;
    }

    .patient-suggestion-name {
        display: block;
        margin-bottom: 5px;
        color: #24416f;
        font-weight: 750;
    }

    .patient-suggestion-info {
        display: block;
        color: #64748b;
        font-size: .88rem;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .patient-search-message {
        padding: 14px 16px;
        color: #64748b;
        font-size: .9rem;
    }

    .selected-patient-message {
        display: none;
        margin-top: 12px;
        padding: 10px 13px;
        border-radius: 9px;
        background: #effaf3;
        color: #237344;
        font-size: .9rem;
    }

    .selected-patient-message.show {
        display: block;
    }

    .booking-table {
        margin: 0;
        vertical-align: middle;
    }

    .booking-table thead th {
        padding: 13px 14px;
        background: #f3f7fd;
        color: #526782;
        font-size: .82rem;
        font-weight: 750;
        white-space: nowrap;
        border-bottom: 1px solid #e1e9f4;
    }

    .booking-table tbody td {
        padding: 13px 14px;
        border-color: #edf1f7;
    }

    .booking-table tbody tr:hover {
        background: #f8fbff;
    }

    .booking-table .form-check-input {
        width: 17px;
        height: 17px;
        cursor: pointer;
    }

    .patient-name {
        font-weight: 700;
        color: #263f65;
    }

    .booking-form-control {
        min-height: 46px;
        border: 1px solid #d8e1ee;
        border-radius: 10px;
    }

    .booking-form-control:focus {
        border-color: #78a3ed;
        box-shadow: 0 0 0 .2rem rgba(47, 111, 214, .12);
    }

    .booking-label {
        margin-bottom: 8px;
        color: #425571;
        font-size: .9rem;
        font-weight: 700;
    }

    .booking-primary {
        min-height: 44px;
        padding: 10px 17px;
        border-radius: 10px;
        background: #2f6fd6;
        border-color: #2f6fd6;
        color: white;
        font-weight: 650;
    }

    .booking-primary:hover {
        background: #245bb4;
        border-color: #245bb4;
        color: white;
    }

    .booking-outline {
        min-height: 44px;
        border-radius: 10px;
        font-weight: 650;
    }

    .booking-hint {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        border-radius: 10px;
        background: #f0f6ff;
        color: #476387;
        font-size: .9rem;
        line-height: 1.6;
    }

    .booking-hint i {
        color: #2f6fd6;
        font-size: 1.05rem;
    }

    .slot-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 12px;
        margin-top: 14px;
    }

    .slot-option {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px;
        border: 1px solid #dce5f1;
        border-radius: 12px;
        background: #fff;
        transition: border-color .15s, background .15s;
    }

    .slot-option:has(input:checked) {
        border-color: #4380df;
        background: #f0f6ff;
    }

    .slot-option:has(input:disabled) {
        background: #f7f8fa;
        color: #8a94a5;
    }

    .slot-option input {
        margin-top: 4px;
        flex-shrink: 0;
    }

    .slot-option label {
        cursor: pointer;
        width: 100%;
    }

    .slot-time {
        display: block;
        margin-bottom: 5px;
        font-weight: 750;
        color: #294873;
    }

    .slot-status {
        font-size: .84rem;
        color: #64748b;
    }

    .booking-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        padding: 6px 0 20px;
    }

    .booking-alert {
        border: 0;
        border-radius: 12px;
    }

    @media (max-width: 576px) {
        .booking-step-header,
        .booking-step-body {
            padding: 16px;
        }

        .booking-search {
            flex-direction: column;
        }

        .booking-search-wrap {
            width: 100%;
        }

        .booking-search .btn {
            width: 100%;
        }

        .booking-actions > * {
            width: 100%;
        }
    }
</style>
@endpush

@section('noi-dung')
<div class="counter-booking">
    <div class="booking-heading">
        <div>
            <h1><i class="bi bi-calendar2-plus me-2"></i>Đặt lịch khám tại quầy</h1>
            <p>Hỗ trợ tìm hồ sơ, chọn lịch khám và tạo lịch hẹn cho bệnh nhân.</p>
        </div>

        <a href="{{ route('le-tan.tong-quan') }}"
           class="btn btn-outline-secondary booking-outline">
            <i class="bi bi-arrow-left me-1"></i> Quay lại tổng quan
        </a>
    </div>

    @if (session('loi'))
        <div class="alert alert-danger booking-alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('loi') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger booking-alert">
            <div class="fw-bold mb-1">Vui lòng kiểm tra lại thông tin:</div>
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('thong_bao'))
        <div class="alert alert-success booking-alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('thong_bao') }}
        </div>
    @endif

    <section class="booking-step">
        <div class="booking-step-header">
            <span class="booking-step-number">1</span>
            <div>
                <h2>Tìm hồ sơ bệnh nhân</h2>
                <p>Tìm theo mã bệnh nhân, họ tên hoặc số điện thoại.</p>
            </div>
        </div>

        <div class="booking-step-body">

            {{-- Nút mở form thêm bệnh nhân mới --}}
            <div class="d-flex justify-content-end mb-3">
                <button type="button"
                        class="btn btn-outline-primary booking-outline"
                        id="btn-hien-form-benh-nhan">
                    <i class="bi bi-person-plus me-1"></i>
                    Thêm mới người bệnh
                </button>
            </div>

            {{-- Form thêm bệnh nhân mới --}}
            <div id="form-benh-nhan-moi"
                 class="border rounded-3 p-3 mb-4"
                 style="display: none; background: #f8faff;">

                <h3 class="h6 fw-bold mb-3">Thông tin người bệnh mới</h3>

                <form method="POST" action="{{ route('le-tan.dat-lich.benh-nhan-moi') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label booking-label">Họ và tên *</label>
                            <input type="text"
                                   name="ho_ten_moi"
                                   class="form-control booking-form-control"
                                   maxlength="100"
                                   value="{{ old('ho_ten_moi') }}"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label booking-label">Ngày sinh *</label>
                            <input type="date"
                                   name="ngay_sinh_moi"
                                   class="form-control booking-form-control"
                                   max="{{ now('Asia/Ho_Chi_Minh')->toDateString() }}"
                                   value="{{ old('ngay_sinh_moi') }}"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label booking-label">Giới tính *</label>
                            <select name="gioi_tinh_moi"
                                    class="form-select booking-form-control"
                                    required>
                                <option value="">-- Chọn giới tính --</option>
                                <option value="Nam" {{ old('gioi_tinh_moi') == 'Nam' ? 'selected' : '' }}>Nam</option>
                                <option value="Nữ" {{ old('gioi_tinh_moi') == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                <option value="Khác" {{ old('gioi_tinh_moi') == 'Khác' ? 'selected' : '' }}>Khác</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label booking-label">Số CCCD</label>
                            <input type="text"
                                   name="cccd_moi"
                                   class="form-control booking-form-control"
                                   maxlength="20"
                                   value="{{ old('cccd_moi') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label booking-label">Số điện thoại</label>
                            <input type="text"
                                   name="so_dien_thoai_moi"
                                   class="form-control booking-form-control"
                                   maxlength="20"
                                   value="{{ old('so_dien_thoai_moi') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label booking-label">Email</label>
                            <input type="email"
                                   name="email_moi"
                                   class="form-control booking-form-control"
                                   maxlength="255"
                                   value="{{ old('email_moi') }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button"
                                class="btn btn-outline-secondary booking-outline"
                                id="btn-huy-tao-benh-nhan">
                            Hủy
                        </button>

                        <button type="submit" class="btn booking-primary">
                            <i class="bi bi-save me-1"></i> Lưu hồ sơ
                        </button>
                    </div>
                </form>
            </div>

            {{-- Form tìm kiếm bệnh nhân hiện tại --}}
            <form method="GET"
                  action="{{ route('le-tan.dat-lich') }}"
                  class="booking-search"
                  id="form-tim-benh-nhan">

                <div class="booking-search-wrap">
                    <input type="text"
                           name="tu_khoa"
                           id="tu_khoa"
                           class="form-control"
                           value="{{ $tuKhoa }}"
                           placeholder="Nhập mã, họ tên hoặc số điện thoại..."
                           aria-label="Thông tin tìm kiếm bệnh nhân"
                           autocomplete="off"
                           aria-autocomplete="list"
                           aria-controls="goi-y-benh-nhan">

                    <div id="goi-y-benh-nhan"
                         class="patient-suggestions"
                         role="listbox"
                         aria-label="Gợi ý bệnh nhân"></div>
                </div>

                <button class="btn booking-primary" type="submit">
                    <i class="bi bi-search me-1"></i> Tìm bệnh nhân
                </button>
            </form>

            <div id="benh-nhan-da-chon"
                 class="selected-patient-message"
                 role="status"
                 aria-live="polite"></div>

            @if ($tuKhoa !== '')
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 mb-3">
                    <span class="fw-semibold">Kết quả tìm kiếm</span>
                    <span class="badge rounded-pill text-bg-light border">
                        {{ $benhNhan->count() }} hồ sơ
                    </span>
                </div>

                @if ($benhNhan->isNotEmpty())
                    <div class="table-responsive border rounded-3">
                        <table class="table booking-table">
                            <thead>
                                <tr>
                                    <th class="text-center">Chọn</th>
                                    <th>Mã bệnh nhân</th>
                                    <th>Họ tên</th>
                                    <th>Ngày sinh</th>
                                    <th>Số điện thoại</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($benhNhan as $bn)
                                    <tr>
                                        <td class="text-center">
                                            <input type="radio"
                                                   class="form-check-input"
                                                   name="chon_benh_nhan"
                                                   form="form-dat-lich"
                                                   value="{{ $bn->ma_bn }}"
                                                   aria-label="Chọn {{ $bn->ho_ten }}"
                                                   required
                                                   {{ old('ma_bn') === $bn->ma_bn ? 'checked' : '' }}>
                                        </td>
                                        <td><span class="text-secondary">{{ $bn->ma_bn }}</span></td>
                                        <td><span class="patient-name">{{ $bn->ho_ten }}</span></td>
                                        <td>{{ $bn->ngay_sinh ?: '—' }}</td>
                                        <td>{{ $bn->so_dien_thoai ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="booking-hint mt-3">
                        <i class="bi bi-info-circle"></i>
                        <div>Không tìm thấy hồ sơ phù hợp. Hiện tại chỉ có thể đặt lịch bằng hồ sơ bệnh nhân đã tồn tại.</div>
                    </div>
                @endif
            @endif
        </div>
    </section>

    <form id="form-dat-lich"
          method="POST"
          action="{{ route('le-tan.dat-lich.luu') }}">
        @csrf

        <input type="hidden" name="ma_bn" id="ma_bn" value="{{ old('ma_bn') }}">
        <input type="hidden" name="ma_khung_gio" id="ma_khung_gio" value="{{ old('ma_khung_gio') }}">
        <input type="hidden" name="tu_khoa" value="{{ $tuKhoa }}">

        <section class="booking-step">
            <div class="booking-step-header">
                <span class="booking-step-number">2</span>
                <div>
                    <h2>Chọn bác sĩ và ngày khám</h2>
                    <p>Chỉ chọn lịch có khung giờ còn lượt.</p>
                </div>
            </div>

            <div class="booking-step-body">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="ma_bs" class="form-label booking-label">Bác sĩ</label>
                        <select id="ma_bs" class="form-select booking-form-control" required>
                            <option value="">-- Chọn bác sĩ --</option>
                            @foreach ($bacSi as $bs)
                                <option value="{{ $bs->ma_bs }}">
                                    {{ $bs->ho_ten }} — {{ $bs->ten_ck }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label for="ngay" class="form-label booking-label">Ngày khám</label>
                        <input type="date"
                               id="ngay"
                               class="form-control booking-form-control"
                               min="{{ now('Asia/Ho_Chi_Minh')->toDateString() }}"
                               required>
                    </div>
                </div>

                <button type="button"
                        id="btn-tim-khung-gio"
                        class="btn booking-outline btn-outline-primary mt-3">
                    <i class="bi bi-clock me-1"></i> Xem khung giờ
                </button>

                <div id="thong-tin-khung-gio" class="mt-4" aria-live="polite"></div>

                <div class="booking-hint mt-4">
                    <i class="bi bi-info-circle"></i>
                    <div>Đặt lịch tại quầy chỉ tạo lịch hẹn. Lễ tân vẫn cần xác nhận bệnh nhân đã đến tại trang hàng đợi khi bệnh nhân thực sự có mặt.</div>
                </div>
            </div>
        </section>

        <div class="booking-actions">
            <button type="button"
                    class="btn btn-outline-secondary booking-outline"
                    onclick="window.location.reload()">
                Hủy thao tác
            </button>

            <button type="submit" class="btn btn-success booking-outline px-4">
                <i class="bi bi-check2-circle me-1"></i> Xác nhận đặt lịch
            </button>
        </div>
    </form>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-dat-lich');
    const maBn = document.getElementById('ma_bn');
    const maKhungGio = document.getElementById('ma_khung_gio');
    const maBs = document.getElementById('ma_bs');
    const ngay = document.getElementById('ngay');
    const ketQua = document.getElementById('thong-tin-khung-gio');
    const btnTim = document.getElementById('btn-tim-khung-gio');

    // Các phần tử phục vụ gợi ý bệnh nhân
    const oTimKiem = document.getElementById('tu_khoa');
    const khungGoiY = document.getElementById('goi-y-benh-nhan');
    const thongTinBenhNhan = document.getElementById('benh-nhan-da-chon');

    let boDemTimKiem = null;
    let yeuCauTimKiem = null;

    function dongGoiY() {
        khungGoiY.classList.remove('show');
        khungGoiY.replaceChildren();
    }

    function hienThongTinBenhNhan(benhNhan) {
        thongTinBenhNhan.textContent =
            'Đã chọn hồ sơ bệnh nhân: ' + benhNhan.ho_ten +
            ' (' + benhNhan.ma_bn + ').';

        thongTinBenhNhan.classList.add('show');
    }

    function taoDongGoiY(benhNhan) {
        const nut = document.createElement('button');
        nut.type = 'button';
        nut.className = 'patient-suggestion';
        nut.setAttribute('role', 'option');

        const ten = document.createElement('span');
        ten.className = 'patient-suggestion-name';
        ten.textContent = benhNhan.ho_ten || 'Chưa có tên';

        const thongTin = document.createElement('span');
        thongTin.className = 'patient-suggestion-info';

        const chiTiet = [
            'Mã: ' + benhNhan.ma_bn,
            'SĐT: ' + (benhNhan.so_dien_thoai || 'Chưa có'),
            'Ngày sinh: ' + (benhNhan.ngay_sinh || 'Chưa có')
        ];

        thongTin.textContent = chiTiet.join(' · ');

        nut.appendChild(ten);
        nut.appendChild(thongTin);

        nut.addEventListener('click', function () {
            // Gán mã bệnh nhân trực tiếp, không tải lại trang.
            maBn.value = benhNhan.ma_bn;

            // Hiển thị mã đã chọn trong ô tìm kiếm.
            oTimKiem.value = benhNhan.ma_bn;

            // Bỏ chọn radio cũ nếu có.
            document.querySelectorAll(
                'input[name="chon_benh_nhan"]'
            ).forEach(function (radio) {
                radio.checked = radio.value === benhNhan.ma_bn;
            });

            hienThongTinBenhNhan(benhNhan);
            dongGoiY();
        });

        return nut;
    }

    async function timGoiY(tuKhoa) {
        if (yeuCauTimKiem) {
            yeuCauTimKiem.abort();
        }

        yeuCauTimKiem = new AbortController();

        const url = new URL(
            @json(route('le-tan.dat-lich')),
            window.location.origin
        );

        url.searchParams.set('tu_khoa', tuKhoa);

        khungGoiY.replaceChildren();

        const dangTai = document.createElement('div');
        dangTai.className = 'patient-search-message';
        dangTai.textContent = 'Đang tra cứu hồ sơ bệnh nhân...';
        khungGoiY.appendChild(dangTai);
        khungGoiY.classList.add('show');

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                signal: yeuCauTimKiem.signal
            });

            if (!response.ok) {
                throw new Error('Không thể tìm bệnh nhân.');
            }

            const danhSach = await response.json();

            khungGoiY.replaceChildren();

            if (!Array.isArray(danhSach) || danhSach.length === 0) {
                const thongBao = document.createElement('div');
                thongBao.className = 'patient-search-message';
                thongBao.textContent = 'Không tìm thấy hồ sơ bệnh nhân phù hợp.';
                khungGoiY.appendChild(thongBao);
                khungGoiY.classList.add('show');
                return;
            }

            danhSach.forEach(function (benhNhan) {
                khungGoiY.appendChild(taoDongGoiY(benhNhan));
            });

            khungGoiY.classList.add('show');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            khungGoiY.replaceChildren();

            const thongBao = document.createElement('div');
            thongBao.className = 'patient-search-message';
            thongBao.textContent =
                'Không thể tải danh sách gợi ý. Vui lòng sử dụng chức năng Tìm bệnh nhân để tiếp tục.';
            khungGoiY.appendChild(thongBao);
            khungGoiY.classList.add('show');
        }
    }

    oTimKiem.addEventListener('input', function () {
        const tuKhoa = this.value.trim();

        // Nếu người dùng sửa từ khóa, yêu cầu chọn lại bệnh nhân.
        maBn.value = '';
        thongTinBenhNhan.classList.remove('show');

        if (boDemTimKiem) {
            clearTimeout(boDemTimKiem);
        }

        if (tuKhoa.length < 2) {
            if (yeuCauTimKiem) {
                yeuCauTimKiem.abort();
            }

            dongGoiY();
            return;
        }

        boDemTimKiem = setTimeout(function () {
            timGoiY(tuKhoa);
        }, 300);
    });

    // Đóng danh sách gợi ý khi nhấp ra ngoài.
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.booking-search-wrap')) {
            dongGoiY();
        }
    });

    // Hỗ trợ phím Escape để đóng gợi ý.
    oTimKiem.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            dongGoiY();
        }
    });

    // Giữ khả năng chọn bệnh nhân bằng bảng kết quả hiện có.
    document.querySelectorAll(
        'input[name="chon_benh_nhan"]'
    ).forEach(function (radio) {
        radio.addEventListener('change', function () {
            maBn.value = this.value;

            const dong = this.closest('tr');
            const ten = dong.querySelector('.patient-name');

            hienThongTinBenhNhan({
                ma_bn: this.value,
                ho_ten: ten ? ten.textContent.trim() : this.value
            });
        });
    });

    const benhNhanDaChon = document.querySelector(
        'input[name="chon_benh_nhan"]:checked'
    );

    if (benhNhanDaChon) {
        maBn.value = benhNhanDaChon.value;
    }

    // Khi đổi bác sĩ/ngày, bắt buộc tải lại và chọn khung giờ mới.
    maBs.addEventListener('change', function () {
        maKhungGio.value = '';
        ketQua.replaceChildren();
    });

    ngay.addEventListener('change', function () {
        maKhungGio.value = '';
        ketQua.replaceChildren();
    });

    btnTim.addEventListener('click', async function () {
        maKhungGio.value = '';
        ketQua.replaceChildren();

        if (!maBs.value || !ngay.value) {
            ketQua.textContent = 'Vui lòng chọn bác sĩ và ngày khám.';
            return;
        }

        ketQua.textContent = 'Đang tải khung giờ...';
        btnTim.disabled = true;

        try {
            const url = new URL('/api/khung-gio', window.location.origin);
            url.searchParams.set('ma_bs', maBs.value);
            url.searchParams.set('ngay', ngay.value);

            const response = await fetch(url);

            if (!response.ok) {
                throw new Error('Không thể tải khung giờ.');
            }

            const ds = await response.json();
            ketQua.replaceChildren();

            if (!ds.length) {
                ketQua.textContent = 'Ngày này không có khung giờ phù hợp.';
                return;
            }

            const tieuDe = document.createElement('p');
            tieuDe.className = 'fw-semibold mb-2';
            tieuDe.textContent = 'Chọn một khung giờ:';
            ketQua.appendChild(tieuDe);

            const danhSach = document.createElement('div');
            danhSach.className = 'slot-list';

            ds.forEach(function (k) {
                const dong = document.createElement('div');
                dong.className = 'slot-option';

                const radio = document.createElement('input');
                radio.type = 'radio';
                radio.name = 'chon_khung_gio';
                radio.className = 'form-check-input';
                radio.id = 'kg-' + k.ma_khung_gio;
                radio.value = k.ma_khung_gio;
                radio.disabled = k.trang_thai !== 'con';

                const label = document.createElement('label');
                label.htmlFor = radio.id;

                const gio = document.createElement('span');
                gio.className = 'slot-time';
                gio.textContent = k.gio_bat_dau + ' - ' + k.gio_ket_thuc;

                const trangThai = document.createElement('span');
                trangThai.className = 'slot-status';

                if (k.trang_thai === 'het') {
                    trangThai.textContent = 'Đã hết lượt';
                } else if (k.trang_thai === 'qua') {
                    trangThai.textContent = 'Đã qua giờ';
                } else {
                    trangThai.textContent = 'Còn ' + k.con + ' lượt';
                }

                label.appendChild(gio);
                label.appendChild(trangThai);

                radio.addEventListener('change', function () {
                    maKhungGio.value = this.value;
                });

                dong.appendChild(radio);
                dong.appendChild(label);
                danhSach.appendChild(dong);
            });

            ketQua.appendChild(danhSach);
        } catch (error) {
            ketQua.textContent = 'Có lỗi khi tải khung giờ. Vui lòng thử lại.';
        } finally {
            btnTim.disabled = false;
        }
    });

    form.addEventListener('submit', function (event) {
        if (!maBn.value) {
            event.preventDefault();
            alert('Vui lòng tra cứu và chọn hồ sơ bệnh nhân trước khi đặt lịch.');
            return;
        }

        if (!maKhungGio.value) {
            event.preventDefault();
            alert('Vui lòng chọn khung giờ khám còn chỉ tiêu tiếp nhận.');
        }
    });

    // Hiển thị và đóng form thêm bệnh nhân mới.
    const btnHienFormBenhNhan = document.getElementById('btn-hien-form-benh-nhan');
    const btnHuyTaoBenhNhan = document.getElementById('btn-huy-tao-benh-nhan');
    const formBenhNhanMoi = document.getElementById('form-benh-nhan-moi');

    if (btnHienFormBenhNhan && formBenhNhanMoi) {
        btnHienFormBenhNhan.addEventListener('click', function () {
            formBenhNhanMoi.style.display = 'block';
        });
    }

    if (btnHuyTaoBenhNhan && formBenhNhanMoi) {
        btnHuyTaoBenhNhan.addEventListener('click', function () {
            formBenhNhanMoi.style.display = 'none';
        });
    }
});
</script>
@endpush
